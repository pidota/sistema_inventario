<?php

namespace App\Http\Controllers;

use App\Actions\Inventario\AprobarSalidaTemporalProductoAction;
use App\Actions\Inventario\CrearSalidaTemporalProductoAction;
use App\Actions\Inventario\RegistrarRetornoSalidaTemporalProductoAction;
use App\Actions\Inventario\RechazarSalidaTemporalProductoAction;
use App\Http\Requests\AprobarSalidaTemporalProductoRequest;
use App\Http\Requests\RegistrarRetornoSalidaTemporalProductoRequest;
use App\Http\Requests\RechazarSalidaTemporalProductoRequest;
use App\Http\Requests\StoreSalidaTemporalProductoRequest;
use App\Models\Oficina;
use App\Models\ProductoOficina;
use App\Models\SalidaTemporalProducto;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class SalidaTemporalProductoController extends Controller
{
    public function createFuncionario(): View
    {
        return $this->renderFormulario('funcionario.salidas-temporales.solicitar');
    }

    public function createDirector(): View
    {
        return $this->renderFormulario('director.salidas-temporales.solicitar');
    }

    public function store(StoreSalidaTemporalProductoRequest $request, CrearSalidaTemporalProductoAction $action): RedirectResponse
    {
        /** @var User $solicitante */
        $solicitante = Auth::user();

        try {
            $action->execute(
                $solicitante,
                (int) $request->validated('producto_oficina_id'),
                (string) $request->validated('lugar_destino'),
                (string) $request->validated('fecha_salida_desde'),
                (string) $request->validated('fecha_salida_hasta'),
                $request->validated('motivo'),
            );
        } catch (RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        $rutaMis = $request->routeIs('director.salidas-temporales.store')
            ? 'director.salidas-temporales.mis-solicitudes'
            : 'funcionario.salidas-temporales.mis-solicitudes';

        return redirect()->route($rutaMis)->with('success', 'Solicitud de salida temporal enviada correctamente.');
    }

    public function misSolicitudesFuncionario(): View
    {
        return $this->renderMisSolicitudes('funcionario.salidas-temporales.mis-solicitudes');
    }

    public function misSolicitudesDirector(): View
    {
        return $this->renderMisSolicitudes('director.salidas-temporales.mis-solicitudes');
    }

    public function indexEncargado(Request $request): View
    {
        $this->marcarVencidas();

        $filtro = (string) $request->query('estado', 'pendiente');
        $query = SalidaTemporalProducto::query()
            ->with([
                'producto.categoria',
                'oficinaOrigen.departamento',
                'solicitadoPor:id,name',
                'autorizadoPor:id,name',
            ])
            ->orderByRaw("FIELD(estado, 'pendiente', 'vencida', 'autorizada', 'rechazada', 'retornada')")
            ->orderByDesc('created_at');

        if ($filtro !== 'todas') {
            $query->where('estado', $filtro);
        }

        $solicitudes = $query->paginate(20)->withQueryString();

        return view('inventario.salidas-temporales.index', compact('solicitudes', 'filtro'));
    }

    public function aprobar(
        SalidaTemporalProducto $salida_temporal_producto,
        AprobarSalidaTemporalProductoRequest $request,
        AprobarSalidaTemporalProductoAction $action
    ): RedirectResponse {
        /** @var User $encargado */
        $encargado = Auth::user();

        if ($encargado->firma === null || $encargado->firma === '') {
            return redirect()->back()->with('error', 'Debes tener una firma digital registrada para autorizar salidas temporales.');
        }

        try {
            $action->execute(
                $salida_temporal_producto,
                $encargado,
                $request->validated('comentario_encargado'),
                (string) $encargado->firma
            );
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Salida temporal autorizada.');
    }

    public function rechazar(
        SalidaTemporalProducto $salida_temporal_producto,
        RechazarSalidaTemporalProductoRequest $request,
        RechazarSalidaTemporalProductoAction $action
    ): RedirectResponse {
        /** @var User $encargado */
        $encargado = Auth::user();

        if ($encargado->firma === null || $encargado->firma === '') {
            return redirect()->back()->with('error', 'Debes tener una firma digital registrada para rechazar salidas temporales.');
        }

        try {
            $action->execute(
                $salida_temporal_producto,
                $encargado,
                (string) $request->validated('observacion_rechazo'),
                (string) $encargado->firma
            );
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Solicitud de salida temporal rechazada.');
    }

    public function retornar(
        SalidaTemporalProducto $salida_temporal_producto,
        RegistrarRetornoSalidaTemporalProductoRequest $request,
        RegistrarRetornoSalidaTemporalProductoAction $action
    ): RedirectResponse {
        /** @var User $encargado */
        $encargado = Auth::user();

        try {
            $action->execute(
                $salida_temporal_producto,
                $encargado,
                $request->validated('observacion_retorno')
            );
        } catch (RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Retorno de salida temporal registrado.');
    }

    private function renderFormulario(string $viewName): View
    {
        /** @var User $user */
        $user = Auth::user();

        $oficinaIds = Oficina::query()->where('id_encargado', $user->id)->pluck('id');

        $asignaciones = ProductoOficina::query()
            ->with(['producto.categoria', 'oficina'])
            ->whereIn('oficina_id', $oficinaIds)
            ->where('estado', 'activa')
            ->where('cantidad_asignada', '>', 0)
            ->orderByDesc('fecha_asignacion')
            ->get();

        $asignaciones = $asignaciones->filter(function (ProductoOficina $asignacion): bool {
            $producto = $asignacion->producto;
            if ($producto === null) {
                return false;
            }
            if ($producto->estado === 'pendiente_decreto_alta') {
                return false;
            }

            $salidaActiva = SalidaTemporalProducto::query()
                ->where('producto_oficina_id', $asignacion->id)
                ->whereIn('estado', ['pendiente', 'autorizada', 'vencida'])
                ->exists();

            return ! $salidaActiva;
        })->values();

        return view($viewName, [
            'asignaciones' => $asignaciones,
        ]);
    }

    private function renderMisSolicitudes(string $viewName): View
    {
        /** @var User $user */
        $user = Auth::user();

        $solicitudes = SalidaTemporalProducto::query()
            ->with([
                'producto.categoria',
                'oficinaOrigen.departamento',
                'autorizadoPor:id,name',
            ])
            ->where('solicitado_por_id', $user->id)
            ->orderByDesc('created_at')
            ->paginate(15);

        return view($viewName, [
            'solicitudes' => $solicitudes,
        ]);
    }

    private function marcarVencidas(): void
    {
        DB::table('salidas_temporales_productos')
            ->where('estado', 'autorizada')
            ->whereDate('fecha_salida_hasta', '<', now()->toDateString())
            ->update(['estado' => 'vencida']);
    }
}
