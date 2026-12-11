<?php

declare(strict_types=1);

namespace App\Actions\Inventario;

use App\Models\Oficina;
use App\Models\SolicitudTraspasoProducto;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RechazarSolicitudTraspasoEncargadoOrigenAction
{
    /**
     * @throws RuntimeException
     */
    public function execute(SolicitudTraspasoProducto $solicitud, User $encargado, string $observacionRechazo): void
    {
        if ($solicitud->estado !== 'pendiente_encargado') {
            throw new RuntimeException('La solicitud ya fue procesada por el encargado de origen.');
        }

        DB::transaction(function () use ($solicitud, $encargado, $observacionRechazo): void {
            $solicitud = SolicitudTraspasoProducto::query()
                ->whereKey($solicitud->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($solicitud->estado !== 'pendiente_encargado') {
                throw new RuntimeException('La solicitud ya fue procesada por el encargado de origen.');
            }

            $oficinaOrigen = Oficina::query()->whereKey($solicitud->oficina_origen_id)->first();
            if ($oficinaOrigen === null || (int) $oficinaOrigen->id_encargado !== (int) $encargado->id) {
                throw new RuntimeException('Solo el encargado de la oficina de origen puede rechazar esta solicitud.');
            }

            $solicitud->update([
                'estado' => 'rechazada',
                'revisado_encargado_id' => $encargado->id,
                'fecha_revision_encargado' => now(),
                'observacion_rechazo' => $observacionRechazo,
                'procesada_at' => now(),
            ]);
        });
    }
}
