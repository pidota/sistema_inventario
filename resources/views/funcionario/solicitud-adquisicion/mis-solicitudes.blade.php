@extends('layouts.funcionario')

@section('title', 'Mis solicitudes de producto')

@section('content')
<div class="min-w-0 space-y-4 pb-2">
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ session('error') }}</div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div>
                <h1 class="text-xl font-semibold text-slate-900">Mis solicitudes de producto</h1>
                <p class="mt-1 text-sm text-slate-600">Cuando te llegue el producto, marca <strong>Recibido</strong> para que Inventario lo registre.</p>
            </div>
            <a href="{{ route('funcionario.solicitud-adquisicion.solicitar') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800">
                <i class="fas fa-plus text-[10px]"></i> Nueva solicitud
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-4 py-2.5 text-left font-semibold">N°</th>
                        <th class="px-4 py-2.5 text-left font-semibold">Foto</th>
                        <th class="px-4 py-2.5 text-left font-semibold">Producto</th>
                        <th class="px-4 py-2.5 text-left font-semibold">Cantidad</th>
                        <th class="px-4 py-2.5 text-left font-semibold">Estado</th>
                        <th class="px-4 py-2.5 text-left font-semibold">Fecha</th>
                        <th class="px-4 py-2.5 text-center font-semibold">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($solicitudes as $solicitud)
                        @php
                            $badge = match($solicitud->estado) {
                                'pendiente' => 'bg-amber-50 text-amber-800 border-amber-200',
                                'rechazada' => 'bg-rose-50 text-rose-800 border-rose-200',
                                'en_adquisiciones' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                'recibida' => 'bg-blue-50 text-blue-800 border-blue-200',
                                'ingresada' => 'bg-slate-100 text-slate-700 border-slate-200',
                                default => 'bg-slate-50 text-slate-700 border-slate-200',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70 {{ $solicitud->tieneOrdenCompra() ? 'bg-emerald-50/70' : '' }}">
                            <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-700">{{ $solicitud->numero }}</td>
                            <td class="px-4 py-3">
                                @if($solicitud->urlFotoProducto())
                                    <a href="{{ $solicitud->urlFotoProducto() }}" target="_blank" rel="noopener">
                                        <img src="{{ $solicitud->urlFotoProducto() }}" alt="Foto"
                                             class="h-10 w-10 rounded-lg border border-slate-200 object-cover">
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-medium text-slate-900">
                                <div>{{ $solicitud->descripcion_producto }}</div>
                                <div class="text-[11px] font-normal text-slate-500">{{ $solicitud->etiquetaDestinoCompra() }}</div>
                                @if($solicitud->tieneOrdenCompra())
                                    <span class="mt-1 inline-flex rounded-full bg-emerald-600 px-2 py-0.5 text-[10px] font-semibold text-white">Ya se pidió (OC)</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 tabular-nums">{{ $solicitud->cantidadEtiqueta() }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full border px-2 py-0.5 text-[11px] font-semibold {{ $badge }}">
                                    {{ $solicitud->etiquetaEstado() }}
                                </span>
                                @if($solicitud->estado === 'rechazada' && $solicitud->observaciones_director)
                                    <p class="mt-1 text-xs text-slate-500">{{ $solicitud->observaciones_director }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600 whitespace-nowrap">{{ $solicitud->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 text-center">
                                @if($solicitud->puedeMarcarRecibidoPor(auth()->user()))
                                    <form method="POST" action="{{ route('funcionario.solicitud-adquisicion.recibido', $solicitud) }}"
                                          onsubmit="return confirm('¿Confirmas que el producto ya te llegó físicamente?')">
                                        @csrf
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-700">
                                            <i class="fas fa-box-open text-[10px]"></i>
                                            Recibido
                                        </button>
                                    </form>
                                @elseif($solicitud->estado === 'recibida')
                                    <span class="text-[11px] font-medium text-blue-700">Esperando ingreso</span>
                                @elseif($solicitud->estado === 'ingresada')
                                    <span class="text-[11px] font-medium text-slate-500">En inventario</span>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-slate-500">Aún no has enviado solicitudes.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
