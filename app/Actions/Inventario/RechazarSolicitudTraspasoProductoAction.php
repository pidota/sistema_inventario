<?php

namespace App\Actions\Inventario;

use App\Models\SolicitudTraspasoProducto;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RechazarSolicitudTraspasoProductoAction
{
    /**
     * @throws RuntimeException
     */
    public function execute(SolicitudTraspasoProducto $solicitud, User $encargado, string $observacionRechazo, string $firmaArchivo): void
    {
        if ($solicitud->estado !== 'pendiente') {
            throw new RuntimeException('La solicitud ya fue procesada.');
        }

        if ($firmaArchivo === '') {
            throw new RuntimeException('No se pudo registrar la firma del encargado.');
        }

        DB::transaction(function () use ($solicitud, $encargado, $observacionRechazo, $firmaArchivo): void {
            $solicitud = SolicitudTraspasoProducto::query()
                ->whereKey($solicitud->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($solicitud->estado !== 'pendiente') {
                throw new RuntimeException('La solicitud ya fue procesada.');
            }

            $solicitud->update([
                'estado' => 'rechazada',
                'autorizado_por_id' => $encargado->id,
                'observacion_rechazo' => $observacionRechazo,
                'firma_encargado' => $firmaArchivo,
                'comentario_encargado' => null,
                'procesada_at' => now(),
            ]);
        });
    }
}
