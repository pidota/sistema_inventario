<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\AprobarSolicitudAdquisicionDirectorRequest;
use App\Http\Requests\MarcarIngresadaSolicitudAdquisicionRequest;
use App\Http\Requests\RechazarSolicitudAdquisicionDirectorRequest;
use App\Http\Requests\StoreSolicitudAdquisicionDirectorRequest;
use App\Http\Requests\StoreSolicitudAdquisicionRequest;
use App\Models\SolicitudAdquisicion;
use App\Models\User;
use App\Services\SolicitudAdquisicionService;
use App\Support\DestinoCompraSolicitud;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class SolicitudAdquisicionController extends Controller
{
    public function createFuncionario(): View
    {
        /** @var User $user */
        $user = Auth::user();

        return view('funcionario.solicitud-adquisicion.solicitar', [
            'usuario' => $user->load(['departamento', 'oficina']),
        ]);
    }

    public function storeFuncionario(
        StoreSolicitudAdquisicionRequest $request,
        SolicitudAdquisicionService $service,
    ): RedirectResponse {
        /** @var User $user */
        $user = Auth::user();

        try {
            $service->crear($user, $request->validated(), $request->file('foto_producto'));
        } catch (\RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('funcionario.solicitud-adquisicion.mis-solicitudes')
            ->with('success', 'Solicitud enviada al director de tu departamento.');
    }

    public function createDirector(): View
    {
        /** @var User $user */
        $user = Auth::user();

        if (! $user->hasRole('director')) {
            abort(403, 'Solo los directores pueden acceder a esta funcionalidad.');
        }

        return view('director.solicitud-adquisicion.solicitar', [
            'usuario' => $user->load(['departamento', 'oficina']),
        ]);
    }

    public function storeDirector(
        StoreSolicitudAdquisicionDirectorRequest $request,
        SolicitudAdquisicionService $service,
    ): RedirectResponse {
        /** @var User $user */
        $user = Auth::user();

        if (! $user->hasRole('director')) {
            abort(403, 'Solo los directores pueden acceder a esta funcionalidad.');
        }

        try {
            $solicitud = $service->crear(
                $user,
                $request->validated(),
                $request->file('foto_producto'),
                $request->file('archivo_memo'),
            );
        } catch (\RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('director.solicitud-adquisicion.solicitar')
            ->with('success', 'Solicitud enviada a '.$solicitud->etiquetaDestinoCompra().' con MEMO adjunto.');
    }

    public function misSolicitudesDirector(): View
    {
        /** @var User $user */
        $user = Auth::user();

        if (! $user->hasRole('director')) {
            abort(403, 'Solo los directores pueden acceder a esta funcionalidad.');
        }

        $solicitudes = SolicitudAdquisicion::query()
            ->with(['departamento', 'oficina', 'ordenCompra'])
            ->where('usuario_solicitante_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        return view('director.solicitud-adquisicion.mis-solicitudes', compact('solicitudes'));
    }

    public function misSolicitudesFuncionario(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $solicitudes = SolicitudAdquisicion::query()
            ->with(['departamento', 'oficina', 'directorRevisor', 'ordenCompra'])
            ->where('usuario_solicitante_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        return view('funcionario.solicitud-adquisicion.mis-solicitudes', compact('solicitudes'));
    }

    public function indexDirector(): View
    {
        /** @var User $director */
        $director = Auth::user();

        if (! $director->departamento_id) {
            abort(403, 'Debes tener un departamento asignado para revisar solicitudes.');
        }

        $solicitudes = SolicitudAdquisicion::query()
            ->with(['usuarioSolicitante', 'oficina', 'departamento'])
            ->pendientesDirector((int) $director->departamento_id)
            ->orderByDesc('created_at')
            ->get();

        return view('director.solicitud-adquisicion.index', [
            'solicitudes' => $solicitudes,
            'director' => $director->load('departamento'),
        ]);
    }

    public function historialDirector(): View
    {
        /** @var User $director */
        $director = Auth::user();

        if (! $director->hasRole('director')) {
            abort(403, 'Solo los directores pueden acceder a esta funcionalidad.');
        }

        if (! $director->departamento_id) {
            abort(403, 'Debes tener un departamento asignado para revisar solicitudes.');
        }

        $solicitudes = SolicitudAdquisicion::query()
            ->with(['usuarioSolicitante', 'oficina', 'departamento', 'directorRevisor'])
            ->historialFuncionariosDirector((int) $director->departamento_id, (int) $director->id)
            ->orderByDesc('fecha_revision_director')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('director.solicitud-adquisicion.historial', [
            'solicitudes' => $solicitudes,
            'director' => $director->load('departamento'),
        ]);
    }

    public function aprobarDirector(
        int $id,
        AprobarSolicitudAdquisicionDirectorRequest $request,
        SolicitudAdquisicionService $service,
    ): RedirectResponse {
        /** @var User $director */
        $director = Auth::user();

        try {
            $service->aprobarDirector(
                $director,
                $id,
                $request->file('archivo_memo'),
                $request->input('observaciones_director'),
            );
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        $destino = SolicitudAdquisicion::query()->find($id)?->etiquetaDestinoCompra() ?? 'el área de compra';

        return redirect()
            ->route('director.solicitud-adquisicion.index')
            ->with('success', 'Solicitud aprobada. Se envió a '.$destino.' con el MEMO adjunto.');
    }

    public function rechazarDirector(
        int $id,
        RechazarSolicitudAdquisicionDirectorRequest $request,
        SolicitudAdquisicionService $service,
    ): RedirectResponse {
        /** @var User $director */
        $director = Auth::user();

        try {
            $service->rechazarDirector(
                $director,
                $id,
                $request->string('observaciones_director')->toString(),
            );
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('director.solicitud-adquisicion.index')
            ->with('success', 'Solicitud rechazada.');
    }

    public function marcarRecibidoFuncionario(
        SolicitudAdquisicion $solicitud_adquisicion,
        SolicitudAdquisicionService $service,
    ): RedirectResponse {
        /** @var User $user */
        $user = Auth::user();

        try {
            $service->marcarRecibido($user, (int) $solicitud_adquisicion->id);
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('funcionario.solicitud-adquisicion.mis-solicitudes')
            ->with('success', 'Producto marcado como recibido. Inventario ya puede registrarlo.');
    }

    public function marcarRecibidoDirector(
        SolicitudAdquisicion $solicitud_adquisicion,
        SolicitudAdquisicionService $service,
    ): RedirectResponse {
        /** @var User $user */
        $user = Auth::user();

        if (! $user->hasRole('director')) {
            abort(403);
        }

        try {
            $service->marcarRecibido($user, (int) $solicitud_adquisicion->id);
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('director.solicitud-adquisicion.mis-solicitudes')
            ->with('success', 'Producto marcado como recibido. Inventario ya puede registrarlo.');
    }

    public function indexInventario(): View
    {
        $filtro = request()->string('estado')->toString();
        if (! in_array($filtro, ['recibida', 'en_adquisiciones', 'ingresada', ''], true)) {
            $filtro = '';
        }

        // Al abrir el listado, dejan de contar como "sin ver" en la campanita.
        SolicitudAdquisicion::query()
            ->sinVerInventario()
            ->update(['vista_inventario_at' => now()]);

                        $query = SolicitudAdquisicion::query()
            ->with(['usuarioSolicitante', 'oficina', 'departamento', 'directorRevisor', 'recibidoPor', 'ordenCompra'])
            ->visiblesInventario();

        if ($filtro !== '') {
            $query->where('estado', $filtro);
        }

        $solicitudes = $query
            ->orderByRaw("FIELD(estado, 'recibida', 'en_adquisiciones', 'ingresada')")
            ->orderByDesc('fecha_recepcion_usuario')
            ->orderByDesc('fecha_envio_adquisiciones')
            ->paginate(20)
            ->withQueryString();

        $contadores = [
            'recibida' => SolicitudAdquisicion::query()->pendientesIngresoInventario()->count(),
            'en_adquisiciones' => SolicitudAdquisicion::query()->enAdquisiciones()->count(),
            'ingresada' => SolicitudAdquisicion::query()->where('estado', 'ingresada')->count(),
        ];

        return view('inventario.solicitud-adquisicion.index', [
            'solicitudes' => $solicitudes,
            'filtro' => $filtro,
            'contadores' => $contadores,
        ]);
    }

    public function showInventario(SolicitudAdquisicion $solicitud_adquisicion): View
    {
        if (! in_array($solicitud_adquisicion->estado, ['en_adquisiciones', 'recibida', 'ingresada'], true)) {
            abort(404);
        }

        if ($solicitud_adquisicion->esNuevaParaInventario()) {
            $solicitud_adquisicion->marcarVistaInventario();
        }

        $solicitud_adquisicion->load([
            'usuarioSolicitante',
            'oficina',
            'departamento',
            'directorRevisor',
            'recibidoPor',
            'ingresadoPor',
            'ordenCompra',
        ]);

        return view('inventario.solicitud-adquisicion.show', [
            'solicitud' => $solicitud_adquisicion,
        ]);
    }

    public function marcarIngresadaInventario(
        SolicitudAdquisicion $solicitud_adquisicion,
        MarcarIngresadaSolicitudAdquisicionRequest $request,
        SolicitudAdquisicionService $service,
    ): RedirectResponse {
        /** @var User $encargado */
        $encargado = Auth::user();

        try {
            $service->marcarIngresada(
                $encargado,
                (int) $solicitud_adquisicion->id,
                $request->input('observaciones_inventario'),
            );
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('inventario.solicitud-adquisicion.index', ['estado' => 'recibida'])
            ->with('success', 'Solicitud marcada como ingresada al inventario.');
    }

    public function indexAdquisiciones(): View
    {
        $destino = $this->destinoCompraDelPortal();

        $solicitudes = SolicitudAdquisicion::query()
            ->with(['usuarioSolicitante', 'oficina', 'departamento', 'directorRevisor', 'ordenCompra'])
            ->enAdquisiciones()
            ->paraDestinoCompra($destino)
            ->orderByDesc('fecha_envio_adquisiciones')
            ->paginate(20);

        return view('solicitud-adquisicion.adquisiciones.index', [
            'solicitudes' => $solicitudes,
            'portalConfig' => DestinoCompraSolicitud::portalConfig($destino),
        ]);
    }

    public function showAdquisiciones(SolicitudAdquisicion $solicitud_adquisicion): View
    {
        $this->autorizarSolicitudPortal($solicitud_adquisicion);

        $solicitud_adquisicion->load(['usuarioSolicitante', 'oficina', 'departamento', 'directorRevisor', 'ordenCompra']);

        return view('solicitud-adquisicion.adquisiciones.show', [
            'solicitud' => $solicitud_adquisicion,
            'portalConfig' => DestinoCompraSolicitud::portalConfig($this->destinoCompraDelPortal()),
        ]);
    }

    public function verMemo(SolicitudAdquisicion $solicitud_adquisicion): BinaryFileResponse
    {
        $this->autorizarSolicitudPortal($solicitud_adquisicion);

        $rutaRelativa = $this->rutaMemoRelativa($solicitud_adquisicion);
        $rutaCompleta = Storage::disk('public')->path($rutaRelativa);
        $mimeType = mime_content_type($rutaCompleta) ?: 'application/octet-stream';

        return response()->file($rutaCompleta, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="'.$solicitud_adquisicion->nombreMemoDescarga().'"',
        ]);
    }

    public function descargarMemo(SolicitudAdquisicion $solicitud_adquisicion): BinaryFileResponse
    {
        $this->autorizarSolicitudPortal($solicitud_adquisicion);

        $rutaRelativa = $this->rutaMemoRelativa($solicitud_adquisicion);

        return response()->download(
            Storage::disk('public')->path($rutaRelativa),
            $solicitud_adquisicion->nombreMemoDescarga(),
        );
    }

    public function descargarMemoDirector(SolicitudAdquisicion $solicitud_adquisicion): BinaryFileResponse
    {
        /** @var User $director */
        $director = Auth::user();

        if (! $director->hasRole('director') || ! $director->departamento_id) {
            abort(403);
        }

        if ((int) $solicitud_adquisicion->departamento_id !== (int) $director->departamento_id) {
            abort(403, 'No puedes acceder a solicitudes de otro departamento.');
        }

        if ($solicitud_adquisicion->estado === 'pendiente') {
            abort(404);
        }

        $rutaRelativa = $this->rutaMemoRelativa($solicitud_adquisicion);

        return response()->download(
            Storage::disk('public')->path($rutaRelativa),
            $solicitud_adquisicion->nombreMemoDescarga(),
        );
    }

    private function destinoCompraDelPortal(): string
    {
        return DestinoCompraSolicitud::desdeRuta(request()->route()?->getName());
    }

    private function autorizarSolicitudPortal(SolicitudAdquisicion $solicitud): void
    {
        if ($solicitud->estado !== 'en_adquisiciones') {
            abort(404);
        }

        if ($solicitud->destino_compra !== $this->destinoCompraDelPortal()) {
            abort(404);
        }
    }

    private function rutaMemoRelativa(SolicitudAdquisicion $solicitudAdquisicion): string
    {
        if ($solicitudAdquisicion->archivo_memo === null
            || ! Storage::disk('public')->exists('memos_adquisicion/'.$solicitudAdquisicion->archivo_memo)) {
            abort(404, 'MEMO no encontrado.');
        }

        return 'memos_adquisicion/'.$solicitudAdquisicion->archivo_memo;
    }
}
