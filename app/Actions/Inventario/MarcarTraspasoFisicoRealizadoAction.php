<?php

declare(strict_types=1);

namespace App\Actions\Inventario;

use App\Models\SolicitudTraspasoProducto;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MarcarTraspasoFisicoRealizadoAction
{
    /**
     * @throws RuntimeException
     */
    public function execute(SolicitudTraspasoProducto $solicitud, User $encargadoInventario): void
    {
        if ($solicitud->estado !== 'aprobada') {
            throw new RuntimeException('Solo se puede marcar como realizado un traspaso ya autorizado.');
        }

        if ($solicitud->traspaso_fisico_realizado) {
            throw new RuntimeException('Este traspaso físico ya fue marcado como realizado.');
        }

        DB::transaction(function () use ($solicitud, $encargadoInventario): void {
            $solicitud = SolicitudTraspasoProducto::query()
                ->whereKey($solicitud->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($solicitud->estado !== 'aprobada' || $solicitud->traspaso_fisico_realizado) {
                throw new RuntimeException('La solicitud ya no puede marcarse como realizada.');
            }

            $solicitud->update([
                'traspaso_fisico_realizado' => true,
                'traspaso_fisico_realizado_at' => now(),
                'traspaso_fisico_realizado_por_id' => $encargadoInventario->id,
            ]);
        });
    }
}
