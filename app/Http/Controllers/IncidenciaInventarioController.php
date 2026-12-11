<?php

namespace App\Http\Controllers;

use App\Models\IncidenciaInventario;
use App\Models\IncidenciaInventarioSeguimiento;
use App\Models\Oficina;
use App\Models\ProductoOficina;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class IncidenciaInventarioController extends Controller
{
    public function createSiniestroFuncionario(): View
    {
        /** @var User $user */
        $user = Auth::user();
        $asignaciones = $this->asignacionesParaReporteSiniestro($user);

        return view('funcionario.incidencias.siniestro', compact('asignaciones'));
    }

    public function createSiniestroDirector(): View
    {
        /** @var User $user */
        $user = Auth::user();
        $asignaciones = $this->asignacionesParaReporteSiniestro($user);

        return view('director.incidencias.siniestro', compact('asignaciones'));
    }

    public function index(Request $request): View
    {
        $query = IncidenciaInventario::query()
            ->with([
                'oficina.departamento:id,nombre',
                'producto:id,nombre,codigo_barras,numero_serie,nro_licencia,tipo',
                'creador:id,name',
            ])
            ->orderByRaw("FIELD(estado, 'abierta', 'en_investigacion', 'escalar_baja', 'regularizada', 'cerrada')")
            ->orderByDesc('created_at');

        if ($request->filled('estado')) {
            $query->where('estado', (string) $request->estado);
        }
        if ($request->filled('tipo')) {
            $query->where('tipo', (string) $request->tipo);
        }

        $incidencias = $query->paginate(20)->withQueryString();
        $asignaciones = ProductoOficina::query()
            ->with(['producto:id,nombre,codigo_barras,numero_serie,nro_licencia,tipo', 'oficina:id,nombre'])
            ->where('estado', 'activa')
            ->orderByDesc('id')
            ->limit(300)
            ->get();

        return view('inventario.incidencias.index', compact('incidencias', 'asignaciones'));
    }

    public function storeSiniestro(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'producto_oficina_id' => 'required|integer|exists:productos_oficina,id',
            'tipo_siniestro' => 'required|in:siniestro_incendio,siniestro_robo,siniestro_inundacion,siniestro_otro',
            'fecha_evento' => 'required|date',
            'fecha_reporte' => 'required|date|after_or_equal:fecha_evento',
            'ubicacion_evento' => 'required|string|max:255',
            'numero_parte' => 'nullable|string|max:120',
            'descripcion' => 'nullable|string|max:1000',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $asignacion = ProductoOficina::query()
            ->with('producto:id,nombre,codigo_barras,numero_serie,nro_licencia,tipo')
            ->findOrFail((int) $data['producto_oficina_id']);

        $fechaEvento = \Carbon\Carbon::parse((string) $data['fecha_evento']);
        $fechaReporte = \Carbon\Carbon::parse((string) $data['fecha_reporte']);
        $esAvisoInmediato = $fechaReporte->diffInHours($fechaEvento) <= 24;

        $incidencia = IncidenciaInventario::create([
            'producto_oficina_id' => $asignacion->id,
            'oficina_id' => (int) $asignacion->oficina_id,
            'producto_id' => $asignacion->producto_id,
            'tipo' => (string) $data['tipo_siniestro'],
            'estado' => 'abierta',
            'prioridad' => 'critica',
            'fecha_deteccion' => $fechaReporte->toDateString(),
            'fecha_evento' => $fechaEvento,
            'fecha_reporte' => $fechaReporte,
            'es_aviso_inmediato' => $esAvisoInmediato,
            'ubicacion_evento' => (string) $data['ubicacion_evento'],
            'numero_parte' => $data['numero_parte'] ?? null,
            'plazo_resolucion' => now()->addDays(5)->toDateString(),
            'descripcion' => $data['descripcion'] ?? null,
            'creado_por' => $user->id,
        ]);

        IncidenciaInventarioSeguimiento::create([
            'incidencia_inventario_id' => $incidencia->id,
            'estado_anterior' => null,
            'estado_nuevo' => 'abierta',
            'comentario' => $esAvisoInmediato
                ? 'Siniestro reportado con aviso inmediato (<=24h).'
                : 'Siniestro reportado fuera del plazo de aviso inmediato (más de 24h).',
            'usuario_id' => $user->id,
        ]);

        return redirect()->route('inventario.incidencias.index')
            ->with('success', 'Siniestro registrado correctamente como incidencia formal.');
    }

    public function updateEstado(Request $request, IncidenciaInventario $incidencia): RedirectResponse
    {
        $data = $request->validate([
            'estado' => 'required|in:abierta,en_investigacion,regularizada,escalar_baja,cerrada',
            'comentario' => 'nullable|string|max:1000',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $estadoAnterior = $incidencia->estado;
        $nuevoEstado = (string) $data['estado'];

        $updates = ['estado' => $nuevoEstado];
        if (in_array($nuevoEstado, ['regularizada', 'cerrada'], true)) {
            $updates['cerrado_por'] = $user->id;
            $updates['fecha_cierre'] = now();
        } else {
            $updates['cerrado_por'] = null;
            $updates['fecha_cierre'] = null;
        }

        $incidencia->update($updates);

        IncidenciaInventarioSeguimiento::create([
            'incidencia_inventario_id' => $incidencia->id,
            'estado_anterior' => $estadoAnterior,
            'estado_nuevo' => $nuevoEstado,
            'comentario' => $data['comentario'] ?? null,
            'usuario_id' => $user->id,
        ]);

        return redirect()->route('inventario.incidencias.index')
            ->with('success', 'Estado de incidencia actualizado correctamente.');
    }

    public function storeSiniestroFuncionario(Request $request): RedirectResponse
    {
        return $this->storeSiniestroDesdeUsuario($request, 'funcionario.incidencias.siniestro');
    }

    public function storeSiniestroDirector(Request $request): RedirectResponse
    {
        return $this->storeSiniestroDesdeUsuario($request, 'director.incidencias.siniestro');
    }

    private function storeSiniestroDesdeUsuario(Request $request, string $rutaRetorno): RedirectResponse
    {
        $data = $request->validate([
            'producto_oficina_id' => 'required|integer|exists:productos_oficina,id',
            'tipo_siniestro' => 'required|in:siniestro_incendio,siniestro_robo,siniestro_inundacion,siniestro_otro',
            'fecha_evento' => 'required|date',
            'fecha_reporte' => 'required|date|after_or_equal:fecha_evento',
            'ubicacion_evento' => 'required|string|max:255',
            'numero_parte' => 'nullable|string|max:120',
            'descripcion' => 'nullable|string|max:1000',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $asignacion = ProductoOficina::query()
            ->whereKey((int) $data['producto_oficina_id'])
            ->with('producto:id,nombre')
            ->first();

        if ($asignacion === null || ! $this->usuarioPuedeReportarSiniestroDeAsignacion($user, $asignacion)) {
            return redirect()->back()->withInput()->with('error', 'Solo puedes reportar siniestros de bienes de tu oficina o de oficinas bajo tu cargo.');
        }

        $fechaEvento = \Carbon\Carbon::parse((string) $data['fecha_evento']);
        $fechaReporte = \Carbon\Carbon::parse((string) $data['fecha_reporte']);
        $esAvisoInmediato = $fechaReporte->diffInHours($fechaEvento) <= 24;

        $incidencia = IncidenciaInventario::create([
            'producto_oficina_id' => $asignacion->id,
            'oficina_id' => (int) $asignacion->oficina_id,
            'producto_id' => $asignacion->producto_id,
            'tipo' => (string) $data['tipo_siniestro'],
            'estado' => 'abierta',
            'prioridad' => 'critica',
            'fecha_deteccion' => $fechaReporte->toDateString(),
            'fecha_evento' => $fechaEvento,
            'fecha_reporte' => $fechaReporte,
            'es_aviso_inmediato' => $esAvisoInmediato,
            'ubicacion_evento' => (string) $data['ubicacion_evento'],
            'numero_parte' => $data['numero_parte'] ?? null,
            'plazo_resolucion' => now()->addDays(5)->toDateString(),
            'descripcion' => $data['descripcion'] ?? null,
            'creado_por' => $user->id,
        ]);

        IncidenciaInventarioSeguimiento::create([
            'incidencia_inventario_id' => $incidencia->id,
            'estado_anterior' => null,
            'estado_nuevo' => 'abierta',
            'comentario' => $esAvisoInmediato
                ? 'Siniestro reportado por funcionario/director con aviso inmediato (<=24h).'
                : 'Siniestro reportado por funcionario/director fuera del plazo de aviso inmediato (>24h).',
            'usuario_id' => $user->id,
        ]);

        return redirect()->route($rutaRetorno)
            ->with('success', 'Siniestro reportado correctamente. El encargado de inventario ya puede gestionarlo.');
    }

    /**
     * Oficinas desde las que el usuario puede reportar: su oficina asignada y las que encarga.
     *
     * @return Collection<int, int>
     */
    private function oficinaIdsParaReporteSiniestro(User $user): Collection
    {
        $ids = collect();

        if ($user->oficina_id) {
            $ids->push((int) $user->oficina_id);
        }

        $ids = $ids->merge(
            Oficina::query()->where('id_encargado', $user->id)->pluck('id')->map(fn ($id) => (int) $id)
        );

        return $ids->unique()->values();
    }

    /**
     * @return Collection<int, ProductoOficina>
     */
    private function asignacionesParaReporteSiniestro(User $user): Collection
    {
        $oficinaIds = $this->oficinaIdsParaReporteSiniestro($user);

        if ($oficinaIds->isEmpty()) {
            return collect();
        }

        return ProductoOficina::query()
            ->with([
                'producto:id,nombre,codigo_barras,numero_serie,nro_licencia,tipo',
                'oficina:id,nombre',
            ])
            ->whereIn('oficina_id', $oficinaIds)
            ->where('estado', 'activa')
            ->where('cantidad_asignada', '>', 0)
            ->orderByDesc('id')
            ->get();
    }

    private function usuarioPuedeReportarSiniestroDeAsignacion(User $user, ProductoOficina $asignacion): bool
    {
        return $this->oficinaIdsParaReporteSiniestro($user)->contains((int) $asignacion->oficina_id);
    }
}
