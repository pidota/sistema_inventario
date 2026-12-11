@extends('layouts.revisor-bajas')

@section('title', 'Solicitudes de baja · Control interno')
@section('revisor-brand-title', 'Control interno')
@section('revisor-brand-subtitle', 'Autorización patrimonial de bajas')
@section('page-heading', 'Solicitudes de baja')

@section('revisor-sidebar-nav')
    <a href="{{ route('control-interno.solicitudes-baja.index') }}"
       class="w-full flex items-center gap-2 px-4 py-2.5 rounded-lg border-l-4 shadow-lg text-left transition-all duration-200 {{ request()->routeIs('control-interno.solicitudes-baja.index') ? 'bg-white bg-opacity-20 border-white text-white shadow-xl' : 'bg-gray-800 bg-opacity-70 border-gray-300 text-white text-opacity-95 hover:bg-opacity-90' }}">
        <span class="font-bold uppercase tracking-wider text-xs flex items-center">
            <i class="fas fa-clipboard-check mr-2 text-white" aria-hidden="true"></i>
            Solicitudes pendientes
        </span>
    </a>
@endsection

@section('content')
@php
    $totalPendientes = $solicitudes->count();
@endphp
<div class="min-w-0 space-y-4 pb-2">
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="min-w-0">
                <div class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                    <i class="fas fa-shield-halved mr-1.5 text-slate-500 text-[10px]"></i>
                    Control interno
                </div>
                <h2 class="mt-2 text-xl font-semibold leading-tight text-slate-900 sm:text-2xl">Bandeja de solicitudes de baja</h2>
                <p class="mt-1 max-w-2xl text-xs leading-snug text-slate-600 sm:text-sm">
                    Al autorizar, el bien pasa a <strong class="font-semibold text-slate-800">pendiente decreto de baja</strong>. Inventario conserva la vista solo para trazabilidad.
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

    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        @if($solicitudes->count() > 0)
            <div class="border-b border-slate-100 bg-white px-4 py-3 sm:px-5">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-white">
                        <i class="fas fa-table-list text-sm" aria-hidden="true"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Solicitudes en etapa Control interno</h3>
                        <p class="text-xs text-slate-500">Ya revisadas por Finanzas. Confirme o rechace la baja patrimonial.</p>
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
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide">Finanzas</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide whitespace-nowrap">Fechas</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide min-w-[9rem]">Motivo</th>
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
                                <td class="px-4 py-3.5 align-top text-xs text-slate-700">
                                    @if($solicitud->finanzasRevisor)
                                        <div class="font-medium text-slate-900">{{ $solicitud->finanzasRevisor->name }}</div>
                                        @if($solicitud->fecha_revision_finanzas)
                                            <div class="mt-0.5 tabular-nums text-[11px] text-slate-500">{{ \Carbon\Carbon::parse($solicitud->fecha_revision_finanzas)->format('d/m/Y') }}</div>
                                        @endif
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 align-top whitespace-nowrap text-[11px] tabular-nums text-slate-700">
                                    <div><span class="text-slate-400">Envío:</span> {{ $solicitud->created_at->format('d/m/Y H:i') }}</div>
                                    <div class="mt-0.5"><span class="text-slate-400">Baja:</span> {{ $solicitud->fecha_solicitud?->format('d/m/Y') ?? '—' }}</div>
                                </td>
                                <td class="px-4 py-3.5 align-top text-xs text-slate-700">
                                    <p class="line-clamp-3 max-w-xs leading-relaxed" title="{{ $solicitud->motivo_solicitud }}">{{ $solicitud->motivo_solicitud }}</p>
                                    @if(filled($solicitud->observaciones_finanzas))
                                        <p class="mt-1.5 text-[11px] text-slate-500" title="{{ $solicitud->observaciones_finanzas }}">
                                            <span class="font-semibold text-slate-600">Finanzas:</span> {{ \Illuminate\Support\Str::limit($solicitud->observaciones_finanzas, 60) }}
                                        </p>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 align-middle text-center">
                                    <div class="inline-flex flex-wrap items-center justify-center gap-1.5">
                                        <button type="button"
                                                class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-emerald-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2"
                                                onclick="openCIAprobar({{ $solicitud->id }})">
                                            <i class="fas fa-check text-[11px]" aria-hidden="true"></i>
                                            Autorizar
                                        </button>
                                        <button type="button"
                                                class="inline-flex items-center gap-1.5 rounded-xl bg-rose-600 px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-rose-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 focus-visible:ring-offset-2"
                                                onclick="openCIRechazar({{ $solicitud->id }})">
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
                <p class="mx-auto mt-2 max-w-md text-sm text-slate-600">No hay solicitudes pendientes de revisión en Control interno.</p>
            </div>
        @endif
    </article>
</div>

@push('modals')
    @foreach($solicitudes as $solicitud)
        <div id="ciaAprobar{{ $solicitud->id }}" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/50 p-4" role="dialog" aria-modal="true">
            <div class="w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl" onclick="event.stopPropagation()">
                <form method="POST" action="{{ route('control-interno.solicitudes-baja.aprobar', $solicitud->id) }}">
                    @csrf
                    <div class="flex items-center justify-between bg-slate-900 px-5 py-4">
                        <div>
                            <h3 class="text-base font-semibold text-white">Autorizar baja patrimonial</h3>
                            <p class="mt-0.5 text-xs text-slate-300">El bien quedará en pendiente decreto de baja</p>
                        </div>
                        <button type="button" onclick="closeCIAprobar({{ $solicitud->id }})" class="rounded-lg p-1.5 text-slate-300 hover:bg-slate-800 hover:text-white" aria-label="Cerrar">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="space-y-3 p-5">
                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                            <span class="font-semibold text-slate-900">{{ $solicitud->producto->nombre }}</span>
                            <span class="text-slate-500"> · #{{ $solicitud->id }}</span>
                        </div>
                        <div class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-900">
                            La solicitud se cerrará y el patrimonio quedará alineado con la baja administrativa.
                        </div>
                        <div>
                            <label for="obs-ci-aprob-{{ $solicitud->id }}" class="mb-1.5 block text-xs font-semibold text-slate-700">Observaciones <span class="font-normal text-slate-500">(opcional)</span></label>
                            <textarea id="obs-ci-aprob-{{ $solicitud->id }}" name="observaciones_control_interno" rows="3" maxlength="500"
                                      class="w-full resize-none rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                      placeholder="Comentario de autorización…"></textarea>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-slate-100 bg-slate-50 px-5 py-4">
                        <button type="button" onclick="closeCIAprobar({{ $solicitud->id }})"
                                class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Cancelar
                        </button>
                        <button type="submit" class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                            <i class="fas fa-check mr-1.5 text-xs"></i>Confirmar autorización
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div id="ciRechazar{{ $solicitud->id }}" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/50 p-4" role="dialog" aria-modal="true">
            <div class="w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl" onclick="event.stopPropagation()">
                <form method="POST" action="{{ route('control-interno.solicitudes-baja.rechazar', $solicitud->id) }}">
                    @csrf
                    <div class="flex items-center justify-between bg-rose-700 px-5 py-4">
                        <div>
                            <h3 class="text-base font-semibold text-white">Rechazar solicitud</h3>
                            <p class="mt-0.5 text-xs text-rose-100">El motivo quedará registrado ante el solicitante</p>
                        </div>
                        <button type="button" onclick="closeCIRechazar({{ $solicitud->id }})" class="rounded-lg p-1.5 text-rose-100 hover:bg-rose-800 hover:text-white" aria-label="Cerrar">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="space-y-3 p-5">
                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                            <span class="font-semibold text-slate-900">{{ $solicitud->producto->nombre }}</span>
                        </div>
                        <div>
                            <label for="obs-ci-rech-{{ $solicitud->id }}" class="mb-1.5 block text-xs font-semibold text-slate-700">Motivo del rechazo <span class="text-rose-600">*</span></label>
                            <textarea id="obs-ci-rech-{{ $solicitud->id }}" name="observaciones_control_interno" rows="3" required maxlength="500"
                                      class="w-full resize-none rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-500/20"
                                      placeholder="Indique el motivo del rechazo…"></textarea>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 border-t border-slate-100 bg-slate-50 px-5 py-4">
                        <button type="button" onclick="closeCIRechazar({{ $solicitud->id }})"
                                class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Cancelar
                        </button>
                        <button type="submit" class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">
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
        if (!document.querySelector('[id^="ciaAprobar"]:not(.hidden), [id^="ciRechazar"]:not(.hidden)')) {
            document.body.classList.remove('overflow-hidden');
        }
    }
    window.openCIAprobar = function (id) { openModal(id, 'ciaAprobar'); };
    window.closeCIAprobar = function (id) { closeModal(id, 'ciaAprobar'); };
    window.openCIRechazar = function (id) { openModal(id, 'ciRechazar'); };
    window.closeCIRechazar = function (id) { closeModal(id, 'ciRechazar'); };

    document.querySelectorAll('[id^="ciaAprobar"], [id^="ciRechazar"]').forEach(function (modal) {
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
