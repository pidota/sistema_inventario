@extends('layouts.inventario')

@push('styles')
<style>
    .oc-page .oc-action-btn {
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
    .oc-page .oc-action-btn--ver {
        background: rgb(255 255 255);
        color: rgb(51 65 85);
        border-color: rgb(226 232 240);
    }
    .oc-page .oc-action-btn--ver:hover {
        background: rgb(241 245 249);
        color: rgb(15 23 42);
        border-color: rgb(203 213 225);
    }
    .oc-page .oc-action-btn--editar {
        background: rgb(254 243 199);
        color: rgb(146 64 14);
        border-color: rgb(253 230 138);
    }
    .oc-page .oc-action-btn--editar:hover {
        background: rgb(252 211 77);
        color: rgb(120 53 15);
    }
    .oc-page .oc-action-btn--factura {
        background: rgb(236 253 245);
        color: rgb(4 120 87);
        border-color: rgb(167 243 208);
    }
    .oc-page .oc-action-btn--factura:hover {
        background: rgb(209 250 229);
        color: rgb(6 95 70);
    }
    .oc-page .oc-action-btn--subir {
        background: rgb(241 245 249);
        color: rgb(51 65 85);
        border-color: rgb(226 232 240);
    }
    .oc-page .oc-action-btn--subir:hover {
        background: rgb(226 232 240);
        color: rgb(15 23 42);
    }
    .oc-page .oc-action-btn--eliminar {
        background: rgb(254 226 226);
        color: rgb(190 18 60);
        border-color: rgb(254 202 202);
    }
    .oc-page .oc-action-btn--eliminar:hover {
        background: rgb(254 202 202);
        color: rgb(159 18 57);
    }
</style>
@endpush

@section('title', 'Procesos de compra')
@section('page-title', 'Procesos de compra')
@section('page-description', 'Gestiona los procesos de compra del inventario')

@section('content')
@php
    $totalOrdenes = $ordenes->total();
    $filtroNuevas = request()->boolean('solo_nuevas');
@endphp
<div class="oc-page min-w-0 space-y-4 pb-2">
    @if($filtroNuevas)
        <div class="flex items-center justify-between gap-2 rounded-xl border border-violet-200 bg-violet-50 px-4 py-3 text-sm text-violet-900">
            <span><i class="fas fa-bell mr-2"></i>Mostrando órdenes creadas por Adquisiciones o Finanzas que aún no has revisado.</span>
            <a href="{{ route('inventario.ordenes-compra.index') }}" class="shrink-0 text-xs font-semibold underline">Ver todas</a>
        </div>
    @endif
    {{-- Cabecera --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/80 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="min-w-0">
                <div class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                    <i class="fas fa-shopping-cart mr-1.5 text-slate-500 text-[10px]"></i>
                    Encargado inventario
                </div>
                <h2 class="mt-2 text-xl font-semibold leading-tight text-slate-900 sm:text-2xl">Procesos de compra</h2>
                <p class="mt-1 max-w-3xl text-xs leading-snug text-slate-600 sm:text-sm">
                    Órdenes de compra, proveedores, fuentes de financiamiento y seguimiento de facturas.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white shadow-sm">
                    <i class="fas fa-file-invoice text-[10px] opacity-80"></i>
                    {{ $totalOrdenes }} en total
                </span>
                <a href="{{ route('inventario.ordenes-compra.create') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-500 focus-visible:ring-offset-2">
                    <i class="fas fa-plus text-[11px]"></i>
                    Nueva orden
                </a>
            </div>
        </div>
    </div>

    {{-- Tabla y filtros --}}
    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="border-b border-slate-100 bg-white px-4 py-3 sm:px-5">
            <div class="flex items-center gap-3">
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-white">
                    <i class="fas fa-filter text-sm" aria-hidden="true"></i>
                </span>
                <div>
                    <h3 class="text-sm font-semibold text-slate-900">Filtros de búsqueda</h3>
                    <p class="text-xs text-slate-500">Filtra por número, proveedor o fuente de financiamiento.</p>
                </div>
            </div>
        </div>

        <div class="border-b border-slate-100 bg-slate-50/50 px-4 py-4 sm:px-5">
            <form id="filtrosForm" method="GET" action="{{ route('inventario.ordenes-compra.index') }}">
                <div class="grid grid-cols-1 gap-3 md:grid-cols-2 lg:grid-cols-4 lg:items-end">
                    <div>
                        <label for="search" class="mb-1 block text-xs font-semibold text-slate-700">Buscar</label>
                        <input type="text"
                               id="search" name="search"
                               value="{{ request('search') }}"
                               placeholder="Número de orden o proveedor"
                               onkeyup="filtrarTabla()"
                               class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-500/20">
                    </div>
                    <div>
                        <label for="fuente_financiamiento" class="mb-1 block text-xs font-semibold text-slate-700">Fuente financiamiento</label>
                        <input type="text"
                               id="fuente_financiamiento" name="fuente_financiamiento"
                               value="{{ request('fuente_financiamiento') }}"
                               placeholder="Buscar por fuente…"
                               onkeyup="filtrarTabla()"
                               class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-500/20">
                    </div>
                    <div>
                        <label for="proveedor_id" class="mb-1 block text-xs font-semibold text-slate-700">Proveedor</label>
                        <select id="proveedor_id" name="proveedor_id" onchange="filtrarTabla()"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-500/20">
                            <option value="">Todos los proveedores</option>
                            @foreach($proveedores as $proveedor)
                                <option value="{{ $proveedor->id }}" {{ request('proveedor_id') == $proveedor->id ? 'selected' : '' }}>
                                    {{ $proveedor->razon_social }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-end">
                        <div class="min-w-0 flex-1">
                            <label for="sort_by" class="mb-1 block text-xs font-semibold text-slate-700">Ordenar por</label>
                            <select id="sort_by" name="sort_by" onchange="filtrarTabla()"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-500/20">
                                <option value="fecha_orden" {{ request('sort_by') == 'fecha_orden' ? 'selected' : '' }}>Fecha de orden</option>
                                <option value="numero_orden" {{ request('sort_by') == 'numero_orden' ? 'selected' : '' }}>Número de orden</option>
                                <option value="fuente_financiamiento" {{ request('sort_by') == 'fuente_financiamiento' ? 'selected' : '' }}>Fuente financiamiento</option>
                                <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Fecha creación</option>
                            </select>
                        </div>
                        <a href="{{ route('inventario.ordenes-compra.index') }}"
                           class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                            <i class="fas fa-times text-[10px]"></i>
                            Limpiar
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto" id="ordenesTablaContainer">
            @if($ordenes->count() > 0)
                <table class="min-w-full border-collapse text-[13px] leading-snug text-slate-800">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-slate-600">
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide">N° orden</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide">Proveedor</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide">Creado por</th>
                            <th class="px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wide">Fuente financiamiento</th>
                            <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide">Fecha orden</th>
                            <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide">Productos</th>
                            <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide">Factura</th>
                            <th class="px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wide">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($ordenes as $orden)
                        <tr class="{{ $loop->even ? 'bg-slate-50/40' : 'bg-white' }} transition-colors hover:bg-slate-100/80"
                            data-numero-orden="{{ strtolower($orden->numero_orden) }}"
                            data-proveedor="{{ strtolower($orden->proveedor->razon_social) }}"
                            data-fuente-financiamiento="{{ strtolower((string) ($orden->fuente_financiamiento ?? '')) }}"
                            data-proveedor-id="{{ $orden->proveedor_id }}">
                            <td class="px-4 py-3.5 align-top">
                                <span class="font-mono text-sm font-semibold text-slate-900 tabular-nums">{{ $orden->numero_orden }}</span>
                            </td>
                            <td class="px-4 py-3.5 align-top">
                                <span class="text-sm font-medium text-slate-900">{{ $orden->proveedor->razon_social }}</span>
                            </td>
                            <td class="px-4 py-3.5 align-top">
                                <div class="flex flex-col items-start gap-1">
                                    <span class="inline-flex items-center rounded-md px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide ring-1
                                        {{ \App\Support\OrdenCompraOrigen::esExterno($orden->origen_creador) ? 'bg-violet-50 text-violet-900 ring-violet-200' : 'bg-slate-100 text-slate-700 ring-slate-200' }}">
                                        {{ $orden->etiquetaOrigenCreador() }}
                                    </span>
                                    <span class="text-xs text-slate-600">{{ $orden->usuario->name ?? '—' }}</span>
                                    @if($orden->esNuevaParaInventario())
                                        <span class="inline-flex items-center rounded-md bg-red-100 px-1.5 py-0.5 text-[10px] font-bold text-red-800">Nueva</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3.5 align-top">
                                <span class="inline-flex items-center rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-700 ring-1 ring-slate-200/80">
                                    {{ $orden->fuente_financiamiento ?? '—' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 align-top text-center tabular-nums text-sm text-slate-700">
                                {{ $orden->fecha_orden->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3.5 align-top text-center">
                                <span class="inline-flex items-center gap-1 rounded-md bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-800 ring-1 ring-slate-200/80">
                                    <i class="fas fa-box text-[10px] text-slate-500"></i>
                                    {{ $orden->productos->count() }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 align-top text-center">
                                @if($orden->documento_factura)
                                    <span class="inline-flex items-center gap-1 rounded-md bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-800 ring-1 ring-emerald-200/80" title="Factura subida">
                                        <i class="fas fa-check-circle text-[10px]"></i>
                                        Subida
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-md bg-amber-50 px-2 py-0.5 text-xs font-semibold text-amber-900 ring-1 ring-amber-200/80" title="Sin factura">
                                        <i class="fas fa-clock text-[10px]"></i>
                                        Pendiente
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 align-middle text-center">
                                <div class="inline-flex items-center justify-center gap-1.5">
                                    <a href="{{ route('inventario.ordenes-compra.show', $orden) }}"
                                       class="oc-action-btn oc-action-btn--ver"
                                       title="Ver detalles">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('inventario.ordenes-compra.edit', $orden) }}"
                                       class="oc-action-btn oc-action-btn--editar"
                                       title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if($orden->documento_factura)
                                        <a href="{{ route('inventario.ordenes-compra.ver-documento', $orden) }}"
                                           target="_blank"
                                           class="oc-action-btn oc-action-btn--factura"
                                           title="Ver factura">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
                                    @else
                                        <button type="button"
                                                class="oc-action-btn oc-action-btn--subir"
                                                onclick="uploadDocument({{ $orden->id }})"
                                                title="Subir factura">
                                            <i class="fas fa-upload"></i>
                                        </button>
                                    @endif
                                    <button type="button"
                                            class="oc-action-btn oc-action-btn--eliminar"
                                            onclick="confirmarEliminacion('{{ route('inventario.ordenes-compra.destroy', $orden) }}')"
                                            title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($ordenes->hasPages())
                    <div class="border-t border-slate-100 bg-slate-50/80 px-4 py-3">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-xs text-slate-600">
                                Mostrando {{ $ordenes->firstItem() }} a {{ $ordenes->lastItem() }} de {{ $ordenes->total() }} órdenes
                            </p>
                            <div>{{ $ordenes->appends(request()->query())->links() }}</div>
                        </div>
                    </div>
                @endif
            @else
                <div id="ordenesEstadoVacio" class="px-6 py-16 text-center">
                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-500 ring-1 ring-slate-200">
                        <i class="fas fa-shopping-cart text-2xl" aria-hidden="true"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900">No hay procesos de compra registrados</h3>
                    <p class="mx-auto mt-2 max-w-md text-sm text-slate-600">
                        Crea tu primera orden para registrar proveedor, fuente de financiamiento y productos del proceso.
                    </p>
                    <a href="{{ route('inventario.ordenes-compra.create') }}"
                       class="mt-6 inline-flex items-center gap-2 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-800">
                        <i class="fas fa-plus text-xs"></i>
                        Crear primera orden
                    </a>
                </div>
            @endif
        </div>
    </article>

    {{-- Modal subir factura --}}
    <div id="uploadModal" class="fixed inset-0 z-[10050] hidden items-center justify-center bg-slate-900/50 p-4 overflow-y-auto">
        <div class="relative mx-auto w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between bg-slate-900 px-5 py-4">
                <div>
                    <h3 class="text-base font-semibold text-white flex items-center gap-2">
                        <i class="fas fa-upload"></i>
                        Subir factura
                    </h3>
                    <p class="mt-0.5 text-xs text-slate-300">Adjunta el documento de la orden de compra</p>
                </div>
                <button type="button" onclick="closeUploadModal(event)" class="rounded-lg p-1.5 text-slate-300 hover:bg-slate-800 hover:text-white" aria-label="Cerrar">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="uploadForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="space-y-4 p-5">
                    <div>
                        <label for="numero_factura" class="mb-1.5 block text-xs font-semibold text-slate-700">
                            Número de factura
                        </label>
                        <input type="text" id="numero_factura" name="numero_factura"
                               class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"
                               placeholder="Ej: 123456">
                    </div>
                    <div>
                        <label for="documento_factura" class="mb-1.5 block text-xs font-semibold text-slate-700">
                            Seleccionar archivo
                        </label>
                        <input type="file"
                               id="documento_factura" name="documento_factura"
                               accept=".pdf,.jpg,.jpeg,.png" required
                               class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-slate-700 focus:border-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-500/20">
                        <p class="mt-1.5 text-xs text-slate-500">
                            Formatos: PDF, JPG, JPEG, PNG. Máximo 10 MB.
                        </p>
                    </div>
                </div>
                <div class="flex justify-end gap-2 border-t border-slate-100 bg-slate-50 px-5 py-4">
                    <button type="button" onclick="closeUploadModal(event)"
                            class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                        <i class="fas fa-upload mr-1.5 text-xs"></i>
                        Subir documento
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const rutasOrdenes = {
    subirDocumento: @json(route('inventario.ordenes-compra.subir-documento', ['orden' => '__ID__'])),
};

function urlOrdenConId(template, id) {
    return template.replace('__ID__', encodeURIComponent(id));
}

function filtrarTabla() {
    const estadoVacio = document.getElementById('ordenesEstadoVacio');
    if (estadoVacio) {
        return;
    }

    const searchInput = document.getElementById('search');
    const fuenteInput = document.getElementById('fuente_financiamiento');
    const proveedorSelect = document.getElementById('proveedor_id');

    const searchTerm = (searchInput ? searchInput.value.toLowerCase() : '').trim();
    const fuenteTerm = (fuenteInput ? fuenteInput.value.toLowerCase() : '').trim();
    const proveedorFiltro = proveedorSelect ? proveedorSelect.value : '';

    const filas = document.querySelectorAll('tbody tr[data-numero-orden]');
    if (filas.length === 0) {
        return;
    }

    let filasVisibles = 0;

    filas.forEach(fila => {
        const numeroOrden = fila.getAttribute('data-numero-orden') || '';
        const proveedor = fila.getAttribute('data-proveedor') || '';
        const fuente = fila.getAttribute('data-fuente-financiamiento') || '';
        const proveedorId = fila.getAttribute('data-proveedor-id') || '';

        let coincideBusqueda = true;
        if (searchTerm) {
            coincideBusqueda = numeroOrden.includes(searchTerm) ||
                               proveedor.includes(searchTerm) ||
                               fila.textContent.toLowerCase().includes(searchTerm);
        }

        let coincideFuente = true;
        if (fuenteTerm) {
            coincideFuente = fuente.includes(fuenteTerm);
        }

        let coincideProveedor = true;
        if (proveedorFiltro) {
            coincideProveedor = proveedorId === proveedorFiltro;
        }

        if (coincideBusqueda && coincideFuente && coincideProveedor) {
            fila.style.display = '';
            filasVisibles++;
        } else {
            fila.style.display = 'none';
        }
    });

    const tablaContainer = document.getElementById('ordenesTablaContainer');
    const tbody = tablaContainer ? tablaContainer.querySelector('tbody') : null;
    let mensajeNoResultados = document.getElementById('mensaje-no-resultados');

    if (filasVisibles === 0) {
        if (!mensajeNoResultados && tablaContainer) {
            mensajeNoResultados = document.createElement('div');
            mensajeNoResultados.id = 'mensaje-no-resultados';
            mensajeNoResultados.className = 'border-t border-slate-100 px-6 py-12 text-center';
            mensajeNoResultados.innerHTML = `
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-500 ring-1 ring-slate-200">
                    <i class="fas fa-search text-xl"></i>
                </div>
                <h5 class="text-base font-semibold text-slate-900 mb-1">No se encontraron órdenes</h5>
                <p class="text-sm text-slate-600">Intenta ajustar los filtros de búsqueda</p>
            `;
            tablaContainer.appendChild(mensajeNoResultados);
        }
        if (mensajeNoResultados) {
            mensajeNoResultados.style.display = 'block';
        }
        if (tbody) {
            tbody.style.display = 'none';
        }
    } else {
        if (mensajeNoResultados) {
            mensajeNoResultados.style.display = 'none';
        }
        if (tbody) {
            tbody.style.display = '';
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const filtrosForm = document.getElementById('filtrosForm');
    if (filtrosForm) {
        filtrosForm.addEventListener('submit', function(e) {
            e.preventDefault();
            filtrarTabla();
        });
    }
    setTimeout(filtrarTabla, 100);
});

function closeUploadModal(event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }
    const modal = document.getElementById('uploadModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
    const form = document.getElementById('uploadForm');
    if (form) {
        form.reset();
    }
}

function uploadDocument(ordenId) {
    const modal = document.getElementById('uploadModal');
    const form = document.getElementById('uploadForm');
    form.action = urlOrdenConId(rutasOrdenes.subirDocumento, ordenId);
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.classList.add('overflow-hidden');
}

document.getElementById('uploadModal')?.addEventListener('click', function(event) {
    if (event.target === this) {
        closeUploadModal(event);
    }
});

function confirmarEliminacion(url) {
    if (confirm('¿Estás seguro de que deseas eliminar este proceso de compra?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = url;

        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';

        const tokenField = document.createElement('input');
        tokenField.type = 'hidden';
        tokenField.name = '_token';
        tokenField.value = '{{ csrf_token() }}';

        form.appendChild(methodField);
        form.appendChild(tokenField);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush
