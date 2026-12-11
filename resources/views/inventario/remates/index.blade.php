@extends('layouts.inventario')

@section('title', 'Remates')
@section('page-title', 'Gestión de Remates')
@section('page-description', 'Administra los remates de bienes dados de baja')

@push('styles')
<style>
.remate-index-page table.remate-lista thead th {
    background: linear-gradient(to bottom, rgb(30 41 59), rgb(15 23 42));
    color: #fff;
}
.remate-index-page table.remate-lista tbody td { color: rgb(15 23 42); }
</style>
@endpush

@section('content')
<div class="remate-index-page min-w-0 w-full max-w-none space-y-6 pb-8">
    <div class="relative overflow-hidden rounded-2xl border border-fuchsia-100/90 bg-gradient-to-br from-fuchsia-50/90 via-white to-purple-50/60 shadow-sm ring-1 ring-slate-100">
        <div class="absolute -right-16 -top-16 h-40 w-40 rounded-full bg-fuchsia-200/20 blur-3xl pointer-events-none" aria-hidden="true"></div>
        <div class="relative flex flex-col gap-4 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div class="min-w-0 flex-1 space-y-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/90 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-fuchsia-800 ring-1 ring-fuchsia-200/70">
                    <i class="fas fa-gavel text-fuchsia-600 text-[11px]" aria-hidden="true"></i> Inventario
                </span>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Remates</h1>
                <p class="max-w-2xl text-sm leading-snug text-slate-600">
                    Consulta remates de bienes dados de baja con decreto. Al finalizar, los productos pasan a estado rematado.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                <a href="{{ route('inventario.productos.index') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-xs text-slate-500"></i> Gestión de productos
                </a>
                <a href="{{ route('inventario.remates.create') }}" style="background-color:#c026d3;color:#fff;border-color:#a21caf;"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-semibold shadow-sm hover:opacity-90">
                    <i class="fas fa-plus text-xs"></i> Nuevo remate
                </a>
            </div>
        </div>
    </div>

    <div class="min-w-0 overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-md ring-1 ring-slate-100">
        <div class="flex flex-col gap-1 border-b border-slate-100 bg-gradient-to-r from-slate-50 to-fuchsia-50/30 px-5 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <div class="flex items-center gap-2.5">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-fuchsia-100 text-fuchsia-700 ring-1 ring-fuchsia-200/60">
                    <i class="fas fa-list text-sm"></i>
                </div>
                <div>
                    <h2 class="text-sm font-semibold text-slate-900 sm:text-base">Listado de remates</h2>
                    <p class="text-[11px] text-slate-500">Número, fecha, lugar y estado</p>
                </div>
            </div>
            @if($remates->count() > 0)
                <span class="inline-flex w-fit items-center rounded-full bg-white px-2.5 py-0.5 text-xs font-bold text-slate-600 ring-1 ring-slate-200">{{ $remates->total() }} registro(s)</span>
            @endif
        </div>

        <div class="min-w-0 overflow-x-auto">
            @if($remates->count() > 0)
                <table class="remate-lista min-w-full border-separate border-spacing-0 bg-white text-sm">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase text-white">Número</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase text-white">Lugar</th>
                            <th class="px-4 py-3 text-center text-[10px] font-bold uppercase text-white">Fecha</th>
                            <th class="px-4 py-3 text-center text-[10px] font-bold uppercase text-white">Productos</th>
                            <th class="px-4 py-3 text-center text-[10px] font-bold uppercase text-white">Estado</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase text-white">Registrado por</th>
                            <th class="px-4 py-3 text-center text-[10px] font-bold uppercase text-white">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($remates as $remate)
                            <tr class="hover:bg-fuchsia-50/40">
                                <td class="px-4 py-3"><span class="font-mono font-bold text-fuchsia-700">{{ $remate->numero_remate }}</span></td>
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $remate->lugar_remate ?? '—' }}</td>
                                <td class="px-4 py-3 text-center tabular-nums">{{ $remate->fecha_remate->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-purple-50 px-2.5 py-0.5 text-xs font-semibold text-purple-900 ring-1 ring-purple-100">
                                        <i class="fas fa-box text-[10px]"></i>{{ $remate->productos->count() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">{!! $remate->estado_badge !!}</td>
                                <td class="px-4 py-3 text-slate-800">{{ $remate->usuario->name }}</td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('inventario.remates.show', $remate) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-800">
                                        <i class="fas fa-eye text-[11px]"></i> Ver
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if($remates->hasPages())
                    <div class="border-t border-slate-200 bg-slate-50/80 px-5 py-3">{{ $remates->links() }}</div>
                @endif
            @else
                <div class="px-6 py-14 text-center">
                    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-fuchsia-50 text-fuchsia-400 ring-1 ring-fuchsia-100">
                        <i class="fas fa-gavel text-2xl"></i>
                    </div>
                    <h3 class="text-base font-semibold text-slate-800">No hay remates registrados</h3>
                    <p class="mx-auto mt-2 max-w-md text-sm text-slate-600">Los bienes dados de baja con decreto podrán incluirse en un remate.</p>
                    <a href="{{ route('inventario.remates.create') }}" style="background-color:#c026d3;color:#fff;border-color:#a21caf;"
                       class="mt-6 inline-flex items-center gap-2 rounded-xl border px-5 py-2.5 text-sm font-semibold shadow-sm hover:opacity-90">
                        <i class="fas fa-plus text-xs"></i> Nuevo remate
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
