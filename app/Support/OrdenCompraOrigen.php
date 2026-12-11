<?php

namespace App\Support;

final class OrdenCompraOrigen
{
    public const INVENTARIO = 'inventario';

    public const ADQUISICIONES = 'adquisiciones';

    public const ADQUISICIONES_FINANZAS = 'adquisiciones_finanzas';

    /** @var list<string> */
    public const EXTERNOS = [
        self::ADQUISICIONES,
        self::ADQUISICIONES_FINANZAS,
    ];

    /** @var array<string, string> */
    public const ETIQUETAS = [
        self::INVENTARIO => 'Inventario',
        self::ADQUISICIONES => 'Adquisiciones',
        self::ADQUISICIONES_FINANZAS => 'Adquisiciones Finanzas',
    ];

    public static function etiqueta(?string $origen): string
    {
        if ($origen === null || $origen === '') {
            return 'Inventario';
        }

        return self::ETIQUETAS[$origen] ?? ucfirst(str_replace('_', ' ', $origen));
    }

    public static function desdeRolSesion(?string $rol): string
    {
        return match ($rol) {
            self::ADQUISICIONES => self::ADQUISICIONES,
            self::ADQUISICIONES_FINANZAS => self::ADQUISICIONES_FINANZAS,
            default => self::INVENTARIO,
        };
    }

    public static function esExterno(?string $origen): bool
    {
        return in_array($origen, self::EXTERNOS, true);
    }
}
