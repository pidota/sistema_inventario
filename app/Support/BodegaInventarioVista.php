<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\Oficina;

/** Vista «Bodega» en Productos en oficinas (unidades sin custodia en oficina). */
final class BodegaInventarioVista
{
    public const SLUG = 'bodega';

    public const CODIGO_OFICINA = 'BOD';

    public static function oficinaVirtual(): Oficina
    {
        $oficina = new Oficina([
            'id' => 0,
            'nombre' => 'Bodega',
            'codigo' => self::CODIGO_OFICINA,
        ]);
        $oficina->exists = false;

        return $oficina;
    }
}