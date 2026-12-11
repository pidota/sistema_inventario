<?php

namespace App\Http\Controllers;

use App\Actions\Inventario\CrearTomaInventarioAction;
use App\Models\IncidenciaInventario;
use App\Models\IncidenciaInventarioSeguimiento;
use App\Models\TomaInventario;
use App\Models\TomaInventarioDetalle;
use App\Models\TomaInventarioOficina;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TomaInventarioController extends Controller
{
    public function index(): View
    {
        $tomas = TomaInventario::query()
            ->with(['creador:id,name'])
            ->withCount('oficinas')
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        return view('inventario.tomas.index', compact('tomas'));
    }

    public function store(Request $request, CrearTomaInventarioAction $action): RedirectResponse
    {
        $data = $request->validate([
            'codigo_periodo' => 'required|string|max:20|unique:tomas_inventario,codigo_periodo',
            'fecha_inicio' => 'required|date',
            'fecha_cierre_programada' => 'required|date|after_or_equal:fecha_inicio',
            'observaciones' => 'nullable|string|max:1000',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $toma = $action->execute($data, $user);

        return redirect()
            ->route('inventario.tomas.show', $toma)
            ->with('success', 'Toma de inventario creada correctamente con snapshot por oficina.');
    }

    public function show(TomaInventario $toma): View
    {
        $toma->load([
            'creador:id,name',
            'oficinas.oficina.departamento:id,nombre',
        ]);

        $toma->oficinas->each(function ($oficina): void {
            $oficina->setRelation(
                'detalles_resumen',
                $oficina->detalles()
                    ->selectRaw('resultado, COUNT(*) as total')
                    ->groupBy('resultado')
                    ->pluck('total', 'resultado')
            );
        });

        $resumenGlobal = $toma->resumenResultados();
        $totalesGlobales = [
            'total' => (int) $resumenGlobal->sum(),
            'pendiente' => (int) ($resumenGlobal['pendiente'] ?? 0),
            'ok' => (int) ($resumenGlobal['ok'] ?? 0),
            'requiere_ajuste' => (int) ($resumenGlobal['requiere_ajuste'] ?? 0),
            'mal_estado' => (int) ($resumenGlobal['mal_estado'] ?? 0),
            'no_encontrado' => (int) ($resumenGlobal['no_encontrado'] ?? 0),
            'sobrante_no_registrado' => (int) ($resumenGlobal['sobrante_no_registrado'] ?? 0),
        ];

        return view('inventario.tomas.show', compact('toma', 'totalesGlobales'));
    }

    public function showOficina(TomaInventario $toma, TomaInventarioOficina $tomaOficina): View
    {
        if ((int) $tomaOficina->toma_inventario_id !== (int) $toma->id) {
            abort(404);
        }

        $tomaOficina->load([
            'oficina.departamento:id,nombre',
            'oficina.encargado:id,name,cargo',
            'oficina.qrActivo:id,oficina_id,codigo,fecha_generacion,ultimo_acceso,veces_accedido,activo',
            'detalles' => function ($query): void {
                $query->with([
                    'productoOficina.producto.categoria',
                    'productoOficina.oficina',
                ])->orderBy('id');
            },
        ]);

        $resumen = $tomaOficina->detalles()
            ->selectRaw('resultado, COUNT(*) as total')
            ->groupBy('resultado')
            ->pluck('total', 'resultado');

        return view('inventario.tomas.oficina', compact('toma', 'tomaOficina', 'resumen'));
    }

    public function updateOficina(Request $request, TomaInventario $toma, TomaInventarioOficina $tomaOficina): RedirectResponse
    {
        if ((int) $tomaOficina->toma_inventario_id !== (int) $toma->id) {
            abort(404);
        }

        if ($toma->estado === 'cerrada') {
            return redirect()
                ->route('inventario.tomas.oficinas.show', [$toma, $tomaOficina])
                ->with('error', 'La toma está cerrada y no permite más cambios.');
        }

        if ($tomaOficina->estado === 'cerrada') {
            return redirect()
                ->route('inventario.tomas.oficinas.show', [$toma, $tomaOficina])
                ->with('error', 'Esta oficina ya está cerrada en la toma y no permite más ediciones.');
        }

        $data = $request->validate([
            'detalles' => 'required|array|min:1',
            'detalles.*.id' => 'required|integer|exists:toma_inventario_detalles,id',
            'detalles.*.resultado' => 'required|in:pendiente,ok,requiere_ajuste,mal_estado,no_encontrado,sobrante_no_registrado',
            'detalles.*.observacion' => 'nullable|string|max:500',
            'detalles.*.estado_placa' => 'required|in:no_verificada,instalada,no_instalada,deteriorada,reemplazada',
            'detalles.*.observacion_placa' => 'nullable|string|max:500',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $incidenciasGeneradas = DB::transaction(function () use ($data, $tomaOficina, $user): int {
            $generadas = 0;

            if ($tomaOficina->estado === 'pendiente') {
                $tomaOficina->update([
                    'estado' => 'en_revision',
                    'fecha_revision_inicio' => now(),
                ]);
            }

            $idsValidos = $tomaOficina->detalles()->pluck('id')->all();
            $setValidos = array_flip($idsValidos);

            foreach ($data['detalles'] as $item) {
                $detalleId = (int) $item['id'];
                if (! isset($setValidos[$detalleId])) {
                    continue;
                }

                $resultado = (string) $item['resultado'];
                $observacion = isset($item['observacion']) && trim((string) $item['observacion']) !== '' ? trim((string) $item['observacion']) : null;
                $estadoPlaca = (string) $item['estado_placa'];
                $observacionPlaca = isset($item['observacion_placa']) && trim((string) $item['observacion_placa']) !== '' ? trim((string) $item['observacion_placa']) : null;

                $tomaOficina->detalles()->whereKey($detalleId)->update([
                    'resultado' => $item['resultado'],
                    'observacion' => $observacion,
                    'revisado_por' => $user->id,
                    'revisado_en' => now(),
                ]);

                $detalle = $tomaOficina->detalles()
                    ->with('productoOficina')
                    ->find($detalleId);
                if ($detalle !== null) {
                    $detalle->productoOficina?->update([
                        'estado_placa' => $estadoPlaca,
                        'fecha_verificacion_placa' => now()->toDateString(),
                        'placa_verificada_por' => $user->id,
                        'observacion_placa' => $observacionPlaca,
                    ]);

                    $creada = $this->syncIncidenciaDesdeDetalle($detalle, $resultado, $observacion, $user);
                    if ($creada) {
                        $generadas++;
                    }

                    $creadaPlaca = $this->syncIncidenciaPlacaDesdeDetalle($detalle, $estadoPlaca, $observacionPlaca, $user);
                    if ($creadaPlaca) {
                        $generadas++;
                    }
                }
            }

            return $generadas;
        });

        $redirect = redirect()
            ->route('inventario.tomas.oficinas.show', [$toma, $tomaOficina]);

        if ($incidenciasGeneradas > 0) {
            return $redirect
                ->with('success', 'Revisión de oficina guardada correctamente.')
                ->with('info', "Se generó incidencia automática para {$incidenciasGeneradas} caso(s) detectado(s) durante la revisión.");
        }

        return $redirect->with('success', 'Revisión de oficina guardada correctamente.');
    }

    public function closeOficina(Request $request, TomaInventario $toma, TomaInventarioOficina $tomaOficina): RedirectResponse
    {
        if ((int) $tomaOficina->toma_inventario_id !== (int) $toma->id) {
            abort(404);
        }

        if ($tomaOficina->estado === 'cerrada') {
            return redirect()
                ->route('inventario.tomas.oficinas.show', [$toma, $tomaOficina])
                ->with('info', 'La oficina ya estaba cerrada en esta toma.');
        }

        $data = $request->validate([
            'observaciones_cierre' => 'nullable|string|max:1000',
        ]);

        $pendientes = $tomaOficina->detalles()->where('resultado', 'pendiente')->count();
        if ($pendientes > 0) {
            return redirect()
                ->route('inventario.tomas.oficinas.show', [$toma, $tomaOficina])
                ->with('error', "No se puede cerrar la oficina: hay {$pendientes} item(s) pendientes de revisión.");
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $tomaOficina->update([
            'estado' => 'cerrada',
            'fecha_revision_fin' => now(),
            'firmado_encargado_inventario' => true,
            'firma_encargado_inventario' => $user->firma ?: $tomaOficina->firma_encargado_inventario,
            'observaciones_cierre' => isset($data['observaciones_cierre']) && trim((string) $data['observaciones_cierre']) !== '' ? trim((string) $data['observaciones_cierre']) : null,
        ]);

        return redirect()
            ->route('inventario.tomas.show', $toma)
            ->with('success', 'Oficina cerrada correctamente en esta toma.');
    }

    public function closeToma(TomaInventario $toma): RedirectResponse
    {
        if ($toma->estado === 'cerrada') {
            return redirect()
                ->route('inventario.tomas.show', $toma)
                ->with('info', 'La toma ya estaba cerrada.');
        }

        if (! $toma->puedeCerrar()) {
            $pendientes = $toma->oficinas()->where('estado', '!=', 'cerrada')->count();

            return redirect()
                ->route('inventario.tomas.show', $toma)
                ->with('error', "No se puede cerrar la toma: hay {$pendientes} oficina(s) sin cierre.");
        }

        $toma->update([
            'estado' => 'cerrada',
            'fecha_cierre_real' => now()->toDateString(),
        ]);

        return redirect()
            ->route('inventario.tomas.show', $toma)
            ->with('success', 'Toma cerrada correctamente.');
    }

    private function syncIncidenciaDesdeDetalle(TomaInventarioDetalle $detalle, string $resultado, ?string $observacion, User $user): bool
    {
        $tiposIncidencia = ['no_encontrado', 'mal_estado'];
        /** @var IncidenciaInventario|null $incidenciaAbierta */
        $incidenciaAbierta = IncidenciaInventario::query()
            ->where('toma_inventario_detalle_id', $detalle->id)
            ->whereIn('tipo', $tiposIncidencia)
            ->whereIn('estado', ['abierta', 'en_investigacion', 'escalar_baja'])
            ->latest('id')
            ->first();

        if (in_array($resultado, $tiposIncidencia, true)) {
            if ($incidenciaAbierta === null) {
                $productoOficina = $detalle->productoOficina;
                $tipo = $resultado;
                $prioridad = $tipo === 'no_encontrado' ? 'critica' : 'alta';

                $incidencia = IncidenciaInventario::create([
                    'toma_inventario_id' => $detalle->tomaOficina->toma_inventario_id,
                    'toma_inventario_oficina_id' => $detalle->toma_inventario_oficina_id,
                    'toma_inventario_detalle_id' => $detalle->id,
                    'producto_oficina_id' => $productoOficina->id,
                    'oficina_id' => $productoOficina->oficina_id,
                    'producto_id' => $productoOficina->producto_id,
                    'tipo' => $tipo,
                    'estado' => 'abierta',
                    'prioridad' => $prioridad,
                    'fecha_deteccion' => now()->toDateString(),
                    'plazo_resolucion' => now()->addDays(10)->toDateString(),
                    'descripcion' => $observacion,
                    'creado_por' => $user->id,
                ]);

                IncidenciaInventarioSeguimiento::create([
                    'incidencia_inventario_id' => $incidencia->id,
                    'estado_anterior' => null,
                    'estado_nuevo' => 'abierta',
                    'comentario' => 'Incidencia creada automáticamente desde toma de inventario.',
                    'usuario_id' => $user->id,
                ]);

                return true;
            } elseif ($observacion !== null) {
                $incidenciaAbierta->update(['descripcion' => $observacion]);
            }

            return false;
        }

        if ($incidenciaAbierta !== null) {
            $estadoAnterior = $incidenciaAbierta->estado;
            $incidenciaAbierta->update([
                'estado' => 'regularizada',
                'cerrado_por' => $user->id,
                'fecha_cierre' => now(),
            ]);

            IncidenciaInventarioSeguimiento::create([
                'incidencia_inventario_id' => $incidenciaAbierta->id,
                'estado_anterior' => $estadoAnterior,
                'estado_nuevo' => 'regularizada',
                'comentario' => 'Regularizada automáticamente al cambiar resultado en toma.',
                'usuario_id' => $user->id,
            ]);
        }

        return false;
    }

    private function syncIncidenciaPlacaDesdeDetalle(TomaInventarioDetalle $detalle, string $estadoPlaca, ?string $observacionPlaca, User $user): bool
    {
        $tipoPorEstado = [
            'no_instalada' => 'placa_no_instalada',
            'deteriorada' => 'placa_deteriorada',
        ];
        $tiposPlaca = array_values($tipoPorEstado);

        $tipoIncidencia = $tipoPorEstado[$estadoPlaca] ?? null;

        /** @var IncidenciaInventario|null $incidenciaAbierta */
        $incidenciaAbierta = IncidenciaInventario::query()
            ->where('toma_inventario_detalle_id', $detalle->id)
            ->whereIn('tipo', $tiposPlaca)
            ->whereIn('estado', ['abierta', 'en_investigacion', 'escalar_baja'])
            ->latest('id')
            ->first();

        if ($tipoIncidencia !== null) {
            if ($incidenciaAbierta !== null && $incidenciaAbierta->tipo !== $tipoIncidencia) {
                $estadoAnterior = $incidenciaAbierta->estado;
                $incidenciaAbierta->update([
                    'estado' => 'regularizada',
                    'cerrado_por' => $user->id,
                    'fecha_cierre' => now(),
                ]);
                IncidenciaInventarioSeguimiento::create([
                    'incidencia_inventario_id' => $incidenciaAbierta->id,
                    'estado_anterior' => $estadoAnterior,
                    'estado_nuevo' => 'regularizada',
                    'comentario' => 'Regularizada automáticamente por cambio de estado de placa.',
                    'usuario_id' => $user->id,
                ]);
                $incidenciaAbierta = null;
            }

            if ($incidenciaAbierta === null) {
                $productoOficina = $detalle->productoOficina;
                $incidencia = IncidenciaInventario::create([
                    'toma_inventario_id' => $detalle->tomaOficina->toma_inventario_id,
                    'toma_inventario_oficina_id' => $detalle->toma_inventario_oficina_id,
                    'toma_inventario_detalle_id' => $detalle->id,
                    'producto_oficina_id' => $productoOficina->id,
                    'oficina_id' => $productoOficina->oficina_id,
                    'producto_id' => $productoOficina->producto_id,
                    'tipo' => $tipoIncidencia,
                    'estado' => 'abierta',
                    'prioridad' => 'alta',
                    'fecha_deteccion' => now()->toDateString(),
                    'plazo_resolucion' => now()->addDays(7)->toDateString(),
                    'descripcion' => $observacionPlaca,
                    'creado_por' => $user->id,
                ]);

                IncidenciaInventarioSeguimiento::create([
                    'incidencia_inventario_id' => $incidencia->id,
                    'estado_anterior' => null,
                    'estado_nuevo' => 'abierta',
                    'comentario' => 'Incidencia de placa creada automáticamente desde toma de inventario.',
                    'usuario_id' => $user->id,
                ]);

                return true;
            }

            if ($observacionPlaca !== null) {
                $incidenciaAbierta->update(['descripcion' => $observacionPlaca]);
            }

            return false;
        }

        if ($incidenciaAbierta !== null) {
            $estadoAnterior = $incidenciaAbierta->estado;
            $incidenciaAbierta->update([
                'estado' => 'regularizada',
                'cerrado_por' => $user->id,
                'fecha_cierre' => now(),
            ]);

            IncidenciaInventarioSeguimiento::create([
                'incidencia_inventario_id' => $incidenciaAbierta->id,
                'estado_anterior' => $estadoAnterior,
                'estado_nuevo' => 'regularizada',
                'comentario' => 'Regularizada automáticamente al normalizar el estado de placa.',
                'usuario_id' => $user->id,
            ]);
        }

        return false;
    }

    public function exportPdf(TomaInventario $toma): Response
    {
        $toma->load([
            'creador:id,name',
            'oficinas.oficina.departamento:id,nombre',
            'oficinas.oficina.encargado:id,name,cargo',
            'oficinas.detalles' => function ($query): void {
                $query->with([
                    'productoOficina.producto.categoria',
                ])->orderBy('id');
            },
        ]);

        $resumenGlobal = $toma->resumenResultados();
        $totalesGlobales = [
            'total' => (int) $resumenGlobal->sum(),
            'pendiente' => (int) ($resumenGlobal['pendiente'] ?? 0),
            'ok' => (int) ($resumenGlobal['ok'] ?? 0),
            'requiere_ajuste' => (int) ($resumenGlobal['requiere_ajuste'] ?? 0),
            'mal_estado' => (int) ($resumenGlobal['mal_estado'] ?? 0),
            'no_encontrado' => (int) ($resumenGlobal['no_encontrado'] ?? 0),
            'sobrante_no_registrado' => (int) ($resumenGlobal['sobrante_no_registrado'] ?? 0),
        ];

        $pdf = Pdf::loadView('inventario.tomas.pdf', compact('toma', 'totalesGlobales'));
        $pdf->setPaper('A4', 'portrait');

        $nombreArchivo = 'toma_inventario_'.$toma->codigo_periodo.'_'.now()->format('Ymd_His').'.pdf';

        return $pdf->download($nombreArchivo);
    }
}
