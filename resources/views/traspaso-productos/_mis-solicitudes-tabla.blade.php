{{-- Mensajes flash: el layout (funcionario/director/inventario) ya los muestra arriba del @yield --}}
<div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm ring-1 ring-slate-100">
    @if($solicitudes->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-900 text-left text-xs font-bold uppercase tracking-wide text-white">
                    <tr>
                        <th class="px-4 py-3">Fecha</th>
                        <th class="px-4 py-3">Producto</th>
                        <th class="px-4 py-3">Destino</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white text-slate-800">
                    @foreach($solicitudes as $s)
                        <tr class="hover:bg-slate-50/80">
                            <td class="whitespace-nowrap px-4 py-3 tabular-nums text-slate-600">{{ $s->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3">
                                <span class="font-semibold text-slate-900">{{ $s->producto->nombre ?? '—' }}</span>
                                @if($s->producto && $s->producto->codigo_barras)
                                    <div class="text-xs text-slate-500">{{ $s->producto->codigo_barras }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $s->oficinaDestino->nombre ?? '—' }}</td>
                            <td class="px-4 py-3">{!! $s->estado_badge !!}</td>
                            <td class="px-4 py-3 text-right">
                                @if($s->estado === 'pendiente_encargado')
                                    <span class="text-xs text-slate-500">Pendiente de tu encargado de oficina</span>
                                @elseif($s->estado === 'pendiente')
                                    <span class="text-xs text-slate-500">Pendiente de autorización municipal</span>
                                @else
                                    <button type="button"
                                            onclick="openTraspasoResolucionModal({{ $s->id }})"
                                            class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                        <i class="fas fa-eye" aria-hidden="true"></i>
                                        Ver resolución
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-4 py-3">
            {{ $solicitudes->links() }}
        </div>
    @else
        <div class="px-6 py-12 text-center text-sm text-slate-600">
            No has enviado solicitudes de traspaso todavía.
        </div>
    @endif
</div>

@foreach($solicitudes as $s)
    @if(! in_array($s->estado, ['pendiente', 'pendiente_encargado'], true))
        <div id="traspasoResolucionModal{{ $s->id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 py-8">
            <div class="relative flex max-h-[90vh] w-full max-w-lg flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl">
                <div class="flex shrink-0 items-center justify-between border-b border-slate-100 bg-slate-900 px-5 py-4 text-white">
                    <h3 class="text-base font-semibold">Resolución</h3>
                    <button type="button" onclick="closeTraspasoResolucionModal({{ $s->id }})" class="rounded-lg p-1 hover:bg-white/10" aria-label="Cerrar">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="min-h-0 flex-1 space-y-4 overflow-y-auto p-5 text-sm text-slate-700">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-semibold uppercase tracking-wide text-slate-500">Estado</span>
                        {!! $s->estado_badge !!}
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 space-y-2">
                        <p><span class="font-semibold text-slate-900">Producto:</span> {{ $s->producto->nombre ?? '—' }}</p>
                        <p><span class="font-semibold text-slate-900">Motivo de tu solicitud:</span> {{ $s->motivo ?? '—' }}</p>
                        @if($s->procesada_at)
                            <p class="tabular-nums"><span class="font-semibold text-slate-900">Fecha resolución:</span> {{ $s->procesada_at->format('d/m/Y H:i') }}</p>
                        @endif
                        @if($s->autorizadoPor)
                            <p><span class="font-semibold text-slate-900">Autorizó / resolvió:</span> {{ $s->autorizadoPor->name }}</p>
                        @endif
                    </div>
                    @if($s->estado === 'aprobada' && $s->comentario_encargado)
                        <div>
                            <p class="mb-1 text-xs font-semibold uppercase tracking-wide text-slate-600">Comentario al autorizar</p>
                            <p class="rounded-xl border border-emerald-100 bg-emerald-50/80 p-3 text-slate-800">{{ $s->comentario_encargado }}</p>
                        </div>
                    @endif
                    @if($s->estado === 'rechazada' && $s->observacion_rechazo)
                        <div>
                            <p class="mb-1 text-xs font-semibold uppercase tracking-wide text-slate-600">Motivo del rechazo</p>
                            <p class="rounded-xl border border-rose-100 bg-rose-50 p-3 text-rose-900">{{ $s->observacion_rechazo }}</p>
                        </div>
                    @endif
                    @if($s->firma_encargado)
                        <div>
                            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-600">Firma de autorización</p>
                            <div class="flex justify-center rounded-xl border border-slate-200 bg-white p-4">
                                <img src="{{ asset('storage/firmas/' . $s->firma_encargado) }}" alt="Firma de autorización" class="max-h-24 max-w-full object-contain">
                            </div>
                        </div>
                    @else
                        <p class="text-xs text-slate-500">No se registró imagen de firma en esta resolución.</p>
                    @endif
                </div>
                <div class="flex shrink-0 justify-end border-t border-slate-100 bg-slate-50 px-5 py-4">
                    <button type="button" onclick="closeTraspasoResolucionModal({{ $s->id }})" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Cerrar</button>
                </div>
            </div>
        </div>
    @endif
@endforeach

<script>
    function openTraspasoResolucionModal(id) {
        const el = document.getElementById('traspasoResolucionModal' + id);
        if (el) { el.classList.remove('hidden'); el.classList.add('flex'); }
    }
    function closeTraspasoResolucionModal(id) {
        const el = document.getElementById('traspasoResolucionModal' + id);
        if (el) { el.classList.add('hidden'); el.classList.remove('flex'); }
    }
    document.addEventListener('click', function (e) {
        const t = e.target;
        if (!(t instanceof Element)) return;
        if (t.classList.contains('fixed') && t.classList.contains('inset-0') && t.id && t.id.startsWith('traspasoResolucionModal')) {
            t.classList.add('hidden');
            t.classList.remove('flex');
        }
    });
</script>
