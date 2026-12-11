<?php

namespace App\Actions\Inventario;

use App\Models\SalidaTemporalProducto;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RechazarSalidaTemporalProductoAction
{
    public function execute(SalidaTemporalProducto $salida, User $encargado, string $observacion, string $firmaArchivo): void
    {
        if ($firmaArchivo === '') {
            throw new RuntimeException('No se pudo registrar la firma del encargado.');
        }

        DB::transaction(function () use ($salida, $encargado, $observacion, $firmaArchivo): void {
            $salida = SalidaTemporalProducto::query()
                ->whereKey($salida->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($salida->estado !== 'pendiente') {
                throw new RuntimeException('La solicitud ya fue procesada.');
            }

            $salida->update([
                'estado' => 'rechazada',
                'autorizado_por_id' => $encargado->id,
                'fecha_autorizacion' => now(),
                'observacion_rechazo' => trim($observacion),
                'firma_encargado' => $firmaArchivo,
            ]);
        });
    }
}
