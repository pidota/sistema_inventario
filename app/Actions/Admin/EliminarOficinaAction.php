<?php

namespace App\Actions\Admin;

use App\Models\IncidenciaInventario;
use App\Models\Oficina;
use App\Models\Producto;
use App\Models\ProductoOficina;
use App\Models\QrOficina;
use App\Models\SalidaTemporalProducto;
use App\Models\SolicitudBajaProducto;
use App\Models\SolicitudTraspasoProducto;
use App\Models\TomaInventarioDetalle;
use App\Models\TomaInventarioOficina;
use App\Models\User;
use Illuminate\Support\Facades\DB;

final class EliminarOficinaAction
{
    public function execute(Oficina $oficina): void
    {
        DB::transaction(function () use ($oficina): void {
            $oficinaId = (int) $oficina->id;

            $asignacionIds = ProductoOficina::query()
                ->where('oficina_id', $oficinaId)
                ->pluck('id');

            if ($asignacionIds->isNotEmpty()) {
                SalidaTemporalProducto::query()
                    ->whereIn('producto_oficina_id', $asignacionIds)
                    ->delete();

                SolicitudTraspasoProducto::query()
                    ->whereIn('producto_oficina_id', $asignacionIds)
                    ->delete();

                IncidenciaInventario::query()
                    ->whereIn('producto_oficina_id', $asignacionIds)
                    ->delete();

                TomaInventarioDetalle::query()
                    ->whereIn('producto_oficina_id', $asignacionIds)
                    ->delete();
            }

            SolicitudTraspasoProducto::query()
                ->where('oficina_origen_id', $oficinaId)
                ->orWhere('oficina_destino_id', $oficinaId)
                ->delete();

            SalidaTemporalProducto::query()
                ->where('oficina_origen_id', $oficinaId)
                ->delete();

            IncidenciaInventario::query()
                ->where('oficina_id', $oficinaId)
                ->delete();

            $tomaOficinaIds = TomaInventarioOficina::query()
                ->where('oficina_id', $oficinaId)
                ->pluck('id');

            if ($tomaOficinaIds->isNotEmpty()) {
                TomaInventarioDetalle::query()
                    ->whereIn('toma_inventario_oficina_id', $tomaOficinaIds)
                    ->delete();
            }

            TomaInventarioOficina::query()
                ->where('oficina_id', $oficinaId)
                ->delete();

            QrOficina::query()
                ->where('oficina_id', $oficinaId)
                ->delete();

            ProductoOficina::query()
                ->where('oficina_id', $oficinaId)
                ->delete();

            SolicitudBajaProducto::query()
                ->where('oficina_id', $oficinaId)
                ->update(['oficina_id' => null]);

            Producto::query()
                ->where('oficina_id', $oficinaId)
                ->update(['oficina_id' => null]);

            User::query()
                ->where('oficina_id', $oficinaId)
                ->update(['oficina_id' => null]);

            $oficina->delete();
        });
    }
}
