<?php

namespace App\Actions\Inventario;

use App\Models\Lote;
use App\Models\OrdenCompra;
use Illuminate\Support\Str;

/**
 * Crea o recupera el único lote de recepción municipal vinculado a una orden de compra (1:1).
 */
final class AsegurarLoteRecepcionDesdeOrdenCompraAction
{
    public function execute(OrdenCompra $orden): Lote
    {
        $existente = Lote::query()
            ->where('orden_compra_id', $orden->id)
            ->first();

        if ($existente !== null) {
            if ($existente->orden_compra_id === null) {
                $existente->orden_compra_id = $orden->id;
                $existente->proveedor_id = $existente->proveedor_id ?? $orden->proveedor_id;
                $existente->save();
            }

            return $existente;
        }

        $orden->loadMissing('proveedor');

        $codigo = $this->codigoUnicoParaOrden($orden);
        $proveedorNombre = $orden->proveedor?->razon_social ?? 'Sin proveedor';
        $descripcion = 'Recepción municipal — OC '.$orden->numero_orden.' — '.$proveedorNombre;

        $fechaOrden = $orden->fecha_orden?->toDateString() ?? now()->toDateString();

        return Lote::create([
            'codigo' => $codigo,
            'descripcion' => $descripcion,
            'proveedor_id' => $orden->proveedor_id,
            'orden_compra_id' => $orden->id,
            'fecha_compra' => $fechaOrden,
            'fecha_recepcion' => now()->toDateString(),
            'cantidad_total' => 0,
            'cantidad_disponible' => 0,
            'cantidad_asignada' => 0,
            'cantidad_donada' => 0,
            'cantidad_dada_de_baja' => 0,
            'valor_total' => 0,
            'stock_minimo' => null,
            'ubicacion' => null,
            'notas' => 'Generado automáticamente al crear la orden de compra (recepción vinculada).',
        ]);
    }

    private function codigoUnicoParaOrden(OrdenCompra $orden): string
    {
        $base = 'LOTE-OC-'.$orden->id;
        if (! Lote::query()->where('codigo', $base)->exists()) {
            return $base;
        }

        return $base.'-'.Str::lower(Str::random(4));
    }
}
