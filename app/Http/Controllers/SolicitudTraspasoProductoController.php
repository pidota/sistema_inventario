<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Inventario\AprobarSolicitudTraspasoEncargadoOrigenAction;
use App\Actions\Inventario\AprobarSolicitudTraspasoProductoAction;
use App\Actions\Inventario\CrearSolicitudTraspasoProductoAction;
use App\Actions\Inventario\MarcarTraspasoFisicoRealizadoAction;
use App\Actions\Inventario\RechazarSolicitudTraspasoEncargadoOrigenAction;
use App\Actions\Inventario\RechazarSolicitudTraspasoProductoAction;
use App\Http\Requests\AprobarSolicitudTraspasoEncargadoOrigenRequest;
use App\Http\Requests\AprobarSolicitudTraspasoProductoRequest;
use App\Http\Requests\RechazarSolicitudTraspasoEncargadoOrigenRequest;
use App\Http\Requests\RechazarSolicitudTraspasoProductoRequest;
use App\Http\Requests\StoreSolicitudTraspasoProductoRequest;
use App\Models\Oficina;
use App\Models\ProductoOficina;
use App\Models\SolicitudTraspasoProducto;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use RuntimeException;

class SolicitudTraspasoProductoController extends Controller
{
    public function createFuncionario(): View
    {
        return $this->renderFormulario('funcionario.traspaso.solicitar');
    }

    public function createDirector(): View
    {
        return $this->renderFormulario('director.traspaso.solicitar');
    }

    public function misSolicitudesFuncionario(): View
    {
        return $this->renderMisSolicitudes('funcionario.traspaso.mis-solicitudes');
    }

    public function misSolicitudesDirector(): View
    {
        return $this->renderMisSolicitudes('director.traspaso.mis-solicitudes');
    }

    public function indexRevisionEncargadoFuncionario(): View
    {
        return $this->renderRevisionEncargadoOrigen('funcionario.traspaso.revision', 'funcionario');
    }

    public function indexRevisionEncargadoDirector(): View
    {
        return $this->renderRevisionEncargadoOrigen('director.traspaso.revision', 'director');
    }

    public function store(StoreSolicitudTraspasoProductoRequest $request, CrearSolicitudTraspasoProductoAction $action): RedirectResponse
    {
        /** @var User $origen */
        $origen = Auth::user();

        try {
            $solicitud = $action->execute(
                $origen,
                (int) $request->validated('producto_oficina_id'),
                (int) $request->validated('oficina_destino_id'),
                $request->validated('motivo'),
            );
        } catch (RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        $rutaMisSolicitudes = $request->routeIs('director.traspaso-productos.store')
            ? 'director.traspaso-productos.mis-solicitudes'
            : 'funcionario.traspaso-productos.mis-solicitudes';

        $mensaje = 'Solicitud enviada. Queda pendiente de autorización del administrador municipal.';

        return redirect()->route($rutaMisSolicitudes)->with('success', $mensaje);
    }

    public function aprobarEncargadoOrigen(
        SolicitudTraspasoProducto $solicitud_traspaso_producto,
        AprobarSolicitudTraspasoEncargadoOrigenRequest $request,
        AprobarSolicitudTraspasoEncargadoOrigenAction $action,
    ): RedirectResponse {
        /** @var User $encargado */
        $encargado = Auth::user();

        try {
            $action->execute(
                $solicitud_traspaso_producto,
                $encargado,
                $request->validated('comentario_revision_encargado'),
            );
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Solicitud enviada a administración municipal para autorización final.');
    }

    public function rechazarEncargadoOrigen(
        SolicitudTraspasoProducto $solicitud_traspaso_producto,
        RechazarSolicitudTraspasoEncargadoOrigenRequest $request,
        RechazarSolicitudTraspasoEncargadoOrigenAction $action,
    ): RedirectResponse {
        /** @var User $encargado */
        $encargado = Auth::user();

        try {
            $action->execute(
                $solicitud_traspaso_producto,
                $encargado,
                $request->validated('observacion_rechazo'),
            );
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Solicitud de traspaso rechazada.');
    }

    /**
     * Panel del administrador municipal: aprueba o rechaza traspasos entre oficinas con firma.
     */
    public function indexAdministradorMunicipal(Request $request): View
    {
        return $this->vistaRevisionTraspasoMunicipal($request, 'administrador-municipal.traspaso-productos.index');
    }

    /**
     * Encargado de inventario: solo consulta traspasos ya resueltos por administración municipal.
     */
    public function indexEncargado(Request $request): View
    {
        $filtro = $request->query('estado', 'aprobada');
        $allowed = ['aprobada', 'rechazada', 'todas'];
        if (! in_array($filtro, $allowed, true)) {
            $filtro = 'aprobada';
        }

        $filtroFisico = $request->query('fisico');
        $allowedFisico = ['pendiente', 'realizado'];
        if (! in_array($filtroFisico, $allowedFisico, true)) {
            $filtroFisico = null;
        }

        $query = SolicitudTraspasoProducto::query()
            ->with([
                'producto.categoria',
                'oficinaOrigen',
                'oficinaDestino',
                'autorizadoPor',
                'traspasoFisicoRealizadoPor',
            ]);

        if ($filtro === 'todas') {
            $query->whereIn('estado', ['aprobada', 'rechazada']);
        } else {
            $query->where('estado', $filtro);
        }

        if ($filtro === 'aprobada' && $filtroFisico === 'pendiente') {
            $query->where('traspaso_fisico_realizado', false);
        } elseif ($filtro === 'aprobada' && $filtroFisico === 'realizado') {
            $query->where('traspaso_fisico_realizado', true);
        }

        if ($filtro === 'aprobada') {
            $query->orderBy('traspaso_fisico_realizado')->orderByDesc('procesada_at')->orderByDesc('created_at');
        } else {
            $query->orderByDesc('procesada_at')->orderByDesc('created_at');
        }

        $solicitudes = $query->paginate(20)->withQueryString();

        $pendientesTraspasoFisico = (int) SolicitudTraspasoProducto::query()
            ->where('estado', 'aprobada')
            ->where('traspaso_fisico_realizado', false)
            ->count();

        return view('inventario.traspaso-productos.index', [
            'solicitudes' => $solicitudes,
            'filtro' => $filtro,
            'filtroFisico' => $filtroFisico,
            'pendientesTraspasoFisico' => $pendientesTraspasoFisico,
        ]);
    }

    public function marcarTraspasoFisicoRealizado(
        SolicitudTraspasoProducto $solicitud_traspaso_producto,
        MarcarTraspasoFisicoRealizadoAction $action,
    ): RedirectResponse {
        /** @var User $encargadoInventario */
        $encargadoInventario = Auth::user();

        if (! $encargadoInventario->hasRole('encargado_inventario')) {
            abort(403, 'Solo el encargado de inventario puede marcar traspasos físicos como realizados.');
        }

        try {
            $action->execute($solicitud_traspaso_producto, $encargadoInventario);
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Traspaso físico marcado como realizado.');
    }

    private function vistaRevisionTraspasoMunicipal(Request $request, string $view): View
    {
        $filtro = $request->query('estado', 'pendiente');
        $query = SolicitudTraspasoProducto::query()
            ->with([
                'producto.categoria',
                'oficinaOrigen',
                'oficinaDestino',
                'autorizadoPor',
            ])
            ->orderByDesc('created_at');

        if ($filtro === 'todas') {
            $query->whereIn('estado', ['pendiente', 'aprobada', 'rechazada']);
        } else {
            $query->where('estado', $filtro);
        }

        $solicitudes = $query->paginate(20)->withQueryString();

        return view($view, [
            'solicitudes' => $solicitudes,
            'filtro' => $filtro,
        ]);
    }

    /**
     * Listado de traspasos ya ejecutados (solicitudes aprobadas).
     */
    public function historialTraspasosAprobados(): View
    {
        $solicitudes = SolicitudTraspasoProducto::query()
            ->with([
                'producto.categoria',
                'oficinaOrigen',
                'oficinaDestino',
                'autorizadoPor',
                'traspasoFisicoRealizadoPor',
            ])
            ->where('estado', 'aprobada')
            ->orderBy('traspaso_fisico_realizado')
            ->orderByDesc('procesada_at')
            ->orderByDesc('created_at')
            ->paginate(25);

        return view('inventario.traspaso-productos.historial', [
            'solicitudes' => $solicitudes,
        ]);
    }

    public function aprobar(
        SolicitudTraspasoProducto $solicitud_traspaso_producto,
        AprobarSolicitudTraspasoProductoRequest $request,
        AprobarSolicitudTraspasoProductoAction $action,
    ): RedirectResponse {
        /** @var User $encargado */
        $encargado = Auth::user();

        if (! $encargado->hasRole('administrador_municipal')) {
            abort(403, 'Solo el administrador municipal puede autorizar este traspaso.');
        }

        if ($encargado->firma === null || $encargado->firma === '') {
            return redirect()->back()->with('error', 'Debes tener una firma digital registrada para autorizar traspasos. Sube tu firma en Mi Perfil.');
        }

        try {
            $action->execute(
                $solicitud_traspaso_producto,
                $encargado,
                $request->validated('comentario_encargado'),
                (string) $encargado->firma,
            );
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Traspaso autorizado. El bien quedó asignado a la oficina destino en el inventario.');
    }

    public function rechazar(
        SolicitudTraspasoProducto $solicitud_traspaso_producto,
        RechazarSolicitudTraspasoProductoRequest $request,
        RechazarSolicitudTraspasoProductoAction $action,
    ): RedirectResponse {
        /** @var User $encargado */
        $encargado = Auth::user();

        if (! $encargado->hasRole('administrador_municipal')) {
            abort(403, 'Solo el administrador municipal puede rechazar este traspaso.');
        }

        if ($encargado->firma === null || $encargado->firma === '') {
            return redirect()->back()->with('error', 'Debes tener una firma digital registrada para rechazar traspasos. Sube tu firma en Mi Perfil.');
        }

        try {
            $action->execute(
                $solicitud_traspaso_producto,
                $encargado,
                $request->validated('observacion_rechazo'),
                (string) $encargado->firma,
            );
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Solicitud de traspaso rechazada.');
    }

    private function renderRevisionEncargadoOrigen(string $viewName, string $rolPrefix): View
    {
        /** @var User $user */
        $user = Auth::user();

        $oficinaIds = Oficina::query()->where('id_encargado', $user->id)->pluck('id');
        if ($oficinaIds->isEmpty()) {
            abort(403, 'Solo el encargado de oficina puede revisar solicitudes de traspaso.');
        }

        $solicitudes = SolicitudTraspasoProducto::query()
            ->with(['producto.categoria', 'oficinaOrigen', 'oficinaDestino', 'usuarioSolicitante'])
            ->whereIn('oficina_origen_id', $oficinaIds)
            ->where('estado', 'pendiente_encargado')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view($viewName, [
            'solicitudes' => $solicitudes,
            'rolPrefix' => $rolPrefix,
        ]);
    }

    private function renderFormulario(string $viewName): View
    {
        /** @var User $user */
        $user = Auth::user();

        $oficinaIds = $this->oficinaIdsParaTraspaso($user);
        if ($oficinaIds->isEmpty()) {
            abort(403, 'Solo el encargado de oficina puede solicitar un traspaso de productos.');
        }

        $asignaciones = ProductoOficina::query()
            ->with(['producto.categoria', 'oficina'])
            ->whereIn('oficina_id', $oficinaIds)
            ->where('estado', 'activa')
            ->where('cantidad_asignada', '>', 0)
            ->orderByDesc('fecha_asignacion')
            ->get();

        $asignacionesBloqueadasPendienteDecreto = $asignaciones
            ->filter(fn (ProductoOficina $asignacion) => ($asignacion->producto?->estado ?? null) === 'pendiente_decreto_alta')
            ->count();

        $asignaciones = $asignaciones
            ->reject(fn (ProductoOficina $asignacion) => ($asignacion->producto?->estado ?? null) === 'pendiente_decreto_alta')
            ->values();

        $destinatarios = $this->queryOficinasDestino();

        return view($viewName, [
            'asignaciones' => $asignaciones,
            'asignacionesBloqueadasPendienteDecreto' => $asignacionesBloqueadasPendienteDecreto,
            'destinatarios' => $destinatarios,
            'esEncargado' => true,
        ]);
    }

    private function renderMisSolicitudes(string $viewName): View
    {
        /** @var User $user */
        $user = Auth::user();

        $solicitudes = SolicitudTraspasoProducto::query()
            ->with(['producto.categoria', 'oficinaDestino', 'oficinaOrigen', 'autorizadoPor', 'revisadoEncargado'])
            ->where('usuario_solicitante_id', $user->id)
            ->orderByDesc('created_at')
            ->paginate(15);

        return view($viewName, [
            'solicitudes' => $solicitudes,
        ]);
    }

    /**
     * Oficinas bajo cargo del usuario como encargado (única vía para solicitar traspaso).
     *
     * @return \Illuminate\Support\Collection<int, int>
     */
    private function oficinaIdsParaTraspaso(User $user)
    {
        return Oficina::query()->where('id_encargado', $user->id)->pluck('id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, Oficina>
     */
    private function queryOficinasDestino()
    {
        return Oficina::query()
            ->with(['departamento', 'encargado'])
            ->orderBy('nombre')
            ->get();
    }
}
