@extends('layouts.inventario')

@section('title', 'Detalle de Donación')
@section('page-title', 'Detalle de Donación')
@section('page-description', 'Información completa de la donación')

@push('styles')
    <style>
        .donacion-show-page table.donacion-detalle-productos thead th {
            background: linear-gradient(to bottom, rgb(30 41 59), rgb(15 23 42));
            color: #fff;
        }
        .donacion-show-page table.donacion-detalle-productos tbody td {
            color: rgb(15 23 42);
        }
    </style>
@endpush

@section('content')
<div class="donacion-show-page min-w-0 w-full max-w-none space-y-6 pb-8">
    {{-- Cabecera --}}
    <div class="relative overflow-hidden rounded-2xl border border-rose-100/90 bg-gradient-to-br from-rose-50/90 via-white to-indigo-50/60 shadow-sm ring-1 ring-slate-100">
        <div class="absolute -right-16 -top-16 h-40 w-40 rounded-full bg-rose-200/20 blur-3xl pointer-events-none" aria-hidden="true"></div>
        <div class="relative flex flex-col gap-4 px-5 py-5 sm:px-6 lg:flex-row lg:items-start lg:justify-between">
            <div class="min-w-0 flex-1 space-y-3">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/90 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-rose-800 ring-1 ring-rose-200/70">
                        <i class="fas fa-hand-holding-heart text-rose-600 text-[11px]" aria-hidden="true"></i>
                        Donación
                    </span>
                    {!! $donacion->estado_badge !!}
                </div>
                <h1 class="font-mono text-xl font-bold tracking-tight text-slate-900 sm:text-2xl">{{ $donacion->numero_donacion }}</h1>
                <div class="flex min-w-0 items-start gap-2 text-sm text-slate-700">
                    <i class="fas fa-building mt-0.5 shrink-0 text-rose-600" aria-hidden="true"></i>
                    <span class="min-w-0 font-medium leading-snug text-slate-900">{{ $donacion->institucion_destino }}</span>
                </div>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                <a href="{{ route('inventario.donaciones.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-xs" aria-hidden="true"></i>
                    Volver al listado
                </a>
                @if($donacion->estado === 'pendiente')
                    <a href="{{ route('inventario.donaciones.edit', $donacion) }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-amber-300 bg-amber-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-amber-600">
                        <i class="fas fa-edit text-xs" aria-hidden="true"></i>
                        Editar
                    </a>
                    <form action="{{ route('inventario.donaciones.entregar', $donacion) }}" method="POST" class="inline"
                          onsubmit="return confirm('¿Confirmas la entrega de esta donación? Los productos se marcarán como donados.')">
                        @csrf
                        <button type="submit"
                                style="background-color:#059669;color:#fff;"
                                class="inline-flex items-center justify-center gap-2 rounded-xl border border-emerald-700 bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                            <i class="fas fa-check text-xs" aria-hidden="true"></i>
                            Marcar como entregada
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="grid min-w-0 grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Columna principal --}}
        <div class="min-w-0 space-y-6 lg:col-span-8">
            <div class="min-w-0 overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-md shadow-slate-200/30 ring-1 ring-slate-100">
                <div class="flex items-center gap-2.5 border-b border-slate-100 bg-gradient-to-r from-slate-50 to-rose-50/30 px-5 py-3 sm:px-6">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-rose-100 text-rose-700 ring-1 ring-rose-200/60">
                        <i class="fas fa-circle-info text-sm" aria-hidden="true"></i>
                    </div>
                    <h2 class="text-sm font-semibold text-slate-900 sm:text-base">Información de la donación</h2>
                </div>
                <div class="space-y-6 p-5 sm:p-6">
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <dl class="space-y-3 text-sm">
                            <div class="flex gap-3 border-b border-slate-100 pb-3">
                                <dt class="w-32 shrink-0 text-xs font-semibold uppercase tracking-wide text-slate-500">Número</dt>
                                <dd class="min-w-0 font-mono font-bold text-rose-800">{{ $donacion->numero_donacion }}</dd>
                            </div>
                            <div class="flex gap-3 border-b border-slate-100 pb-3">
                                <dt class="w-32 shrink-0 text-xs font-semibold uppercase tracking-wide text-slate-500">Institución</dt>
                                <dd class="min-w-0 font-semibold text-slate-900">{{ $donacion->institucion_destino }}</dd>
                            </div>
                            <div class="flex gap-3 border-b border-slate-100 pb-3">
                                <dt class="w-32 shrink-0 text-xs font-semibold uppercase tracking-wide text-slate-500">RUT</dt>
                                <dd class="min-w-0 text-slate-800">{{ $donacion->rut_institucion ?? '—' }}</dd>
                            </div>
                            <div class="flex gap-3 pb-1">
                                <dt class="w-32 shrink-0 text-xs font-semibold uppercase tracking-wide text-slate-500">Fecha</dt>
                                <dd class="min-w-0 tabular-nums text-slate-800">{{ $donacion->fecha_donacion->format('d/m/Y') }}</dd>
                            </div>
                        </dl>
                        <dl class="space-y-3 text-sm">
                            <div class="flex gap-3 border-b border-slate-100 pb-3">
                                <dt class="w-32 shrink-0 text-xs font-semibold uppercase tracking-wide text-slate-500">Contacto</dt>
                                <dd class="min-w-0 text-slate-800">{{ $donacion->contacto_nombre ?? '—' }}</dd>
                            </div>
                            <div class="flex gap-3 border-b border-slate-100 pb-3">
                                <dt class="w-32 shrink-0 text-xs font-semibold uppercase tracking-wide text-slate-500">Teléfono</dt>
                                <dd class="min-w-0 text-slate-800">{{ $donacion->contacto_telefono ?? '—' }}</dd>
                            </div>
                            <div class="flex gap-3 border-b border-slate-100 pb-3">
                                <dt class="w-32 shrink-0 text-xs font-semibold uppercase tracking-wide text-slate-500">Correo</dt>
                                <dd class="min-w-0 break-all text-slate-800">{{ $donacion->contacto_email ?? '—' }}</dd>
                            </div>
                            <div class="flex gap-3 pb-1">
                                <dt class="w-32 shrink-0 text-xs font-semibold uppercase tracking-wide text-slate-500">Registró</dt>
                                <dd class="min-w-0 font-medium text-slate-900">{{ $donacion->usuario->name }}</dd>
                            </div>
                        </dl>
                    </div>

                    @if($donacion->motivo_donacion)
                        <div class="rounded-xl border border-slate-200 bg-slate-50/80 p-4">
                            <h3 class="mb-2 text-xs font-bold uppercase tracking-wide text-slate-500">Motivo</h3>
                            <p class="text-sm leading-relaxed text-slate-800">{{ $donacion->motivo_donacion }}</p>
                        </div>
                    @endif

                    @if($donacion->observaciones)
                        <div class="rounded-xl border border-rose-100 bg-rose-50/40 p-4 ring-1 ring-rose-100/60">
                            <h3 class="mb-2 text-xs font-bold uppercase tracking-wide text-rose-900/80">Observaciones</h3>
                            <p class="text-sm leading-relaxed text-slate-800">{{ $donacion->observaciones }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="min-w-0 overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-md shadow-slate-200/30 ring-1 ring-slate-100">
                <div class="flex items-center gap-2.5 border-b border-slate-100 bg-gradient-to-r from-slate-50 to-rose-50/30 px-5 py-3 sm:px-6">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-100 text-indigo-800 ring-1 ring-indigo-200/60">
                        <i class="fas fa-boxes text-sm" aria-hidden="true"></i>
                    </div>
                    <h2 class="text-sm font-semibold text-slate-900 sm:text-base">Productos donados</h2>
                </div>
                <div class="min-w-0 overflow-x-auto">
                    @if($donacion->productos->count() > 0)
                        @php
                            $productosAgrupados = [];
                            foreach ($donacion->productos as $producto) {
                                $codigo = $producto->codigo_barras ?? 'PROD_' . $producto->id;
                                if (!isset($productosAgrupados[$codigo])) {
                                    $productosAgrupados[$codigo] = [
                                        'producto' => $producto,
                                        'cantidad' => 0,
                                    ];
                                }
                                $productosAgrupados[$codigo]['cantidad'] += $producto->pivot->cantidad;
                            }
                        @endphp
                        <table class="donacion-detalle-productos min-w-full border-separate border-spacing-0 bg-white text-sm">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide text-white">Producto</th>
                                    <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide text-white" style="min-width:7rem">Categoría</th>
                                    <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide text-white" style="min-width:6rem">Código</th>
                                    <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide text-white" style="min-width:6rem">Cantidad</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach($productosAgrupados as $codigo => $data)
                                    <tr class="transition-colors hover:bg-rose-50/40">
                                        <td class="px-4 py-3 align-middle">
                                            <div class="flex min-w-0 items-center gap-2">
                                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-rose-50 text-rose-600 ring-1 ring-rose-100">
                                                    <i class="fas fa-box text-xs" aria-hidden="true"></i>
                                                </span>
                                                <span class="min-w-0 font-semibold leading-snug text-slate-900">{{ $data['producto']->nombre }}</span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 align-middle">
                                            <span class="inline-flex max-w-full truncate rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-800 ring-1 ring-slate-200/80">
                                                {{ $data['producto']->categoria->nombre ?? 'Sin categoría' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-center align-middle">
                                            <code class="rounded-md bg-slate-100 px-2 py-1 font-mono text-xs text-slate-700 ring-1 ring-slate-200/60">{{ $codigo }}</code>
                                        </td>
                                        <td class="px-4 py-3 text-center align-middle">
                                            <span class="inline-flex items-center gap-1 rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-900 ring-1 ring-indigo-100">
                                                <i class="fas fa-cube text-[10px]" aria-hidden="true"></i>{{ $data['cantidad'] }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="px-6 py-12 text-center">
                            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-400 ring-1 ring-slate-200">
                                <i class="fas fa-box-open text-xl" aria-hidden="true"></i>
                            </div>
                            <p class="text-sm text-slate-600">No hay productos en esta donación</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Lateral --}}
        <div class="min-w-0 space-y-6 lg:col-span-4">
            <div class="min-w-0 overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-md shadow-slate-200/30 ring-1 ring-slate-100">
                <div class="flex items-center gap-2.5 border-b border-slate-100 bg-gradient-to-r from-slate-50 to-rose-50/30 px-5 py-3 sm:px-6">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-200/80 text-slate-700 ring-1 ring-slate-300/60">
                        <i class="fas fa-flag text-sm" aria-hidden="true"></i>
                    </div>
                    <h2 class="text-sm font-semibold text-slate-900 sm:text-base">Estado</h2>
                </div>
                <div class="space-y-4 p-5 text-center sm:p-6">
                    <div @class([
                        'mx-auto flex h-16 w-16 items-center justify-center rounded-2xl ring-1',
                        'bg-amber-50 text-amber-600 ring-amber-200' => $donacion->estado === 'pendiente',
                        'bg-emerald-50 text-emerald-600 ring-emerald-200' => $donacion->estado === 'entregada',
                        'bg-rose-50 text-rose-600 ring-rose-200' => $donacion->estado !== 'pendiente' && $donacion->estado !== 'entregada',
                    ])>
                        @if($donacion->estado === 'pendiente')
                            <i class="fas fa-clock text-3xl" aria-hidden="true"></i>
                        @elseif($donacion->estado === 'entregada')
                            <i class="fas fa-circle-check text-3xl" aria-hidden="true"></i>
                        @else
                            <i class="fas fa-circle-xmark text-3xl" aria-hidden="true"></i>
                        @endif
                    </div>
                    <div class="flex justify-center">{!! $donacion->estado_badge !!}</div>

                    @if($donacion->estado === 'entregada')
                        <hr class="border-slate-200">
                        <dl class="space-y-3 text-left text-sm text-slate-700">
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Entregado por</dt>
                                <dd class="mt-1 font-medium text-slate-900">{{ $donacion->usuarioEntrega->name ?? '—' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Fecha de entrega</dt>
                                <dd class="mt-1 tabular-nums text-slate-900">{{ optional($donacion->fecha_entrega)->format('d/m/Y H:i') ?? '—' }}</dd>
                            </div>
                        </dl>
                    @endif
                </div>
            </div>

            <div class="min-w-0 overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-md shadow-slate-200/30 ring-1 ring-slate-100">
                <div class="flex items-center gap-2.5 border-b border-slate-100 bg-gradient-to-r from-slate-50 to-rose-50/30 px-5 py-3 sm:px-6">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-100 text-indigo-800 ring-1 ring-indigo-200/60">
                        <i class="fas fa-chart-pie text-sm" aria-hidden="true"></i>
                    </div>
                    <h2 class="text-sm font-semibold text-slate-900 sm:text-base">Resumen</h2>
                </div>
                <div class="space-y-4 p-5 sm:p-6">
                    <div class="flex items-center justify-between gap-4 rounded-xl border border-indigo-100 bg-indigo-50/50 p-4 ring-1 ring-indigo-100/60">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-white text-indigo-600 shadow-sm ring-1 ring-indigo-100">
                            <i class="fas fa-boxes text-2xl" aria-hidden="true"></i>
                        </div>
                        <div class="min-w-0 text-right">
                            <p class="text-3xl font-bold tabular-nums text-indigo-800">{{ $donacion->total_productos }}</p>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-600">Unidades en donación</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between border-t border-slate-100 pt-3 text-sm text-slate-600">
                        <span class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wide text-slate-500">
                            <i class="fas fa-calendar-plus text-slate-400" aria-hidden="true"></i>
                            Registro
                        </span>
                        <span class="font-medium tabular-nums text-slate-900">{{ $donacion->created_at->format('d/m/Y H:i') }}</span>
                    </div>

                    @if($donacion->estado === 'pendiente')
                        <a href="{{ route('inventario.donaciones.acta-pdf', $donacion) }}"
                           style="background-color:#0f172a;color:#fff;"
                           class="flex w-full items-center justify-center gap-2 rounded-xl border border-slate-800 bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800">
                            <i class="fas fa-file-pdf text-xs" aria-hidden="true"></i>
                            Generar acta PDF
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
