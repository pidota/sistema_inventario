@extends('layouts.inventario')

@section('title', 'Consulta de traspasos entre oficinas')
@section('page-title', 'Traspasos entre oficinas')
@section('page-description', 'Traspasos autorizados por administración municipal. Marca como realizado cuando el bien ya fue movido físicamente entre oficinas.')

@section('content')
<div class="min-w-0 space-y-6 pb-8">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            @foreach(['aprobada' => 'Autorizados', 'rechazada' => 'Rechazados', 'todas' => 'Todas'] as $valor => $etiqueta)
                <a href="{{ route('inventario.traspaso-productos.index', ['estado' => $valor]) }}"
                   class="inline-flex items-center rounded-xl px-3 py-2 text-sm font-semibold transition
                   {{ ($filtro ?? 'aprobada') === $valor
                        ? 'bg-slate-900 text-white ring-1 ring-slate-800'
                        : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}">
                    {{ $etiqueta }}
                </a>
            @endforeach
        </div>
        <a href="{{ route('inventario.traspaso-productos.historial') }}"
           class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-800 shadow-sm ring-1 ring-slate-100 hover:bg-slate-50">
            <i class="fas fa-history text-slate-500" aria-hidden="true"></i>
            Solo autorizados (detalle)
        </a>
    </div>

    @if(($filtro ?? 'aprobada') === 'aprobada')
        <div class="flex flex-wrap items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm">
            <span class="text-xs font-semibold uppercase tracking-wide text-slate-500">Traspaso físico:</span>
            @foreach(['' => 'Todos', 'pendiente' => 'Faltan por traspasar', 'realizado' => 'Ya realizados'] as $valorFisico => $etiquetaFisico)
                <a href="{{ route('inventario.traspaso-productos.index', ['estado' => 'aprobada', 'fisico' => $valorFisico ?: null]) }}"
                   class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold transition
                   {{ ($filtroFisico ?? null) === ($valorFisico !== '' ? $valorFisico : null)
                        ? 'bg-slate-900 text-white'
                        : 'border border-slate-200 bg-white text-slate-700 hover:bg-white' }}">
                    {{ $etiquetaFisico }}
                    @if($valorFisico === 'pendiente' && ($pendientesTraspasoFisico ?? 0) > 0)
                        <span class="inline-flex min-w-[1.125rem] items-center justify-center rounded-full bg-amber-400 px-1.5 py-0.5 text-[10px] font-bold text-amber-950">{{ $pendientesTraspasoFisico }}</span>
                    @endif
                </a>
            @endforeach
            <span class="ml-auto hidden text-xs text-slate-500 sm:inline">
                <span class="inline-block h-3 w-3 rounded-sm bg-emerald-100 ring-1 ring-emerald-300 align-middle mr-1"></span>
                Fila verde = traspaso físico hecho
            </span>
        </div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-sm ring-1 ring-slate-100">
        @if($solicitudes->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-900 text-left text-xs font-bold uppercase tracking-wide text-white">
                        <tr>
                            <th class="px-4 py-3">Fecha resolución</th>
                            <th class="px-4 py-3">Producto</th>
                            <th class="px-4 py-3">Origen</th>
                            <th class="px-4 py-3">Destino</th>
                            <th class="px-4 py-3">Motivo</th>
                            <th class="px-4 py-3">Estado</th>
                            <th class="px-4 py-3 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white text-slate-800">
                        @foreach($solicitudes as $s)
                            @php
                                $fisicoRealizado = $s->estado === 'aprobada' && $s->traspaso_fisico_realizado;
                            @endphp
                            <tr class="align-top transition-colors {{ $fisicoRealizado ? 'bg-emerald-50 hover:bg-emerald-100/80 border-l-4 border-l-emerald-500' : 'hover:bg-slate-50/80' }}">
                                <td class="whitespace-nowrap px-4 py-3 tabular-nums text-slate-600">
                                    @if($s->procesada_at)
                                        {{ $s->procesada_at->format('d/m/Y H:i') }}
                                    @else
                                        {{ $s->created_at->format('d/m/Y H:i') }}
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span class="font-semibold text-slate-900">{{ $s->producto->nombre ?? '—' }}</span>
                                    @if($s->producto && $s->producto->codigo_barras)
                                        <div class="text-xs text-slate-500">{{ $s->producto->codigo_barras }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3">{{ $s->oficinaOrigen->nombre ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $s->oficinaDestino->nombre ?? '—' }}</td>
                                <td class="max-w-xs px-4 py-3 text-xs text-slate-600">{{ \Illuminate\Support\Str::limit($s->motivo ?? '—', 120) }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{!! $s->estado_badge !!}</td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                        @if($s->estado === 'aprobada' && ! $s->traspaso_fisico_realizado)
                                            <form method="POST" action="{{ route('inventario.traspaso-productos.realizado', $s->id) }}" class="inline"
                                                  onsubmit="return confirm('¿Confirmas que el producto ya fue traspasado físicamente entre oficinas?');">
                                                @csrf
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1 rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700">
                                                    <i class="fas fa-check" aria-hidden="true"></i>
                                                    Realizado
                                                </button>
                                            </form>
                                        @elseif($fisicoRealizado)
                                            <span class="inline-flex items-center gap-1 rounded-lg bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-800 ring-1 ring-emerald-200">
                                                <i class="fas fa-check-circle" aria-hidden="true"></i>
                                                Realizado
                                            </span>
                                        @endif
                                        <button type="button"
                                                onclick="openTraspasoInvDetalleModal({{ $s->id }})"
                                                class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                            <i class="fas fa-eye" aria-hidden="true"></i>
                                            Ver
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
        @else
            <div class="px-6 py-12 text-center text-sm text-slate-600">
                No hay registros con este filtro. Los traspasos autorizados por administración municipal aparecerán aquí.
            </div>
        @endif
    </div>
</div>

@foreach($solicitudes as $s)
    <div id="traspasoInvDetalleModal{{ $s->id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 py-8">
        <div class="relative flex max-h-[90vh] w-full max-w-lg flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl">
            <div class="flex shrink-0 items-center justify-between border-b border-slate-100 bg-slate-900 px-5 py-4 text-white">
                <h3 class="text-base font-semibold">Detalle del traspaso</h3>
                <button type="button" onclick="closeTraspasoInvDetalleModal({{ $s->id }})" class="rounded-lg p-1 hover:bg-white/10" aria-label="Cerrar">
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
                    @if($s->producto && $s->producto->codigo_barras)
                        <p class="text-xs text-slate-600"><span class="font-semibold text-slate-900">Código:</span> {{ $s->producto->codigo_barras }}</p>
                    @endif
                    <p><span class="font-semibold text-slate-900">Origen:</span> {{ $s->oficinaOrigen->nombre ?? '—' }}</p>
                    <p><span class="font-semibold text-slate-900">Destino:</span> {{ $s->oficinaDestino->nombre ?? '—' }}</p>
                    <p><span class="font-semibold text-slate-900">Motivo de la solicitud:</span> {{ $s->motivo ?? '—' }}</p>
                    <p class="tabular-nums">
                        <span class="font-semibold text-slate-900">Fecha de resolución:</span>
                        @if($s->procesada_at)
                            {{ $s->procesada_at->format('d/m/Y H:i') }}
                        @else
                            —
                        @endif
                    </p>
                    @if($s->autorizadoPor)
                        <p><span class="font-semibold text-slate-900">Autorizó / resolvió:</span> {{ $s->autorizadoPor->name }}</p>
                    @endif
                    @if($s->traspaso_fisico_realizado)
                        <p class="text-emerald-800">
                            <span class="font-semibold text-slate-900">Traspaso físico:</span>
                            Realizado
                            @if($s->traspaso_fisico_realizado_at)
                                el {{ $s->traspaso_fisico_realizado_at->format('d/m/Y H:i') }}
                            @endif
                            @if($s->traspasoFisicoRealizadoPor)
                                por {{ $s->traspasoFisicoRealizadoPor->name }}
                            @endif
                        </p>
                    @endif
                </div>
                @if($s->estado === 'aprobada' && $s->comentario_encargado)
                    <div>
                        <p class="mb-1 text-xs font-semibold uppercase tracking-wide text-slate-600">Comentario</p>
                        <p class="rounded-xl border border-emerald-100 bg-emerald-50/80 p-3 text-slate-800 whitespace-pre-wrap">{{ $s->comentario_encargado }}</p>
                    </div>
                @endif
                @if($s->estado === 'rechazada' && $s->observacion_rechazo)
                    <div>
                        <p class="mb-1 text-xs font-semibold uppercase tracking-wide text-slate-600">Motivo del rechazo</p>
                        <p class="rounded-xl border border-rose-100 bg-rose-50/80 p-3 text-slate-800 whitespace-pre-wrap">{{ $s->observacion_rechazo }}</p>
                    </div>
                @endif
                <div>
                    <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-600">Firma registrada en la resolución</p>
                    @if($s->firma_encargado)
                        <div class="flex justify-center rounded-xl border border-slate-200 bg-white p-4">
                            <img src="{{ asset('storage/firmas/' . $s->firma_encargado) }}" alt="Firma" class="max-h-32 max-w-full object-contain">
                        </div>
                    @else
                        <p class="text-xs text-slate-500">Sin imagen de firma en este registro.</p>
                    @endif
                </div>
            </div>
            <div class="flex shrink-0 justify-end border-t border-slate-100 bg-slate-50 px-5 py-4">
                <button type="button" onclick="closeTraspasoInvDetalleModal({{ $s->id }})" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100">Cerrar</button>
            </div>
        </div>
    </div>
@endforeach
@endsection

@push('scripts')
<script>
    function openTraspasoInvDetalleModal(id) {
        const el = document.getElementById('traspasoInvDetalleModal' + id);
        if (el) { el.classList.remove('hidden'); el.classList.add('flex'); }
    }
    function closeTraspasoInvDetalleModal(id) {
        const el = document.getElementById('traspasoInvDetalleModal' + id);
        if (el) { el.classList.add('hidden'); el.classList.remove('flex'); }
    }
    document.addEventListener('click', function (e) {
        const t = e.target;
        if (!(t instanceof Element)) return;
        if (t.classList.contains('fixed') && t.classList.contains('inset-0') && t.id && t.id.startsWith('traspasoInvDetalleModal')) {
            t.classList.add('hidden');
            t.classList.remove('flex');
        }
    });
</script>
@endpush
