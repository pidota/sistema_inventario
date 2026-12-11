<?php

declare(strict_types=1);

namespace App\Actions\Inventario;

use App\Models\Decreto;

final class ActualizarIdentificacionDecretoAction
{
    /**
     * @param  array{numero_decreto?: string|null, fecha_decreto?: string|null}  $datos
     */
    public function execute(Decreto $decreto, array $datos): Decreto
    {
        $decreto->update([
            'numero_decreto' => filled($datos['numero_decreto'] ?? null)
                ? trim((string) $datos['numero_decreto'])
                : null,
            'fecha_decreto' => filled($datos['fecha_decreto'] ?? null)
                ? $datos['fecha_decreto']
                : null,
        ]);

        return $decreto->fresh();
    }
}
