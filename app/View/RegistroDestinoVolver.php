<?php

declare(strict_types=1);

namespace App\View;

use Illuminate\Http\Request;

/**
 * Destino del enlace "Volver / Cancelar" en formularios de registro de inventario.
 * Debe resolverse en el mismo partial que lo usa: un @include anidado no comparte
 * el ámbito de variables con el padre en Blade.
 */
final class RegistroDestinoVolver
{
    /**
     * @return array{backUrl: string, backText: string}
     */
    public static function fromRequest(Request $request): array
    {
        $fromParam = (string) $request->input('from', 'selector');
        $referer = $request->headers->get('referer') ?? '';

        if ($fromParam === 'lista' || $fromParam === 'lotes'
            || str_contains($referer, (string) route('inventario.productos.lotes'))
            || str_contains($referer, '/inventario/productos/lista')
            || str_contains($referer, '/inventario/productos/lotes')
            || str_contains($referer, '/inventario/lotes')) {
            return [
                'backUrl' => route('inventario.productos.lotes'),
                'backText' => 'Volver a Lotes de recepción',
            ];
        }

        return [
            'backUrl' => route('inventario.productos.create'),
            'backText' => 'Volver al selector',
        ];
    }
}
