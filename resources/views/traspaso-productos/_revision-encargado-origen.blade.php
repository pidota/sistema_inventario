@php
    $aprobarRoute = $rolPrefix . '.traspaso-productos.aprobar-encargado';
    $rechazarRoute = $rolPrefix . '.traspaso-productos.rechazar-encargado';
@endphp

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:px-5">
        <h1 class="text-xl font-semibold text-slate-900">Revisión de traspasos</h1>
        <p class="mt-1 text-sm text-slate-600">{{ $solicitudes->total() }} solicitud{{ $solicitudes->total() === 1 ? '' : 'es' }} pendiente{{ $solicitudes->total() === 1 ? '' : 's' }} de tu oficina</p>
    </div>

    @if($solicitudes->isEmpty())
        <div class="px-6 py-16 text-center text-slate-500">
            <i class="fas fa-inbox text-3xl text-slate-300"></i>
            <p class="mt-3 font-medium text-slate-800">Sin solicitudes por revisar</p>
            <p class="mt-1 text-sm">Cuando un funcionario solicite un traspaso desde tu oficina, aparecerá aquí.</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-4 py-2.5 text-left">Fecha / Solicitante</th>
                        <th class="px-4 py-2.5 text-left">Producto</th>
                        <th class="px-4 py-2.5 text-left">Destino</th>
                        <th class="px-4 py-2.5 text-left">Motivo</th>
                        <th class="px-4 py-2.5 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($solicitudes as $solicitud)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 align-top">
                                <div class="text-xs text-slate-500 tabular-nums">{{ $solicitud->created_at->format('d/m/Y H:i') }}</div>
                                <div class="mt-1 font-medium text-slate-900">{{ $solicitud->usuarioSolicitante?->name ?? '—' }}</div>
                                <div class="text-xs text-slate-500">{{ $solicitud->oficinaOrigen?->etiqueta() ?? '—' }}</div>
                            </td>
                            <td class="px-4 py-3 align-top">
                                <div class="font-semibold text-slate-900">{{ $solicitud->producto->nombre ?? '—' }}</div>
                                @if($solicitud->producto?->codigo_barras)
                                    <div class="text-xs text-slate-500">{{ $solicitud->producto->codigo_barras }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 align-top text-slate-700">{{ $solicitud->oficinaDestino?->etiqueta() ?? $solicitud->oficinaDestino?->nombre ?? '—' }}</td>
                            <td class="px-4 py-3 align-top text-xs text-slate-700 max-w-xs">
                                <p class="line-clamp-3">{{ $solicitud->motivo ?? '—' }}</p>
                            </td>
                            <td class="px-4 py-3 align-middle text-center">
                                <div class="inline-flex flex-wrap justify-center gap-1.5">
                                    <button type="button" onclick="openTraspasoEncAprobar({{ $solicitud->id }})"
                                            class="rounded-xl bg-emerald-600 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-700">
                                        <i class="fas fa-check mr-1"></i> Enviar a municipal
                                    </button>
                                    <button type="button" onclick="openTraspasoEncRechazar({{ $solicitud->id }})"
                                            class="rounded-xl bg-rose-600 px-3 py-2 text-xs font-semibold text-white hover:bg-rose-700">
                                        <i class="fas fa-times mr-1"></i> Rechazar
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-4 py-3">
            {{ $solicitudes->links() }}
        </div>
    @endif
</div>

@foreach($solicitudes as $solicitud)
    <div id="traspasoEncAprobar{{ $solicitud->id }}" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm" onclick="closeTraspasoEncAprobar({{ $solicitud->id }})">
        <div class="w-full max-w-md overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl" onclick="event.stopPropagation()">
            <form method="POST" action="{{ route($aprobarRoute, $solicitud->id) }}">
                @csrf
                <div class="bg-emerald-700 px-4 py-3 text-white">
                    <h3 class="text-sm font-semibold">Enviar a administración municipal</h3>
                    <p class="text-[11px] text-emerald-100">{{ $solicitud->producto->nombre ?? 'Producto' }}</p>
                </div>
                <div class="space-y-3 p-4">
                    <div class="rounded-lg border border-slate-200 bg-slate-50 p-3 text-xs text-slate-700">
                        <p><span class="font-semibold">Solicitante:</span> {{ $solicitud->usuarioSolicitante?->name }}</p>
                        <p class="mt-1"><span class="font-semibold">Destino:</span> {{ $solicitud->oficinaDestino?->nombre }}</p>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Comentario (opcional)</label>
                        <textarea name="comentario_revision_encargado" rows="2" maxlength="1000"
                                  class="w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-sm"></textarea>
                    </div>
                </div>
                <div class="flex justify-end gap-2 border-t border-slate-200 bg-slate-50 px-4 py-3">
                    <button type="button" onclick="closeTraspasoEncAprobar({{ $solicitud->id }})" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700">Cancelar</button>
                    <button type="submit" class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">Confirmar</button>
                </div>
            </form>
        </div>
    </div>

    <div id="traspasoEncRechazar{{ $solicitud->id }}" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm" onclick="closeTraspasoEncRechazar({{ $solicitud->id }})">
        <div class="w-full max-w-md overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl" onclick="event.stopPropagation()">
            <form method="POST" action="{{ route($rechazarRoute, $solicitud->id) }}">
                @csrf
                <div class="bg-rose-700 px-4 py-3 text-white">
                    <h3 class="text-sm font-semibold">Rechazar solicitud</h3>
                </div>
                <div class="p-4">
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Motivo <span class="text-rose-600">*</span></label>
                    <textarea name="observacion_rechazo" rows="3" required maxlength="1000"
                              class="w-full rounded-lg border border-slate-200 px-2.5 py-1.5 text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-2 border-t border-slate-200 bg-slate-50 px-4 py-3">
                    <button type="button" onclick="closeTraspasoEncRechazar({{ $solicitud->id }})" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700">Cancelar</button>
                    <button type="submit" class="rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white">Rechazar</button>
                </div>
            </form>
        </div>
    </div>
@endforeach

<script>
function openTraspasoEncAprobar(id) {
    const el = document.getElementById('traspasoEncAprobar' + id);
    if (el) { el.classList.remove('hidden'); el.classList.add('flex'); }
}
function closeTraspasoEncAprobar(id) {
    const el = document.getElementById('traspasoEncAprobar' + id);
    if (el) { el.classList.add('hidden'); el.classList.remove('flex'); }
}
function openTraspasoEncRechazar(id) {
    const el = document.getElementById('traspasoEncRechazar' + id);
    if (el) { el.classList.remove('hidden'); el.classList.add('flex'); }
}
function closeTraspasoEncRechazar(id) {
    const el = document.getElementById('traspasoEncRechazar' + id);
    if (el) { el.classList.add('hidden'); el.classList.remove('flex'); }
}
</script>
