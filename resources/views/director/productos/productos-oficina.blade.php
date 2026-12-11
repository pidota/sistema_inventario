@extends('layouts.director')

@section('title', 'Productos de la Oficina')

@section('content')
<div class="min-w-0 space-y-4 pb-2">
    {{-- Encabezado --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">
        <div class="px-4 py-4 sm:px-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="min-w-0">
                <div class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 text-[10px] font-semibold text-slate-600 uppercase tracking-wide">
                    <i class="fas fa-building mr-1.5 text-slate-500 text-[10px]"></i>
                    Inventario por oficina
                </div>
                <h1 class="mt-2 text-xl sm:text-2xl font-semibold text-slate-900 leading-tight">Productos de la oficina</h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-600">
                    Bienes activos en las oficinas bajo tu cargo como director.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                <a href="{{ route('director.dashboard') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-[10px]"></i>
                    Dashboard
                </a>
                <a href="{{ route('director.traspaso-productos.solicitar') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-900 bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-800"
                   style="background-color:#0f172a;color:#ffffff;">
                    <i class="fas fa-right-left text-[10px]"></i>
                    Traspaso
                </a>
            </div>
        </div>
    </div>

    @if($productosPorOficina->isEmpty())
        <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/80 p-10 text-center text-slate-600">
            <i class="fas fa-building text-3xl text-slate-400 mb-3"></i>
            <p class="font-medium text-slate-800">Sin oficinas a tu cargo</p>
            <p class="mt-1 text-sm">No hay oficinas vinculadas como encargado para mostrar inventario.</p>
        </div>
    @else
        @foreach($productosPorOficina as $oficinaData)
            @php
                $oficina = $oficinaData['oficina'];
                $oid = $oficina->id;
            @endphp
            <article class="director-oficina-card overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
                <button type="button"
                        class="w-full border-b border-slate-200 bg-slate-50/80 px-4 py-3 text-left hover:bg-slate-100/80 transition-colors"
                        onclick="toggleOficina('oficina{{ $oid }}')">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-white">
                                <i class="fas fa-building text-sm"></i>
                            </span>
                            <div class="min-w-0">
                                <h2 class="text-sm sm:text-base font-semibold text-slate-900 truncate">{{ $oficina->nombre }}</h2>
                                <p class="text-xs text-slate-500">{{ $oficina->departamento->nombre ?? 'Sin departamento' }}</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-700 border border-slate-200 tabular-nums">
                                {{ $oficinaData['stats']['total_productos'] }} productos
                            </span>
                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-700 border border-slate-200 tabular-nums">
                                {{ $oficinaData['stats']['total_funcionarios'] }} funcionarios
                            </span>
                            <i class="fas fa-chevron-down text-slate-400 text-sm transition-transform duration-200"
                               id="icon-oficina{{ $oid }}"></i>
                        </div>
                    </div>
                </button>

                <div class="hidden" id="oficina{{ $oid }}">
                    <div class="p-4 sm:p-5 space-y-4">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-2 sm:gap-3">
                            <div class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 flex items-center justify-between gap-2">
                                <div>
                                    <p class="text-[10px] uppercase tracking-wide text-slate-500">Productos</p>
                                    <p class="text-lg font-semibold text-slate-900 tabular-nums">{{ $oficinaData['stats']['total_productos'] }}</p>
                                </div>
                                <i class="fas fa-boxes text-slate-400 text-sm"></i>
                            </div>
                            <button type="button"
                                    class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-left hover:bg-slate-50 hover:border-slate-300 transition-colors"
                                    title="Ver funcionarios"
                                    onclick="openFuncionariosModal({{ $oid }})">
                                <div class="flex items-center justify-between gap-2">
                                    <div>
                                        <p class="text-[10px] uppercase tracking-wide text-slate-500">Funcionarios</p>
                                        <p class="text-lg font-semibold text-slate-900 tabular-nums">{{ $oficinaData['stats']['total_funcionarios'] }}</p>
                                        <p class="text-[10px] text-slate-500 mt-0.5">Ver lista</p>
                                    </div>
                                    <i class="fas fa-users text-slate-400 text-sm"></i>
                                </div>
                            </button>
                            <div class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 flex items-center justify-between gap-2">
                                <div>
                                    <p class="text-[10px] uppercase tracking-wide text-slate-500">Categorías</p>
                                    <p class="text-lg font-semibold text-slate-900 tabular-nums">{{ $oficinaData['stats']['total_categorias'] }}</p>
                                </div>
                                <i class="fas fa-tags text-slate-400 text-sm"></i>
                            </div>
                            <div class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 flex items-center justify-between gap-2">
                                <div>
                                    <p class="text-[10px] uppercase tracking-wide text-slate-500">Cantidad</p>
                                    <p class="text-lg font-semibold text-slate-900 tabular-nums">{{ $oficinaData['stats']['total_cantidad'] }}</p>
                                </div>
                                <i class="fas fa-hashtag text-slate-400 text-sm"></i>
                            </div>
                        </div>

                        @if($oficinaData['productos']->count() > 0)
                            <div class="overflow-hidden rounded-xl border border-slate-200">
                                <div class="overflow-x-auto">
                                    <p class="px-3 py-2 text-[11px] text-slate-500 border-b border-slate-100 bg-slate-50/50">
                                        Usa el <span class="font-semibold text-slate-700">ID unidad</span> (etiqueta QR) para distinguir productos iguales. El código de catálogo se repite entre ellos.
                                    </p>
                                    <table id="tabla-oficina-{{ $oid }}" class="min-w-[920px] w-full divide-y divide-slate-200 text-sm">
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
                                            @foreach($oficinaData['productos'] as $asignacion)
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
                                                <tr class="hover:bg-slate-50/80 transition-colors {{ $qrImpreso ? 'bg-emerald-50/70 border-l-4 border-l-emerald-500' : '' }}">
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
                            </div>
                        @else
                            <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/80 px-4 py-8 text-center">
                                <i class="fas fa-inbox text-2xl text-slate-400 mb-2"></i>
                                <p class="text-sm font-medium text-slate-800">Sin productos activos</p>
                                <p class="text-xs text-slate-500 mt-1">No hay asignaciones en {{ $oficina->nombre }}.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </article>
        @endforeach

        <p class="text-[11px] text-slate-500 flex items-center gap-1.5 px-1">
            <i class="fas fa-info-circle text-slate-400"></i>
            Mostrando productos activos de {{ $productosPorOficina->count() }} oficina(s) bajo tu cargo.
        </p>
    @endif
</div>

<!-- Modales de Funcionarios por Oficina -->
@foreach($productosPorOficina as $oficinaData)
    @php $oficinaModal = $oficinaData['oficina']; @endphp
    <div id="funcionariosModal{{ $oficinaModal->id }}"
         class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm"
         onclick="if (event.target === this) closeFuncionariosModal({{ $oficinaModal->id }})">
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 max-w-lg w-full max-h-[85vh] overflow-hidden flex flex-col transform transition-all duration-300 scale-95 opacity-0"
             id="modalContentFuncionarios{{ $oficinaModal->id }}"
             onclick="event.stopPropagation()">
            <div class="border-b border-slate-200 bg-slate-900 px-5 py-4 text-white shrink-0">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white/15">
                            <i class="fas fa-users text-sm"></i>
                        </span>
                        <div class="min-w-0">
                            <h5 class="text-base font-semibold truncate">Funcionarios</h5>
                            <p class="text-xs text-slate-300 truncate">{{ $oficinaModal->nombre }}</p>
                        </div>
                    </div>
                    <button type="button" class="rounded-lg p-1.5 hover:bg-white/10 text-white" onclick="closeFuncionariosModal({{ $oficinaModal->id }})" aria-label="Cerrar">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="p-4 overflow-y-auto flex-1 min-h-0">
                @if($oficinaData['funcionarios']->isEmpty())
                    <p class="text-center text-sm text-slate-500 py-8">No hay funcionarios registrados en esta oficina.</p>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach($oficinaData['funcionarios'] as $funcionario)
                            <li class="py-3 flex items-start gap-3">
                                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                                    <i class="fas fa-user text-sm"></i>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold text-slate-900">{{ $funcionario->name }}</p>
                                    @if(filled($funcionario->cargo))
                                        <p class="text-xs text-slate-600 mt-0.5">{{ $funcionario->cargo }}</p>
                                    @endif
                                    @if(filled($funcionario->email))
                                        <p class="text-xs text-slate-500 mt-0.5 truncate">{{ $funcionario->email }}</p>
                                    @endif
                                    @if(filled($funcionario->rut))
                                        <p class="text-xs text-slate-400 mt-0.5 font-mono">{{ $funcionario->rut }}</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
            <div class="border-t border-slate-200 bg-slate-50 px-5 py-3 flex justify-end shrink-0">
                <button type="button"
                        class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100"
                        onclick="closeFuncionariosModal({{ $oficinaModal->id }})">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
@endforeach

<!-- Modales de Detalles de Productos -->
@foreach($productosPorOficina as $oficinaData)
    @foreach($oficinaData['productos'] as $asignacion)
<div id="productModal{{ $asignacion->id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4 backdrop-blur-sm"
     onclick="if (event.target === this) closeProductModal({{ $asignacion->id }})">
        <div class="bg-white rounded-xl shadow-xl border border-slate-200 max-w-4xl w-full max-h-[88vh] overflow-hidden flex flex-col transform transition-all duration-300 scale-95 opacity-0"
             id="modalContent{{ $asignacion->id }}"
             onclick="event.stopPropagation()">
            <div class="border-b border-slate-200 bg-slate-900 px-4 py-2.5 text-white shrink-0">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/15">
                            <i class="fas fa-box text-xs"></i>
                        </span>
                        <div class="min-w-0">
                            <h5 class="text-sm font-semibold truncate">Detalle del producto</h5>
                            <p class="text-[11px] text-slate-300 truncate">{{ $asignacion->producto->nombre }}</p>
                        </div>
                    </div>
                    <button type="button" class="rounded-lg p-1.5 hover:bg-white/10 text-white" onclick="closeProductModal({{ $asignacion->id }})" aria-label="Cerrar">
                        <i class="fas fa-times text-sm"></i>
                    </button>
                </div>
            </div>

            <div class="flex-1 min-h-0 overflow-y-auto p-4">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
                    {{-- Columna izquierda --}}
                    <div class="space-y-3">
                        <div class="rounded-lg border border-slate-200 bg-slate-50/80 p-3">
                            <h6 class="mb-2 flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wide text-slate-700">
                                <i class="fas fa-box text-slate-500 text-[10px]"></i>
                                Información del producto
                            </h6>
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                    <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Nombre</span>
                                    <span class="text-xs font-semibold text-slate-900 text-right">{{ $asignacion->producto->nombre }}</span>
                                </div>
                                @if($asignacion->producto->marca)
                                    <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                        <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Marca</span>
                                        <span class="text-xs font-semibold text-slate-900 text-right">{{ $asignacion->producto->marca }}</span>
                                    </div>
                                @endif
                                <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                    <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Categoría</span>
                                    <span class="inline-flex rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-800">
                                        {{ $asignacion->producto->categoria->nombre ?? 'Sin categoría' }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                    <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Cantidad asignada</span>
                                    <span class="inline-flex rounded-md bg-slate-900 px-2 py-0.5 text-[11px] font-semibold text-white tabular-nums">
                                        {{ $asignacion->cantidad_asignada }}
                                    </span>
                                </div>
                                @if($asignacion->producto->precio_compra)
                                    <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                        <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Precio</span>
                                        <span class="text-xs font-semibold text-slate-900 tabular-nums">${{ number_format($asignacion->producto->precio_compra, 0, ',', '.') }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        @if($asignacion->producto->codigo_barras || $asignacion->producto->numero_serie)
                            <div class="rounded-lg border border-slate-200 bg-slate-50/80 p-3">
                                <h6 class="mb-2 flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wide text-slate-700">
                                    <i class="fas fa-barcode text-slate-500 text-[10px]"></i>
                                    Identificadores
                                </h6>
                                <div class="space-y-1.5">
                                    @if($asignacion->producto->codigo_barras)
                                        <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                            <span class="text-[10px] font-medium text-slate-500">Código de barras</span>
                                            <code class="rounded bg-slate-100 px-1.5 py-0.5 text-[11px] font-mono text-slate-800">{{ $asignacion->producto->codigo_barras }}</code>
                                        </div>
                                    @endif
                                    @if($asignacion->producto->numero_serie)
                                        <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                            <span class="text-[10px] font-medium text-slate-500">Número de serie</span>
                                            <code class="rounded bg-slate-100 px-1.5 py-0.5 text-[11px] font-mono text-slate-800">{{ $asignacion->producto->numero_serie }}</code>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Columna derecha --}}
                    <div class="space-y-3">
                        <div class="rounded-lg border border-slate-200 bg-slate-50/80 p-3">
                            <h6 class="mb-2 flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wide text-slate-700">
                                <i class="fas fa-building text-slate-500 text-[10px]"></i>
                                Información de asignación
                            </h6>
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                    <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Asignado a</span>
                                    <span class="text-xs font-semibold text-slate-900 text-right">{{ $asignacion->oficina->nombre ?? 'Oficina' }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                    <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Encargado</span>
                                    <span class="text-xs font-semibold text-slate-900 text-right">{{ $asignacion->oficina->encargado->name ?? 'Sin encargado' }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                    <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Departamento</span>
                                    <span class="text-xs font-semibold text-slate-900 text-right">{{ $asignacion->oficina->departamento->nombre ?? '—' }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                    <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Fecha asignación</span>
                                    <span class="text-xs font-semibold text-slate-900 tabular-nums">{{ $asignacion->fecha_asignacion ? $asignacion->fecha_asignacion->format('d/m/Y') : '—' }}</span>
                                </div>
                                @if($asignacion->asignadoPor)
                                    <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                        <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Asignado por</span>
                                        <span class="text-xs font-semibold text-slate-900 text-right">{{ $asignacion->asignadoPor->name }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        @if($asignacion->producto->fecha_vencimiento)
                            <div class="rounded-lg border border-slate-200 bg-slate-50/80 p-3">
                                <h6 class="mb-2 flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wide text-slate-700">
                                    <i class="fas fa-clock text-slate-500 text-[10px]"></i>
                                    Fecha de vencimiento
                                </h6>
                                <div class="flex items-center justify-between gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-1.5">
                                    <span class="text-[10px] font-medium uppercase tracking-wide text-slate-500">Vencimiento</span>
                                    <span class="text-xs font-semibold text-slate-900 tabular-nums">{{ $asignacion->producto->fecha_vencimiento->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        @endif

                        @if($asignacion->observaciones)
                            <div class="rounded-lg border border-slate-200 bg-slate-50/80 p-3">
                                <h6 class="mb-2 flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wide text-slate-700">
                                    <i class="fas fa-comment text-slate-500 text-[10px]"></i>
                                    Observaciones
                                </h6>
                                <div class="rounded-md border border-slate-200 bg-white px-2.5 py-2">
                                    <p class="text-xs text-slate-700 leading-relaxed whitespace-pre-wrap">{{ $asignacion->observaciones }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-200 bg-slate-50 px-4 py-2 flex justify-end shrink-0">
                <button type="button"
                        class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100 inline-flex items-center gap-1.5"
                        onclick="closeProductModal({{ $asignacion->id }})">
                    <i class="fas fa-times text-[10px]"></i>
                    Cerrar
                </button>
            </div>
        </div>
</div>
    @endforeach
@endforeach

@endsection

@section('scripts')
@include('components.producto-imagen-lightbox-viewer')
<script>
    function toggleOficina(id) {
        const section = document.getElementById(id);
        const icon = document.getElementById('icon-' + id);
        if (!section || !icon) return;

        const abrir = section.classList.contains('hidden');
        section.classList.toggle('hidden', !abrir);
        icon.classList.toggle('rotate-180', abrir);
    }

    function animarModalAbrir(modal, modalContent) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
        requestAnimationFrame(() => {
            modalContent.style.transform = 'scale(1)';
            modalContent.style.opacity = '1';
        });
    }

    function animarModalCerrar(modal, modalContent, callback) {
        modalContent.style.transform = 'scale(0.95)';
        modalContent.style.opacity = '0';
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = 'auto';
            if (callback) callback();
        }, 200);
    }

    function openFuncionariosModal(oficinaId) {
        const modal = document.getElementById('funcionariosModal' + oficinaId);
        const modalContent = document.getElementById('modalContentFuncionarios' + oficinaId);
        if (!modal || !modalContent) return;
        animarModalAbrir(modal, modalContent);
    }

    function closeFuncionariosModal(oficinaId) {
        const modal = document.getElementById('funcionariosModal' + oficinaId);
        const modalContent = document.getElementById('modalContentFuncionarios' + oficinaId);
        if (!modal || !modalContent) return;
        animarModalCerrar(modal, modalContent);
    }

    function openProductModal(id) {
        const modal = document.getElementById('productModal' + id);
        const modalContent = document.getElementById('modalContent' + id);
        if (!modal || !modalContent) return;
        animarModalAbrir(modal, modalContent);
    }

    function closeProductModal(id) {
        const modal = document.getElementById('productModal' + id);
        const modalContent = document.getElementById('modalContent' + id);
        if (!modal || !modalContent) return;
        animarModalCerrar(modal, modalContent);
    }

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') return;
        const lightbox = document.getElementById('producto-imagen-lightbox');
        if (lightbox && !lightbox.classList.contains('hidden')) {
            return;
        }
        document.querySelectorAll('[id^="productModal"]:not(.hidden)').forEach((modal) => {
            closeProductModal(modal.id.replace('productModal', ''));
        });
        document.querySelectorAll('[id^="funcionariosModal"]:not(.hidden)').forEach((modal) => {
            closeFuncionariosModal(modal.id.replace('funcionariosModal', ''));
        });
    });
</script>
@endsection