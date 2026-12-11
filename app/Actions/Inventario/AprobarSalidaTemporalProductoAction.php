<?php

namespace App\Actions\Inventario;

use App\Models\Producto;
use App\Models\ProductoOficina;
use App\Models\SalidaTemporalProducto;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AprobarSalidaTemporalProductoAction
{
    public function execute(SalidaTemporalProducto $salida, User $encargado, ?string $comentario, string $firmaArchivo): void
    {
        if ($firmaArchivo === '') {
            throw new RuntimeException('No se pudo registrar la firma del encargado.');
        }

        DB::transaction(function () use ($salida, $encargado, $comentario, $firmaArchivo): void {
            $salida = SalidaTemporalProducto::query()
                ->whereKey($salida->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($salida->estado !== 'pendiente') {
                throw new RuntimeException('La solicitud ya fue procesada.');
            }

            $asignacion = ProductoOficina::query()->whereKey($salida->producto_oficina_id)->lockForUpdate()->first();
            if ($asignacion === null) {
                throw new RuntimeException('La asignación asociada ya no existe.');
            }

            if ((int) $salida->producto_id !== (int) $asignacion->producto_id) {
                throw new RuntimeException('Inconsistencia detectada: producto de salida no coincide con su asignación.');
            }

            $producto = Producto::query()->whereKey($asignacion->producto_id)->lockForUpdate()->first();
            if ($producto === null) {
                throw new RuntimeException('El bien asociado ya no existe.');
            }

            if ($producto->estado === 'pendiente_decreto_alta') {
                throw new RuntimeException('No se puede autorizar la salida de un bien pendiente de decreto de alta.');
            }

            $nota = trim((string) $comentario);
            $producto->update([
                'ubicacion_fisica' => 'salida_temporal',
                'observaciones_individual' => $nota !== ''
                    ? trim((string) $producto->observaciones_individual)."\n[Salida temporal autorizada] ".$nota
                    : trim((string) $producto->observaciones_individual),
            ]);

            $salida->update([
                'estado' => 'autorizada',
                'autorizado_por_id' => $encargado->id,
                'fecha_autorizacion' => now(),
                'firma_encargado' => $firmaArchivo,
                'observacion_rechazo' => null,
            ]);
        });
    }
}
