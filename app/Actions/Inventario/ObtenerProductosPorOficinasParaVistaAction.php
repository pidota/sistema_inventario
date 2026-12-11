<?php

declare(strict_types=1);

namespace App\Actions\Inventario;

use App\Models\Oficina;
use App\Models\Producto;
use App\Models\ProductoOficina;
use App\Support\BodegaInventarioVista;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

final class ObtenerProductosPorOficinasParaVistaAction
{
    /** @var list<string> */
    private const ESTADOS_PRODUCTO_EXCLUIDOS = ['dado_de_baja', 'donado', 'rematado', 'pendiente_decreto_baja'];
    /**
     * Listado de todas las oficinas con totales de asignaciones activas (sin filas de productos).
     *
     * @return array{
     *   filas: Collection<int, array{
     *     oficina: Oficina,
     *     totales: array{activas: int, vencidos: int, proximos_30: int, vigentes: int}
     *   }>
     * }
     */
    public function executeListado(): array
    {
        $oficinas = Oficina::query()
            ->with([
                'departamento:id,nombre',
                'encargado:id,name,email,cargo',
            ])
            ->orderBy('nombre')
            ->get();

        $asignacionesPorOficina = $this->cargarAsignacionesActivasAgrupadas($oficinas->pluck('id'));

        $filas = $oficinas->map(function (Oficina $oficina) use ($asignacionesPorOficina): array {
            /** @var Collection<int, ProductoOficina> $asignaciones */
            $asignaciones = $asignacionesPorOficina->get($oficina->id, collect());

            return [
                'oficina' => $oficina,
                'totales' => $this->calcularTotales($asignaciones),
            ];
        });

        $filasOrdenadas = $filas->sortBy(function (array $fila): array {
            /** @var Oficina $o */
            $o = $fila['oficina'];

            return [
                Str::lower($o->departamento->nombre ?? ''),
                Str::lower($o->nombre),
            ];
        })->values();

        $filaBodega = [
            'oficina' => BodegaInventarioVista::oficinaVirtual(),
            'totales' => $this->totalesProductosEnBodega(),
            'es_bodega' => true,
        ];

        return ['filas' => collect([$filaBodega])->concat($filasOrdenadas)->values()];
    }

    /**
     * Detalle de bodega: unidades sin custodia activa en ninguna oficina.
     *
     * @return array{
     *   oficina: Oficina,
     *   asignaciones: Collection<int, ProductoOficina|object>,
     *   totales: array{activas: int, vencidos: int, proximos_30: int, vigentes: int},
     *   es_bodega: true
     * }
     */
    public function executeDetalleBodega(bool $agrupar = true): array
    {
        $productos = $this->queryProductosEnBodega()
            ->with([
                'categoria',
                'ordenCompra',
            ])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        /** @var Collection<int, ProductoOficina> $asignaciones */
        $asignaciones = $productos->map(
            fn (Producto $producto): ProductoOficina => $this->asignacionSinteticaParaProductoEnBodega($producto)
        );

        return [
            'oficina' => BodegaInventarioVista::oficinaVirtual(),
            'asignaciones' => $agrupar
                ? $this->agruparAsignacionesParaVista($asignaciones)
                : $asignaciones,
            'totales' => $this->calcularTotales($asignaciones),
            'es_bodega' => true,
        ];
    }

    /**
     * Detalle de una oficina: asignaciones activas con producto.
     *
     * @return array{
     *   oficina: Oficina,
     *   asignaciones: Collection<int, ProductoOficina>,
     *   totales: array{activas: int, vencidos: int, proximos_30: int, vigentes: int}
     * }
     */
    public function executeDetalle(Oficina $oficina, bool $agrupar = true): array
    {
        $oficina->loadMissing([
            'departamento:id,nombre',
            'encargado:id,name,email,cargo',
            'qrActivo:id,oficina_id,codigo,fecha_generacion,ultimo_acceso,veces_accedido,activo',
        ]);

        $asignaciones = ProductoOficina::query()
            ->where('estado', 'activa')
            ->where('oficina_id', $oficina->id)
            ->whereHas('producto')
            ->with([
                'producto' => function ($q): void {
                    $q->with(['categoria', 'ordenCompra']);
                },
                'asignadoPor:id,name,email,cargo',
            ])
            ->orderByDesc('fecha_asignacion')
            ->get();

        return [
            'oficina' => $oficina,
            'asignaciones' => $agrupar
                ? $this->agruparAsignacionesParaVista($asignaciones)
                : $asignaciones,
            'totales' => $this->calcularTotales($asignaciones),
        ];
    }

    /**
     * Agrupa asignaciones activas de la misma oficina por identificador de catálogo (código / licencia).
     *
     * @param Collection<int, ProductoOficina> $asignaciones
     * @return Collection<int, object{
     *   clave_grupo: string,
     *   identificador: string,
     *   producto: Producto,
     *   representante_asignacion: ProductoOficina,
     *   cantidad_total: int,
     *   unidades_grupo: int,
     *   fecha_asignacion: \Illuminate\Support\Carbon|null,
     *   fecha_asignacion_hasta: \Illuminate\Support\Carbon|null,
     *   estado_placa_texto: string,
     *   estado_placa_badge: string,
     *   asignaciones: Collection<int, ProductoOficina>
     * }>
     */
    public function agruparAsignacionesParaVista(Collection $asignaciones): Collection
    {
        return $asignaciones
            ->groupBy(fn (ProductoOficina $asignacion): string => $this->claveGrupoAsignacion($asignacion))
            ->map(function (Collection $grupo): object {
                /** @var ProductoOficina $representante */
                $representante = $grupo->sortBy('id')->first();
                $producto = $representante->producto;
                $cantidadTotal = (int) $grupo->sum(fn (ProductoOficina $a): int => (int) $a->cantidad_asignada);
                $fechaMin = $grupo->min('fecha_asignacion');
                $fechaMax = $grupo->max('fecha_asignacion');
                $resumenPlaca = $this->resumirEstadoPlacaGrupo($grupo);

                return (object) [
                    'clave_grupo' => $this->claveGrupoAsignacion($representante),
                    'identificador' => $this->identificadorCatalogoProducto($producto),
                    'producto' => $producto,
                    'representante_asignacion' => $representante,
                    'cantidad_total' => $cantidadTotal,
                    'unidades_grupo' => $grupo->count(),
                    'fecha_asignacion' => $fechaMin,
                    'fecha_asignacion_hasta' => ($fechaMin && $fechaMax && ! $fechaMin->equalTo($fechaMax)) ? $fechaMax : null,
                    'estado_placa_texto' => $resumenPlaca['texto'],
                    'estado_placa_badge' => $resumenPlaca['badge'],
                    'asignaciones' => $grupo->values(),
                ];
            })
            ->sortBy(fn (object $fila): string => Str::lower($fila->producto->nombre ?? ''))
            ->values();
    }

    private function claveGrupoAsignacion(ProductoOficina $asignacion): string
    {
        $producto = $asignacion->producto;
        if ($producto === null) {
            return 'sin_producto_'.$asignacion->id;
        }

        if (filled($producto->codigo_barras)) {
            return 'cb:'.(string) $producto->codigo_barras;
        }

        if (filled($producto->nro_licencia)) {
            return 'lic:'.(string) $producto->nro_licencia;
        }

        return 'unit:'.(string) $producto->id;
    }

    private function identificadorCatalogoProducto(?Producto $producto): string
    {
        if ($producto === null) {
            return '—';
        }

        if (($producto->tipo ?? 'tangible') === 'intangible') {
            return (string) ($producto->nro_licencia ?? '—');
        }

        return (string) ($producto->codigo_barras ?? '—');
    }

    /**
     * @param Collection<int, ProductoOficina> $grupo
     * @return array{texto: string, badge: string}
     */
    private function resumirEstadoPlacaGrupo(Collection $grupo): array
    {
        $estados = $grupo->pluck('estado_placa')->filter()->unique()->values();

        if ($estados->count() === 1) {
            /** @var ProductoOficina $primera */
            $primera = $grupo->first();

            return [
                'texto' => $primera->estado_placa_texto,
                'badge' => $primera->estado_placa_badge,
            ];
        }

        return [
            'texto' => 'Varias ('.$grupo->count().')',
            'badge' => 'bg-slate-100 text-slate-700 ring-slate-200',
        ];
    }

    /**
     * @param Collection<int, int>|array<int> $oficinaIds
     * @return Collection<int, Collection<int, ProductoOficina>>
     */
    private function cargarAsignacionesActivasAgrupadas(Collection|array $oficinaIds): Collection
    {
        $ids = collect($oficinaIds)->filter()->values();
        if ($ids->isEmpty()) {
            return collect();
        }

        return ProductoOficina::query()
            ->where('estado', 'activa')
            ->whereHas('producto')
            ->whereIn('oficina_id', $ids)
            ->with([
                'producto' => function ($q): void {
                    $q->with(['categoria', 'ordenCompra']);
                },
            ])
            ->get()
            ->groupBy('oficina_id');
    }

    /**
     * @param Collection<int, ProductoOficina> $asignaciones
     * @return array{activas: int, vencidos: int, proximos_30: int, vigentes: int}
     */
    private function calcularTotales(Collection $asignaciones): array
    {
        $activas = (int) $asignaciones->sum(fn (ProductoOficina $a): int => (int) $a->cantidad_asignada);
        $vencidos = (int) $asignaciones
            ->filter(fn (ProductoOficina $a): bool => $this->asignacionVencida($a))
            ->sum(fn (ProductoOficina $a): int => (int) $a->cantidad_asignada);
        $proximos = (int) $asignaciones
            ->filter(fn (ProductoOficina $a): bool => $this->asignacionProxima30Dias($a))
            ->sum(fn (ProductoOficina $a): int => (int) $a->cantidad_asignada);
        $vigentes = max(0, $activas - $vencidos - $proximos);

        return [
            'activas' => $activas,
            'vencidos' => $vencidos,
            'proximos_30' => $proximos,
            'vigentes' => $vigentes,
        ];
    }

    /**
     * Vencimiento del bien (garantía / vida útil o licencia).
     */
    public function vencimientoDelProducto(?Producto $producto): ?Carbon
    {
        if ($producto === null) {
            return null;
        }

        if (($producto->tipo ?? 'tangible') === 'intangible') {
            $d = $producto->fecha_vencimiento_licencia;

            return $d ? Carbon::parse($d) : null;
        }

        $d = $producto->fecha_vencimiento;

        return $d ? Carbon::parse($d) : null;
    }

    public function etiquetaVencimiento(?Carbon $fecha): string
    {
        if ($fecha === null) {
            return '—';
        }

        if ($fecha->isPast()) {
            return 'Vencido';
        }

        if ($fecha->lte(now()->addDays(30))) {
            return 'Próximo';
        }

        return 'Vigente';
    }

    public function claseBadgeVencimiento(?Carbon $fecha): string
    {
        if ($fecha === null) {
            return 'bg-slate-100 text-slate-600 ring-slate-200';
        }

        if ($fecha->isPast()) {
            return 'bg-red-100 text-red-800 ring-red-200';
        }

        if ($fecha->lte(now()->addDays(30))) {
            return 'bg-amber-100 text-amber-900 ring-amber-200';
        }

        return 'bg-emerald-100 text-emerald-800 ring-emerald-200';
    }

    /**
     * Indica si el bien asociado a la asignación activa tiene vigencia vencida (garantía / licencia en el producto).
     * No se usa fecha de vencimiento en la fila de asignación: en este proceso la custodia no define plazo de vigencia.
     */
    public function asignacionEstaVencida(ProductoOficina $asignacion): bool
    {
        $fvProducto = $this->vencimientoDelProducto($asignacion->producto);

        return $fvProducto !== null && $fvProducto->isPast();
    }

    private function asignacionVencida(ProductoOficina $asignacion): bool
    {
        return $this->asignacionEstaVencida($asignacion);
    }

    private function asignacionProxima30Dias(ProductoOficina $asignacion): bool
    {
        if ($this->asignacionEstaVencida($asignacion)) {
            return false;
        }

        $producto = $asignacion->producto;
        $fvProducto = $this->vencimientoDelProducto($producto);
        if ($fvProducto !== null && $fvProducto->lte(now()->addDays(30))) {
            return true;
        }

        return false;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Builder<Producto>
     */
    private function queryProductosEnBodega()
    {
        $idsConAsignacion = ProductoOficina::query()
            ->whereIn('estado', ['activa', 'reingresado', 'para_revision'])
            ->distinct()
            ->pluck('producto_id');

        return Producto::query()
            ->whereNotIn('estado', self::ESTADOS_PRODUCTO_EXCLUIDOS)
            ->whereNotIn('id', $idsConAsignacion);
    }

    /**
     * @return array{activas: int, vencidos: int, proximos_30: int, vigentes: int}
     */
    private function totalesProductosEnBodega(): array
    {
        $productos = $this->queryProductosEnBodega()
            ->get(['id', 'tipo', 'fecha_vencimiento', 'fecha_vencimiento_licencia']);

        $asignaciones = $productos->map(
            fn (Producto $producto): ProductoOficina => $this->asignacionSinteticaParaProductoEnBodega($producto)
        );

        return $this->calcularTotales($asignaciones);
    }

    private function asignacionSinteticaParaProductoEnBodega(Producto $producto): ProductoOficina
    {
        $asignacion = new ProductoOficina([
            'producto_id' => $producto->id,
            'cantidad_asignada' => 1,
            'estado' => 'activa',
        ]);
        $asignacion->id = -1 * (int) $producto->id;
        $asignacion->exists = false;
        $asignacion->setRelation('producto', $producto);

        return $asignacion;
    }
}
