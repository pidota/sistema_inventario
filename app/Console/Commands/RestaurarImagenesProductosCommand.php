<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Oficina;
use App\Models\Producto;
use App\Services\ProductoImagenService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SplFileInfo;

class RestaurarImagenesProductosCommand extends Command
{
    protected $signature = 'inventario:restaurar-imagenes
                            {carpeta : Ruta absoluta a la carpeta con las imágenes de respaldo}
                            {--modo=oficina : id, codigo, serie, whatsapp, orden, oficina o csv}
                            {--csv= : Ruta a CSV con columnas archivo,producto_id (modo csv)}
                            {--exportar-csv= : Genera CSV con emparejamientos sugeridos (modo whatsapp) y termina}
                            {--ventana-minutos=180 : Máx. diferencia foto vs created_at del producto (modo whatsapp)}
                            {--solo-duplicadas : Solo productos que comparten la misma ruta imagen con otros}
                            {--productos-desde= : Solo productos creados desde esta fecha (YYYY-MM-DD)}
                            {--productos-hasta= : Solo productos creados hasta esta fecha (YYYY-MM-DD)}
                            {--dry-run : Solo muestra qué haría, sin copiar ni actualizar la BD}
                            {--force : Ejecutar sin confirmación interactiva}
                            {--solo-carpeta= : Solo procesa una subcarpeta de oficina (nombre exacto de la carpeta)}';

    protected $description = 'Restaura imágenes de productos desde una carpeta de respaldo y actualiza productos.imagen';

    public function handle(ProductoImagenService $productoImagenService): int
    {
        $carpetaOrigen = $this->argument('carpeta');
        $modo = strtolower((string) $this->option('modo'));
        $dryRun = (bool) $this->option('dry-run');

        if (! is_dir($carpetaOrigen)) {
            $this->error("No existe la carpeta: {$carpetaOrigen}");

            return self::FAILURE;
        }

        $modosValidos = ['id', 'codigo', 'serie', 'whatsapp', 'orden', 'oficina', 'csv'];
        if (! in_array($modo, $modosValidos, true)) {
            $this->error('Modo inválido. Usa: '.implode(', ', $modosValidos));

            return self::FAILURE;
        }

        if ($modo === 'oficina') {
            $emparejamientos = $this->emparejarPorOficina($carpetaOrigen);
            $this->info('Imágenes en subcarpetas por oficina: '.$emparejamientos->count().' emparejamiento(s) propuesto(s).');
            $this->reportarEmparejamientosPorOficina($emparejamientos);
        } else {
            $archivos = $this->listarImagenes($carpetaOrigen);
            if ($archivos->isEmpty()) {
                $this->warn('No se encontraron imágenes (jpg, jpeg, png, webp) en esa carpeta.');

                return self::SUCCESS;
            }

            $this->info('Archivos encontrados: '.$archivos->count());
            $this->line('Modo de emparejamiento: '.$modo);

            $emparejamientos = match ($modo) {
                'whatsapp' => $this->emparejarPorWhatsapp($archivos),
                'orden' => $this->emparejarPorOrden($archivos),
                'csv' => $this->emparejarPorCsv($archivos, (string) $this->option('csv')),
                default => $this->emparejarPorNombre($archivos, $modo),
            };
        }

        if ($emparejamientos === null) {
            return self::FAILURE;
        }

        $rutaExportar = (string) $this->option('exportar-csv');
        if ($rutaExportar !== '') {
            $this->exportarCsv($emparejamientos, $rutaExportar);

            return self::SUCCESS;
        }

        if ($dryRun) {
            $this->warn('Modo simulación (--dry-run): no se modificará nada.');
        } elseif (! $this->option('force') && ! $this->confirm('¿Aplicar '.$emparejamientos->count().' emparejamiento(s) y actualizar la BD?')) {
            $this->warn('Operación cancelada.');
            $this->comment('Tip: usa --exportar-csv=ruta.csv para revisar/editar antes, o --dry-run para simular.');

            return self::SUCCESS;
        }

        return $this->aplicarEmparejamientos($emparejamientos, $carpetaOrigen, $dryRun, $productoImagenService);
    }

    /**
     * @return Collection<int, SplFileInfo>
     */
    private function listarImagenes(string $carpetaOrigen): Collection
    {
        $extensiones = config('producto_imagen.mimes', ['jpg', 'jpeg', 'png', 'webp']);

        return collect(File::files($carpetaOrigen))
            ->filter(fn (SplFileInfo $archivo) => in_array(
                strtolower($archivo->getExtension()),
                $extensiones,
                true
            ))
            ->values();
    }

    /**
     * Carpetas de oficina → producto(s) asignado(s) activo(s) con el mismo nombre de archivo.
     * Si hay una sola imagen para varios productos con el mismo nombre, se aplica a todos.
     *
     * @return Collection<int, array{archivo: SplFileInfo, producto: Producto, meta: string}>|null
     */
    private function emparejarPorOficina(string $carpetaOrigen): ?Collection
    {
        $imagenes = $this->listarImagenesEnSubcarpetas($carpetaOrigen);
        if ($imagenes->isEmpty()) {
            $this->warn('No hay imágenes dentro de subcarpetas por oficina.');

            return collect();
        }

        $this->info('Archivos en subcarpetas: '.$imagenes->count());

        $oficinas = Oficina::query()->orderBy('nombre')->get();
        $emparejamientos = collect();

        foreach ($imagenes->groupBy('oficina_carpeta') as $oficinaCarpeta => $itemsOficina) {
            $filtroCarpeta = trim((string) $this->option('solo-carpeta'));
            if ($filtroCarpeta !== '' && strcasecmp($filtroCarpeta, (string) $oficinaCarpeta) !== 0) {
                continue;
            }

            $oficina = $this->resolverOficinaDesdeCarpeta((string) $oficinaCarpeta, $oficinas);

            if ($oficina === null) {
                $this->warn('Oficina no encontrada para carpeta: '.$oficinaCarpeta);

                continue;
            }

            $pendientesPorNombre = collect();

            foreach ($itemsOficina as $item) {
                /** @var SplFileInfo $archivo */
                $archivo = $item['archivo'];
                $parsed = $this->parsearNombreArchivoProducto($archivo->getFilename());

                if ($parsed['producto_id'] !== null) {
                    $producto = Producto::query()
                        ->where('id', $parsed['producto_id'])
                        ->whereHas('asignaciones', function ($query) use ($oficina) {
                            $query->where('oficina_id', $oficina->id)->where('estado', 'activa');
                        })
                        ->first();

                    if ($producto === null) {
                        $this->warn(sprintf(
                            'ID #%d no encontrado en %s: %s',
                            $parsed['producto_id'],
                            $oficina->nombre,
                            $archivo->getFilename()
                        ));

                        continue;
                    }

                    $emparejamientos->push($this->filaEmparejamiento(
                        $archivo,
                        $producto,
                        (string) $oficinaCarpeta,
                        $parsed['nombre']
                    ));

                    continue;
                }

                $claveNombre = $this->normalizarClaveTexto($parsed['nombre']);
                $pendientesPorNombre->put(
                    $claveNombre,
                    $pendientesPorNombre->get($claveNombre, collect())->push([
                        'archivo' => $archivo,
                        'parsed' => $parsed,
                        'oficina_carpeta' => (string) $oficinaCarpeta,
                    ])
                );
            }

            foreach ($pendientesPorNombre as $claveNombre => $itemsNombre) {
                $emparejamientos = $emparejamientos->merge(
                    $this->emparejarGrupoNombreEnOficina($oficina, (string) $oficinaCarpeta, $claveNombre, $itemsNombre)
                );
            }
        }

        return $emparejamientos;
    }

    /**
     * @param  Collection<int, array{archivo: SplFileInfo, parsed: array{nombre: string, producto_id: ?int, indice: ?int}, oficina_carpeta: string}>  $itemsNombre
     * @return Collection<int, array{archivo: SplFileInfo, producto: Producto, meta: string}>
     */
    private function emparejarGrupoNombreEnOficina(
        Oficina $oficina,
        string $oficinaCarpeta,
        string $claveNombre,
        Collection $itemsNombre,
    ): Collection {
        $productos = $this->obtenerCandidatosPorNombreEnOficina($oficina->id, $claveNombre);

        if ($productos->isEmpty()) {
            foreach ($itemsNombre as $item) {
                $this->warn(sprintf(
                    'Sin producto en %s: %s (buscado: %s)',
                    $oficina->nombre,
                    $item['archivo']->getFilename(),
                    $item['parsed']['nombre']
                ));
            }

            return collect();
        }

        $archivosIndexados = $itemsNombre
            ->filter(fn (array $item) => $item['parsed']['indice'] !== null)
            ->sortBy(fn (array $item) => $item['parsed']['indice'])
            ->values();

        $archivosGenericos = $itemsNombre
            ->filter(fn (array $item) => $item['parsed']['indice'] === null)
            ->values();

        $emparejamientos = collect();
        $idsAsignados = [];

        foreach ($archivosIndexados as $item) {
            $indice = (int) $item['parsed']['indice'];
            $producto = $productos->get($indice - 1);

            if ($producto === null) {
                $this->warn(sprintf(
                    'Índice %d sin producto en %s: %s',
                    $indice,
                    $oficina->nombre,
                    $item['archivo']->getFilename()
                ));

                continue;
            }

            $idsAsignados[] = $producto->id;
            $emparejamientos->push($this->filaEmparejamiento(
                $item['archivo'],
                $producto,
                $oficinaCarpeta,
                $item['parsed']['nombre'],
                'índice '.$indice
            ));
        }

        $totalArchivos = $itemsNombre->count();

        if ($archivosGenericos->count() === 1 && $totalArchivos === 1 && $productos->count() > 1) {
            $archivo = $archivosGenericos->first()['archivo'];

            foreach ($productos as $producto) {
                $emparejamientos->push($this->filaEmparejamiento(
                    $archivo,
                    $producto,
                    $oficinaCarpeta,
                    $itemsNombre->first()['parsed']['nombre'],
                    'imagen compartida · '.$productos->count().' unidades'
                ));
            }

            return $emparejamientos;
        }

        foreach ($archivosGenericos as $item) {
            $producto = $productos
                ->first(fn (Producto $p) => ! in_array($p->id, $idsAsignados, true));

            if ($producto === null) {
                $this->warn(sprintf(
                    'Sin unidad disponible en %s para: %s',
                    $oficina->nombre,
                    $item['archivo']->getFilename()
                ));

                continue;
            }

            $idsAsignados[] = $producto->id;
            $emparejamientos->push($this->filaEmparejamiento(
                $item['archivo'],
                $producto,
                $oficinaCarpeta,
                $item['parsed']['nombre']
            ));
        }

        return $emparejamientos;
    }

    /**
     * @return Collection<int, Producto>
     */
    private function obtenerCandidatosPorNombreEnOficina(int $oficinaId, string $nombreClave): Collection
    {
        $productos = Producto::query()
            ->whereHas('asignaciones', function ($query) use ($oficinaId) {
                $query->where('oficina_id', $oficinaId)->where('estado', 'activa');
            })
            ->orderBy('id')
            ->get();

        if ($productos->isEmpty()) {
            return collect();
        }

        $puntuados = $productos
            ->map(function (Producto $producto) use ($nombreClave) {
                $claveProducto = $this->normalizarClaveTexto((string) $producto->nombre);

                return [
                    'producto' => $producto,
                    'score' => $this->puntajeCoincidenciaNombre($nombreClave, $claveProducto),
                ];
            })
            ->filter(fn (array $item) => $item['score'] > 0)
            ->sortByDesc('score')
            ->values();

        if ($puntuados->isEmpty()) {
            return collect();
        }

        $mejorScore = $puntuados->first()['score'];

        return $puntuados
            ->filter(fn (array $item) => $item['score'] === $mejorScore)
            ->pluck('producto')
            ->values();
    }

    private function puntajeCoincidenciaNombre(string $nombreArchivo, string $nombreProducto): int
    {
        if ($nombreArchivo === '' || $nombreProducto === '') {
            return 0;
        }

        if ($nombreArchivo === $nombreProducto) {
            return 100;
        }

        if (str_starts_with($nombreProducto, $nombreArchivo.' ')) {
            return 80;
        }

        if (str_starts_with($nombreArchivo, $nombreProducto.' ')) {
            return 70;
        }

        return 0;
    }

    /**
     * @return array{archivo: SplFileInfo, producto: Producto, meta: string}
     */
    private function filaEmparejamiento(
        SplFileInfo $archivo,
        Producto $producto,
        string $oficinaCarpeta,
        string $nombreBuscado,
        ?string $nota = null,
    ): array {
        $detalle = sprintf('%s · %s · #%d', $oficinaCarpeta, $nombreBuscado, $producto->id);
        if ($nota !== null) {
            $detalle .= ' · '.$nota;
        }

        return [
            'archivo' => $archivo,
            'producto' => $producto,
            'meta' => $detalle,
        ];
    }

    /**
     * @return Collection<int, array{archivo: SplFileInfo, oficina_carpeta: string}>
     */
    private function listarImagenesEnSubcarpetas(string $carpetaOrigen): Collection
    {
        $extensiones = config('producto_imagen.mimes', ['jpg', 'jpeg', 'png', 'webp']);
        $carpetaBase = realpath($carpetaOrigen) ?: $carpetaOrigen;

        return collect(File::allFiles($carpetaOrigen))
            ->filter(fn (SplFileInfo $archivo) => in_array(
                strtolower($archivo->getExtension()),
                $extensiones,
                true
            ))
            ->map(function (SplFileInfo $archivo) use ($carpetaBase) {
                $directorio = realpath($archivo->getPath()) ?: $archivo->getPath();
                $relativo = trim(str_replace($carpetaBase, '', $directorio), DIRECTORY_SEPARATOR.'\\/');
                $partes = preg_split('/[\\\\\\/]+/', $relativo) ?: [];

                return [
                    'archivo' => $archivo,
                    'oficina_carpeta' => $partes[0] ?? '',
                ];
            })
            ->filter(fn (array $item) => $item['oficina_carpeta'] !== '')
            ->values();
    }

    /**
     * @param  Collection<int, Oficina>  $oficinas
     */
    private function resolverOficinaDesdeCarpeta(string $nombreCarpeta, Collection $oficinas): ?Oficina
    {
        $claveCarpeta = $this->normalizarClaveTexto($nombreCarpeta);

        $exacta = $oficinas->first(
            fn (Oficina $oficina) => $this->normalizarClaveTexto($oficina->nombre) === $claveCarpeta
        );
        if ($exacta !== null) {
            return $exacta;
        }

        $alias = [
            'asistente social fondo fijo' => 'Oficina Asistente Social Fondo Fijo',
            'chile crece contigo' => 'Oficina Chile Crece Contigo',
            'dideco' => 'Oficina directora de Dideco',
            'directora de dideco' => 'Oficina directora de Dideco',
            'jefa omil' => 'Oficina Jefa OMIL',
            'mujer jefa de hogar' => 'Programa Mujer jefa de Hogar',
            'pmjh' => 'Programa Mujer jefa de Hogar',
            'senda' => 'Direccion de seguridad y SENDA',
            'subsidios' => 'Subsidios monetarios',
        ];

        if (isset($alias[$claveCarpeta])) {
            $porAlias = $oficinas->first(fn (Oficina $oficina) => $oficina->nombre === $alias[$claveCarpeta]);
            if ($porAlias !== null) {
                return $porAlias;
            }
        }

        $candidatas = $oficinas
            ->map(function (Oficina $oficina) use ($claveCarpeta) {
                $claveOficina = $this->normalizarClaveTexto($oficina->nombre);
                $longitud = 0;

                if (str_starts_with($claveOficina, $claveCarpeta) || str_starts_with($claveCarpeta, $claveOficina)) {
                    $longitud = min(strlen($claveOficina), strlen($claveCarpeta));
                }

                return ['oficina' => $oficina, 'longitud' => $longitud];
            })
            ->filter(fn (array $item) => $item['longitud'] > 0)
            ->sortByDesc('longitud')
            ->values();

        return $candidatas->first()['oficina'] ?? null;
    }

    /**
     * @return array{nombre: string, producto_id: ?int, indice: ?int}
     */
    private function parsearNombreArchivoProducto(string $filename): array
    {
        $base = pathinfo($filename, PATHINFO_FILENAME);
        $productoId = null;
        $indice = null;

        if (preg_match('/\s+id\s+(\d+)\s*$/iu', $base, $coincidencias)) {
            $productoId = (int) $coincidencias[1];
            $base = trim((string) preg_replace('/\s+id\s+\d+\s*$/iu', '', $base));
        } elseif (preg_match('/\s+(\d+)\s*$/', $base, $coincidencias) && (int) $coincidencias[1] >= 2) {
            $indice = (int) $coincidencias[1];
            $base = trim((string) preg_replace('/\s+\d+\s*$/', '', $base));
        }

        return [
            'nombre' => trim($base),
            'producto_id' => $productoId,
            'indice' => $indice,
        ];
    }

    private function normalizarClaveTexto(string $texto): string
    {
        $texto = Str::ascii(mb_strtolower(trim($texto)));
        $texto = (string) preg_replace('/^oficina\s+/', '', $texto);
        $texto = (string) preg_replace('/\s+/', ' ', $texto);

        return trim($texto);
    }

    /**
     * @param  Collection<int, SplFileInfo>  $archivos
     * @return Collection<int, array{archivo: SplFileInfo, producto: Producto, meta: string}>|null
     */
    private function emparejarPorNombre(Collection $archivos, string $modo): ?Collection
    {
        return $archivos->map(function (SplFileInfo $archivo) use ($modo) {
            $clave = pathinfo($archivo->getFilename(), PATHINFO_FILENAME);
            $producto = $this->resolverProductoPorClave($clave, $modo);

            if ($producto === null) {
                return null;
            }

            return [
                'archivo' => $archivo,
                'producto' => $producto,
                'meta' => 'clave: '.$clave,
            ];
        })->filter()->values();
    }

    /**
     * @param  Collection<int, SplFileInfo>  $archivos
     * @return Collection<int, array{archivo: SplFileInfo, producto: Producto, meta: string}>|null
     */
    private function emparejarPorCsv(Collection $archivos, string $rutaCsv): ?Collection
    {
        if ($rutaCsv === '' || ! is_file($rutaCsv)) {
            $this->error('Modo csv requiere --csv=ruta/al/archivo.csv con columnas: archivo,producto_id');

            return null;
        }

        $mapa = [];
        $handle = fopen($rutaCsv, 'r');
        if ($handle === false) {
            $this->error('No se pudo leer el CSV: '.$rutaCsv);

            return null;
        }

        $encabezados = fgetcsv($handle);
        if ($encabezados === false) {
            fclose($handle);
            $this->error('CSV vacío.');

            return null;
        }

        $encabezados = array_map(fn ($h) => strtolower(trim((string) $h)), $encabezados);
        $idxArchivo = array_search('archivo', $encabezados, true);
        $idxProducto = array_search('producto_id', $encabezados, true);

        if ($idxArchivo === false || $idxProducto === false) {
            fclose($handle);
            $this->error('El CSV debe tener columnas: archivo,producto_id');

            return null;
        }

        while (($fila = fgetcsv($handle)) !== false) {
            $nombre = trim((string) ($fila[$idxArchivo] ?? ''));
            $productoId = (int) ($fila[$idxProducto] ?? 0);
            if ($nombre !== '' && $productoId > 0) {
                $mapa[$nombre] = $productoId;
            }
        }

        fclose($handle);

        $porNombre = $archivos->keyBy(fn (SplFileInfo $a) => $a->getFilename());

        return collect($mapa)->map(function (int $productoId, string $nombreArchivo) use ($porNombre) {
            $archivo = $porNombre->get($nombreArchivo);
            $producto = Producto::query()->find($productoId);

            if ($archivo === null || $producto === null) {
                return null;
            }

            return [
                'archivo' => $archivo,
                'producto' => $producto,
                'meta' => 'CSV manual',
            ];
        })->filter()->values();
    }

    /**
     * @param  Collection<int, SplFileInfo>  $archivos
     * @return Collection<int, array{archivo: SplFileInfo, producto: Producto, meta: string}>
     */
    private function emparejarPorWhatsapp(Collection $archivos): Collection
    {
        $ventanaSegundos = max(1, (int) $this->option('ventana-minutos')) * 60;

        $fotos = $archivos->map(function (SplFileInfo $archivo) {
            $nombre = $archivo->getFilename();
            $fecha = $this->parsearFechaWhatsapp($nombre)
                ?? Carbon::createFromTimestamp($archivo->getMTime());

            return [
                'archivo' => $archivo,
                'nombre' => $nombre,
                'fecha' => $fecha,
                'orden' => $this->ordenSufijoWhatsapp($nombre),
            ];
        })->sortBy([
            ['fecha', 'asc'],
            ['orden', 'asc'],
        ])->values();

        $productos = $this->productosCandidatos();
        $idsUsados = [];

        $emparejamientos = collect();

        foreach ($fotos as $foto) {
            $mejor = $this->buscarProductoPosteriorMasCercano($productos, $idsUsados, $foto['fecha'], $ventanaSegundos);

            if ($mejor === null) {
                $mejor = $this->buscarProductoMasCercano($productos, $idsUsados, $foto['fecha'], $ventanaSegundos);
            }

            if ($mejor === null) {
                $this->warn(sprintf(
                    'Sin match: %s (foto %s)',
                    $foto['nombre'],
                    $foto['fecha']->format('Y-m-d H:i:s'),
                ));

                continue;
            }

            [$producto, $mejorDiff, $tipoMatch] = $mejor;
            $idsUsados[] = $producto->id;
            $emparejamientos->push([
                'archivo' => $foto['archivo'],
                'producto' => $producto,
                'meta' => sprintf(
                    '%s · Δ %ds · foto %s · creado %s',
                    $tipoMatch,
                    $mejorDiff,
                    $foto['fecha']->format('Y-m-d H:i:s'),
                    $producto->created_at?->format('Y-m-d H:i:s') ?? '—'
                ),
            ]);
        }

        $sinFoto = $productos->whereNotIn('id', $idsUsados)->count();
        if ($sinFoto > 0) {
            $this->comment("Productos candidatos sin foto asignada: {$sinFoto}");
        }

        return $emparejamientos;
    }

    /**
     * Empareja por orden: 1.ª foto → 1.er producto creado, 2.ª foto → 2.º, etc.
     * Útil cuando las fotos se tomaron antes y se cargaron después en el mismo orden.
     *
     * @param  Collection<int, SplFileInfo>  $archivos
     * @return Collection<int, array{archivo: SplFileInfo, producto: Producto, meta: string}>
     */
    private function emparejarPorOrden(Collection $archivos): Collection
    {
        $fotos = $archivos->map(function (SplFileInfo $archivo) {
            $nombre = $archivo->getFilename();

            return [
                'archivo' => $archivo,
                'nombre' => $nombre,
                'fecha' => $this->parsearFechaWhatsapp($nombre)
                    ?? Carbon::createFromTimestamp($archivo->getMTime()),
                'orden' => $this->ordenSufijoWhatsapp($nombre),
            ];
        })->sortBy([
            ['fecha', 'asc'],
            ['orden', 'asc'],
        ])->values();

        $productos = $this->productosCandidatos()->values();
        $total = min($fotos->count(), $productos->count());

        if ($fotos->count() !== $productos->count()) {
            $this->warn(sprintf(
                'Fotos: %d · Productos candidatos: %d · Se emparejarán %d (revisa el CSV si sobran o faltan).',
                $fotos->count(),
                $productos->count(),
                $total
            ));
        }

        $emparejamientos = collect();

        for ($i = 0; $i < $total; $i++) {
            $foto = $fotos[$i];
            $producto = $productos[$i];

            $emparejamientos->push([
                'archivo' => $foto['archivo'],
                'producto' => $producto,
                'meta' => sprintf(
                    'orden #%d · foto %s · alta %s · %s',
                    $i + 1,
                    $foto['fecha']->format('Y-m-d H:i:s'),
                    $producto->created_at?->format('Y-m-d H:i:s') ?? '—',
                    $producto->nombre
                ),
            ]);
        }

        return $emparejamientos;
    }

    /**
     * @return Collection<int, Producto>
     */
    private function productosCandidatos(): Collection
    {
        $query = Producto::query()->orderBy('created_at');

        if ($this->option('solo-duplicadas')) {
            $rutasDuplicadas = DB::table('productos')
                ->select('imagen')
                ->whereNotNull('imagen')
                ->where('imagen', '!=', '')
                ->groupBy('imagen')
                ->havingRaw('COUNT(*) > 1')
                ->pluck('imagen');

            if ($rutasDuplicadas->isEmpty()) {
                $this->warn('No hay productos con imagen duplicada entre unidades.');

                return collect();
            }

            $query->whereIn('imagen', $rutasDuplicadas);
        }

        $desde = (string) $this->option('productos-desde');
        if ($desde !== '') {
            $query->whereDate('created_at', '>=', $desde);
        }

        $hasta = (string) $this->option('productos-hasta');
        if ($hasta !== '') {
            $query->whereDate('created_at', '<=', $hasta);
        }

        return $query->get();
    }

    /**
     * Foto tomada antes del alta: el producto se crea después de la foto.
     *
     * @param  Collection<int, Producto>  $productos
     * @param  array<int, int>  $idsUsados
     * @return array{0: Producto, 1: int, 2: string}|null
     */
    private function buscarProductoPosteriorMasCercano(
        Collection $productos,
        array $idsUsados,
        Carbon $fechaFoto,
        int $ventanaSegundos,
    ): ?array {
        $mejor = null;
        $mejorDiff = PHP_INT_MAX;

        foreach ($productos as $producto) {
            if (in_array($producto->id, $idsUsados, true) || $producto->created_at === null) {
                continue;
            }

            if ($producto->created_at->lt($fechaFoto)) {
                continue;
            }

            $diff = (int) $producto->created_at->diffInSeconds($fechaFoto);
            if ($diff <= $ventanaSegundos && $diff < $mejorDiff) {
                $mejorDiff = $diff;
                $mejor = $producto;
            }
        }

        if ($mejor === null) {
            return null;
        }

        return [$mejor, $mejorDiff, 'foto→alta'];
    }

    /**
     * @param  Collection<int, Producto>  $productos
     * @param  array<int, int>  $idsUsados
     * @return array{0: Producto, 1: int, 2: string}|null
     */
    private function buscarProductoMasCercano(
        Collection $productos,
        array $idsUsados,
        Carbon $fechaFoto,
        int $ventanaSegundos,
    ): ?array {
        $mejor = null;
        $mejorDiff = PHP_INT_MAX;

        foreach ($productos as $producto) {
            if (in_array($producto->id, $idsUsados, true) || $producto->created_at === null) {
                continue;
            }

            $diff = (int) abs($producto->created_at->diffInSeconds($fechaFoto));
            if ($diff <= $ventanaSegundos && $diff < $mejorDiff) {
                $mejorDiff = $diff;
                $mejor = $producto;
            }
        }

        if ($mejor === null) {
            return null;
        }

        return [$mejor, $mejorDiff, 'cercano'];
    }

    /**
     * @param  Collection<int, array{archivo: SplFileInfo, producto: Producto, meta: string}>  $emparejamientos
     */
    private function exportarCsv(Collection $emparejamientos, string $ruta): void
    {
        $lineas = ['archivo,producto_id,producto_nombre,detalle'];
        foreach ($emparejamientos as $item) {
            $lineas[] = implode(',', [
                $this->escaparCsv($item['archivo']->getFilename()),
                $item['producto']->id,
                $this->escaparCsv((string) $item['producto']->nombre),
                $this->escaparCsv($item['meta']),
            ]);
        }

        File::put($ruta, implode(PHP_EOL, $lineas).PHP_EOL);
        $this->info("CSV exportado: {$ruta}");
        $this->comment('Revisa/edita producto_id si hace falta y aplica con: --modo=csv --csv='.$ruta);
    }

    /**
     * @param  Collection<int, array{archivo: SplFileInfo, producto: Producto, meta: string}>  $emparejamientos
     */
    private function aplicarEmparejamientos(
        Collection $emparejamientos,
        string $carpetaOrigen,
        bool $dryRun,
        ProductoImagenService $productoImagenService,
    ): int {
        $carpetaBase = trim((string) config('producto_imagen.carpeta', 'productos/imagenes'), '/');
        $extensionSalida = $productoImagenService->extensionSalidaOptimizada();

        $restaurados = 0;
        $errores = 0;
        $filas = [];

        foreach ($emparejamientos as $item) {
            /** @var SplFileInfo $archivo */
            $archivo = $item['archivo'];
            /** @var Producto $producto */
            $producto = $item['producto'];
            $nombreArchivo = $archivo->getFilename();
            $directorioDestino = $carpetaBase.'/'.$producto->id;
            $rutaRelativa = $directorioDestino.'/restaurada_'.$producto->id.'.'.$extensionSalida;

            if ($dryRun) {
                $filas[] = [$nombreArchivo, '#'.$producto->id, $producto->nombre, $item['meta'], $rutaRelativa];
                $restaurados++;

                continue;
            }

            try {
                $productoImagenService->guardarDesdeArchivoLocal(
                    $producto,
                    $archivo->getPathname(),
                    'restaurada_'.$producto->id,
                );

                $filas[] = [$nombreArchivo, '#'.$producto->id, $producto->nombre, $item['meta'], 'OK'];
                $restaurados++;
            } catch (\Throwable $e) {
                $filas[] = [$nombreArchivo, '#'.$producto->id, $producto->nombre, $item['meta'], 'Error: '.$e->getMessage()];
                $errores++;
            }
        }

        $this->newLine();
        $this->table(['Archivo', 'ID', 'Nombre', 'Detalle', 'Resultado'], $filas);
        $this->newLine();
        $this->info(($dryRun ? 'Simulación: ' : '')."Restauradas: {$restaurados} · Errores: {$errores}");

        return $errores > 0 ? self::FAILURE : self::SUCCESS;
    }

    /**
     * @param  Collection<int, array{archivo: SplFileInfo, producto: Producto, meta: string}>  $emparejamientos
     */
    private function reportarEmparejamientosPorOficina(Collection $emparejamientos): void
    {
        $porOficina = $emparejamientos
            ->groupBy(fn (array $item) => explode(' · ', $item['meta'])[0] ?? 'sin oficina')
            ->sortKeys();

        $this->newLine();
        $this->comment('Resumen por carpeta de oficina:');
        foreach ($porOficina as $carpeta => $items) {
            $this->line(sprintf('  · %s: %d imagen(es)', $carpeta, $items->count()));
        }
    }

    private function resolverProductoPorClave(string $clave, string $modo): ?Producto
    {
        $clave = trim($clave);
        if ($clave === '') {
            return null;
        }

        return match ($modo) {
            'id' => ctype_digit($clave) ? Producto::query()->find((int) $clave) : null,
            'codigo' => Producto::query()->where('codigo_barras', $clave)->orderBy('id')->first(),
            'serie' => Producto::query()->where('numero_serie', $clave)->orderBy('id')->first(),
            default => null,
        };
    }

    private function parsearFechaWhatsapp(string $nombreArchivo): ?Carbon
    {
        $base = pathinfo($nombreArchivo, PATHINFO_FILENAME);

        if (! preg_match(
            '/WhatsApp Image (\d{4}-\d{2}-\d{2}) at (\d{1,2})\.(\d{2})\.(\d{2}) (AM|PM)/i',
            $base,
            $coincidencias
        )) {
            return null;
        }

        $hora = (int) $coincidencias[2];
        $minutos = (int) $coincidencias[3];
        $segundos = (int) $coincidencias[4];
        $meridiano = strtoupper($coincidencias[5]);

        if ($meridiano === 'PM' && $hora < 12) {
            $hora += 12;
        }
        if ($meridiano === 'AM' && $hora === 12) {
            $hora = 0;
        }

        return Carbon::parse(sprintf(
            '%s %02d:%02d:%02d',
            $coincidencias[1],
            $hora,
            $minutos,
            $segundos
        ));
    }

    private function ordenSufijoWhatsapp(string $nombreArchivo): int
    {
        $base = pathinfo($nombreArchivo, PATHINFO_FILENAME);

        if (preg_match('/\((\d+)\)\s*$/', $base, $coincidencias)) {
            return (int) $coincidencias[1];
        }

        return 0;
    }

    private function escaparCsv(string $valor): string
    {
        if (str_contains($valor, ',') || str_contains($valor, '"') || str_contains($valor, PHP_EOL)) {
            return '"'.str_replace('"', '""', $valor).'"';
        }

        return $valor;
    }
}
