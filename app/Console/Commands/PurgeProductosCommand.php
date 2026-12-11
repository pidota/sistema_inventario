<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PurgeProductosCommand extends Command
{
    protected $signature = 'inventario:purge-productos {--force : Ejecutar sin confirmación interactiva}';

    protected $description = 'Elimina todos los productos y sus registros relacionados (asignaciones, decretos, donaciones, remates, etc.)';

    /**
     * Orden: tablas hijas primero.
     *
     * @var list<string>
     */
    private array $tablasEnOrden = [
        'incidencias_inventario_seguimientos',
        'incidencias_inventario',
        'salidas_temporales_productos',
        'solicitudes_traspaso_productos',
        'solicitudes_baja_productos',
        'toma_inventario_detalles',
        'productos_remate',
        'remates',
        'productos_donacion',
        'donaciones',
        'decreto_producto',
        'decretos',
        'licencias',
        'historial_compras',
        'detalle_orden_compra',
        'productos_oficina',
        'producto_usuario',
        'productos',
        'lotes',
    ];

    public function handle(): int
    {
        if (! $this->option('force') && ! $this->confirm('¿Eliminar TODOS los productos y datos vinculados? Esta acción no se puede deshacer.')) {
            $this->warn('Operación cancelada.');

            return self::SUCCESS;
        }

        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
        }

        $eliminadas = 0;

        foreach ($this->tablasEnOrden as $tabla) {
            if (! Schema::hasTable($tabla)) {
                continue;
            }

            $count = DB::table($tabla)->count();
            DB::table($tabla)->truncate();
            $eliminadas += $count;
            $this->line("  · {$tabla}: {$count} registro(s)");
        }

        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }

        $this->newLine();
        $this->info("Purga completada. Se vaciaron las tablas de productos y relaciones (~{$eliminadas} filas en total).");
        $this->comment('Se conservan: usuarios, oficinas, categorías, proveedores y cabeceras de órdenes de compra (sin detalle).');

        return self::SUCCESS;
    }
}
