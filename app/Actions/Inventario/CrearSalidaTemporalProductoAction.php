<?php

namespace App\Actions\Inventario;

use App\Models\Oficina;
use App\Models\ProductoOficina;
use App\Models\SalidaTemporalProducto;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CrearSalidaTemporalProductoAction
{
    public function execute(
        User $solicitante,
        int $productoOficinaId,
        string $lugarDestino,
        string $fechaSalidaDesde,
        string $fechaSalidaHasta,
        ?string $motivo,
    ): SalidaTemporalProducto {
        return DB::transaction(function () use ($solicitante, $productoOficinaId, $lugarDestino, $fechaSalidaDesde, $fechaSalidaHasta, $motivo): SalidaTemporalProducto {
            $asignacion = ProductoOficina::query()
                ->with('producto:id,estado')
                ->whereKey($productoOficinaId)
                ->where('estado', 'activa')
                ->where('cantidad_asignada', '>', 0)
                ->lockForUpdate()
                ->first();

            if ($asignacion === null) {
                throw new RuntimeException('La asignación no es válida o no está activa.');
            }

            if (($asignacion->producto?->estado ?? null) === 'pendiente_decreto_alta') {
                throw new RuntimeException('No se puede solicitar salida temporal para un bien pendiente de decreto de alta.');
            }

            $oficinaOrigen = Oficina::query()->whereKey($asignacion->oficina_id)->first();
            if ($oficinaOrigen === null || (int) $oficinaOrigen->id_encargado !== (int) $solicitante->id) {
                throw new RuntimeException('Solo el encargado de la oficina origen puede solicitar salida temporal.');
            }

            $salidaActiva = SalidaTemporalProducto::query()
                ->where('producto_oficina_id', $asignacion->id)
                ->whereIn('estado', ['pendiente', 'autorizada', 'vencida'])
                ->lockForUpdate()
                ->exists();

            if ($salidaActiva) {
                throw new RuntimeException('Ya existe una salida temporal activa o pendiente para este bien.');
            }

            return SalidaTemporalProducto::create([
                'producto_oficina_id' => $asignacion->id,
                'producto_id' => $asignacion->producto_id,
                'oficina_origen_id' => (int) $asignacion->oficina_id,
                'solicitado_por_id' => $solicitante->id,
                'estado' => 'pendiente',
                'motivo' => $motivo,
                'lugar_destino' => trim($lugarDestino),
                'fecha_salida_desde' => $fechaSalidaDesde,
                'fecha_salida_hasta' => $fechaSalidaHasta,
            ]);
        });
    }
}
