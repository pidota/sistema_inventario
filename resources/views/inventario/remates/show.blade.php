@extends('layouts.inventario')

@section('title', 'Detalle de Remate')
@section('page-title', 'Detalle de Remate')
@section('page-description', 'Información del remate y productos incluidos')

@section('content')
<div class="min-w-0 w-full max-w-none space-y-6 pb-8">
    <div class="relative overflow-hidden rounded-2xl border border-fuchsia-100/90 bg-gradient-to-br from-fuchsia-50/90 via-white to-purple-50/60 shadow-sm ring-1 ring-slate-100">
        <div class="relative flex flex-col gap-4 px-5 py-5 sm:px-6 lg:flex-row lg:items-start lg:justify-between">
            <div class="min-w-0 flex-1 space-y-3">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-white/90 px-2.5 py-0.5 text-[10px] font-bold uppercase text-fuchsia-800 ring-1 ring-fuchsia-200/70">
                        <i class="fas fa-gavel text-fuchsia-600 text-[11px]"></i> Remate
                    </span>
                    {!! $remate->estado_badge !!}
                </div>
                <h1 class="font-mono text-xl font-bold text-slate-900 sm:text-2xl">{{ $remate->numero_remate }}</h1>
                <p class="text-sm text-slate-700">
                    <i class="fas fa-calendar text-fuchsia-600 mr-1"></i>
                    {{ $remate->fecha_remate->format('d/m/Y') }}
                    @if($remate->lugar_remate)
                        · <i class="fas fa-map-marker-alt text-fuchsia-600 mr-1"></i>{{ $remate->lugar_remate }}
                    @endif
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                <a href="{{ route('inventario.remates.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-xs"></i> Volver
                </a>
                @if($remate->estado === 'pendiente')
                    <form action="{{ route('inventario.remates.finalizar', $remate) }}" method="POST" class="inline"
                          onsubmit="return confirm('¿Finalizar este remate? Los productos quedarán con estado rematado.')">
                        @csrf
                        <button type="submit" style="background-color:#c026d3;color:#fff;border-color:#a21caf;"
                                class="inline-flex items-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-semibold shadow-sm hover:opacity-90">
                            <i class="fas fa-check text-xs"></i> Finalizar remate
                        </button>
                    </form>
                    <form action="{{ route('inventario.remates.destroy', $remate) }}" method="POST" class="inline"
                          onsubmit="return confirm('¿Eliminar este remate pendiente?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-2 rounded-xl border border-rose-300 bg-white px-4 py-2.5 text-sm font-semibold text-rose-700 hover:bg-rose-50">
                            <i class="fas fa-trash text-xs"></i> Eliminar
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div class="lg:col-span-8 space-y-6">
            <div class="rounded-2xl border border-slate-200 bg-white shadow-md ring-1 ring-slate-100 p-5 sm:p-6">
                <h2 class="text-sm font-semibold text-slate-900 mb-4">Datos del remate</h2>
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2 text-sm">
                    <div><dt class="text-xs font-semibold uppercase text-slate-500">Número</dt><dd class="font-mono font-bold text-fuchsia-800">{{ $remate->numero_remate }}</dd></div>
                    <div><dt class="text-xs font-semibold uppercase text-slate-500">Fecha</dt><dd>{{ $remate->fecha_remate->format('d/m/Y') }}</dd></div>
                    <div><dt class="text-xs font-semibold uppercase text-slate-500">Lugar</dt><dd>{{ $remate->lugar_remate ?? '—' }}</dd></div>
                    <div><dt class="text-xs font-semibold uppercase text-slate-500">Empresa adjudicataria</dt><dd>{{ $remate->empresa_adjudicataria ?? '—' }}</dd></div>
                    <div><dt class="text-xs font-semibold uppercase text-slate-500">RUT adjudicatario</dt><dd>{{ $remate->rut_adjudicatario ?? '—' }}</dd></div>
                    <div><dt class="text-xs font-semibold uppercase text-slate-500">Registrado por</dt><dd>{{ $remate->usuario->name }}</dd></div>
                </dl>
                @if($remate->descripcion)
                    <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50/80 p-4 text-sm">{{ $remate->descripcion }}</div>
                @endif
                @if($remate->observaciones)
                    <div class="mt-4 rounded-xl border border-fuchsia-100 bg-fuchsia-50/40 p-4 text-sm">{{ $remate->observaciones }}</div>
                @endif
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white shadow-md ring-1 ring-slate-100 overflow-hidden">
                <div class="border-b border-slate-100 bg-gradient-to-r from-slate-50 to-fuchsia-50/30 px-5 py-3">
                    <h2 class="text-sm font-semibold text-slate-900">Productos del remate</h2>
                </div>
                <div class="overflow-x-auto">
                    @if($remate->productos->count() > 0)
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="bg-slate-800 text-white text-[10px] uppercase">
                                    <th class="px-4 py-3 text-left">Producto</th>
                                    <th class="px-4 py-3 text-left">Categoría</th>
                                    <th class="px-4 py-3 text-center">Código</th>
                                    <th class="px-4 py-3 text-center">Estado actual</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($remate->productos as $producto)
                                    <tr class="hover:bg-fuchsia-50/40">
                                        <td class="px-4 py-3 font-semibold">{{ $producto->nombre }}</td>
                                        <td class="px-4 py-3">{{ $producto->categoria->nombre ?? '—' }}</td>
                                        <td class="px-4 py-3 text-center"><code class="text-xs">{{ $producto->codigo_barras ?? '—' }}</code></td>
                                        <td class="px-4 py-3 text-center">
                                            @if($producto->estado === 'rematado')
                                                <span class="rounded-full bg-fuchsia-100 px-2 py-0.5 text-xs font-semibold text-fuchsia-800">Rematado</span>
                                            @elseif($producto->estado === 'dado_de_baja')
                                                <span class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-800">Dado de baja</span>
                                            @else
                                                <span class="text-xs text-slate-600">{{ $producto->estado }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="px-6 py-10 text-center text-slate-600">Sin productos en este remate.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="lg:col-span-4">
            <div class="rounded-2xl border border-slate-200 bg-white shadow-md p-5 text-center space-y-4">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-fuchsia-50 text-fuchsia-600 ring-1 ring-fuchsia-200">
                    @if($remate->estado === 'pendiente')<i class="fas fa-clock text-3xl"></i>
                    @elseif($remate->estado === 'finalizado')<i class="fas fa-circle-check text-3xl"></i>
                    @else<i class="fas fa-circle-xmark text-3xl"></i>@endif
                </div>
                <div>{!! $remate->estado_badge !!}</div>
                <p class="text-3xl font-bold text-fuchsia-800">{{ $remate->total_productos }}</p>
                <p class="text-xs font-semibold uppercase text-slate-500">Unidades en remate</p>
                @if($remate->estado === 'finalizado')
                    <hr class="border-slate-200">
                    <p class="text-sm text-left"><span class="text-slate-500">Finalizado por:</span> <strong>{{ $remate->usuarioFinaliza->name ?? '—' }}</strong></p>
                    <p class="text-sm text-left tabular-nums"><span class="text-slate-500">Fecha:</span> {{ optional($remate->fecha_finalizacion)->format('d/m/Y H:i') }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
