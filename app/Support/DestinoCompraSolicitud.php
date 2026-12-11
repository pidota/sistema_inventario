<?php

declare(strict_types=1);

namespace App\Support;

final class DestinoCompraSolicitud
{
    public const CAJA_CHICA = 'caja_chica';

    public const ADQUISICIONES = 'adquisiciones';

    /** @var list<string> */
    public const VALORES = [
        self::CAJA_CHICA,
        self::ADQUISICIONES,
    ];

    public static function esValido(?string $destino): bool
    {
        return in_array($destino, self::VALORES, true);
    }

    public static function etiqueta(?string $destino): string
    {
        return match ($destino) {
            self::CAJA_CHICA => 'Caja chica (Finanzas)',
            self::ADQUISICIONES => 'Adquisiciones (más de 3 UTM)',
            default => 'Adquisiciones',
        };
    }

    public static function etiquetaCorta(?string $destino): string
    {
        return match ($destino) {
            self::CAJA_CHICA => 'Caja chica',
            self::ADQUISICIONES => 'Adquisiciones',
            default => 'Adquisiciones',
        };
    }

    public static function desdeOrigenCreador(?string $origen): string
    {
        return $origen === 'adquisiciones_finanzas'
            ? self::CAJA_CHICA
            : self::ADQUISICIONES;
    }

    public static function desdeRuta(?string $nombreRuta): string
    {
        $nombreRuta ??= '';

        if (str_starts_with($nombreRuta, 'adquisiciones-finanzas.')) {
            return self::CAJA_CHICA;
        }

        return self::ADQUISICIONES;
    }

    public static function routePrefix(string $destino): string
    {
        return $destino === self::CAJA_CHICA
            ? 'adquisiciones-finanzas'
            : 'adquisiciones';
    }

    /**
     * @return array{titulo: string, subtitulo: string, routePrefix: string}
     */
    public static function portalConfig(string $destino): array
    {
        return match ($destino) {
            self::CAJA_CHICA => [
                'titulo' => 'Caja chica (Finanzas)',
                'subtitulo' => 'Solicitudes de compra menor (hasta 3 UTM)',
                'routePrefix' => 'adquisiciones-finanzas',
            ],
            default => [
                'titulo' => 'Adquisiciones',
                'subtitulo' => 'Solicitudes de compra mayores a 3 UTM',
                'routePrefix' => 'adquisiciones',
            ],
        };
    }
}
