<?php

declare(strict_types=1);

namespace App\Actions\Inventario;

use App\Models\Oficina;
use App\Models\SolicitudTraspasoProducto;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AprobarSolicitudTraspasoEncargadoOrigenAction
{
    /**
     * El encargado de la oficina origen envía la solicitud a revisión municipal.
     *
     * @throws RuntimeException
     */
    public function execute(SolicitudTraspasoProducto $solicitud, User $encargado, ?string $comentario): void
    {
        if ($solicitud->estado !== 'pendiente_encargado') {
            throw new RuntimeException('La solicitud ya fue procesada por el encargado de origen.');
        }

        DB::transaction(function () use ($solicitud, $encargado, $comentario): void {
            $solicitud = SolicitudTraspasoProducto::query()
                ->whereKey($solicitud->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($solicitud->estado !== 'pendiente_encargado') {
                throw new RuntimeException('La solicitud ya fue procesada por el encargado de origen.');
            }

            $oficinaOrigen = Oficina::query()->whereKey($solicitud->oficina_origen_id)->first();
            if ($oficinaOrigen === null || (int) $oficinaOrigen->id_encargado !== (int) $encargado->id) {
                throw new RuntimeException('Solo el encargado de la oficina de origen puede aprobar esta solicitud.');
            }

            $solicitud->update([
                'estado' => 'pendiente',
                'revisado_encargado_id' => $encargado->id,
                'fecha_revision_encargado' => now(),
                'comentario_revision_encargado' => $comentario,
            ]);
        });
    }
}
