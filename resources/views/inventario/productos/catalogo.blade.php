@extends('layouts.inventario')

@push('styles')
    @include('inventario.productos.partials.styles')
    <style>
        /* Solo catálogo: scroll de tabla + cabecera fija + paginación legible (sin tocar el CSS global del build) */
        .catalogo-inventario-page .catalogo-table-scroll {
            max-height: min(70vh, 52rem);
            overflow: auto;
            scrollbar-width: thin;
            scrollbar-color: rgb(148 163 184 / 0.7) transparent;
        }
        .catalogo-inventario-page .catalogo-table-scroll::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        .catalogo-inventario-page .catalogo-table-scroll::-webkit-scrollbar-thumb {
            background-color: rgb(148 163 184 / 0.55);
            border-radius: 9999px;
        }
        .catalogo-inventario-page table.catalogo-table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: linear-gradient(to bottom, rgb(248 250 252), rgb(241 245 249));
            box-shadow: 0 1px 0 0 rgb(226 232 240);
        }
        .catalogo-inventario-page table.catalogo-table {
            border-collapse: separate;
            border-spacing: 0;
        }
        .catalogo-inventario-page table.catalogo-table tbody td {
            border-bottom: 1px solid rgb(241 245 249);
        }
        .catalogo-inventario-page table.catalogo-table tbody tr:last-child td {
            border-bottom: none;
        }
        .catalogo-inventario-page .catalogo-table tbody tr {
            transition: background-color 160ms ease, transform 120ms ease;
        }
        .catalogo-inventario-page .catalogo-table tbody tr:hover {
            background-color: rgb(240 253 250 / 0.75) !important;
        }
        .catalogo-inventario-page .catalogo-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            border-radius: 9999px;
            padding: 0.25rem 0.6rem;
            font-size: 0.7rem;
            font-weight: 700;
            line-height: 1;
            letter-spacing: 0.01em;
            border: 1px solid transparent;
        }
        .catalogo-inventario-page .catalogo-acciones a {
            min-width: 4.65rem;
        }
        .catalogo-inventario-page .filtro-card {
            border: 1px solid rgb(226 232 240);
            border-radius: 0.9rem;
            background: linear-gradient(to bottom, rgb(255 255 255), rgb(248 250 252));
            padding: 0.72rem 0.8rem;
        }
        .catalogo-inventario-page .filtro-card .form-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: rgb(71 85 105);
            margin-bottom: 0.4rem;
        }
        .catalogo-inventario-page .filtros-esenciales-row {
            display: grid;
            grid-template-columns: minmax(320px, 2fr) repeat(3, minmax(190px, 1fr));
            gap: 0.75rem;
        }
        .catalogo-inventario-page .filtro-search-icon {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: rgb(148 163 184);
            line-height: 1;
        }
        .catalogo-inventario-page .filtro-search-input {
            min-height: 2.45rem;
            line-height: 1.25rem;
            padding-top: 0.55rem;
            padding-bottom: 0.55rem;
            padding-left: 2.2rem;
        }
        @media (max-width: 1180px) {
            .catalogo-inventario-page .filtros-esenciales-row {
                grid-template-columns: repeat(2, minmax(220px, 1fr));
            }
        }
        @media (max-width: 760px) {
            .catalogo-inventario-page .filtros-esenciales-row {
                grid-template-columns: 1fr;
            }
        }
        /* Vista por defecto Laravel: pagination::tailwind */
        .catalogo-inventario-page .catalogo-pagination nav {
            row-gap: 1rem;
        }
        .catalogo-inventario-page .catalogo-pagination nav a[href] {
            border-color: rgb(153 246 228) !important;
            color: rgb(15 118 110) !important;
            background-color: rgb(240 253 250) !important;
        }
        .catalogo-inventario-page .catalogo-pagination nav a[href]:hover {
            background-color: rgb(204 251 241) !important;
            color: rgb(17 94 89) !important;
        }
        .catalogo-inventario-page .catalogo-pagination [aria-current="page"] > span {
            background-color: rgb(13 148 136) !important;
            color: white !important;
            border-color: rgb(13 148 136) !important;
        }
        .catalogo-inventario-page .catalogo-pagination span[aria-disabled="true"] span {
            color: rgb(148 163 184) !important;
            background-color: rgb(248 250 252) !important;
            border-color: rgb(226 232 240) !important;
        }
    </style>
@endpush

@section('title', 'Catálogo de productos')
@section('page-title', 'Catálogo de productos')
@section('page-description', 'Todas las unidades: recepción agrupada e individual, con filtros')

@section('content')
@php
    use App\Support\ProductoEstado;
    $badgeEstado = function (?string $estado): array {
        if ($estado === 'vencido') {
            return ['bg-rose-50 text-rose-800 ring-rose-200', 'Vencido'];
        }

        return [
            ProductoEstado::badgeClases($estado),
            ProductoEstado::abbr($estado),
        ];
    };
@endphp

<div class="catalogo-inventario-page w-full max-w-none space-y-8 pb-10">
    {{-- Cabecera --}}
    <div class="relative overflow-hidden rounded-3xl border border-teal-100 bg-gradient-to-br from-teal-50/90 via-white to-slate-50 shadow-sm">
        <div class="absolute -right-16 -top-16 h-48 w-48 rounded-full bg-teal-200/25 blur-3xl pointer-events-none" aria-hidden="true"></div>
        <div class="relative px-6 py-8 sm:px-8 sm:py-9 flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
            <div class="space-y-3 max-w-3xl">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/80 px-3 py-1 text-xs font-bold uppercase tracking-wider text-teal-800 ring-1 ring-teal-200/60 shadow-sm">
                    <i class="fas fa-layer-group text-teal-600"></i>
                    Inventario unificado
                </span>
                <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-slate-900">
                    {{ ($filtroStockBajo ?? false) ? 'Productos con stock bajo' : 'Catálogo completo' }}
                </h1>
                @if($filtroStockBajo ?? false)
                    <p class="text-sm text-rose-700">
                        Mostrando unidades de grupos cuyo stock en circulación está en o bajo el mínimo.
                        <a href="{{ route('inventario.productos.catalogo') }}" class="font-semibold underline underline-offset-2 hover:text-rose-900">Ver catálogo completo</a>
                    </p>
                @endif
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('inventario.productos.create') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-teal-600 text-white text-sm font-semibold border border-teal-600 shadow-sm hover:bg-teal-700 hover:border-teal-700 transition-all">
                    <i class="fas fa-plus"></i>
                    Nuevo producto
                </a>
                <a href="{{ route('inventario.productos.index') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white text-slate-800 text-sm font-semibold border border-slate-200/80 shadow-sm hover:border-teal-200 hover:bg-teal-50/50 hover:text-teal-900 transition-all">
                    <i class="fas fa-arrow-left text-teal-600"></i>
                    Volver a gestión
                </a>
            </div>
        </div>
    </div>

    {{-- Filtros esenciales --}}
    <form method="get" action="{{ route('inventario.productos.catalogo') }}"
          class="rounded-3xl border border-slate-200/90 bg-white shadow-md shadow-slate-200/40 ring-1 ring-slate-100 overflow-hidden">
        <div class="border-b border-slate-100 bg-slate-50/80 px-6 py-4 flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-teal-100 text-teal-700">
                <i class="fas fa-sliders"></i>
            </div>
            <div>
                <h2 class="text-base font-semibold text-slate-900">Filtros</h2>
                <p class="text-xs text-slate-500">Búsqueda, estado, categoría y oficina.</p>
            </div>
        </div>
        <div class="p-4 sm:p-5 space-y-4">
            <div class="filtros-esenciales-row">
                <div class="filtro-card">
                <label class="form-label" for="search">Búsqueda general</label>
                <div class="relative">
                    <span class="pointer-events-none filtro-search-icon">
                        <i class="fas fa-magnifying-glass text-sm"></i>
                    </span>
                    <input type="search" name="search" id="search" value="{{ request('search') }}"
                           class="form-input w-full filtro-search-input"
                           placeholder="Nombre, código, serie, lote, licencia, patente o categoría">
                </div>
                </div>
                <div class="filtro-card">
                    <label class="form-label" for="estado">Estado</label>
                    <select name="estado" id="estado" class="form-select w-full">
                        <option value="" @selected(!request('estado'))>Todos los estados</option>
                        @foreach(\App\Support\ProductoEstado::opciones() as $opcionEstado)
                            <option value="{{ $opcionEstado['value'] }}" @selected(request('estado') === $opcionEstado['value']) title="{{ $opcionEstado['title'] }}">
                                {{ $opcionEstado['label'] }}
                            </option>
                        @endforeach
                        <option value="vencido" @selected(request('estado') === 'vencido')>Vencido (por fecha)</option>
                    </select>
                </div>
                <div class="filtro-card">
                    <label class="form-label" for="categoria_filtro">Categoría</label>
                    <select name="categoria_filtro" id="categoria_filtro" class="form-select w-full">
                        <option value="">Todas</option>
                        <option value="0" @selected((string) request('categoria_filtro') === '0')>Sin categoría</option>
                        @foreach($categorias as $cat)
                            <option value="{{ $cat->id }}" @selected((string) request('categoria_filtro') === (string) $cat->id)>{{ $cat->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filtro-card">
                    <label class="form-label" for="oficina_asignada_id">Oficina</label>
                    <select name="oficina_asignada_id" id="oficina_asignada_id" class="form-select w-full">
                        <option value="">Todas</option>
                        @foreach($oficinasFiltro as $oficinaFiltro)
                            <option value="{{ $oficinaFiltro->id }}" @selected((string) request('oficina_asignada_id') === (string) $oficinaFiltro->id)>
                                {{ $oficinaFiltro->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-3 pt-4 border-t border-slate-100">
                <input type="hidden" name="solo_operativos" value="{{ ($soloOperativos ?? false) ? '1' : '0' }}">
                @if($filtroStockBajo ?? false)
                    <input type="hidden" name="stock_bajo" value="1">
                @endif
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-teal-600 text-white text-sm font-semibold shadow-md shadow-teal-600/20 hover:bg-teal-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-500 focus-visible:ring-offset-2 transition-colors">
                    <i class="fas fa-filter"></i>
                    Aplicar filtros
                </button>
                <button type="submit"
                        name="solo_operativos"
                        value="{{ ($soloOperativos ?? false) ? '0' : '1' }}"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl border-2 {{ ($soloOperativos ?? false) ? 'border-slate-200 text-slate-700 hover:bg-slate-50' : 'border-amber-300 text-amber-800 bg-amber-50 hover:bg-amber-100' }} text-sm font-semibold transition-colors">
                    <i class="fas {{ ($soloOperativos ?? false) ? 'fa-layer-group' : 'fa-filter' }} {{ ($soloOperativos ?? false) ? 'text-slate-500' : 'text-amber-600' }}"></i>
                    {{ ($soloOperativos ?? false) ? 'Ver todos los estados' : 'Solo operativos' }}
                </button>
                <a href="{{ route('inventario.productos.catalogo') }}"
                   class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl border-2 border-slate-200 text-slate-700 text-sm font-semibold hover:bg-slate-50 hover:border-slate-300 transition-colors">
                    <i class="fas fa-eraser text-slate-500"></i>
                    Limpiar
                </a>
                <div class="sm:ml-auto rounded-xl bg-slate-50 px-4 py-2.5 text-sm text-slate-600 ring-1 ring-slate-200/80">
                    @if($soloOperativos ?? false)
                        <span class="mb-1 block text-[11px] font-semibold text-amber-800">Vista operativa (oculta donados, bajas y vencidos)</span>
                    @else
                        <span class="mb-1 block text-[11px] font-semibold text-slate-700">Vista completa — todos los estados patrimoniales</span>
                    @endif
                    @if($catalogoSinPaginacion)
                        @if($productos->count() > 0)
                            <span class="font-medium text-slate-800">{{ $productos->count() }}</span> unidades en vista (sin paginación)
                        @else
                            Sin resultados con los filtros actuales
                        @endif
                    @else
                        @if($productos->total() > 0)
                            <span class="font-medium text-slate-800">{{ $productos->firstItem() }}–{{ $productos->lastItem() }}</span>
                            de <span class="font-medium text-slate-800">{{ $productos->total() }}</span> unidades
                        @else
                            Sin resultados con los filtros actuales
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </form>

    {{-- Tabla --}}
    <div class="rounded-3xl border border-slate-200/90 bg-white shadow-md shadow-slate-200/40 ring-1 ring-slate-100 overflow-hidden">
        <div id="catalogo-bulk-bar" class="hidden border-b border-rose-100 bg-rose-50/80">
            <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5">
                <div class="flex flex-wrap items-center gap-3 text-sm text-slate-700">
                    <label class="inline-flex items-center gap-2 cursor-pointer font-semibold text-slate-800">
                        <input type="checkbox" id="catalogo-select-all" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                        Seleccionar página
                    </label>
                    <span id="catalogo-selected-count" class="catalogo-pill bg-white text-rose-800 border-rose-200">0 seleccionados</span>
                    <span class="text-xs text-slate-500 max-sm:hidden">También puede eliminar unidades con asignación activa (se quitarán del catálogo y de la oficina).</span>
                </div>
                <button type="button" id="catalogo-bulk-delete-btn"
                        class="inline-flex items-center gap-2 rounded-xl bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-rose-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 focus-visible:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
                        disabled>
                    <i class="fas fa-trash-alt" aria-hidden="true"></i>
                    Eliminar seleccionados
                </button>
            </div>
        </div>
        <div class="catalogo-table-scroll border-b border-slate-100">
            <table class="catalogo-table min-w-full text-sm">
                <thead>
                    <tr class="bg-slate-100/90 text-left text-[11px] font-bold uppercase tracking-wider text-slate-600">
                        <th class="px-3 py-3.5 w-10 text-center" scope="col"><span class="sr-only">Seleccionar</span></th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Producto</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">
                            <span class="block">Código de barras</span>
                            <span class="mt-0.5 block text-[10px] font-normal normal-case tracking-normal text-slate-400">Licencias: nº licencia</span>
                        </th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Serie</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Registro</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Lote / acta</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Categoría</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Vencimiento</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Estado físico</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Estado</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Oficina</th>
                        <th class="px-5 py-3.5 text-right whitespace-nowrap">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productos as $p)
                        @php
                            $enLote = $p->lote_id !== null || ($p->lote !== null && $p->lote !== '');
                            $fechaVence = $p->tipo === 'intangible' ? $p->fecha_vencimiento_licencia : $p->fecha_vencimiento;
                            $estaVencidoCatalogo = $fechaVence
                                ? \Illuminate\Support\Carbon::parse($fechaVence)->isPast()
                                : false;
                            $estadosFinales = ['dado_de_baja', 'pendiente_decreto_baja', 'donado', 'rematado'];
                            $estadoCatalogo = in_array((string) $p->estado, $estadosFinales, true)
                                ? $p->estado
                                : ($estaVencidoCatalogo
                                    ? 'vencido'
                                    : ($p->estado === 'reingresado'
                                        ? 'reingresado'
                                        : ((($p->asignaciones_activas_count ?? 0) > 0 && $p->estado !== 'reingresado')
                                            ? 'asignado'
                                            : $p->estado)));
                            [$claseEstado, $etiquetaEstado] = $badgeEstado($estadoCatalogo);
                            $asignadoA = $p->asignaciones
                                ->pluck('oficina.nombre')
                                ->filter()
                                ->unique()
                                ->values();
                            $tieneAsignacion = ($p->asignaciones_activas_count ?? 0) > 0;
                        @endphp
                        <tr class="even:bg-slate-50/35" data-producto-id="{{ $p->id }}">
                            <td class="px-3 py-3.5 align-top text-center">
                                <input type="checkbox"
                                       class="catalogo-producto-check rounded border-slate-300 text-rose-600 focus:ring-rose-500"
                                       value="{{ $p->id }}"
                                       data-tiene-asignacion="{{ $tieneAsignacion ? '1' : '0' }}"
                                       aria-label="Seleccionar {{ $p->nombre }}">
                            </td>
                            <td class="px-5 py-3.5 align-top">
                                <div class="font-semibold text-slate-900 leading-snug">
                                    <span class="mr-1.5 font-mono text-xs font-semibold tabular-nums text-slate-500">#{{ $p->id }}</span>{{ \Illuminate\Support\Str::limit($p->nombre, 52) }}
                                </div>
                                @if($p->tipo === 'intangible')
                                    <span class="catalogo-pill mt-1 bg-purple-50 text-purple-700 border-purple-200/80">Licencia</span>
                                @endif
                                @if((bool) ($p->es_vehiculo ?? false))
                                    <span class="catalogo-pill mt-1 bg-emerald-50 text-emerald-700 border-emerald-200/80">
                                        Vehículo @if(filled($p->patente)) · {{ $p->patente }} @endif
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 align-top font-mono text-xs text-slate-800 tabular-nums">
                                @if($p->tipo === 'tangible')
                                    {{ $p->codigo_barras ?: '—' }}
                                @else
                                    {{ $p->nro_licencia ?: '—' }}
                                @endif
                            </td>
                            <td class="px-5 py-3.5 align-top font-mono text-xs text-slate-600 max-w-[9rem] truncate" title="{{ $p->numeroSerieParaMostrar('—') }}">{{ $p->numeroSerieParaMostrar('—') }}</td>
                            <td class="px-5 py-3.5 align-top">
                                @if($enLote)
                                    <span class="catalogo-pill bg-blue-50 text-blue-800 border-blue-200/80">En lote</span>
                                @else
                                    <span class="catalogo-pill bg-emerald-50 text-emerald-800 border-emerald-200/80">Individual</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 align-top font-mono text-xs text-slate-600 max-w-[11rem] truncate" title="{{ $p->lote }}">
                                {{ $p->lote ?: '—' }}
                            </td>
                            <td class="px-5 py-3.5 align-top text-slate-600">{{ $p->categoria->nombre ?? '—' }}</td>
                            <td class="px-5 py-3.5 align-top text-slate-600 whitespace-nowrap">
                                @if($fechaVence)
                                    {{ \Illuminate\Support\Carbon::parse($fechaVence)->format('d/m/Y') }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="px-5 py-3.5 align-top">
                                @if($p->tipo === 'tangible')
                                    @if($p->estado_fisico)
                                        @php
                                            $estadoFisicoClase = match ($p->estado_fisico) {
                                                'bueno' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                                'regular' => 'bg-amber-50 text-amber-800 border-amber-200',
                                                'malo' => 'bg-rose-50 text-rose-700 border-rose-200',
                                                default => 'bg-slate-50 text-slate-700 border-slate-200',
                                            };
                                        @endphp
                                        <span class="catalogo-pill {{ $estadoFisicoClase }}">{{ ucfirst($p->estado_fisico) }}</span>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                @else
                                    <span class="text-slate-400">N/A</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 align-top">
                                <span class="catalogo-pill {{ str_replace('ring-1', 'border', $claseEstado) }}">{{ $etiquetaEstado }}</span>
                            </td>
                            <td class="px-5 py-3.5 align-top text-slate-600">
                                @if($asignadoA->isNotEmpty())
                                    <div class="space-y-1">
                                        @foreach($asignadoA as $nombreAsignado)
                                            <span class="catalogo-pill {{ $estadoCatalogo === 'reingresado' ? 'bg-cyan-50 text-cyan-900 border-cyan-200' : 'bg-amber-50 text-amber-900 border-amber-200' }}">{{ $nombreAsignado }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="catalogo-pill bg-slate-100 text-slate-700 border-slate-200">
                                        {{ \Illuminate\Support\Str::title(trim((string) ($p->ubicacion_fisica ?: 'bodega'))) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 align-top text-right whitespace-nowrap">
                                <div class="catalogo-acciones inline-flex flex-wrap items-center justify-end gap-1.5">
                                    <a href="{{ route('inventario.productos.show-individual', $p) }}"
                                       class="inline-flex shrink-0 items-center justify-center gap-1 rounded-md border border-teal-700/20 bg-teal-600 px-2 py-1.5 text-[10px] font-bold leading-none text-white shadow shadow-teal-900/20 hover:bg-teal-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-400 focus-visible:ring-offset-1 transition-colors">
                                        <i class="fas fa-id-card text-[11px] opacity-95" aria-hidden="true"></i>
                                        <span>Ficha</span>
                                    </a>
                                    @if($enLote && filled($p->lote))
                                        <a href="{{ route('inventario.productos.ver-lote', $p->lote) }}"
                                           class="inline-flex shrink-0 items-center justify-center gap-1 rounded-md border border-blue-800/25 bg-blue-600 px-2 py-1.5 text-[10px] font-bold leading-none text-white shadow shadow-blue-900/20 hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-400 focus-visible:ring-offset-1 transition-colors">
                                            <i class="fas fa-file-signature text-[11px] opacity-95" aria-hidden="true"></i>
                                            <span>Lote</span>
                                        </a>
                                    @endif
                                    <form method="POST"
                                          action="{{ route('inventario.productos.destroy', $p) }}"
                                          class="inline catalogo-eliminar-form"
                                          data-nombre="{{ $p->nombre }}"
                                          data-tiene-asignacion="{{ $tieneAsignacion ? '1' : '0' }}">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="from_catalogo" value="1">
                                        <button type="submit"
                                                class="inline-flex shrink-0 items-center justify-center gap-1 rounded-md border border-rose-800/25 bg-rose-600 px-2 py-1.5 text-[10px] font-bold leading-none text-white shadow shadow-rose-900/20 hover:bg-rose-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-400 focus-visible:ring-offset-1 transition-colors"
                                                @if($tieneAsignacion) title="Eliminar producto y su asignación activa" @endif>
                                            <i class="fas fa-trash-alt text-[11px] opacity-95" aria-hidden="true"></i>
                                            <span>Eliminar</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="px-6 py-16 text-center">
                                <div class="mx-auto flex max-w-md flex-col items-center gap-3">
                                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                        <i class="fas fa-inbox text-xl"></i>
                                    </div>
                                    <p class="text-slate-600 font-medium">No hay productos con estos filtros</p>
                                    <p class="text-sm text-slate-500">Prueba otra búsqueda o pulsa <strong>Limpiar</strong> para ver todo el inventario.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(! $catalogoSinPaginacion && $productos->hasPages())
            <div class="catalogo-pagination px-4 py-4 bg-gradient-to-b from-slate-50/90 to-slate-50 border-t border-slate-100">
                {{ $productos->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>

<div id="catalogo-modal-eliminar"
     class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-900/55 p-4 backdrop-blur-sm"
     role="dialog"
     aria-modal="true"
     aria-labelledby="catalogo-modal-eliminar-titulo">
    <div class="w-full max-w-md overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl ring-1 ring-slate-900/5"
         onclick="event.stopPropagation()">
        <div class="border-b border-rose-100 bg-gradient-to-r from-rose-600 to-rose-700 px-5 py-4">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/15 text-white">
                        <i class="fas fa-trash-alt" aria-hidden="true"></i>
                    </span>
                    <div class="min-w-0">
                        <h3 id="catalogo-modal-eliminar-titulo" class="text-base font-bold text-white leading-snug">
                            Confirmar eliminación
                        </h3>
                        <p class="text-xs text-rose-100">Esta acción no se puede deshacer</p>
                    </div>
                </div>
                <button type="button"
                        id="catalogo-modal-eliminar-cerrar"
                        class="shrink-0 rounded-lg p-1.5 text-white/80 hover:bg-white/10 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-white"
                        aria-label="Cerrar">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>
            </div>
        </div>
        <div class="space-y-4 px-5 py-5">
            <p id="catalogo-modal-eliminar-texto" class="text-sm leading-relaxed text-slate-700">
                ¿Eliminar este producto del catálogo?
            </p>
            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                <p class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Producto</p>
                <p id="catalogo-modal-eliminar-nombre" class="mt-1 text-sm font-semibold text-slate-900 leading-snug"></p>
            </div>
            <div id="catalogo-modal-eliminar-asignacion"
                 class="hidden rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-950">
                <p class="flex items-start gap-2 leading-snug">
                    <i class="fas fa-building mt-0.5 shrink-0 text-amber-600" aria-hidden="true"></i>
                    <span id="catalogo-modal-eliminar-asignacion-texto"></span>
                </p>
            </div>
        </div>
        <div class="flex flex-col-reverse gap-2 border-t border-slate-100 bg-slate-50/80 px-5 py-4 sm:flex-row sm:justify-end">
            <button type="button"
                    id="catalogo-modal-eliminar-cancelar"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400">
                Cancelar
            </button>
            <button type="button"
                    id="catalogo-modal-eliminar-confirmar"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-rose-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 focus-visible:ring-offset-2">
                <i class="fas fa-trash-alt text-xs" aria-hidden="true"></i>
                Eliminar
            </button>
        </div>
    </div>
</div>

<script>
    (function () {
        const bulkBar = document.getElementById('catalogo-bulk-bar');
        const selectAll = document.getElementById('catalogo-select-all');
        const selectedCount = document.getElementById('catalogo-selected-count');
        const bulkDeleteBtn = document.getElementById('catalogo-bulk-delete-btn');
        const checkboxes = () => Array.from(document.querySelectorAll('.catalogo-producto-check'));

        const modal = document.getElementById('catalogo-modal-eliminar');
        const modalTitulo = document.getElementById('catalogo-modal-eliminar-titulo');
        const modalTexto = document.getElementById('catalogo-modal-eliminar-texto');
        const modalNombre = document.getElementById('catalogo-modal-eliminar-nombre');
        const modalAsignacion = document.getElementById('catalogo-modal-eliminar-asignacion');
        const modalAsignacionTexto = document.getElementById('catalogo-modal-eliminar-asignacion-texto');
        const btnConfirmar = document.getElementById('catalogo-modal-eliminar-confirmar');
        const btnCancelar = document.getElementById('catalogo-modal-eliminar-cancelar');
        const btnCerrar = document.getElementById('catalogo-modal-eliminar-cerrar');

        let accionPendiente = null;

        function cerrarModalEliminar() {
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
            accionPendiente = null;
        }

        function abrirModalEliminar(opciones) {
            if (!modal) return;

            const esInfo = opciones.modo === 'info';
            if (modalTitulo) {
                modalTitulo.textContent = esInfo ? 'Selección requerida' : 'Confirmar eliminación';
            }
            if (modalTexto) {
                modalTexto.textContent = opciones.texto || '¿Eliminar este producto del catálogo?';
            }
            if (modalNombre) {
                modalNombre.textContent = opciones.nombre || '';
            }

            const bloqueNombre = modalNombre ? modalNombre.closest('.rounded-xl') : null;
            if (bloqueNombre) {
                bloqueNombre.classList.toggle('hidden', !opciones.nombre);
            }

            if (modalAsignacion && modalAsignacionTexto) {
                if (opciones.avisoAsignacion) {
                    modalAsignacion.classList.remove('hidden');
                    modalAsignacionTexto.textContent = opciones.avisoAsignacion;
                } else {
                    modalAsignacion.classList.add('hidden');
                    modalAsignacionTexto.textContent = '';
                }
            }

            if (btnConfirmar) {
                btnConfirmar.classList.toggle('hidden', esInfo);
                btnConfirmar.innerHTML = esInfo
                    ? ''
                    : '<i class="fas fa-trash-alt text-xs" aria-hidden="true"></i> ' + (opciones.etiquetaConfirmar || 'Eliminar');
            }
            if (btnCancelar) {
                btnCancelar.textContent = esInfo ? 'Entendido' : 'Cancelar';
            }

            accionPendiente = opciones.onConfirmar || null;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function enviarEliminacionMasiva(ids) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = @json(route('inventario.productos.bulk-delete'));

            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = @json(csrf_token());
            form.appendChild(csrf);

            const fromCatalogo = document.createElement('input');
            fromCatalogo.type = 'hidden';
            fromCatalogo.name = 'from_catalogo';
            fromCatalogo.value = '1';
            form.appendChild(fromCatalogo);

            ids.forEach(function (id) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'product_ids[]';
                input.value = id;
                form.appendChild(input);
            });

            document.body.appendChild(form);
            form.submit();
        }

        btnCancelar?.addEventListener('click', cerrarModalEliminar);
        btnCerrar?.addEventListener('click', cerrarModalEliminar);
        modal?.addEventListener('click', function (e) {
            if (e.target === modal) cerrarModalEliminar();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                cerrarModalEliminar();
            }
        });
        btnConfirmar?.addEventListener('click', function () {
            if (typeof accionPendiente === 'function') {
                accionPendiente();
            }
            cerrarModalEliminar();
        });

        function actualizarSeleccionCatalogo() {
            const marcados = document.querySelectorAll('.catalogo-producto-check:checked');
            const habilitados = checkboxes();
            const total = marcados.length;

            if (selectedCount) {
                selectedCount.textContent = total + (total === 1 ? ' seleccionado' : ' seleccionados');
            }
            if (bulkBar) {
                bulkBar.classList.toggle('hidden', checkboxes().length === 0);
            }
            if (bulkDeleteBtn) {
                bulkDeleteBtn.disabled = total === 0;
            }
            if (selectAll && habilitados.length > 0) {
                selectAll.checked = total > 0 && total === habilitados.length;
                selectAll.indeterminate = total > 0 && total < habilitados.length;
            }
        }

        document.querySelectorAll('.catalogo-producto-check').forEach(function (cb) {
            cb.addEventListener('change', actualizarSeleccionCatalogo);
        });

        if (selectAll) {
            selectAll.addEventListener('change', function () {
                const marcar = selectAll.checked;
                checkboxes().forEach(function (cb) {
                    cb.checked = marcar;
                });
                actualizarSeleccionCatalogo();
            });
        }

        if (bulkDeleteBtn) {
            bulkDeleteBtn.addEventListener('click', function () {
                const marcados = Array.from(document.querySelectorAll('.catalogo-producto-check:checked'));
                const ids = marcados.map(function (cb) { return cb.value; });

                if (ids.length === 0) {
                    abrirModalEliminar({
                        modo: 'info',
                        texto: 'Selecciona al menos un producto de la tabla para poder eliminarlo.',
                        nombre: '',
                    });
                    return;
                }

                const conAsignacion = marcados.some(function (cb) {
                    return cb.getAttribute('data-tiene-asignacion') === '1';
                });

                abrirModalEliminar({
                    texto: 'Se eliminarán permanentemente del inventario los productos seleccionados.',
                    nombre: ids.length === 1
                        ? (marcados[0].getAttribute('aria-label') || '').replace('Seleccionar ', '')
                        : ids.length + ' productos seleccionados',
                    avisoAsignacion: conAsignacion
                        ? 'Algunos productos tienen asignación activa: también se quitarán de la oficina.'
                        : null,
                    etiquetaConfirmar: 'Eliminar seleccionados',
                    onConfirmar: function () { enviarEliminacionMasiva(ids); },
                });
            });
        }

        document.querySelectorAll('.catalogo-eliminar-form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                const nombre = form.getAttribute('data-nombre') || 'este producto';
                const tieneAsignacion = form.getAttribute('data-tiene-asignacion') === '1';

                abrirModalEliminar({
                    texto: 'El producto se eliminará permanentemente del inventario.',
                    nombre: nombre,
                    avisoAsignacion: tieneAsignacion
                        ? 'Este producto tiene asignación activa: también se quitará de la oficina.'
                        : null,
                    onConfirmar: function () { form.submit(); },
                });
            });
        });

        actualizarSeleccionCatalogo();
    })();
</script>
@endsection
