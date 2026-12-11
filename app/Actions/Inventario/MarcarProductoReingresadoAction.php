<?php

declare(strict_types=1);

namespace App\Actions\Inventario;

use App\Models\Producto;
use App\Models\ProductoOficina;

/**
 * Marca una unidad como reingresada tras extender su vida útil vencida
 * (pantalla inventario/vida-util). Sigue operativa como disponible, pero
 * diferenciada de unidades que nunca cumplieron su vida útil.
 */
final class MarcarProductoReingresadoAction
{
    public function execute(Producto $producto, ?string $detalleObservacion = null): void
    {
        $producto->update(['estado' => 'reingresado']);

        $asignaciones = ProductoOficina::query()
            ->where('producto_id', $producto->id)
            ->whereIn('estado', ['activa', 'para_revision'])
            ->get();

        foreach ($asignaciones as $asignacion) {
            $datos = ['estado' => 'reingresado'];
            if ($detalleObservacion !== null && $detalleObservacion !== '') {
                $prev = trim((string) $asignacion->observaciones);
                $datos['observaciones'] = $prev === ''
                    ? $detalleObservacion
                    : $prev."\n".$detalleObservacion;
            }
            $asignacion->update($datos);
        }
    }
}
