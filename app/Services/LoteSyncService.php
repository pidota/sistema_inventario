<?php

namespace App\Services;

use App\Models\Lote;
use App\Models\Producto;

class LoteSyncService
{
    public function sincronizarDesdeProducto(?Producto $producto): void
    {
        if (! $producto || ! $producto->lote_id) {
            return;
        }

        $lote = Lote::find($producto->lote_id);
        if ($lote) {
            $lote->sincronizarContadoresDesdeProductos();
        }
    }
}
