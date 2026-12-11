<?php

namespace App\Actions\Inventario;

use App\Models\Producto;
use App\Models\ProductoOficina;
use App\Models\SalidaTemporalProducto;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RegistrarRetornoSalidaTemporalProductoAction
{
    public function execute(SalidaTemporalProducto $salida, User $encargado, ?string $observacionRetorno): void
    {
        DB::transaction(function () use ($salida, $encargado, $observacionRetorno): void {
            $salida = SalidaTemporalProducto::query()
                ->whereKey($salida->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($salida->estado, ['autorizada', 'vencida'], true)) {
                throw new RuntimeException('Solo se puede registrar retorno para salidas autorizadas o vencidas.');
            }

            $asignacion = ProductoOficina::query()->whereKey($salida->producto_oficina_id)->lockForUpdate()->first();
            if ($asignacion === null) {
                throw new RuntimeException('La asignación asociada ya no existe.');
            }

            if ((int) $salida->producto_id !== (int) $asignacion->producto_id) {
                throw new RuntimeException('Inconsistencia detectada: producto de salida no coincide con su asignación.');
            }

            $producto = Producto::query()->whereKey($asignacion->producto_id)->lockForUpdate()->first();
            if ($producto !== null) {
                $producto->update([
                    'ubicacion_fisica' => 'oficina',
                ]);
            }

            $salida->update([
                'estado' => 'retornada',
                'autorizado_por_id' => $encargado->id,
                'fecha_retorno' => now(),
                'observacion_retorno' => $observacionRetorno ? trim($observacionRetorno) : null,
            ]);
        });
    }
}
