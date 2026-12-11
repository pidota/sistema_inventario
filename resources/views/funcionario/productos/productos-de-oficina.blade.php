@extends('layouts.funcionario')

@section('title', 'Productos de oficina')

@section('content')
<div class="space-y-4 pb-2">
        @if($oficina)
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">
                <div class="px-4 py-4 sm:px-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="min-w-0">
                        <div class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 text-[10px] font-semibold text-slate-600 uppercase tracking-wide">
                            <i class="fas fa-building mr-1.5 text-slate-500"></i>
                            Inventario de oficina
                        </div>
                        <h1 class="mt-2 text-xl sm:text-2xl font-semibold text-slate-900 leading-tight truncate">{{ $oficina->nombre }}</h1>
                        <p class="mt-1 text-xs sm:text-sm text-slate-600">
                            {{ $oficina->departamento->nombre ?? 'Sin departamento' }}
                            @if($oficina->encargado)
                                · Encargado: {{ $oficina->encargado->name }}
                            @endif
                        </p>
                    </div>
                    <div class="flex shrink-0 flex-wrap gap-2">
                        <a href="{{ route('funcionario.dashboard') }}"
                           class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                            <i class="fas fa-arrow-left text-[10px]"></i>
                            Dashboard
                        </a>
                        <a href="{{ route('funcionario.qr.generar') }}"
                           class="inline-flex items-center gap-1.5 rounded-xl border border-slate-900 bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-800">
                            <i class="fas fa-qrcode text-[10px]"></i>
                            QR de oficina
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                <p class="font-semibold">Sin oficina asignada</p>
                <p class="mt-1 text-amber-800">No tienes una oficina vinculada. Los productos se gestionan por oficina; contacta al administrador.</p>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 sm:gap-3">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 px-3 py-2.5 sm:px-4 sm:py-3 flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <p class="text-[10px] sm:text-xs uppercase tracking-wide text-slate-500">Total en oficina</p>
                    <p class="mt-0.5 text-xl sm:text-2xl font-semibold text-slate-900 tabular-nums">{{ $stats['total_unidades'] ?? 0 }}</p>
                    <p class="text-[10px] text-slate-400">Unidades asignadas</p>
                </div>
                <div class="w-9 h-9 sm:w-10 sm:h-10 shrink-0 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center">
                    <i class="fas fa-boxes text-sm"></i>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 px-3 py-2.5 sm:px-4 sm:py-3 flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <p class="text-[10px] sm:text-xs uppercase tracking-wide text-slate-500">Tipos de producto</p>
                    <p class="mt-0.5 text-xl sm:text-2xl font-semibold text-slate-900 tabular-nums">{{ $stats['total_registros'] ?? 0 }}</p>
                    <p class="text-[10px] text-slate-400">Líneas en inventario</p>
                </div>
                <div class="w-9 h-9 sm:w-10 sm:h-10 shrink-0 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center">
                    <i class="fas fa-list text-sm"></i>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 px-3 py-2.5 sm:px-4 sm:py-3 flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <p class="text-[10px] sm:text-xs uppercase tracking-wide text-slate-500">Consulta</p>
                    <p class="mt-0.5 text-xl sm:text-2xl font-semibold text-slate-900 tabular-nums">{{ now()->format('d/m/Y') }}</p>
                    <p class="text-[10px] text-slate-400">Fecha actual</p>
                </div>
                <div class="w-9 h-9 sm:w-10 sm:h-10 shrink-0 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center">
                    <i class="fas fa-calendar-day text-sm"></i>
                </div>
            </div>
        </div>
            
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200">
            <div class="px-4 py-2.5 sm:px-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h2 class="text-sm sm:text-base font-semibold text-slate-900 flex items-center gap-1.5">
                        <i class="fas fa-boxes text-slate-500 text-xs"></i>
                        Productos de la oficina
                    </h2>
                    <p class="text-[10px] uppercase tracking-wide text-slate-500">
                        <span id="productCount">{{ $stats['total_registros'] ?? 0 }}</span> producto<span id="productCountPlural">{{ ($stats['total_registros'] ?? 0) != 1 ? 's' : '' }}</span>
                    </p>
                </div>
            </div>

            <div class="px-3 py-3 pb-4 sm:px-4 sm:pb-5 border-b border-slate-100 bg-slate-50/50">
                <p class="text-[11px] font-semibold text-slate-700 mb-3 flex items-center gap-1.5">
                    <i class="fas fa-filter text-slate-400 text-[10px]"></i>
                    Filtros
                </p>
                <div class="overflow-x-auto overflow-y-visible -mx-1 px-1 pb-1">
                    <div class="flex flex-nowrap items-end gap-3 min-w-[42rem]">
                        <div class="min-w-0 flex-1 basis-0">
                            <label for="searchInput" class="mb-1 block text-[11px] font-medium leading-none text-slate-600">Buscar</label>
                            <div class="flex h-10 w-full min-w-[12rem] items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 shadow-sm focus-within:border-violet-400 focus-within:ring-2 focus-within:ring-violet-200">
                                <i class="fas fa-search shrink-0 text-xs text-slate-400" aria-hidden="true"></i>
                                <input type="text" id="searchInput" placeholder="Nombre, ID unidad, catálogo o serie…"
                                       class="min-w-0 flex-1 border-0 bg-transparent p-0 text-sm leading-normal text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-0"
                                       value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="w-44 shrink-0">
                            <label for="categoryFilter" class="mb-1 block text-[11px] font-medium leading-none text-slate-600">Categoría</label>
                            <select id="categoryFilter" class="h-10 w-full rounded-xl border border-slate-200 bg-white px-3 text-sm leading-normal text-slate-900 shadow-sm focus:border-violet-400 focus:outline-none focus:ring-2 focus:ring-violet-200 focus:ring-offset-1">
                                <option value="">Todas</option>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" {{ request('categoria_id') == $categoria->id ? 'selected' : '' }}>
                                        {{ $categoria->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="w-36 shrink-0">
                            <label for="statusFilter" class="mb-1 block text-[11px] font-medium leading-none text-slate-600">Estado</label>
                            <select id="statusFilter" class="h-10 w-full rounded-xl border border-slate-200 bg-white px-3 text-sm leading-normal text-slate-900 shadow-sm focus:border-violet-400 focus:outline-none focus:ring-2 focus:ring-violet-200 focus:ring-offset-1">
                                <option value="">Todos</option>
                                <option value="activa" {{ request('estado') == 'activa' ? 'selected' : '' }}>Activa</option>
                                <option value="para_revision" {{ request('estado') == 'para_revision' ? 'selected' : '' }}>Para revisión</option>
                            </select>
                        </div>
                        <div class="shrink-0">
                            <span class="mb-1 block h-[14px] text-[11px] leading-none" aria-hidden="true">&nbsp;</span>
                            <button type="button" id="clearFilters"
                                    class="inline-flex h-10 items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50 whitespace-nowrap">
                                <i class="fas fa-times text-[10px]"></i>
                                Limpiar
                            </button>
                        </div>
                    </div>
                </div>
                <div class="mt-3 border-t border-slate-200 pt-2">
                    <span id="filterStatus" class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-slate-100 text-slate-600">
                        Sin filtros aplicados
                    </span>
                </div>
            </div>
                
                @if($productos->count() > 0)
                <div id="productsTable" class="overflow-x-auto" data-total-registros="{{ $stats['total_registros'] ?? 0 }}">
                    <p class="px-3 py-2 text-[11px] text-slate-500 border-b border-slate-100 bg-slate-50/50">
                        Usa el <span class="font-semibold text-slate-700">ID unidad</span> (etiqueta QR) para distinguir productos iguales. El código de catálogo se repite entre ellos.
                    </p>
                    <table class="min-w-[920px] w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                            <tr>
                                <th class="px-3 py-2.5 text-left min-w-[11rem]">Producto</th>
                                <th class="px-3 py-2.5 text-left min-w-[6rem]">Categoría</th>
                                <th class="px-3 py-2.5 text-center min-w-[3rem]">Cant.</th>
                                <th class="px-3 py-2.5 text-left min-w-[5rem]" title="Único por unidad física (coincide con etiqueta QR)">ID unidad</th>
                                <th class="px-3 py-2.5 text-left min-w-[5rem]" title="Código compartido entre productos iguales">Catálogo</th>
                                <th class="px-3 py-2.5 text-left min-w-[5.5rem]">Serie</th>
                                <th class="px-3 py-2.5 text-center min-w-[4.5rem]">Est. físico</th>
                                <th class="px-3 py-2.5 text-center min-w-[6rem]">Etiqueta QR</th>
                                <th class="px-3 py-2.5 text-center min-w-[4rem]">Ver</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach($productos as $asignacion)
                                @php
                                    $producto = $asignacion->producto;
                                    $imagenUrl = $producto->imagenUrl();
                                    $idUnidad = $producto->identificadorUnicoUnidad();
                                    $seriePublica = filled($producto->numero_serie)
                                        ? trim((string) $producto->numero_serie)
                                        : 'S/N';
                                    $qrImpreso = filled($producto->etiqueta_qr_impresa_at);
                                    $estadoClass = match ($producto->estado_fisico ?? 'bueno') {
                                        'bueno' => 'bg-slate-100 text-slate-800',
                                        'regular' => 'bg-amber-100 text-amber-900',
                                        'malo' => 'bg-red-100 text-red-800',
                                        default => 'bg-slate-100 text-slate-700',
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50/80 transition-colors {{ $qrImpreso ? 'bg-emerald-50/70 border-l-4 border-l-emerald-500' : '' }}"
                                    data-category-id="{{ $producto->categoria_id ?? '' }}"
                                    data-status="{{ $asignacion->estado }}">
                                    <td class="px-3 py-2.5 align-top">
                                        <div class="flex items-start gap-2.5 min-w-0">
                                            @if($imagenUrl)
                                                <button type="button"
                                                        class="producto-imagen-ampliable group relative h-10 w-10 shrink-0 overflow-hidden rounded-lg border border-slate-200 bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400"
                                                        title="Ver imagen en grande"
                                                        data-imagen-url="{{ $imagenUrl }}"
                                                        data-producto-nombre="{{ $producto->nombre }}">
                                                    <img src="{{ $imagenUrl }}"
                                                         alt="Foto de {{ $producto->nombre }}"
                                                         class="h-full w-full object-cover">
                                                    <span class="absolute inset-0 flex items-center justify-center bg-slate-900/0 text-[9px] font-semibold text-white opacity-0 transition group-hover:bg-slate-900/45 group-hover:opacity-100">
                                                        <i class="fas fa-search-plus" aria-hidden="true"></i>
                                                    </span>
                                                </button>
                                            @else
                                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-dashed border-slate-200 bg-slate-50 text-slate-400">
                                                    <i class="fas fa-box text-xs" aria-hidden="true"></i>
                                                </span>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="font-semibold text-slate-900 text-xs leading-snug truncate">{{ $producto->nombre }}</p>
                                                @if($marcaVisible = $producto->marcaParaMostrar())
                                                    <p class="text-[10px] text-slate-500 mt-0.5 truncate">{{ $marcaVisible }}</p>
                                                @endif
                                                @if(filled($producto->estado) && $producto->estado !== 'disponible')
                                                    <p class="text-[10px] text-slate-500 mt-0.5 capitalize">{{ str_replace('_', ' ', $producto->estado) }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2.5 align-top">
                                        <span class="inline-flex rounded-md bg-slate-100 px-1.5 py-0.5 text-[11px] font-medium text-slate-800">
                                            {{ $producto->categoria->nombre ?? 'Sin categoría' }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2.5 text-center align-top">
                                        <span class="inline-flex min-w-[1.5rem] h-6 items-center justify-center rounded-full bg-slate-100 text-[11px] font-semibold text-slate-800 tabular-nums">
                                            {{ $asignacion->cantidad_asignada }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2.5 align-top">
                                        <code class="inline-flex rounded-md bg-slate-900 px-1.5 py-0.5 text-[11px] font-mono font-semibold text-white tabular-nums" title="Único por unidad física (coincide con etiqueta QR)">#{{ $idUnidad }}</code>
                                    </td>
                                    <td class="px-3 py-2.5 align-top">
                                        @if($producto->codigo_barras)
                                            <code class="inline-flex rounded bg-slate-100 px-1.5 py-0.5 text-[11px] font-mono text-slate-700" title="Código compartido entre productos iguales">{{ $producto->codigo_barras }}</code>
                                        @else
                                            <span class="text-slate-400 text-xs">—</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2.5 align-top">
                                        @if($seriePublica !== 'S/N')
                                            <code class="inline-flex rounded bg-slate-100 px-1.5 py-0.5 text-[11px] font-mono text-slate-800">{{ $seriePublica }}</code>
                                        @else
                                            <span class="text-slate-400 text-xs">S/N</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2.5 text-center align-top">
                                        <span class="inline-flex px-1.5 py-0.5 rounded-full text-[10px] font-medium {{ $estadoClass }}">
                                            {{ ucfirst($producto->estado_fisico ?? 'bueno') }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2.5 text-center align-top">
                                        @if($qrImpreso)
                                            <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-semibold text-emerald-800">
                                                <i class="fas fa-check text-[9px]" aria-hidden="true"></i>
                                                Impresa
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600">
                                                Pendiente
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2.5 text-center align-top">
                                        <button type="button"
                                                class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2 py-1 text-[10px] font-semibold text-slate-700 hover:bg-slate-50"
                                                onclick="openProductModal({{ $asignacion->id }})">
                                            <i class="fas fa-eye text-[10px]"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @else
                <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/80 p-10 text-center text-slate-600 mx-3 my-4 sm:mx-4">
                    <i class="fas fa-inbox text-3xl text-slate-400 mb-3"></i>
                    <p class="font-medium text-slate-800">Sin productos en la oficina</p>
                    <p class="mt-1 text-sm max-w-md mx-auto">
                        @if($oficina)
                            No hay productos activos en <strong class="text-slate-900">{{ $oficina->nombre }}</strong>.
                        @else
                            Debes tener una oficina asignada. Contacta al administrador.
                        @endif
                    </p>
                    <div class="mt-4 flex flex-wrap justify-center gap-2">
                        <a href="{{ route('funcionario.dashboard') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-900 bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-800">
                            <i class="fas fa-home text-[10px]"></i>
                            Dashboard
                        </a>
                        <button type="button" onclick="location.reload()" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                            <i class="fas fa-rotate-right text-[10px]"></i>
                            Actualizar
                        </button>
                    </div>
                </div>
                @endif
        </div>
</div>


<!-- Modales de Detalles de Productos -->
@foreach($productos as $asignacion)
    @php
        $producto = $asignacion->producto;
        $imagenModalUrl = $producto->imagenUrl();
        $idUnidad = $producto->identificadorUnicoUnidad();
        $marcaVisible = $producto->marcaParaMostrar();
        $seriePublica = filled($producto->numero_serie) ? trim((string) $producto->numero_serie) : null;
    @endphp
    <div id="detalleProductoModal{{ $asignacion->id }}"
         class="modal fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm"
         onclick="if (event.target === this) closeProductModal({{ $asignacion->id }})">
        <div class="flex max-h-[88vh] w-full max-w-3xl flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl"
             onclick="event.stopPropagation()">
            <div class="shrink-0 border-b border-slate-200 bg-slate-900 px-4 py-2.5 text-white">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex min-w-0 items-center gap-2.5">
                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/15">
                            <i class="fas fa-box text-xs"></i>
                        </span>
                        <div class="min-w-0">
                            <h5 class="truncate text-sm font-semibold">Detalle del producto</h5>
                            <p class="truncate text-[11px] text-slate-300">{{ $producto->nombre }}</p>
                        </div>
                    </div>
                    <button type="button"
                            class="rounded-lg p-1.5 text-white hover:bg-white/10"
                            onclick="closeProductModal({{ $asignacion->id }})"
                            aria-label="Cerrar">
                        <i class="fas fa-times text-sm"></i>
                    </button>
                </div>
            </div>

            <div class="min-h-0 flex-1 overflow-y-auto p-4">
                <div class="mb-3 flex items-center gap-3 rounded-lg border border-slate-200 bg-slate-50/80 p-3">
                    @if($imagenModalUrl)
                        <button type="button"
                                class="producto-imagen-ampliable group relative h-20 w-20 shrink-0 overflow-hidden rounded-lg border border-slate-200 bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400"
                                title="Ver imagen en grande"
                                data-imagen-url="{{ $imagenModalUrl }}"
                                data-producto-nombre="{{ $producto->nombre }}">
                            <img src="{{ $imagenModalUrl }}"
                                 alt="Foto de {{ $producto->nombre }}"
                                 class="h-full w-full object-cover"
                                 loading="lazy"
                                 decoding="async">
                            <span class="absolute inset-0 flex items-center justify-center bg-slate-900/0 text-[9px] font-semibold text-white opacity-0 transition group-hover:bg-slate-900/45 group-hover:opacity-100">
                                <i class="fas fa-search-plus" aria-hidden="true"></i>
                            </span>
                        </button>
                    @else
                        <span class="inline-flex h-20 w-20 shrink-0 items-center justify-center rounded-lg border border-dashed border-slate-200 bg-white text-slate-400">
                            <i class="fas fa-image text-lg" aria-hidden="true"></i>
                        </span>
                    @endif
                    <div class="min-w-0 flex-1">
                        <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Foto del producto</p>
                        <p class="mt-0.5 text-xs text-slate-600">
                            @if($imagenModalUrl)
                                Clic en la miniatura para ampliar.
                            @else
                                Sin foto. Sube una imagen para identificar mejor la unidad.
                            @endif
                        </p>
                        <div class="mt-2">
                            <x-producto-imagen-celda
                                :producto="$producto"
                                :asignacion-id="$asignacion->id"
                                :upload-route="route('funcionario.productos.imagen.store', $producto)"
                                size="sm"
                            />
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3 lg:grid-cols-2">
                    <div class="space-y-3">
                        <div class="rounded-lg border border-slate-200 bg-slate-50/80 p-3">
                            <h6 class="mb-2 flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wide text-slate-700">
                                <i class="fas fa-box text-[10px] text-slate-500"></i>
                                Información del producto
                            </h6>
                            <div class="space-y-1.5">
                                <div class="flex items-start justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                    <span class="shrink-0 text-[10px] font-medium uppercase tracking-wide text-slate-500">Nombre</span>
                                    <span class="text-right text-xs font-semibold text-slate-900">{{ $producto->nombre }}</span>
                                </div>
                                @if($marcaVisible)
                                    <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                        <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Marca</span>
                                        <span class="text-right text-xs font-semibold text-slate-900">{{ $marcaVisible }}</span>
                                    </div>
                                @endif
                                <div class="flex items-start justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                    <span class="shrink-0 text-[10px] font-medium uppercase tracking-wide text-slate-500">Categoría</span>
                                    <span class="inline-flex max-w-[70%] justify-end rounded-md bg-slate-100 px-2 py-0.5 text-right text-[11px] font-medium leading-snug text-slate-800">
                                        {{ $producto->categoria->nombre ?? 'Sin categoría' }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                    <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Cantidad</span>
                                    <span class="inline-flex rounded-md bg-slate-900 px-2 py-0.5 text-[11px] font-semibold tabular-nums text-white">
                                        {{ $asignacion->cantidad_asignada }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                    <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Est. físico</span>
                                    <span class="text-xs font-semibold capitalize text-slate-900">{{ $producto->estado_fisico ?? 'bueno' }}</span>
                                </div>
                                @if($producto->precio_compra)
                                    <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                        <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Precio</span>
                                        <span class="text-xs font-semibold tabular-nums text-slate-900">${{ number_format($producto->precio_compra, 0, ',', '.') }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="rounded-lg border border-slate-200 bg-slate-50/80 p-3">
                            <h6 class="mb-2 flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wide text-slate-700">
                                <i class="fas fa-barcode text-[10px] text-slate-500"></i>
                                Identificadores
                            </h6>
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                    <span class="text-[10px] font-medium text-slate-500">ID unidad</span>
                                    <code class="rounded bg-slate-900 px-1.5 py-0.5 text-[11px] font-mono font-semibold text-white">#{{ $idUnidad }}</code>
                                </div>
                                @if($producto->codigo_barras)
                                    <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                        <span class="text-[10px] font-medium text-slate-500">Catálogo</span>
                                        <code class="rounded bg-slate-100 px-1.5 py-0.5 text-[11px] font-mono text-slate-800">{{ $producto->codigo_barras }}</code>
                                    </div>
                                @endif
                                <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                    <span class="text-[10px] font-medium text-slate-500">Serie</span>
                                    @if($seriePublica)
                                        <code class="rounded bg-slate-100 px-1.5 py-0.5 text-[11px] font-mono text-slate-800">{{ $seriePublica }}</code>
                                    @else
                                        <span class="text-xs text-slate-400">S/N</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="rounded-lg border border-slate-200 bg-slate-50/80 p-3">
                            <h6 class="mb-2 flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wide text-slate-700">
                                <i class="fas fa-building text-[10px] text-slate-500"></i>
                                Ubicación en inventario
                            </h6>
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                    <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Oficina</span>
                                    <span class="text-right text-xs font-semibold text-slate-900">{{ $asignacion->oficina->nombre ?? ($oficina->nombre ?? 'Sin oficina') }}</span>
                                </div>
                                @if($asignacion->oficina?->encargado)
                                    <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                        <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Encargado</span>
                                        <span class="text-right text-xs font-semibold text-slate-900">{{ $asignacion->oficina->encargado->name }}</span>
                                    </div>
                                @endif
                                <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                    <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Fecha en oficina</span>
                                    <span class="text-xs font-semibold tabular-nums text-slate-900">
                                        {{ $asignacion->fecha_asignacion ? $asignacion->fecha_asignacion->format('d/m/Y') : '—' }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                    <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Registrado por</span>
                                    <span class="text-right text-xs font-semibold text-slate-900">{{ $asignacion->asignadoPor->name ?? 'Sistema' }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                    <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Estado</span>
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-medium {{ $asignacion->estado_badge }}">
                                        {{ $asignacion->estado_texto }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        @if($producto->fecha_vencimiento)
                            @php
                                $diasRestantes = now()->diffInDays($producto->fecha_vencimiento, false);
                                if ($diasRestantes < 0) {
                                    $badgeRevision = 'bg-red-100 text-red-800';
                                    $textoRevision = 'EN REVISIÓN · ' . abs((int) round($diasRestantes)) . ' días';
                                } elseif ($diasRestantes <= 7) {
                                    $badgeRevision = 'bg-orange-100 text-orange-800';
                                    $textoRevision = 'CRÍTICO · ' . (int) round($diasRestantes) . ' días';
                                } elseif ($diasRestantes <= 30) {
                                    $badgeRevision = 'bg-amber-100 text-amber-900';
                                    $textoRevision = 'Próx. revisión · ' . (int) round($diasRestantes) . ' días';
                                } else {
                                    $badgeRevision = 'bg-slate-100 text-slate-700';
                                    $textoRevision = (int) round($diasRestantes) . ' días restantes';
                                }
                            @endphp
                            <div class="rounded-lg border border-slate-200 bg-slate-50/80 p-3">
                                <h6 class="mb-2 flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wide text-slate-700">
                                    <i class="fas fa-clock text-[10px] text-slate-500"></i>
                                    Revisión
                                </h6>
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                        <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Vencimiento</span>
                                        <span class="text-xs font-semibold tabular-nums text-slate-900">{{ $producto->fecha_vencimiento->format('d/m/Y') }}</span>
                                    </div>
                                    <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                        <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Estado</span>
                                        <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-medium {{ $badgeRevision }}">{{ $textoRevision }}</span>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($asignacion->observaciones)
                            <div class="rounded-lg border border-slate-200 bg-slate-50/80 p-3">
                                <h6 class="mb-2 flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wide text-slate-700">
                                    <i class="fas fa-comment text-[10px] text-slate-500"></i>
                                    Observaciones
                                </h6>
                                <div class="rounded-md border border-slate-200 bg-white px-2.5 py-2">
                                    <p class="whitespace-pre-wrap text-xs leading-relaxed text-slate-700">{{ $asignacion->observaciones }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex shrink-0 justify-end border-t border-slate-200 bg-slate-50 px-4 py-2">
                <button type="button"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100"
                        onclick="closeProductModal({{ $asignacion->id }})">
                    <i class="fas fa-times text-[10px]"></i>
                    Cerrar
                </button>
            </div>
        </div>
    </div>
@endforeach

@endsection

@section('scripts')
@include('components.producto-imagen-lightbox-viewer')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        initializeRealTimeFilters();
    });

    function initializeRealTimeFilters() {
        const searchInput = document.getElementById('searchInput');
        const categoryFilter = document.getElementById('categoryFilter');
        const statusFilter = document.getElementById('statusFilter');
        const clearFiltersBtn = document.getElementById('clearFilters');
        const filterStatus = document.getElementById('filterStatus');
        const productCount = document.getElementById('productCount');
        const productCountPlural = document.getElementById('productCountPlural');
        const productsTable = document.getElementById('productsTable');
        const totalRegistros = productsTable
            ? parseInt(productsTable.getAttribute('data-total-registros') || '0', 10)
            : 0;

        if (!searchInput || !categoryFilter || !statusFilter || !clearFiltersBtn) {
            return;
        }

        function filterProducts() {
            const searchTerm = searchInput.value.toLowerCase();
            const selectedCategory = categoryFilter.value;
            const selectedStatus = statusFilter.value;
            const rows = document.querySelectorAll('#productsTable tbody tr');
            let visibleCount = 0;

            rows.forEach(row => {
                let showRow = true;

                if (searchTerm) {
                    const allText = row.textContent.toLowerCase();
                    if (!allText.includes(searchTerm)) {
                        showRow = false;
                    }
                }

                if (selectedCategory) {
                    const categoryId = row.getAttribute('data-category-id');
                    if (categoryId !== selectedCategory) {
                        showRow = false;
                    }
                }

                if (selectedStatus) {
                    const statusValue = row.getAttribute('data-status');
                    if (statusValue !== selectedStatus) {
                        showRow = false;
                    }
                }

                row.style.display = showRow ? '' : 'none';
                if (showRow) {
                    visibleCount++;
                }
            });

            const hasActiveFilters = Boolean(searchTerm || selectedCategory || selectedStatus);
            const countToShow = hasActiveFilters ? visibleCount : totalRegistros;

            if (productCount) {
                productCount.textContent = countToShow;
            }
            if (productCountPlural) {
                productCountPlural.textContent = countToShow !== 1 ? 's' : '';
            }

            if (filterStatus) {
                if (hasActiveFilters) {
                    filterStatus.textContent = 'Filtros activos';
                    filterStatus.className = 'inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-violet-100 text-violet-800';
                } else {
                    filterStatus.textContent = 'Sin filtros aplicados';
                    filterStatus.className = 'inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-slate-100 text-slate-600';
                }
            }
        }

        searchInput.addEventListener('input', filterProducts);
        categoryFilter.addEventListener('change', filterProducts);
        statusFilter.addEventListener('change', filterProducts);

        clearFiltersBtn.addEventListener('click', function() {
            searchInput.value = '';
            categoryFilter.value = '';
            statusFilter.value = '';
            filterProducts();
        });

        filterProducts();
    }

    function openProductModal(productId) {
        const modal = document.getElementById('detalleProductoModal' + productId);
        if (!modal) {
            return;
        }
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeProductModal(productId) {
        const modal = document.getElementById('detalleProductoModal' + productId);
        if (!modal) {
            return;
        }
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') {
            return;
        }
        const lightbox = document.getElementById('producto-imagen-lightbox');
        if (lightbox && !lightbox.classList.contains('hidden')) {
            return;
        }
        document.querySelectorAll('[id^="detalleProductoModal"]:not(.hidden)').forEach((modal) => {
            closeProductModal(modal.id.replace('detalleProductoModal', ''));
        });
    });
</script>
@include('components.producto-imagen-upload-script')
@endsection
