@extends('layouts.inventario')

@section('title', 'Solicitudes de baja — Trazabilidad')
@section('page-title', 'Solicitudes de baja')
@section('page-description', 'Listado completo de solicitudes de baja: trazabilidad, motivo y estado del trámite.')

@section('content')
@php
    $totalSolicitudes = $solicitudes->total();
@endphp
<div class="min-w-0 space-y-4 pb-2">
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="min-w-0">
                <div class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                    <i class="fas fa-clipboard-list mr-1.5 text-slate-500 text-[10px]"></i>
                    Encargado inventario
                </div>
                <h2 class="mt-2 text-xl font-semibold leading-tight text-slate-900 sm:text-2xl">Solicitudes de baja — Trazabilidad</h2>
                <p class="mt-1 max-w-3xl text-xs leading-snug text-slate-600 sm:text-sm">
                    Listado completo del circuito: motivo, revisiones administrativas y estado patrimonial del bien.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white shadow-sm">
                    <i class="fas fa-inbox text-[10px] opacity-80"></i>
                    {{ $totalSolicitudes }} en total
                </span>
                <a href="{{ route('inventario.productos.index') }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-[10px]"></i> Gestión productos
                </a>
            </div>
        </div>
    </div>

    @if($solicitudes->isNotEmpty())
        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
            <div class="border-b border-slate-100 bg-white px-4 py-3 sm:px-5">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-white">
                        <i class="fas fa-table-list text-sm" aria-hidden="true"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Todas las solicitudes</h3>
                        <p class="text-xs text-slate-500">Consulta el circuito y completa registros patrimoniales pendientes.</p>
                    </div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full border-collapse text-[13px] leading-snug text-slate-800">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-slate-600">
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide">Producto</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide">Oficina</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide">Solicitante</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide whitespace-nowrap">Fechas</th>
                            <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide">Trámite</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide min-w-[9rem]">Motivo</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide">Revisión</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide">Patrimonio</th>
                            <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($solicitudes as $solicitud)
                        @php
                            $soloConsulta = $solicitud->estado === 'hecho' && $solicitud->encargado_revisor_id === null;
                            $estadoProducto = $solicitud->producto->estado ?? '';
                            $estadoProductoLabel = $estadoProducto !== '' ? ucfirst(str_replace('_', ' ', $estadoProducto)) : '—';
                            $puedeCompletarRegistro = $solicitud->estado === 'pendiente'
                                && ($solicitud->etapa_actual ?? '') === 'inventario'
                                && ($solicitud->control_interno_revisor_id !== null || $solicitud->director_revisor_id !== null)
                                && ($solicitud->producto->estado ?? '') !== 'pendiente_decreto_baja';
                            $bordeEstado = match ($solicitud->estado) {
                                'pendiente' => 'border-l-amber-500',
                                'hecho' => 'border-l-slate-700',
                                'rechazada' => 'border-l-rose-500',
                                default => 'border-l-slate-300',
                            };
                        @endphp
                        <tr class="border-l-4 {{ $bordeEstado }} {{ $loop->even ? 'bg-slate-50/40' : 'bg-white' }} transition-colors hover:bg-slate-100/80">
                            <td class="px-4 py-3.5 align-top">
                                <div class="flex items-start gap-2">
                                    <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-600 ring-1 ring-slate-200/80">
                                        <i class="fas fa-box text-xs" aria-hidden="true"></i>
                                    </span>
                                    <div class="min-w-0">
                                        <span class="inline-block text-[10px] font-mono text-slate-400 tabular-nums mb-0.5">#{{ $solicitud->id }}</span>
                                        <div class="text-xs font-semibold text-slate-900 leading-tight">{{ $solicitud->producto->nombre }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $solicitud->producto->categoria->nombre ?? 'Sin categoría' }}</div>
                                        @if(filled($solicitud->producto->codigo_barras ?? null))
                                            <div class="text-[10px] text-slate-400 mt-0.5 tabular-nums">{{ $solicitud->producto->codigo_barras }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 align-top text-xs text-slate-800">
                                <div class="font-medium text-slate-900 leading-tight">{{ $solicitud->oficina->nombre ?? '—' }}</div>
                                <div class="text-[11px] text-slate-500 leading-tight">{{ $solicitud->oficina->departamento->nombre ?? '' }}</div>
                            </td>
                            <td class="px-4 py-3.5 align-top text-xs">
                                <div class="font-medium text-slate-900 leading-tight">{{ $solicitud->usuarioSolicitante->name ?? '—' }}</div>
                                <div class="text-[10px] text-slate-500 break-all leading-tight max-w-[10rem]">{{ $solicitud->usuarioSolicitante->email ?? '' }}</div>
                            </td>
                            <td class="px-4 py-3.5 align-top whitespace-nowrap text-[11px] text-slate-700 tabular-nums">
                                <div><span class="text-slate-400">Env.:</span> {{ $solicitud->created_at->format('d/m/y H:i') }}</div>
                                <div class="mt-0.5"><span class="text-slate-400">Baja:</span> {{ $solicitud->fecha_solicitud?->format('d/m/y') ?? '—' }}</div>
                                @if($solicitud->estado === 'pendiente' && isset($solicitud->tiempo_pendiente))
                                    <div class="text-amber-700 flex items-center gap-0.5 mt-0.5 text-[10px]">
                                        <i class="fas fa-clock text-[9px]"></i>{{ $solicitud->tiempo_pendiente }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 align-top text-center text-[11px]">
                                @if($solicitud->estado === 'pendiente')
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded font-semibold bg-amber-100 text-amber-900 ring-1 ring-amber-200/80">Pendiente</span>
                                @elseif($solicitud->estado === 'hecho')
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded font-semibold bg-slate-200 text-slate-800 ring-1 ring-slate-300/80">Hecho</span>
                                @elseif($solicitud->estado === 'rechazada')
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded font-semibold bg-rose-100 text-rose-900 ring-1 ring-rose-200/80">Rechazada</span>
                                @else
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded font-semibold bg-slate-100 text-slate-800 ring-1 ring-slate-200/80">{{ ucfirst((string) $solicitud->estado) }}</span>
                                @endif
                                @if(filled($solicitud->etapa_actual))
                                    <div class="text-[10px] text-slate-500 mt-1 leading-tight">{{ ucfirst(str_replace('_', ' ', (string) $solicitud->etapa_actual)) }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 align-top text-xs text-slate-800 max-w-[11rem]">
                                <p class="leading-tight line-clamp-2" title="{{ e($solicitud->motivo_solicitud) }}">{{ $solicitud->motivo_solicitud }}</p>
                                @if(filled($solicitud->adjunto_informe))
                                    <a href="{{ asset('storage/adjuntos_baja/' . $solicitud->adjunto_informe) }}" target="_blank" rel="noopener" class="mt-0.5 inline-flex items-center gap-0.5 text-[10px] font-semibold text-slate-700 hover:text-slate-900">
                                        <i class="fas fa-paperclip text-[9px]"></i>Adj.
                                    </a>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 align-top text-[11px] text-slate-700 space-y-0.5">
                                <div class="leading-tight">
                                    <span class="text-slate-600 font-semibold">Fin.</span>
                                    @if($solicitud->finanzasRevisor)
                                        <span class="text-slate-800">{{ Str::limit($solicitud->finanzasRevisor->name, 22) }}</span>
                                        @if($solicitud->fecha_revision_finanzas)
                                            <span class="text-slate-400 tabular-nums text-[10px]"> · {{ \Carbon\Carbon::parse($solicitud->fecha_revision_finanzas)->format('d/m/y') }}</span>
                                        @endif
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </div>
                                <div class="leading-tight">
                                    <span class="text-amber-800 font-semibold">C.I.</span>
                                    @if($solicitud->controlInternoRevisor)
                                        <span class="text-slate-800">{{ Str::limit($solicitud->controlInternoRevisor->name, 22) }}</span>
                                        @if($solicitud->fecha_revision_control_interno)
                                            <span class="text-slate-400 tabular-nums text-[10px]"> · {{ \Carbon\Carbon::parse($solicitud->fecha_revision_control_interno)->format('d/m/y') }}</span>
                                        @endif
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3.5 align-top">
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold ring-1 {{ $estadoProducto === 'pendiente_decreto_baja' ? 'bg-orange-50 text-orange-900 ring-orange-200' : 'bg-slate-100 text-slate-700 ring-slate-200' }}">
                                    {{ $estadoProductoLabel }}
                                </span>
                                @if($solicitud->estado === 'rechazada')
                                    <p class="text-[10px] text-slate-500 mt-1 leading-tight">Sin baja en patrimonio.</p>
                                @elseif($soloConsulta)
                                    <p class="text-[10px] text-slate-500 mt-1 leading-tight">Cierre C.I. (solo consulta).</p>
                                @elseif($puedeCompletarRegistro)
                                    <p class="text-[10px] text-amber-800 mt-1 leading-tight">Patrimonio pendiente (legacy).</p>
                                @elseif($solicitud->encargado_revisor_id)
                                    <p class="text-[10px] text-slate-500 mt-1 leading-tight">Con registro inventario.</p>
                                @elseif($solicitud->estado === 'pendiente')
                                    <p class="text-[10px] text-slate-500 mt-1 leading-tight">En circuito admin.</p>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 align-middle text-center">
                                <div class="inline-flex flex-col items-center justify-center gap-1.5">
                                    @if($puedeCompletarRegistro)
                                        <button type="button"
                                                class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-amber-700 px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-amber-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500 focus-visible:ring-offset-2"
                                                onclick="openAprobarModal({{ $solicitud->id }})"
                                                title="Solo si quedó pendiente el alineamiento patrimonial antes del nuevo flujo">
                                            <i class="fas fa-database text-[11px]"></i>Completar
                                        </button>
                                    @endif
                                    <button type="button"
                                            class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-slate-900 px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-500 focus-visible:ring-offset-2"
                                            onclick="openFirmasModal({{ $solicitud->id }})"
                                            title="Firmas y observaciones por etapa">
                                        <i class="fas fa-route text-[11px]"></i>Circuito
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($solicitudes->hasPages())
                <div class="border-t border-slate-100 bg-slate-50/80 px-4 py-3">
                    {{ $solicitudes->links() }}
                </div>
            @endif
        </article>
    @else
        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
            <div class="px-6 py-16 text-center">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-500 ring-1 ring-slate-200">
                    <i class="fas fa-clipboard-list text-2xl" aria-hidden="true"></i>
                </div>
                <h3 class="text-lg font-semibold text-slate-900">Sin solicitudes de baja</h3>
                <p class="mx-auto mt-2 max-w-md text-sm text-slate-600">Aún no hay solicitudes registradas en el sistema.</p>
            </div>
        </article>
    @endif
</div>

<!-- Modal registrar baja -->
@foreach($solicitudes as $solicitud)
    @php
        $puedeCompletarRegistro = $solicitud->estado === 'pendiente'
            && ($solicitud->etapa_actual ?? '') === 'inventario'
            && ($solicitud->control_interno_revisor_id !== null || $solicitud->director_revisor_id !== null)
            && ($solicitud->producto->estado ?? '') !== 'pendiente_decreto_baja';
    @endphp
    @if($puedeCompletarRegistro)
        <!-- Modal Aprobar -->
        <div id="aprobarModal{{ $solicitud->id }}" class="fixed inset-0 z-[10050] hidden items-center justify-center bg-slate-900/50 p-4 overflow-y-auto">
            <div class="relative mx-auto w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl flex flex-col max-h-[90vh]" onclick="event.stopPropagation()">
                <div class="flex items-center justify-between bg-slate-900 px-5 py-4 flex-shrink-0">
                    <div>
                        <h3 class="text-base font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-database"></i>
                            Completar registro patrimonial
                        </h3>
                        <p class="mt-0.5 text-xs text-slate-300">Acción residual de inventario</p>
                    </div>
                    <button type="button" onclick="closeAprobarModal({{ $solicitud->id }})" class="rounded-lg p-1.5 text-slate-300 hover:bg-slate-800 hover:text-white" aria-label="Cerrar">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <!-- Body -->
                <form action="{{ route('inventario.solicitudes-baja.aprobar', $solicitud->id) }}" method="POST" class="flex flex-col flex-1 overflow-hidden">
                    @csrf
                    <div class="p-5 overflow-y-auto flex-1 space-y-4">
                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 space-y-2">
                            <p><span class="font-semibold text-slate-900">Producto:</span> {{ $solicitud->producto->nombre }}</p>
                            <p><span class="font-semibold text-slate-900">Solicitante:</span> {{ $solicitud->usuarioSolicitante->name ?? '—' }}</p>
                            <p><span class="font-semibold text-slate-900">Motivo:</span> {{ $solicitud->motivo_solicitud }}</p>
                            <p class="tabular-nums"><span class="font-semibold text-slate-900">Fecha:</span> {{ $solicitud->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div>
                            <label for="observaciones_aprobacion{{ $solicitud->id }}" class="mb-1.5 block text-xs font-semibold text-slate-700">
                                Observaciones <span class="font-normal text-slate-500">(opcional)</span>
                            </label>
                            <textarea id="observaciones_aprobacion{{ $solicitud->id }}"
                                      name="observaciones_encargado"
                                      rows="3"
                                      maxlength="500"
                                      class="w-full resize-none rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-500/20"
                                      placeholder="Comentario para el registro patrimonial…"></textarea>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <h4 class="text-sm font-semibold text-slate-900 mb-2">Tu firma digital</h4>
                            @if(Auth::user()->firma)
                                <div class="rounded-lg border border-slate-200 bg-white p-3 text-center">
                                    <img src="{{ asset('storage/firmas/' . Auth::user()->firma) }}" alt="Firma digital" class="mx-auto max-h-28 w-auto">
                                    <p class="mt-2 text-xs text-emerald-700 font-medium">Firma lista para documentar el registro.</p>
                                </div>
                            @else
                                <div class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800">
                                    No tienes firma registrada. Súbela en Mi Perfil para confirmar.
                                </div>
                            @endif
                        </div>
                        <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                            <p class="font-semibold">Advertencia</p>
                            <p class="mt-1 text-amber-800/95">Use esta acción solo si quedó pendiente el alineamiento patrimonial antes del flujo actual de Control interno.</p>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-slate-100 bg-slate-50 px-5 py-4 flex-shrink-0">
                        <button type="button" onclick="closeAprobarModal({{ $solicitud->id }})"
                                class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Cancelar
                        </button>
                        @if(Auth::user()->firma)
                            <button type="submit"
                                    class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                                <i class="fas fa-check mr-1.5 text-xs"></i>Confirmar registro
                            </button>
                        @else
                            <button type="button" disabled
                                    class="rounded-xl bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-500 cursor-not-allowed">
                                Sin firma digital
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>

    @endif

    @include('inventario.solicitudes-baja.partials.modal-firmas', ['solicitud' => $solicitud])
@endforeach

@push('scripts')
<script>
    // Función para cerrar alertas
    function closeAlert(alertId) {
        const alert = document.getElementById(alertId);
        if (alert) {
            alert.style.display = 'none';
        }
    }

    // Auto-cerrar alerta de éxito después de 5 segundos
    document.addEventListener('DOMContentLoaded', function() {
        const successAlert = document.getElementById('success-alert');
        if (successAlert) {
            setTimeout(() => {
                successAlert.style.display = 'none';
            }, 5000);
        }
    });

    // Funciones para manejar modales de aprobar
    function openAprobarModal(solicitudId) {
        const modal = document.getElementById('aprobarModal' + solicitudId);
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeAprobarModal(solicitudId) {
        const modal = document.getElementById('aprobarModal' + solicitudId);
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    function openFirmasModal(solicitudId) {
        const modal = document.getElementById('firmasModal' + solicitudId);
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeFirmasModal(solicitudId) {
        const modal = document.getElementById('firmasModal' + solicitudId);
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    // Cerrar modales al hacer clic fuera de ellos
    document.addEventListener('click', function(event) {
        if (event.target.classList.contains('fixed') && event.target.classList.contains('inset-0')) {
            event.target.classList.add('hidden');
            event.target.classList.remove('flex');
        }
    });
</script>
@endpush
@endsection
