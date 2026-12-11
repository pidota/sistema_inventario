@extends('layouts.inventario')

@push('styles')
<style>
    .cat-show .cat-action-btn {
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
    .cat-show .cat-action-btn:hover {
        background: rgb(241 245 249);
        color: rgb(15 23 42);
        border-color: rgb(203 213 225);
    }
    .cat-show .cat-stat-card {
        border-radius: 0.75rem;
        padding: 0.75rem;
        text-align: center;
    }
    .cat-show .cat-stat-card--resumen {
        border: 1px solid rgb(226 232 240);
        background: rgb(248 250 252);
    }
</style>
@endpush

@section('title', 'Detalle de categoría')
@section('page-title', 'Detalle de categoría')
@section('page-description', 'Información completa de la categoría')

@section('content')
@php
    use App\Support\ProductoEstado;

    $totalProductosPagina = $productos->total();
    $conteoPorEstado = collect(ProductoEstado::VALORES)->mapWithKeys(
        static fn (string $estado): array => [
            $estado => (int) $todosLosProductos
                ->where('estado', $estado)
                ->sum(static fn ($producto): int => max(1, (int) ($producto->cantidad_agregada ?? 1))),
        ]
    );
    $totalUnidadesEstado = (int) $conteoPorEstado->sum();
    $registrosSinEstadoCatalogado = (int) $todosLosProductos
        ->whereNotIn('estado', ProductoEstado::VALORES)
        ->sum(static fn ($producto): int => max(1, (int) ($producto->cantidad_agregada ?? 1)));
    $valorTotal = $todosLosProductos->whereNotNull('precio_compra')->sum('precio_compra');
    $valorFormateado = number_format($valorTotal, 0, ',', '.');
@endphp
<div class="cat-show min-w-0 space-y-4 pb-2">
    {{-- Cabecera --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="min-w-0">
                <div class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                    <i class="fas fa-tags mr-1.5 text-slate-500 text-[10px]"></i>
                    Categoría #{{ $categoria->id }}
                </div>
                <h2 class="mt-2 text-xl font-semibold leading-tight text-slate-900 sm:text-2xl">
                    {{ $categoria->nombre }}
                </h2>
                <p class="mt-1 text-xs text-slate-600 sm:text-sm">
                    @if($categoria->es_inventariable)
                        Inventariable · control de stock activo
                    @else
                        No inventariable · sin control de stock
                    @endif
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white shadow-sm">
                    <i class="fas fa-box text-[10px] opacity-80"></i>
                    {{ $categoria->productos_count }} productos
                </span>
                <a href="{{ route('inventario.categorias.edit', $categoria) }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-slate-800">
                    <i class="fas fa-pen text-[11px]"></i>
                    Editar
                </a>
                <a href="{{ route('inventario.categorias.index') }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-[10px]"></i>
                    Volver
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3 lg:gap-6">
        <div class="space-y-4 lg:col-span-2">
            {{-- Información --}}
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
                <div class="border-b border-slate-100 bg-white px-4 py-3 sm:px-5">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-white">
                            <i class="fas fa-folder text-sm" aria-hidden="true"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-semibold text-slate-900">Información de la categoría</h3>
                            <p class="text-xs text-slate-500">Datos de clasificación y registro</p>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 sm:divide-x sm:divide-slate-200">
                    <dl class="divide-y divide-slate-200 p-4 sm:p-5 sm:pr-6">
                        <div class="py-3 first:pt-0 last:pb-0">
                            <dt class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Nombre</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $categoria->nombre }}</dd>
                        </div>
                        <div class="py-3 first:pt-0 last:pb-0">
                            <dt class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Vida útil de referencia</dt>
                            <dd class="mt-1">
                                @if($categoria->vida_util_meses !== null)
                                    <span class="inline-flex items-center rounded-md bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-900 ring-1 ring-amber-200/80 tabular-nums">
                                        {{ $categoria->vida_util_meses }} meses
                                    </span>
                                @else
                                    <span class="text-sm text-slate-500">Sin definir</span>
                                @endif
                            </dd>
                        </div>
                        <div class="py-3 first:pt-0 last:pb-0">
                            <dt class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Inventariable</dt>
                            <dd class="mt-1">
                                @if($categoria->es_inventariable)
                                    <span class="inline-flex items-center rounded-md bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-800 ring-1 ring-emerald-200/80">Sí</span>
                                @else
                                    <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-600 ring-1 ring-slate-200/80">No</span>
                                @endif
                            </dd>
                        </div>
                        <div class="py-3 first:pt-0 last:pb-0">
                            <dt class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Registrada</dt>
                            <dd class="mt-1 text-sm tabular-nums text-slate-800">{{ $categoria->created_at->format('d/m/Y H:i') }}</dd>
                        </div>
                    </dl>
                    <div class="border-t border-slate-200 p-4 sm:border-t-0 sm:p-5 sm:pl-6">
                        <dt class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Descripción</dt>
                        <dd class="mt-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 leading-relaxed">
                            {{ $categoria->descripcion ?? 'Sin descripción' }}
                        </dd>
                    </div>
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
                            <h3 class="text-sm font-semibold text-slate-900">Productos de esta categoría</h3>
                            <p class="text-xs text-slate-500">{{ $totalProductosPagina }} registros agrupados</p>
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
                                    <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide">Proveedor</th>
                                    <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide">Stock disp.</th>
                                    <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @foreach($productos as $producto)
                                @php
                                    $proveedor = $producto->ordenCompra->proveedor ?? $producto->proveedor;
                                    $stockDisp = $producto->stock_disponible ?? 0;
                                @endphp
                                <tr class="{{ $loop->even ? 'bg-slate-50/40' : 'bg-white' }} transition-colors hover:bg-slate-100/80">
                                    <td class="px-4 py-3.5 align-top tabular-nums text-xs text-slate-500">#{{ $producto->id }}</td>
                                    <td class="px-4 py-3.5 align-top">
                                        <span class="text-sm font-semibold text-slate-900">{{ $producto->nombre }}</span>
                                        @if($producto->codigo_barras)
                                            <div class="mt-0.5 flex flex-wrap items-center gap-1.5 text-[11px] text-slate-500">
                                                <code class="rounded bg-slate-100 px-1.5 py-0.5 font-mono text-slate-700">{{ $producto->codigo_barras }}</code>
                                                @if(($producto->cantidad_total ?? 1) > 1)
                                                    <span class="text-slate-600">({{ $producto->cantidad_total }} u.)</span>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 align-top">
                                        <span class="inline-flex max-w-[12rem] items-center rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700 ring-1 ring-slate-200/80 truncate" title="{{ $proveedor->razon_social ?? 'Sin proveedor' }}">
                                            {{ $proveedor->razon_social ?? 'Sin proveedor' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 align-top text-center tabular-nums">
                                        <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-800 ring-1 ring-slate-200/80">
                                            {{ $stockDisp }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 align-middle text-center">
                                        <a href="{{ route('inventario.productos.show-individual', $producto) }}"
                                           class="cat-action-btn"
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
                            <h4 class="text-base font-semibold text-slate-900">Sin productos en esta categoría</h4>
                            <p class="mx-auto mt-1 max-w-sm text-sm text-slate-600">
                                Aún no hay bienes clasificados bajo esta categoría.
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
                    <a href="{{ route('inventario.categorias.edit', $categoria) }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-3 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-slate-800">
                        <i class="fas fa-pen"></i>
                        Editar categoría
                    </a>
                    <a href="{{ route('inventario.productos.create') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        <i class="fas fa-plus text-slate-500"></i>
                        Crear producto
                    </a>
                    <a href="{{ route('inventario.categorias.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        <i class="fas fa-list text-slate-500"></i>
                        Ver todas las categorías
                    </a>
                </div>
            </article>

            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
                <div class="border-b border-slate-100 bg-slate-50/80 px-4 py-3">
                    <h3 class="text-sm font-semibold text-slate-900 flex items-center gap-2">
                        <i class="fas fa-chart-simple text-slate-500 text-xs"></i>
                        Estadísticas por estado
                    </h3>
                    <p class="mt-1 text-[11px] text-slate-500">
                        Unidades por estado patrimonial · {{ $categoria->productos_count }} registro(s) en categoría
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-2 p-4">
                    @foreach(ProductoEstado::opciones() as $opcionEstado)
                        @php
                            $cantidadEstado = $conteoPorEstado[$opcionEstado['value']] ?? 0;
                            $badgeClases = ProductoEstado::badgeClases($opcionEstado['value']);
                        @endphp
                        <div class="cat-stat-card ring-1 ring-inset {{ $badgeClases }}" title="{{ $opcionEstado['title'] }}">
                            <p class="text-xl font-bold tabular-nums leading-none">{{ $cantidadEstado }}</p>
                            <p class="mt-1.5 text-[10px] font-semibold uppercase tracking-wide leading-tight">
                                {{ $opcionEstado['label'] }}
                            </p>
                            <p class="mt-0.5 text-[9px] font-medium opacity-80">{{ $opcionEstado['abbr'] }}</p>
                        </div>
                    @endforeach
                    @if($registrosSinEstadoCatalogado > 0)
                        <div class="cat-stat-card ring-1 bg-slate-50 text-slate-700 ring-slate-200 col-span-2" title="Estados fuera del catálogo estándar">
                            <p class="text-xl font-bold tabular-nums leading-none">{{ $registrosSinEstadoCatalogado }}</p>
                            <p class="mt-1.5 text-[10px] font-semibold uppercase tracking-wide leading-tight">Otros estados</p>
                        </div>
                    @endif
                    <div class="cat-stat-card cat-stat-card--resumen col-span-2 ring-1 ring-slate-200">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total unidades (suma estados)</p>
                        <p class="mt-1 text-lg font-bold tabular-nums text-slate-900">{{ $totalUnidadesEstado + $registrosSinEstadoCatalogado }}</p>
                    </div>
                    <div class="cat-stat-card cat-stat-card--resumen col-span-2 ring-1 ring-slate-200">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Valor total (precio compra)</p>
                        <p class="mt-1 text-lg font-bold tabular-nums text-slate-900 break-all">${{ $valorFormateado }}</p>
                    </div>
                </div>
            </article>

            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
                <div class="border-b border-slate-100 bg-slate-50/80 px-4 py-3">
                    <h3 class="text-sm font-semibold text-slate-900">Última actualización</h3>
                </div>
                <div class="p-4">
                    <p class="text-sm tabular-nums text-slate-700">{{ $categoria->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </article>
        </div>
    </div>
</div>
@endsection
