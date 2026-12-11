@extends('layouts.revisor-bajas')

@section('title', 'Solicitudes de baja · Finanzas')
@section('revisor-brand-title', 'Dirección de Finanzas')
@section('revisor-brand-subtitle', 'Revisión de solicitudes de baja patrimonial')
@section('page-heading', 'Solicitudes de baja')

@section('revisor-sidebar-nav')
    <a href="{{ route('finanzas.solicitudes-baja.index') }}"
       class="w-full flex items-center gap-2 px-4 py-2.5 rounded-lg border-l-4 shadow-lg text-left transition-all duration-200 {{ request()->routeIs('finanzas.solicitudes-baja.index') ? 'bg-white bg-opacity-20 border-white text-white shadow-xl' : 'bg-gray-800 bg-opacity-70 border-gray-300 text-white text-opacity-95 hover:bg-opacity-90' }}">
        <span class="font-bold uppercase tracking-wider text-xs flex items-center">
            <i class="fas fa-coins mr-2 text-white" aria-hidden="true"></i>
            Solicitudes pendientes
        </span>
    </a>
@endsection

@section('content')
@php
    $totalPendientes = $solicitudes->count();
@endphp
<div class="min-w-0 space-y-4 pb-2">
    {{-- Encabezado --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="min-w-0">
                <div class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                    <i class="fas fa-coins mr-1.5 text-slate-500 text-[10px]"></i>
                    Finanzas
                </div>
                <h2 class="mt-2 text-xl font-semibold leading-tight text-slate-900 sm:text-2xl">Bandeja de solicitudes de baja</h2>
                <p class="mt-1 max-w-2xl text-xs leading-snug text-slate-600 sm:text-sm">
                    Aprueba para enviar a Control interno, o rechaza con motivo registrado para el solicitante.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white shadow-sm">
                    <i class="fas fa-inbox text-[10px] opacity-80"></i>
                    {{ $totalPendientes }} pendiente{{ $totalPendientes === 1 ? '' : 's' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Tabla --}}
    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        @if($solicitudes->count() > 0)
            <div class="border-b border-slate-100 bg-white px-4 py-3 sm:px-5">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-white">
                        <i class="fas fa-table-list text-sm" aria-hidden="true"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Solicitudes en etapa Finanzas</h3>
                        <p class="text-xs text-slate-500">Revise el motivo antes de aprobar o rechazar.</p>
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
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide min-w-[10rem]">Motivo</th>
                            <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($solicitudes as $solicitud)
                            <tr class="border-l-4 border-l-amber-500 {{ $loop->even ? 'bg-slate-50/40' : 'bg-white' }} transition-colors hover:bg-indigo-50/40">
                                <td class="px-4 py-3.5 align-top">
                                    <div class="flex items-start gap-2">
                                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-600 ring-1 ring-slate-200/80">
                                            <i class="fas fa-box text-xs" aria-hidden="true"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <span class="text-[10px] font-mono tabular-nums text-slate-400">#{{ $solicitud->id }}</span>
                                            <div class="font-semibold text-slate-900 leading-tight">{{ $solicitud->producto->nombre }}</div>
                                            <div class="text-[11px] text-slate-500">{{ $solicitud->producto->categoria->nombre ?? 'Sin categoría' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 align-top text-xs">
                                    <div class="font-medium text-slate-900">{{ $solicitud->oficina->nombre ?? 'Sin oficina' }}</div>
                                    @if($solicitud->oficina?->departamento)
                                        <div class="mt-0.5 text-[11px] text-slate-500">{{ $solicitud->oficina->departamento->nombre }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 align-top text-xs">
                                    <div class="font-medium text-slate-900">{{ $solicitud->usuarioSolicitante->name ?? '—' }}</div>
                                    @if($solicitud->usuarioSolicitante?->email)
                                        <div class="mt-0.5 max-w-[11rem] truncate text-[11px] text-slate-500">{{ $solicitud->usuarioSolicitante->email }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 align-top whitespace-nowrap text-[11px] tabular-nums text-slate-700">
                                    <div><span class="text-slate-400">Envío:</span> {{ $solicitud->created_at->format('d/m/Y H:i') }}</div>
                                    <div class="mt-0.5"><span class="text-slate-400">Baja:</span> {{ $solicitud->fecha_solicitud?->format('d/m/Y') ?? '—' }}</div>
                                </td>
                                <td class="px-4 py-3.5 align-top text-xs text-slate-700">
                                    <p class="line-clamp-3 max-w-xs leading-relaxed" title="{{ $solicitud->motivo_solicitud }}">{{ $solicitud->motivo_solicitud }}</p>
                                    @if(filled($solicitud->adjunto_informe))
                                        <a href="{{ asset('storage/adjuntos_baja/'.$solicitud->adjunto_informe) }}" target="_blank" rel="noopener"
                                           class="mt-1.5 inline-flex items-center gap-1 text-[11px] font-semibold text-indigo-700 hover:text-indigo-900">
                                            <i class="fas fa-paperclip text-[10px]"></i> Ver adjunto
                                        </a>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 align-middle text-center">
                                    <div class="inline-flex flex-wrap items-center justify-center gap-1.5">
                                        <button type="button"
                                                class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-emerald-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2"
                                                onclick="openFZAprobar({{ $solicitud->id }})">
                                            <i class="fas fa-check text-[11px]" aria-hidden="true"></i>
                                            Aprobar
                                        </button>
                                        <button type="button"
                                                class="inline-flex items-center gap-1.5 rounded-xl bg-rose-600 px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-rose-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 focus-visible:ring-offset-2"
                                                onclick="openFZRechazar({{ $solicitud->id }})">
                                            <i class="fas fa-times text-[11px]" aria-hidden="true"></i>
                                            Rechazar
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="px-6 py-16 text-center">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 ring-1 ring-emerald-100">
                    <i class="fas fa-check-circle text-2xl" aria-hidden="true"></i>
                </div>
                <h3 class="text-lg font-semibold text-slate-900">Bandeja al día</h3>
                <p class="mx-auto mt-2 max-w-md text-sm text-slate-600">No hay solicitudes pendientes de revisión en Dirección de Finanzas.</p>
            </div>
        @endif
    </article>
</div>

@push('modals')
    @foreach($solicitudes as $solicitud)
        <div id="fzAprobar{{ $solicitud->id }}" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/50 p-4" role="dialog" aria-modal="true">
            <div class="w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl" onclick="event.stopPropagation()">
                <form method="POST" action="{{ route('finanzas.solicitudes-baja.aprobar', $solicitud->id) }}">
                    @csrf
                    <div class="flex items-center justify-between bg-slate-900 px-5 py-4">
                        <div>
                            <h3 class="text-base font-semibold text-white">Aprobar solicitud</h3>
                            <p class="mt-0.5 text-xs text-slate-300">Pasa a revisión de Control interno</p>
                        </div>
                        <button type="button" onclick="closeFZAprobar({{ $solicitud->id }})" class="rounded-lg p-1.5 text-slate-300 hover:bg-slate-800 hover:text-white" aria-label="Cerrar">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="space-y-3 p-5">
                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                            <span class="font-semibold text-slate-900">{{ $solicitud->producto->nombre }}</span>
                            <span class="text-slate-500"> · #{{ $solicitud->id }}</span>
                        </div>
                        <div>
                            <label for="obs-aprob-{{ $solicitud->id }}" class="mb-1.5 block text-xs font-semibold text-slate-700">Observaciones <span class="font-normal text-slate-500">(opcional)</span></label>
                            <textarea id="obs-aprob-{{ $solicitud->id }}" name="observaciones_finanzas" rows="3" maxlength="500"
                                      class="w-full resize-none rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                      placeholder="Comentario para Control interno…"></textarea>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-slate-100 bg-slate-50 px-5 py-4">
                        <button type="button" onclick="closeFZAprobar({{ $solicitud->id }})"
                                class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Cancelar
                        </button>
                        <button type="submit"
                                class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                            <i class="fas fa-check mr-1.5 text-xs"></i>Confirmar aprobación
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div id="fzRechazar{{ $solicitud->id }}" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/50 p-4" role="dialog" aria-modal="true">
            <div class="w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl" onclick="event.stopPropagation()">
                <form method="POST" action="{{ route('finanzas.solicitudes-baja.rechazar', $solicitud->id) }}">
                    @csrf
                    <div class="flex items-center justify-between bg-rose-700 px-5 py-4">
                        <div>
                            <h3 class="text-base font-semibold text-white">Rechazar solicitud</h3>
                            <p class="mt-0.5 text-xs text-rose-100">El motivo quedará registrado ante el solicitante</p>
                        </div>
                        <button type="button" onclick="closeFZRechazar({{ $solicitud->id }})" class="rounded-lg p-1.5 text-rose-100 hover:bg-rose-800 hover:text-white" aria-label="Cerrar">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="space-y-3 p-5">
                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                            <span class="font-semibold text-slate-900">{{ $solicitud->producto->nombre }}</span>
                        </div>
                        <div>
                            <label for="obs-rech-{{ $solicitud->id }}" class="mb-1.5 block text-xs font-semibold text-slate-700">Motivo del rechazo <span class="text-rose-600">*</span></label>
                            <textarea id="obs-rech-{{ $solicitud->id }}" name="observaciones_finanzas" rows="3" required maxlength="500"
                                      class="w-full resize-none rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-500/20"
                                      placeholder="Indique el motivo del rechazo…"></textarea>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-slate-100 bg-slate-50 px-5 py-4">
                        <button type="button" onclick="closeFZRechazar({{ $solicitud->id }})"
                                class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Cancelar
                        </button>
                        <button type="submit"
                                class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">
                            <i class="fas fa-times mr-1.5 text-xs"></i>Confirmar rechazo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endpush
@endsection

@push('scripts')
<script>
(function () {
    function openModal(id, prefix) {
        const el = document.getElementById(prefix + id);
        if (!el) return;
        el.classList.remove('hidden');
        el.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }
    function closeModal(id, prefix) {
        const el = document.getElementById(prefix + id);
        if (!el) return;
        el.classList.add('hidden');
        el.classList.remove('flex');
        if (!document.querySelector('[id^="fzAprobar"]:not(.hidden), [id^="fzRechazar"]:not(.hidden)')) {
            document.body.classList.remove('overflow-hidden');
        }
    }
    window.openFZAprobar = function (id) { openModal(id, 'fzAprobar'); };
    window.closeFZAprobar = function (id) { closeModal(id, 'fzAprobar'); };
    window.openFZRechazar = function (id) { openModal(id, 'fzRechazar'); };
    window.closeFZRechazar = function (id) { closeModal(id, 'fzRechazar'); };

    document.querySelectorAll('[id^="fzAprobar"], [id^="fzRechazar"]').forEach(function (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }
        });
    });
})();
</script>
@endpush
