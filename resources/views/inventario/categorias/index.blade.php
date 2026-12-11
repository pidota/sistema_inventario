@extends('layouts.inventario')

@push('styles')
<style>
    .cat-page .cat-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2rem;
        height: 2rem;
        border-radius: 0.75rem;
        font-size: 0.75rem;
        border: 1px solid transparent;
        transition: background-color 150ms ease, color 150ms ease, border-color 150ms ease;
    }
    .cat-page .cat-action-btn--ver {
        background: rgb(255 255 255);
        color: rgb(51 65 85);
        border-color: rgb(226 232 240);
    }
    .cat-page .cat-action-btn--ver:hover {
        background: rgb(241 245 249);
        color: rgb(15 23 42);
        border-color: rgb(203 213 225);
    }
    .cat-page .cat-action-btn--editar {
        background: rgb(254 243 199);
        color: rgb(146 64 14);
        border-color: rgb(253 230 138);
    }
    .cat-page .cat-action-btn--editar:hover {
        background: rgb(252 211 77);
        color: rgb(120 53 15);
    }
    .cat-page .cat-action-btn--eliminar {
        background: rgb(254 226 226);
        color: rgb(190 18 60);
        border-color: rgb(254 202 202);
    }
    .cat-page .cat-action-btn--eliminar:hover {
        background: rgb(254 202 202);
        color: rgb(159 18 57);
    }
    .cat-page .cat-toggle-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        max-width: 11rem;
        padding: 0.35rem 0.55rem;
        border-radius: 0.75rem;
        font-size: 0.65rem;
        font-weight: 700;
        line-height: 1.2;
        border: 1px solid transparent;
        transition: background-color 150ms ease, color 150ms ease, border-color 150ms ease;
    }
    .cat-page .cat-toggle-btn--off {
        background: rgb(236 253 245);
        color: rgb(4 120 87);
        border-color: rgb(167 243 208);
    }
    .cat-page .cat-toggle-btn--off:hover {
        background: rgb(209 250 229);
    }
    .cat-page .cat-toggle-btn--on {
        background: rgb(254 243 199);
        color: rgb(146 64 14);
        border-color: rgb(253 230 138);
    }
    .cat-page .cat-toggle-btn--on:hover {
        background: rgb(252 211 77);
    }
    .cat-page .cat-filters-grid {
        display: grid;
        width: 100%;
        gap: 0.75rem 1rem;
        grid-template-columns: minmax(0, 1fr);
    }
    @media (min-width: 768px) {
        .cat-page .cat-filters-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .cat-page .cat-filters-field--buscar {
            grid-column: 1 / -1;
        }
        .cat-page .cat-filters-actions {
            grid-column: 1 / -1;
        }
    }
    @media (min-width: 1200px) {
        .cat-page .cat-filters-grid {
            grid-template-columns: minmax(0, 1fr) 13rem 12rem auto;
            align-items: end;
        }
        .cat-page .cat-filters-field--buscar,
        .cat-page .cat-filters-actions {
            grid-column: auto;
        }
    }
    .cat-page .cat-filter-control {
        display: block;
        width: 100%;
        box-sizing: border-box;
    }
    .cat-page .cat-filters-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        align-items: center;
    }
    @media (min-width: 1200px) {
        .cat-page .cat-filters-actions {
            flex-wrap: nowrap;
            padding-bottom: 0.125rem;
        }
    }
</style>
@endpush

@section('title', 'Gestión de categorías')
@section('page-title', 'Gestión de categorías')
@section('page-description', 'Administra todas las categorías del sistema')

@section('content')
@php
    $totalCategorias = $categorias->total();
    $inputClass = 'w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-500/20';
@endphp
<div class="cat-page min-w-0 space-y-4 pb-2">
    {{-- Cabecera --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="min-w-0">
                <div class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                    <i class="fas fa-tags mr-1.5 text-slate-500 text-[10px]"></i>
                    Encargado inventario
                </div>
                <h2 class="mt-2 text-xl font-semibold leading-tight text-slate-900 sm:text-2xl">Gestión de categorías</h2>
                <p class="mt-1 max-w-3xl text-xs leading-snug text-slate-600 sm:text-sm">
                    Clasificación de bienes, vida útil por defecto y control de categorías inventariables.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white shadow-sm">
                    <i class="fas fa-folder text-[10px] opacity-80"></i>
                    {{ $totalCategorias }} en total
                </span>
                <a href="{{ route('inventario.productos.index') }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-[10px]"></i>
                    Gestión productos
                </a>
                <a href="{{ route('inventario.categorias.create') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-500 focus-visible:ring-offset-2">
                    <i class="fas fa-plus text-[11px]"></i>
                    Nueva categoría
                </a>
            </div>
        </div>
    </div>

    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        {{-- Filtros --}}
        <div class="border-b border-slate-100 bg-white px-4 py-3 sm:px-5">
            <div class="flex items-center gap-3">
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-white">
                    <i class="fas fa-filter text-sm" aria-hidden="true"></i>
                </span>
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Filtros de búsqueda</h3>
                    <p class="text-xs text-slate-500">Busca por nombre o descripción y ordena el listado.</p>
                </div>
            </div>
        </div>

        <div class="border-b border-slate-100 bg-slate-50/50 px-4 py-4 sm:px-5">
            <form method="GET" action="{{ route('inventario.categorias.index') }}" class="cat-filters-form w-full max-w-none">
                <div class="cat-filters-grid">
                    <div class="cat-filters-field cat-filters-field--buscar min-w-0">
                        <label for="search" class="mb-1 block text-xs font-semibold text-slate-700">Buscar</label>
                        <input type="text"
                               id="search" name="search"
                               value="{{ request('search') }}"
                               placeholder="Nombre o descripción de la categoría"
                               class="cat-filter-control {{ $inputClass }}">
                    </div>
                    <div class="cat-filters-field min-w-0">
                        <label for="sort" class="mb-1 block text-xs font-semibold text-slate-700">Ordenar por</label>
                        <select id="sort" name="sort" class="cat-filter-control {{ $inputClass }}">
                            <option value="nombre" {{ request('sort', 'nombre') == 'nombre' ? 'selected' : '' }}>Nombre</option>
                            <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Fecha de creación</option>
                        </select>
                    </div>
                    <div class="cat-filters-field min-w-0">
                        <label for="direction" class="mb-1 block text-xs font-semibold text-slate-700">Dirección</label>
                        <select id="direction" name="direction" class="cat-filter-control {{ $inputClass }}">
                            <option value="asc" {{ request('direction', 'asc') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                            <option value="desc" {{ request('direction') == 'desc' ? 'selected' : '' }}>Descendente</option>
                        </select>
                    </div>
                    <div class="cat-filters-actions">
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-slate-800 whitespace-nowrap">
                            <i class="fas fa-search text-[10px]"></i>
                            Buscar
                        </button>
                        <a href="{{ route('inventario.categorias.index') }}"
                           class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 whitespace-nowrap">
                            <i class="fas fa-times text-[10px]"></i>
                            Limpiar
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <div class="border-b border-slate-100 bg-white px-4 py-3 sm:px-5">
            <div class="flex items-center justify-between gap-2">
                <h3 class="text-sm font-semibold text-slate-900">Categorías registradas</h3>
                <span class="text-xs text-slate-500 tabular-nums">{{ $categorias->count() }} en esta página</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            @if($categorias->count() > 0)
                <table class="min-w-full border-collapse text-[13px] leading-snug text-slate-800">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-slate-600">
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide">ID</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide">Nombre</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide min-w-[10rem]">Descripción</th>
                            <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide whitespace-nowrap">Vida útil</th>
                            <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide">Inventariable</th>
                            <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide min-w-[9rem]">Control</th>
                            <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide">Productos</th>
                            <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide whitespace-nowrap">Creada</th>
                            <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($categorias as $categoria)
                        <tr class="{{ $loop->even ? 'bg-slate-50/40' : 'bg-white' }} transition-colors hover:bg-slate-100/80">
                            <td class="px-4 py-3.5 align-top tabular-nums text-xs text-slate-500">#{{ $categoria->id }}</td>
                            <td class="px-4 py-3.5 align-top">
                                <span class="text-sm font-semibold text-slate-900">{{ $categoria->nombre }}</span>
                            </td>
                            <td class="px-4 py-3.5 align-top text-xs text-slate-600">
                                <span class="line-clamp-2" title="{{ $categoria->descripcion ?? '' }}">
                                    {{ $categoria->descripcion ?? 'Sin descripción' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 align-top text-center">
                                @if($categoria->vida_util_meses !== null)
                                    <span class="inline-flex items-center rounded-md bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-900 ring-1 ring-amber-200/80 tabular-nums">
                                        {{ $categoria->vida_util_meses }} mes.
                                    </span>
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 align-top text-center">
                                @if($categoria->es_inventariable)
                                    <span class="inline-flex items-center rounded-md bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-800 ring-1 ring-emerald-200/80">Sí</span>
                                @else
                                    <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-600 ring-1 ring-slate-200/80">No</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 align-top text-center">
                                <form method="POST" action="{{ route('inventario.categorias.toggle-inventariable', $categoria) }}" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class="cat-toggle-btn {{ $categoria->es_inventariable ? 'cat-toggle-btn--on' : 'cat-toggle-btn--off' }}"
                                            title="Cambiar estado inventariable">
                                        {{ $categoria->es_inventariable ? 'Marcar NO inventariable' : 'Marcar inventariable' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3.5 align-top text-center">
                                <span class="inline-flex items-center gap-1 rounded-md bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-800 ring-1 ring-slate-200/80">
                                    <i class="fas fa-box text-[10px] text-slate-500"></i>
                                    {{ $categoria->productos_count ?? 0 }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 align-top text-center tabular-nums text-xs text-slate-700 whitespace-nowrap">
                                {{ $categoria->created_at->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3.5 align-middle text-center">
                                <div class="inline-flex items-center justify-center gap-1.5">
                                    <a href="{{ route('inventario.categorias.show', $categoria) }}"
                                       class="cat-action-btn cat-action-btn--ver"
                                       title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('inventario.categorias.edit', $categoria) }}"
                                       class="cat-action-btn cat-action-btn--editar"
                                       title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button"
                                            onclick="confirmarEliminacion('{{ route('inventario.categorias.destroy', $categoria) }}')"
                                            class="cat-action-btn cat-action-btn--eliminar"
                                            title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($categorias->hasPages())
                    <div class="border-t border-slate-100 bg-slate-50/80 px-4 py-3">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-xs text-slate-600">
                                Mostrando {{ $categorias->firstItem() }} a {{ $categorias->lastItem() }} de {{ $categorias->total() }} categorías
                            </p>
                            <div>{{ $categorias->appends(request()->query())->links() }}</div>
                        </div>
                    </div>
                @endif
            @else
                <div class="px-6 py-16 text-center">
                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-500 ring-1 ring-slate-200">
                        <i class="fas fa-tags text-2xl" aria-hidden="true"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900">No hay categorías registradas</h3>
                    <p class="mx-auto mt-2 max-w-md text-sm text-slate-600">
                        Comienza agregando tu primera categoría al sistema de inventario.
                    </p>
                    <a href="{{ route('inventario.categorias.create') }}"
                       class="mt-6 inline-flex items-center gap-2 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-800">
                        <i class="fas fa-plus text-xs"></i>
                        Agregar primera categoría
                    </a>
                </div>
            @endif
        </div>
    </article>
</div>
@endsection

@push('scripts')
<script>
function confirmarEliminacion(destroyUrl) {
    if (confirm('¿Estás seguro de que deseas eliminar esta categoría? Esta acción no se puede deshacer.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = destroyUrl;

        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';

        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';

        form.appendChild(csrfToken);
        form.appendChild(methodField);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush
