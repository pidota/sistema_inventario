<?php

namespace App\Actions\Inventario;

use App\Models\Oficina;
use App\Models\Producto;
use App\Models\ProductoOficina;
use App\Models\SolicitudTraspasoProducto;
use App\Models\User;
use App\Services\InventarioQrService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AprobarSolicitudTraspasoProductoAction
{
    public function __construct(
        private readonly InventarioQrService $inventarioQrService,
    ) {}

    /**
     * Aprueba la solicitud y traslada la asignación a la oficina destino.
     *
     * @throws RuntimeException
     */
    public function execute(SolicitudTraspasoProducto $solicitud, User $encargado, ?string $comentarioEncargado, string $firmaArchivo): void
    {
        if ($solicitud->estado !== 'pendiente') {
            throw new RuntimeException('La solicitud ya fue procesada.');
        }

        if ($firmaArchivo === '') {
            throw new RuntimeException('No se pudo registrar la firma del encargado.');
        }

        DB::transaction(function () use ($solicitud, $encargado, $comentarioEncargado, $firmaArchivo): void {
            $solicitud = SolicitudTraspasoProducto::query()
                ->whereKey($solicitud->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($solicitud->estado !== 'pendiente') {
                throw new RuntimeException('La solicitud ya fue procesada.');
            }

            $asignacion = ProductoOficina::query()
                ->whereKey($solicitud->producto_oficina_id)
                ->lockForUpdate()
                ->first();

            if ($asignacion === null) {
                throw new RuntimeException('La asignación asociada ya no existe.');
            }

            if ((int) $asignacion->oficina_id !== (int) $solicitud->oficina_origen_id) {
                throw new RuntimeException('La asignación ya no corresponde a la oficina de origen de la solicitud.');
            }

            if ($asignacion->estado !== 'activa' || (int) $asignacion->cantidad_asignada <= 0) {
                throw new RuntimeException('La asignación no está activa o no tiene cantidad disponible.');
            }

            $destino = Oficina::query()
                ->whereKey($solicitud->oficina_destino_id)
                ->lockForUpdate()
                ->first();

            if ($destino === null) {
                throw new RuntimeException('La oficina destino no existe.');
            }

            $nota = "\n[Traspaso autorizado ".now()->format('d/m/Y H:i').' por '.$encargado->name.' (administración municipal)]';
            $observaciones = trim((string) ($asignacion->observaciones ?? ''));
            $asignacion->observaciones = $observaciones !== '' ? $observaciones.$nota : ltrim($nota);

            $asignacion->oficina_id = $destino->id;
            $asignacion->asignado_por = $encargado->id;
            $asignacion->fecha_asignacion = now();
            $asignacion->save();

            $producto = Producto::query()
                ->whereKey($asignacion->producto_id)
                ->lockForUpdate()
                ->first();

            if ($producto !== null) {
                if ($producto->estado === 'pendiente_decreto_alta') {
                    throw new RuntimeException('No se puede aprobar el traspaso porque el producto está pendiente de decreto de alta.');
                }

                if ($producto->estado === 'pendiente_decreto_baja') {
                    throw new RuntimeException('No se puede aprobar el traspaso porque el producto está pendiente de decreto de baja.');
                }

                $producto->update([
                    'departamento_id' => $destino->departamento_id,
                    'oficina_id' => $destino->id,
                ]);
            }

            $solicitud->update([
                'estado' => 'aprobada',
                'autorizado_por_id' => $encargado->id,
                'comentario_encargado' => $comentarioEncargado,
                'firma_encargado' => $firmaArchivo,
                'observacion_rechazo' => null,
                'procesada_at' => now(),
            ]);

            $this->inventarioQrService->sincronizarEstadoQrOficina(
                (int) $destino->id,
                (int) $encargado->id,
            );
            $this->inventarioQrService->sincronizarEstadoQrOficina(
                (int) $solicitud->oficina_origen_id,
                (int) $encargado->id,
            );
        });
    }
}
