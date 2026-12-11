<?php

namespace App\Http\Controllers;

use App\Actions\Inventario\ActualizarFichaIdentificadorCatalogoAction;
use App\Actions\Inventario\FusionarIdentificadoresCatalogoAction;
use App\Actions\Inventario\ListarIdentificadoresCatalogoAction;
use App\Actions\Inventario\MarcarEtiquetasQrImpresasAction;
use App\Actions\Inventario\ActualizarEstadoEtiquetaQrProductoAction;
use App\Actions\Inventario\ActualizarIdentificacionDecretoAction;
use App\Actions\Inventario\AsegurarLoteRecepcionDesdeOrdenCompraAction;
use App\Actions\Inventario\GenerarPdfDecretoAction;
use App\Actions\Inventario\ObtenerProductosPorOficinasParaVistaAction;
use App\Actions\Inventario\RegistrarDecretoAction;
use App\Actions\Inventario\AsignarProductosTrasIngresoAction;
use App\Actions\Inventario\RegistrarIngresoProductosAction;
use App\Http\Requests\Inventario\StoreCategoriaRequest;
use App\Http\Requests\Inventario\StoreDecretoRequest;
use App\Http\Requests\Inventario\UpdateDecretoIdentificacionRequest;
use App\Http\Requests\Inventario\StoreOrdenCompraRequest;
use App\Http\Requests\Inventario\StoreProductoIngresoRequest;
use App\Http\Requests\Inventario\StoreRemateRequest;
use App\Http\Requests\Inventario\StoreVehiculoIngresoRequest;
use App\Http\Requests\Inventario\FusionarIdentificadoresCatalogoRequest;
use App\Http\Requests\Inventario\UpdateCategoriaRequest;
use App\Http\Requests\Inventario\UpdateIdentificadorCatalogoRequest;
use App\Http\Requests\Inventario\UpdateOrdenCompraRequest;
use App\Http\Requests\Inventario\UpdateProductoRequest;
use App\Http\Requests\SolicitarBajaInventarioRequest;
use App\Http\Requests\Inventario\UpdateRemateRequest;
use App\Models\Categoria;
use App\Models\Decreto;
use App\Models\Departamento;
use App\Models\Donacion;
use App\Models\Remate;
use App\Models\HistorialCompra;
use App\Models\IncidenciaInventario;
use App\Models\Lote;
use App\Models\Oficina;
use App\Models\OrdenCompra;
use App\Models\Producto;
use App\Models\ProductoOficina;
use App\Models\Proveedor;
use App\Models\SalidaTemporalProducto;
use App\Models\SolicitudAdquisicion;
use App\Models\User;
use App\Rules\RutChileno;
use App\Support\ModalidadIngresoProducto;
use App\Support\PatrimonioHistoricoAsignacionPrefill;
use App\Support\ProductoEstado;
use App\Services\InventarioAsignacionService;
use App\Services\InventarioBajaService;
use App\Services\InventarioDonacionService;
use App\Services\InventarioRemateService;
use App\Services\InventarioQrService;
use App\Services\ProductoImagenService;
use App\Services\InventarioResumenService;
use App\Services\InventarioRevisionService;
use App\Services\VidaUtilService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrCodeSvg;

class InventarioController extends Controller
{
    /**
     * Dashboard del encargado de inventario
     */
    public function dashboard(InventarioResumenService $inventarioResumenService)
    {
        $productosAgrupados = $inventarioResumenService->obtenerProductosAgrupados();

        // Productos con stock bajo (agrupados)
        $productos_bajo_stock = $inventarioResumenService->filtrarProductosBajoStockAgrupados($productosAgrupados);

        $totalProductos = $productosAgrupados->sum(function ($producto) {
            return max($producto->cantidad_total, 0);
        });

        $totalDisponibles = $productosAgrupados->sum(function ($producto) {
            return max($producto->cantidad_disponible, 0);
        });

        $totalAsignados = $productosAgrupados->sum(function ($producto) {
            return max($producto->cantidad_asignada, 0);
        });

        // Contar productos vencidos (agrupados)
        $productos_vencidos = $inventarioResumenService->filtrarProductosVencidosAgrupados($productosAgrupados);

        // Calcular estadísticas basadas en cantidades totales
        $stats = [
            'total_productos' => $totalProductos,
            'total_productos_unicos' => $productosAgrupados->count(),
            'productos_bajo_stock' => $productos_bajo_stock->count(),
            'productos_disponibles' => $totalDisponibles,
            'productos_asignados' => $totalAsignados,
            'productos_vencidos' => $productos_vencidos->count(),
            'productos_donados' => Producto::where('estado', 'donado')->count(),
            'productos_dados_de_baja' => Producto::where('estado', 'dado_de_baja')->count(),
            'productos_pendiente_decreto_baja' => Producto::where('estado', 'pendiente_decreto_baja')->count(),
            'total_procesos_compra' => OrdenCompra::count(),
            'procesos_este_mes' => OrdenCompra::whereMonth('fecha_orden', now()->month)->count(),
            'total_proveedores' => Proveedor::count(),
            'total_categorias' => Categoria::count(),
            'solicitudes_producto_recibidas' => SolicitudAdquisicion::query()->pendientesIngresoInventario()->count(),
            'solicitudes_producto_en_curso' => SolicitudAdquisicion::query()->enAdquisiciones()->count(),
        ];

        // Productos recientes (los 5 más recientes agrupados)
        $productos_recientes = $productosAgrupados->sortByDesc('fecha_creacion_mas_reciente')->take(5);

        return view('inventario.dashboard', compact('stats', 'productos_recientes', 'productos_bajo_stock'));
    }

    /**
     * Vista de decreto (contenido pendiente de definir).
     */
    public function decreto(): View
    {
        $decretos = Decreto::query()
            ->with(['creador:id,name', 'productos:id,nombre'])
            ->latest('fecha_decreto')
            ->latest('id')
            ->get();

        $productosPendientesDecreto = Producto::query()
            ->with([
                'categoria:id,nombre',
            ])
            ->where('estado', 'pendiente_decreto_alta')
            ->whereDoesntHave('decretos', function (Builder $q): void {
                $q->where('decretos.tipo', 'alta');
            })
            ->orderByDesc('created_at')
            ->limit(300)
            ->get([
                'id',
                'nombre',
                'marca',
                'lote',
                'codigo_barras',
                'numero_serie',
                'estado_fisico',
                'cantidad_agregada',
                'categoria_id',
            ]);

        $productosBajaNoFungibles = Producto::query()
            ->with([
                'categoria:id,nombre',
            ])
            ->where('estado', 'pendiente_decreto_baja')
            ->orderByDesc('updated_at')
            ->limit(300)
            ->get([
                'id',
                'nombre',
                'marca',
                'lote',
                'codigo_barras',
                'numero_serie',
                'estado_fisico',
                'cantidad_agregada',
                'categoria_id',
            ]);

        $rawOldFilas = old('filas_bienes');
        $oldFilas = [];
        if (is_array($rawOldFilas)) {
            $oldFilas = $rawOldFilas;
        } elseif (is_string($rawOldFilas) && $rawOldFilas !== '') {
            $decoded = json_decode($rawOldFilas, true);
            $oldFilas = is_array($decoded) ? $decoded : [];
        }

        $mapearCatalogo = static function (Producto $p): array {
            return [
                'id' => $p->id,
                'nombre' => $p->nombre,
                'marca' => $p->marca,
                'lote' => $p->lote,
                'codigo_barras' => $p->codigo_barras,
                'numero_serie' => $p->numero_serie,
                'estado_fisico' => $p->estado_fisico,
                'cantidad_agregada' => max(1, (int) ($p->cantidad_agregada ?? 0)),
                'categoria' => $p->categoria?->nombre,
            ];
        };

        $catalogoAlta = $productosPendientesDecreto
            ->map(fn (Producto $p): array => $mapearCatalogo($p))
            ->values()
            ->all();

        $catalogoBaja = $productosBajaNoFungibles
            ->map(fn (Producto $p): array => $mapearCatalogo($p))
            ->values()
            ->all();

        $defaultsPie = Decreto::defaultsPiePdf();

        $formDefaults = [
            'tipo' => old('tipo', 'alta'),
            'considerando' => old('considerando', ''),
            'vistos' => old('vistos', ''),
            'decreto' => old('decreto', ''),
            'filas' => $oldFilas,
            'pie_cierre' => old('pie_cierre', $defaultsPie['cierre']),
            'pie_firma_secretaria' => old('pie_firma_secretaria', $defaultsPie['secretaria']),
            'pie_firma_alcalde' => old('pie_firma_alcalde', $defaultsPie['alcalde']),
            'pie_distribucion' => old('pie_distribucion', $defaultsPie['distribucion']),
        ];

        return view('inventario.decreto.index', [
            'decretos' => $decretos,
            'totalAlta' => $decretos->where('tipo', 'alta')->count(),
            'totalBaja' => $decretos->where('tipo', 'baja')->count(),
            'totalOtro' => $decretos->where('tipo', 'otro')->count(),
            'productosPendientesDecreto' => $productosPendientesDecreto,
            'productosBajaNoFungibles' => $productosBajaNoFungibles,
            'catalogoAlta' => $catalogoAlta,
            'catalogoBaja' => $catalogoBaja,
            'formDefaults' => $formDefaults,
        ]);
    }

    public function decretoPdf(Request $request, Decreto $decreto, GenerarPdfDecretoAction $action): Response
    {
        return $action->execute($decreto, $request->boolean('descargar'));
    }

    public function historialDecretos(): View
    {
        $decretos = Decreto::query()
            ->with(['creador:id,name', 'productos:id,nombre'])
            ->latest('fecha_decreto')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('inventario.decreto.historial', [
            'decretos' => $decretos,
        ]);
    }

    public function guardarDecreto(StoreDecretoRequest $request, RegistrarDecretoAction $registrarDecretoAction)
    {
        $decreto = $registrarDecretoAction->execute($request);

        $tipoTexto = match ($decreto->tipo) {
            'alta' => 'alta',
            'baja' => 'baja',
            default => 'otro',
        };

        return redirect()
            ->route('inventario.decreto')
            ->with('success', "Decreto ({$tipoTexto}) registrado correctamente.");
    }

    public function actualizarIdentificacionDecreto(
        UpdateDecretoIdentificacionRequest $request,
        Decreto $decreto,
        ActualizarIdentificacionDecretoAction $action
    ) {
        $action->execute($decreto, $request->validated());

        return redirect()
            ->route('inventario.decreto.historial', ['page' => $request->input('page')])
            ->with('success', 'Número y fecha del decreto actualizados.');
    }

    /**
     * Resumen de alertas (stock, vencimientos y salidas temporales vencidas) para la campana de la navbar.
     */
    public function alertasNavbar(InventarioResumenService $inventarioResumenService): JsonResponse
    {
        $productosAgrupados = $inventarioResumenService->obtenerProductosAgrupados();
        $productosBajoStock = $inventarioResumenService->filtrarProductosBajoStockAgrupados($productosAgrupados);
        $productosVencidos = app(VidaUtilService::class)->getProductosVencidos();
        $salidasTemporalesVencidas = SalidaTemporalProducto::query()
            ->where('estado', 'vencida')
            ->count();
        $siniestrosPendientes = IncidenciaInventario::query()
            ->whereIn('tipo', [
                'siniestro_incendio',
                'siniestro_robo',
                'siniestro_inundacion',
                'siniestro_otro',
            ])
            ->whereIn('estado', ['abierta', 'en_investigacion'])
            ->count();

        $nStock = $productosBajoStock->count();
        $nVenc = $productosVencidos->count();
        $nSalidasVencidas = (int) $salidasTemporalesVencidas;
        $nSiniestrosPendientes = (int) $siniestrosPendientes;

        $nOrdenesExternas = OrdenCompra::query()
            ->whereIn('origen_creador', \App\Support\OrdenCompraOrigen::EXTERNOS)
            ->whereNull('vista_inventario_at')
            ->count();

        $nSolicitudesProductoRecibidas = SolicitudAdquisicion::query()
            ->pendientesIngresoInventario()
            ->count();
        $nSolicitudesProductoSinVer = SolicitudAdquisicion::query()
            ->sinVerInventario()
            ->count();

        return response()->json([
            'stock_bajo' => [
                'count' => $nStock,
                'url' => route('inventario.productos.catalogo', ['stock_bajo' => 1]),
                'titulo' => 'Alertas de stock',
                'mensaje' => $nStock > 0
                    ? "Hay {$nStock} grupo(s) de producto con stock bajo."
                    : 'Sin alertas de stock',
            ],
            'vencidos' => [
                'count' => $nVenc,
                'url' => route('inventario.vida-util'),
                'titulo' => 'Productos vencidos',
                'mensaje' => $nVenc > 0
                    ? "Hay {$nVenc} grupo(s) con vencimientos a revisar."
                    : 'Sin productos vencidos',
            ],
            'salidas_temporales_vencidas' => [
                'count' => $nSalidasVencidas,
                'url' => route('inventario.salidas-temporales.index'),
                'titulo' => 'Salidas temporales vencidas',
                'mensaje' => $nSalidasVencidas > 0
                    ? "Hay {$nSalidasVencidas} salida(s) temporal(es) vencida(s) pendientes de retorno."
                    : 'Sin salidas temporales vencidas',
            ],
            'siniestros_pendientes' => [
                'count' => $nSiniestrosPendientes,
                'url' => route('inventario.incidencias.index', ['estado' => 'abierta']),
                'titulo' => 'Siniestros reportados',
                'mensaje' => $nSiniestrosPendientes > 0
                    ? "Hay {$nSiniestrosPendientes} siniestro(s) pendiente(s) de revisión."
                    : 'Sin siniestros pendientes',
            ],
            'ordenes_compra_externas' => [
                'count' => $nOrdenesExternas,
                'url' => route('inventario.ordenes-compra.index', ['solo_nuevas' => 1]),
                'titulo' => 'Órdenes de compra',
                'mensaje' => $nOrdenesExternas > 0
                    ? "Hay {$nOrdenesExternas} orden(es) creada(s) por Adquisiciones o Finanzas sin revisar."
                    : 'Sin órdenes nuevas de otras áreas',
            ],
            'solicitudes_producto' => [
                'count' => $nSolicitudesProductoSinVer,
                'url' => route(
                    'inventario.solicitud-adquisicion.index',
                    $nSolicitudesProductoRecibidas > 0 ? ['estado' => 'recibida'] : []
                ),
                'titulo' => 'Solicitudes de producto',
                'mensaje' => $nSolicitudesProductoSinVer > 0
                    ? ($nSolicitudesProductoRecibidas > 0
                        ? "Hay {$nSolicitudesProductoSinVer} solicitud(es) sin revisar ({$nSolicitudesProductoRecibidas} recibida(s) por ingresar)."
                        : "Hay {$nSolicitudesProductoSinVer} solicitud(es) de producto sin revisar.")
                    : 'Sin solicitudes de producto sin revisar',
            ],
            'total' => $nStock + $nVenc + $nSalidasVencidas + $nSiniestrosPendientes + $nOrdenesExternas + $nSolicitudesProductoSinVer,
        ]);
    }

    /**
     * Mostrar cards de gestión de productos
     */
    public function index()
    {
        return view('inventario.productos.index');
    }

    public function identificadoresCatalogo(Request $request, ListarIdentificadoresCatalogoAction $listarIdentificadores): \Illuminate\View\View
    {
        $identificadores = $listarIdentificadores->execute(
            $request->input('buscar'),
            $request->input('tipo'),
            (int) $request->input('per_page', 30)
        );

        return view('inventario.productos.identificadores.index', compact('identificadores'));
    }

    public function editIdentificadorCatalogo(Request $request): \Illuminate\View\View|\Illuminate\Http\RedirectResponse
    {
        $tipo = (string) $request->query('tipo', '');
        $identificador = trim((string) $request->query('identificador', ''));

        if (! in_array($tipo, ['tangible', 'intangible'], true) || $identificador === '') {
            return redirect()
                ->route('inventario.productos.identificadores.index')
                ->with('error', 'Identificador de catálogo no válido.');
        }

        $referencia = $tipo === 'intangible'
            ? Producto::referenciaCatalogoPorIdentificador('intangible', null, $identificador)
            : Producto::referenciaCatalogoPorIdentificador('tangible', $identificador);

        if ($referencia === null) {
            return redirect()
                ->route('inventario.productos.identificadores.index')
                ->with('error', 'No se encontró el identificador solicitado.');
        }

        $unidades = $tipo === 'intangible'
            ? Producto::query()->where('tipo', 'intangible')->where('nro_licencia', $identificador)->count()
            : Producto::query()->where('tipo', 'tangible')->where('codigo_barras', $identificador)->count();

        $categorias = Categoria::orderBy('nombre')->get();

        return view('inventario.productos.identificadores.edit', [
            'referencia' => $referencia->load('categoria'),
            'tipo' => $tipo,
            'identificador' => $identificador,
            'unidades' => $unidades,
            'categorias' => $categorias,
        ]);
    }

    public function updateIdentificadorCatalogo(
        UpdateIdentificadorCatalogoRequest $request,
        ActualizarFichaIdentificadorCatalogoAction $actualizarFicha
    ): \Illuminate\Http\RedirectResponse {
        try {
            $actualizarFicha->execute($request->validated());

            return redirect()
                ->route('inventario.productos.identificadores.edit', [
                    'tipo' => $request->input('tipo'),
                    'identificador' => $request->input('identificador'),
                ])
                ->with('success', 'Identificador y ficha de catálogo actualizados. Si cambiaste tipo o código/licencia, todas las unidades del grupo fueron reagrupadas; marca y descripción de cada unidad se mantienen.');

        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'No se pudo actualizar el identificador: '.$e->getMessage());
        }
    }

    public function vistaPreviaFusionIdentificador(Request $request): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'producto_id' => 'required|integer|min:1',
            'tipo_destino' => 'required|in:tangible,intangible',
            'identificador_destino' => 'required|string|max:100',
        ]);

        $productoId = (int) $validated['producto_id'];
        $tipoDestino = (string) $validated['tipo_destino'];
        $identificadorDestino = trim((string) $validated['identificador_destino']);

        $producto = Producto::query()->with('categoria')->find($productoId);

        if ($producto === null) {
            return response()->json([
                'encontrado' => false,
                'mensaje' => 'No existe ningún producto con el ID '.$productoId.'.',
            ]);
        }

        $identificadorOrigen = $producto->tipo === 'intangible'
            ? trim((string) ($producto->nro_licencia ?? ''))
            : trim((string) ($producto->codigo_barras ?? ''));

        if ($identificadorOrigen === '') {
            return response()->json([
                'encontrado' => true,
                'mensaje' => 'La unidad #'.$productoId.' no tiene código de barras ni licencia de catálogo.',
                'producto' => $this->formatearProductoVistaPreviaFusion($producto),
            ]);
        }

        $grupo = Producto::queryPorIdentificadorCatalogo($producto->tipo, $identificadorOrigen)
            ->with('categoria')
            ->orderBy('id')
            ->get();

        $referencia = $grupo->first();
        $estadosVisibles = Producto::mapaEstadosColumnaInventario($grupo);
        $custodiasActivas = ProductoOficina::query()
            ->whereIn('producto_id', $grupo->pluck('id'))
            ->whereIn('estado', ['activa', 'reingresado'])
            ->with('oficina:id,nombre')
            ->get()
            ->groupBy('producto_id');

        $tieneAsignacionesActivas = Producto::grupoTieneUnidadesNoFusionables($grupo->pluck('id'));

        $esCatalogoDestino = $producto->tipo === $tipoDestino && $identificadorOrigen === $identificadorDestino;
        $tipoIncompatible = $producto->tipo !== $tipoDestino;

        $advertencias = [];

        if ($esCatalogoDestino) {
            $advertencias[] = 'Esta unidad ya pertenece al catálogo destino; no puedes fusionarla consigo misma.';
        }

        if ($tipoIncompatible) {
            $advertencias[] = 'El tipo del origen ('.$producto->tipo.') no coincide con el destino ('.$tipoDestino.').';
        }

        if ($tieneAsignacionesActivas) {
            $advertencias[] = 'Este catálogo duplicado tiene unidades asignadas. Al fusionar se eliminarán esas unidades y sus asignaciones; las del catálogo destino no cambian.';
        }

        return response()->json([
            'encontrado' => true,
            'producto' => $this->formatearProductoVistaPreviaFusion($producto, $estadosVisibles, $custodiasActivas),
            'catalogo' => [
                'identificador' => $identificadorOrigen,
                'tipo' => $producto->tipo,
                'tipo_etiqueta' => $producto->tipo === 'intangible' ? 'Licencia' : 'Código de barras',
                'unidades' => $grupo->count(),
                'nombre_referencia' => $referencia?->nombre,
                'marca_referencia' => $referencia?->marca,
                'categoria' => $referencia?->categoria?->nombre,
                'producto_referencia_id' => $referencia?->id,
                'unidades_detalle' => $grupo->map(function (Producto $unidad) use ($estadosVisibles, $custodiasActivas): array {
                    $estadoVisible = $estadosVisibles[$unidad->id] ?? (string) $unidad->estado;
                    $asignacion = $custodiasActivas->get($unidad->id)?->first();

                    return [
                        'id' => $unidad->id,
                        'nombre' => $unidad->nombre,
                        'estado' => $estadoVisible,
                        'estado_label' => ProductoEstado::label($estadoVisible),
                        'estado_bd' => $unidad->estado,
                        'numero_serie' => $unidad->numero_serie,
                        'marca' => $unidad->marca,
                        'oficina_asignacion' => $asignacion?->oficina?->nombre,
                        'asignacion_estado' => $asignacion?->estado,
                    ];
                })->values()->all(),
            ],
            'es_catalogo_destino' => $esCatalogoDestino,
            'tipo_incompatible' => $tipoIncompatible,
            'tiene_asignaciones_activas' => $tieneAsignacionesActivas,
            'advertencias' => $advertencias,
            'puede_fusionar' => ! $esCatalogoDestino && ! $tipoIncompatible,
        ]);
    }

    /**
     * @param  \Illuminate\Support\Collection<int, \Illuminate\Support\Collection<int, ProductoOficina>>|null  $custodiasActivas
     * @param  array<int, string>|null  $estadosVisibles
     * @return array<string, mixed>
     */
    private function formatearProductoVistaPreviaFusion(
        Producto $producto,
        ?array $estadosVisibles = null,
        $custodiasActivas = null
    ): array {
        $identificador = $producto->tipo === 'intangible'
            ? $producto->nro_licencia
            : $producto->codigo_barras;

        $estadoVisible = $estadosVisibles[$producto->id] ?? (string) $producto->estado;
        $asignacion = $custodiasActivas?->get($producto->id)?->first();

        return [
            'id' => $producto->id,
            'nombre' => $producto->nombre,
            'marca' => $producto->marca,
            'descripcion' => $producto->descripcion,
            'estado' => $estadoVisible,
            'estado_label' => ProductoEstado::label($estadoVisible),
            'estado_bd' => $producto->estado,
            'numero_serie' => $producto->numero_serie,
            'tipo' => $producto->tipo,
            'identificador' => $identificador,
            'categoria' => $producto->categoria?->nombre,
            'oficina_asignacion' => $asignacion?->oficina?->nombre,
        ];
    }

    public function fusionarIdentificadorCatalogo(
        FusionarIdentificadoresCatalogoRequest $request,
        FusionarIdentificadoresCatalogoAction $fusionar
    ): \Illuminate\Http\RedirectResponse {
        try {
            $resultado = $fusionar->execute(
                (string) $request->input('tipo_destino'),
                (string) $request->input('identificador_destino'),
                (int) $request->input('producto_origen_id'),
            );

            $mensajeExito = 'Fusión completada: se eliminaron '.$resultado['unidades_eliminadas'].' unidad(es) duplicadas del identificador «'
                .$resultado['identificador_origen'].'». Permanecen '.$resultado['unidades_destino']
                .' unidad(es) en «'.$resultado['identificador_destino'].'» (referencia de catálogo correcta).';

            if (($resultado['asignaciones_eliminadas'] ?? 0) > 0) {
                $mensajeExito .= ' También se quitaron '.$resultado['asignaciones_eliminadas'].' asignación(es) del catálogo duplicado.';
            }

            return redirect()
                ->route('inventario.productos.identificadores.edit', [
                    'tipo' => $resultado['tipo'],
                    'identificador' => $resultado['identificador_destino'],
                ])
                ->with('success', $mensajeExito);
        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'No se pudo fusionar: '.$e->getMessage());
        }
    }

    /**
     * Vista consolidada: oficinas municipales con bienes asignados activos y fechas de vigencia.
     */
    public function productosEnOficinas(): View
    {
        return view(
            'inventario.productos.en-oficinas',
            app(ObtenerProductosPorOficinasParaVistaAction::class)->executeListado()
        );
    }

    /**
     * Bienes con asignación activa en una oficina concreta.
     */
    public function productosEnOficinaDetalle(Oficina $oficina, InventarioQrService $inventarioQrService): View
    {
        /** @var \App\Models\User|null $usuario */
        $usuario = Auth::user();

        $inventarioQrService->sincronizarEstadoQrOficina(
            (int) $oficina->id,
            $usuario !== null ? (int) $usuario->id : null,
        );

        $oficina->unsetRelation('qrActivo');

        $vistaAction = app(ObtenerProductosPorOficinasParaVistaAction::class);

        return view('inventario.productos.en-oficinas-detalle', array_merge(
            $vistaAction->executeDetalle($oficina, agrupar: true),
            ['vistaAction' => $vistaAction, 'es_bodega' => false]
        ));
    }

    /**
     * Bienes en bodega (sin asignación activa a oficina): impresión masiva de etiquetas QR.
     */
    public function productosEnBodegaDetalle(): View
    {
        $vistaAction = app(ObtenerProductosPorOficinasParaVistaAction::class);

        return view('inventario.productos.en-oficinas-detalle', array_merge(
            $vistaAction->executeDetalleBodega(agrupar: true),
            ['vistaAction' => $vistaAction]
        ));
    }

    /**
     * Vista imprimible del QR de oficina (misma lógica que funcionario/director, autorizado para encargado de inventario).
     */
    public function imprimirQrOficina(Oficina $oficina, InventarioQrService $inventarioQrService): View|RedirectResponse
    {
        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        try {
            $resultado = $inventarioQrService->obtenerQrOficinaImprimible(
                $usuario,
                (int) $oficina->id,
                true,
                true
            );
        } catch (\RuntimeException $e) {
            $mensaje = $e->getMessage();

            if ($mensaje === 'No tienes permisos para descargar el QR de esta oficina.') {
                abort(403, $mensaje);
            }

            return redirect()
                ->route('inventario.productos.en-oficinas.detalle', $oficina)
                ->with('error', $mensaje);
        }

        return view('inventario.productos.imprimir-qr-oficina', [
            'oficina' => $resultado['oficina'],
            'qrOficina' => $resultado['qrOficina'],
        ]);
    }

    /**
     * Catálogo unificado: todas las unidades (con y sin lote) con filtros de búsqueda.
     */
    public function catalogoProductos(Request $request, InventarioResumenService $inventarioResumenService): View
    {
        $query = Producto::query()
            ->with([
                'categoria',
                'proveedor',
                'departamento',
                'oficina',
                'asignaciones' => function ($q) {
                    $q->whereIn('estado', ['activa', 'reingresado'])
                        ->with(['oficina:id,nombre'])
                        ->latest('id');
                },
            ])
            ->withCount([
                'asignaciones as asignaciones_activas_count' => function ($q) {
                    $q->whereIn('estado', ['activa', 'reingresado']);
                },
            ]);

        $soloOperativos = $request->boolean('solo_operativos');
        $filtroStockBajo = $request->boolean('stock_bajo');

        if ($filtroStockBajo) {
            $claves = $inventarioResumenService->clavesCatalogoBajoStock();
            $query->where(function ($q) use ($claves) {
                $hasAny = false;

                if ($claves['codigos_barras'] !== []) {
                    $q->orWhereIn('codigo_barras', $claves['codigos_barras']);
                    $hasAny = true;
                }
                if ($claves['nros_licencia'] !== []) {
                    $q->orWhereIn('nro_licencia', $claves['nros_licencia']);
                    $hasAny = true;
                }
                if ($claves['numeros_serie'] !== []) {
                    $q->orWhereIn('numero_serie', $claves['numeros_serie']);
                    $hasAny = true;
                }
                if ($claves['ids'] !== []) {
                    $q->orWhereIn('id', $claves['ids']);
                    $hasAny = true;
                }

                if (! $hasAny) {
                    $q->whereRaw('0 = 1');
                }
            });
        }

        // Por defecto el catálogo muestra TODAS las unidades (todos los estados patrimoniales).
        // Con solo_operativos=1 se aplica el recorte operativo (sin donados, bajas ni vencidos por fecha).
        if ($soloOperativos) {
            $hoy = now()->toDateString();
            $query->whereNotIn('estado', ['donado', 'dado_de_baja', 'pendiente_decreto_baja'])
                ->where(function ($q) use ($hoy) {
                    $q->where(function ($tangible) use ($hoy) {
                        $tangible->where('tipo', 'tangible')
                            ->where(function ($v) use ($hoy) {
                                $v->whereNull('fecha_vencimiento')
                                    ->orWhereDate('fecha_vencimiento', '>', $hoy);
                            });
                    })->orWhere(function ($intangible) use ($hoy) {
                        $intangible->where('tipo', 'intangible')
                            ->where(function ($v) use ($hoy) {
                                $v->whereNull('fecha_vencimiento_licencia')
                                    ->orWhereDate('fecha_vencimiento_licencia', '>', $hoy);
                            });
                    });
                });
        }

        if ($request->filled('categoria_filtro')) {
            if ((string) $request->categoria_filtro === '0') {
                $query->whereNull('categoria_id');
            } else {
                $query->where('categoria_id', $request->categoria_filtro);
            }
        }

        if ($request->filled('registro')) {
            if ($request->registro === 'en_lote') {
                $query->where(function ($q) {
                    $q->whereNotNull('lote_id')
                        ->orWhere(function ($q2) {
                            $q2->whereNotNull('lote')->where('lote', '!=', '');
                        });
                });
            } elseif ($request->registro === 'sin_lote') {
                $query->whereNull('lote_id')
                    ->where(function ($q) {
                        $q->whereNull('lote')->orWhere('lote', '');
                    });
            }
        }

        if ($request->filled('estado')) {
            $estado = $request->estado;
            if ($estado === 'vencido') {
                $query->vencidos();
            } elseif ($estado === 'asignado') {
                $query->where(function ($q) {
                    $q->where('estado', 'asignado')
                        ->orWhereHas('asignaciones', function ($aq) {
                            $aq->whereIn('estado', ['activa', 'reingresado']);
                        });
                });
            } elseif ($estado === 'reingresado') {
                $query->where('estado', 'reingresado');
            } else {
                $query->where('estado', $estado);
            }
        }

        if ($request->filled('tipo')) {
            if ($request->tipo === 'vehiculo') {
                $query->where('es_vehiculo', true);
            } else {
                $query->where('tipo', $request->tipo);
            }
        }

        if ($request->filled('tipo_licencia')) {
            $query->where('tipo_licencia', $request->tipo_licencia);
        }

        if ($request->filled('oficina_asignada_id')) {
            $oficinaAsignadaId = (int) $request->oficina_asignada_id;
            $query->whereHas('asignaciones', function ($aq) use ($oficinaAsignadaId) {
                $aq->whereIn('estado', ['activa', 'reingresado'])
                    ->where('oficina_id', $oficinaAsignadaId);
            });
        }

        if ($request->filled('fecha_desde')) {
            $query->whereDate('created_at', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $query->whereDate('created_at', '<=', $request->fecha_hasta);
        }

        if ($request->filled('precio_min')) {
            $query->where('precio_compra', '>=', $request->precio_min);
        }
        if ($request->filled('precio_max')) {
            $query->where('precio_compra', '<=', $request->precio_max);
        }

        if ($request->filled('codigo')) {
            $query->where('codigo_barras', $request->codigo);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', '%'.$search.'%')
                    ->orWhere('codigo_barras', 'like', '%'.$search.'%')
                    ->orWhere('numero_serie', 'like', '%'.$search.'%')
                    ->orWhere('lote', 'like', '%'.$search.'%')
                    ->orWhere('nro_licencia', 'like', '%'.$search.'%')
                    ->orWhere('patente', 'like', '%'.$search.'%')
                    ->orWhere('numero_motor', 'like', '%'.$search.'%')
                    ->orWhere('numero_chasis', 'like', '%'.$search.'%')
                    ->orWhereHas('categoria', function ($catQuery) use ($search) {
                        $catQuery->where('nombre', 'like', '%'.$search.'%');
                    });
            });
        }

        $sortBy = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $allowedSort = ['created_at', 'nombre', 'codigo_barras', 'estado', 'precio_compra', 'numero_serie'];
        if (! in_array($sortBy, $allowedSort, true)) {
            $sortBy = 'created_at';
        }
        if (! in_array($sortDirection, ['asc', 'desc'], true)) {
            $sortDirection = 'desc';
        }

        // Desempate por id: orden estable aunque created_at/nombre se repitan.
        $query->orderBy($sortBy, $sortDirection)->orderBy('id', $sortDirection);

        $rawPerPage = $request->input('per_page', 'all');
        $allowedNumeric = [25, 50, 100, 200, 500];

        if ($rawPerPage === null || $rawPerPage === '' || $rawPerPage === 'all') {
            $catalogoSinPaginacion = true;
            $productos = $query->get();
        } else {
            $perPage = (int) $rawPerPage;
            $catalogoSinPaginacion = false;
            if (! in_array($perPage, $allowedNumeric, true)) {
                $perPage = 50;
            }
            $productos = $query->paginate($perPage)->withQueryString();
        }

        $categorias = Categoria::orderBy('nombre')->get();
        $oficinasFiltro = Oficina::query()->orderBy('nombre')->get(['id', 'nombre']);

        return view('inventario.productos.catalogo', compact(
            'productos',
            'categorias',
            'catalogoSinPaginacion',
            'allowedNumeric',
            'oficinasFiltro',
            'soloOperativos',
            'filtroStockBajo'
        ));
    }

    /**
     * Listar todos los lotes (vista agrupada)
     */
    public function lista(Request $request): View
    {
        $query = Lote::query()
            ->with(['proveedor', 'ordenCompra'])
            ->withCount('productos')
            ->orderByDesc('id');

        if ($request->filled('buscar')) {
            $term = '%'.$request->get('buscar').'%';
            $query->where(function ($q) use ($term): void {
                $q->where('codigo', 'like', $term)
                    ->orWhere('descripcion', 'like', $term);
            });
        }

        $lotes = $query->paginate(20)->withQueryString();

        return view('inventario.productos.lista', compact('lotes'));
    }

    /**
     * Mostrar productos individuales con filtros
     */
    public function productosIndividuales(Request $request)
    {
        $query = Producto::with(['categoria', 'proveedor', 'departamento', 'oficina']);

        // Filtro por categoría (si se especifica en el filtro)
        if ($request->filled('categoria_filtro')) {
            if ($request->categoria_filtro == 0) {
                $query->whereNull('categoria_id');
            } else {
                $query->where('categoria_id', $request->categoria_filtro);
            }
        }

        // Filtro por estado
        if ($request->filled('estado')) {
            $estado = $request->estado;

            if ($estado === 'vencido') {
                // Filtrar productos vencidos (no es un estado en la BD, se calcula por fecha)
                $query->vencidos();
            } else {
                // Estados normales de la base de datos
                $query->where('estado', $estado);
            }
        }

        // Filtro por tipo de producto
        if ($request->filled('tipo')) {
            if ($request->tipo === 'vehiculo') {
                $query->where('es_vehiculo', true);
            } else {
                $query->where('tipo', $request->tipo);
            }
        }

        // Filtro por proveedor
        if ($request->filled('proveedor_id')) {
            $query->where('proveedor_id', $request->proveedor_id);
        }

        // Filtro por tipo de licencia (para productos intangibles)
        if ($request->filled('tipo_licencia')) {
            $query->where('tipo_licencia', $request->tipo_licencia);
        }

        // Filtro por rango de fechas
        if ($request->filled('fecha_desde')) {
            $query->whereDate('created_at', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $query->whereDate('created_at', '<=', $request->fecha_hasta);
        }

        // Filtro por rango de precios
        if ($request->filled('precio_min')) {
            $query->where('precio_compra', '>=', $request->precio_min);
        }
        if ($request->filled('precio_max')) {
            $query->where('precio_compra', '<=', $request->precio_max);
        }

        // Filtro por código de barras específico
        if ($request->filled('codigo')) {
            $query->where('codigo_barras', $request->codigo);
        }

        // Búsqueda mejorada que incluye nombre de categoría
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                    ->orWhere('codigo_barras', 'like', "%{$search}%")
                    ->orWhere('numero_serie', 'like', "%{$search}%")
                    ->orWhere('lote', 'like', "%{$search}%")
                    ->orWhere('nro_licencia', 'like', "%{$search}%")
                    ->orWhere('patente', 'like', "%{$search}%")
                    ->orWhere('numero_motor', 'like', "%{$search}%")
                    ->orWhere('numero_chasis', 'like', "%{$search}%")
                    ->orWhereHas('categoria', function ($catQuery) use ($search) {
                        $catQuery->where('nombre', 'like', "%{$search}%");
                    });
            });
        }

        // Ordenamiento
        $sortBy = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortBy, $sortDirection);

        // Obtener categorías con conteo de productos filtrados
        $categorias = Categoria::withCount(['productos' => function ($query) use ($request) {
            // Aplicar los mismos filtros que en la query principal
            if ($request->filled('estado')) {
                $estado = $request->estado;

                if ($estado === 'vencido') {
                    // Filtrar productos vencidos (no es un estado en la BD, se calcula por fecha)
                    $query->vencidos();
                } else {
                    // Estados normales de la base de datos
                    $query->where('estado', $estado);
                }
            }
            if ($request->filled('tipo')) {
                if ($request->tipo === 'vehiculo') {
                    $query->where('es_vehiculo', true);
                } else {
                    $query->where('tipo', $request->tipo);
                }
            }
            if ($request->filled('proveedor_id')) {
                $query->where('proveedor_id', $request->proveedor_id);
            }
            if ($request->filled('tipo_licencia')) {
                $query->where('tipo_licencia', $request->tipo_licencia);
            }
            if ($request->filled('fecha_desde')) {
                $query->whereDate('created_at', '>=', $request->fecha_desde);
            }
            if ($request->filled('fecha_hasta')) {
                $query->whereDate('created_at', '<=', $request->fecha_hasta);
            }
            if ($request->filled('precio_min')) {
                $query->where('precio_compra', '>=', $request->precio_min);
            }
            if ($request->filled('precio_max')) {
                $query->where('precio_compra', '<=', $request->precio_max);
            }
            if ($request->filled('codigo')) {
                $query->where('codigo_barras', $request->codigo);
            }
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('nombre', 'like', "%{$search}%")
                        ->orWhere('codigo_barras', 'like', "%{$search}%")
                        ->orWhere('numero_serie', 'like', "%{$search}%")
                        ->orWhere('lote', 'like', "%{$search}%")
                        ->orWhere('nro_licencia', 'like', "%{$search}%")
                        ->orWhere('patente', 'like', "%{$search}%")
                        ->orWhere('numero_motor', 'like', "%{$search}%")
                        ->orWhere('numero_chasis', 'like', "%{$search}%");
                });
            }
        }])->get();

        // Agregar categoría "Sin Categoría" si hay productos sin categoría
        $productosSinCategoria = $query->whereNull('categoria_id')->count();
        if ($productosSinCategoria > 0) {
            $categoriaSinCategoria = new \App\Models\Categoria;
            $categoriaSinCategoria->id = 0;
            $categoriaSinCategoria->nombre = 'Sin Categoría';
            $categoriaSinCategoria->descripcion = 'Productos sin categoría asignada';
            $categoriaSinCategoria->productos_count = $productosSinCategoria;
            $categorias->prepend($categoriaSinCategoria);
        }

        $proveedores = Proveedor::all();

        return view('inventario.productos.individuales', compact('categorias', 'proveedores'));
    }

    /**
     * Mostrar productos individuales filtrados por categoría
     */
    public function productosPorCategoria(Request $request, ?int $categoria_id = null)
    {
        $query = Producto::with(['categoria', 'proveedor', 'departamento', 'oficina']);

        // Filtro por categoría (si viene de la URL)
        if ($categoria_id !== null) {
            if ($categoria_id == 0) {
                // Productos sin categoría
                $query->whereNull('categoria_id');
                $categoriaActual = (object) ['id' => 0, 'nombre' => 'Sin Categoría', 'descripcion' => 'Productos sin categoría asignada'];
            } else {
                $query->where('categoria_id', $categoria_id);
                $categoriaActual = Categoria::find($categoria_id);
            }
        } else {
            $categoriaActual = null;
        }

        // Filtro por estado
        if ($request->filled('estado')) {
            $estado = $request->estado;

            if ($estado === 'vencido') {
                // Filtrar productos vencidos (no es un estado en la BD, se calcula por fecha)
                $query->vencidos();
            } else {
                // Estados normales de la base de datos
                $query->where('estado', $estado);
            }
        }

        // Filtro por tipo de producto
        if ($request->filled('tipo')) {
            if ($request->tipo === 'vehiculo') {
                $query->where('es_vehiculo', true);
            } else {
                $query->where('tipo', $request->tipo);
            }
        }

        // Filtro por proveedor
        if ($request->filled('proveedor_id')) {
            $query->where('proveedor_id', $request->proveedor_id);
        }

        // Filtro por tipo de licencia (para productos intangibles)
        if ($request->filled('tipo_licencia')) {
            $query->where('tipo_licencia', $request->tipo_licencia);
        }

        // Filtro por rango de fechas
        if ($request->filled('fecha_desde')) {
            $query->whereDate('created_at', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $query->whereDate('created_at', '<=', $request->fecha_hasta);
        }

        // Filtro por rango de precios
        if ($request->filled('precio_min')) {
            $query->where('precio_compra', '>=', $request->precio_min);
        }
        if ($request->filled('precio_max')) {
            $query->where('precio_compra', '<=', $request->precio_max);
        }

        // Búsqueda por nombre o código de barras
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                    ->orWhere('codigo_barras', 'like', "%{$search}%")
                    ->orWhere('numero_serie', 'like', "%{$search}%")
                    ->orWhere('lote', 'like', "%{$search}%")
                    ->orWhere('nro_licencia', 'like', "%{$search}%")
                    ->orWhere('patente', 'like', "%{$search}%")
                    ->orWhere('numero_motor', 'like', "%{$search}%")
                    ->orWhere('numero_chasis', 'like', "%{$search}%");
            });
        }

        // Ordenamiento
        $sortBy = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortBy, $sortDirection);

        // Obtener estadísticas de la categoría
        $estadisticas = $this->obtenerEstadisticasCategoria($categoria_id);

        // Obtener productos paginados
        $productos = $query->paginate(20);
        $categorias = Categoria::all();
        $proveedores = Proveedor::all();

        // Vista de lista o cards - Forzar tabla para productos por categoría
        $vista = $request->get('vista', 'lista'); // 'cards' o 'lista' - Por defecto lista para categorías

        return view('inventario.productos.individuales', compact('productos', 'categorias', 'proveedores', 'categoriaActual', 'estadisticas', 'vista'));
    }

    /**
     * Obtener estadísticas de una categoría específica
     */
    private function obtenerEstadisticasCategoria(int $categoria_id): array
    {
        $query = Producto::query();

        if ($categoria_id == 0) {
            $query->whereNull('categoria_id');
        } elseif ($categoria_id !== null) {
            $query->where('categoria_id', $categoria_id);
        }

        $productos = $query->get();

        $conteos = Producto::conteosColumnaInventario($productos);

        // Calcular estadísticas correctamente
        $totalProductos = $productos->count();
        $pendientesDecreto = $conteos['pendiente_decreto_alta'];
        $pendientesDecretoBaja = $conteos['pendiente_decreto_baja'];
        $dadosDeBaja = $conteos['dado_de_baja'];
        $donados = $conteos['donado'];
        $rematados = $conteos['rematado'];
        $asignados = $conteos['asignado'];
        $reingresados = $conteos['reingresado'];
        $disponibles = $conteos['disponible'];

        return [
            'total_productos' => $totalProductos,
            'disponibles' => $disponibles,
            'asignados' => $asignados,
            'reingresados' => $reingresados,
            'pendientes_decreto' => $pendientesDecreto,
            'pendientes_decreto_baja' => $pendientesDecretoBaja,
            'donados' => $donados,
            'rematados' => $rematados,
            'dados_de_baja' => $dadosDeBaja,
            'vehiculos' => $productos->where('es_vehiculo', true)->count(),
            'tangibles' => $productos->where('tipo', 'tangible')->count(),
            'intangibles' => $productos->where('tipo', 'intangible')->count(),
            'valor_total' => $productos->whereNotNull('precio_compra')->sum('precio_compra'),
            'precio_promedio' => $productos->whereNotNull('precio_compra')->avg('precio_compra'),
            'por_estado' => [
                'disponible' => $disponibles,
                'pendiente_decreto_alta' => $pendientesDecreto,
                'pendiente_decreto_baja' => $pendientesDecretoBaja,
                'asignado' => $asignados,
                'reingresado' => $reingresados,
                'dado_de_baja' => $dadosDeBaja,
                'donado' => $donados,
                'rematado' => $rematados,
            ],
            'por_tipo' => [
                'tangible' => $productos->where('tipo', 'tangible')->count(),
                'intangible' => $productos->where('tipo', 'intangible')->count(),
            ],
            'licencias' => [
                'named_user' => $productos->where('tipo_licencia', 'named_user')->count(),
                'concurrente' => $productos->where('tipo_licencia', 'concurrente')->count(),
                'dispositivo' => $productos->where('tipo_licencia', 'dispositivo')->count(),
            ],
        ];
    }

    /**
     * Exportar productos de una categoría a Excel
     */
    public function exportarProductosCategoria(Request $request, ?int $categoria_id = null)
    {
        $query = Producto::with(['categoria', 'proveedor', 'departamento', 'oficina']);

        // Aplicar los mismos filtros que en productosPorCategoria
        if ($categoria_id !== null) {
            if ($categoria_id == 0) {
                $query->whereNull('categoria_id');
                $categoriaNombre = 'Sin Categoría';
            } else {
                $query->where('categoria_id', $categoria_id);
                $categoria = Categoria::find($categoria_id);
                $categoriaNombre = $categoria ? $categoria->nombre : 'Categoría Desconocida';
            }
        } else {
            $categoriaNombre = 'Todas las Categorías';
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }
        if ($request->filled('tipo_licencia')) {
            $query->where('tipo_licencia', $request->tipo_licencia);
        }
        if ($request->filled('fecha_desde')) {
            $query->whereDate('created_at', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $query->whereDate('created_at', '<=', $request->fecha_hasta);
        }
        if ($request->filled('precio_min')) {
            $query->where('precio_compra', '>=', $request->precio_min);
        }
        if ($request->filled('precio_max')) {
            $query->where('precio_compra', '<=', $request->precio_max);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                    ->orWhere('codigo_barras', 'like', "%{$search}%")
                    ->orWhere('numero_serie', 'like', "%{$search}%")
                    ->orWhere('lote', 'like', "%{$search}%")
                    ->orWhere('nro_licencia', 'like', "%{$search}%");
            });
        }

        $productos = $query->get();

        $filename = 'productos_'.strtolower(str_replace(' ', '_', $categoriaNombre)).'_'.date('Y-m-d_H-i-s').'.xlsx';

        // Crear contenido XML para Excel
        $xml = $this->generarExcelXML($productos, $categoriaNombre);

        return response($xml, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Generar XML para archivo Excel
     */
    private function generarExcelXML(mixed $productos, string $categoriaNombre): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>
<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
          xmlns:o="urn:schemas-microsoft-com:office:office"
          xmlns:x="urn:schemas-microsoft-com:office:excel"
          xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"
          xmlns:html="http://www.w3.org/TR/REC-html40">
<DocumentProperties xmlns="urn:schemas-microsoft-com:office:office">
<Title>Reporte de Productos - '.htmlspecialchars($categoriaNombre).'</Title>
<Author>Sistema de Inventario</Author>
<Created>'.date('c').'</Created>
</DocumentProperties>
<Styles>
<Style ss:ID="Header">
<Font ss:Bold="1" ss:Color="#FFFFFF"/>
<Interior ss:Color="#2E86AB" ss:Pattern="Solid"/>
<Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
<Borders>
<Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/>
<Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/>
<Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/>
<Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/>
</Borders>
</Style>
<Style ss:ID="Title">
<Font ss:Bold="1" ss:Size="16" ss:Color="#FFFFFF"/>
<Interior ss:Color="#1E3A8A" ss:Pattern="Solid"/>
<Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
</Style>
<Style ss:ID="Data">
<Borders>
<Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/>
<Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/>
<Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/>
<Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/>
</Borders>
</Style>
</Styles>
<Worksheet ss:Name="Productos">
<Table>';

        // Título del reporte
        $xml .= '<Row ss:Height="25">
<Cell ss:StyleID="Title" ss:MergeAcross="20">
<Data ss:Type="String">REPORTE DE PRODUCTOS - '.strtoupper(htmlspecialchars($categoriaNombre)).'</Data>
</Cell>
</Row>';

        // Fecha de generación
        $xml .= '<Row>
<Cell ss:StyleID="Data" ss:MergeAcross="20">
<Data ss:Type="String">Generado el: '.date('d/m/Y H:i:s').'</Data>
</Cell>
</Row>';

        // Fila vacía
        $xml .= '<Row><Cell><Data ss:Type="String"></Data></Cell></Row>';

        // Encabezados
        $headers = [
            'ID',
            'Nombre del Producto',
            'Tipo',
            'Estado',
            'Código de Barras',
            'Número de Licencia',
            'Categoría',
            'Proveedor',
            'Precio de Compra',
            'Stock Mínimo',
            'Unidad de Medida',
            'Marca',
            'Lote',
            'Número de Serie',
            'Tipo de Licencia',
            'Usuarios Permitidos',
            'Usuarios Asignados',
            'Fecha de Adquisición',
            'Fecha de Vencimiento',
            'Fecha de Creación',
            'Descripción',
        ];

        $xml .= '<Row ss:Height="20">';
        foreach ($headers as $header) {
            $xml .= '<Cell ss:StyleID="Header"><Data ss:Type="String">'.htmlspecialchars($header).'</Data></Cell>';
        }
        $xml .= '</Row>';

        // Datos de productos
        foreach ($productos as $producto) {
            $xml .= '<Row ss:Height="18">';

            $data = [
                $producto->id,
                $producto->nombre,
                $producto->tipo ?? 'tangible',
                $producto->estado,
                $producto->codigo_barras,
                $producto->nro_licencia,
                $producto->categoria->nombre ?? 'Sin categoría',
                $producto->proveedor->razon_social ?? 'Sin proveedor',
                $producto->precio_compra ? '$'.number_format($producto->precio_compra, 0, ',', '.') : 'Sin precio',
                $producto->stock_minimo,
                $producto->unidad_medida,
                $producto->marca,
                $producto->lote,
                $producto->numero_serie,
                $producto->tipo_licencia,
                $producto->usuarios_permitidos,
                $producto->usuarios_asignados,
                $producto->fecha_adquisicion ? \Carbon\Carbon::parse($producto->fecha_adquisicion)->format('d/m/Y') : '',
                $producto->fecha_vencimiento ? \Carbon\Carbon::parse($producto->fecha_vencimiento)->format('d/m/Y') : '',
                $producto->created_at->format('d/m/Y H:i:s'),
                $producto->descripcion,
            ];

            foreach ($data as $value) {
                $xml .= '<Cell ss:StyleID="Data"><Data ss:Type="String">'.htmlspecialchars($value ?? '').'</Data></Cell>';
            }

            $xml .= '</Row>';
        }

        $xml .= '</Table>
</Worksheet>
</Workbook>';

        return $xml;
    }

    /**
     * Obtener detalles rápidos de un producto (para modal)
     */
    public function detallesRapidos(Producto $producto)
    {
        $producto->load(['categoria', 'proveedor', 'departamento', 'oficina']);

        $asignaciones_oficina = DB::table('productos_oficina as po')
            ->join('oficinas', 'po.oficina_id', '=', 'oficinas.id')
            ->where('po.producto_id', $producto->id)
            ->select([
                'oficinas.id',
                'oficinas.nombre',
                'po.cantidad_asignada',
                'po.fecha_asignacion',
                'po.estado',
            ])
            ->get();

        $asignacionesActivas = $asignaciones_oficina->where('estado', 'activa');
        $oficinas_asignadas = $asignacionesActivas->map(fn ($r) => [
            'name' => $r->nombre,
            'cantidad_asignada' => (int) $r->cantidad_asignada,
        ])->values();

        // Calcular estadísticas del historial
        $historial_stats = [
            'total_compras' => $producto->historialCompras->count(),
            'total_cantidad_comprada' => $producto->historialCompras->sum('cantidad'),
            'total_valor_comprado' => $producto->historialCompras->sum('subtotal'),
            'precio_promedio' => $producto->calcularPrecioPromedio(),
            'ultima_compra' => $producto->historialCompras->first()?->fecha_compra,
        ];

        $asignacionesActivasCount = $asignacionesActivas->count();

        $payload = [
            'id' => $producto->id,
            'nombre' => $producto->nombre,
            'tipo' => $producto->tipo ?? 'tangible',
            'estado' => $producto->estadoOperativoEfectivo(),
            'codigo_barras' => $producto->codigo_barras,
            'numero_serie' => $producto->numero_serie,
            'nro_licencia' => $producto->nro_licencia,
            'precio_compra' => $producto->precio_compra ? (int) $producto->precio_compra : null,
            'categoria' => $producto->categoria?->nombre,
            'proveedor' => $producto->proveedor?->razon_social,
            'departamento' => $producto->departamento?->nombre,
            'oficina' => $producto->oficina?->nombre,
            'asignaciones_oficina' => $asignaciones_oficina,
            'asignaciones_oficina_count' => $asignaciones_oficina->count(),
            'oficinas_asignadas' => $oficinas_asignadas,
            'usuarios_asignados' => $asignacionesActivasCount,
            'compras_count' => $historial_stats['total_compras'],
            'ultima_compra' => $historial_stats['ultima_compra'] ? \Carbon\Carbon::parse($historial_stats['ultima_compra'])->format('d/m/Y') : null,
            'historial_stats' => $historial_stats,
        ];

        $payload['producto'] = [
            'nombre' => $producto->nombre,
            'tipo' => $producto->tipo ?? 'tangible',
            'estado' => $producto->estadoOperativoEfectivo(),
            'codigo_barras' => $producto->codigo_barras,
            'numero_serie' => $producto->numero_serie,
            'nro_licencia' => $producto->nro_licencia,
            'precio_compra' => $producto->precio_compra,
            'descripcion' => $producto->descripcion,
            'tipo_licencia' => $producto->tipo_licencia,
            'usuarios_asignados' => $producto->usuarios_asignados,
            'usuarios_permitidos' => $producto->usuarios_permitidos,
            'marca' => $producto->marca,
            'lote' => $producto->lote,
            'created_at' => $producto->created_at?->toIso8601String(),
            'categoria' => $producto->categoria ? ['nombre' => $producto->categoria->nombre] : null,
        ];

        return response()->json($payload);
    }

    /**
     * Mostrar formulario para crear producto
     */
    public function create()
    {
        return view('inventario.productos.create');
    }

    public function createBienMunicipal(Request $request)
    {
        $lotePinnado = null;
        if ($request->filled('lote_recepcion_id')) {
            $lotePinnado = Lote::query()
                ->with(['ordenCompra', 'proveedor'])
                ->find((int) $request->query('lote_recepcion_id'));
        }

        $lotesParaSelector = Lote::query()
            ->with(['ordenCompra', 'proveedor'])
            ->orderByDesc('id')
            ->limit(800)
            ->get();

        return view('inventario.productos.create_bien_municipal', array_merge(
            $this->obtenerDatosFormularioProducto(),
            [
                'lotePinnado' => $lotePinnado,
                'lotesParaSelector' => $lotesParaSelector,
                'oficinas' => Oficina::with('departamento')->orderBy('nombre')->get(),
                'asignacionPatrimonioPrefill' => PatrimonioHistoricoAsignacionPrefill::resolverParaFormulario($request),
            ]
        ));
    }

    public function createLote()
    {
        return redirect()->route('inventario.lotes.create');
    }

    public function createIndividual()
    {
        return redirect()->route('inventario.productos.create-bien');
    }

    public function createLicencia()
    {
        return view('inventario.productos.create_licencia', $this->obtenerDatosFormularioProducto());
    }

    public function createVehiculo()
    {
        return view('inventario.productos.create_vehiculo', $this->obtenerDatosFormularioProducto());
    }

    protected function obtenerDatosFormularioProducto(): array
    {
        return [
            'categorias' => Categoria::orderBy('nombre')->get(),
            'proveedores' => Proveedor::orderBy('razon_social')->get(),
            'ordenes_compra' => OrdenCompra::with('proveedor')->orderByDesc('fecha_orden')->get(),
        ];
    }

    /**
     * Guardar nuevo producto (lógica en RegistrarIngresoProductosAction).
     */
    public function store(StoreProductoIngresoRequest $request)
    {
        try {
            $result = app(RegistrarIngresoProductosAction::class)->execute($request);

            if ($request->hasFile('imagen')) {
                $productosCreados = $result['productos_creados'] ?? [];
                $primerProducto = $productosCreados[0] ?? null;
                if ($primerProducto instanceof Producto) {
                    app(ProductoImagenService::class)->guardarParaUnidadesDelMismoIngreso(
                        $primerProducto,
                        $request->file('imagen'),
                        $productosCreados,
                    );
                }
            }

            $mensajeExtra = '';
            if ($request->boolean('asignar_a_oficina') && $request->filled('oficina_id')) {
                /** @var \App\Models\User $usuario */
                $usuario = Auth::user();
                $mensajeExtra = ' '.app(AsignarProductosTrasIngresoAction::class)->execute(
                    $usuario,
                    (int) $request->input('oficina_id'),
                    $result['productos_creados'],
                    $request->input('observaciones_asignacion')
                );
            }

            return $this->redirectTrasRegistrarProductos($request, $result, $mensajeExtra);
        } catch (\Throwable $e) {
            Log::error('Error al registrar producto', ['exception' => $e->getMessage()]);

            return redirect()->back()
                ->with('error', 'Error al crear el producto: '.$e->getMessage())
                ->withInput();
        }
    }

    public function storeVehiculo(StoreVehiculoIngresoRequest $request)
    {
        try {
            $producto = app(\App\Actions\Inventario\RegistrarIngresoVehiculoAction::class)->execute($request);

            return redirect()
                ->route('inventario.decreto')
                ->with('success', 'Vehículo registrado en bodega con estado pendiente de decreto de alta. ID interno #'.$producto->id);
        } catch (\Throwable $e) {
            Log::error('Error al registrar vehículo', ['exception' => $e->getMessage()]);

            return redirect()->back()
                ->with('error', 'Error al crear el vehículo: '.$e->getMessage())
                ->withInput();
        }
    }

    private function redirectTrasRegistrarProductos(Request $request, array $result, string $mensajeExtra = ''): \Illuminate\Http\RedirectResponse
    {
        $cantidadReal = count($result['productos_creados']);
        $mensajeExito = "Se registraron {$cantidadReal} unidad(es).".$mensajeExtra;

        if ($result['convertidos'] > 0 && $result['tipo_producto'] === 'lote') {
            $totalFinal = $result['convertidos'] + $cantidadReal;
            $mensajeExito = "✅ Recepción municipal registrada: {$totalFinal} unidades en total ({$result['convertidos']} existentes unificadas + {$cantidadReal} nuevas).";
        }

        $from = $request->input('from', 'selector');

        if ($request->boolean('mantener_en_formulario')) {
            $urlDetalle = $this->urlDetalleTrasRegistrarProductos($result);
            $query = array_filter([
                'from' => $from,
                'modalidad' => $request->input('modalidad_ingreso', 'bien_municipal'),
            ], static fn ($v) => $v !== null && $v !== '');

            $creados = $result['productos_creados'] ?? [];
            $primer = $creados[0] ?? null;
            if ($primer instanceof Producto && $primer->lote_id) {
                $query['lote_recepcion_id'] = $primer->lote_id;
            } elseif ($request->filled('lote_recepcion_id')) {
                $query['lote_recepcion_id'] = $request->input('lote_recepcion_id');
            }

            if (ModalidadIngresoProducto::esPatrimonioHistorico($request->input('modalidad_ingreso'))) {
                PatrimonioHistoricoAsignacionPrefill::guardarDesdeRequest($request);
                $query['continuar_patrimonio'] = '1';
            }

            $redirect = redirect()->route('inventario.productos.create-bien', $query)
                ->with('success', 'El producto fue registrado exitosamente. '.$mensajeExito);

            if ($urlDetalle !== null) {
                $redirect->with('registro_exitoso_url', $urlDetalle);
            }

            return $redirect;
        }

        PatrimonioHistoricoAsignacionPrefill::limpiar();

        $referer = $request->headers->get('referer', '');
        if ($from === 'lotes' || $from === 'lista'
            || str_contains($referer, '/inventario/lotes')
            || str_contains($referer, '/inventario/productos/lista')
            || str_contains($referer, '/inventario/productos/lotes')
            || str_contains($referer, (string) route('inventario.productos.lotes'))) {
            return redirect()->route('inventario.productos.lotes')
                ->with('success', $mensajeExito);
        }

        if ($request->categoria_id) {
            return redirect()->route('inventario.productos.por-categoria', $request->categoria_id)
                ->with('success', $mensajeExito.' en la categoría seleccionada.');
        }

        return redirect()->route('inventario.productos.index')
            ->with('success', $mensajeExito);
    }

    /**
     * URL de detalle (vista de lote o ficha individual) tras un registro exitoso.
     */
    private function urlDetalleTrasRegistrarProductos(array $result): ?string
    {
        $productos = $result['productos_creados'] ?? [];
        if ($productos === []) {
            return null;
        }

        $primero = $productos[0];
        if (! $primero instanceof Producto) {
            return null;
        }

        if (($result['tipo_producto'] ?? '') === 'individual') {
            return route('inventario.productos.show-individual', $primero);
        }

        $codigoLote = $primero->lote;
        if ($codigoLote !== null && $codigoLote !== '') {
            return route('inventario.productos.ver-lote', $codigoLote);
        }

        return route('inventario.productos.show-individual', $primero);
    }

    /**
     * Mostrar detalles de un producto individual
     */
    public function showIndividual(Producto $producto)
    {
        // Forzar recarga del producto y sus relaciones
        $producto = Producto::with([
            'categoria',
            'proveedor',
            'departamento',
            'oficina',
            'loteRecepcion',
            'ordenCompra.proveedor',
        ])->find($producto->id);

        // Determinar si es producto individual o parte de un grupo
        // Los productos se agrupan por CÓDIGO DE BARRAS (tangibles) o NRO_LICENCIA (intangibles)
        // El LOTE es solo un identificador de compra, NO debe agrupar productos diferentes

        $esIndividual = false;

        if ($producto->tipo === 'intangible' && $producto->nro_licencia) {
            // Producto intangible → agrupar por número de licencia
            $todas_las_unidades = Producto::where('nro_licencia', $producto->nro_licencia)->get();
            $esIndividual = $todas_las_unidades->count() == 1;
        } elseif ($producto->tipo === 'tangible' && $producto->codigo_barras) {
            // Producto tangible con código → agrupar por código de barras
            // IMPORTANTE: El lote NO debe ser criterio de agrupación
            $todas_las_unidades = Producto::where('codigo_barras', $producto->codigo_barras)->get();
            $esIndividual = $todas_las_unidades->count() == 1;
        } else {
            // Producto sin código ni licencia → es individual único
            $todas_las_unidades = collect([$producto]);
            $esIndividual = true;
        }

        // Calcular totales de todas las unidades con conteos mutuamente excluyentes
        $totalUnidades = $todas_las_unidades->count();
        $conteosGrupo = Producto::conteosColumnaInventario($todas_las_unidades);

        // Calcular si tiene stock bajo para el producto individual
        $tiene_stock_bajo_individual = $producto->stock_minimo > 0 && $conteosGrupo['disponible'] <= $producto->stock_minimo;

        $stock_info = [
            'total_unidades' => $totalUnidades,
            'disponibles' => $conteosGrupo['disponible'],
            'asignados' => $conteosGrupo['asignado'],
            'reingresados' => $conteosGrupo['reingresado'],
            'dados_de_baja' => $conteosGrupo['dado_de_baja'],
            'pendientes_decreto_alta' => $conteosGrupo['pendiente_decreto_alta'],
            'pendientes_decreto_baja' => $conteosGrupo['pendiente_decreto_baja'],
            'donados' => $conteosGrupo['donado'],
            'rematados' => $conteosGrupo['rematado'],
            'es_individual' => $esIndividual,
            'tiene_stock_bajo' => $tiene_stock_bajo_individual,
        ];

        // Información detallada del grupo de productos (solo si hay más de uno con el mismo código)
        $productos_detalle = [];
        if (! $esIndividual && $todas_las_unidades->count() > 1) {
            // Como ahora agrupamos por código de barras, todos los productos en $todas_las_unidades
            // son del MISMO tipo (mismo código de barras)
            $primer_producto = $todas_las_unidades->first();
            $cantidad_total = $todas_las_unidades->sum('cantidad_agregada');

            // Calcular cantidad disponible del grupo (sin mezclar asignados)
            $conteosDetalleGrupo = Producto::conteosColumnaInventario($todas_las_unidades);
            $cantidad_disponible_grupo = $conteosDetalleGrupo['disponible'];

            $stock_minimo = $primer_producto->stock_minimo;
            $tiene_stock_bajo = $stock_minimo > 0 && $cantidad_disponible_grupo <= $stock_minimo;

            $productos_detalle[] = [
                'nombre' => $primer_producto->nombre,
                'cantidad' => $cantidad_disponible_grupo, // Mostrar cantidad disponible calculada manualmente
                'stock_minimo' => $stock_minimo,
                'tiene_stock_bajo' => $tiene_stock_bajo,
                'codigos_barras' => [$primer_producto->codigo_barras ?? $primer_producto->nro_licencia],
                'unidades_individuales' => $todas_las_unidades->count(),
            ];
        }

        $stock_info['productos_detalle'] = $productos_detalle;

        $oficinas_asignadas = DB::table('productos_oficina as po')
            ->join('oficinas', 'po.oficina_id', '=', 'oficinas.id')
            ->where('po.producto_id', $producto->id)
            ->select([
                'oficinas.id',
                'oficinas.nombre',
                'po.cantidad_asignada',
                'po.fecha_asignacion',
                'po.estado',
            ])
            ->get();

        $asignacionActiva = ProductoOficina::query()
            ->where('producto_id', $producto->id)
            ->whereIn('estado', ['activa', 'reingresado'])
            ->with(['oficina.departamento', 'oficina.encargado'])
            ->first();

        return view('inventario.productos.show-individual', compact(
            'producto',
            'oficinas_asignadas',
            'stock_info',
            'asignacionActiva'
        ));
    }

    /**
     * Etiqueta imprimible con QR generado al vuelo (URL firmada a la ficha pública).
     */
    public function imprimirEtiquetaQrBien(Producto $producto): View
    {
        $producto->loadMissing(['categoria']);

        $urlConsulta = route('qr.producto.publico.corto', [
            'producto' => $producto->id,
            'firma' => $producto->firmaQrPublica(),
        ]);

        try {
            $qrSvg = QrCodeSvg::format('svg')
                ->size(320)
                ->margin(2)
                ->errorCorrection('H')
                ->generate($urlConsulta);
        } catch (\Throwable $e) {
            Log::warning('imprimirEtiquetaQrBien: no se pudo generar SVG QR', [
                'producto_id' => $producto->id,
                'message' => $e->getMessage(),
            ]);
            $qrSvg = '';
        }

        return view('inventario.productos.imprimir-qr-bien', compact('producto', 'urlConsulta', 'qrSvg'));
    }

    public function actualizarEstadoEtiquetaQrProducto(
        Request $request,
        Producto $producto,
        ActualizarEstadoEtiquetaQrProductoAction $actualizarEstadoEtiquetaQrProducto,
    ): JsonResponse {
        $data = $request->validate([
            'impresa' => ['required', 'boolean'],
        ]);

        try {
            $producto = $actualizarEstadoEtiquetaQrProducto->execute($producto, (bool) $data['impresa']);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'impresa' => filled($producto->etiqueta_qr_impresa_at),
            'etiqueta_qr_impresa_at' => $producto->etiqueta_qr_impresa_at?->toIso8601String(),
        ]);
    }

    /**
     * Vista imprimible de etiquetas QR en lote (8 por hoja A4).
     */
    public function imprimirEtiquetasQrSeleccionadas(Request $request, MarcarEtiquetasQrImpresasAction $marcarEtiquetasQrImpresas): View
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:400'],
            'ids.*' => ['integer', 'exists:productos,id'],
            'formato' => ['nullable', 'integer', 'in:1,2,4,8,12,16,20'],
        ]);

        $ids = array_values(array_unique(array_map('intval', $data['ids'] ?? [])));
        $formato = (int) ($data['formato'] ?? 8);
        if (empty($ids)) {
            abort(422, 'Debes seleccionar al menos un producto.');
        }

        $productos = Producto::query()
            ->whereIn('id', $ids)
            ->whereNotIn('estado', ['dado_de_baja', 'pendiente_decreto_baja', 'donado', 'rematado'])
            ->with(['categoria'])
            ->get()
            ->keyBy('id');

        $etiquetas = collect($ids)->map(function (int $id) use ($productos, $formato) {
            $producto = $productos->get($id);
            if (! $producto) {
                return null;
            }

            $urlConsulta = route('qr.producto.publico.corto', [
                'producto' => $producto->id,
                'firma' => $producto->firmaQrPublica(),
            ]);
            $qrSvg = '';
            try {
                $qrErrorLevel = in_array($formato, [16, 20], true) ? 'M' : 'H';
                $qrSize = match ($formato) {
                    20 => 400,
                    16 => 380,
                    12 => 340,
                    8 => 360,
                    4 => 340,
                    2 => 320,
                    default => 400,
                };

                $qrSvg = QrCodeSvg::format('svg')
                    ->size($qrSize)
                    ->margin(1)
                    ->errorCorrection($qrErrorLevel)
                    ->generate($urlConsulta);
            } catch (\Throwable $e) {
                Log::warning('imprimirEtiquetasQrSeleccionadas: error generando QR', [
                    'producto_id' => $producto->id,
                    'message' => $e->getMessage(),
                ]);
            }

            return [
                'id' => $producto->id,
                'identificador' => $producto->identificadorEtiquetaImpresion(),
                'numero_serie' => $producto->numeroSerieEtiquetaImpresion(),
                'nombre' => $producto->nombre,
                'nombre_corto' => \Illuminate\Support\Str::limit((string) $producto->nombre, 28, '...'),
                'categoria' => $producto->categoria->nombre ?? null,
                'qr_svg' => $qrSvg,
                'url' => $urlConsulta,
            ];
        })->filter()->values();

        if ($etiquetas->isEmpty()) {
            abort(422, 'No hay productos vigentes para imprimir (se excluyen donados, rematados y dados de baja).');
        }

        $marcarEtiquetasQrImpresas->execute(
            $etiquetas->pluck('id')->map(fn ($id) => (int) $id)->all()
        );

        return view('inventario.productos.imprimir-qr-bienes-lote', [
            'etiquetas' => $etiquetas,
            'formato' => $formato,
        ]);
    }

    /**
     * Redirigir a la vista de lote (método obsoleto)
     */
    public function show(Producto $producto)
    {
        // Redirigir a la vista específica de lote
        if ($producto->lote_id) {
            return redirect()->route('inventario.productos.ver-lote', 'id-'.$producto->lote_id);
        }

        if ($producto->lote) {
            return redirect()->route('inventario.productos.ver-lote', $producto->lote);
        } else {
            // Si no tiene lote, es un producto individual
            return redirect()->route('inventario.productos.show-individual', $producto);
        }
    }

    /**
     * Mostrar información completa del lote
     */
    public function verLote(string $lote)
    {
        $query = Producto::query();
        if (str_starts_with($lote, 'id-')) {
            $loteId = (int) str_replace('id-', '', $lote);
            $query->where('lote_id', $loteId);
        } else {
            $query->where(function ($q) use ($lote) {
                $q->where('lote', $lote)
                    ->orWhereHas('loteRecepcion', function ($sq) use ($lote) {
                        $sq->where('codigo', $lote);
                    });
            });
        }

        // Obtener todas las unidades del mismo lote
        $unidades = $query
            ->with([
                'categoria',
                'proveedor',
                'ordenCompra.proveedor',
                'historialCompras.proveedor',
                'historialCompras.usuario',
                'historialCompras.ordenCompra',
            ])
            ->get();

        if ($unidades->isEmpty()) {
            return redirect()->route('inventario.productos.lotes')
                ->with('error', 'No se encontraron unidades con el lote especificado.');
        }

        // Obtener la primera unidad como representativa del lote
        $producto_representativo = $unidades->first();

        // Calcular información consolidada del lote
        $nombres_unicos = $unidades->pluck('nombre')->unique()->values();
        $nombres_texto = $nombres_unicos->count() > 1
            ? $nombres_unicos->join(', ').' ('.$nombres_unicos->count().' productos)'
            : $nombres_unicos->first();

        $categorias_unicas = $unidades->pluck('categoria.nombre')->filter()->unique()->values();
        $categorias_texto = $categorias_unicas->count() > 1
            ? $categorias_unicas->join(', ').' ('.$categorias_unicas->count().' categorías)'
            : $categorias_unicas->first() ?? 'Sin categoría';

        // Obtener proveedores desde orden de compra o relación directa
        $proveedores_unicos = $unidades->map(function ($unidad) {
            // Prioridad: orden de compra > relación directa
            if ($unidad->ordenCompra && $unidad->ordenCompra->proveedor) {
                return $unidad->ordenCompra->proveedor->razon_social;
            } elseif ($unidad->proveedor) {
                return $unidad->proveedor->razon_social;
            }

            return null;
        })->filter()->unique()->values();

        $proveedores_texto = $proveedores_unicos->count() > 1
            ? $proveedores_unicos->join(', ').' ('.$proveedores_unicos->count().' proveedores)'
            : $proveedores_unicos->first() ?? 'Sin proveedor';

        // Calcular estadísticas del lote (conteos mutuamente excluyentes)
        $totalUnidades = $unidades->count();
        $conteosLote = Producto::conteosColumnaInventario($unidades);

        $estadisticas = [
            'total_unidades' => $totalUnidades,
            'disponibles' => $conteosLote['disponible'],
            'asignados' => $conteosLote['asignado'],
            'reingresados' => $conteosLote['reingresado'],
            'dados_de_baja' => $conteosLote['dado_de_baja'],
            'pendientes_decreto_baja' => $conteosLote['pendiente_decreto_baja'],
            'donados' => $conteosLote['donado'],
            'rematados' => $conteosLote['rematado'],
            'pendientes_decreto' => $conteosLote['pendiente_decreto_alta'],
            'precio_promedio' => $unidades->avg('precio_compra'),
            'precio_minimo' => $unidades->min('precio_compra'),
            'precio_maximo' => $unidades->max('precio_compra'),
            'valor_total' => $unidades->sum('precio_compra'),
            'fecha_creacion_mas_antigua' => $unidades->min('created_at'),
            'fecha_creacion_mas_reciente' => $unidades->max('created_at'),
            'nombres_consolidados' => $nombres_texto,
            'categorias_consolidadas' => $categorias_texto,
            'proveedores_consolidados' => $proveedores_texto,
        ];

        // Obtener lotes únicos
        $lotes_unicos = $unidades->pluck('lote')->unique()->filter()->values();

        // Obtener historial de compras consolidado
        $historial_compras = HistorialCompra::whereIn('producto_id', $unidades->pluck('id'))
            ->with(['proveedor', 'usuario', 'ordenCompra'])
            ->orderBy('fecha_compra', 'desc')
            ->get();

        // Estadísticas del historial
        $historial_stats = [
            'total_compras' => $historial_compras->count(),
            'total_cantidad_comprada' => $historial_compras->sum('cantidad'),
            'total_valor_comprado' => $historial_compras->sum('subtotal'),
            'precio_promedio_historico' => $historial_compras->avg('precio_unitario'),
            'ultima_compra' => $historial_compras->first()?->fecha_compra,
        ];

        return view('inventario.productos.ver-lote', compact(
            'producto_representativo',
            'unidades',
            'estadisticas',
            'lotes_unicos',
            'historial_compras',
            'historial_stats'
        ));
    }

    /**
     * Mostrar formulario para editar producto (solo individual)
     */
    public function edit(Producto $producto, string $tipo = 'individual')
    {
        // Forzar edición individual siempre (edición por lote deshabilitada)
        $tipo = 'individual';

        // Cargar relaciones necesarias
        $producto->load(['ordenCompra.proveedor', 'categoria', 'departamento', 'oficina', 'loteRecepcion']);

        // Calcular estadísticas del grupo de productos usando la misma lógica que show-individual
        // Agrupar por código de barras si existe, sino por nombre y marca
        if ($producto->codigo_barras) {
            $todas_las_unidades = Producto::where('codigo_barras', $producto->codigo_barras)->get();
        } else {
            $todas_las_unidades = Producto::where('nombre', $producto->nombre)
                ->where('marca', $producto->marca)
                ->get();
        }

        // Calcular estadísticas del grupo con conteos mutuamente excluyentes
        $conteosGrupo = Producto::conteosColumnaInventario($todas_las_unidades);

        $estadisticas = [
            'disponible' => $conteosGrupo['disponible'],
            'pendiente_decreto_alta' => $conteosGrupo['pendiente_decreto_alta'],
            'asignado' => $conteosGrupo['asignado'],
            'donado' => $conteosGrupo['donado'],
            'rematado' => $conteosGrupo['rematado'],
            'dado_de_baja' => $conteosGrupo['dado_de_baja'],
            'pendiente_decreto_baja' => $conteosGrupo['pendiente_decreto_baja'],
        ];

        $producto->estadisticas_grupo = $estadisticas;

        $categorias = Categoria::orderBy('nombre')->get();
        $departamentos = Departamento::orderBy('nombre')->get();
        $oficinas = Oficina::orderBy('nombre')->get();
        $todas_las_unidades = null;

        $asignacionActiva = ProductoOficina::query()
            ->where('producto_id', $producto->id)
            ->where('estado', 'activa')
            ->with(['oficina.departamento', 'oficina.encargado'])
            ->first();

        $editarMunicipalCod = $producto->loteRecepcion?->codigo
            ? trim((string) $producto->loteRecepcion->codigo)
            : '';
        $editarIngresoCod = $producto->lote ? trim((string) $producto->lote) : '';
        $editarTieneTarjetaIngreso = $editarMunicipalCod !== '' || $editarIngresoCod !== '';
        $editarVerLoteClave = $editarIngresoCod !== '' ? $editarIngresoCod : $editarMunicipalCod;

        $estadoOperativo = $producto->estadoOperativoEfectivo();

        $fichaCatalogo = null;
        if (($producto->tipo ?? 'tangible') === 'intangible' && filled($producto->nro_licencia)) {
            $fichaCatalogo = Producto::referenciaCatalogoPorIdentificador('intangible', null, (string) $producto->nro_licencia);
        } elseif (filled($producto->codigo_barras)) {
            $fichaCatalogo = Producto::referenciaCatalogoPorIdentificador('tangible', (string) $producto->codigo_barras);
        }

        if ($fichaCatalogo !== null) {
            $fichaCatalogo->loadMissing('categoria');
        }

        $valorNombre = old(
            'nombre',
            filled(trim((string) ($producto->nombre ?? ''))) ? $producto->nombre : ($fichaCatalogo?->nombre ?? '')
        );
        $valorMarca = old(
            'marca',
            filled(trim((string) ($producto->marca ?? ''))) ? $producto->marca : ($fichaCatalogo?->marca ?? '')
        );
        $valorDescripcion = old(
            'descripcion',
            filled(trim((string) ($producto->descripcion ?? ''))) ? $producto->descripcion : ($fichaCatalogo?->descripcion ?? '')
        );

        $fichaCatalogoPayload = $fichaCatalogo !== null ? [
            'id' => $fichaCatalogo->id,
            'nombre' => $fichaCatalogo->nombre,
            'marca' => $fichaCatalogo->marca,
            'descripcion' => $fichaCatalogo->descripcion,
        ] : null;

        $urlRetorno = $this->resolverUrlRetornoEdicion(request(), $producto);

        return view('inventario.productos.edit', compact(
            'producto',
            'categorias',
            'departamentos',
            'oficinas',
            'tipo',
            'todas_las_unidades',
            'asignacionActiva',
            'editarMunicipalCod',
            'editarIngresoCod',
            'editarTieneTarjetaIngreso',
            'editarVerLoteClave',
            'estadoOperativo',
            'fichaCatalogo',
            'fichaCatalogoPayload',
            'valorNombre',
            'valorMarca',
            'valorDescripcion',
            'urlRetorno',
        ));
    }

    /**
     * Actualizar producto
     */
    public function update(UpdateProductoRequest $request, Producto $producto)
    {
        try {
            DB::beginTransaction();

            $datos = $request->validated();
            $tipoProducto = (string) ($datos['tipo'] ?? 'tangible');

            if ($tipoProducto === 'tangible') {
                $codigo = filled($datos['codigo_barras'] ?? null) ? (string) $datos['codigo_barras'] : null;
                $datos['codigo_barras'] = $codigo;
                $datos['nro_licencia'] = null;
            } else {
                $datos['nro_licencia'] = filled($datos['nro_licencia'] ?? null) ? (string) $datos['nro_licencia'] : null;
                $datos['codigo_barras'] = null;
            }

            if ($tipoProducto === 'tangible') {
                $datos['tipo_licencia'] = null;
                $datos['usuarios_permitidos'] = null;
                // La columna no admite NULL; para bienes tangibles siempre debe quedar en 0.
                $datos['usuarios_asignados'] = 0;
                $datos['fecha_vencimiento_licencia'] = null;
            } else {
                $datos['fecha_vencimiento'] = null;
                $datos['estado_fisico'] = null;
                if (($datos['tipo_licencia'] ?? '') !== 'concurrente') {
                    $datos['usuarios_permitidos'] = null;
                }
            }

            // Normaliza por seguridad cuando el campo no viene en el request.
            $datos['usuarios_asignados'] = (int) ($datos['usuarios_asignados'] ?? 0);

            $producto->loadMissing('ordenCompra');
            $datos['proveedor_id'] = $producto->ordenCompra?->proveedor_id;

            $asignacionActiva = ProductoOficina::query()
                ->where('producto_id', $producto->id)
                ->where('estado', 'activa')
                ->with('oficina:id,departamento_id,nombre')
                ->whereHas('oficina')
                ->first();

            $tieneAsignacionOficina = $asignacionActiva !== null;

            if ($tieneAsignacionOficina) {
                $datos['departamento_id'] = $asignacionActiva->oficina?->departamento_id;
                $datos['oficina_id'] = $asignacionActiva->oficina_id;
            } else {
                $datos['departamento_id'] = null;
                $datos['oficina_id'] = null;
            }

            if (! $tieneAsignacionOficina) {
                $ub = isset($datos['ubicacion_fisica']) ? trim((string) $datos['ubicacion_fisica']) : '';
                if ($ub === '') {
                    $datos['ubicacion_fisica'] = 'bodega';
                }
            }

            $estadoAnterior = $producto->estado;
            $producto->update($datos);
            $producto->refresh()->sincronizarEstadoConCustodia();

            if ($request->hasFile('imagen')) {
                app(ProductoImagenService::class)->guardar($producto, $request->file('imagen'));
            } elseif ($request->boolean('eliminar_imagen')) {
                app(ProductoImagenService::class)->eliminar($producto);
            }

            if ($estadoAnterior === 'reingresado' && $datos['estado'] !== 'reingresado') {
                ProductoOficina::query()
                    ->where('producto_id', $producto->id)
                    ->where('estado', 'reingresado')
                    ->update(['estado' => 'activa']);
            }

            $mensaje = 'Producto actualizado exitosamente.';

            DB::commit();

            // Navegación inteligente
            $referer = $this->obtenerReferer($request);
            $redirectTrasEdicion = static fn ($redirect) => $redirect
                ->with('success', $mensaje);

            if (str_contains($referer, '/individual/')) {
                // Si venía de la vista individual, regresar a la vista individual
                return $redirectTrasEdicion(
                    redirect()->route('inventario.productos.show-individual', $producto)
                );
            } elseif (str_contains($referer, '/ver-lote/') && $producto->lote) {
                // Si venía de la vista de lote, regresar a la vista de lote
                return $redirectTrasEdicion(
                    redirect()->route('inventario.productos.ver-lote', $producto->lote)
                );
            } else {
                // Por defecto, ir a la vista individual
                return $redirectTrasEdicion(
                    redirect()->route('inventario.productos.show-individual', $producto)
                );
            }
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Error al actualizar el producto: '.$e->getMessage())
                ->withInput();
        }
    }

    /**
     * Eliminar producto
     */
    public function destroy(Producto $producto)
    {
        try {
            DB::beginTransaction();

            // Verificar si el producto tiene asignaciones (fuera del catálogo se bloquea)
            $asignaciones = DB::table('productos_oficina')->where('producto_id', $producto->id)->count();
            $desdeCatalogo = $this->vieneDelCatalogo();

            if ($asignaciones > 0 && ! $desdeCatalogo) {
                // Determinar la ruta de redirección según el referer
                $referer = $this->obtenerReferer();

                // Verificar si viene de una categoría específica
                if (preg_match('/\/categoria\/(\d+)/', $referer, $matches)) {
                    $categoriaId = $matches[1];

                    return redirect()->route('inventario.productos.por-categoria', $categoriaId)
                        ->with('error', 'No se puede eliminar el producto porque tiene asignaciones activas.');
                }
                // Verificar si viene de vista de lote
                elseif (strpos($referer, '/ver-lote/') !== false && $producto->lote) {
                    return redirect()->route('inventario.productos.ver-lote', $producto->lote)
                        ->with('error', 'No se puede eliminar el producto porque tiene asignaciones activas.');
                }
                // Por defecto, ir a productos individuales
                else {
                    return redirect()->route('inventario.productos.individuales')
                        ->with('error', 'No se puede eliminar el producto porque tiene asignaciones activas.');
                }
            }

            $this->eliminarProductoConDependencias($producto, $desdeCatalogo);

            DB::commit();

            if ($desdeCatalogo) {
                $mensaje = $asignaciones > 0
                    ? 'Producto y sus asignaciones eliminados correctamente.'
                    : 'Producto eliminado correctamente.';

                return redirect()->back()->with('success', $mensaje);
            }

            // Determinar la ruta de redirección según el referer
            $referer = $this->obtenerReferer();

            // Verificar si viene de una categoría específica
            if (preg_match('/\/categoria\/(\d+)/', $referer, $matches)) {
                $categoriaId = $matches[1];

                return redirect()->route('inventario.productos.por-categoria', $categoriaId)
                    ->with('success', 'Producto eliminado exitosamente de la categoría.');
            }
            // Verificar si viene de vista de lote
            elseif (strpos($referer, '/ver-lote/') !== false && $producto->lote) {
                return redirect()->route('inventario.productos.ver-lote', $producto->lote)
                    ->with('success', 'Unidad eliminada exitosamente del lote.');
            }
            // Por defecto, ir a productos individuales
            else {
                return redirect()->route('inventario.productos.individuales')
                    ->with('success', 'Producto eliminado exitosamente.');
            }
        } catch (\Exception $e) {
            DB::rollBack();

            if ($this->vieneDelCatalogo()) {
                return redirect()->back()
                    ->with('error', 'Error al eliminar el producto: '.$e->getMessage());
            }

            // Determinar la ruta de redirección según el referer
            $referer = $this->obtenerReferer();

            // Verificar si viene de una categoría específica
            if (preg_match('/\/categoria\/(\d+)/', $referer, $matches)) {
                $categoriaId = $matches[1];

                return redirect()->route('inventario.productos.por-categoria', $categoriaId)
                    ->with('error', 'Error al eliminar el producto: '.$e->getMessage());
            }
            // Verificar si viene de vista de lote
            elseif (strpos($referer, '/ver-lote/') !== false && $producto->lote) {
                return redirect()->route('inventario.productos.ver-lote', $producto->lote)
                    ->with('error', 'Error al eliminar la unidad: '.$e->getMessage());
            }
            // Por defecto, ir a productos individuales
            else {
                return redirect()->route('inventario.productos.individuales')
                    ->with('error', 'Error al eliminar el producto: '.$e->getMessage());
            }
        }
    }

    /**
     * Eliminar múltiples productos seleccionados
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'product_ids' => 'required|array|min:1',
            'product_ids.*' => 'required|integer|exists:productos,id',
        ]);

        try {
            DB::beginTransaction();

            $productIds = $request->product_ids;
            $productosEliminados = 0;
            $productosConAsignaciones = [];
            $errores = [];
            $desdeCatalogo = $this->vieneDelCatalogo($request);

            foreach ($productIds as $productId) {
                $producto = Producto::find($productId);

                if (! $producto) {
                    $errores[] = "Producto ID {$productId} no encontrado";

                    continue;
                }

                $asignaciones = DB::table('productos_oficina')->where('producto_id', $producto->id)->count();

                if ($asignaciones > 0 && ! $desdeCatalogo) {
                    $productosConAsignaciones[] = $producto->nombre;

                    continue;
                }

                $this->eliminarProductoConDependencias($producto, $desdeCatalogo);
                $productosEliminados++;
            }

            DB::commit();

            // Determinar la ruta de redirección según el referer
            $referer = $this->obtenerReferer($request);
            $redirectRoute = 'inventario.productos.individuales';
            $redirectParams = [];

            // Verificar si viene de una categoría específica
            if (preg_match('/\/categoria\/(\d+)/', $referer, $matches)) {
                $categoriaId = $matches[1];
                $redirectRoute = 'inventario.productos.por-categoria';
                $redirectParams = [$categoriaId];
            }

            // Construir mensaje de resultado
            $mensajes = [];

            if ($productosEliminados > 0) {
                $mensajes[] = "Se eliminaron {$productosEliminados} producto".($productosEliminados > 1 ? 's' : '').' exitosamente.';
            }

            if (! empty($productosConAsignaciones)) {
                $mensajes[] = 'No se pudieron eliminar '.count($productosConAsignaciones).' producto'.(count($productosConAsignaciones) > 1 ? 's' : '').' porque tienen asignaciones activas: '.implode(', ', $productosConAsignaciones);
            }

            if (! empty($errores)) {
                $mensajes[] = 'Errores: '.implode(', ', $errores);
            }

            $tipoMensaje = $productosEliminados > 0 ? 'success' : 'error';
            if ($productosEliminados > 0 && (! empty($productosConAsignaciones) || ! empty($errores))) {
                $tipoMensaje = 'success';
            }
            $mensaje = implode(' ', $mensajes);

            if ($this->vieneDelCatalogo($request)) {
                return redirect()->back()->with($tipoMensaje, $mensaje);
            }

            return redirect()->route($redirectRoute, $redirectParams)
                ->with($tipoMensaje, $mensaje);
        } catch (\Exception $e) {
            DB::rollBack();

            // Determinar la ruta de redirección según el referer
            $referer = $this->obtenerReferer($request);
            $redirectRoute = 'inventario.productos.individuales';
            $redirectParams = [];

            if (preg_match('/\/categoria\/(\d+)/', $referer, $matches)) {
                $categoriaId = $matches[1];
                $redirectRoute = 'inventario.productos.por-categoria';
                $redirectParams = [$categoriaId];
            }

            if ($this->vieneDelCatalogo($request)) {
                return redirect()->back()
                    ->with('error', 'Error al eliminar los productos: '.$e->getMessage());
            }

            return redirect()->route($redirectRoute, $redirectParams)
                ->with('error', 'Error al eliminar los productos: '.$e->getMessage());
        }
    }

    /**
     * Eliminar todo el lote (todas las unidades con el mismo código de barras)
     */
    public function eliminarLote(string $codigo_barras)
    {
        try {
            DB::beginTransaction();

            // Obtener todas las unidades con el mismo código de barras
            $unidades = Producto::where('codigo_barras', $codigo_barras)->get();

            if ($unidades->isEmpty()) {
                return redirect()->back()
                    ->with('error', 'No se encontraron unidades con el código de barras especificado.');
            }

            // Verificar si alguna unidad tiene asignaciones
            $unidadesConAsignaciones = [];
            foreach ($unidades as $unidad) {
                $asignaciones = DB::table('productos_oficina')->where('producto_id', $unidad->id)->count();
                if ($asignaciones > 0) {
                    $unidadesConAsignaciones[] = $unidad->id;
                }
            }

            if (! empty($unidadesConAsignaciones)) {
                return redirect()->back()
                    ->with('error', 'No se puede eliminar el lote porque algunas unidades tienen asignaciones activas. Unidades con asignaciones: '.implode(', ', $unidadesConAsignaciones));
            }

            // Eliminar historial de compras asociado
            foreach ($unidades as $unidad) {
                HistorialCompra::where('producto_id', $unidad->id)->delete();
            }

            // Eliminar todas las unidades
            $totalEliminadas = Producto::where('codigo_barras', $codigo_barras)->delete();

            DB::commit();

            return redirect()->route('inventario.productos.lotes')
                ->with('success', "Se eliminaron {$totalEliminadas} unidades del lote exitosamente.");
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Error al eliminar el lote: '.$e->getMessage());
        }
    }

    /**
     * Gestión de categorías
     */
    public function categorias(Request $request)
    {
        $query = Categoria::withCount('productos');

        // Filtro de búsqueda
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                    ->orWhere('descripcion', 'like', "%{$search}%");
            });
        }

        // Ordenamiento
        $sort = $request->get('sort', 'nombre');
        $direction = $request->get('direction', 'asc');

        if (in_array($sort, ['nombre', 'created_at'])) {
            $query->orderBy($sort, $direction);
        }

        $categorias = $query->paginate(15)->withQueryString();

        return view('inventario.categorias.index', compact('categorias'));
    }

    public function createCategoria(Request $request): View
    {
        $categoriasExistentes = Categoria::withCount('productos')->get();
        $returnRaw = old('return', $request->query('return'));
        $returnPath = $this->normalizarReturnPathInventario(is_string($returnRaw) ? $returnRaw : null);
        $urlVolver = $this->urlVolverCategoriaDesdeReturn($returnPath);

        return view('inventario.categorias.create', compact('categoriasExistentes', 'urlVolver', 'returnPath'));
    }

    public function storeCategoria(StoreCategoriaRequest $request)
    {
        $datosCategoria = $request->validated();
        unset($datosCategoria['return']);

        $categoria = Categoria::create($datosCategoria);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Categoría creada exitosamente',
                'categoria' => $categoria,
            ]);
        }

        $returnPath = $this->normalizarReturnPathInventario($request->input('return'));

        return redirect()->to($this->urlVolverCategoriaDesdeReturn($returnPath))
            ->with('success', 'Categoría creada exitosamente.');
    }

    /**
     * Ruta interna permitida para ?return= al crear categoría (evita redirección abierta).
     */
    private function normalizarReturnPathInventario(mixed $return): ?string
    {
        if (! is_string($return)) {
            return null;
        }

        $return = trim(rawurldecode($return));
        if ($return === '') {
            return null;
        }

        if (preg_match('#^https?://#i', $return) === 1) {
            $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);
            $parts = parse_url($return);
            if ($appHost === null || ($parts['host'] ?? '') !== $appHost) {
                return null;
            }
            $path = $parts['path'] ?? '/';
            $return = $path.(isset($parts['query']) ? '?'.$parts['query'] : '');
        }

        if (! str_starts_with($return, '/')) {
            return null;
        }

        if (str_contains($return, '..')) {
            return null;
        }

        if (! str_starts_with($return, '/inventario/')) {
            return null;
        }

        return $return;
    }

    private function urlVolverCategoriaDesdeReturn(?string $returnPath): string
    {
        if ($returnPath === null) {
            return route('inventario.categorias.index');
        }

        return url($returnPath);
    }

    /**
     * Gestión de proveedores
     */
    public function proveedores(Request $request)
    {
        // Contar productos a través de órdenes de compra usando subconsulta
        $query = Proveedor::select('proveedores.*')
            ->selectSub(function ($query) {
                $query->selectRaw('COUNT(DISTINCT productos.id)')
                    ->from('productos')
                    ->join('ordenes_compra', 'productos.orden_compra_id', '=', 'ordenes_compra.id')
                    ->whereColumn('ordenes_compra.proveedor_id', 'proveedores.id');
            }, 'productos_count');

        // Filtro de búsqueda
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('razon_social', 'like', "%{$search}%")
                    ->orWhere('rut', 'like', "%{$search}%");
            });
        }

        // Ordenamiento
        $sort = $request->get('sort', 'razon_social');
        $direction = $request->get('direction', 'asc');

        if (in_array($sort, ['razon_social', 'rut', 'created_at'])) {
            $query->orderBy($sort, $direction);
        }

        $proveedores = $query->paginate(15)->withQueryString();

        return view('inventario.proveedores.index', compact('proveedores'));
    }

    public function createProveedor()
    {
        return view('inventario.proveedores.create');
    }

    public function storeProveedor(Request $request)
    {
        $usuario = $request->user();
        if (! $usuario instanceof User
            || (
                ! $usuario->hasRole('encargado_inventario')
                && ! $usuario->hasRole('adquisiciones')
                && ! $usuario->hasRole('adquisiciones_finanzas')
            )) {
            abort(403);
        }

        $validator = Validator::make($request->all(), [
            'razon_social' => 'required|string|max:255',
            'rut' => ['required', 'string', 'max:255', 'unique:proveedores', new RutChileno],
            'direccion' => 'required|string|max:255',
            'telefono' => 'required|string|max:255',
            'correo' => 'required|email|max:255',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => $validator->errors(),
                ], 422);
            }

            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $proveedor = Proveedor::create($request->all());

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Proveedor creado exitosamente',
                'proveedor' => $proveedor,
            ]);
        }

        return redirect()->route('inventario.proveedores.index')
            ->with('success', 'Proveedor creado exitosamente.');
    }

    /**
     * Métodos adicionales para Categorías
     */
    public function showCategoria(Categoria $categoria)
    {
        $categoria->loadCount('productos');

        // Obtener TODOS los productos de la categoría para estadísticas (sin paginación)
        // Cargar ordenCompra y su proveedor para obtener el proveedor correcto
        $todosLosProductos = $categoria->productos()
            ->with(['proveedor', 'departamento', 'oficina', 'ordenCompra.proveedor'])
            ->get();

        // Obtener productos agrupados por código de barras (o ID si no tienen código)
        // MOSTRAR TODOS los productos (incluyendo donados y dados de baja para transparencia)
        // NO FILTRAR por estado aquí, incluir todos
        $productosConCodigo = $categoria->productos()
            ->whereNotNull('codigo_barras')
            ->selectRaw('codigo_barras, MIN(id) as primer_id, COUNT(*) as cantidad')
            ->groupBy('codigo_barras')
            ->get()
            ->keyBy('codigo_barras');

        // Productos sin código de barras se muestran individualmente (todos)
        $productosSinCodigo = $categoria->productos()
            ->whereNull('codigo_barras')
            ->pluck('id');

        // Combinar IDs únicos
        $idsUnicos = $productosConCodigo->pluck('primer_id')->merge($productosSinCodigo)->unique();

        // Obtener los productos completos para mostrar (TODOS, incluyendo donados y dados de baja)
        $productos = $categoria->productos()
            ->whereIn('id', $idsUnicos)
            ->with(['proveedor', 'departamento', 'oficina', 'ordenCompra.proveedor'])
            ->orderBy('nombre')
            ->orderBy('id')
            ->paginate(10);

        // Agregar información de cantidad y stock total a cada producto
        // El stock DISPONIBLE solo cuenta productos disponibles/asignados (NO donados ni dados de baja)
        foreach ($productos as $producto) {
            if ($producto->codigo_barras) {
                $producto->cantidad_total = $productosConCodigo->get($producto->codigo_barras)?->cantidad ?? 1;

                // Obtener TODOS los productos con el mismo código de barras (sin filtrar por estado)
                $productosMismoCodigo = $categoria->productos()
                    ->where('codigo_barras', $producto->codigo_barras)
                    ->get();

                // Calcular stock DISPONIBLE: solo productos disponibles/asignados
                $producto->stock_disponible = $productosMismoCodigo
                    ->whereIn('estado', ['disponible', 'asignado'])
                    ->sum('cantidad_agregada');

                // Stock total (incluyendo todos los estados)
                $producto->stock_total = $productosMismoCodigo->sum('cantidad_agregada');

                // Calcular distribución de estados para mostrar resumen
                // IMPORTANTE: Sumar cantidad_agregada por estado, no contar productos
                // Inicializar todos los estados posibles con 0
                $estadosDistribucion = collect([
                    'disponible' => 0,
                    'asignado' => 0,
                    'donado' => 0,
                    'dado_de_baja' => 0,
                ]);

                // Sumar las cantidades por cada estado
                foreach ($productosMismoCodigo as $prod) {
                    $estado = $prod->estado ?? 'disponible';
                    if ($estadosDistribucion->has($estado)) {
                        $estadosDistribucion[$estado] += ($prod->cantidad_agregada ?? 1);
                    } else {
                        // Si hay un estado no previsto, agregarlo
                        $estadosDistribucion[$estado] = ($prod->cantidad_agregada ?? 1);
                    }
                }

                // Eliminar estados con cantidad 0 para limpiar
                $estadosDistribucion = $estadosDistribucion->filter(function ($cantidad) {
                    return $cantidad > 0;
                });

                $producto->estados_distribucion = $estadosDistribucion;

                // Determinar estado principal (el más común por cantidad, priorizando disponible/asignado)
                $disponibles = ($estadosDistribucion->get('disponible') ?? 0);
                $asignados = ($estadosDistribucion->get('asignado') ?? 0);

                if ($disponibles > 0 || $asignados > 0) {
                    // Si hay disponibles o asignados, mostrar el más común entre ellos
                    $producto->estado_principal = $disponibles >= $asignados ? 'disponible' : 'asignado';
                } else {
                    // Si no hay disponibles/asignados, mostrar el estado con mayor cantidad
                    $producto->estado_principal = $estadosDistribucion->sortDesc()->keys()->first();
                }

                $producto->tiene_multiple_estado = $estadosDistribucion->count() > 1;
            } else {
                $producto->cantidad_total = 1;
                // Si el producto individual está disponible/asignado, mostrar su cantidad, sino 0
                $producto->stock_disponible = in_array($producto->estado, ['disponible', 'asignado'])
                    ? $producto->cantidad_agregada
                    : 0;
                $producto->stock_total = $producto->cantidad_agregada;
                $producto->tiene_multiple_estado = false;
                $producto->estado_principal = $producto->estado;
                $producto->estados_distribucion = collect([$producto->estado => 1]);
            }
        }

        return view('inventario.categorias.show', compact('categoria', 'productos', 'todosLosProductos'));
    }

    public function editCategoria(Categoria $categoria)
    {
        // Cargar la relación con productos y calcular el conteo
        $categoria->load('productos');
        $categoria->productos_count = $categoria->productos->count();

        return view('inventario.categorias.edit', compact('categoria'));
    }

    public function updateCategoria(UpdateCategoriaRequest $request, Categoria $categoria)
    {
        $categoria->update($request->validated());

        $redirectTo = $request->input('redirect_to');
        $fallback = route('inventario.categorias.index');

        if (! is_string($redirectTo) || $redirectTo === '' || ! str_starts_with($redirectTo, url('/'))) {
            $redirectTo = $fallback;
        }

        return redirect()->to($redirectTo)
            ->with('success', 'Categoría actualizada exitosamente.');
    }

    public function toggleInventariableCategoria(Categoria $categoria)
    {
        $nuevoValor = ! (bool) $categoria->es_inventariable;
        $categoria->update([
            'es_inventariable' => $nuevoValor,
        ]);

        $estadoTexto = $nuevoValor ? 'inventariable' : 'no inventariable';

        return redirect()->back()
            ->with('success', "Categoría \"{$categoria->nombre}\" actualizada a {$estadoTexto}.");
    }

    public function destroyCategoria(Categoria $categoria)
    {
        // Verificar si la categoría tiene productos asociados
        if ($categoria->productos()->count() > 0) {
            return redirect()->back()
                ->with('error', 'No se puede eliminar la categoría porque tiene productos asociados.');
        }

        $categoria->delete();

        return redirect()->route('inventario.categorias.index')
            ->with('success', 'Categoría eliminada exitosamente.');
    }

    /**
     * Métodos adicionales para Proveedores
     */
    public function showProveedor(Proveedor $proveedor)
    {
        // Contar productos a través de órdenes de compra
        $productosCount = \App\Models\Producto::whereHas('ordenCompra', function ($query) use ($proveedor) {
            $query->where('proveedor_id', $proveedor->id);
        })->count();

        // Obtener productos a través de órdenes de compra
        $productos = \App\Models\Producto::whereHas('ordenCompra', function ($query) use ($proveedor) {
            $query->where('proveedor_id', $proveedor->id);
        })
            ->with(['categoria', 'departamento', 'oficina', 'ordenCompra'])
            ->paginate(10);

        // Asignar el count manualmente
        $proveedor->productos_count = $productosCount;

        return view('inventario.proveedores.show', compact('proveedor', 'productos'));
    }

    public function editProveedor(Proveedor $proveedor)
    {
        // Contar productos a través de órdenes de compra
        $productosCount = \App\Models\Producto::whereHas('ordenCompra', function ($query) use ($proveedor) {
            $query->where('proveedor_id', $proveedor->id);
        })->count();

        // Asignar el count manualmente
        $proveedor->productos_count = $productosCount;

        return view('inventario.proveedores.edit', compact('proveedor'));
    }

    public function updateProveedor(Request $request, Proveedor $proveedor)
    {
        $validator = Validator::make($request->all(), [
            'razon_social' => 'required|string|max:255',
            'rut' => ['required', 'string', 'max:255', 'unique:proveedores,rut,'.$proveedor->id, new RutChileno],
            'direccion' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:255',
            'correo' => 'nullable|email|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $proveedor->update($request->all());

        return redirect()->route('inventario.proveedores.index')
            ->with('success', 'Proveedor actualizado exitosamente.');
    }

    public function destroyProveedor(Proveedor $proveedor)
    {
        // Verificar si el proveedor tiene productos asociados
        if ($proveedor->productos()->count() > 0) {
            return redirect()->back()
                ->with('error', 'No se puede eliminar el proveedor porque tiene productos asociados.');
        }

        $proveedor->delete();

        return redirect()->route('inventario.proveedores.index')
            ->with('success', 'Proveedor eliminado exitosamente.');
    }

    /**
     * Obtener oficinas por departamento (AJAX)
     */
    public function getOficinasPorDepartamento(int $departamento_id)
    {
        $oficinas = Oficina::where('departamento_id', $departamento_id)
            ->orderBy('nombre')
            ->get(['id', 'nombre']);

        return response()->json($oficinas);
    }

    /**
     * Listar órdenes de compra
     */
    public function indexOrdenesCompra(Request $request)
    {
        $query = OrdenCompra::with(['proveedor', 'usuario']);

        // Filtros
        if ($request->filled('proveedor_id')) {
            $query->where('proveedor_id', $request->proveedor_id);
        }

        if ($request->filled('fuente_financiamiento')) {
            $query->where('fuente_financiamiento', 'like', "%{$request->fuente_financiamiento}%");
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('numero_orden', 'like', "%{$search}%")
                    ->orWhereHas('proveedor', function ($subQ) use ($search) {
                        $subQ->where('razon_social', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->boolean('solo_nuevas')) {
            $query->whereIn('origen_creador', \App\Support\OrdenCompraOrigen::EXTERNOS)
                ->whereNull('vista_inventario_at');
        }

        // Ordenamiento
        $sortBy = $request->get('sort_by', 'fecha_orden');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $ordenes = $query->paginate(15);
        $proveedores = Proveedor::orderBy('razon_social')->get();

        return view('inventario.ordenes-compra.index', compact('ordenes', 'proveedores'));
    }

    /**
     * Mostrar formulario para crear orden de compra
     */
    public function createOrdenCompra()
    {
        $this->authorize('create', OrdenCompra::class);

        $proveedores = Proveedor::orderBy('razon_social')->get();
        $categorias = Categoria::orderBy('nombre')->get();
        $departamentos = Departamento::orderBy('nombre')->get();
        $oficinas = Oficina::orderBy('nombre')->get();

        // Obtener solo un producto representativo por código de barras (el primero de cada lote)
        $productos = Producto::select('*')
            ->whereIn('id', function ($query) {
                $query->select(DB::raw('MIN(id)'))
                    ->from('productos')
                    ->groupBy('codigo_barras');
            })
            ->orderBy('nombre')
            ->get();

        return view('inventario.ordenes-compra.create', compact('proveedores', 'categorias', 'departamentos', 'oficinas', 'productos'));
    }

    /**
     * Almacenar nueva orden de compra
     */
    public function storeOrdenCompra(
        StoreOrdenCompraRequest $request,
        \App\Actions\Inventario\CrearOrdenCompraAction $crearOrdenCompra,
    ) {
        $this->authorize('create', OrdenCompra::class);

        Log::info('Intentando crear proceso de compra', [
            'user_id' => Auth::id(),
        ]);

        try {
            $orden = DB::transaction(function () use ($request, $crearOrdenCompra) {
                return $crearOrdenCompra->execute(
                    [
                        'numero_orden' => $request->validated('numero_orden'),
                        'proveedor_id' => (int) $request->validated('proveedor_id'),
                        'fecha_orden' => $request->validated('fecha_orden'),
                        'fuente_financiamiento' => $request->validated('fuente_financiamiento'),
                        'numero_factura' => $request->validated('numero_factura'),
                        'origen_creador' => \App\Support\OrdenCompraOrigen::INVENTARIO,
                    ],
                    $request->file('documento_factura'),
                    $request->file('documento_boleta'),
                );
            });

            $msg = 'Proceso de compra creado exitosamente.';
            if ($orden->loteRecepcion) {
                $msg .= ' Lote de recepción: '.$orden->loteRecepcion->codigo.'.';
            }

            return redirect()->route('inventario.ordenes-compra.show', $orden)
                ->with('success', $msg);
        } catch (\Exception $e) {
            Log::error('Error al crear proceso de compra', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()
                ->with('error', 'Error al crear el proceso de compra: '.$e->getMessage())
                ->withInput();
        }
    }

    /**
     * JSON: lote de recepción vinculado a una orden de compra (para alta de productos).
     */
    public function loteRecepcionPorOrden(OrdenCompra $orden): JsonResponse
    {
        $lote = Lote::query()
            ->where('orden_compra_id', $orden->id)
            ->first();

        if ($lote === null) {
            return response()->json([
                'tiene_lote' => false,
                'mensaje' => 'Esta orden no tiene aún un lote de recepción. Guarde la orden de nuevo desde editar para generarlo automáticamente.',
            ]);
        }

        return response()->json([
            'tiene_lote' => true,
            'lote_id' => $lote->id,
            'codigo' => $lote->codigo,
            'descripcion' => $lote->descripcion,
        ]);
    }

    /**
     * Mostrar orden de compra
     */
    public function showOrdenCompra(OrdenCompra $orden)
    {
        $this->authorize('view', $orden);

        $usuario = Auth::user();
        if ($usuario instanceof User && $usuario->hasRole('encargado_inventario') && $orden->esNuevaParaInventario()) {
            $orden->update(['vista_inventario_at' => now()]);
        }

        $orden->load(['proveedor', 'usuario', 'productos.categoria', 'anexos.usuario', 'loteRecepcion']);

        return view('inventario.ordenes-compra.show', [
            'orden' => $orden,
            'soloLectura' => false,
        ]);
    }

    /**
     * Mostrar formulario para editar orden de compra
     */
    public function editOrdenCompra(OrdenCompra $orden)
    {
        $this->authorize('update', $orden);

        $orden->load(['proveedor', 'usuario', 'productos.categoria', 'productos.historialCompras', 'loteRecepcion']);
        $proveedores = Proveedor::orderBy('razon_social')->get();

        return view('inventario.ordenes-compra.edit', compact('orden', 'proveedores'));
    }

    /**
     * Actualizar orden de compra
     */
    public function updateOrdenCompra(
        UpdateOrdenCompraRequest $request,
        OrdenCompra $orden,
        AsegurarLoteRecepcionDesdeOrdenCompraAction $asegurarLoteRecepcion,
    ) {
        $this->authorize('update', $orden);

        try {
            DB::transaction(function () use ($request, $orden, $asegurarLoteRecepcion): void {
                $data = $request->only(['numero_orden', 'proveedor_id', 'fecha_orden', 'fuente_financiamiento', 'numero_factura']);

                if ($request->hasFile('documento_factura')) {
                    if ($orden->documento_factura && Storage::disk('public')->exists('facturas_compra/'.$orden->documento_factura)) {
                        Storage::disk('public')->delete('facturas_compra/'.$orden->documento_factura);
                    }

                    $archivo = $request->file('documento_factura');
                    $nombreArchivo = 'factura_'.$orden->id.'_'.time().'.'.$archivo->getClientOriginalExtension();
                    $archivo->storeAs('facturas_compra', $nombreArchivo, 'public');
                    $data['documento_factura'] = $nombreArchivo;
                }

                $orden->update($data);

                if ($orden->loteRecepcion === null) {
                    $asegurarLoteRecepcion->execute($orden->fresh());
                }
            });

            $orden = $orden->fresh(['loteRecepcion']);

            $msg = 'Proceso de compra actualizado exitosamente.';
            if ($orden->loteRecepcion !== null) {
                $msg .= ' Lote de recepción: '.$orden->loteRecepcion->codigo.'.';
            }

            return redirect()->route('inventario.ordenes-compra.show', $orden)
                ->with('success', $msg);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al actualizar el proceso de compra: '.$e->getMessage())
                ->withInput();
        }
    }

    /**
     * Eliminar orden de compra
     */
    public function destroyOrdenCompra(OrdenCompra $orden)
    {
        $this->authorize('delete', $orden);

        try {
            // Eliminar documento si existe
            if ($orden->documento_factura && Storage::disk('public')->exists('facturas_compra/'.$orden->documento_factura)) {
                Storage::disk('public')->delete('facturas_compra/'.$orden->documento_factura);
            }

            // Eliminar orden
            $orden->delete();

            return redirect()->route('inventario.ordenes-compra.index')
                ->with('success', 'Proceso de compra eliminado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al eliminar el proceso de compra: '.$e->getMessage());
        }
    }

    /**
     * Cambiar estado de orden de compra
     */
    public function cambiarEstadoOrden(Request $request, OrdenCompra $orden)
    {
        // Este método ya no es necesario con la nueva lógica simplificada
        // Los productos se crean directamente cuando se crean, no cuando se "recibe" la orden
        return redirect()->back()
            ->with('info', 'La funcionalidad de cambio de estado no está disponible en la nueva lógica de procesos de compra.');
    }

    /**
     * Generar PDF de orden de compra
     */
    public function generarPdfOrdenCompra(Request $request, OrdenCompra $orden)
    {
        $orden->load(['proveedor', 'usuario', 'productos.categoria']);

        $fecha = date('Y-m-d_H-i-s');
        $nombreArchivo = "orden_compra_{$orden->numero_orden}_{$fecha}.pdf";

        $pdf = Pdf::loadView('inventario.ordenes-compra.pdf', compact('orden'));
        $pdf->setPaper('A4', 'portrait');

        // Si se solicita descarga, descargar el archivo
        if ($request->has('download')) {
            return $pdf->download($nombreArchivo);
        }

        // Por defecto, mostrar vista previa en el navegador
        return $pdf->stream($nombreArchivo);
    }

    // ========================================
    // MÉTODOS PARA ASIGNACIÓN DE PRODUCTOS
    // ========================================

    /**
     * Ver todas las asignaciones (encargado de inventario)
     */
    public function verAsignaciones(Request $request)
    {
        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();
        $esEncargadoOficina = $usuario->esEncargadoDeOficina();
        $diasPorVencer = max(1, (int) config('vida_util.dias_aviso_vencimiento', 30));

        // Verificar que sea encargado de inventario
        if (! $usuario->hasRole('encargado_inventario')) {
            abort(403, 'Solo el encargado de inventario puede ver las asignaciones');
        }

        $query = ProductoOficina::with(['producto.categoria', 'producto.solicitudesBaja', 'oficina.departamento', 'oficina.encargado', 'asignadoPor']);

        // Filtros
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search): void {
                $q->whereHas('producto', function ($q2) use ($search): void {
                    $q2->where('nombre', 'like', "%{$search}%")
                        ->orWhere('codigo_barras', 'like', "%{$search}%");
                })->orWhereHas('oficina', function ($q2) use ($search): void {
                    $q2->where('nombre', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('estado')) {
            if ($request->estado === 'dado_de_baja') {
                // Incluir también 'perdida' para compatibilidad con datos antiguos
                $query->whereIn('estado', ['dado_de_baja', 'perdida']);
            } else {
                $query->where('estado', $request->estado);
            }
        }

        if ($request->filled('departamento_id')) {
            $query->whereHas('oficina', function ($q) use ($request): void {
                $q->where('departamento_id', $request->departamento_id);
            });
        }

        $asignaciones = $query->orderBy('created_at', 'desc')->paginate(15);
        $departamentos = Departamento::all();

        return view('inventario.asignaciones.index', compact('asignaciones', 'departamentos'));
    }

    /**
     * Eliminar asignación de producto
     */
    public function eliminarAsignacion(int $asignacionId)
    {
        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        // Verificar que sea encargado de inventario
        if (! $usuario->hasRole('encargado_inventario')) {
            abort(403, 'Solo el encargado de inventario puede eliminar asignaciones');
        }

        try {
            DB::beginTransaction();

            // Buscar la asignación
            $asignacion = \App\Models\ProductoOficina::findOrFail($asignacionId);

            // Verificar que la asignación existe
            if (! $asignacion) {
                return redirect()->back()
                    ->with('error', 'La asignación no existe');
            }

            // Obtener información para el mensaje
            $productoNombre = $asignacion->producto->nombre;
            $asignacion->loadMissing('oficina');
            $oficinaNombre = $asignacion->oficina?->nombre ?? 'Oficina';
            $cantidad = $asignacion->cantidad_asignada;
            $estado = $asignacion->estado;
            $producto = $asignacion->producto;

            // El producto NUNCA sale del inventario, solo cambia su estado
            // Por lo tanto, NO se debe incrementar cantidad_agregada
            // El stock disponible se calcula como: cantidad_agregada - cantidadAsignada (activas)
            // Al eliminar la asignación, simplemente se elimina el registro y el stock disponible aumenta automáticamente

            // Obtener texto del estado para el mensaje
            $estadosTexto = [
                'activa' => 'Activa',
                'dado_de_baja' => 'Dado de Baja',
                'perdida' => 'Dado de Baja',
                'para_revision' => 'Para Revisión',
            ];
            $estadoTexto = $estadosTexto[$estado] ?? $estado;

            // Verificar el estado del producto para el mensaje
            $estadoProducto = $producto->estado;

            // Calcular stock disponible después de eliminar
            $cantidadAsignadaRestante = \App\Models\ProductoOficina::where('producto_id', $producto->id)
                ->where('estado', 'activa')
                ->where('id', '!=', $asignacionId)
                ->count();
            $stockDisponibleFinal = $producto->cantidad_agregada - $cantidadAsignadaRestante;

            if ($estadoProducto === 'dado_de_baja') {
                $mensaje = "Asignación eliminada exitosamente. El producto '{$productoNombre}' permanece en el inventario en estado 'Dado de Baja'. Stock disponible: {$stockDisponibleFinal} unidades.";
            } else {
                $mensaje = "Asignación eliminada exitosamente. El producto '{$productoNombre}' está disponible en el inventario. Stock disponible: {$stockDisponibleFinal} unidades.";
            }

            // Eliminar la asignación
            $asignacion->delete();

            $activasRestantes = ProductoOficina::where('producto_id', $producto->id)
                ->whereIn('estado', ['activa', 'reingresado'])
                ->count();
            if ($activasRestantes === 0) {
                $producto->update([
                    'departamento_id' => null,
                    'oficina_id' => null,
                ]);
                $producto->refresh()->sincronizarEstadoConCustodia();
            }

            DB::commit();

            return redirect()->route('inventario.asignaciones.index')
                ->with('success', $mensaje);

        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->back()
                ->with('error', 'Error al eliminar la asignación: '.$e->getMessage());
        }
    }

    /**
     * Ver asignaciones de un director específico
     */

    /**
     * Mostrar formulario para asignar productos a oficinas (rol encargado de inventario).
     */
    public function asignarProductos()
    {
        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        // Verificar que sea encargado de inventario
        if (! $usuario->hasRole('encargado_inventario')) {
            abort(403, 'Solo el encargado de inventario puede acceder a esta función');
        }

        // Obtener productos agrupados para el selector (por código de barras/número de licencia)
        // Excluir productos vencidos, donados y pendientes de donación
        $productosAgrupados = Producto::whereIn('estado', ['disponible', 'reingresado'])
            ->where('cantidad_agregada', '>', 0)
            ->where(function ($query) {
                $query->whereNull('fecha_vencimiento')
                    ->orWhere('fecha_vencimiento', '>', now());
            })
            ->whereNotIn('id', function ($query) {
                // Excluir productos que están en donaciones pendientes o entregadas
                $query->select('producto_id')
                    ->from('productos_donacion')
                    ->join('donaciones', 'productos_donacion.donacion_id', '=', 'donaciones.id')
                    ->whereIn('donaciones.estado', ['pendiente', 'entregada']);
            })
            ->with(['categoria', 'proveedor'])
            ->get()
            ->groupBy(function ($producto) {
                return $producto->codigo_barras ?: $producto->numero_licencia ?: 'Sin identificador';
            })
            ->map(function ($productosGrupo) {
                // Tomar el primer producto como base
                $productoBase = $productosGrupo->first();

                // Obtener IDs de todos los productos del grupo
                $productosIds = $productosGrupo->pluck('id');

                // Calcular stock total agregado
                $stockTotalAgregado = $productosGrupo->sum('cantidad_agregada');

                // Calcular cantidad ya asignada desde la tabla asignaciones_productos
                $cantidadAsignada = \App\Models\ProductoOficina::whereIn('producto_id', $productosIds)
                    ->where('estado', 'activa')
                    ->sum('cantidad_asignada');

                // Calcular stock disponible real
                $stockDisponible = $stockTotalAgregado - $cantidadAsignada;

                // Actualizar el stock del producto base con el stock disponible
                $productoBase->cantidad_agregada = $stockDisponible;

                return $productoBase;
            })
            ->filter(function ($producto) {
                return (int) ($producto->cantidad_agregada ?? 0) > 0;
            })
            ->values();

        // Obtener todos los productos individuales para la tabla
        // Incluir productos disponibles, asignados, dados de baja y donados
        $productosIndividuales = Producto::whereIn('estado', ['disponible', 'reingresado', 'asignado', 'pendiente_decreto_baja', 'dado_de_baja', 'donado'])
            ->where(function ($query) {
                // Para productos disponibles/asignados, verificar que tengan stock > 0
                $query->where(function ($subQuery) {
                    $subQuery->whereIn('estado', ['disponible', 'reingresado', 'asignado'])
                        ->where('cantidad_agregada', '>', 0);
                })
                // Para productos donados o fuera de circulación por baja, incluir independientemente del stock
                    ->orWhereIn('estado', ['donado', 'pendiente_decreto_baja', 'dado_de_baja']);
            })
            ->where(function ($query) {
                $query->whereNull('fecha_vencimiento')
                    ->orWhere('fecha_vencimiento', '>', now());
            })
            ->with(['categoria', 'proveedor'])
            ->get()
            ->map(function ($producto) {
                // Solo calcular stock disponible para productos realmente disponibles
                if (in_array($producto->estado, ['disponible', 'reingresado'], true)) {
                    // Calcular cantidad ya asignada desde la tabla asignaciones_productos
                    $cantidadAsignada = \App\Models\ProductoOficina::where('producto_id', $producto->id)
                        ->where('estado', 'activa')
                        ->sum('cantidad_asignada');

                    // Calcular stock disponible real
                    $stockDisponible = $producto->cantidad_agregada - $cantidadAsignada;

                    // Actualizar el stock del producto con el stock disponible
                    $producto->cantidad_agregada = $stockDisponible;
                }

                return $producto;
            })
            ->filter(function ($producto) {
                // Todos los productos que llegaron aquí ya cumplen los criterios
                return true;
            });

        // Obtener todos los departamentos
        // Obtener todas las oficinas (destino de la asignación patrimonial)
        $oficinas = Oficina::with(['encargado', 'departamento'])->orderBy('nombre')->get();

        return view('inventario.asignaciones.asignar', compact('productosAgrupados', 'productosIndividuales', 'oficinas'));
    }

    /**
     * Guardar una asignación de producto(s) a una oficina (rol encargado de inventario).
     */
    public function guardarAsignacion(Request $request, InventarioAsignacionService $inventarioAsignacionService)
    {
        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        // Verificar que sea encargado de inventario
        if (! $usuario->hasRole('encargado_inventario')) {
            abort(403, 'Solo el encargado de inventario puede realizar asignaciones');
        }

        $validator = Validator::make($request->all(), [
            'producto_id' => 'required|exists:productos,id',
            'oficina_id' => 'required|exists:oficinas,id',
            'cantidad_asignada' => 'required|integer|min:1',
            'observaciones' => 'nullable|string|max:500',
            'aumentar_stock' => 'nullable|boolean',
            'asignacion_existente_id' => 'nullable|exists:productos_oficina,id',
        ]);

        if ($validator->fails()) {
            // Si es una petición AJAX, devolver JSON con errores
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => $validator->errors(),
                ], 422);
            }

            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $mensaje = $inventarioAsignacionService->guardarAsignacion($usuario, $validator->validated());

            // Si es una petición AJAX, devolver JSON
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $mensaje,
                ]);
            }

            return redirect()->route('inventario.asignaciones.asignar')
                ->with('success', $mensaje);

        } catch (\RuntimeException $e) {
            // Si es una petición AJAX, devolver JSON con error
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ]);
            }

            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Guardar asignación masiva (carrito) de productos a una oficina.
     */
    public function guardarAsignacionMasiva(Request $request, InventarioAsignacionService $inventarioAsignacionService)
    {
        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        if (! $usuario->hasRole('encargado_inventario')) {
            abort(403, 'Solo el encargado de inventario puede realizar asignaciones');
        }

        $validator = Validator::make($request->all(), [
            'oficina_id' => 'required|exists:oficinas,id',
            'items' => 'required|array|min:1',
            'items.*.producto_id' => 'required|exists:productos,id',
            'items.*.cantidad_asignada' => 'required|integer|min:1',
            'items.*.observaciones' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error de validación',
                    'errors' => $validator->errors(),
                ], 422);
            }

            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $mensaje = $inventarioAsignacionService->guardarAsignacionMasiva($usuario, $validator->validated());
            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => $mensaje]);
            }

            return redirect()->route('inventario.asignaciones.asignar')->with('success', $mensaje);
        } catch (\RuntimeException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 400);
            }

            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Verificar si un producto ya está asignado a una oficina
     */
    public function verificarAsignacionExistente(Request $request)
    {

        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'oficina_id' => 'required|exists:oficinas,id',
        ]);

        // Obtener el producto para verificar su código de barras
        $producto = Producto::find($request->producto_id);

        if (! $producto) {
            return response()->json(['existe' => false]);
        }

        // Buscar asignaciones del mismo código de barras en la misma oficina
        $asignacionExistente = ProductoOficina::where('oficina_id', $request->oficina_id)
            ->where('estado', 'activa')
            ->whereHas('producto', function ($query) use ($producto) {
                if ($producto->codigo_barras) {
                    $query->where('codigo_barras', $producto->codigo_barras);
                } else {
                    // Si no tiene código de barras, buscar por producto_id
                    $query->where('id', $producto->id);
                }
            })
            ->first();

        if ($asignacionExistente) {
            return response()->json([
                'existe' => true,
                'asignacion' => [
                    'id' => $asignacionExistente->id,
                    'cantidad_asignada' => $asignacionExistente->cantidad_asignada,
                    'fecha_asignacion' => $asignacionExistente->fecha_asignacion->format('d/m/Y'),
                    'fecha_actualizacion' => $asignacionExistente->updated_at->format('d/m/Y H:i'),
                    'observaciones' => $asignacionExistente->observaciones,
                    'producto' => [
                        'nombre' => $asignacionExistente->producto->nombre,
                        'categoria' => $asignacionExistente->producto->categoria->nombre ?? 'Sin categoría',
                    ],
                ],
            ]);
        }

        return response()->json(['existe' => false]);
    }

    /**
     * Subir boleta o factura a una orden de compra
     */
    public function subirDocumento(Request $request, OrdenCompra $orden)
    {
        $this->authorize('uploadDocuments', $orden);

        $validator = Validator::make($request->all(), [
            'documento_factura' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'numero_factura' => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->with('error', 'Error en el archivo: '.implode(', ', $validator->errors()->all()));
        }

        try {
            // Eliminar documento anterior si existe
            if ($orden->documento_factura && Storage::disk('public')->exists('facturas_compra/'.$orden->documento_factura)) {
                Storage::disk('public')->delete('facturas_compra/'.$orden->documento_factura);
            }

            // Subir nuevo documento
            $archivo = $request->file('documento_factura');
            $nombreArchivo = 'factura_'.$orden->id.'_'.time().'.'.$archivo->getClientOriginalExtension();
            $archivo->storeAs('facturas_compra', $nombreArchivo, 'public');

            $orden->update([
                'documento_factura' => $nombreArchivo,
                'numero_factura' => $request->filled('numero_factura')
                    ? trim((string) $request->input('numero_factura'))
                    : $orden->numero_factura,
            ]);

            return redirect()->back()
                ->with('success', 'Documento de factura subido exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al subir el documento: '.$e->getMessage());
        }
    }

    /**
     * Descargar documento de una orden de compra
     */
    public function descargarDocumento(OrdenCompra $orden)
    {
        $this->authorize('view', $orden);

        if (! $orden->tieneDocumento()) {
            return redirect()->back()
                ->with('error', 'No hay documento disponible para esta orden.');
        }

        $rutaCompleta = storage_path('app/public/facturas_compra/'.$orden->documento_factura);

        if (! file_exists($rutaCompleta)) {
            return redirect()->back()
                ->with('error', 'El archivo no existe en el servidor.');
        }

        return response()->download($rutaCompleta, $orden->documento_nombre);
    }

    /**
     * Eliminar documento de una orden de compra
     */
    public function eliminarDocumento(OrdenCompra $orden)
    {
        $this->authorize('deleteDocuments', $orden);

        if (! $orden->tieneDocumento()) {
            return redirect()->back()
                ->with('error', 'No hay documento para eliminar.');
        }

        try {
            // Eliminar archivo físico
            if ($orden->documento_factura && Storage::disk('public')->exists('facturas_compra/'.$orden->documento_factura)) {
                Storage::disk('public')->delete('facturas_compra/'.$orden->documento_factura);
            }

            // Limpiar campo en la base de datos
            $orden->update([
                'documento_factura' => null,
            ]);

            return redirect()->back()
                ->with('success', 'Documento eliminado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al eliminar el documento: '.$e->getMessage());
        }
    }

    /**
     * Ver documento de una orden de compra (servir archivo)
     */
    public function verDocumento(OrdenCompra $orden)
    {
        $this->authorize('view', $orden);

        if (! $orden->tieneDocumento()) {
            abort(404, 'Documento no encontrado');
        }

        $rutaArchivo = 'facturas_compra/'.$orden->documento_factura;

        if (! Storage::disk('public')->exists($rutaArchivo)) {
            abort(404, 'Archivo no encontrado en el servidor');
        }

        $rutaCompleta = storage_path('app/public/'.$rutaArchivo);
        $mimeType = mime_content_type($rutaCompleta);

        return response()->file($rutaCompleta, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="'.$orden->documento_nombre.'"',
        ]);
    }

    /**
     * Subir anexos a una orden de compra (hasta 5 archivos)
     */
    public function subirAnexos(Request $request, OrdenCompra $orden)
    {
        $this->authorize('uploadDocuments', $orden);

        // Validar que no se superen los 5 anexos
        $anexosActuales = $orden->anexos()->count();
        $archivosNuevos = $request->hasFile('anexos') ? count($request->file('anexos')) : 0;

        if (($anexosActuales + $archivosNuevos) > 5) {
            return redirect()->back()
                ->with('error', 'No puedes subir más de 5 anexos en total. Actualmente tienes '.$anexosActuales.' anexo(s).');
        }

        $validator = Validator::make($request->all(), [
            'anexos' => 'required|array|max:5',
            'anexos.*' => 'file|mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx|max:10240', // 10MB max
            'tipo_documento' => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->with('error', 'Error en los archivos: '.implode(', ', $validator->errors()->all()));
        }

        try {
            $archivosSubidos = 0;

            foreach ($request->file('anexos') as $archivo) {
                // Generar nombre único
                $extension = $archivo->getClientOriginalExtension();
                $nombreOriginal = pathinfo($archivo->getClientOriginalName(), PATHINFO_FILENAME);
                $nombreArchivo = 'anexo_'.$orden->id.'_'.time().'_'.uniqid().'.'.$extension;

                // Guardar archivo
                $ruta = $archivo->storeAs('anexos_compra', $nombreArchivo, 'public');

                // Crear registro en base de datos
                \App\Models\AnexoOrdenCompra::create([
                    'orden_compra_id' => $orden->id,
                    'nombre_archivo' => $nombreOriginal.'.'.$extension,
                    'ruta_archivo' => $ruta,
                    'tipo_documento' => $request->tipo_documento ?? 'anexo',
                    'extension' => $extension,
                    'tamanio' => $archivo->getSize(),
                    'usuario_id' => Auth::id(),
                ]);

                $archivosSubidos++;
            }

            return redirect()->back()
                ->with('success', $archivosSubidos.' anexo(s) subido(s) exitosamente.');
        } catch (\Exception $e) {
            Log::error('Error al subir anexos', [
                'error' => $e->getMessage(),
                'orden_id' => $orden->id,
            ]);

            return redirect()->back()
                ->with('error', 'Error al subir los anexos: '.$e->getMessage());
        }
    }

    /**
     * Eliminar un anexo específico
     */
    public function eliminarAnexo(int $anexoId)
    {
        try {
            $anexo = \App\Models\AnexoOrdenCompra::findOrFail($anexoId);
            $this->authorize('deleteDocuments', $anexo->ordenCompra);

            // Eliminar archivo físico
            if (Storage::disk('public')->exists($anexo->ruta_archivo)) {
                Storage::disk('public')->delete($anexo->ruta_archivo);
            }

            // Eliminar registro de base de datos
            $anexo->delete();

            return redirect()->back()
                ->with('success', 'Anexo eliminado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al eliminar el anexo: '.$e->getMessage());
        }
    }

    /**
     * Descargar un anexo específico
     */
    public function descargarAnexo(int $anexoId)
    {
        try {
            $anexo = \App\Models\AnexoOrdenCompra::findOrFail($anexoId);
            $this->authorize('view', $anexo->ordenCompra);

            if (! Storage::disk('public')->exists($anexo->ruta_archivo)) {
                return redirect()->back()
                    ->with('error', 'El archivo no existe en el servidor.');
            }

            $rutaCompleta = storage_path('app/public/'.$anexo->ruta_archivo);

            return response()->download($rutaCompleta, $anexo->nombre_archivo);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al descargar el anexo: '.$e->getMessage());
        }
    }

    /**
     * Vista previa de series internas correlativas según oficina destino (ej. ADQ-01, ADQ-02).
     */
    public function previewSeriesOficina(Request $request)
    {
        $validated = $request->validate([
            'oficina_id' => 'required|exists:oficinas,id',
            'cantidad' => 'required|integer|min:1|max:500',
        ]);

        $oficina = Oficina::findOrFail((int) $validated['oficina_id']);
        $cantidad = (int) $validated['cantidad'];
        $prefijo = Producto::prefijoSerieOficina($oficina);
        $series = Producto::planificarSeriesIngreso($oficina, $cantidad, [], 'PREVIEW', $prefijo);

        return response()->json([
            'prefijo' => $prefijo,
            'oficina' => $oficina->nombre,
            'series' => array_values($series),
        ]);
    }

    /**
     * Verificar si existe un producto por código de barras o número de licencia
     */
    public function verificarProductoExistente(Request $request)
    {
        $codigo = $request->get('codigo');
        $tipo = $request->get('tipo', 'codigo_barras'); // 'codigo_barras' o 'nro_licencia'

        if (! $codigo) {
            return response()->json(['existe' => false]);
        }

        // Buscar producto existente
        $query = Producto::query();

        if ($tipo === 'nro_licencia') {
            $query->where('nro_licencia', $codigo);
        } else {
            $query->where('codigo_barras', $codigo);
        }

        // Referencia = primer ingreso con este identificador (catálogo maestro del artículo)
        $producto = $query->with('categoria')->orderBy('id')->first();

        if ($producto) {
            // Contar cuántas unidades existen con este código
            $totalUnidades = Producto::where($tipo, $codigo)->count();

            // Verificar si el producto es individual (sin lote) o parte de un lote
            $esLote = ! is_null($producto->lote);
            $esIndividual = is_null($producto->lote) && $totalUnidades == 1;

            $precioUnitario = $producto->precio_unitario ?? $producto->precio_compra;

            return response()->json([
                'existe' => true,
                'es_lote' => $esLote,
                'es_individual' => $esIndividual,
                'producto' => [
                    'id' => $producto->id,
                    'nombre' => $producto->nombre,
                    'descripcion' => $producto->descripcion,
                    'categoria_id' => $producto->categoria_id,
                    'categoria_nombre' => $producto->categoria->nombre ?? 'Sin categoría',
                    'marca' => $producto->marca,
                    'unidad_medida' => $producto->unidad_medida,
                    'stock_minimo' => $producto->stock_minimo,
                    'precio_compra' => $producto->precio_compra,
                    'precio_unitario' => $precioUnitario !== null ? (float) $precioUnitario : null,
                    'tipo' => $producto->tipo,
                    'lote' => $producto->lote,
                    'total_unidades' => $totalUnidades,
                    'es_fungible' => (bool) $producto->es_fungible,
                    'es_hechizo' => (bool) $producto->es_hechizo,
                    'estado_fisico' => $producto->estado_fisico,
                    'orden_compra_id' => $producto->orden_compra_id,
                    'lote_id' => $producto->lote_id,
                    'fecha_adquisicion' => $producto->fecha_adquisicion?->format('Y-m-d'),
                    'fecha_vencimiento' => $producto->fecha_vencimiento?->format('Y-m-d'),
                    'fecha_vencimiento_licencia' => $producto->fecha_vencimiento_licencia?->format('Y-m-d'),
                    'tipo_licencia' => $producto->tipo_licencia,
                    'usuarios_permitidos' => $producto->usuarios_permitidos,
                ],
            ]);
        }

        return response()->json(['existe' => false]);
    }

    /**
     * Buscar productos existentes para órdenes de compra
     */
    public function buscarProductos(Request $request)
    {
        $termino = $request->get('q', '');
        $todos = $request->get('todos', false);
        $agrupado = $request->boolean('agrupado');
        $tipoFiltro = $request->get('tipo');

        if ($request->boolean('unidades')) {
            return response()->json([
                'results' => $this->buscarUnidadesProductoIndividuales(
                    (string) $termino,
                    is_string($tipoFiltro) ? $tipoFiltro : null
                ),
            ]);
        }

        if ($agrupado && ! $todos) {
            return response()->json([
                'results' => $this->buscarIdentificadoresProductosAgrupados(
                    (string) $termino,
                    is_string($tipoFiltro) ? $tipoFiltro : null
                ),
            ]);
        }

        $query = Producto::with(['categoria'])
            ->where(function ($query) {
                $query->whereNull('fecha_vencimiento')
                    ->orWhere('fecha_vencimiento', '>', now());
            });

        if ($todos) {
            try {
                $productos = collect();

                $tangibles = DB::select("
                    SELECT 
                        MIN(id) as id,
                        nombre,
                        codigo_barras as identificador,
                        'codigo_barras' as tipo_identificador,
                        tipo,
                        categoria_id,
                        marca,
                        unidad_medida,
                        stock_minimo,
                        MIN(numero_serie) as numero_serie,
                        MIN(nro_licencia) as nro_licencia,
                        COUNT(*) as cantidad_unidades
                    FROM productos 
                    WHERE tipo = 'tangible' 
                    AND codigo_barras IS NOT NULL 
                    AND codigo_barras != ''
                    AND (fecha_vencimiento IS NULL OR fecha_vencimiento > NOW())
                    GROUP BY codigo_barras, nombre, tipo, categoria_id, marca, unidad_medida, stock_minimo
                    ORDER BY nombre
                ");

                // Productos intangibles agrupados por número de licencia
                $intangibles = DB::select("
                    SELECT 
                        MIN(id) as id,
                        nombre,
                        nro_licencia as identificador,
                        'nro_licencia' as tipo_identificador,
                        tipo,
                        categoria_id,
                        marca,
                        unidad_medida,
                        stock_minimo,
                        MIN(numero_serie) as numero_serie,
                        MIN(codigo_barras) as codigo_barras,
                        COUNT(*) as cantidad_unidades
                    FROM productos 
                    WHERE tipo = 'intangible' 
                    AND nro_licencia IS NOT NULL 
                    AND nro_licencia != ''
                    AND (fecha_vencimiento IS NULL OR fecha_vencimiento > NOW())
                    GROUP BY nro_licencia, nombre, tipo, categoria_id, marca, unidad_medida, stock_minimo
                    ORDER BY nombre
                ");

                // Productos agrupados por número de serie (sin código de barras ni licencia)
                $porSerie = DB::select("
                    SELECT 
                        MIN(id) as id,
                        nombre,
                        numero_serie as identificador,
                        'numero_serie' as tipo_identificador,
                        tipo,
                        categoria_id,
                        marca,
                        unidad_medida,
                        stock_minimo,
                        MIN(numero_serie) as numero_serie,
                        MIN(codigo_barras) as codigo_barras,
                        MIN(nro_licencia) as nro_licencia,
                        COUNT(*) as cantidad_unidades
                    FROM productos 
                    WHERE (codigo_barras IS NULL OR codigo_barras = '')
                    AND (nro_licencia IS NULL OR nro_licencia = '')
                    AND numero_serie IS NOT NULL 
                    AND numero_serie != ''
                    AND (fecha_vencimiento IS NULL OR fecha_vencimiento > NOW())
                    GROUP BY numero_serie, nombre, tipo, categoria_id, marca, unidad_medida, stock_minimo
                    ORDER BY nombre
                ");

                // Combinar resultados
                $productos = collect($tangibles)->concat(collect($intangibles))->concat(collect($porSerie));

                // Cargar categorías de forma eficiente
                $categoriaIds = $productos->pluck('categoria_id')->filter()->unique();
                $categorias = Categoria::whereIn('id', $categoriaIds)->get()->keyBy('id');

                // Agregar información de categoría
                $productos = $productos->map(function ($producto) use ($categorias) {
                    $producto->categoria = $categorias->get($producto->categoria_id);

                    return $producto;
                });
            } catch (\Exception $e) {
                Log::error('Error en buscarProductos: '.$e->getMessage());

                return response()->json(['error' => 'Error al cargar productos: '.$e->getMessage()], 500);
            }
        } else {
            // Búsqueda por término
            if (strlen($termino) < 2) {
                return response()->json([]);
            }

            $productos = $query->where(function ($query) use ($termino) {
                $query->where('nombre', 'LIKE', "%{$termino}%")
                    ->orWhere('codigo_barras', 'LIKE', "%{$termino}%")
                    ->orWhere('nro_licencia', 'LIKE', "%{$termino}%")
                    ->orWhere('numero_serie', 'LIKE', "%{$termino}%");
            })
                ->select('id', 'nombre', 'codigo_barras', 'nro_licencia', 'numero_serie', 'tipo', 'categoria_id')
                ->limit(10)
                ->get();
        }

        if ($todos) {
            // Para productos agrupados - respuesta inteligente
            return response()->json($productos->map(function ($producto) {
                return [
                    'id' => $producto->id,
                    'nombre' => $producto->nombre,
                    'codigo_barras' => $producto->tipo_identificador === 'codigo_barras' ? $producto->identificador : null,
                    'nro_licencia' => $producto->tipo_identificador === 'nro_licencia' ? $producto->identificador : null,
                    'numero_serie' => $producto->numero_serie ?? null, // Siempre enviar si existe
                    'tipo' => $producto->tipo,
                    'categoria' => $producto->categoria ? $producto->categoria->nombre : 'Sin categoría',
                    'categoria_id' => $producto->categoria_id,
                    'marca' => $producto->marca ?? '',
                    'unidad_medida' => $producto->unidad_medida ?? '',
                    'stock_minimo' => $producto->stock_minimo ?? 1,
                    'cantidad_unidades' => $producto->cantidad_unidades ?? 1,
                    'identificador' => $producto->identificador,
                    'tipo_identificador' => $producto->tipo_identificador,
                ];
            })->values()->toArray());
        } else {
            // Para búsqueda normal - convertir a array
            return response()->json($productos->map(function ($producto) {
                return [
                    'id' => $producto->id,
                    'nombre' => $producto->nombre,
                    'codigo_barras' => $producto->codigo_barras,
                    'nro_licencia' => $producto->nro_licencia,
                    'numero_serie' => $producto->numero_serie,
                    'tipo' => $producto->tipo,
                    'categoria' => $producto->categoria ? $producto->categoria->nombre : 'Sin categoría',
                ];
            })->values()->toArray());
        }
    }

    /**
     * Búsqueda agrupada por identificador (código de barras / licencia) para Select2 en altas de producto.
     *
     * @return array<int, array<string, mixed>>
     */
    private function buscarIdentificadoresProductosAgrupados(string $termino, ?string $tipoFiltro = null): array
    {
        $termino = trim($termino);

        $query = Producto::query()
            ->selectRaw('
                MIN(id) as id,
                MAX(nombre) as nombre,
                MAX(codigo_barras) as codigo_barras,
                MAX(nro_licencia) as nro_licencia,
                tipo,
                MAX(categoria_id) as categoria_id,
                COUNT(*) as cantidad_unidades
            ')
            ->where(function ($query) {
                $query->whereNull('fecha_vencimiento')
                    ->orWhere('fecha_vencimiento', '>', now());
            });

        if ($termino !== '') {
            $like = '%'.$termino.'%';
            $idMatch = ctype_digit($termino) ? (int) $termino : null;

            $query->where(function ($query) use ($like, $idMatch) {
                $query->where('nombre', 'LIKE', $like)
                    ->orWhere('codigo_barras', 'LIKE', $like)
                    ->orWhere('nro_licencia', 'LIKE', $like)
                    ->orWhere('numero_serie', 'LIKE', $like);

                if ($idMatch !== null) {
                    $query->orWhere('id', $idMatch);
                }
            });
        }

        if ($tipoFiltro === 'tangible') {
            $query->where('tipo', 'tangible')
                ->whereNotNull('codigo_barras')
                ->where('codigo_barras', '!=', '')
                ->groupBy('codigo_barras', 'tipo');
        } elseif ($tipoFiltro === 'intangible') {
            $query->where('tipo', 'intangible')
                ->whereNotNull('nro_licencia')
                ->where('nro_licencia', '!=', '')
                ->groupBy('nro_licencia', 'tipo');
        } else {
            $query->groupBy('codigo_barras', 'nro_licencia', 'tipo');
        }

        $limite = $termino === '' ? 50 : 25;
        $filas = $query->orderBy('nombre')->limit($limite)->get();
        $categoriaIds = $filas->pluck('categoria_id')->filter()->unique();
        $categorias = Categoria::whereIn('id', $categoriaIds)->get()->keyBy('id');

        return $filas->map(function ($fila) use ($categorias, $tipoFiltro) {
            $identificador = $tipoFiltro === 'intangible'
                ? (string) $fila->nro_licencia
                : (string) ($fila->codigo_barras ?: $fila->nro_licencia);

            if ($identificador === '') {
                return null;
            }

            $categoria = $categorias->get($fila->categoria_id);
            $cantidad = (int) $fila->cantidad_unidades;
            $refId = (int) $fila->id;

            return [
                'id' => $identificador,
                'text' => sprintf(
                    '%s · %s · %d uds · ref. ID #%d',
                    $identificador,
                    $fila->nombre,
                    $cantidad,
                    $refId
                ),
                'nombre' => $fila->nombre,
                'identificador' => $identificador,
                'cantidad_unidades' => $cantidad,
                'producto_id' => $refId,
                'categoria' => $categoria?->nombre ?? 'Sin categoría',
                'tipo' => $fila->tipo,
            ];
        })->filter()->values()->all();
    }

    /**
     * Búsqueda de unidades individuales (por ID, nombre, código, licencia o serie) para Select2.
     *
     * @return array<int, array<string, mixed>>
     */
    private function buscarUnidadesProductoIndividuales(string $termino, ?string $tipoFiltro = null): array
    {
        $termino = trim($termino);

        if ($termino === '') {
            return [];
        }

        $query = Producto::query()
            ->with(['categoria:id,nombre'])
            ->where(function ($query) {
                $query->whereNull('fecha_vencimiento')
                    ->orWhere('fecha_vencimiento', '>', now());
            });

        if ($tipoFiltro === 'tangible' || $tipoFiltro === 'intangible') {
            $query->where('tipo', $tipoFiltro);
        }

        $like = '%'.$termino.'%';
        $idMatch = ctype_digit($termino) ? (int) $termino : null;

        $query->where(function ($query) use ($like, $idMatch) {
            $query->where('nombre', 'LIKE', $like)
                ->orWhere('codigo_barras', 'LIKE', $like)
                ->orWhere('nro_licencia', 'LIKE', $like)
                ->orWhere('numero_serie', 'LIKE', $like);

            if ($idMatch !== null) {
                $query->orWhere('id', $idMatch);
            }
        });

        return $query->orderBy('id')
            ->limit(25)
            ->get()
            ->map(function (Producto $producto) {
                $identificador = $producto->codigo_barras
                    ?: $producto->nro_licencia
                    ?: $producto->numero_serie
                    ?: '—';

                return [
                    'id' => $producto->id,
                    'text' => sprintf(
                        '#%d · %s · %s',
                        $producto->id,
                        $identificador,
                        $producto->nombre
                    ),
                    'nombre' => $producto->nombre,
                    'identificador' => $identificador,
                    'numero_serie' => $producto->numero_serie,
                    'categoria' => $producto->categoria?->nombre ?? 'Sin categoría',
                    'tipo' => $producto->tipo,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Mostrar vida útil de productos (encargado de inventario)
     */
    public function vidaUtilProductos(InventarioRevisionService $inventarioRevisionService)
    {
        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        // Verificar que sea encargado de inventario
        if (! $usuario->hasRole('encargado_inventario')) {
            abort(403, 'Solo el encargado de inventario puede ver la vida útil de productos');
        }

        $productosVidaUtil = $inventarioRevisionService->obtenerProductosVidaUtil();

        return view('inventario.productos.vida-util', compact('productosVidaUtil'));
    }

    /**
     * Mostrar productos para revisión (encargado de inventario)
     */
    public function productosParaRevision()
    {
        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        // Verificar que sea encargado de inventario
        if (! $usuario->hasRole('encargado_inventario')) {
            abort(403, 'Solo el encargado de inventario puede revisar productos');
        }

        return redirect()->route('inventario.vida-util');
    }

    /**
     * Procesar decisión de revisión de producto
     */
    public function procesarRevision(Request $request, int $asignacionId, InventarioRevisionService $inventarioRevisionService)
    {
        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        // Verificar que sea encargado de inventario
        if (! $usuario->hasRole('encargado_inventario')) {
            abort(403, 'Solo el encargado de inventario puede procesar revisiones');
        }

        $request->validate([
            'decision' => 'required|in:extender,desechar',
            'observaciones' => 'nullable|string|max:500',
            'dias' => 'required_if:decision,extender|integer|min:1|max:365',
        ]);

        if ($request->decision === 'desechar') {
            return redirect()->route('inventario.vida-util')
                ->with('error', 'Use el botón «Dar de baja» en la tabla para registrar la solicitud de baja.');
        }

        return $inventarioRevisionService->procesarRevision($request, $asignacionId);
    }

    /**
     * Extender fecha de vencimiento de un producto
     */
    public function extenderFecha(Request $request, InventarioRevisionService $inventarioRevisionService)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'meses_extension' => 'required|integer|min:1|max:120',
            'nuevo_valor' => 'required|numeric|min:0',
            'estado_fisico' => 'required|in:bueno,regular,malo',
            'observaciones' => 'nullable|string|max:500',
        ]);

        return $inventarioRevisionService->extenderFecha($request);
    }

    /**
     * Solicitud de baja desde vida útil (encargado de inventario).
     */
    public function solicitarBajaDesdeVidaUtil(
        SolicitarBajaInventarioRequest $request,
        InventarioBajaService $inventarioBajaService
    ): \Illuminate\Http\JsonResponse {
        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        if (! $usuario->hasRole('encargado_inventario')) {
            abort(403, 'Solo el encargado de inventario puede solicitar bajas desde esta pantalla.');
        }

        $data = $request->validated();
        if ($request->hasFile('adjunto_informe')) {
            $data['adjunto_informe'] = $request->file('adjunto_informe');
        }

        try {
            $mensaje = $inventarioBajaService->procesarSolicitudInventario($usuario, $data);
        } catch (\RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json(['success' => true, 'message' => $mensaje]);
    }

    /**
     * Extender fecha de vencimiento masivamente
     */
    public function extenderFechaMasivo(Request $request, InventarioRevisionService $inventarioRevisionService)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:productos,id',
            'nueva_fecha' => 'required|date|after_or_equal:today',
            'estado_fisico' => 'nullable|in:bueno,regular,malo',
            'observaciones' => 'nullable|string|max:500',
        ]);

        return $inventarioRevisionService->extenderFechaMasivo($request);
    }

    /**
     * Baja masiva desde revisión (deshabilitado): usar Solicitudes de baja.
     */
    public function darDeBajaProductoMasivo(Request $request, InventarioRevisionService $inventarioRevisionService)
    {
        return $inventarioRevisionService->respuestaBajaDeshabilitada(true);
    }

    /**
     * Alias para desecharProducto (compatibilidad con rutas)
     */
    public function desecharProducto(Request $request, InventarioRevisionService $inventarioRevisionService)
    {
        return $inventarioRevisionService->respuestaBajaDeshabilitada(false);
    }

    /**
     * Alias para desecharProductoMasivo (compatibilidad con rutas)
     */
    public function desecharProductoMasivo(Request $request, InventarioRevisionService $inventarioRevisionService)
    {
        return $inventarioRevisionService->respuestaBajaDeshabilitada(true);
    }

    /**
     * Revisar asignación y extender fecha de vencimiento
     */
    public function revisarAsignacion(Request $request, int $asignacionId)
    {
        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        // Verificar que sea encargado de inventario
        if (! $usuario->hasRole('encargado_inventario')) {
            abort(403, 'Solo el encargado de inventario puede revisar asignaciones');
        }

        $request->validate([
            'dias' => 'required|integer|min:1|max:365',
            'observaciones' => 'nullable|string|max:500',
        ]);

        $asignacion = ProductoOficina::with(['producto.categoria', 'producto.loteRecepcion'])->findOrFail($asignacionId);

        // Verificar que la asignación esté en estado "para_revision"
        if ($asignacion->estado !== 'para_revision') {
            return redirect()->back()
                ->with('error', 'Esta asignación no está pendiente de revisión');
        }

        if (! $asignacion->producto) {
            return redirect()->back()
                ->with('error', 'No se encontró el producto asociado');
        }

        DB::beginTransaction();
        try {
            $producto = $asignacion->producto;
            $tipoProducto = $producto->tipo ?? 'tangible';

            // Fecha fin efectiva (SII por categoría + adquisición, o ampliación persistida)
            $fechaVencimientoActual = null;
            if ($tipoProducto === 'intangible') {
                $fechaVencimientoActual = $producto->fecha_vencimiento_licencia
                    ? \Carbon\Carbon::parse($producto->fecha_vencimiento_licencia)
                    : null;
            } else {
                $fechaVencimientoActual = $producto->fechaFinVidaUtilReporte();
            }

            if (! $fechaVencimientoActual) {
                return redirect()->back()
                    ->with('error', 'El producto no tiene fecha de vencimiento configurada');
            }

            // Extender la fecha de vencimiento
            $nuevaFecha = $fechaVencimientoActual->copy()->addDays($request->dias);

            // Actualizar la fecha de vencimiento del producto según su tipo
            if ($tipoProducto === 'intangible') {
                $producto->update(['fecha_vencimiento_licencia' => $nuevaFecha]);
            } else {
                $producto->update(['fecha_vencimiento' => $nuevaFecha]);
            }

            // Actualizar el estado de la asignación a "activa"
            $asignacion->update(['estado' => 'activa']);

            // Agregar observaciones
            $observacion = "[REVISIÓN ASIGNACIÓN] Fecha de vencimiento extendida {$request->dias} días hasta {$nuevaFecha->format('d/m/Y')}. Revisado por: {$usuario->name}. Motivo: ".($request->observaciones ?? 'Sin observaciones');

            $asignacion->update([
                'observaciones' => ($asignacion->observaciones ? $asignacion->observaciones."\n" : '').$observacion,
            ]);

            // También agregar observación al producto
            $producto->update([
                'observaciones' => ($producto->observaciones ? $producto->observaciones."\n" : '').$observacion,
            ]);

            DB::commit();

            return redirect()->back()
                ->with('success', "Fecha de vencimiento extendida {$request->dias} días exitosamente. La asignación ahora está activa.");

        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->back()
                ->with('error', 'Error al procesar la revisión: '.$e->getMessage());
        }
    }

    /**
     * Vista para gestionar solicitudes de baja (encargado de inventario)
     */
    public function gestionarSolicitudesBaja(InventarioBajaService $inventarioBajaService)
    {
        $solicitudes = $inventarioBajaService->listadoTrazabilidadInventario(25);

        return view('inventario.solicitudes-baja.index', compact('solicitudes'));
    }

    /**
     * Redirección: el historial se unificó en la vista de trazabilidad.
     */
    public function historialSolicitudesBaja(): \Illuminate\Http\RedirectResponse
    {
        return redirect()->route('inventario.solicitudes-baja.index');
    }

    /**
     * Aprobar solicitud de baja
     */
    public function aprobarSolicitudBaja(Request $request, int $id, InventarioBajaService $inventarioBajaService)
    {
        $request->validate([
            'observaciones_encargado' => 'nullable|string|max:500',
        ]);

        try {
            $inventarioBajaService->aprobarInventario(Auth::user(), $id, $request->observaciones_encargado);

            return redirect()->route('inventario.solicitudes-baja.index')
                ->with('success', 'Registro completado. El patrimonio quedó alineado con la solicitud (flujo residual de inventario).');
        } catch (\RuntimeException $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Rechazar solicitud de baja
     */
    public function rechazarSolicitudBaja(int $id): \Illuminate\Http\RedirectResponse
    {
        return redirect()->route('inventario.solicitudes-baja.index')
            ->with(
                'error',
                'El encargado de inventario no rechaza tramitaciones. Mientras esté pendiente, el rechazo corresponde a Dirección de Finanzas o a Control interno.'
            );
    }

    // ============================================
    // GESTIÓN DE DONACIONES
    // ============================================

    /**
     * Listado de donaciones
     */
    public function indexDonaciones(InventarioDonacionService $inventarioDonacionService)
    {
        $donaciones = $inventarioDonacionService->listarDonaciones();

        return view('inventario.donaciones.index', compact('donaciones'));
    }

    /**
     * Formulario para crear donación
     */
    public function createDonacion(InventarioDonacionService $inventarioDonacionService)
    {
        $productos = $inventarioDonacionService->productosDisponiblesParaCrear();

        return view('inventario.donaciones.create', compact('productos'));
    }

    /**
     * Guardar nueva donación
     */
    public function storeDonacion(Request $request, InventarioDonacionService $inventarioDonacionService)
    {
        $data = $request->validate([
            'institucion_destino' => 'required|string|max:255',
            'rut_institucion' => 'nullable|string|max:20',
            'contacto_nombre' => 'nullable|string|max:255',
            'contacto_telefono' => 'nullable|string|max:20',
            'contacto_email' => 'nullable|email|max:255',
            'motivo_donacion' => 'nullable|string',
            'fecha_donacion' => 'required|date',
            'observaciones' => 'nullable|string',
            'productos' => 'required|array|min:1',
            'productos.*.id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
            'productos.*.observaciones' => 'nullable|string',
        ]);

        try {
            $donacion = $inventarioDonacionService->crearDonacion($data);

            return redirect()->route('inventario.donaciones.show', $donacion)
                ->with('success', 'Donación registrada exitosamente.');
        } catch (\Exception $e) {
            Log::error('Error al crear donación', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()
                ->with('error', 'Error al registrar la donación: '.$e->getMessage())
                ->withInput();
        }
    }

    /**
     * Ver detalle de donación
     */
    public function showDonacion(Donacion $donacion)
    {
        $donacion->load(['usuario', 'usuarioEntrega', 'productos.categoria']);

        return view('inventario.donaciones.show', compact('donacion'));
    }

    /**
     * Formulario para editar donación
     */
    public function editDonacion(Donacion $donacion, InventarioDonacionService $inventarioDonacionService)
    {
        if ($donacion->estado !== 'pendiente') {
            return redirect()->route('inventario.donaciones.show', $donacion)
                ->with('error', 'Solo se pueden editar donaciones pendientes.');
        }

        $productos = $inventarioDonacionService->productosDisponiblesParaEditar($donacion);

        return view('inventario.donaciones.edit', compact('donacion', 'productos'));
    }

    /**
     * Actualizar donación
     */
    public function updateDonacion(Request $request, Donacion $donacion, InventarioDonacionService $inventarioDonacionService)
    {
        if ($donacion->estado !== 'pendiente') {
            return redirect()->route('inventario.donaciones.show', $donacion)
                ->with('error', 'Solo se pueden editar donaciones pendientes.');
        }

        $data = $request->validate([
            'institucion_destino' => 'required|string|max:255',
            'rut_institucion' => 'nullable|string|max:20',
            'contacto_nombre' => 'nullable|string|max:255',
            'contacto_telefono' => 'nullable|string|max:20',
            'contacto_email' => 'nullable|email|max:255',
            'motivo_donacion' => 'nullable|string',
            'fecha_donacion' => 'required|date',
            'observaciones' => 'nullable|string',
            'productos' => 'required|array|min:1',
            'productos.*.id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|integer|min:1',
            'productos.*.observaciones' => 'nullable|string',
        ]);

        try {
            $inventarioDonacionService->actualizarDonacion($donacion, $data);

            return redirect()->route('inventario.donaciones.show', $donacion)
                ->with('success', 'Donación actualizada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al actualizar la donación: '.$e->getMessage())
                ->withInput();
        }
    }

    /**
     * Eliminar donación
     */
    public function destroyDonacion(Donacion $donacion, InventarioDonacionService $inventarioDonacionService)
    {
        if ($donacion->estado === 'entregada') {
            return redirect()->back()
                ->with('error', 'No se pueden eliminar donaciones ya entregadas.');
        }

        try {
            $inventarioDonacionService->eliminarDonacion($donacion);

            return redirect()->route('inventario.donaciones.index')
                ->with('success', 'Donación eliminada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al eliminar la donación: '.$e->getMessage());
        }
    }

    /**
     * Marcar donación como entregada
     */
    public function entregarDonacion(Donacion $donacion, InventarioDonacionService $inventarioDonacionService)
    {
        try {
            $inventarioDonacionService->marcarEntregada($donacion);

            return redirect()->route('inventario.donaciones.show', $donacion)
                ->with('success', 'Donación marcada como entregada exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al marcar la donación como entregada: '.$e->getMessage());
        }
    }

    /**
     * Generar acta PDF de donación
     */
    public function generarActaPDF(Donacion $donacion)
    {
        $donacion->load(['usuario', 'usuarioEntrega', 'productos.categoria']);

        $pdf = PDF::loadView('inventario.donaciones.acta-pdf', compact('donacion'));

        return $pdf->download('Acta_Donacion_'.$donacion->numero_donacion.'.pdf');
    }

    // ============================================
    // GESTIÓN DE REMATES
    // ============================================

    public function indexRemates(InventarioRemateService $inventarioRemateService): View
    {
        $remates = $inventarioRemateService->listarRemates();

        return view('inventario.remates.index', compact('remates'));
    }

    public function createRemate(InventarioRemateService $inventarioRemateService): View
    {
        $productos = $inventarioRemateService->productosDisponiblesParaCrear();

        return view('inventario.remates.create', compact('productos'));
    }

    public function storeRemate(StoreRemateRequest $request, InventarioRemateService $inventarioRemateService): RedirectResponse
    {
        try {
            $remate = $inventarioRemateService->crearRemate($request->validated());

            return redirect()->route('inventario.remates.show', $remate)
                ->with('success', 'Remate registrado exitosamente.');
        } catch (\Exception $e) {
            Log::error('Error al crear remate', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()
                ->with('error', 'Error al registrar el remate: '.$e->getMessage())
                ->withInput();
        }
    }

    public function showRemate(Remate $remate): View
    {
        $remate->load(['usuario', 'usuarioFinaliza', 'productos.categoria', 'productos.decretos']);

        return view('inventario.remates.show', compact('remate'));
    }

    public function updateRemate(UpdateRemateRequest $request, Remate $remate, InventarioRemateService $inventarioRemateService): RedirectResponse
    {
        if ($remate->estado !== 'pendiente') {
            return redirect()->route('inventario.remates.show', $remate)
                ->with('error', 'Solo se pueden editar remates pendientes.');
        }

        try {
            $inventarioRemateService->actualizarRemate($remate, $request->validated());

            return redirect()->route('inventario.remates.show', $remate)
                ->with('success', 'Remate actualizado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al actualizar el remate: '.$e->getMessage())
                ->withInput();
        }
    }

    public function destroyRemate(Remate $remate, InventarioRemateService $inventarioRemateService): RedirectResponse
    {
        try {
            $inventarioRemateService->eliminarRemate($remate);

            return redirect()->route('inventario.remates.index')
                ->with('success', 'Remate eliminado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al eliminar el remate: '.$e->getMessage());
        }
    }

    public function finalizarRemate(Remate $remate, InventarioRemateService $inventarioRemateService): RedirectResponse
    {
        try {
            $inventarioRemateService->marcarFinalizado($remate);

            return redirect()->route('inventario.remates.show', $remate)
                ->with('success', 'Remate finalizado. Los productos quedaron con estado rematado.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al finalizar el remate: '.$e->getMessage());
        }
    }

    private function obtenerReferer(?Request $request = null): string
    {
        $request = $request ?? request();

        return (string) $request->headers->get('referer', '');
    }

    private function resolverUrlRetornoEdicion(Request $request, Producto $producto): string
    {
        $retorno = $request->query('retorno');
        if (is_string($retorno) && $retorno !== '') {
            $decodificado = urldecode($retorno);
            if ($this->esUrlRetornoInventarioValida($decodificado) && ! $this->esUrlFormularioEdicionProducto($decodificado)) {
                return $decodificado;
            }
        }

        $referer = $this->obtenerReferer($request);
        if ($referer !== '' && $this->esUrlRetornoInventarioValida($referer) && ! $this->esUrlFormularioEdicionProducto($referer)) {
            return $referer;
        }

        return route('inventario.productos.show-individual', $producto);
    }

    private function esUrlRetornoInventarioValida(string $url): bool
    {
        $url = trim($url);
        if ($url === '') {
            return false;
        }

        if (str_starts_with($url, '/')) {
            return str_contains($url, '/inventario/');
        }

        $hostApp = parse_url((string) config('app.url'), PHP_URL_HOST);
        $hostUrl = parse_url($url, PHP_URL_HOST);

        return $hostApp !== null
            && $hostUrl === $hostApp
            && str_contains($url, '/inventario/');
    }

    private function esUrlFormularioEdicionProducto(string $url): bool
    {
        return str_contains($url, '/edit')
            || str_contains($url, '/update');
    }

    private function eliminarProductoConDependencias(Producto $producto, bool $eliminarAsignaciones): void
    {
        if ($eliminarAsignaciones) {
            ProductoOficina::query()->where('producto_id', $producto->id)->delete();
        }

        HistorialCompra::query()->where('producto_id', $producto->id)->delete();
        $producto->delete();
    }

    private function vieneDelCatalogo(?Request $request = null): bool
    {
        $request = $request ?? request();

        if ($request->boolean('from_catalogo')) {
            return true;
        }

        return str_contains($this->obtenerReferer($request), '/inventario/productos/catalogo');
    }
}
