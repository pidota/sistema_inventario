<?php

declare(strict_types=1);

namespace App\Actions\Inventario;

use App\Models\Producto;
use Illuminate\Support\Carbon;

final class ActualizarEstadoEtiquetaQrProductoAction
{
    public function execute(Producto $producto, bool $impresa): Producto
    {
        if (in_array($producto->estado, ['dado_de_baja', 'pendiente_decreto_baja', 'donado', 'rematado'], true)) {
            throw new \RuntimeException('No se puede cambiar el estado de etiqueta QR de un producto dado de baja, donado o rematado.');
        }

        $producto->update([
            'etiqueta_qr_impresa_at' => $impresa ? Carbon::now() : null,
        ]);

        return $producto->fresh();
    }
}
