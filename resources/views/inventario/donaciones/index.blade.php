@extends('layouts.inventario')

@section('title', 'Donaciones')
@section('page-title', 'Gestión de Donaciones')
@section('page-description', 'Administra las donaciones de productos')

@push('styles')
    <style>
        .donacion-index-page table.donacion-lista thead th {
            background: linear-gradient(to bottom, rgb(30 41 59), rgb(15 23 42));
            color: #fff;
        }
        .donacion-index-page table.donacion-lista tbody td {
            color: rgb(15 23 42);
        }
    </style>
@endpush

@section('content')
<div class="donacion-index-page min-w-0 w-full max-w-none space-y-6 pb-8">
    {{-- Cabecera (misma línea visual que crear donación / vida útil) --}}
    <div class="relative overflow-hidden rounded-2xl border border-rose-100/90 bg-gradient-to-br from-rose-50/90 via-white to-indigo-50/60 shadow-sm ring-1 ring-slate-100">
        <div class="absolute -right-16 -top-16 h-40 w-40 rounded-full bg-rose-200/20 blur-3xl pointer-events-none" aria-hidden="true"></div>
        <div class="relative flex flex-col gap-4 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div class="min-w-0 flex-1 space-y-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/90 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-rose-800 ring-1 ring-rose-200/70">
                    <i class="fas fa-hand-holding-heart text-rose-600 text-[11px]" aria-hidden="true"></i>
                    Inventario
                </span>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Donaciones</h1>
                <p class="max-w-2xl text-sm leading-snug text-slate-600">
                    Consulta el historial, el estado y el detalle de cada entrega registrada a instituciones.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                <a href="{{ route('inventario.productos.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-xs text-slate-500" aria-hidden="true"></i>
                    Gestión de productos
                </a>
                <a href="{{ route('inventario.donaciones.create') }}"
                   style="background-color:#e11d48;color:#fff;"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-rose-700 bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700">
                    <i class="fas fa-plus text-xs" aria-hidden="true"></i>
                    Nueva donación
                </a>
            </div>
        </div>
    </div>

    <div class="min-w-0 overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-md shadow-slate-200/30 ring-1 ring-slate-100">
        <div class="flex flex-col gap-1 border-b border-slate-100 bg-gradient-to-r from-slate-50 to-rose-50/30 px-5 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div class="flex items-center gap-2.5">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-rose-100 text-rose-700 ring-1 ring-rose-200/60">
                    <i class="fas fa-list text-sm" aria-hidden="true"></i>
                </div>
                <div>
                    <h2 class="text-sm font-semibold text-slate-900 sm:text-base">Listado de donaciones</h2>
                    <p class="text-[11px] text-slate-500">Número, institución, fecha y estado</p>
                </div>
            </div>
            @if($donaciones->count() > 0)
                <span class="inline-flex w-fit items-center rounded-full bg-white px-2.5 py-0.5 text-xs font-bold text-slate-600 ring-1 ring-slate-200">
                    {{ $donaciones->total() }} registro(s)
                </span>
            @endif
        </div>

        <div class="min-w-0 overflow-x-auto">
            @if($donaciones->count() > 0)
                <table class="donacion-lista min-w-full border-separate border-spacing-0 bg-white text-sm text-slate-900">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide text-white" style="min-width:7rem">Número</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide text-white">Institución</th>
                            <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide text-white" style="min-width:6.5rem">Fecha</th>
                            <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide text-white" style="min-width:8rem">Productos</th>
                            <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide text-white" style="min-width:7rem">Estado</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide text-white">Registrado por</th>
                            <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide text-white" style="min-width:5.5rem">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($donaciones as $donacion)
                            <tr class="transition-colors hover:bg-rose-50/40">
                                <td class="px-4 py-3 align-middle">
                                    <span class="font-mono text-sm font-bold tabular-nums text-rose-700">{{ $donacion->numero_donacion }}</span>
                                </td>
                                <td class="px-4 py-3 align-middle">
                                    <div class="flex min-w-0 items-center gap-2">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-600 ring-1 ring-slate-200/80">
                                            <i class="fas fa-building text-xs" aria-hidden="true"></i>
                                        </span>
                                        <span class="min-w-0 truncate font-medium text-slate-900">{{ $donacion->institucion_destino }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center align-middle">
                                    <span class="tabular-nums text-slate-800">{{ $donacion->fecha_donacion->format('d/m/Y') }}</span>
                                </td>
                                <td class="px-4 py-3 text-center align-middle">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-900 ring-1 ring-indigo-100">
                                        <i class="fas fa-box text-[10px]" aria-hidden="true"></i>{{ $donacion->productos->count() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center align-middle">
                                    {!! $donacion->estado_badge !!}
                                </td>
                                <td class="px-4 py-3 align-middle">
                                    <div class="flex min-w-0 items-center gap-2">
                                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-600 ring-1 ring-slate-200/80">
                                            <i class="fas fa-user text-xs" aria-hidden="true"></i>
                                        </span>
                                        <span class="min-w-0 truncate text-slate-800">{{ $donacion->usuario->name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center align-middle">
                                    <a href="{{ route('inventario.donaciones.show', $donacion) }}"
                                       class="inline-flex items-center justify-center gap-1.5 rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 focus-visible:ring-offset-1"
                                       title="Ver detalle">
                                        <i class="fas fa-eye text-[11px]" aria-hidden="true"></i>
                                        Ver
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($donaciones->hasPages())
                    <div class="border-t border-slate-200 bg-slate-50/80 px-5 py-3 sm:px-6">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-xs text-slate-600 sm:text-sm">
                                Mostrando <span class="font-semibold tabular-nums text-slate-800">{{ $donaciones->firstItem() }}</span>
                                a <span class="font-semibold tabular-nums text-slate-800">{{ $donaciones->lastItem() }}</span>
                                de <span class="font-semibold tabular-nums text-slate-800">{{ $donaciones->total() }}</span>
                            </p>
                            <div class="text-slate-700 [&_.pagination]:mb-0">
                                {{ $donaciones->links() }}
                            </div>
                        </div>
                    </div>
                @endif
            @else
                <div class="px-6 py-14 text-center">
                    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-rose-50 text-rose-400 ring-1 ring-rose-100">
                        <i class="fas fa-hand-holding-heart text-2xl" aria-hidden="true"></i>
                    </div>
                    <h3 class="text-base font-semibold text-slate-800">No hay donaciones registradas</h3>
                    <p class="mx-auto mt-2 max-w-md text-sm text-slate-600">Cuando registres una donación, aparecerá en esta lista con su número y estado.</p>
                    <a href="{{ route('inventario.donaciones.create') }}"
                       style="background-color:#e11d48;color:#fff;"
                       class="mt-6 inline-flex items-center justify-center gap-2 rounded-xl border border-rose-700 bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-700">
                        <i class="fas fa-plus text-xs" aria-hidden="true"></i>
                        Nueva donación
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
