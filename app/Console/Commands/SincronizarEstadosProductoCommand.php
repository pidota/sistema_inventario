<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Producto;
use Illuminate\Console\Command;

final class SincronizarEstadosProductoCommand extends Command
{
    protected $signature = 'inventario:sincronizar-estados-productos';

    protected $description = 'Alinea productos.estado con las asignaciones activas en oficinas';

    public function handle(): int
    {
        $this->info('Sincronizando estados patrimoniales con custodia en oficinas...');

        $actualizados = Producto::sincronizarEstadosPatrimonialesMasivo();

        $this->info("Listo. {$actualizados} unidad(es) actualizada(s).");

        return self::SUCCESS;
    }
}
