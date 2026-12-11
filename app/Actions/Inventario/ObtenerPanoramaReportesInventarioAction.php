<?php

declare(strict_types=1);

namespace App\Actions\Inventario;

use App\Models\IncidenciaInventario;
use App\Models\OrdenCompra;
use App\Models\Producto;
use App\Models\ProductoOficina;
use App\Models\SalidaTemporalProducto;
use App\Models\SolicitudBajaProducto;
use App\Services\InventarioResumenService;
use App\Services\VidaUtilService;
use App\Support\OrdenCompraOrigen;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final class ObtenerPanoramaReportesInventarioAction
{
    public function __construct(
        private readonly InventarioResumenService $resumenService,
        private readonly VidaUtilService $vidaUtilService,
    ) {}

    /**
     * @return array{
     *     totales: array<string, int>,
     *     por_departamento: Collection<int, array{nombre: string, cantidad: int}>,
     *     atencion: Collection<int, array{etiqueta: string, cantidad: int, url: string, icono: string}>
     * }
     */
    public function execute(): array
    {
        $estadosExcluidos = ['dado_de_baja', 'donado', 'rematado', 'pendiente_decreto_baja'];

        $totalUnidades = Producto::query()
            ->whereNotIn('estado', $estadosExcluidos)
            ->count();

        $asignadasOficina = (int) ProductoOficina::query()
            ->whereIn('estado', ['activa', 'reingresado', 'para_revision'])
            ->where('cantidad_asignada', '>', 0)
            ->sum('cantidad_asignada');

        $idsConAsignacion = ProductoOficina::query()
            ->whereIn('estado', ['activa', 'reingresado', 'para_revision'])
            ->distinct()
            ->pluck('producto_id');

        $enBodega = Producto::query()
            ->whereNotIn('estado', $estadosExcluidos)
            ->whereNotIn('id', $idsConAsignacion)
            ->count();

        $tiposCatalogo = (int) DB::table('productos')
            ->whereNotNull('codigo_barras')
            ->where('codigo_barras', '!=', '')
            ->distinct('codigo_barras')
            ->count('codigo_barras')
            + (int) DB::table('productos')
                ->where('tipo', 'intangible')
                ->whereNotNull('nro_licencia')
                ->where('nro_licencia', '!=', '')
                ->distinct('nro_licencia')
                ->count('nro_licencia');

        $porDepartamento = ProductoOficina::query()
            ->whereIn('productos_oficina.estado', ['activa', 'reingresado', 'para_revision'])
            ->where('productos_oficina.cantidad_asignada', '>', 0)
            ->join('oficinas', 'oficinas.id', '=', 'productos_oficina.oficina_id')
            ->join('departamentos', 'departamentos.id', '=', 'oficinas.departamento_id')
            ->selectRaw('departamentos.nombre as nombre, SUM(productos_oficina.cantidad_asignada) as cantidad')
            ->groupBy('departamentos.id', 'departamentos.nombre')
            ->orderByDesc('cantidad')
            ->get()
            ->map(fn ($fila) => [
                'nombre' => (string) $fila->nombre,
                'cantidad' => (int) $fila->cantidad,
            ]);

        $productosAgrupados = $this->resumenService->obtenerProductosAgrupados();
        $stockBajo = $this->resumenService->filtrarProductosBajoStockAgrupados($productosAgrupados)->count();
        $vencidos = $this->vidaUtilService->getProductosVencidos()->count();
        $porVencer = $this->vidaUtilService->getProductosPorVencer(90)->count();
        $pendienteDecretoAlta = Producto::query()->where('estado', 'pendiente_decreto_alta')->count();
        $pendienteDecretoBaja = Producto::query()->where('estado', 'pendiente_decreto_baja')->count();
        $bajasInventario = SolicitudBajaProducto::query()->pendientesInventario()->count();
        $ocNuevas = OrdenCompra::query()
            ->whereIn('origen_creador', OrdenCompraOrigen::EXTERNOS)
            ->whereNull('vista_inventario_at')
            ->count();
        $salidasVencidas = SalidaTemporalProducto::query()->where('estado', 'vencida')->count();
        $siniestros = IncidenciaInventario::query()
            ->whereIn('tipo', ['siniestro_incendio', 'siniestro_robo', 'siniestro_inundacion', 'siniestro_otro'])
            ->whereIn('estado', ['abierta', 'en_investigacion'])
            ->count();

        $atencion = collect([
            ['etiqueta' => 'Stock bajo', 'cantidad' => $stockBajo, 'url' => route('inventario.productos.catalogo', ['stock_bajo' => 1]), 'icono' => 'fa-boxes-stacked'],
            ['etiqueta' => 'Vida útil vencida', 'cantidad' => $vencidos, 'url' => route('inventario.vida-util'), 'icono' => 'fa-clock'],
            ['etiqueta' => 'Por vencer (90 días)', 'cantidad' => $porVencer, 'url' => route('inventario.vida-util'), 'icono' => 'fa-hourglass-half'],
            ['etiqueta' => 'Pendiente decreto alta', 'cantidad' => $pendienteDecretoAlta, 'url' => route('inventario.decreto'), 'icono' => 'fa-file-signature'],
            ['etiqueta' => 'Pendiente decreto baja', 'cantidad' => $pendienteDecretoBaja, 'url' => route('inventario.decreto.historial'), 'icono' => 'fa-file-circle-xmark'],
            ['etiqueta' => 'Bajas por registrar', 'cantidad' => $bajasInventario, 'url' => route('inventario.solicitudes-baja.index'), 'icono' => 'fa-arrow-down'],
            ['etiqueta' => 'OC nuevas (adquisiciones)', 'cantidad' => $ocNuevas, 'url' => route('inventario.ordenes-compra.index', ['solo_nuevas' => 1]), 'icono' => 'fa-file-invoice'],
            ['etiqueta' => 'Salidas temporales vencidas', 'cantidad' => $salidasVencidas, 'url' => route('inventario.salidas-temporales.index'), 'icono' => 'fa-truck'],
            ['etiqueta' => 'Siniestros pendientes', 'cantidad' => $siniestros, 'url' => route('inventario.incidencias.index', ['estado' => 'abierta']), 'icono' => 'fa-triangle-exclamation'],
        ])->filter(fn (array $item) => $item['cantidad'] > 0)->values();

        return [
            'totales' => [
                'unidades' => $totalUnidades,
                'en_oficinas' => min($asignadasOficina, $totalUnidades),
                'en_bodega' => max(0, $enBodega),
                'tipos_catalogo' => $tiposCatalogo,
            ],
            'por_departamento' => $porDepartamento,
            'atencion' => $atencion,
        ];
    }
}
