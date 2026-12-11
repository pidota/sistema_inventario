<?php

namespace App\Actions\Inventario;

use App\Models\Producto;
use App\Models\User;
use App\Services\InventarioAsignacionService;
use Illuminate\Support\Facades\DB;

final class AsignarProductosTrasIngresoAction
{
    public function __construct(
        private readonly InventarioAsignacionService $inventarioAsignacionService
    ) {}

    /**
     * @param  array<int, Producto>  $productosCreados
     */
    public function execute(User $usuario, int $oficinaId, array $productosCreados, ?string $observaciones = null): string
    {
        if ($productosCreados === []) {
            throw new \RuntimeException('No hay productos para asignar a la oficina.');
        }

        return DB::transaction(function () use ($usuario, $oficinaId, $productosCreados, $observaciones): string {
            $asignados = 0;

            foreach ($productosCreados as $producto) {
                if (! $producto instanceof Producto) {
                    continue;
                }

                $this->inventarioAsignacionService->guardarAsignacion($usuario, [
                    'producto_id' => $producto->id,
                    'oficina_id' => $oficinaId,
                    'cantidad_asignada' => 1,
                    'observaciones' => $observaciones,
                ]);

                $asignados++;
            }

            return "Se asignaron {$asignados} unidad(es) a la oficina seleccionada.";
        });
    }
}
