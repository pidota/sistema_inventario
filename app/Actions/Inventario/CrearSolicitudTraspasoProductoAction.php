<?php

declare(strict_types=1);

namespace App\Actions\Inventario;

use App\Models\Oficina;
use App\Models\ProductoOficina;
use App\Models\SolicitudTraspasoProducto;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CrearSolicitudTraspasoProductoAction
{
    /**
     * Registra una solicitud de traspaso de una asignación activa de una oficina a otra.
     *
     * @throws RuntimeException
     */
    public function execute(User $solicitante, int $productoOficinaId, int $oficinaDestinoId, ?string $motivo): SolicitudTraspasoProducto
    {
        return DB::transaction(function () use ($solicitante, $productoOficinaId, $oficinaDestinoId, $motivo): SolicitudTraspasoProducto {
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
                throw new RuntimeException('No se puede traspasar un producto pendiente de decreto de alta.');
            }

            if (($asignacion->producto?->estado ?? null) === 'pendiente_decreto_baja') {
                throw new RuntimeException('No se puede traspasar un producto pendiente de decreto de baja.');
            }

            $oficinaOrigen = Oficina::query()->whereKey($asignacion->oficina_id)->first();
            if ($oficinaOrigen === null) {
                throw new RuntimeException('La oficina de origen no existe.');
            }

            $esEncargadoOrigen = (int) $oficinaOrigen->id_encargado === (int) $solicitante->id;

            if (! $esEncargadoOrigen) {
                throw new RuntimeException('Solo el encargado de la oficina puede solicitar un traspaso de productos.');
            }

            if ((int) $asignacion->oficina_id === (int) $oficinaDestinoId) {
                throw new RuntimeException('La oficina destino debe ser distinta de la oficina de origen.');
            }

            $destino = Oficina::query()->whereKey($oficinaDestinoId)->first();
            if ($destino === null) {
                throw new RuntimeException('La oficina destino no existe.');
            }

            $pendiente = SolicitudTraspasoProducto::query()
                ->where('producto_oficina_id', $asignacion->id)
                ->whereIn('estado', ['pendiente', 'pendiente_encargado'])
                ->lockForUpdate()
                ->exists();

            if ($pendiente) {
                throw new RuntimeException('Ya existe una solicitud pendiente para esta asignación.');
            }

            return SolicitudTraspasoProducto::create([
                'producto_oficina_id' => $asignacion->id,
                'oficina_origen_id' => (int) $asignacion->oficina_id,
                'oficina_destino_id' => (int) $oficinaDestinoId,
                'producto_id' => $asignacion->producto_id,
                'usuario_solicitante_id' => $solicitante->id,
                'estado' => 'pendiente',
                'motivo' => $motivo,
            ]);
        });
    }
}
