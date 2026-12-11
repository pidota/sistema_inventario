<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Producto;
use App\Services\ProductoImagenService;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;

class ConvertirImagenesWebpCommand extends Command
{
    protected $signature = 'inventario:convertir-imagenes-webp
                            {--dry-run : Solo muestra qué haría, sin convertir}
                            {--force : Sin confirmación interactiva}
                            {--desde-id= : Solo productos con id >= este valor}
                            {--hasta-id= : Solo productos con id <= este valor}';

    protected $description = 'Convierte imágenes de productos existentes (JPEG/PNG) a WebP optimizado y actualiza la BD';

    public function handle(ProductoImagenService $imagenService): int
    {
        if ($imagenService->extensionSalidaOptimizada() !== 'webp') {
            $this->error('PHP no tiene soporte WebP (imagewebp). No se puede convertir.');

            return self::FAILURE;
        }

        $dryRun = (bool) $this->option('dry-run');
        $desdeId = $this->option('desde-id') !== null ? (int) $this->option('desde-id') : null;
        $hastaId = $this->option('hasta-id') !== null ? (int) $this->option('hasta-id') : null;

        $query = Producto::query()
            ->whereNotNull('imagen')
            ->where('imagen', '!=', '');

        if ($desdeId !== null) {
            $query->where('id', '>=', $desdeId);
        }
        if ($hastaId !== null) {
            $query->where('id', '<=', $hastaId);
        }

        /** @var Collection<string, Collection<int, Producto>> $porRuta */
        $porRuta = $query
            ->get(['id', 'nombre', 'imagen'])
            ->groupBy(fn (Producto $p) => (string) $p->imagen);

        $aConvertir = $porRuta->filter(
            fn (Collection $_, string $ruta) => ! str_ends_with(strtolower($ruta), '.webp')
        );

        if ($aConvertir->isEmpty()) {
            $this->info('No hay imágenes pendientes de convertir a WebP.');

            return self::SUCCESS;
        }

        $this->info('Rutas únicas a convertir: '.$aConvertir->count());
        $this->info('Productos afectados: '.$aConvertir->sum(fn (Collection $g) => $g->count()));

        if ($dryRun) {
            $this->warn('Modo simulación (--dry-run).');
        } elseif (! $this->option('force') && ! $this->confirm('¿Convertir estas imágenes a WebP?')) {
            $this->warn('Cancelado.');

            return self::SUCCESS;
        }

        $filas = [];
        $convertidas = 0;
        $omitidas = 0;
        $errores = 0;
        $bytesAntes = 0;
        $bytesDespues = 0;

        foreach ($aConvertir as $rutaAntigua => $productosGrupo) {
            $representante = $productosGrupo->first();
            $ids = $productosGrupo->pluck('id')->implode(', ');

            if ($dryRun) {
                $filas[] = [
                    $rutaAntigua,
                    '#'.$representante?->id,
                    $productosGrupo->count(),
                    '—',
                    '—',
                    'Simulación',
                ];

                continue;
            }

            try {
                $resultado = $imagenService->convertirRutaRelativaAWebp($rutaAntigua);
                $rutaNueva = $resultado['ruta_nueva'];

                if ($resultado['convertido']) {
                    Producto::query()
                        ->where('imagen', $rutaAntigua)
                        ->update(['imagen' => $rutaNueva]);

                    $convertidas++;
                    $bytesAntes += $resultado['bytes_antes'];
                    $bytesDespues += $resultado['bytes_despues'];
                    $ahorro = $this->formatearBytes($resultado['bytes_antes'] - $resultado['bytes_despues']);

                    $filas[] = [
                        $rutaAntigua,
                        '#'.$representante?->id,
                        $productosGrupo->count(),
                        $this->formatearBytes($resultado['bytes_antes']),
                        $this->formatearBytes($resultado['bytes_despues']),
                        'OK · -'.$ahorro,
                    ];
                } else {
                    $omitidas++;
                    $filas[] = [
                        $rutaAntigua,
                        '#'.$representante?->id,
                        $productosGrupo->count(),
                        $this->formatearBytes($resultado['bytes_antes']),
                        $this->formatearBytes($resultado['bytes_despues']),
                        'Ya WebP',
                    ];
                }
            } catch (\Throwable $e) {
                $errores++;
                $filas[] = [
                    $rutaAntigua,
                    '#'.$representante?->id,
                    $productosGrupo->count(),
                    '—',
                    '—',
                    'Error: '.$e->getMessage(),
                ];
            }
        }

        if ($filas !== []) {
            $this->table(
                ['Ruta anterior', 'Ref.', 'Productos', 'Antes', 'Después', 'Resultado'],
                $filas,
            );
        }

        $this->newLine();
        if ($dryRun) {
            $this->info('Simulación: '.$aConvertir->count().' ruta(s) se convertirían.');
        } else {
            $ahorroTotal = $bytesAntes - $bytesDespues;
            $this->info("Convertidas: {$convertidas} · Omitidas: {$omitidas} · Errores: {$errores}");
            if ($ahorroTotal > 0) {
                $this->info('Espacio ahorrado: '.$this->formatearBytes($ahorroTotal));
            }
        }

        return $errores > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function formatearBytes(int $bytes): string
    {
        if ($bytes < 1024) {
            return $bytes.' B';
        }
        if ($bytes < 1024 * 1024) {
            return round($bytes / 1024, 1).' KB';
        }

        return round($bytes / (1024 * 1024), 2).' MB';
    }
}
