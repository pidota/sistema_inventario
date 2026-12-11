<?php

declare(strict_types=1);

namespace App\Actions\Inventario;

use App\Models\OrdenCompra;
use App\Models\SolicitudAdquisicion;
use App\Support\DestinoCompraSolicitud;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class VincularSolicitudesAdquisicionAOrdenAction
{
    /**
     * @param  list<int>  $solicitudIds
     */
    public function execute(OrdenCompra $orden, array $solicitudIds, string $destinoCompra): void
    {
        if ($solicitudIds === []) {
            return;
        }

        DB::transaction(function () use ($orden, $solicitudIds, $destinoCompra): void {
            $solicitudes = SolicitudAdquisicion::query()
                ->whereIn('id', $solicitudIds)
                ->lockForUpdate()
                ->get();

            if ($solicitudes->count() !== count(array_unique($solicitudIds))) {
                throw new RuntimeException('Una o más solicitudes no existen.');
            }

            foreach ($solicitudes as $solicitud) {
                if ($solicitud->estado !== 'en_adquisiciones'
                    || $solicitud->destino_compra !== $destinoCompra
                    || $solicitud->orden_compra_id !== null) {
                    throw new RuntimeException(
                        'La solicitud '.$solicitud->numero.' no se puede vincular a esta orden de compra.'
                    );
                }
            }

            SolicitudAdquisicion::query()
                ->whereIn('id', $solicitudIds)
                ->update(['orden_compra_id' => $orden->id]);
        });
    }

    public function executeParaOrigen(OrdenCompra $orden, array $solicitudIds): void
    {
        $this->execute(
            $orden,
            $solicitudIds,
            DestinoCompraSolicitud::desdeOrigenCreador((string) $orden->origen_creador),
        );
    }
}
