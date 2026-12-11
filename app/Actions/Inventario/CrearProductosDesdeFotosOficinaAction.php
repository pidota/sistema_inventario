<?php

declare(strict_types=1);

namespace App\Actions\Inventario;

use App\Models\Oficina;
use App\Models\Producto;
use App\Models\User;
use App\Services\ProductoImagenService;
use App\Support\ModalidadIngresoProducto;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use SplFileInfo;

final class CrearProductosDesdeFotosOficinaAction
{
    /** @var array<string, string> */
    private array $aliasPlantilla = [];

    /** @var array<string, array{nombre: string, codigo_barras: string, plantilla_base_id: int}> */
    private array $catalogosNuevos = [];

    /** @var array<string, array{nombre: string, codigo_barras: string, plantilla_base_id: int}> */
    private array $catalogosPorArchivo = [];

    /** @var array<string, array{marca?: string, descripcion?: string, estado_fisico?: string}> */
    private array $fichasPorArchivo = [];

    /** @var array<string, int> */
    private array $repeticionesPorArchivo = [];

    /** @var array<string, int> Índice de unidad forzado por nombre exacto de archivo */
    private array $indicesPorArchivo = [];

    public function __construct(
        private readonly AsignarProductosTrasIngresoAction $asignarProductosTrasIngresoAction,
        private readonly ProductoImagenService $productoImagenService,
    ) {}

    /**
     * @param  array<int, string>  $omitirContiene  Fragmentos de nombre de archivo a omitir (ej. impresora)
     * @param  array<string, string>  $aliasPlantilla  Nombre en archivo => nombre de plantilla en catálogo
     * @param  array<string, array{nombre: string, codigo_barras: string, plantilla_base_id: int}>  $catalogosNuevos
     * @param  array<string, array{nombre: string, codigo_barras: string, plantilla_base_id: int}>  $catalogosPorArchivo  Catálogo por nombre exacto de archivo
     * @param  array<string, array{marca?: string, descripcion?: string, estado_fisico?: string}>  $fichasPorArchivo  Ficha por nombre de archivo (marca/descripción/estado por unidad)
     * @param  array<string, int>  $repeticionesPorArchivo  Cuántas unidades crear desde el mismo archivo (ej. NBR.jpeg => 4)
     * @param  array<string, int>  $indicesPorArchivo  Índice de unidad forzado por nombre exacto de archivo
     * @return array{
     *     creados: int,
     *     omitidos: int,
     *     errores: list<string>,
     *     filas: list<array{archivo: string, producto_id: ?int, nombre: string, resultado: string}>
     * }
     */
    public function execute(
        string $carpetaOficina,
        Oficina $oficina,
        User $usuario,
        bool $dryRun = false,
        array $omitirContiene = [],
        ?string $observacionesAsignacion = null,
        array $aliasPlantilla = [],
        array $catalogosNuevos = [],
        array $catalogosPorArchivo = [],
        array $fichasPorArchivo = [],
        array $repeticionesPorArchivo = [],
        array $indicesPorArchivo = [],
    ): array {
        if (! is_dir($carpetaOficina)) {
            throw new \InvalidArgumentException("No existe la carpeta: {$carpetaOficina}");
        }

        $this->aliasPlantilla = $aliasPlantilla;
        $this->catalogosNuevos = $catalogosNuevos;
        $this->catalogosPorArchivo = $catalogosPorArchivo;
        $this->fichasPorArchivo = $fichasPorArchivo;
        $this->repeticionesPorArchivo = $repeticionesPorArchivo;
        $this->indicesPorArchivo = $indicesPorArchivo;

        $resultado = [
            'creados' => 0,
            'omitidos' => 0,
            'errores' => [],
            'filas' => [],
        ];

        $archivosImagen = $this->listarImagenes($carpetaOficina);
        $marcadoresSinFoto = $this->listarMarcadoresSinFoto($carpetaOficina);

        foreach ($archivosImagen as $archivo) {
            $nombreArchivo = $archivo->getFilename();
            $repeticiones = max(1, $this->repeticionesPorArchivo[$nombreArchivo] ?? 1);

            for ($indice = 1; $indice <= $repeticiones; $indice++) {
                $this->procesarItem(
                    $nombreArchivo,
                    $archivo,
                    $oficina,
                    $usuario,
                    $omitirContiene,
                    $observacionesAsignacion,
                    $dryRun,
                    $resultado,
                    conImagen: true,
                    indiceUnidadForzado: $repeticiones > 1 ? $indice : null,
                );
            }
        }

        foreach ($marcadoresSinFoto as $marcador) {
            $this->procesarItem(
                $marcador->getFilename(),
                null,
                $oficina,
                $usuario,
                $omitirContiene,
                $observacionesAsignacion,
                $dryRun,
                $resultado,
                conImagen: false,
            );
        }

        return $resultado;
    }

    /**
     * @param  array<int, string>  $omitirContiene
     * @param  array{creados: int, omitidos: int, errores: list<string>, filas: list<array{archivo: string, producto_id: ?int, nombre: string, resultado: string}>}  $resultado
     */
    private function procesarItem(
        string $nombreArchivo,
        ?SplFileInfo $archivo,
        Oficina $oficina,
        User $usuario,
        array $omitirContiene,
        ?string $observacionesAsignacion,
        bool $dryRun,
        array &$resultado,
        bool $conImagen,
        ?int $indiceUnidadForzado = null,
    ): void {
            $nombreProducto = $this->nombreProductoDesdeArchivo($nombreArchivo);
            $indiceDesdeArchivo = $indiceUnidadForzado
                ?? $this->indicesPorArchivo[$nombreArchivo]
                ?? $this->indiceUnidadDesdeArchivo($nombreArchivo);
            $indiceForzado = $indiceUnidadForzado !== null
                || isset($this->indicesPorArchivo[$nombreArchivo]);

            if ($this->debeOmitirArchivo($nombreArchivo, $nombreProducto, $omitirContiene)) {
                $resultado['omitidos']++;
                $resultado['filas'][] = [
                    'archivo' => $nombreArchivo,
                    'producto_id' => null,
                    'nombre' => $nombreProducto,
                    'resultado' => 'Omitido',
                ];

                return;
            }

            $plantilla = $this->resolverPlantilla($nombreProducto, $nombreArchivo);
            if ($plantilla === null) {
                $resultado['errores'][] = "Sin plantilla para: {$nombreArchivo} (buscado: {$nombreProducto})";
                $resultado['filas'][] = [
                    'archivo' => $nombreArchivo,
                    'producto_id' => null,
                    'nombre' => $nombreProducto,
                    'resultado' => 'Sin plantilla',
                ];

                return;
            }

            $overrides = $this->resolverOverridesCatalogo($nombreProducto, $nombreArchivo);
            $nombreEnOficina = $overrides['nombre'] ?? $plantilla->nombre;

            $indiceUnidad = $this->resolverIndiceUnidadEnOficina(
                $oficina->id,
                $nombreEnOficina,
                $indiceDesdeArchivo,
                $indiceForzado,
            );

            if ($this->cupoUnidadOcupadoEnOficina($oficina->id, $nombreEnOficina, $indiceUnidad)) {
                $resultado['omitidos']++;
                $resultado['filas'][] = [
                    'archivo' => $nombreArchivo,
                    'producto_id' => null,
                    'nombre' => $nombreEnOficina,
                    'resultado' => 'Ya existe unidad #'.$indiceUnidad.' en oficina',
                ];

                return;
            }

            if ($dryRun) {
                $resultado['creados']++;
                $resultado['filas'][] = [
                    'archivo' => $nombreArchivo,
                    'producto_id' => null,
                    'nombre' => $nombreEnOficina,
                    'resultado' => 'Simulación · plantilla #'.$plantilla->id
                        .($overrides !== [] ? ' · catálogo nuevo '.$overrides['codigo_barras'] : '')
                        .($indiceUnidad > 1 ? ' · unidad '.$indiceUnidad : '')
                        .($conImagen ? '' : ' · sin imagen'),
                ];

                return;
            }

            try {
                $fichaUnidad = $this->fichasPorArchivo[$nombreArchivo] ?? [];
                $producto = DB::transaction(function () use ($plantilla, $oficina, $usuario, $archivo, $observacionesAsignacion, $conImagen, $overrides, $fichaUnidad) {
                    $producto = $this->crearProductoDesdePlantilla($plantilla, $oficina, $overrides, $fichaUnidad);
                    $this->asignarProductosTrasIngresoAction->execute(
                        $usuario,
                        $oficina->id,
                        [$producto],
                        $observacionesAsignacion ?? 'Alta patrimonial desde fotos de oficina'
                    );
                    if ($conImagen && $archivo !== null) {
                        $this->productoImagenService->guardarDesdeArchivoLocal(
                            $producto,
                            $archivo->getPathname(),
                            'restaurada_'.$producto->id,
                        );
                    }

                    return $producto->fresh();
                });

                $resultado['creados']++;
                $resultado['filas'][] = [
                    'archivo' => $nombreArchivo,
                    'producto_id' => $producto->id,
                    'nombre' => $producto->nombre,
                    'resultado' => ($conImagen ? 'OK' : 'OK · sin imagen')
                        .($indiceUnidad > 1 ? ' · unidad '.$indiceUnidad : ''),
                ];
            } catch (\Throwable $e) {
                $resultado['errores'][] = "{$nombreArchivo}: ".$e->getMessage();
                $resultado['filas'][] = [
                    'archivo' => $nombreArchivo,
                    'producto_id' => null,
                    'nombre' => $plantilla->nombre,
                    'resultado' => 'Error: '.$e->getMessage(),
                ];
            }
    }

    /**
     * @return list<SplFileInfo>
     */
    private function listarMarcadoresSinFoto(string $carpeta): array
    {
        return collect(File::files($carpeta))
            ->filter(fn (SplFileInfo $archivo) => strtolower($archivo->getExtension()) === 'txt')
            ->sortBy(fn (SplFileInfo $archivo) => $archivo->getFilename())
            ->values()
            ->all();
    }
    /**
     * @return list<SplFileInfo>
     */
    private function listarImagenes(string $carpeta): array
    {
        $extensiones = config('producto_imagen.mimes', ['jpg', 'jpeg', 'png', 'webp']);

        return collect(File::files($carpeta))
            ->filter(fn (SplFileInfo $archivo) => in_array(
                strtolower($archivo->getExtension()),
                $extensiones,
                true
            ))
            ->sortBy(fn (SplFileInfo $archivo) => sprintf(
                '%s|%03d|%s',
                $this->normalizarClaveTexto($this->nombreProductoDesdeArchivo($archivo->getFilename())),
                $this->indicesPorArchivo[$archivo->getFilename()]
                    ?? $this->indiceUnidadDesdeArchivo($archivo->getFilename()),
                mb_strtolower($archivo->getFilename()),
            ))
            ->values()
            ->all();
    }

    private function nombreProductoDesdeMarcador(string $filename): string
    {
        return trim(pathinfo($filename, PATHINFO_FILENAME));
    }

    /**
     * Quita sufijos de estado físico, programa y copias accidentales para leer nombre e índice.
     */
    private function quitarSufijoEstadoFisico(string $base): string
    {
        $base = trim((string) preg_replace('/\s*-\s*copia\s*$/iu', '', $base));
        $base = trim((string) preg_replace('/\s*\(\s*copia\s*\)\s*$/iu', '', $base));
        $base = trim((string) preg_replace('/\s*\(\s*estado\s+mal[oa]\s*\)\s*$/iu', '', $base));
        $base = trim((string) preg_replace('/\s*\(\s*mal[oa]\s*\)\s*$/iu', '', $base));
        $base = trim((string) preg_replace('/\s*\(\s*regular\s*\)\s*$/iu', '', $base));
        $base = trim((string) preg_replace('/\s*\(\s*programa\s*\)\s*$/iu', '', $base));

        return $base;
    }

    private function indiceUnidadDesdeArchivo(string $filename): int
    {
        $base = $this->quitarSufijoEstadoFisico(pathinfo($filename, PATHINFO_FILENAME));

        if (preg_match('/\s+id\s+(\d+)\s*$/iu', $base, $coincidencias)) {
            return max(1, (int) $coincidencias[1]);
        }

        $sufijoCompacto = $this->sufijoUnidadCompactoEnArchivo($base);
        if ($sufijoCompacto !== null) {
            return $sufijoCompacto;
        }

        if (preg_match('/\s+(\d+)\s*$/', $base, $coincidencias)) {
            $numero = (int) $coincidencias[1];

            if ($numero >= 2 && $numero <= 99) {
                return $numero;
            }
        }

        return 1;
    }

    private function numeroSufijoUnidadEnArchivo(string $base): ?int
    {
        $base = $this->quitarSufijoEstadoFisico($base);

        if (preg_match('/\s+id\s+(\d+)\s*$/iu', $base, $coincidencias)) {
            return max(1, (int) $coincidencias[1]);
        }

        $sufijoCompacto = $this->sufijoUnidadCompactoEnArchivo($base);
        if ($sufijoCompacto !== null) {
            return $sufijoCompacto;
        }

        if (preg_match('/\s+(\d+)\s*$/', $base, $coincidencias)) {
            $numero = (int) $coincidencias[1];

            if ($numero >= 2 && $numero <= 99) {
                return $numero;
            }
        }

        if (preg_match('/\s+1\s*$/', $base)) {
            return 1;
        }

        return null;
    }

    private function sufijoUnidadCompactoEnArchivo(string $base): ?int
    {
        if (! preg_match('/^(.*\s)?([a-záéíóúñ]+)(\d{1,2})$/iu', $base, $coincidencias)) {
            return null;
        }

        $palabra = $coincidencias[2];
        if (preg_match('/butacas$/iu', $palabra)) {
            return null;
        }

        $numero = (int) $coincidencias[3];
        if ($numero < 1 || $numero > 20) {
            return null;
        }

        return $numero;
    }

    private function quitarSufijoUnidadCompacto(string $base): string
    {
        if (! preg_match('/^(.*\s)?([a-záéíóúñ]+)(\d{1,2})$/iu', $base, $coincidencias)) {
            return $base;
        }

        $palabra = $coincidencias[2];
        if (preg_match('/butacas$/iu', $palabra)) {
            return $base;
        }

        $numero = (int) $coincidencias[3];
        if ($numero < 1 || $numero > 20) {
            return $base;
        }

        return trim(($coincidencias[1] ?? '').$palabra);
    }

    private function nombreProductoDesdeArchivo(string $filename): string
    {
        $base = $this->quitarSufijoEstadoFisico(pathinfo($filename, PATHINFO_FILENAME));
        $sufijoUnidad = $this->numeroSufijoUnidadEnArchivo($base);

        if ($sufijoUnidad !== null) {
            if (preg_match('/\s+id\s+(\d+)\s*$/iu', $base)) {
                $base = trim((string) preg_replace('/\s+id\s+\d+\s*$/iu', '', $base));
            } elseif ($this->sufijoUnidadCompactoEnArchivo($base) !== null) {
                $base = $this->quitarSufijoUnidadCompacto($base);
            } elseif ($sufijoUnidad === 1) {
                $base = trim((string) preg_replace('/\s+1\s*$/', '', $base));
            } else {
                $base = trim((string) preg_replace('/\s+\d+\s*$/', '', $base));
            }
        }

        return trim($base);
    }

    /**
     * @param  array<int, string>  $omitirContiene
     */
    private function debeOmitirArchivo(string $nombreArchivo, string $nombreProducto, array $omitirContiene): bool
    {
        $texto = mb_strtolower($nombreArchivo.' '.$nombreProducto);

        foreach ($omitirContiene as $fragmento) {
            $fragmento = mb_strtolower(trim($fragmento));
            if ($fragmento !== '' && str_contains($texto, $fragmento)) {
                return true;
            }
        }

        return false;
    }

    private function buscarPlantillaPorNombre(string $nombreBuscado): ?Producto
    {
        $clave = $this->normalizarClaveTexto($nombreBuscado);

        return Producto::query()
            ->where('tipo', 'tangible')
            ->orderBy('id')
            ->get()
            ->first(fn (Producto $producto) => $this->normalizarClaveTexto((string) $producto->nombre) === $clave)
            ?? $this->buscarPlantillaPorNombreRelajado($nombreBuscado);
    }

    /**
     * @return array{nombre: string, codigo_barras: string, plantilla_base_id: int}|null
     */
    private function resolverConfigCatalogo(string $nombreProducto, string $nombreArchivo = ''): ?array
    {
        if ($nombreArchivo !== '' && isset($this->catalogosPorArchivo[$nombreArchivo])) {
            return $this->catalogosPorArchivo[$nombreArchivo];
        }

        return $this->resolverConfigCatalogoNuevo($nombreProducto);
    }

    /**
     * @return array{nombre: string, codigo_barras: string, plantilla_base_id: int}|null
     */
    private function resolverConfigCatalogoNuevo(string $nombreArchivo): ?array
    {
        $clave = $this->normalizarClaveTexto($nombreArchivo);

        foreach ($this->catalogosNuevos as $claveArchivo => $config) {
            if (str_starts_with($claveArchivo, '_contains:')) {
                $needle = $this->normalizarClaveTexto(substr($claveArchivo, strlen('_contains:')));
                if (str_contains($clave, $needle)) {
                    return $config;
                }

                continue;
            }

            if ($this->normalizarClaveTexto($claveArchivo) === $clave) {
                return $config;
            }
        }

        return null;
    }

    /**
     * @return array{nombre?: string, codigo_barras?: string}
     */
    private function resolverOverridesCatalogo(string $nombreProducto, string $nombreArchivo = ''): array
    {
        $config = $this->resolverConfigCatalogo($nombreProducto, $nombreArchivo);
        if ($config === null) {
            return [];
        }

        return [
            'nombre' => $config['nombre'],
            'codigo_barras' => $config['codigo_barras'],
        ];
    }

    private function resolverPlantilla(string $nombreProducto, string $nombreArchivo = ''): ?Producto
    {
        $config = $this->resolverConfigCatalogo($nombreProducto, $nombreArchivo);
        if ($config !== null) {
            $referencia = Producto::referenciaCatalogoPorIdentificador('tangible', $config['codigo_barras']);
            if ($referencia !== null) {
                return $referencia;
            }

            return Producto::query()->find($config['plantilla_base_id']);
        }

        $nombrePlantilla = $this->resolverNombrePlantilla($nombreProducto);

        return $this->buscarPlantillaPorNombre($nombrePlantilla);
    }

    private function resolverNombrePlantilla(string $nombreArchivo): string
    {
        $clave = $this->normalizarClaveTexto($nombreArchivo);

        $aliasPorDefecto = [
            'impresora epson' => 'Impresora',
            'pizarra blanca generica' => 'pizarra',
            'mouse' => 'Mouse',
            'escritorio de madera con 2 cajones' => 'escritorio',
            'escritorio con mampara generico' => 'escritorio',
            'escritorio color crema' => 'escritorio',
            'escritorio sin mampara' => 'escritorio',
            'escritorio con mampara' => 'escritorio',
            'estanteria con 4 butacas' => 'estante',
            'estanteria 4 butacas' => 'estante',
            'estanteria 5 butacas' => 'estante',
            'estanteria con puerta 4 butacas' => 'estante',
            'estanteria 4 butacas1' => 'estante',
            'estante alto' => 'estante',
            'estanteria pequeña' => 'estante',
            'estante pequeña' => 'estante',
            'mesa pequena' => 'mesa pequeña',
            'mesa pequeña' => 'mesa pequeña',
            'sillas unidas' => 'sillas unidas',
            'sillas unidas 3' => 'sillas unidas',
            'sillas unidas 4' => 'sillas unidas',
            'sillas unidas 5' => 'sillas unidas',
            'maquina de escribir' => 'maquina de escribir',
            'caja de seguridad' => 'caja de seguridad',
            'mesa plegable' => 'mesa plegable',
            'corchetera(estado mala)' => 'corchetera',
            'pc all in one 2 (estado malo)' => 'PC-ALL-IN-ONE',
            'teclado 2 (estado malo)' => 'teclado',
            'totem' => 'totem',
            'extintor' => 'extintor',
            'camara' => 'camara',
            'estandarte' => 'estandarte',
            'podio' => 'podio',
            'mesa de mezclas' => 'mesa de mezcla',
            'mesa de mezcla' => 'mesa de mezcla',
            'microfono' => 'microfono',
            'estabilizador' => 'estabilizador',
            'pc' => 'pc',
            'silla' => 'silla oficina',
            'refrigerador pequeno' => 'refrigerador',
            'refrigerador pequeño' => 'refrigerador',
            'silla ergonomcia' => 'silla ergonomica',
            'telfono ip' => 'Telefono IP',
            'corechetera' => 'corchetera',
            'corcheterra' => 'corchetera',
            'caja fuerte' => 'caja de seguridad',
            'panel' => 'paneles',
            'calculadora' => 'calculadora',
            'estanteria' => 'estante',
            'proyector' => 'proyector',
            'penton' => 'penton',
            'notebook' => 'notebook',
            'monitor' => 'monitor',
            'paneles central telefonica' => 'paneles',
            'paneles' => 'paneles',
            'escritorio meson' => 'escritorio',
            'estante 4 butacas' => 'estante',
            'estante con puertas 4 butacas' => 'estante',
            'estante 2 puertas 4 butacas' => 'estante',
            'estanteria de 2 cajones' => 'estante',
            'estanteria con 2 cajones' => 'estante',
            'estanteria con 3 cajones' => 'estante',
            'estanteria con 4 cajones' => 'estante',
            'estante 2 puertas' => 'estante',
            'estante con 2 puertas generico' => 'estante',
            'estante 2 puertas gris' => 'estante',
            'mueble de madera con 3 cajones pequeño' => 'mueble pequeño',
            'mueble 2 puertas pequeño' => 'mueble pequeño',
            'mueble 2 puetas pequeño' => 'mueble pequeño',
            'silla ergonomica generica' => 'silla ergonomica',
            'silla de oficina generica' => 'silla oficina',
            'silla de oficina' => 'silla oficina',
            'silla oficina' => 'silla oficina',
            'silla de oficina1' => 'silla oficina',
            'silla de oficina2' => 'silla oficina',
            'silla de oficina generica con respaldo negro' => 'silla oficina',
            'pc all in one' => 'PC-ALL-IN-ONE',
            'pc all in on' => 'PC-ALL-IN-ONE',
            'basuero' => 'basurero',
            'trituradora de papel' => 'Trituradora de papel',
            'aire acondicionado' => 'Aire Acondicionado',
            'plotter' => 'plotter',
            'pizarra 1' => 'pizarra',
            'caballete' => 'caballete',
            'silla pequena' => 'silla pequeña',
            'silla pequeña' => 'silla pequeña',
            'telon' => 'telon',
            'televisor' => 'Smart TV',
            'mouse (estado malo)' => 'Mouse',
            'teclado (estado malo)' => 'teclado',
            'pc all in one (estado malo)' => 'PC-ALL-IN-ONE',
            'pc all in one(malo)' => 'PC-ALL-IN-ONE',
            'plotter modelo (hp designjet t830 mfp)' => 'plotter',
            'casco de seguridad' => 'casco de seguridad',
            'tablet' => 'tablet',
            'foco' => 'foco',
            'servidor' => 'servidor',
            'audifonos' => 'audifonos',
            'sistema de alimentacion ininterrumpida' => 'ups',
            'pedal de reactimetria' => 'pedal de reactimetria',
            'consola psicotecnica' => 'consola psicotecnica',
            'visiometro' => 'visiometro',
            'impresora 5 (estado mala)' => 'Impresora',
            'impresora 6 (estado mala)' => 'Impresora',
            'impresora 7 (estado mala)' => 'Impresora',
            'impresora(mala)' => 'Impresora',
            'impresora (mala)' => 'Impresora',
            'impresora hp officejet pro 8600' => 'Impresora',
            'impresora hp officejet pro' => 'Impresora',
            'ventilador con soporte' => 'ventilador',
            'silla egonomica' => 'silla ergonomica',
            'nbr' => 'NBR',
            'telefono ip' => 'Telefono IP',
            'esccritorio' => 'escritorio',
            'silla unida' => 'sillas unidas',
            'modulo de llamado' => 'modulo de llamado',
            'radio' => 'Walkie-talkie',
            'gps' => 'gps',
            'taquillera' => 'taquillera',
            'odometro de rueda' => 'odometro de rueda',
            'laminadora' => 'laminadora',
            'parlante' => 'parlante',
            'batidora' => 'batidora',
            'cocina modular' => 'cocina modular',
            'hervidor' => 'hervidor',
            'silla comedor' => 'silla comedor',
            'microondas' => 'microondas',
            'tripode' => 'tripode',
            'baul' => 'baul',
            'receptor de microfonos modelo beyerdynamic quinta cu' => 'receptor de microfonos',
            'telon (marca quartet)' => 'telon',
            'gas de 15 kilos' => 'cilindro de gas',
            'gas de 5 kilos' => 'cilindro de gas',
            'estante (pequeno)' => 'estante',
            'estante (pequeño)' => 'estante',
        ];

        foreach (array_merge($aliasPorDefecto, $this->aliasPlantilla) as $desde => $hacia) {
            if ($this->normalizarClaveTexto($desde) === $clave) {
                return $hacia;
            }
        }

        return $nombreArchivo;
    }

    private function buscarPlantillaPorNombreRelajado(string $nombreBuscado): ?Producto
    {
        $palabrasBuscadas = array_values(array_filter(
            explode(' ', $this->normalizarClaveTexto($nombreBuscado)),
            fn (string $palabra) => mb_strlen($palabra) >= 3
        ));

        if ($palabrasBuscadas === []) {
            return null;
        }

        $mejor = null;
        $mejorPuntaje = 0;

        foreach (Producto::query()->where('tipo', 'tangible')->orderBy('id')->get() as $producto) {
            $palabrasPlantilla = array_values(array_filter(
                explode(' ', $this->normalizarClaveTexto((string) $producto->nombre)),
                fn (string $palabra) => mb_strlen($palabra) >= 3
            ));
            $coincidencias = count(array_intersect($palabrasBuscadas, $palabrasPlantilla));
            $puntaje = $coincidencias / max(count($palabrasBuscadas), count($palabrasPlantilla));

            if ($puntaje > $mejorPuntaje && $puntaje >= 0.75) {
                $mejorPuntaje = $puntaje;
                $mejor = $producto;
            }
        }

        return $mejor;
    }

    private function cupoUnidadOcupadoEnOficina(int $oficinaId, string $nombre, int $indiceUnidad): bool
    {
        return $this->contarUnidadesEnOficina($oficinaId, $nombre) >= $indiceUnidad;
    }

    private function contarUnidadesEnOficina(int $oficinaId, string $nombre): int
    {
        $clave = $this->normalizarClaveTexto($nombre);

        return Producto::query()
            ->whereHas('asignaciones', fn ($q) => $q->where('oficina_id', $oficinaId)->where('estado', 'activa'))
            ->get()
            ->filter(fn (Producto $producto) => $this->normalizarClaveTexto((string) $producto->nombre) === $clave)
            ->count();
    }

    private function resolverIndiceUnidadEnOficina(
        int $oficinaId,
        string $nombreEnOficina,
        int $indiceDesdeArchivo,
        bool $indiceForzado,
    ): int {
        if ($indiceForzado) {
            return $indiceDesdeArchivo;
        }

        if ($this->nombrePermiteMultiplesUnidadesSinSufijo($nombreEnOficina)) {
            return $this->contarUnidadesEnOficina($oficinaId, $nombreEnOficina) + 1;
        }

        if ($indiceDesdeArchivo >= 2) {
            return $indiceDesdeArchivo;
        }

        return 1;
    }

    private function nombrePermiteMultiplesUnidadesSinSufijo(string $nombreEnOficina): bool
    {
        return $this->normalizarClaveTexto($nombreEnOficina) === 'smart tv';
    }

    /**
     * @param  array{nombre?: string, codigo_barras?: string}  $overrides
     * @param  array{marca?: string, descripcion?: string, estado_fisico?: string}  $fichaUnidad
     */
    private function crearProductoDesdePlantilla(Producto $plantilla, Oficina $oficina, array $overrides = [], array $fichaUnidad = []): Producto
    {
        $identificador = (string) ($overrides['codigo_barras'] ?? $plantilla->codigo_barras ?? 'LEG-'.now()->format('YmdHis'));
        $vidaUtil = ModalidadIngresoProducto::mesesVidaUtilPatrimonioHistorico();
        $fechaVen = now()->addDays(ModalidadIngresoProducto::diasVidaUtilPatrimonioHistorico())->toDateString();

        if (isset($fichaUnidad['descripcion']) && trim((string) $fichaUnidad['descripcion']) !== '') {
            $descripcion = trim((string) $fichaUnidad['descripcion']);
        } else {
            $descripcion = trim((string) ($plantilla->descripcion ?? ''));
        }

        $marca = isset($fichaUnidad['marca']) && trim((string) $fichaUnidad['marca']) !== ''
            ? trim((string) $fichaUnidad['marca'])
            : (filled($plantilla->marca) ? (string) $plantilla->marca : 'desconocida');

        $estadoFisico = isset($fichaUnidad['estado_fisico']) && trim((string) $fichaUnidad['estado_fisico']) !== ''
            ? trim((string) $fichaUnidad['estado_fisico'])
            : (filled($plantilla->estado_fisico) ? (string) $plantilla->estado_fisico : 'bueno');

        if (! in_array($estadoFisico, ['bueno', 'regular', 'malo'], true)) {
            $estadoFisico = 'bueno';
        }

        $stockMinimo = (int) ($plantilla->stock_minimo ?? 0);
        if (isset($overrides['codigo_barras']) && trim((string) $overrides['codigo_barras']) !== '') {
            $referenciaCatalogo = Producto::referenciaCatalogoPorIdentificador(
                'tangible',
                (string) $overrides['codigo_barras'],
            );
            // Identificador de catálogo nuevo: stock mínimo 0 (no heredar el de la plantilla base).
            $stockMinimo = $referenciaCatalogo === null
                ? 0
                : max(0, (int) ($referenciaCatalogo->stock_minimo ?? 0));
        }

        return Producto::create([
            'tipo' => 'tangible',
            'es_fungible' => (bool) $plantilla->es_fungible,
            'es_hechizo' => (bool) $plantilla->es_hechizo,
            'codigo_barras' => $identificador,
            'nombre' => $overrides['nombre'] ?? $plantilla->nombre,
            'descripcion' => $descripcion !== '' ? $descripcion : null,
            'categoria_id' => $plantilla->categoria_id,
            'proveedor_id' => null,
            'departamento_id' => null,
            'oficina_id' => null,
            'cantidad_agregada' => 1,
            'stock_minimo' => $stockMinimo,
            'unidad_medida' => $plantilla->unidad_medida ?? 'unidad',
            'precio_compra' => $plantilla->precio_compra,
            'precio_unitario' => $plantilla->precio_unitario ?? $plantilla->precio_compra,
            'precio_total_lote' => $plantilla->precio_unitario ?? $plantilla->precio_compra,
            'estado' => 'disponible',
            'estado_fisico' => $estadoFisico,
            'fecha_adquisicion' => null,
            'vida_util' => $vidaUtil,
            'fecha_vencimiento' => $fechaVen,
            'marca' => $marca,
            'numero_serie' => null,
            'lote' => null,
            'lote_id' => null,
            'ubicacion_fisica' => 'oficina',
            'origen_ingreso' => 'patrimonio_historico',
        ]);
    }

    private function normalizarClaveTexto(string $texto): string
    {
        $texto = Str::ascii(mb_strtolower(trim($texto)));
        $texto = (string) preg_replace('/^oficina\s+/', '', $texto);
        $texto = (string) preg_replace('/\s+/', ' ', $texto);

        return trim($texto);
    }
}
