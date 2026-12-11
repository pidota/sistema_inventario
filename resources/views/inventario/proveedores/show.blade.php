@extends('layouts.inventario')

@push('styles')
<style>
    .prov-show .prov-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2rem;
        height: 2rem;
        border-radius: 0.75rem;
        font-size: 0.75rem;
        border: 1px solid rgb(226 232 240);
        background: rgb(255 255 255);
        color: rgb(51 65 85);
        transition: background-color 150ms ease, color 150ms ease, border-color 150ms ease;
    }
    .prov-show .prov-action-btn:hover {
        background: rgb(241 245 249);
        color: rgb(15 23 42);
        border-color: rgb(203 213 225);
    }
</style>
@endpush

@section('title', 'Detalle del proveedor')
@section('page-title', 'Detalle del proveedor')
@section('page-description', 'Información completa del proveedor')

@section('content')
@php
    $totalProductos = $productos->total();
    $productosIds = $productos->pluck('id');
    $dadosDeBaja = $productos->where('estado', 'dado_de_baja')->count();
    $donados = $productos->where('estado', 'donado')->count();
    $desechados = $productos->where('estado', 'desechado')->count();
    $asignados = \App\Models\ProductoOficina::whereIn('producto_id', $productosIds)
        ->where('estado', 'activa')
        ->count();
    $disponibles = $productos->count() - $dadosDeBaja - $donados - $desechados - $asignados;
@endphp
<div class="prov-show min-w-0 space-y-4 pb-2">
    {{-- Cabecera --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="min-w-0">
                <div class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                    <i class="fas fa-truck mr-1.5 text-slate-500 text-[10px]"></i>
                    Proveedor #{{ $proveedor->id }}
                </div>
                <h2 class="mt-2 text-xl font-semibold leading-tight text-slate-900 sm:text-2xl">
                    {{ $proveedor->razon_social }}
                </h2>
                <p class="mt-1 font-mono text-xs text-slate-500 sm:text-sm">{{ $proveedor->rut }}</p>
            </div>
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white shadow-sm">
                    <i class="fas fa-box text-[10px] opacity-80"></i>
                    {{ $proveedor->productos_count ?? $totalProductos }} productos
                </span>
                <a href="{{ route('inventario.proveedores.edit', $proveedor) }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-slate-800">
                    <i class="fas fa-pen text-[11px]"></i>
                    Editar
                </a>
                <a href="{{ route('inventario.proveedores.index') }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-[10px]"></i>
                    Volver
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3 lg:gap-6">
        <div class="space-y-4 lg:col-span-2">
            {{-- Datos del proveedor --}}
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
                <div class="border-b border-slate-100 bg-white px-4 py-3 sm:px-5">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-white">
                            <i class="fas fa-building text-sm" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-semibold text-slate-900">Información del proveedor</h3>
                            <p class="text-xs text-slate-500">Datos de contacto y registro</p>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2 sm:p-5">
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Razón social</dt>
                            <dd class="mt-0.5 text-sm font-semibold text-slate-900">{{ $proveedor->razon_social }}</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-wide text-slate-500">RUT</dt>
                            <dd class="mt-0.5">
                                <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 font-mono text-xs font-medium text-slate-800 ring-1 ring-slate-200/80">
                                    {{ $proveedor->rut }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Dirección</dt>
                            <dd class="mt-0.5 text-sm text-slate-800">{{ $proveedor->direccion }}</dd>
                        </div>
                    </dl>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Teléfono</dt>
                            <dd class="mt-0.5">
                                <a href="tel:{{ $proveedor->telefono }}"
                                   class="text-sm font-medium text-slate-800 hover:text-slate-900 hover:underline">
                                    {{ $proveedor->telefono }}
                                </a>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Correo electrónico</dt>
                            <dd class="mt-0.5">
                                <a href="mailto:{{ $proveedor->correo }}"
                                   class="text-sm font-medium text-slate-800 hover:text-slate-900 hover:underline break-all">
                                    {{ $proveedor->correo }}
                                </a>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Registrado</dt>
                            <dd class="mt-0.5 text-sm tabular-nums text-slate-800">
                                {{ $proveedor->created_at->format('d/m/Y H:i') }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </article>

            {{-- Productos --}}
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 bg-white px-4 py-3 sm:px-5">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-white">
                            <i class="fas fa-boxes-stacked text-sm" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-semibold text-slate-900">Productos de este proveedor</h3>
                            <p class="text-xs text-slate-500">{{ $totalProductos }} en total</p>
                        </div>
                    </div>
                    <a href="{{ route('inventario.productos.create') }}"
                       class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        <i class="fas fa-plus text-[10px]"></i>
                        Crear producto
                    </a>
                </div>

                <div class="overflow-x-auto">
                    @if($productos->count() > 0)
                        <table class="min-w-full border-collapse text-[13px] leading-snug text-slate-800">
                            <thead>
                                <tr class="border-b border-slate-200 bg-slate-50 text-slate-600">
                                    <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide">ID</th>
                                    <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide">Nombre</th>
                                    <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide">Categoría</th>
                                    <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide">Stock</th>
                                    <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide">Estado</th>
                                    <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @foreach($productos as $producto)
                                @php
                                    $stockBajo = $producto->cantidad_agregada <= ($producto->stock_minimo ?? 0);
                                    $estadoVisible = $producto->estadoOperativoEfectivo();
                                    $estadoBadge = match($estadoVisible) {
                                        'disponible' => 'bg-emerald-50 text-emerald-800 ring-emerald-200/80',
                                        'asignado' => 'bg-amber-50 text-amber-900 ring-amber-200/80',
                                        'donado' => 'bg-slate-100 text-slate-700 ring-slate-200/80',
                                        'desechado' => 'bg-slate-100 text-slate-600 ring-slate-200/80',
                                        'dado_de_baja' => 'bg-rose-50 text-rose-800 ring-rose-200/80',
                                        default => 'bg-slate-100 text-slate-700 ring-slate-200/80',
                                    };
                                    $estadoTexto = \App\Support\ProductoEstado::label($estadoVisible);
                                @endphp
                                <tr class="{{ $loop->even ? 'bg-slate-50/40' : 'bg-white' }} transition-colors hover:bg-slate-100/80">
                                    <td class="px-4 py-3.5 align-top tabular-nums text-xs text-slate-500">#{{ $producto->id }}</td>
                                    <td class="px-4 py-3.5 align-top">
                                        <span class="text-sm font-semibold text-slate-900">{{ $producto->nombre }}</span>
                                    </td>
                                    <td class="px-4 py-3.5 align-top">
                                        <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700 ring-1 ring-slate-200/80">
                                            {{ $producto->categoria->nombre ?? 'Sin categoría' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 align-top text-center">
                                        <span class="inline-flex items-center gap-1 rounded-md px-2 py-0.5 text-xs font-semibold ring-1 {{ $stockBajo ? 'bg-amber-50 text-amber-900 ring-amber-200/80' : 'bg-slate-100 text-slate-800 ring-slate-200/80' }}">
                                            {{ $producto->cantidad_agregada }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 align-top text-center">
                                        <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-semibold ring-1 {{ $estadoBadge }}">
                                            {{ $estadoTexto }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 align-middle text-center">
                                        <a href="{{ route('inventario.productos.show-individual', $producto) }}"
                                           class="prov-action-btn"
                                           title="Ver producto">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        @if($productos->hasPages())
                            <div class="border-t border-slate-100 bg-slate-50/80 px-4 py-3">
                                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                    <p class="text-xs text-slate-600">
                                        Mostrando {{ $productos->firstItem() }} a {{ $productos->lastItem() }} de {{ $productos->total() }}
                                    </p>
                                    <div>{{ $productos->links() }}</div>
                                </div>
                            </div>
                        @endif
                    @else
                        <div class="px-6 py-14 text-center">
                            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500 ring-1 ring-slate-200">
                                <i class="fas fa-boxes-stacked text-xl" aria-hidden="true"></i>
                            </div>
                            <h4 class="text-base font-semibold text-slate-900">Sin productos de este proveedor</h4>
                            <p class="mx-auto mt-1 max-w-sm text-sm text-slate-600">
                                Aún no hay bienes registrados con este proveedor.
                            </p>
                            <a href="{{ route('inventario.productos.create') }}"
                               class="mt-5 inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-slate-800">
                                <i class="fas fa-plus text-xs"></i>
                                Crear producto
                            </a>
                        </div>
                    @endif
                </div>
            </article>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-4">
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
                <div class="border-b border-slate-100 bg-slate-50/80 px-4 py-3">
                    <h3 class="text-sm font-semibold text-slate-900 flex items-center gap-2">
                        <i class="fas fa-bolt text-slate-500 text-xs"></i>
                        Acciones rápidas
                    </h3>
                </div>
                <div class="flex flex-col gap-2 p-4">
                    <a href="{{ route('inventario.proveedores.edit', $proveedor) }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-3 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-slate-800">
                        <i class="fas fa-pen"></i>
                        Editar proveedor
                    </a>
                    <a href="{{ route('inventario.productos.create') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        <i class="fas fa-plus text-slate-500"></i>
                        Crear producto
                    </a>
                    <a href="{{ route('inventario.proveedores.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        <i class="fas fa-list text-slate-500"></i>
                        Ver todos los proveedores
                    </a>
                </div>
            </article>

            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
                <div class="border-b border-slate-100 bg-slate-50/80 px-4 py-3">
                    <h3 class="text-sm font-semibold text-slate-900 flex items-center gap-2">
                        <i class="fas fa-chart-simple text-slate-500 text-xs"></i>
                        Estadísticas
                    </h3>
                </div>
                <div class="grid grid-cols-2 divide-x divide-slate-100 p-4 text-center">
                    <div class="px-2">
                        <p class="text-2xl font-bold tabular-nums text-slate-900">{{ $proveedor->productos_count ?? $totalProductos }}</p>
                        <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-500">Productos</p>
                    </div>
                    <div class="px-2">
                        <p class="text-2xl font-bold tabular-nums text-slate-900">{{ max(0, $disponibles) }}</p>
                        <p class="mt-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-500">Disponibles (pág.)</p>
                    </div>
                </div>
                <p class="border-t border-slate-100 px-4 py-2 text-[11px] text-slate-500 text-center">
                    Disponibles calculados sobre la página actual del listado.
                </p>
            </article>
        </div>
    </div>
</div>
@endsection
