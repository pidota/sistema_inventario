{{-- Tabla + modales. $routeGroup: 'admin-municipal' --}}
@php
    $rg = $routeGroup ?? 'admin-municipal';
    $filtroActivo = $filtro ?? 'pendiente';
@endphp

<div class="flex flex-wrap gap-2">
    @foreach(['pendiente' => 'Pendiente municipal', 'aprobada' => 'Aprobadas', 'rechazada' => 'Rechazadas', 'todas' => 'Todas'] as $valor => $etiqueta)
        <a href="{{ route($rg.'.traspaso-productos.index', ['estado' => $valor]) }}"
           class="inline-flex items-center rounded-xl px-3 py-2 text-xs font-semibold transition sm:text-sm {{ $filtroActivo === $valor ? 'bg-slate-900 text-white ring-1 ring-slate-800 shadow-sm' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}">
            {{ $etiqueta }}
        </a>
    @endforeach
</div>

<article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
    @if($solicitudes->count() > 0)
        <div class="border-b border-slate-100 bg-white px-4 py-3 sm:px-5">
            <div class="flex items-center gap-3">
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-white">
                    <i class="fas fa-right-left text-sm" aria-hidden="true"></i>
                </span>
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Listado de traspasos</h3>
                    <p class="text-xs text-slate-500">Filtro: {{ ['pendiente' => 'Pendiente municipal', 'aprobada' => 'Aprobadas', 'rechazada' => 'Rechazadas', 'todas' => 'Todas'][$filtroActivo] ?? $filtroActivo }}</p>
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full border-collapse text-[13px] leading-snug text-slate-800">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-slate-600">
                        <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide whitespace-nowrap">Fecha</th>
                        <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide">Producto</th>
                        <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide">Origen</th>
                        <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide">Destino</th>
                        <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide min-w-[8rem]">Motivo</th>
                        <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide">Estado</th>
                        <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($solicitudes as $s)
                        <tr class="{{ $s->estado === 'pendiente' ? 'border-l-4 border-l-amber-500' : 'border-l-4 border-l-transparent' }} {{ $loop->even ? 'bg-slate-50/40' : 'bg-white' }} transition-colors hover:bg-indigo-50/40">
                            <td class="whitespace-nowrap px-4 py-3.5 align-top tabular-nums text-[11px] text-slate-700">{{ $s->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3.5 align-top">
                                <div class="flex items-start gap-2">
                                    <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-600 ring-1 ring-slate-200/80">
                                        <i class="fas fa-box text-xs" aria-hidden="true"></i>
                                    </span>
                                    <div class="min-w-0">
                                        <span class="text-[10px] font-mono tabular-nums text-slate-400">#{{ $s->id }}</span>
                                        <div class="font-semibold text-slate-900 leading-tight">{{ $s->producto->nombre ?? '—' }}</div>
                                        @if($s->producto && $s->producto->codigo_barras)
                                            <div class="text-[11px] text-slate-500">{{ $s->producto->codigo_barras }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 align-top text-xs font-medium text-slate-900">{{ $s->oficinaOrigen->nombre ?? '—' }}</td>
                            <td class="px-4 py-3.5 align-top text-xs font-medium text-slate-900">{{ $s->oficinaDestino->nombre ?? '—' }}</td>
                            <td class="max-w-xs px-4 py-3.5 align-top text-xs text-slate-700">
                                <p class="line-clamp-2 leading-relaxed" title="{{ $s->motivo ?? '' }}">{{ $s->motivo ?? '—' }}</p>
                            </td>
                            <td class="px-4 py-3.5 align-top text-center">{!! $s->estado_badge !!}</td>
                            <td class="px-4 py-3.5 align-middle text-center">
                                @if($s->estado === 'pendiente')
                                    <div class="inline-flex flex-wrap items-center justify-center gap-1.5">
                                        <button type="button"
                                                onclick="openTraspasoMunAprobarModal({{ $s->id }})"
                                                class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-emerald-700">
                                            <i class="fas fa-check text-[11px]" aria-hidden="true"></i>
                                            Aprobar
                                        </button>
                                        <button type="button"
                                                onclick="openTraspasoMunRechazarModal({{ $s->id }})"
                                                class="inline-flex items-center gap-1.5 rounded-xl bg-rose-600 px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-rose-700">
                                            <i class="fas fa-times text-[11px]" aria-hidden="true"></i>
                                            Rechazar
                                        </button>
                                    </div>
                                @else
                                    <div class="text-left text-xs text-slate-600 sm:text-center">
                                        @if($s->autorizadoPor)
                                            <div class="font-medium text-slate-800">{{ $s->autorizadoPor->name }}</div>
                                        @endif
                                        @if($s->procesada_at)
                                            <div class="mt-0.5 tabular-nums text-[11px] text-slate-500">{{ $s->procesada_at->format('d/m/Y H:i') }}</div>
                                        @endif
                                        @if($s->estado === 'rechazada' && $s->observacion_rechazo)
                                            <p class="mt-1 max-w-xs text-[11px] text-rose-800">{{ \Illuminate\Support\Str::limit($s->observacion_rechazo, 80) }}</p>
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 bg-slate-50/50 px-4 py-3">
            {{ $solicitudes->links() }}
        </div>
    @else
        <div class="px-6 py-16 text-center">
            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-500 ring-1 ring-slate-200">
                <i class="fas fa-inbox text-2xl" aria-hidden="true"></i>
            </div>
            <h3 class="text-lg font-semibold text-slate-900">Sin resultados</h3>
            <p class="mx-auto mt-2 max-w-md text-sm text-slate-600">No hay solicitudes de traspaso con el filtro seleccionado.</p>
        </div>
    @endif
</article>

@push('modals')
    @foreach($solicitudes as $s)
        @if($s->estado === 'pendiente')
            <div id="traspasoMunAprobarModal{{ $s->id }}" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/50 p-4 py-8" role="dialog" aria-modal="true">
                <div class="relative flex max-h-[90vh] w-full max-w-lg flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl" onclick="event.stopPropagation()">
                    <form method="POST" action="{{ route($rg.'.traspaso-productos.aprobar', $s) }}" class="flex min-h-0 flex-1 flex-col">
                        @csrf
                        <div class="flex shrink-0 items-center justify-between bg-slate-900 px-5 py-4 text-white">
                            <div>
                                <h3 class="text-base font-semibold">Aprobar traspaso</h3>
                                <p class="mt-0.5 text-xs text-slate-300">El bien quedará en la oficina destino</p>
                            </div>
                            <button type="button" onclick="closeTraspasoMunAprobarModal({{ $s->id }})" class="rounded-lg p-1.5 text-slate-300 hover:bg-slate-800 hover:text-white" aria-label="Cerrar">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="min-h-0 flex-1 space-y-4 overflow-y-auto p-5 text-sm text-slate-700">
                            <div class="space-y-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                <p><span class="font-semibold text-slate-900">Producto:</span> {{ $s->producto->nombre ?? '—' }}</p>
                                <p><span class="font-semibold text-slate-900">Origen:</span> {{ $s->oficinaOrigen->nombre ?? '—' }}</p>
                                <p><span class="font-semibold text-slate-900">Destino:</span> {{ $s->oficinaDestino->nombre ?? '—' }}</p>
                                <p><span class="font-semibold text-slate-900">Motivo:</span> {{ $s->motivo ?? '—' }}</p>
                            </div>
                            <div>
                                <label for="comentario_aprobador_{{ $s->id }}" class="mb-1.5 block text-xs font-semibold text-slate-700">Comentario <span class="font-normal text-slate-500">(opcional)</span></label>
                                <textarea id="comentario_aprobador_{{ $s->id }}" name="comentario_encargado" rows="3" maxlength="1000"
                                          class="w-full resize-none rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                                          placeholder="Observaciones…"></textarea>
                            </div>
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-600">Firma digital</p>
                                @if(Auth::user()->firma)
                                    <p class="mb-2 text-xs text-slate-600">Se registrará tu firma al confirmar.</p>
                                    <div class="flex justify-center rounded-lg border border-slate-200 bg-white p-3">
                                        <img src="{{ asset('storage/firmas/' . Auth::user()->firma) }}" alt="Tu firma" class="max-h-20 max-w-full object-contain">
                                    </div>
                                @else
                                    <p class="text-sm font-medium text-rose-800">Registra tu firma en Mi perfil antes de aprobar.</p>
                                @endif
                            </div>
                        </div>
                        <div class="flex shrink-0 justify-end gap-2 border-t border-slate-100 bg-slate-50 px-5 py-4">
                            <button type="button" onclick="closeTraspasoMunAprobarModal({{ $s->id }})" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancelar</button>
                            @if(Auth::user()->firma)
                                <button type="submit" class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                                    <i class="fas fa-check mr-1.5 text-xs"></i>Confirmar aprobación
                                </button>
                            @else
                                <button type="button" disabled class="cursor-not-allowed rounded-xl bg-slate-300 px-4 py-2 text-sm font-semibold text-white">Sin firma</button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <div id="traspasoMunRechazarModal{{ $s->id }}" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/50 p-4 py-8" role="dialog" aria-modal="true">
                <div class="relative flex max-h-[90vh] w-full max-w-lg flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl" onclick="event.stopPropagation()">
                    <form method="POST" action="{{ route($rg.'.traspaso-productos.rechazar', $s) }}" class="flex min-h-0 flex-1 flex-col">
                        @csrf
                        <div class="flex shrink-0 items-center justify-between bg-rose-700 px-5 py-4 text-white">
                            <div>
                                <h3 class="text-base font-semibold">Rechazar traspaso</h3>
                                <p class="mt-0.5 text-xs text-rose-100">Indique el motivo registrado</p>
                            </div>
                            <button type="button" onclick="closeTraspasoMunRechazarModal({{ $s->id }})" class="rounded-lg p-1.5 text-rose-100 hover:bg-rose-800 hover:text-white" aria-label="Cerrar">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="min-h-0 flex-1 space-y-4 overflow-y-auto p-5 text-sm text-slate-700">
                            <div class="space-y-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                <p><span class="font-semibold text-slate-900">Producto:</span> {{ $s->producto->nombre ?? '—' }}</p>
                                <p><span class="font-semibold text-slate-900">Origen:</span> {{ $s->oficinaOrigen->nombre ?? '—' }}</p>
                                <p><span class="font-semibold text-slate-900">Destino:</span> {{ $s->oficinaDestino->nombre ?? '—' }}</p>
                            </div>
                            <div>
                                <label for="observacion_rechazo_mun_{{ $s->id }}" class="mb-1.5 block text-xs font-semibold text-slate-700">Motivo del rechazo <span class="text-rose-600">*</span></label>
                                <textarea id="observacion_rechazo_mun_{{ $s->id }}" name="observacion_rechazo" rows="4" maxlength="1000" required minlength="3"
                                          class="w-full resize-none rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-500/20"
                                          placeholder="Indique el motivo…"></textarea>
                            </div>
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-600">Firma digital</p>
                                @if(Auth::user()->firma)
                                    <div class="flex justify-center rounded-lg border border-slate-200 bg-white p-3">
                                        <img src="{{ asset('storage/firmas/' . Auth::user()->firma) }}" alt="Tu firma" class="max-h-20 max-w-full object-contain">
                                    </div>
                                @else
                                    <p class="text-sm font-medium text-rose-800">Registra tu firma en Mi perfil.</p>
                                @endif
                            </div>
                        </div>
                        <div class="flex shrink-0 justify-end gap-2 border-t border-slate-100 bg-slate-50 px-5 py-4">
                            <button type="button" onclick="closeTraspasoMunRechazarModal({{ $s->id }})" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancelar</button>
                            @if(Auth::user()->firma)
                                <button type="submit" class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">
                                    <i class="fas fa-times mr-1.5 text-xs"></i>Confirmar rechazo
                                </button>
                            @else
                                <button type="button" disabled class="cursor-not-allowed rounded-xl bg-slate-300 px-4 py-2 text-sm font-semibold text-white">Sin firma</button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @endforeach
@endpush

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
        document.body.classList.remove('overflow-hidden');
    }
    window.openTraspasoMunAprobarModal = function (id) { openModal(id, 'traspasoMunAprobarModal'); };
    window.closeTraspasoMunAprobarModal = function (id) { closeModal(id, 'traspasoMunAprobarModal'); };
    window.openTraspasoMunRechazarModal = function (id) { openModal(id, 'traspasoMunRechazarModal'); };
    window.closeTraspasoMunRechazarModal = function (id) { closeModal(id, 'traspasoMunRechazarModal'); };

    document.querySelectorAll('[id^="traspasoMunAprobarModal"], [id^="traspasoMunRechazarModal"]').forEach(function (modal) {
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
