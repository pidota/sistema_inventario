<?php

namespace App\Actions\Inventario;

use App\Models\Producto;

final class MarcarEtiquetasQrImpresasAction
{
    /**
     * @param  list<int>  $ids
     */
    public function execute(array $ids): int
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));

        if ($ids === []) {
            return 0;
        }

        return Producto::query()
            ->whereIn('id', $ids)
            ->whereNotIn('estado', ['dado_de_baja', 'pendiente_decreto_baja', 'donado', 'rematado'])
            ->update(['etiqueta_qr_impresa_at' => now()]);
    }
}
