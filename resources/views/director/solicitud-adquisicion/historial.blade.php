@extends('layouts.director')

@section('title', 'Historial de solicitudes de producto')

@section('content')
<div class="min-w-0 space-y-4 pb-2">
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:px-5">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <div class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 text-[10px] font-semibold text-slate-600 uppercase tracking-wide">
                        <i class="fas fa-clock-rotate-left mr-1.5 text-slate-500 text-[10px]"></i>
                        Historial
                    </div>
                    <h1 class="mt-2 text-xl font-semibold text-slate-900">Historial de solicitudes de funcionarios</h1>
                    <p class="mt-1 text-sm text-slate-600">
                        Solicitudes de producto de tu departamento
                        @if($director->departamento)
                            (<span class="font-medium">{{ $director->departamento->nombre }}</span>)
                        @endif
                        ya revisadas (aprobadas o rechazadas).
                    </p>
                </div>
                <a href="{{ route('director.solicitud-adquisicion.index') }}"
                   class="inline-flex shrink-0 items-center gap-2 self-start rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-[10px]"></i>
                    Volver a pendientes
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-4 py-2.5 text-left font-semibold">N° / Producto</th>
                        <th class="px-4 py-2.5 text-left font-semibold">Solicitante</th>
                        <th class="px-4 py-2.5 text-left font-semibold">Oficina</th>
                        <th class="px-4 py-2.5 text-left font-semibold">Estado</th>
                        <th class="px-4 py-2.5 text-left font-semibold">Revisión</th>
                        <th class="px-4 py-2.5 text-left font-semibold">MEMO</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($solicitudes as $solicitud)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-4 py-3 align-top">
                                <div class="flex items-start gap-3">
                                    @if($solicitud->urlFotoProducto())
                                        <a href="{{ $solicitud->urlFotoProducto() }}" target="_blank" rel="noopener" class="shrink-0">
                                            <img src="{{ $solicitud->urlFotoProducto() }}" alt="Foto producto"
                                                 class="h-10 w-10 rounded-lg border border-slate-200 object-cover bg-slate-100">
                                        </a>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="font-mono text-xs text-slate-500">{{ $solicitud->numero }}</div>
                                        <div class="font-semibold text-slate-900">{{ $solicitud->descripcion_producto }}</div>
                                        <div class="text-xs text-slate-500">{{ $solicitud->cantidadEtiqueta() }} · {{ $solicitud->etiquetaDestinoCompra() }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 align-top">
                                <div class="font-medium text-slate-900">{{ $solicitud->usuarioSolicitante->name }}</div>
                                <div class="text-xs text-slate-500">{{ $solicitud->created_at->format('d/m/Y H:i') }}</div>
                            </td>
                            <td class="px-4 py-3 align-top text-xs text-slate-700">
                                {{ $solicitud->oficina?->etiqueta() ?? '—' }}
                            </td>
                            <td class="px-4 py-3 align-top">
                                @php
                                    $badge = match($solicitud->estado) {
                                        'rechazada' => 'bg-rose-50 text-rose-800 border-rose-200',
                                        'en_adquisiciones' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                        'recibida' => 'bg-blue-50 text-blue-800 border-blue-200',
                                        'ingresada' => 'bg-slate-100 text-slate-700 border-slate-200',
                                        default => 'bg-slate-50 text-slate-700 border-slate-200',
                                    };
                                @endphp
                                <span class="inline-flex rounded-full border px-2 py-0.5 text-[11px] font-semibold {{ $badge }}">
                                    {{ $solicitud->estado === 'en_adquisiciones' ? 'Aprobada' : $solicitud->etiquetaEstado() }}
                                </span>
                                @if($solicitud->observaciones_director)
                                    <p class="mt-1 max-w-xs text-xs text-slate-500 line-clamp-2" title="{{ $solicitud->observaciones_director }}">
                                        {{ $solicitud->observaciones_director }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-4 py-3 align-top text-xs text-slate-600 whitespace-nowrap">
                                <div>{{ $solicitud->fecha_revision_director?->format('d/m/Y H:i') ?? '—' }}</div>
                                @if($solicitud->directorRevisor)
                                    <div class="mt-0.5 text-slate-500">{{ $solicitud->directorRevisor->name }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 align-top">
                                @if($solicitud->archivo_memo)
                                    <a href="{{ route('director.solicitud-adquisicion.memo', $solicitud) }}"
                                       class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] font-semibold text-slate-700 hover:bg-slate-50">
                                        <i class="fas fa-file-download text-[10px]"></i>
                                        Descargar
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-slate-500">
                                Aún no hay solicitudes de funcionarios revisadas en tu departamento.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($solicitudes->hasPages())
            <div class="border-t border-slate-100 px-4 py-3">{{ $solicitudes->links() }}</div>
        @endif
    </div>
</div>
@endsection
