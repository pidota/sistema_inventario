<?php

namespace App\Http\Controllers;

use App\Actions\Inventario\CrearOrdenCompraAction;
use App\Actions\Inventario\VincularSolicitudesAdquisicionAOrdenAction;
use App\Http\Requests\Inventario\StoreOrdenCompraPortalRequest;
use App\Models\OrdenCompra;
use App\Models\Proveedor;
use App\Models\SolicitudAdquisicion;
use App\Models\User;
use App\Support\DestinoCompraSolicitud;
use App\Support\OrdenCompraOrigen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class OrdenCompraPortalController extends Controller
{
    public function index(Request $request): View
    {
        $portal = $this->portalActual();
        $this->authorize('viewAny', OrdenCompra::class);

        $usuario = $request->user();
        if (! $usuario instanceof User) {
            abort(403);
        }

        $query = OrdenCompra::with(['proveedor', 'usuario'])
            ->where('usuario_id', $usuario->id)
            ->where('origen_creador', $portal);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('numero_orden', 'like', "%{$search}%")
                    ->orWhereHas('proveedor', fn ($sub) => $sub->where('razon_social', 'like', "%{$search}%"));
            });
        }

        $ordenes = $query->orderByDesc('fecha_orden')->paginate(15)->withQueryString();

        return view('ordenes-compra-portal.index', [
            'ordenes' => $ordenes,
            'portal' => $portal,
            'portalConfig' => $this->configPortal($portal),
        ]);
    }

    public function create(): View
    {
        $portal = $this->portalActual();
        $this->authorize('create', OrdenCompra::class);
        $destino = DestinoCompraSolicitud::desdeOrigenCreador($portal);

        $solicitudesDisponibles = SolicitudAdquisicion::query()
            ->with(['usuarioSolicitante', 'oficina', 'departamento'])
            ->enAdquisiciones()
            ->paraDestinoCompra($destino)
            ->sinOrdenCompra()
            ->orderByDesc('fecha_envio_adquisiciones')
            ->get();

        return view('ordenes-compra-portal.create', [
            'proveedores' => Proveedor::orderBy('razon_social')->get(),
            'portal' => $portal,
            'portalConfig' => $this->configPortal($portal),
            'solicitudesDisponibles' => $solicitudesDisponibles,
        ]);
    }

    public function store(
        StoreOrdenCompraPortalRequest $request,
        CrearOrdenCompraAction $crearOrdenCompra,
        VincularSolicitudesAdquisicionAOrdenAction $vincularSolicitudes,
    ): RedirectResponse {
        $portal = $this->portalActual();
        $this->authorize('create', OrdenCompra::class);

        try {
            $orden = DB::transaction(function () use ($request, $crearOrdenCompra, $vincularSolicitudes, $portal) {
                $orden = $crearOrdenCompra->execute(
                    [
                        'numero_orden' => $request->validated('numero_orden'),
                        'proveedor_id' => (int) $request->validated('proveedor_id'),
                        'fecha_orden' => $request->validated('fecha_orden'),
                        'fuente_financiamiento' => $request->validated('fuente_financiamiento'),
                        'numero_factura' => $request->validated('numero_factura'),
                        'origen_creador' => $portal,
                    ],
                    $request->file('documento_factura'),
                    $request->file('documento_boleta'),
                );

                $vincularSolicitudes->executeParaOrigen($orden, $request->solicitudIds());

                return $orden;
            });

            $msg = 'Orden de compra registrada correctamente.';
            if ($orden->loteRecepcion) {
                $msg .= ' Se generó el lote de recepción '.$orden->loteRecepcion->codigo.'.';
            }
            if ($request->solicitudIds() !== []) {
                $msg .= ' Se vinculó con '.count($request->solicitudIds()).' solicitud(es) de producto.';
            }

            return redirect()
                ->route($this->configPortal($portal)['routePrefix'].'.ordenes-compra.show', $orden)
                ->with('success', $msg);
        } catch (\Throwable $e) {
            Log::error('Error al crear orden desde portal', [
                'portal' => $portal,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->with('error', 'No se pudo crear la orden: '.$e->getMessage())
                ->withInput();
        }
    }

    public function show(OrdenCompra $orden): View
    {
        $portal = $this->portalActual();
        $this->authorize('view', $orden);

        $orden->load([
            'proveedor',
            'usuario',
            'productos.categoria',
            'anexos.usuario',
            'loteRecepcion',
            'solicitudesAdquisicion.usuarioSolicitante',
            'solicitudesAdquisicion.oficina',
        ]);

        return view('ordenes-compra-portal.show', [
            'orden' => $orden,
            'portal' => $portal,
            'portalConfig' => $this->configPortal($portal),
            'soloLectura' => true,
        ]);
    }

    private function portalActual(): string
    {
        $name = (string) request()->route()?->getName();

        if (str_starts_with($name, 'adquisiciones-finanzas.')) {
            return OrdenCompraOrigen::ADQUISICIONES_FINANZAS;
        }

        if (str_starts_with($name, 'adquisiciones.')) {
            return OrdenCompraOrigen::ADQUISICIONES;
        }

        abort(404);
    }

    /**
     * @return array{titulo: string, subtitulo: string, routePrefix: string, proveedorStoreRoute: string}
     */
    private function configPortal(string $portal): array
    {
        return match ($portal) {
            OrdenCompraOrigen::ADQUISICIONES => [
                'titulo' => 'Adquisiciones',
                'subtitulo' => 'Órdenes de compra y documentación',
                'routePrefix' => 'adquisiciones',
                'proveedorStoreRoute' => 'adquisiciones.proveedores.store',
            ],
            OrdenCompraOrigen::ADQUISICIONES_FINANZAS => [
                'titulo' => 'Adquisiciones Finanzas',
                'subtitulo' => 'Órdenes de compra y documentación',
                'routePrefix' => 'adquisiciones-finanzas',
                'proveedorStoreRoute' => 'adquisiciones-finanzas.proveedores.store',
            ],
            default => abort(404),
        };
    }
}
