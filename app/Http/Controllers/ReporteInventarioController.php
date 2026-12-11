<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Inventario\BuscarFoliosFacturasReporteAction;
use App\Actions\Inventario\ExportarReporteInventarioExcelAction;
use App\Actions\Inventario\GenerarGraficosReporteInventarioAction;
use App\Actions\Inventario\GenerarReportePorProductoAction;
use App\Actions\Inventario\ObtenerPanoramaReportesInventarioAction;
use App\Http\Requests\Inventario\ReporteInventarioRequest;
use App\Models\Categoria;
use App\Models\Departamento;
use App\Models\Oficina;
use App\Models\Producto;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class ReporteInventarioController extends Controller
{
    public function index(
        ReporteInventarioRequest $request,
        ObtenerPanoramaReportesInventarioAction $panoramaAction,
        GenerarReportePorProductoAction $reporteProducto,
        GenerarGraficosReporteInventarioAction $graficosReporte,
    ): View {
        $filtros = $request->validated();
        $tab = (string) ($filtros['tab'] ?? 'consulta');

        return view('inventario.reportes.index', [
            'tab' => $tab,
            'filtros' => $filtros,
            'panorama' => $panoramaAction->execute(),
            'reporteProducto' => $tab === 'consulta' ? $reporteProducto->execute($filtros) : null,
            'graficos' => $tab === 'graficos' ? $graficosReporte->execute() : null,
            'departamentos' => Departamento::query()->orderBy('nombre')->get(['id', 'nombre']),
            'oficinas' => Oficina::query()
                ->when(filled($filtros['departamento_id'] ?? null), fn (Builder $q) => $q->where('departamento_id', (int) $filtros['departamento_id']))
                ->orderBy('nombre')
                ->get(['id', 'nombre', 'departamento_id']),
            'categorias' => Categoria::query()->orderBy('nombre')->get(['id', 'nombre']),
            'catalogoProductos' => $this->opcionesCatalogo(),
        ]);
    }

    public function buscarFoliosFacturas(Request $request, BuscarFoliosFacturasReporteAction $action): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        return response()->json([
            'results' => $action->execute($validated['q'] ?? null),
        ]);
    }

    public function exportarPdf(
        ReporteInventarioRequest $request,
        GenerarReportePorProductoAction $reporteProducto,
    ): RedirectResponse|Response {
        $filtros = $request->validated();

        $reporte = $reporteProducto->execute($filtros);

        if (! $reporte['tiene_datos']) {
            return redirect()->route('inventario.reportes', $request->validated())
                ->with('error', 'No hay datos para exportar.');
        }

        $pdf = Pdf::loadView('inventario.reportes.pdf-producto', [
            'reporte' => $reporte,
            'generadoEl' => now()->format('d/m/Y H:i'),
        ])->setPaper('a4', 'landscape');

        $nombreArchivo = 'reporte_productos_'.date('Y-m-d_His').'.pdf';

        if ($request->boolean('descargar')) {
            return $pdf->download($nombreArchivo);
        }

        return $pdf->stream($nombreArchivo);
    }

    public function vistaPreviaExcel(
        ReporteInventarioRequest $request,
        GenerarReportePorProductoAction $reporteProducto,
    ): View|RedirectResponse {
        $filtros = $request->validated();

        $reporte = $reporteProducto->execute($filtros);

        if (! $reporte['tiene_datos']) {
            return redirect()->route('inventario.reportes', $request->validated())
                ->with('error', 'No hay datos para exportar.');
        }

        return view('inventario.reportes.preview-excel-producto', [
            'reporte' => $reporte,
            'generadoEl' => now()->format('d/m/Y H:i'),
        ]);
    }

    public function exportarExcel(
        ReporteInventarioRequest $request,
        GenerarReportePorProductoAction $reporteProducto,
        ExportarReporteInventarioExcelAction $exportarExcel,
    ): RedirectResponse|Response {
        $filtros = $request->validated();

        $reporte = $reporteProducto->execute($filtros);

        if (! $reporte['tiene_datos']) {
            return redirect()->route('inventario.reportes', $request->validated())
                ->with('error', 'No hay datos para exportar.');
        }

        $xml = $exportarExcel->reporteProducto($reporte);

        return response($xml, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="reporte_productos_'.date('Y-m-d_His').'.xlsx"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * @return \Illuminate\Support\Collection<int, object>
     */
    private function opcionesCatalogo(): \Illuminate\Support\Collection
    {
        $tangibles = Producto::query()
            ->selectRaw('tipo, codigo_barras as identificador, MIN(nombre) as nombre, COUNT(*) as unidades')
            ->where('tipo', 'tangible')
            ->whereNotNull('codigo_barras')->where('codigo_barras', '!=', '')
            ->groupBy('tipo', 'codigo_barras');

        $intangibles = Producto::query()
            ->selectRaw('tipo, nro_licencia as identificador, MIN(nombre) as nombre, COUNT(*) as unidades')
            ->where('tipo', 'intangible')
            ->whereNotNull('nro_licencia')->where('nro_licencia', '!=', '')
            ->groupBy('tipo', 'nro_licencia');

        return Producto::query()
            ->fromSub($tangibles->union($intangibles), 'catalogo')
            ->orderBy('nombre')
            ->get();
    }
}
