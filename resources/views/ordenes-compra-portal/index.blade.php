@extends('layouts.revisor-bajas')

@push('styles')
    @include('ordenes-compra-portal.partials.page-styles')
@endpush

@section('title', 'Mis órdenes de compra')
@section('revisor-brand-title', $portalConfig['titulo'])
@section('revisor-brand-subtitle', $portalConfig['subtitulo'])
@section('page-heading', 'Mis órdenes de compra')

@section('revisor-sidebar-nav')
    @include('ordenes-compra-portal.partials.sidebar-nav')
@endsection

@section('content')
@php
    $rp = $portalConfig['routePrefix'];
    $totalOrdenes = $ordenes->total();
@endphp
<div class="oc-portal min-w-0 space-y-4 pb-2">
    {{-- Cabecera --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="min-w-0">
                <div class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                    <i class="fas fa-file-invoice mr-1.5 text-slate-500 text-[10px]"></i>
                    {{ $portalConfig['titulo'] }}
                </div>
                <h2 class="mt-2 text-xl font-semibold leading-tight text-slate-900 sm:text-2xl">Mis órdenes de compra</h2>
                <p class="mt-1 max-w-2xl text-xs leading-snug text-slate-600 sm:text-sm">
                    Registra procesos de compra, adjunta factura y boleta. Solo ves las órdenes que has creado en esta área.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white shadow-sm">
                    <i class="fas fa-list text-[10px] opacity-80"></i>
                    {{ $totalOrdenes }} en total
                </span>
                <a href="{{ route($rp.'.ordenes-compra.create') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-500 focus-visible:ring-offset-2">
                    <i class="fas fa-plus text-[11px]"></i>
                    Nueva orden
                </a>
            </div>
        </div>
    </div>

    {{-- Tabla --}}
    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="border-b border-slate-100 bg-white px-4 py-3 sm:px-5">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-white">
                        <i class="fas fa-filter text-sm" aria-hidden="true"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">Listado de órdenes</h3>
                        <p class="text-xs text-slate-500">Busca por número de orden o nombre del proveedor.</p>
                    </div>
                </div>
            </div>
            <form method="GET" class="mt-3 flex flex-wrap gap-2">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="N° orden o proveedor…"
                       class="min-w-[12rem] flex-1 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-500/20">
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800">
                    <i class="fas fa-search text-[10px]"></i>
                    Buscar
                </button>
                @if(request('search'))
                    <a href="{{ route($rp.'.ordenes-compra.index') }}" class="inline-flex items-center gap-1 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        <i class="fas fa-times text-[10px]"></i>
                        Limpiar
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            @if($ordenes->count() > 0)
                <table class="min-w-full border-collapse text-[13px] leading-snug text-slate-800">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-slate-600">
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide">N° orden</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide">Proveedor</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide whitespace-nowrap">Fecha</th>
                            <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide">Factura</th>
                            <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($ordenes as $orden)
                            <tr class="border-l-4 border-l-slate-300 {{ $loop->even ? 'bg-slate-50/40' : 'bg-white' }} transition-colors hover:bg-slate-100/80">
                                <td class="px-4 py-3.5 align-top">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-600 ring-1 ring-slate-200/80">
                                            <i class="fas fa-hashtag text-xs" aria-hidden="true"></i>
                                        </span>
                                        <span class="font-mono text-sm font-semibold tabular-nums text-slate-900">{{ $orden->numero_orden }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 align-top">
                                    <div class="font-medium text-slate-900">{{ $orden->proveedor->razon_social }}</div>
                                </td>
                                <td class="px-4 py-3.5 align-top whitespace-nowrap tabular-nums text-slate-700">
                                    {{ $orden->fecha_orden->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-3.5 align-top text-center">
                                    @if($orden->documento_factura)
                                        <span class="inline-flex items-center gap-1 rounded-md bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-800 ring-1 ring-emerald-200/80">
                                            <i class="fas fa-check-circle text-[10px]"></i>
                                            Subida
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-md bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-900 ring-1 ring-amber-200/80">
                                            <i class="fas fa-clock text-[10px]"></i>
                                            Pendiente
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 align-middle text-center">
                                    <a href="{{ route($rp.'.ordenes-compra.show', $orden) }}"
                                       class="oc-action-btn"
                                       title="Ver detalle">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if($ordenes->hasPages())
                    <div class="border-t border-slate-100 bg-slate-50/50 px-4 py-3">{{ $ordenes->links() }}</div>
                @endif
            @else
                <div class="px-4 py-16 text-center">
                    <span class="mx-auto inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                        <i class="fas fa-file-invoice text-2xl" aria-hidden="true"></i>
                    </span>
                    <p class="mt-4 text-sm font-semibold text-slate-900">Aún no hay órdenes registradas</p>
                    <p class="mt-1 text-xs text-slate-500">Crea tu primera orden de compra para comenzar.</p>
                    <a href="{{ route($rp.'.ordenes-compra.create') }}"
                       class="mt-4 inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800">
                        <i class="fas fa-plus"></i>
                        Nueva orden
                    </a>
                </div>
            @endif
        </div>
    </article>
</div>
@endsection
