@extends('layouts.inventario')

@section('title', 'Solicitudes de producto')
@section('page-title', 'Solicitudes de producto')
@section('page-description', 'Pedidos de adquisición visibles para inventario: en compra, recibidos y ya ingresados.')

@section('content')
<div class="min-w-0 space-y-4 pb-2">
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="min-w-0">
                <div class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                    <i class="fas fa-cart-shopping mr-1.5 text-slate-500 text-[10px]"></i>
                    Encargado inventario
                </div>
                <h2 class="mt-2 text-xl font-semibold leading-tight text-slate-900 sm:text-2xl">Solicitudes de producto</h2>
                <p class="mt-1 max-w-3xl text-xs leading-snug text-slate-600 sm:text-sm">
                    Cuando el usuario marca <strong>Recibido</strong>, debes registrar el bien en inventario y luego marcar la solicitud como ingresada.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                @if(($contadores['recibida'] ?? 0) > 0)
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm">
                        <i class="fas fa-box-open text-[10px] opacity-80"></i>
                        {{ $contadores['recibida'] }} por ingresar
                    </span>
                @endif
                <a href="{{ route('inventario.productos.create') }}"
                   class="inline-flex items-center gap-2 rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-800">
                    <i class="fas fa-plus text-[10px]"></i> Registrar producto
                </a>
            </div>
        </div>

        <div class="flex flex-wrap gap-2 border-b border-slate-100 px-4 py-3 sm:px-5">
            @php
                $tabs = [
                    '' => ['label' => 'Todas', 'count' => array_sum($contadores)],
                    'recibida' => ['label' => 'Recibidas', 'count' => $contadores['recibida']],
                    'en_adquisiciones' => ['label' => 'En Adquisiciones', 'count' => $contadores['en_adquisiciones']],
                    'ingresada' => ['label' => 'Ingresadas', 'count' => $contadores['ingresada']],
                ];
            @endphp
            @foreach($tabs as $estado => $tab)
                <a href="{{ route('inventario.solicitud-adquisicion.index', $estado !== '' ? ['estado' => $estado] : []) }}"
                   class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-semibold transition
                          {{ $filtro === $estado ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}">
                    {{ $tab['label'] }}
                    <span class="tabular-nums opacity-80">{{ $tab['count'] }}</span>
                </a>
            @endforeach
        </div>
    </div>

    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-4 py-2.5 text-left font-semibold">Solicitud</th>
                        <th class="px-4 py-2.5 text-left font-semibold">Solicitante</th>
                        <th class="px-4 py-2.5 text-left font-semibold">Oficina</th>
                        <th class="px-4 py-2.5 text-left font-semibold">Estado</th>
                        <th class="px-4 py-2.5 text-left font-semibold">Fechas</th>
                        <th class="px-4 py-2.5 text-center font-semibold">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($solicitudes as $solicitud)
                        @php
                            $borde = match ($solicitud->estado) {
                                'recibida' => 'border-l-emerald-500',
                                'en_adquisiciones' => 'border-l-blue-500',
                                'ingresada' => 'border-l-slate-400',
                                default => 'border-l-slate-300',
                            };
                            $badge = match ($solicitud->estado) {
                                'recibida' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                'en_adquisiciones' => 'bg-blue-50 text-blue-800 border-blue-200',
                                'ingresada' => 'bg-slate-50 text-slate-700 border-slate-200',
                                default => 'bg-slate-50 text-slate-700 border-slate-200',
                            };
                        @endphp
                        <tr class="border-l-4 {{ $borde }} {{ $solicitud->tieneOrdenCompra() ? 'bg-emerald-50/60' : 'hover:bg-slate-50/70' }}">
                            <td class="px-4 py-3 align-top">
                                <div class="flex items-start gap-3">
                                    @if($solicitud->urlFotoProducto())
                                        <img src="{{ $solicitud->urlFotoProducto() }}" alt=""
                                             class="h-12 w-12 rounded-lg border border-slate-200 object-cover bg-slate-100">
                                    @endif
                                    <div class="min-w-0">
                                        <div class="font-mono text-xs text-slate-500">{{ $solicitud->numero }}</div>
                                        <div class="font-semibold text-slate-900">{{ $solicitud->descripcion_producto }}</div>
                                        <div class="text-xs text-slate-500">Cantidad: {{ $solicitud->cantidadEtiqueta() }} · {{ $solicitud->etiquetaDestinoCompra() }}</div>
                                        @if($solicitud->tieneOrdenCompra())
                                            <span class="mt-1 inline-flex rounded-full bg-emerald-600 px-2 py-0.5 text-[10px] font-semibold text-white">
                                                OC {{ $solicitud->ordenCompra?->numero_orden ?? '' }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 align-top">
                                <div class="font-medium text-slate-900">{{ $solicitud->usuarioSolicitante->name ?? '—' }}</div>
                                <div class="text-xs text-slate-500">{{ $solicitud->departamento->nombre ?? '' }}</div>
                            </td>
                            <td class="px-4 py-3 align-top text-xs text-slate-700">
                                {{ $solicitud->oficina?->nombre ?? '—' }}
                            </td>
                            <td class="px-4 py-3 align-top">
                                <span class="inline-flex rounded-full border px-2 py-0.5 text-[11px] font-semibold {{ $badge }}">
                                    {{ $solicitud->etiquetaEstado() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 align-top text-xs text-slate-600 whitespace-nowrap">
                                <div>Enviada: {{ $solicitud->fecha_envio_adquisiciones?->format('d/m/Y H:i') ?? '—' }}</div>
                                @if($solicitud->fecha_recepcion_usuario)
                                    <div class="text-emerald-700 font-medium">Recibida: {{ $solicitud->fecha_recepcion_usuario->format('d/m/Y H:i') }}</div>
                                @endif
                                @if($solicitud->fecha_ingreso_inventario)
                                    <div>Ingresada: {{ $solicitud->fecha_ingreso_inventario->format('d/m/Y H:i') }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 align-middle text-center">
                                <a href="{{ route('inventario.solicitud-adquisicion.show', $solicitud) }}"
                                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                    Ver
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-slate-500">
                                No hay solicitudes con este filtro.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($solicitudes->hasPages())
            <div class="border-t border-slate-100 px-4 py-3">
                {{ $solicitudes->links() }}
            </div>
        @endif
    </article>
</div>
@endsection
