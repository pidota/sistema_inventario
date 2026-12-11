@extends('layouts.director')

@section('title', 'Solicitar Baja de Productos')

@section('content')
@php
    $enHistorial = request()->query('tab') === 'historial';
    $clasesTabSolicitar = ! $enHistorial
        ? 'bg-slate-900 text-white ring-1 ring-slate-800'
        : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50';
    $clasesTabHistorial = $enHistorial
        ? 'bg-slate-900 text-white ring-1 ring-slate-800'
        : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50';
@endphp
<div class="min-w-0 space-y-4 pb-2">
    {{-- Encabezado --}}
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm">
        <div class="px-4 py-4 sm:px-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="min-w-0">
                <div class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 text-[10px] font-semibold text-slate-600 uppercase tracking-wide">
                    <i class="fas fa-clipboard-list mr-1.5 text-slate-500 text-[10px]"></i>
                    Solicitud de baja
                </div>
                <h1 class="mt-2 text-xl sm:text-2xl font-semibold text-slate-900 leading-tight">Solicitar baja de productos</h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-600 max-w-2xl leading-snug">
                    Solicita la baja de bienes asignados a oficinas bajo tu cargo. El trámite sigue el flujo de revisión definido.
                </p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                <a href="{{ route('director.dashboard') }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <i class="fas fa-arrow-left text-[10px]"></i>
                    Dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap gap-2">
        <a href="{{ route('director.productos.solicitar-baja') }}"
           class="inline-flex items-center gap-1.5 rounded-xl px-3 py-2 text-xs font-semibold no-underline transition {{ $clasesTabSolicitar }}">
            <i class="fas fa-clipboard-list text-[10px]" aria-hidden="true"></i>
            Solicitar baja
        </a>
        <a href="{{ route('director.productos.solicitar-baja', ['tab' => 'historial']) }}"
           class="inline-flex items-center gap-1.5 rounded-xl px-3 py-2 text-xs font-semibold no-underline transition {{ $clasesTabHistorial }}">
            <i class="fas fa-history text-[10px]" aria-hidden="true"></i>
            Mi historial
        </a>
    </div>

    @if(! $enHistorial)
    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="border-b border-slate-200 bg-slate-50/80 px-4 py-3 sm:px-5 flex flex-wrap items-center justify-between gap-2">
            <div class="flex min-w-0 items-center gap-3">
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-white">
                    <i class="fas fa-boxes text-sm" aria-hidden="true"></i>
                </span>
                <div class="min-w-0">
                    <h2 class="text-sm sm:text-base font-semibold text-slate-900">Productos para solicitar baja</h2>
                    <p class="text-xs text-slate-500">Usa el <span class="font-semibold text-slate-700">ID unidad</span> (etiqueta QR) para distinguir productos iguales. El código de catálogo se repite entre ellos.</p>
                </div>
            </div>
            <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-700 border border-slate-200 tabular-nums shrink-0">
                {{ $productosAsignados->count() }} disponibles
            </span>
        </div>
        @if($productosAsignados->count() > 0)
            <div class="p-4 sm:p-5">
                <div class="overflow-hidden rounded-xl border border-slate-200">
                    <div class="overflow-x-auto">
                        <table class="min-w-[920px] w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                                <tr>
                                    <th class="px-3 py-2.5 text-left min-w-[11rem]">Producto</th>
                                    <th class="px-3 py-2.5 text-left min-w-[6rem]">Categoría</th>
                                    <th class="px-3 py-2.5 text-center min-w-[3rem]">Cant.</th>
                                    <th class="px-3 py-2.5 text-left min-w-[7rem]">Oficina</th>
                                    <th class="px-3 py-2.5 text-left min-w-[5rem]" title="Único por unidad física (coincide con etiqueta QR)">ID unidad</th>
                                    <th class="px-3 py-2.5 text-left min-w-[5rem]" title="Código compartido entre productos iguales">Catálogo</th>
                                    <th class="px-3 py-2.5 text-left min-w-[5.5rem]">Serie</th>
                                    <th class="px-3 py-2.5 text-center min-w-[6rem]">Acción</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach($productosAsignados as $asignacion)
                                @php
                                    $producto = $asignacion->producto;
                                    $imagenUrl = $producto->imagenUrl();
                                    $idUnidad = $producto->identificadorUnicoUnidad();
                                    $seriePublica = filled($producto->numero_serie)
                                        ? trim((string) $producto->numero_serie)
                                        : 'S/N';
                                    $obsUnidad = filled($producto->observaciones_individual) ? trim((string) $producto->observaciones_individual) : null;
                                @endphp
                                <tr class="hover:bg-slate-50/80 transition-colors">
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
                                                @if($obsUnidad)
                                                    <p class="text-[10px] text-slate-500 mt-0.5 line-clamp-2" title="{{ $obsUnidad }}">{{ $obsUnidad }}</p>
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
                                        <p class="text-xs font-medium text-slate-900">{{ $asignacion->oficina->nombre ?? 'Sin oficina' }}</p>
                                        <p class="text-[10px] text-slate-500">{{ $asignacion->oficina->departamento->nombre ?? 'Sin departamento' }}</p>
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
                                        <button type="button"
                                                class="inline-flex items-center gap-1 rounded-lg border border-slate-900 bg-slate-900 px-2.5 py-1.5 text-[11px] font-semibold text-white hover:bg-slate-800 shadow-sm"
                                                style="background-color:#0f172a;color:#ffffff;"
                                                data-producto-id="{{ $producto->id }}"
                                                data-oficina-id="{{ $asignacion->oficina_id }}"
                                                data-producto-nombre="{{ $producto->nombre }}"
                                                data-producto-categoria="{{ $producto->categoria->nombre ?? 'Sin categoría' }}"
                                                data-producto-id-unidad="{{ $idUnidad }}"
                                                data-producto-catalogo="{{ $producto->codigo_barras ?? '' }}"
                                                data-producto-serie="{{ $seriePublica !== 'S/N' ? $seriePublica : '' }}"
                                                onclick="abrirModalSolicitarBaja(this)">
                                            <i class="fas fa-clipboard-list text-[10px]" aria-hidden="true"></i>
                                            Solicitar
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/80 m-4 sm:m-5 p-10 text-center text-slate-600">
                <i class="fas fa-box-open text-3xl text-slate-400 mb-3" aria-hidden="true"></i>
                <p class="font-medium text-slate-800">Sin productos para esta vista</p>
                <p class="mt-1 text-sm">No hay asignaciones activas disponibles para solicitar baja.</p>
            </div>
        @endif
    </article>
    @endif

    @if($enHistorial)
    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ring-1 ring-slate-100">
        <div class="border-b border-slate-200 bg-slate-50/80 px-4 py-3 sm:px-5 flex flex-wrap items-center justify-between gap-2">
            <div class="flex min-w-0 items-center gap-3">
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-white">
                    <i class="fas fa-history text-sm" aria-hidden="true"></i>
                </span>
                <div class="min-w-0">
                    <h2 class="text-sm sm:text-base font-semibold text-slate-900">Historial de solicitudes</h2>
                    <p class="text-xs text-slate-500 truncate">Trazabilidad de tus solicitudes de baja</p>
                </div>
            </div>
            <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-700 border border-slate-200 tabular-nums shrink-0">
                {{ $solicitudesHistorial->count() }} solicitud{{ $solicitudesHistorial->count() !== 1 ? 'es' : '' }}
            </span>
        </div>
        @if($solicitudesHistorial->count() > 0)
            <div class="p-4 sm:p-5">
                <div class="overflow-hidden rounded-xl border border-slate-200">
                    <div class="overflow-x-auto">
                        <table class="min-w-[800px] w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                                <tr>
                                    <th class="px-3 py-2.5 text-left min-w-[9rem]">Producto</th>
                                    <th class="px-3 py-2.5 text-left min-w-[6rem]">Oficina</th>
                                    <th class="px-3 py-2.5 text-left min-w-[5.5rem]">Fecha</th>
                                    <th class="px-3 py-2.5 text-left min-w-[7rem]">Motivo</th>
                                    <th class="px-3 py-2.5 text-center min-w-[6rem]">Estado</th>
                                    <th class="px-3 py-2.5 text-center min-w-[5.5rem]">Revisado</th>
                                    <th class="px-3 py-2.5 text-center min-w-[4.5rem]">Firmas</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach($solicitudesHistorial as $solicitud)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="px-3 py-2.5 align-top">
                                        <p class="font-semibold text-slate-900 text-xs leading-snug truncate max-w-[10rem] sm:max-w-xs">{{ $solicitud->producto->nombre }}</p>
                                        <p class="text-[10px] text-slate-500 truncate">{{ $solicitud->producto->categoria->nombre ?? 'Sin categoría' }}</p>
                                        <p class="mt-0.5">
                                            <code class="inline-flex rounded bg-slate-900 px-1.5 py-0.5 text-[10px] font-mono font-semibold text-white">#{{ $solicitud->producto->identificadorUnicoUnidad() }}</code>
                                        </p>
                                    </td>
                                    <td class="px-3 py-2.5 align-top">
                                        <span class="inline-flex rounded-md bg-slate-100 px-1.5 py-0.5 text-[11px] font-medium text-slate-800">
                                            {{ $solicitud->oficina->nombre ?? 'Sin oficina' }}
                                        </span>
                                        <p class="text-[10px] text-slate-500 mt-0.5 truncate">{{ $solicitud->oficina->departamento->nombre ?? 'Sin departamento' }}</p>
                                    </td>
                                    <td class="px-3 py-2.5 align-top whitespace-nowrap">
                                        <p class="text-xs font-medium text-slate-900 tabular-nums">{{ $solicitud->created_at->format('d/m/Y H:i') }}</p>
                                        @if($solicitud->estado === 'pendiente' && isset($solicitud->tiempo_pendiente))
                                            <p class="text-[10px] text-amber-700 mt-0.5"><i class="fas fa-clock text-[9px]"></i> {{ $solicitud->tiempo_pendiente }}</p>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2.5 align-top">
                                        <p class="text-xs text-slate-800 truncate max-w-[8rem] sm:max-w-xs" title="{{ $solicitud->motivo_solicitud }}">{{ Str::limit($solicitud->motivo_solicitud, 40) }}</p>
                                    </td>
                                    <td class="px-3 py-2.5 text-center align-top">
                                        @if($solicitud->estado === 'pendiente')
                                            @if(($solicitud->etapa_actual ?? 'director') === 'inventario')
                                                <span class="inline-flex items-center rounded-full border border-sky-200 bg-sky-50 px-2 py-0.5 text-[10px] font-semibold text-sky-800"><i class="fas fa-hourglass-half mr-1 text-[9px]"></i>Inventario</span>
                                            @else
                                                <span class="inline-flex items-center rounded-full border border-amber-200 bg-amber-50 px-2 py-0.5 text-[10px] font-semibold text-amber-800"><i class="fas fa-clock mr-1 text-[9px]"></i>Dirección</span>
                                            @endif
                                        @elseif($solicitud->estado === 'aprobada')
                                            <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-800"><i class="fas fa-check mr-1 text-[9px]"></i>Aprobada</span>
                                        @elseif($solicitud->estado === 'hecho')
                                            <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-800"><i class="fas fa-check-double mr-1 text-[9px]"></i>Hecho</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full border border-red-200 bg-red-50 px-2 py-0.5 text-[10px] font-semibold text-red-800"><i class="fas fa-times mr-1 text-[9px]"></i>Rechazada</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2.5 text-center align-top text-xs">
                                        @if($solicitud->encargadoRevisor)
                                            <p class="text-slate-900 font-medium truncate max-w-[6rem] sm:max-w-[8rem] mx-auto">{{ $solicitud->encargadoRevisor->name }}</p>
                                            @if($solicitud->fecha_revision)
                                                <p class="text-[10px] text-slate-500 tabular-nums">{{ \Carbon\Carbon::parse($solicitud->fecha_revision)->format('d/m/Y') }}</p>
                                            @endif
                                        @elseif($solicitud->directorRevisor)
                                            <p class="text-slate-900 font-medium truncate max-w-[6rem] sm:max-w-[8rem] mx-auto">{{ $solicitud->directorRevisor->name }}</p>
                                            @if($solicitud->fecha_revision_director)
                                                <p class="text-[10px] text-slate-500 tabular-nums">{{ \Carbon\Carbon::parse($solicitud->fecha_revision_director)->format('d/m/Y') }}</p>
                                            @endif
                                        @else
                                            <span class="text-slate-400">—</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2.5 text-center align-top">
                                        <button type="button"
                                                class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] font-semibold text-slate-700 shadow-sm hover:bg-slate-50"
                                                onclick="openFirmasModal({{ $solicitud->id }})" title="Ver firmas">
                                            <i class="fas fa-signature text-[10px] text-slate-500"></i>
                                            Ver
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/80 m-4 sm:m-5 p-10 text-center text-slate-600">
                <i class="fas fa-history text-3xl text-slate-400 mb-3" aria-hidden="true"></i>
                <p class="font-medium text-slate-800">No hay historial</p>
                <p class="mt-1 text-sm">Aún no has realizado solicitudes de baja.</p>
            </div>
        @endif
    </article>
    @endif
</div>

{{-- Modal solicitar baja --}}
<div id="modalSolicitarBaja" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm">
    <div class="flex min-h-screen items-center justify-center p-4">
        <div class="w-full max-w-3xl transform rounded-2xl border border-slate-200 bg-white shadow-2xl transition-all duration-300 scale-95 opacity-0" id="modalContent">
            <div class="flex items-center justify-between gap-3 rounded-t-2xl bg-slate-900 px-4 py-3 sm:px-5">
                <div class="min-w-0">
                    <h3 class="text-sm sm:text-base font-semibold text-white">Solicitar baja de producto</h3>
                    <p class="text-xs text-slate-300 mt-0.5">Inicia el flujo de revisión correspondiente.</p>
                </div>
                <button type="button" onclick="cerrarModalSolicitarBaja()" class="shrink-0 rounded-lg p-1.5 text-slate-300 hover:bg-slate-800 hover:text-white" aria-label="Cerrar">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
                <form action="{{ route('director.productos.procesar-solicitud-baja') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                <div class="px-6 py-4">
                    <input type="hidden" id="producto_id" name="producto_id" value="">
                    <input type="hidden" id="oficina_id" name="oficina_id" value="">
                    
                    <!-- Layout en dos columnas -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Columna Izquierda: Información y Formulario -->
                        <div class="space-y-4">
                            <!-- Información del flujo -->
                            <div class="bg-slate-50 border border-slate-200 rounded-lg p-4">
                                <div class="flex items-center mb-2">
                                    <svg class="w-5 h-5 text-slate-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 18.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                    </svg>
                                    <h4 class="font-semibold text-slate-800">Información del flujo</h4>
                                </div>
                                <p class="text-slate-700 text-sm leading-relaxed">
                                    La solicitud pasa por las etapas de revisión definidas antes del registro final en inventario.
                                </p>
                            </div>
                            
                            <!-- Información del Producto -->
                            <div class="bg-slate-50 border border-slate-200 rounded-lg p-4">
                                <div class="flex items-center mb-2">
                                    <svg class="w-5 h-5 text-slate-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <h4 class="font-semibold text-slate-800">Información del producto</h4>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-slate-700 text-sm"><strong>Producto:</strong> <span id="producto_nombre" class="font-semibold"></span></p>
                                    <p class="text-slate-700 text-sm"><strong>Categoría:</strong> <span id="producto_categoria" class="font-semibold"></span></p>
                                    <p class="text-slate-700 text-sm">
                                        <strong>ID unidad:</strong>
                                        <code id="producto_id_unidad" class="ml-1 rounded bg-slate-900 px-1.5 py-0.5 text-xs font-mono font-semibold text-white"></code>
                                    </p>
                                    <p id="fila_producto_catalogo" class="text-slate-700 text-sm hidden">
                                        <strong>Cód. catálogo:</strong> <span id="producto_catalogo" class="font-mono text-xs"></span>
                                    </p>
                                    <p id="fila_producto_serie" class="text-slate-700 text-sm hidden">
                                        <strong>N° serie:</strong> <span id="producto_serie" class="font-mono text-xs"></span>
                                    </p>
                                </div>
                            </div>
                            
                            <!-- Formulario -->
                            <div class="space-y-4">
                                <div>
                                    <label for="motivo_solicitud" class="block text-sm font-semibold text-slate-700 mb-2">
                                        Motivo de la Solicitud <span class="text-red-500">*</span>
                                    </label>
                                    <textarea id="motivo_solicitud" name="motivo_solicitud" rows="3" 
                                              class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition-all duration-200"
                                              placeholder="Explique detalladamente por qué solicita la baja de este producto..." required></textarea>
                                </div>
                                
                                <div>
                                    <label for="fecha_solicitud" class="block text-sm font-semibold text-slate-700 mb-2">
                                        Fecha de la Solicitud <span class="text-red-500">*</span>
                                    </label>
                                    <input type="date" id="fecha_solicitud" name="fecha_solicitud" 
                                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition-all duration-200"
                                           value="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Columna Derecha: Firma Digital -->
                        <div class="space-y-4">
                            <div class="bg-slate-50 border border-slate-200 rounded-lg p-4">
                                <div class="flex items-center mb-3">
                                    <svg class="w-5 h-5 text-slate-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                    </svg>
                                    <h4 class="font-semibold text-slate-800">Firma digital</h4>
                                </div>
                                
                                @if(Auth::user()->firma)
                                    <div class="bg-white border border-slate-200 rounded-lg p-3">
                                        <div class="text-center">
                                            <p class="text-xs font-medium text-slate-600 mb-2">Tu firma registrada:</p>
                                            <div class="bg-slate-50 border border-slate-200 rounded p-2 inline-block">
                                                <img src="{{ asset('storage/firmas/' . Auth::user()->firma) }}" 
                                                     alt="Firma Digital" 
                                                     class="max-w-full h-auto max-h-20 mx-auto">
                                            </div>
                                            <p class="text-xs text-slate-500 mt-1">
                                                Esta firma autorizará la solicitud
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <div class="bg-slate-100 border border-slate-200 rounded-lg p-3">
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 text-slate-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <p class="text-slate-700 text-xs font-medium">
                                                <strong>Firma verificada:</strong> Lista para autorizar la solicitud.
                                            </p>
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-slate-100 border border-slate-200 rounded-lg p-3">
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 text-slate-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 18.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                            </svg>
                                            <div>
                                                <p class="text-slate-800 text-xs font-semibold">Sin firma digital</p>
                                                <p class="text-slate-700 text-xs mt-1">
                                                    No puedes solicitar baja de productos sin una firma digital registrada.
                                                </p>
                                                <p class="text-slate-600 text-xs mt-1 font-medium">
                                                    Sube tu firma en Mi Perfil.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="space-y-1">
                                <label for="adjunto_informe" class="block text-sm font-semibold text-slate-700 mb-2">
                                    Adjuntar informe técnico <span class="text-slate-500 text-xs">(opcional)</span>
                                </label>
                                <input type="file"
                                       id="adjunto_informe"
                                       name="adjunto_informe"
                                       accept=".pdf,.png,.jpg,.jpeg,.doc,.docx,.xls,.xlsx"
                                       class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-slate-200 focus:border-slate-400 transition-all duration-200">
                                <p class="mt-1 text-[11px] text-slate-500">
                                    Acepta PDF/Imágenes/Documentos. Tamaño máximo: 5 MB.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end gap-2 border-t border-slate-200 bg-slate-50 px-4 py-3 sm:px-5 rounded-b-2xl">
                    <button type="button" onclick="cerrarModalSolicitarBaja()" 
                            class="inline-flex items-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                        Cancelar
                    </button>
                    @if(Auth::user()->firma)
                        <button type="submit" 
                                class="inline-flex items-center gap-1.5 rounded-xl border border-slate-900 bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800 shadow-sm"
                                style="background-color:#0f172a;color:#ffffff;">
                            <i class="fas fa-paper-plane text-[10px]"></i>
                            Enviar solicitud
                        </button>
                    @else
                        <button type="button" 
                                class="inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-slate-400 px-4 py-2 text-xs font-semibold text-white cursor-not-allowed opacity-70" 
                                disabled>
                            <i class="fas fa-exclamation-triangle text-[10px]"></i>
                            Sin firma digital
                        </button>
                    @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

{{-- Modales de firmas (historial): en content para mantener el DOM junto al flujo de la página --}}
@foreach($solicitudesHistorial as $solicitud)
    <div id="firmasModal{{ $solicitud->id }}" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 overflow-y-auto">
        <div class="relative mx-auto flex w-full max-w-lg flex-col max-h-[90vh] rounded-2xl border border-slate-200 bg-white shadow-xl">
            <div class="flex shrink-0 items-center justify-between gap-3 rounded-t-2xl bg-slate-900 px-4 py-3 sm:px-5">
                <h3 class="text-sm font-semibold text-white flex items-center gap-2">
                    <i class="fas fa-signature text-slate-300 text-xs"></i>
                    Firmas de la solicitud
                </h3>
                <button type="button" onclick="closeFirmasModal({{ $solicitud->id }})" class="rounded-lg p-1.5 text-slate-300 hover:bg-slate-800 hover:text-white" aria-label="Cerrar">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-3 sm:p-4 overflow-y-auto flex-1">
                <div class="bg-slate-50 border border-slate-200 p-3 mb-3 rounded-lg">
                    <div class="space-y-2 text-sm">
                        <div class="flex flex-wrap items-center gap-1">
                            <i class="fas fa-box text-slate-500"></i>
                            <strong class="text-slate-700">Producto:</strong>
                            <span class="text-slate-700">{{ $solicitud->producto->nombre }}</span>
                        </div>
                        <div class="flex flex-wrap items-center gap-1">
                            <i class="fas fa-calendar text-slate-500"></i>
                            <strong class="text-slate-700">Fecha:</strong>
                            <span class="text-slate-700">{{ $solicitud->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-3">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-comment-dots text-slate-500 mr-2"></i>
                            <h4 class="font-semibold text-slate-800 text-sm">Motivo</h4>
                        </div>
                        <div class="bg-white border border-slate-200 rounded-lg p-2.5">
                            <p class="text-sm text-slate-700 whitespace-pre-wrap text-center">{{ $solicitud->motivo_solicitud }}</p>
                            <p class="text-xs text-slate-500 mt-2 text-center">
                                <i class="fas fa-user mr-1"></i>{{ $solicitud->usuarioSolicitante->name ?? 'Usuario no encontrado' }}
                            </p>
                        </div>
                    </div>
                </div>

                @if(filled($solicitud->adjunto_informe))
                    <div class="mb-4">
                        <div class="bg-slate-50 border border-slate-200 rounded-lg p-3">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-paperclip text-slate-500 mr-2"></i>
                                <h4 class="font-semibold text-slate-800 text-sm">Adjunto técnico</h4>
                            </div>
                            <div class="bg-white border border-slate-200 rounded-lg p-2.5">
                                <a href="{{ asset('storage/adjuntos_baja/' . $solicitud->adjunto_informe) }}"
                                   target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 hover:text-slate-900">
                                    <i class="fas fa-file-arrow-down text-slate-500"></i>
                                    Ver archivo
                                </a>
                                <p class="text-[11px] text-slate-500 mt-1 break-all">
                                    {{ $solicitud->adjunto_informe }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endif
                <div class="mb-4">
                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-3">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-user-edit text-slate-500 mr-2"></i>
                            <h4 class="font-semibold text-slate-800 text-sm">Firma del solicitante</h4>
                        </div>
                        @if($solicitud->firma_solicitante)
                            <div class="bg-white border border-slate-200 rounded-lg p-3">
                                <p class="text-xs text-slate-600 mb-2 text-center">Registrada al momento de la solicitud</p>
                                <div class="flex justify-center">
                                    <div class="bg-slate-50 border border-slate-200 rounded p-2">
                                        <img src="{{ asset('storage/firmas/' . $solicitud->firma_solicitante) }}" alt="Firma del solicitante" class="max-w-full h-auto max-h-28 mx-auto block">
                                    </div>
                                </div>
                                <p class="text-xs text-slate-500 text-center font-medium mt-2">{{ $solicitud->usuarioSolicitante->name ?? 'Usuario no encontrado' }}</p>
                            </div>
                        @else
                            <div class="bg-slate-100 border border-slate-200 rounded-lg p-3 text-slate-700 text-sm">
                                <i class="fas fa-exclamation-triangle mr-2"></i>No se registró firma del solicitante
                            </div>
                        @endif
                    </div>
                </div>
                @if($solicitud->observaciones_encargado)
                <div class="mb-4">
                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-3">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-clipboard-check text-slate-500 mr-2"></i>
                            <h4 class="font-semibold text-slate-800 text-sm">Observaciones del encargado</h4>
                        </div>
                        <div class="bg-white border border-slate-200 rounded-lg p-3">
                            <p class="text-sm text-slate-700 whitespace-pre-wrap text-center">{{ $solicitud->observaciones_encargado }}</p>
                            @if($solicitud->encargadoRevisor)
                                <p class="text-xs text-slate-500 mt-2 text-center">
                                    <i class="fas fa-user-shield mr-1"></i>{{ $solicitud->encargadoRevisor->name }}
                                    @if($solicitud->fecha_revision) — {{ \Carbon\Carbon::parse($solicitud->fecha_revision)->format('d/m/Y') }} @endif
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
                <div>
                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-3 mb-3">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-user-tie text-slate-500 mr-2"></i>
                            <h4 class="font-semibold text-slate-800 text-sm">Firma del director</h4>
                        </div>
                        @if($solicitud->firma_director)
                            <div class="bg-white border border-slate-200 rounded-lg p-3">
                                <p class="text-xs text-slate-600 mb-2 text-center">Registrada al aprobar dirección</p>
                                <div class="flex justify-center">
                                    <div class="bg-slate-50 border border-slate-200 rounded p-2">
                                        <img src="{{ asset('storage/firmas/' . $solicitud->firma_director) }}" alt="Firma del director" class="max-w-full h-auto max-h-28 mx-auto block">
                                    </div>
                                </div>
                                <p class="text-xs text-slate-500 text-center font-medium mt-2">{{ $solicitud->directorRevisor->name ?? 'Director no encontrado' }}</p>
                            </div>
                        @else
                            <div class="bg-slate-50 border border-slate-200 rounded-lg p-3 text-slate-600 text-sm">
                                <i class="fas fa-info-circle mr-2 text-slate-400"></i>
                                @if(($solicitud->etapa_actual ?? 'director') === 'director' && $solicitud->estado === 'pendiente') Pendiente de dirección @else Sin firma de dirección @endif
                            </div>
                        @endif
                    </div>

                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-3">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-user-shield text-slate-500 mr-2"></i>
                            <h4 class="font-semibold text-slate-800 text-sm">Firma del encargado</h4>
                        </div>
                        @if($solicitud->firma_encargado)
                            <div class="bg-white border border-slate-200 rounded-lg p-3">
                                <p class="text-xs text-slate-600 mb-2 text-center">Registrada al momento del {{ $solicitud->estado === 'hecho' ? 'registro final en inventario' : ($solicitud->estado === 'aprobada' ? 'aprobación' : 'proceso de revisión') }}</p>
                                <div class="flex justify-center">
                                    <div class="bg-slate-50 border border-slate-200 rounded p-2">
                                        <img src="{{ asset('storage/firmas/' . $solicitud->firma_encargado) }}" alt="Firma del encargado" class="max-w-full h-auto max-h-28 mx-auto block">
                                    </div>
                                </div>
                                <p class="text-xs text-slate-500 text-center font-medium mt-2">{{ $solicitud->encargadoRevisor->name ?? 'Encargado no encontrado' }}</p>
                                @if($solicitud->fecha_revision)
                                    <p class="text-xs text-slate-400 mt-1 text-center">Fecha: {{ \Carbon\Carbon::parse($solicitud->fecha_revision)->format('d/m/Y') }}</p>
                                @endif
                            </div>
                        @else
                            <div class="bg-slate-50 border border-slate-200 rounded-lg p-3 text-slate-600 text-sm">
                                <i class="fas fa-info-circle mr-2 text-slate-400"></i>
                                @if($solicitud->estado === 'pendiente') Pendiente de revisión @else No se registró firma del encargado @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="flex shrink-0 justify-end gap-2 border-t border-slate-200 bg-slate-50 px-4 py-3 sm:px-5 rounded-b-2xl">
                <button type="button" onclick="closeFirmasModal({{ $solicitud->id }})" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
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
    function toggleDetalleProducto(filaId, valorId, valor) {
        const fila = document.getElementById(filaId);
        const destino = document.getElementById(valorId);
        if (!fila || !destino) {
            return;
        }
        const texto = (valor || '').trim();
        if (texto === '') {
            fila.classList.add('hidden');
            destino.textContent = '';
            return;
        }
        destino.textContent = texto;
        fila.classList.remove('hidden');
    }

    function abrirModalSolicitarBaja(button) {
        const productoId = button.dataset.productoId;
        const oficinaId = button.dataset.oficinaId;
        const productoNombre = button.dataset.productoNombre || '';
        const productoCategoria = button.dataset.productoCategoria || '';
        const idUnidad = button.dataset.productoIdUnidad || productoId || '';

        document.getElementById('producto_id').value = productoId;
        document.getElementById('oficina_id').value = oficinaId;
        document.getElementById('producto_nombre').textContent = productoNombre;
        document.getElementById('producto_categoria').textContent = productoCategoria;
        document.getElementById('producto_id_unidad').textContent = '#' + idUnidad;

        toggleDetalleProducto('fila_producto_catalogo', 'producto_catalogo', button.dataset.productoCatalogo);
        toggleDetalleProducto('fila_producto_serie', 'producto_serie', button.dataset.productoSerie);

        document.getElementById('motivo_solicitud').value = '';
        document.getElementById('fecha_solicitud').value = new Date().toISOString().split('T')[0];

        const adjuntoInput = document.getElementById('adjunto_informe');
        if (adjuntoInput) {
            adjuntoInput.value = '';
        }

        const modal = document.getElementById('modalSolicitarBaja');
        const modalContent = document.getElementById('modalContent');

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        setTimeout(() => {
            modalContent.style.transform = 'scale(1)';
            modalContent.style.opacity = '1';
        }, 10);
    }

    function cerrarModalSolicitarBaja() {
        const modal = document.getElementById('modalSolicitarBaja');
        const modalContent = document.getElementById('modalContent');
        
        // Animar salida
        modalContent.style.transform = 'scale(0.95)';
        modalContent.style.opacity = '0';
        
        setTimeout(() => {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }, 300);
    }

    // Cerrar modal al hacer clic fuera (backdrop)
    document.getElementById('modalSolicitarBaja')?.addEventListener('click', function(event) {
        if (event.target === this) {
            cerrarModalSolicitarBaja();
        }
    });

    // Cerrar modal con tecla Escape
    document.addEventListener('keydown', function(e) {
        if (e.key !== 'Escape') {
            return;
        }
        const lightbox = document.getElementById('producto-imagen-lightbox');
        if (lightbox && !lightbox.classList.contains('hidden')) {
            return;
        }
        cerrarModalSolicitarBaja();
    });
    

    // Funciones para manejar modales de firmas
    function openFirmasModal(solicitudId) {
        const modal = document.getElementById('firmasModal' + solicitudId);
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeFirmasModal(solicitudId) {
        const modal = document.getElementById('firmasModal' + solicitudId);
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    // Cerrar modales al hacer clic fuera de ellos
    document.addEventListener('click', function(event) {
        if (event.target.classList.contains('fixed') && event.target.classList.contains('inset-0')) {
            event.target.classList.add('hidden');
            event.target.classList.remove('flex');
        }
    });
</script>
@endsection