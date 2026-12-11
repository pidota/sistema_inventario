@extends('layouts.inventario')

@push('styles')
    @include('inventario.productos.partials.styles')
    <style>
        .lotes-inventario-page .lotes-table-scroll {
            overflow: auto;
            scrollbar-width: thin;
            scrollbar-color: rgb(148 163 184 / 0.7) transparent;
        }
        .lotes-inventario-page .lotes-table-scroll::-webkit-scrollbar {
            height: 8px;
        }
        .lotes-inventario-page .lotes-table-scroll::-webkit-scrollbar-thumb {
            background-color: rgb(148 163 184 / 0.55);
            border-radius: 9999px;
        }

        .lotes-inventario-page .lotes-table thead th {
            background: linear-gradient(to bottom, rgb(248 250 252), rgb(241 245 249));
            position: sticky;
            top: 0;
            z-index: 2;
            box-shadow: 0 1px 0 0 rgb(226 232 240);
        }
        .lotes-inventario-page .lotes-table tbody td {
            border-bottom: 1px solid rgb(241 245 249);
        }
        .lotes-inventario-page .lotes-table tbody tr:hover {
            background-color: rgb(240 253 250 / 0.75);
        }

        .lotes-inventario-page .lotes-table tbody tr:hover td {
            background-color: rgb(248 250 252 / 0.95);
        }

        .lotes-inventario-page .lotes-pagination nav a[href] {
            border-color: rgb(226 232 240) !important;
            color: rgb(71 85 105) !important;
            background-color: rgb(241 245 249) !important;
        }
        .lotes-inventario-page .lotes-pagination nav a[href]:hover {
            background-color: rgb(226 232 240) !important;
            color: rgb(15 23 42) !important;
        }
        .lotes-inventario-page .lotes-pagination [aria-current="page"] > span {
            background-color: rgb(15 23 42) !important;
            color: white !important;
            border-color: rgb(15 23 42) !important;
        }
        .lotes-inventario-page .lotes-pagination span[aria-disabled="true"] span {
            color: rgb(148 163 184) !important;
            background-color: rgb(248 250 252) !important;
            border-color: rgb(226 232 240) !important;
        }

        .lotes-inventario-page .lotes-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.38rem 0.62rem;
            border-radius: 0.75rem;
            font-size: 0.72rem;
            font-weight: 700;
            line-height: 1;
            border: 1px solid transparent;
            transition: background-color 150ms ease, color 150ms ease, border-color 150ms ease;
            white-space: nowrap;
        }

        .lotes-inventario-page .lotes-action-btn--ver {
            background: rgb(255 255 255);
            color: rgb(51 65 85);
            border-color: rgb(226 232 240);
        }
        .lotes-inventario-page .lotes-action-btn--ver:hover {
            background: rgb(241 245 249);
            color: rgb(15 23 42);
            border-color: rgb(203 213 225);
        }

        .lotes-inventario-page .lotes-action-btn--editar {
            background: rgb(254 243 199);
            color: rgb(146 64 14);
            border-color: rgb(253 230 138);
        }
        .lotes-inventario-page .lotes-action-btn--editar:hover {
            background: rgb(252 211 77);
            color: rgb(120 53 15);
            border-color: rgb(234 179 8);
        }

        .lotes-inventario-page .lotes-action-btn--eliminar {
            background: rgb(254 226 226);
            color: rgb(190 18 60);
            border-color: rgb(254 202 202);
        }
        .lotes-inventario-page .lotes-action-btn--eliminar:hover {
            background: rgb(254 202 202);
            color: rgb(159 18 57);
            border-color: rgb(252 165 165);
        }
    </style>
@endpush

@section('title', 'Lotes de recepción')
@section('page-title', 'Lotes de recepción municipal')
@section('page-description', 'Listado de lotes (trazabilidad). Ver detalle por unidades en cada código.')

@section('content')
    <div class="lotes-inventario-page w-full max-w-none space-y-8 pb-10">
        {{-- Cabecera --}}
        <div class="relative overflow-hidden rounded-3xl border border-slate-200 bg-gradient-to-br from-slate-50/90 via-white to-slate-50 shadow-sm">
            <div class="absolute -right-16 -top-16 h-48 w-48 rounded-full bg-slate-200/60 blur-3xl pointer-events-none" aria-hidden="true"></div>
            <div class="relative px-6 py-8 sm:px-8 sm:py-9 flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
                <div class="space-y-3 max-w-3xl">
                    <span class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 text-xs font-bold uppercase tracking-wider text-slate-700 ring-1 ring-slate-200 shadow-sm">
                        <i class="fas fa-layer-group text-slate-500"></i>
                        Lotes de recepción
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">Gestión de lotes</h1>
                </div>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <a href="{{ route('inventario.lotes.create') }}"
                       class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-slate-900 text-white text-sm font-semibold border border-slate-900 shadow-sm hover:bg-slate-800 hover:border-slate-800 transition-all">
                        <i class="fas fa-plus"></i>
                        Nuevo lote
                    </a>
                    <a href="{{ route('inventario.productos.index') }}"
                       class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-slate-800 text-sm font-semibold border border-slate-200/90 shadow-sm hover:border-slate-300 hover:bg-slate-50 hover:text-slate-900 transition-all">
                        <i class="fas fa-arrow-left text-slate-500"></i>
                        Volver a gestión
                    </a>
                </div>
            </div>
        </div>

        {{-- Card tabla --}}
        <div class="rounded-3xl border border-slate-200/90 bg-white shadow-md shadow-slate-200/40 ring-1 ring-slate-100 overflow-hidden">
            <div class="border-b border-slate-100 bg-slate-50/80 px-6 py-4 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Búsqueda</h2>
                    <p class="text-xs text-slate-500">Filtra por código o descripción.</p>
                </div>
            </div>

            <form method="GET" action="{{ route('inventario.productos.lotes') }}" class="px-6 py-5 flex flex-wrap gap-3 items-end">
                <div class="min-w-[260px] flex-1">
                    <label class="form-label" for="buscar">Buscar</label>
                    <input type="search" name="buscar" id="buscar" value="{{ request('buscar') }}" placeholder="Código o descripción" class="form-input w-full">
                </div>
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-slate-900 text-white text-sm font-semibold shadow-md shadow-slate-900/20 hover:bg-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-500 focus-visible:ring-offset-2 transition-colors">
                    <i class="fas fa-filter"></i>
                    Filtrar
                </button>
            </form>

            <div class="lotes-table-scroll overflow-x-auto border-t border-slate-100">
                <table class="lotes-table min-w-full text-sm">
                    <thead class="text-left text-[11px] font-bold uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-5 py-3.5">Código</th>
                            <th class="px-5 py-3.5">Descripción</th>
                            <th class="px-5 py-3.5">Orden compra</th>
                            <th class="px-5 py-3.5">Productos</th>
                            <th class="px-5 py-3.5 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lotes as $lote)
                            <tr class="transition-colors">
                                <td class="px-5 py-3.5 align-top">
                                    <span class="font-mono font-semibold text-slate-900">{{ $lote->codigo }}</span>
                                </td>
                                <td class="px-5 py-3.5 align-top">
                                    @if($lote->descripcion)
                                        <div class="text-xs text-slate-500 mt-0.5 line-clamp-2">{{ $lote->descripcion }}</div>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 align-top text-slate-700">
                                    @php($ordenLote = $lote->ordenCompraEfectiva())
                                    @if($ordenLote)
                                        <a href="{{ route('inventario.ordenes-compra.show', $ordenLote) }}"
                                           class="text-slate-700 hover:text-slate-900 font-semibold hover:underline">
                                            {{ $ordenLote->numero_orden }}
                                        </a>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 align-top text-slate-800">{{ $lote->productos_count }}</td>
                                <td class="px-5 py-3.5 align-top text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-3">
                                        <a href="{{ route('inventario.productos.ver-lote', $lote->codigo) }}"
                                           class="lotes-action-btn lotes-action-btn--ver"
                                           title="Unidades del lote">
                                            <i class="fas fa-eye text-[11px]"></i>
                                            Ver
                                        </a>
                                        <a href="{{ route('inventario.lotes.edit', $lote) }}"
                                           class="lotes-action-btn lotes-action-btn--editar">
                                            <i class="fas fa-pen-to-square text-[11px]"></i>
                                            Editar
                                        </a>
                                        <form action="{{ route('inventario.lotes.destroy', $lote) }}"
                                              method="POST"
                                              onsubmit="return confirm('¿Eliminar este lote? Solo si no tiene productos.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="lotes-action-btn lotes-action-btn--eliminar">
                                                <i class="fas fa-trash text-[11px]"></i>
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center text-slate-500">
                                    No hay lotes. Crea uno o genera desde una orden de compra.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($lotes->hasPages())
                <div class="lotes-pagination px-6 py-4 border-t border-slate-100">
                    {{ $lotes->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
