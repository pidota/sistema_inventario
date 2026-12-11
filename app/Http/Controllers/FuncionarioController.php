<?php

namespace App\Http\Controllers;

use App\Services\InventarioBajaService;
use App\Services\InventarioDashboardFuncionarioService;
use App\Services\InventarioOficinaService;
use App\Services\InventarioQrService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FuncionarioController extends Controller
{
    public function dashboardFuncionario(InventarioDashboardFuncionarioService $inventarioDashboardFuncionarioService)
    {
        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        if (! $usuario->hasRole('funcionario')) {
            abort(403, 'Solo los funcionarios pueden acceder a este dashboard');
        }

        $datos = $inventarioDashboardFuncionarioService->obtenerDatosDashboard($usuario);

        return view('funcionario.dashboard', $datos);
    }

    public function productosOficinaFuncionario(Request $request, InventarioDashboardFuncionarioService $inventarioDashboardFuncionarioService)
    {
        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        if (! $usuario->hasRole('funcionario')) {
            abort(403, 'Solo los funcionarios pueden ver el inventario de oficina');
        }

        $datos = $inventarioDashboardFuncionarioService->obtenerMisProductos($usuario, $request->only(['search', 'estado', 'categoria_id']));

        return view('funcionario.productos.productos-de-oficina', [
            'productos' => $datos['productos'],
            'categorias' => $datos['categorias'],
            'oficina' => $datos['oficina'],
            'stats' => $datos['stats'],
        ]);
    }

    public function generarQR(Request $request, InventarioQrService $inventarioQrService)
    {
        /** @var \App\Models\User $usuario */
        $usuario = Auth::user();

        if (! $usuario->hasRole('funcionario')) {
            abort(403, 'Solo los funcionarios pueden generar códigos QR');
        }

        if (! $usuario->oficina_id) {
            $oficinasEncargadas = $inventarioQrService->obtenerOficinasEncargadas($usuario);
            if ($oficinasEncargadas->isNotEmpty()) {
                return redirect()
                    ->route('funcionario.qr.generar-qr-oficina')
                    ->with('info', 'Selecciona la oficina de la cual deseas generar el código QR.');
            }

            return redirect()
                ->route('funcionario.dashboard')
                ->with('error', 'No tienes una oficina asignada. Contacta al administrador.');
        }

        try {
            $vistaQr = $inventarioQrService->vistaQrOficinaDelUsuario($usuario, $request->boolean('regenerar'));
        } catch (\RuntimeException $e) {
            return redirect()
                ->route('funcionario.productos.productos-oficina')
                ->with('error', $e->getMessage());
        }

        if ($request->boolean('regenerar')) {
            return redirect()
                ->route('funcionario.qr.generar')
                ->with('success', 'Código QR de la oficina actualizado correctamente.');
        }

        return view('funcionario.qr.generar', $vistaQr);
    }

    public function inventarioOficinasEncargado(Request $request, InventarioOficinaService $inventarioOficinaService)
    {
        $usuario = Auth::user();
        try {
            $oficinaId = $request->filled('oficina_id') ? $request->integer('oficina_id') : null;
            $datos = $inventarioOficinaService->obtenerVistaProductosOficina($usuario, $oficinaId);
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        $productosOficina = $datos['productosOficina'];
        $oficinaSeleccionada = $datos['oficinaSeleccionada'];
        $oficinasEncargadas = $datos['oficinasEncargadas'];
        $usuariosOficina = $datos['usuariosOficina'];
        $stats = $datos['stats'];

        return view('funcionario.productos.productos-oficina', compact(
            'productosOficina',
            'oficinaSeleccionada',
            'oficinasEncargadas',
            'usuariosOficina',
            'stats'
        ));
    }

    public function darDeBajaProductos(InventarioBajaService $inventarioBajaService)
    {
        $user = Auth::user();
        try {
            $datos = $inventarioBajaService->obtenerDatosSolicitudFuncionario($user);
            $productosAsignados = $datos['productosAsignados'];
            $solicitudesHistorial = $datos['solicitudesHistorial'];
        } catch (\RuntimeException $e) {
            abort(403, $e->getMessage());
        }

        return view('funcionario.productos.dar-de-baja', compact('productosAsignados', 'solicitudesHistorial'));
    }

    public function procesarDarDeBaja(Request $request, InventarioBajaService $inventarioBajaService)
    {
        $data = $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'oficina_id' => 'required|exists:oficinas,id',
            'motivo' => 'required|string|max:500',
            'fecha_baja' => 'required|date|before_or_equal:today',
        ]);

        try {
            $user = Auth::user();
            $inventarioBajaService->procesarSolicitudFuncionario($user, $data);

            return redirect()->route('funcionario.productos.dar-de-baja', ['tab' => 'historial'])
                ->with('success', 'Solicitud de baja enviada correctamente. Primero será revisada por Dirección de Finanzas y luego por Control interno antes del registro en inventario.');
        } catch (\RuntimeException $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    public function generarQrOficina(InventarioQrService $inventarioQrService)
    {
        $usuario = Auth::user();
        $oficinasEncargadas = $inventarioQrService->obtenerOficinasEncargadas($usuario);

        if ($oficinasEncargadas->isEmpty()) {
            return redirect()->back()->with('error', 'No eres encargado de ninguna oficina.');
        }

        foreach ($oficinasEncargadas as $oficinaEncargada) {
            $inventarioQrService->sincronizarEstadoQrOficina((int) $oficinaEncargada->id, (int) $usuario->id);
        }

        $oficinasEncargadas = $inventarioQrService->obtenerOficinasEncargadas($usuario);

        return view('funcionario.qr.generar-qr-oficina', compact('oficinasEncargadas'));
    }

    public function procesarGenerarQrOficina(Request $request, InventarioQrService $inventarioQrService)
    {
        $request->validate([
            'oficina_id' => 'required|exists:oficinas,id',
        ]);

        $usuario = Auth::user();

        try {
            $qrOficina = $inventarioQrService->generarQrOficinaFuncionario($usuario, (int) $request->oficina_id);

            return redirect()->route('funcionario.qr.generar-qr-oficina')
                ->with('success', 'Código QR de la oficina generado exitosamente.')
                ->with('qr_generado', $qrOficina->id);
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function mostrarImprimibleQrOficina(int $oficinaId, InventarioQrService $inventarioQrService)
    {
        $usuario = Auth::user();

        try {
            $resultado = $inventarioQrService->obtenerQrOficinaImprimible($usuario, $oficinaId);

            $volverRuta = $usuario->oficina_id
                ? route('funcionario.qr.generar')
                : route('funcionario.qr.generar-qr-oficina');

            return view('funcionario.qr.imprimir-qr-oficina', [
                'oficina' => $resultado['oficina'],
                'qrOficina' => $resultado['qrOficina'],
                'volverRuta' => $volverRuta,
            ]);
        } catch (\RuntimeException $e) {
            if ($e->getMessage() === 'No tienes permisos para descargar el QR de esta oficina.') {
                abort(403, $e->getMessage());
            }

            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
