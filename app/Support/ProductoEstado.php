<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Estados patrimoniales de una unidad (productos.estado).
 * Etiquetas abreviadas alineadas con estadísticas de lote / catálogo.
 */
final class ProductoEstado
{
    /** @var list<string> */
    public const VALORES = [
        'disponible',
        'asignado',
        'reingresado',
        'dado_de_baja',
        'pendiente_decreto_baja',
        'donado',
        'pendiente_decreto_alta',
        'rematado',
    ];

    /** @var array<string, array{abbr: string, label: string, title: string}> */
    private const META = [
        'disponible' => [
            'abbr' => 'Disp.',
            'label' => 'Disponible',
            'title' => 'Unidad disponible en inventario',
        ],
        'asignado' => [
            'abbr' => 'Asig.',
            'label' => 'Asignado',
            'title' => 'Asignado a oficina o usuario',
        ],
        'reingresado' => [
            'abbr' => 'Reing.',
            'label' => 'Reingresado',
            'title' => 'Cumplió su vida útil y se extendió en Vida útil; sigue en uso (no es un disponible nuevo)',
        ],
        'dado_de_baja' => [
            'abbr' => 'Baja def.',
            'label' => 'Baja definitiva',
            'title' => 'Baja definitiva con decreto',
        ],
        'pendiente_decreto_baja' => [
            'abbr' => 'Pend.dec.baja',
            'label' => 'Pendiente decreto baja',
            'title' => 'Baja operativa pendiente de decreto',
        ],
        'donado' => [
            'abbr' => 'Don.',
            'label' => 'Donado',
            'title' => 'Donado',
        ],
        'pendiente_decreto_alta' => [
            'abbr' => 'Pend. dec.',
            'label' => 'Pendiente decreto alta',
            'title' => 'Alta pendiente de decreto',
        ],
        'rematado' => [
            'abbr' => 'Rematados',
            'label' => 'Rematado',
            'title' => 'Rematado',
        ],
    ];

    public static function reglaValidacion(): string
    {
        return 'required|in:'.implode(',', self::VALORES);
    }

    /** Estados que el usuario puede elegir en formularios (no incluye reingresado). */
    public static function reglaValidacionManual(): string
    {
        return 'required|in:'.implode(',', self::valoresEditablesManualmente());
    }

    /** @return list<string> */
    public static function valoresEditablesManualmente(): array
    {
        return array_values(array_filter(
            self::VALORES,
            static fn (string $v): bool => $v !== 'reingresado'
        ));
    }

    public static function esOperativoComoDisponible(?string $estado): bool
    {
        return in_array($estado, ['disponible', 'reingresado'], true);
    }

    /**
     * Estado visible/operativo considerando custodia en oficina.
     * Una unidad con estado almacenado "disponible" pero con asignación activa se muestra como "asignado".
     */
    public static function resolverEfectivo(
        string $estadoAlmacenado,
        bool $tieneCustodiaOperativa,
        bool $tieneCustodiaReingresada = false,
    ): string {
        if (in_array($estadoAlmacenado, ['dado_de_baja', 'donado', 'rematado', 'pendiente_decreto_baja', 'pendiente_decreto_alta'], true)) {
            return $estadoAlmacenado;
        }

        if ($estadoAlmacenado === 'reingresado' || $tieneCustodiaReingresada) {
            return 'reingresado';
        }

        if ($tieneCustodiaOperativa && in_array($estadoAlmacenado, ['disponible', 'asignado'], true)) {
            return 'asignado';
        }

        if ($estadoAlmacenado === 'asignado' && ! $tieneCustodiaOperativa) {
            return 'disponible';
        }

        return $estadoAlmacenado;
    }

    /** Estados patrimoniales que no deben sobrescribirse al sincronizar custodia. */
    public static function esEstadoLegalInmutable(?string $estado): bool
    {
        return in_array((string) $estado, ['dado_de_baja', 'donado', 'rematado', 'pendiente_decreto_baja', 'pendiente_decreto_alta'], true);
    }

    public static function abbr(?string $estado): string
    {
        return self::META[$estado]['abbr'] ?? str_replace('_', ' ', (string) $estado);
    }

    public static function label(?string $estado): string
    {
        return self::META[$estado]['label'] ?? self::abbr($estado);
    }

    public static function title(?string $estado): string
    {
        return self::META[$estado]['title'] ?? self::label($estado);
    }

    /** Texto para &lt;option&gt;: abreviatura + nombre completo. */
    public static function textoOpcion(?string $estado): string
    {
        if ($estado === null || ! isset(self::META[$estado])) {
            return (string) $estado;
        }

        $meta = self::META[$estado];

        return $meta['abbr'].' — '.$meta['label'];
    }

    /**
     * @return list<array{value: string, abbr: string, label: string, title: string}>
     */
    public static function opciones(): array
    {
        $out = [];
        foreach (self::VALORES as $value) {
            $meta = self::META[$value];
            $out[] = [
                'value' => $value,
                'abbr' => $meta['abbr'],
                'label' => $meta['label'],
                'title' => $meta['title'],
            ];
        }

        return $out;
    }

    /** Clases Tailwind para badge (catálogo / listados). */
    public static function badgeClases(?string $estado): string
    {
        return match ($estado) {
            'disponible' => 'bg-emerald-50 text-emerald-800 ring-emerald-200',
            'pendiente_decreto_alta' => 'bg-sky-50 text-sky-800 ring-sky-200',
            'asignado' => 'bg-amber-50 text-amber-900 ring-amber-200',
            'reingresado' => 'bg-cyan-50 text-cyan-900 ring-cyan-200',
            'pendiente_decreto_baja' => 'bg-orange-50 text-orange-900 ring-orange-200',
            'donado' => 'bg-indigo-50 text-indigo-800 ring-indigo-200',
            'rematado' => 'bg-fuchsia-50 text-fuchsia-800 ring-fuchsia-200',
            'dado_de_baja' => 'bg-slate-100 text-slate-700 ring-slate-200',
            'vencido' => 'bg-rose-50 text-rose-800 ring-rose-200',
            default => 'bg-slate-50 text-slate-700 ring-slate-200',
        };
    }
}
