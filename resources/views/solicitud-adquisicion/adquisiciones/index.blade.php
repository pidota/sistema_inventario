@extends('layouts.revisor-bajas')

@section('title', 'Solicitudes de producto')
@section('revisor-brand-title', $portalConfig['titulo'])
@section('revisor-brand-subtitle', 'Solicitudes aprobadas por dirección de departamento')
@section('page-heading', 'Solicitudes de producto')

@section('revisor-sidebar-nav')
    @include('ordenes-compra-portal.partials.sidebar-nav', ['portalConfig' => $portalConfig])
@endsection

@section('content')
<div class="min-w-0 space-y-4 pb-2">
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:px-5">
            <h2 class="text-xl font-semibold text-slate-900">Bandeja de solicitudes</h2>
            <p class="mt-1 text-sm text-slate-600">{{ $portalConfig['subtitulo'] }}</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-[11px] uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="px-4 py-2.5 text-left">N°</th>
                        <th class="px-4 py-2.5 text-left">Producto</th>
                        <th class="px-4 py-2.5 text-left">Departamento</th>
                        <th class="px-4 py-2.5 text-left">Solicitante</th>
                        <th class="px-4 py-2.5 text-left">Recibida</th>
                        <th class="px-4 py-2.5 text-right">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($solicitudes as $solicitud)
                        <tr class="{{ $solicitud->tieneOrdenCompra() ? 'bg-emerald-50/80' : 'hover:bg-slate-50/70' }}">
                            <td class="px-4 py-3 font-mono text-xs font-semibold">{{ $solicitud->numero }}</td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-900">{{ $solicitud->descripcion_producto }}</div>
                                <div class="text-xs text-slate-500">{{ $solicitud->cantidadEtiqueta() }}</div>
                                @if($solicitud->tieneOrdenCompra())
                                    <span class="mt-1 inline-flex rounded-full bg-emerald-600 px-2 py-0.5 text-[10px] font-semibold text-white">
                                        Con orden de compra{{ $solicitud->ordenCompra?->numero_orden ? ' '.$solicitud->ordenCompra->numero_orden : '' }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-800">{{ $solicitud->departamento->nombre ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-800">{{ $solicitud->usuarioSolicitante->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-xs text-slate-600 whitespace-nowrap">{{ $solicitud->fecha_envio_adquisiciones?->format('d/m/Y H:i') ?? '—' }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route($portalConfig['routePrefix'].'.solicitud-adquisicion.show', $solicitud) }}"
                                   class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                    <i class="fas fa-eye text-[10px]"></i> Ver
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-slate-500">No hay solicitudes en bandeja.</td>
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
