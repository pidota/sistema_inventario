<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Producto;
use App\Models\ProductoOficina;

final class ProductoOficinaObserver
{
    public function saved(ProductoOficina $asignacion): void
    {
        $this->sincronizarProducto($asignacion);
    }

    public function deleted(ProductoOficina $asignacion): void
    {
        $this->sincronizarProducto($asignacion);
    }

    private function sincronizarProducto(ProductoOficina $asignacion): void
    {
        $producto = Producto::query()->find($asignacion->producto_id);

        if ($producto !== null) {
            $producto->sincronizarEstadoConCustodia();
        }
    }
}
