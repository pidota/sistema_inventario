<?php

namespace App\Http\Controllers;

use App\Services\InventarioBajaService;
use App\Services\InventarioDashboardDirectorService;
use App\Services\InventarioDirectorService;
use App\Services\InventarioQrService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DirectorController extends Controller
{
    public function dashboardDirector(InventarioDashboardDirectorService $inventarioDashboardDirectorService)
    {
        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        if (! $usuario->hasRole('director')) {
            abort(403, 'Solo los directores pueden acceder a este dashboard');
        }

        try {
            $datos = $inventarioDashboardDirectorService->obtenerDatos($usuario);
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        $asignacionesDepartamento = $datos['asignacionesDepartamento'];
        $usuariosDepartamento = $datos['usuariosDepartamento'];
        $valorInventarioDepartamento = $datos['valorInventarioDepartamento'];
        $productosRecientes = $datos['productosRecientes'];
        $oficinasEnDepartamento = $datos['oficinasEnDepartamento'];
        $esEncargadoOficina = $datos['esEncargadoOficina'];
        $productosOficina = $datos['productosOficina'];
        $productosVencidos = $datos['productosVencidos'];
        $productosPorVencer = $datos['productosPorVencer'];

        return view('director.dashboard', compact(
            'asignacionesDepartamento',
            'usuariosDepartamento',
            'valorInventarioDepartamento',
            'productosRecientes',
            'oficinasEnDepartamento',
            'esEncargadoOficina',
            'productosOficina',
            'productosVencidos',
            'productosPorVencer'
        ));
    }

    public function solicitarBajaProductosDirector(InventarioBajaService $inventarioBajaService)
    {
        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        if (! $usuario->hasRole('director')) {
            abort(403, 'Solo los directores pueden acceder a esta funcionalidad');
        }

        try {
            $datos = $inventarioBajaService->obtenerDatosSolicitudDirector($usuario);
            $productosAsignados = $datos['productosAsignados'];
            $solicitudesHistorial = $datos['solicitudesHistorial'];
        } catch (\RuntimeException $e) {
            abort(403, $e->getMessage());
        }

        return view('director.productos.solicitar-baja', compact('productosAsignados', 'solicitudesHistorial'));
    }

    public function procesarSolicitudBajaDirector(Request $request, InventarioBajaService $inventarioBajaService)
    {
        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        if (! $usuario->hasRole('director')) {
            abort(403, 'Solo los directores pueden acceder a esta funcionalidad');
        }

        $data = $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'oficina_id' => 'required|exists:oficinas,id',
            'motivo_solicitud' => 'required|string|max:500',
            'fecha_solicitud' => 'required|date|before_or_equal:today',
            'adjunto_informe' => 'nullable|file|max:5120|mimes:pdf,doc,docx,png,jpg,jpeg,xls,xlsx',
        ]);

        try {
            $mensaje = $inventarioBajaService->procesarSolicitudDirector($usuario, $data);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('director.productos.solicitar-baja', ['tab' => 'historial'])
            ->with('success', $mensaje);
    }

    public function gestionarSolicitudesBajaDirector(): RedirectResponse
    {
        /** @var \App\Models\User $director */
        $director = Auth::user();

        if (! $director->hasRole('director')) {
            abort(403, 'Solo los directores pueden acceder a esta funcionalidad');
        }

        return redirect()
            ->route('director.dashboard')
            ->with(
                'info',
                'La aprobación de bajas la realizan Dirección de Finanzas y Control interno. Como director usted puede solicitar la baja como encargado de oficina; no debe aprobar este trámite por departamento.'
            );
    }

    public function aprobarSolicitudBajaDirector(Request $request, int $id): RedirectResponse
    {
        /** @var \App\Models\User $director */
        $director = Auth::user();

        if (! $director->hasRole('director')) {
            abort(403, 'Solo los directores pueden usar esta acción.');
        }

        return redirect()
            ->route('director.dashboard')
            ->with(
                'info',
                'Esta etapa fue reemplazada: las bajas se autorizan en Finanzas y Control interno antes del registro en inventario.'
            );
    }

    public function rechazarSolicitudBajaDirector(Request $request, int $id): RedirectResponse
    {
        /** @var \App\Models\User $director */
        $director = Auth::user();

        if (! $director->hasRole('director')) {
            abort(403, 'Solo los directores pueden usar esta acción.');
        }

        return redirect()
            ->route('director.dashboard')
            ->with(
                'info',
                'Las bajas se rechazan en Dirección de Finanzas o en Control interno según corresponda; no desde la vista de dirección por departamento.'
            );
    }

    public function productosOficinaDirector(InventarioDirectorService $inventarioDirectorService)
    {
        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        if (! $usuario->hasRole('director')) {
            abort(403, 'Solo los directores pueden acceder a esta funcionalidad');
        }

        try {
            $productosPorOficina = $inventarioDirectorService->productosPorOficinaEncargada($usuario);
        } catch (\RuntimeException $e) {
            abort(403, $e->getMessage());
        }

        return view('director.productos.productos-oficina', compact('productosPorOficina'));
    }

    public function generarQrOficinaDirector(InventarioDirectorService $inventarioDirectorService)
    {
        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        if (! $usuario->hasRole('director')) {
            abort(403, 'Solo los directores pueden acceder a esta funcionalidad');
        }

        try {
            $oficinasEncargadas = $inventarioDirectorService->oficinasEncargadas($usuario);
        } catch (\RuntimeException $e) {
            abort(403, $e->getMessage());
        }

        return view('director.qr.generar-qr-oficina', compact('oficinasEncargadas'));
    }

    public function procesarGenerarQrOficinaDirector(Request $request, InventarioQrService $inventarioQrService)
    {
        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        if (! $usuario->hasRole('director')) {
            abort(403, 'Solo los directores pueden acceder a esta funcionalidad');
        }

        $request->validate([
            'oficina_id' => 'required|exists:oficinas,id',
        ]);

        try {
            $inventarioQrService->generarQrOficinaDirector($usuario, (int) $request->oficina_id);

            return redirect()->route('director.qr.generar-qr-oficina')
                ->with('success', 'Código QR de la oficina generado exitosamente.');
        } catch (\RuntimeException $e) {
            $mensaje = $e->getMessage();
            if ($mensaje === 'No eres encargado de esta oficina') {
                abort(403, $mensaje);
            }

            return back()->with('error', $mensaje);
        }
    }

    public function mostrarImprimibleQrOficinaDirector(int $oficinaId, InventarioQrService $inventarioQrService)
    {
        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        if (! $usuario->hasRole('director')) {
            abort(403, 'Solo los directores pueden acceder a esta funcionalidad');
        }

        try {
            $resultado = $inventarioQrService->obtenerQrOficinaImprimible($usuario, $oficinaId, true);

            return view('director.qr.imprimir-qr-oficina', [
                'oficina' => $resultado['oficina'],
                'qrOficina' => $resultado['qrOficina'],
            ]);
        } catch (\RuntimeException $e) {
            $mensaje = $e->getMessage();
            if ($mensaje === 'No tienes permisos para descargar el QR de esta oficina.') {
                abort(403, 'Solo el encargado de esta oficina puede acceder a esta funcionalidad');
            }

            abort(404, $mensaje);
        }
    }

    public function alertasNavbarDirector(): JsonResponse
    {
        /** @var \App\Models\User $director */
        $director = Auth::user();

        if (! $director->hasRole('director')) {
            abort(403, 'Solo los directores pueden consultar estas alertas.');
        }

        return response()->json([
            'solicitudes_baja' => [
                'count' => 0,
                'url' => route('director.dashboard'),
                'titulo' => 'Flujo de solicitudes de baja',
                'mensaje' => ! $director->departamento_id
                    ? 'Sin departamento asignado. La revisión formal la realizan Dirección de Finanzas y Control interno.'
                    : 'La aprobación de bajas no corresponde a la dirección de departamento. El circuito es: Finanzas → Control interno → registro en inventario.',
            ],
            'total' => 0,
        ]);
    }
}
