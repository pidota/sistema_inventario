@extends('layouts.funcionario')

@section('title', 'Dar de Baja Productos')

@section('content')
@php
    $enHistorial = request()->query('tab') === 'historial';
    $clasesTabSolicitar = ! $enHistorial
        ? 'bg-red-600 text-white shadow-sm ring-1 ring-red-200 hover:bg-red-600 hover:text-white'
        : 'bg-white text-gray-700 ring-1 ring-slate-200 hover:bg-white hover:text-gray-700';
    $clasesTabHistorial = $enHistorial
        ? 'bg-indigo-600 text-white shadow-sm ring-1 ring-indigo-300 hover:bg-indigo-600 hover:text-white'
        : 'bg-white text-gray-700 ring-1 ring-slate-200 hover:bg-white hover:text-gray-700';
@endphp
<div class="space-y-3 py-2 sm:py-3">
    <div class="flex flex-wrap items-center gap-1.5 rounded-xl border border-gray-200 bg-white p-1.5 shadow-sm">
        <a href="{{ route('funcionario.productos.dar-de-baja') }}"
           class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs sm:text-sm font-semibold no-underline {{ $clasesTabSolicitar }}">
            <i class="fas fa-box-open" aria-hidden="true"></i>
            <span>Solicitar baja</span>
        </a>
        <a href="{{ route('funcionario.productos.dar-de-baja', ['tab' => 'historial']) }}"
           class="inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs sm:text-sm font-semibold no-underline {{ $clasesTabHistorial }}">
            <i class="fas fa-history" aria-hidden="true"></i>
            <span>Mi historial</span>
        </a>
    </div>

    @if(! $enHistorial)
    <!-- Productos Asignados -->
    <div class="bg-white rounded-xl shadow-xl border border-gray-200 mb-0 overflow-hidden">
        <div class="bg-white border-b border-gray-200 px-3 py-2.5 sm:px-4 sm:py-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 shrink-0 bg-gradient-to-br from-blue-100 to-indigo-100 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h5 class="text-lg font-bold text-gray-900">Productos Asignados</h5>
                        <p class="text-gray-600 text-xs sm:text-sm">Selecciona un producto para dar de baja</p>
                    </div>
                </div>
                <div class="bg-blue-50 px-2.5 py-1 rounded-lg shrink-0">
                    <span class="text-xs sm:text-sm font-semibold text-blue-800">{{ $productosAsignados->count() }} productos disponibles</span>
                </div>
            </div>
        </div>
        
        @if($productosAsignados->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-white border-b border-gray-200">
                        <tr>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <svg class="w-3.5 h-3.5 text-gray-500 mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                    Producto
                                </div>
                            </th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <svg class="w-3.5 h-3.5 text-gray-500 mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                    </svg>
                                    Categoría
                                </div>
                            </th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <svg class="w-3.5 h-3.5 text-gray-500 mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"></path>
                                    </svg>
                                    Oficina / Depto.
                                </div>
                            </th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <svg class="w-3.5 h-3.5 text-gray-500 mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                    </svg>
                                    Cantidad
                                </div>
                            </th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <svg class="w-3.5 h-3.5 text-gray-500 mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                                    </svg>
                                    Código / ID
                                </div>
                            </th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <svg class="w-3.5 h-3.5 text-gray-500 mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Asignado el
                                </div>
                            </th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <svg class="w-3.5 h-3.5 text-gray-500 mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    Acciones
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($productosAsignados as $asignacion)
                            <tr class="hover:bg-gradient-to-r hover:from-red-50 hover:to-orange-50 transition-all duration-300 border-b border-gray-100">
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3">
                                    <div class="flex items-center">
                                        @php
                                            $imagenUrl = $asignacion->producto->imagenUrl();
                                        @endphp
                                        @if($imagenUrl)
                                            <img src="{{ $imagenUrl }}"
                                                 alt="Foto de {{ $asignacion->producto->nombre }}"
                                                 class="w-8 h-8 sm:w-9 sm:h-9 shrink-0 rounded-lg border border-gray-200 object-cover mr-2.5 sm:mr-3 bg-gray-50">
                                        @else
                                            <div class="w-8 h-8 sm:w-9 sm:h-9 shrink-0 bg-gradient-to-br from-blue-100 to-indigo-100 rounded-lg flex items-center justify-center mr-2.5 sm:mr-3">
                                                <svg class="w-4 h-4 sm:w-[1.125rem] sm:h-[1.125rem] text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                                </svg>
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <div class="font-bold text-gray-900 text-sm sm:text-base truncate">{{ $asignacion->producto->nombre }}</div>
                                            @if($marcaVisible = $asignacion->producto->marcaParaMostrar())
                                                <div class="text-xs text-gray-500 font-medium truncate">{{ $marcaVisible }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-gradient-to-r from-purple-100 to-indigo-100 text-purple-800 border border-purple-200">
                                        {{ $asignacion->producto->categoria->nombre ?? 'Sin categoría' }}
                                    </span>
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3">
                                    <div class="text-sm font-medium text-gray-900">{{ $asignacion->oficina->nombre ?? 'Sin oficina' }}</div>
                                    <div class="text-xs text-gray-500">{{ $asignacion->oficina->departamento->nombre ?? 'Sin departamento' }}</div>
                                    @if($asignacion->asignadoPor)
                                        <div class="text-[11px] text-gray-400 mt-1">Asignado por: {{ $asignacion->asignadoPor->name }}</div>
                                    @endif
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-gradient-to-r from-blue-100 to-cyan-100 text-blue-800 border border-blue-200">
                                        {{ $asignacion->cantidad_asignada }}
                                    </span>
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3">
                                    <div class="space-y-1">
                                        <div>
                                            <span class="block text-[10px] font-semibold uppercase tracking-wide text-gray-500">ID unidad</span>
                                            <code class="inline-flex rounded-md bg-slate-900 px-1.5 py-0.5 text-xs font-mono font-semibold text-white">#{{ $asignacion->producto->identificadorUnicoUnidad() }}</code>
                                        </div>
                                        @if($asignacion->producto->codigo_barras)
                                            <div>
                                                <span class="block text-[10px] font-semibold uppercase tracking-wide text-gray-500">Catálogo</span>
                                                <code class="text-xs text-gray-700 bg-gray-100 px-2 py-0.5 rounded-md font-mono border border-gray-200">{{ $asignacion->producto->codigo_barras }}</code>
                                            </div>
                                        @endif
                                        @php
                                            $seriePublicaFila = filled($asignacion->producto->numero_serie)
                                                ? trim((string) $asignacion->producto->numero_serie)
                                                : 'S/N';
                                        @endphp
                                        @if($seriePublicaFila !== 'S/N')
                                            <div>
                                                <span class="block text-[10px] font-semibold uppercase tracking-wide text-gray-500">Serie</span>
                                                <code class="text-xs text-gray-700 bg-gray-100 px-2 py-0.5 rounded-md font-mono border border-gray-200">{{ $seriePublicaFila }}</code>
                                            </div>
                                        @else
                                            <div>
                                                <span class="block text-[10px] font-semibold uppercase tracking-wide text-gray-500">Serie</span>
                                                <span class="text-gray-400 text-xs">S/N</span>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3">
                                    <span class="text-gray-600 font-medium text-xs sm:text-sm">{{ $asignacion->fecha_asignacion ? $asignacion->fecha_asignacion->format('d/m/Y') : '-' }}</span>
                                </td>
                                <td class="px-3 py-2.5 sm:px-4 sm:py-3">
                                    <button type="button" 
                                            class="inline-flex items-center px-3 py-1.5 sm:px-4 sm:py-2 border border-transparent text-xs sm:text-sm font-bold rounded-lg text-white bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 focus:outline-none focus:ring-2 focus:ring-red-300 transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5" 
                                            onclick="abrirModalBaja({{ $asignacion->producto_id }}, {{ $asignacion->oficina_id }}, '{{ $asignacion->producto->nombre }}', '{{ $asignacion->producto->categoria->nombre ?? 'Sin categoría' }}')">
                                        <svg class="w-4 h-4 mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                        Dar de Baja
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-10 sm:py-12">
                <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                </div>
                <h5 class="text-xl font-bold text-gray-900 mb-2">No tienes productos asignados</h5>
                <p class="text-gray-600 text-sm sm:text-base max-w-md mx-auto mb-5">No se encontraron productos disponibles para dar de baja en este momento.</p>
                <a href="{{ route('funcionario.dashboard') }}" class="inline-flex items-center px-4 py-2 sm:px-5 sm:py-2.5 text-sm bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold rounded-lg hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                    <svg class="w-4 h-4 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Volver al Dashboard
                </a>
            </div>
        @endif
    </div>
    @endif

    <!-- Historial de Solicitudes de Baja (solo del usuario en sesión; ver InventarioController::darDeBajaProductos) -->
    @if($enHistorial)
    <div class="bg-white rounded-xl shadow-xl border border-gray-200 mb-0 overflow-hidden">
        <div class="bg-white border-b border-gray-200 px-3 py-2.5 sm:px-4 sm:py-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 shrink-0 bg-gradient-to-br from-purple-100 to-indigo-100 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h5 class="text-lg font-bold text-gray-900">Historial de Solicitudes de Baja</h5>
                        <p class="text-gray-600 text-xs sm:text-sm">Trazabilidad de tus solicitudes de baja</p>
                    </div>
                </div>
                <div class="bg-purple-50 px-2.5 py-1 rounded-lg shrink-0">
                    <span class="text-xs sm:text-sm font-semibold text-purple-800">{{ $solicitudesHistorial->count() }} solicitud{{ $solicitudesHistorial->count() != 1 ? 'es' : '' }}</span>
                </div>
            </div>
        </div>
        
        @if($solicitudesHistorial->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-white border-b border-gray-200">
                        <tr>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <svg class="w-3.5 h-3.5 text-gray-500 mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                    Producto
                                </div>
                            </th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <svg class="w-3.5 h-3.5 text-gray-500 mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Fecha Solicitud
                                </div>
                            </th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <svg class="w-3.5 h-3.5 text-gray-500 mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    Motivo
                                </div>
                            </th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center justify-center">
                                    <svg class="w-3.5 h-3.5 text-gray-500 mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Estado
                                </div>
                            </th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center justify-center">
                                    <svg class="w-3.5 h-3.5 text-gray-500 mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    Revisado Por
                                </div>
                            </th>
                            <th class="px-3 py-2.5 sm:px-4 sm:py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center justify-center">
                                    <svg class="w-3.5 h-3.5 text-gray-500 mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    Acciones
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($solicitudesHistorial as $solicitud)
                        <tr class="hover:bg-gradient-to-r hover:from-purple-50 hover:to-indigo-50 transition-all duration-300 border-b border-gray-100">
                            <td class="px-3 py-2.5 sm:px-4 sm:py-3">
                                <div class="min-w-0">
                                    <div class="font-bold text-gray-900 text-sm sm:text-base truncate">{{ $solicitud->producto->nombre }}</div>
                                    <div class="text-xs text-gray-500 font-medium truncate">{{ $solicitud->producto->categoria->nombre ?? 'Sin categoría' }}</div>
                                </div>
                            </td>
                            <td class="px-3 py-2.5 sm:px-4 sm:py-3">
                                <div class="text-sm text-gray-900 font-medium">{{ $solicitud->created_at->format('d/m/Y H:i') }}</div>
                                @if($solicitud->estado === 'pendiente' && isset($solicitud->tiempo_pendiente))
                                    <div class="text-sm text-yellow-600 mt-1">
                                        <i class="fas fa-clock text-sm"></i> {{ $solicitud->tiempo_pendiente }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-3 py-2.5 sm:px-4 sm:py-3">
                                <div class="text-sm text-gray-900 truncate max-w-xs" title="{{ $solicitud->motivo_solicitud }}">
                                    {{ Str::limit($solicitud->motivo_solicitud, 40) }}
                                </div>
                            </td>
                            <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-center">
                                @if($solicitud->estado === 'pendiente')
                                    @if(($solicitud->etapa_actual ?? 'director') === 'inventario')
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-200">
                                            <i class="fas fa-hourglass-half mr-1 text-xs"></i>Pendiente inventario
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800 border border-yellow-200">
                                            <i class="fas fa-clock mr-1 text-xs"></i>Pendiente dirección
                                        </span>
                                    @endif
                                @elseif($solicitud->estado === 'aprobada')
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 border border-green-200">
                                        <i class="fas fa-check mr-1 text-xs"></i>Aprobada
                                    </span>
                                @elseif($solicitud->estado === 'hecho')
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800 border border-indigo-200">
                                        <i class="fas fa-check-double mr-1 text-xs"></i>Hecho
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800 border border-red-200">
                                        <i class="fas fa-times mr-1 text-xs"></i>Rechazada
                                    </span>
                                @endif
                            </td>
                            <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-center">
                                @if($solicitud->encargadoRevisor)
                                    <div class="text-sm text-gray-900 font-medium">{{ $solicitud->encargadoRevisor->name }}</div>
                                    @if($solicitud->fecha_revision)
                                        <div class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($solicitud->fecha_revision)->format('d/m/Y') }}</div>
                                    @endif
                                @elseif($solicitud->directorRevisor)
                                    <div class="text-sm text-gray-900 font-medium">{{ $solicitud->directorRevisor->name }}</div>
                                    @if($solicitud->fecha_revision_director)
                                        <div class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($solicitud->fecha_revision_director)->format('d/m/Y') }}</div>
                                    @endif
                                @else
                                    <span class="text-sm text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-3 py-2.5 sm:px-4 sm:py-3 text-center">
                                <button type="button" 
                                        class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-2.5 py-1.5 rounded-lg text-xs font-bold transition-all duration-300 shadow-md hover:shadow-lg" 
                                        onclick="openFirmasModal({{ $solicitud->id }})"
                                        title="Ver firmas">
                                    <i class="fas fa-signature mr-1.5 text-xs"></i>Ver Firmas
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-6">
                <div class="w-12 h-12 sm:w-14 sm:h-14 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-6 h-6 sm:w-7 sm:h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h5 class="text-lg font-bold text-gray-900 mb-2">No hay historial</h5>
                <p class="text-gray-600 text-sm">Aún no has realizado solicitudes de baja</p>
            </div>
        @endif
    </div>
    @endif
</div>

<!-- Modal para Dar de Baja -->
        <div id="modalDarBaja" class="fixed inset-0 z-50 hidden overflow-y-auto">
            <div id="modalDarBajaInner" class="flex min-h-full items-center justify-center bg-black bg-opacity-60 p-2 sm:p-4 backdrop-blur-sm">
                <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full transform transition-all duration-300 scale-95 opacity-0" id="modalContent">
            <div class="px-4 py-3 sm:px-5 sm:py-4 border-b border-gray-200 bg-white">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 sm:w-10 sm:h-10 shrink-0 bg-gradient-to-br from-red-100 to-red-200 rounded-xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 18.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-lg font-bold text-gray-900">Confirmar Baja de Producto</h3>
                        <p class="text-gray-600 text-xs sm:text-sm">Esta acción no se puede deshacer</p>
                    </div>
                </div>
            </div>
            
            <form action="{{ route('funcionario.productos.procesar-dar-de-baja') }}" method="POST">
                @csrf
                <div class="px-4 py-3 sm:px-5 sm:py-4">
                    <input type="hidden" id="producto_id" name="producto_id" value="">
                    <input type="hidden" id="oficina_id" name="oficina_id" value="">
                    
                    <!-- Layout en dos columnas -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                        <!-- Columna Izquierda: Información y Formulario -->
                        <div class="space-y-3">
                            <!-- Advertencia -->
                            <div class="bg-gradient-to-r from-yellow-50 to-orange-50 border-l-4 border-yellow-500 rounded-lg p-3">
                                <div class="flex items-center mb-1.5">
                                    <svg class="w-5 h-5 text-yellow-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 18.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                    </svg>
                                    <h4 class="font-bold text-yellow-900">⚠️ Información Importante</h4>
                                </div>
                                <p class="text-yellow-800 text-sm">
                                    Esta solicitud será revisada primero por el director del departamento y luego por el encargado de inventario.
                                </p>
                            </div>
                            
                            <!-- Información del Producto -->
                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-l-4 border-blue-500 rounded-lg p-3">
                                <div class="flex items-center mb-1.5">
                                    <svg class="w-5 h-5 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <h4 class="font-bold text-blue-900">Información del Producto</h4>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-blue-800 text-sm"><strong>Producto:</strong> <span id="producto_nombre" class="font-bold"></span></p>
                                    <p class="text-blue-800 text-sm"><strong>Categoría:</strong> <span id="producto_categoria" class="font-bold"></span></p>
                                </div>
                            </div>
                            
                            <!-- Formulario -->
                            <div class="space-y-3">
                                <div>
                                    <label for="motivo" class="block text-xs sm:text-sm font-bold text-gray-700 mb-1">
                                        Motivo de la Baja <span class="text-red-500">*</span>
                                    </label>
                                    <textarea id="motivo" name="motivo" rows="3" 
                                              class="w-full px-2.5 py-1.5 text-sm border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-300 focus:border-red-500 transition-all duration-300"
                                              placeholder="Describe el motivo de la baja..." required></textarea>
                                </div>
                                
                                <div>
                                    <label for="fecha_baja" class="block text-xs sm:text-sm font-bold text-gray-700 mb-1">
                                        Fecha de la Baja <span class="text-red-500">*</span>
                                    </label>
                                    <input type="date" id="fecha_baja" name="fecha_baja" 
                                           class="w-full px-2.5 py-1.5 text-sm border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-300 focus:border-red-500 transition-all duration-300"
                                           value="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Columna Derecha: Firma Digital -->
                        <div class="space-y-3">
                            <div class="bg-gradient-to-r from-purple-50 to-indigo-50 border-l-4 border-purple-500 rounded-lg p-3">
                                <div class="flex items-center mb-2">
                                    <svg class="w-5 h-5 text-purple-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                    </svg>
                                    <h4 class="font-bold text-purple-900">Firma Digital</h4>
                                </div>
                                
                                @if(Auth::user()->firma)
                                    <div class="bg-white border border-gray-300 rounded-lg p-3">
                                        <div class="text-center">
                                            <p class="text-xs font-medium text-gray-600 mb-2">Tu firma registrada:</p>
                                            <div class="bg-gray-50 border border-gray-200 rounded p-2 inline-block">
                                                <img src="{{ asset('storage/firmas/' . Auth::user()->firma) }}" 
                                                     alt="Firma Digital" 
                                                     class="max-w-full h-auto max-h-20 mx-auto">
                                            </div>
                                            <p class="text-xs text-gray-500 mt-1">
                                                Esta firma autorizará la solicitud
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <p class="text-green-800 text-xs font-medium">
                                                <strong>Firma verificada:</strong> Lista para autorizar la solicitud.
                                            </p>
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-red-50 border border-red-200 rounded-lg p-3">
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 18.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                            </svg>
                                            <div>
                                                <p class="text-red-800 text-xs font-bold">❌ Sin firma digital</p>
                                                <p class="text-red-700 text-xs mt-1">
                                                    No puedes dar de baja productos sin una firma digital registrada.
                                                </p>
                                                <p class="text-red-600 text-xs mt-1 font-medium">
                                                    Sube tu firma en Mi Perfil.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="px-4 py-3 sm:px-5 bg-white border-t border-gray-200 flex flex-wrap justify-end gap-2">
                    <button type="button" onclick="cerrarModalBaja()" 
                            class="px-3 py-1.5 text-xs sm:text-sm font-bold text-gray-700 bg-white border-2 border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-300 transition-all duration-300">
                        Cancelar
                    </button>
                    @if(Auth::user()->firma)
                        <button type="submit" 
                                class="px-3 py-1.5 text-xs sm:text-sm font-bold text-white bg-gradient-to-r from-red-600 to-red-700 border border-transparent rounded-lg hover:from-red-700 hover:to-red-800 focus:outline-none focus:ring-2 focus:ring-red-300 transition-all duration-300">
                            <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Confirmar Baja
                        </button>
                    @else
                        <button type="button" 
                                class="px-3 py-1.5 text-xs sm:text-sm font-bold text-gray-500 bg-gray-300 border border-transparent rounded-lg cursor-not-allowed opacity-50" 
                                disabled>
                            <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 18.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                            Sin Firma Digital
                        </button>
                    @endif
                </div>
            </form>
                </div>
            </div>
        </div>

<script>
function abrirModalBaja(productoId, oficinaId, productoNombre, productoCategoria) {
    // Llenar los datos del producto
    document.getElementById('producto_id').value = productoId;
    document.getElementById('oficina_id').value = oficinaId;
    document.getElementById('producto_nombre').textContent = productoNombre;
    document.getElementById('producto_categoria').textContent = productoCategoria;
    
    // Limpiar el formulario
    document.getElementById('motivo').value = '';
    document.getElementById('fecha_baja').value = new Date().toISOString().split('T')[0];
    
    // Mostrar el modal con animación
    const modal = document.getElementById('modalDarBaja');
    const modalContent = document.getElementById('modalContent');
    
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    
    // Animar entrada
    setTimeout(() => {
        modalContent.style.transform = 'scale(1)';
        modalContent.style.opacity = '1';
    }, 10);
}

function cerrarModalBaja() {
    const modal = document.getElementById('modalDarBaja');
    const modalContent = document.getElementById('modalContent');
    
    // Animar salida
    modalContent.style.transform = 'scale(0.95)';
    modalContent.style.opacity = '0';
    
    setTimeout(() => {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }, 300);
}

// Cerrar modal al hacer clic fuera (fondo: contenedor interno, no el panel)
document.getElementById('modalDarBaja').addEventListener('click', function (e) {
    if (e.target.id === 'modalDarBajaInner' || e.target === this) {
        cerrarModalBaja();
    }
});

// Cerrar modal con tecla Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        cerrarModalBaja();
    }
});

// Animación de entrada para las filas de la tabla
document.addEventListener('DOMContentLoaded', function() {
    const rows = document.querySelectorAll('tbody tr');
    rows.forEach((row, index) => {
        row.style.opacity = '0';
        row.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            row.style.transition = 'all 0.5s ease';
            row.style.opacity = '1';
            row.style.transform = 'translateY(0)';
        }, index * 100);
    });
    });
</script>

<!-- Modales para ver firmas del historial (estilo alineado al dashboard inventario) -->
@foreach($solicitudesHistorial as $solicitud)
    <div id="firmasModal{{ $solicitud->id }}" class="fixed inset-0 z-50 hidden items-center justify-center p-3 sm:p-4 bg-slate-900/50 overflow-y-auto">
        <div class="relative w-full max-w-xl mx-auto my-auto flex flex-col max-h-[min(88vh,40rem)] rounded-2xl border border-slate-200 bg-white shadow-sm">
            <!-- Cabecera -->
            <div class="flex-shrink-0 px-3 py-2.5 sm:px-4 border-b border-slate-200 flex items-start justify-between gap-2">
                <div class="min-w-0">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-100 text-[10px] font-semibold text-slate-600 uppercase tracking-wide">
                        <i class="fas fa-signature mr-1 text-slate-500 text-[9px]"></i>
                        Solicitud
                    </span>
                    <h3 class="mt-1 text-sm sm:text-base font-semibold text-slate-900 leading-tight">Firmas de la solicitud</h3>
                    <p class="mt-0.5 text-[11px] text-slate-500 leading-snug truncate" title="{{ $solicitud->producto->nombre }}">{{ $solicitud->producto->nombre }}</p>
                </div>
                <button type="button" onclick="closeFirmasModal({{ $solicitud->id }})" class="shrink-0 p-1.5 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition-colors" aria-label="Cerrar">
                    <i class="fas fa-times text-sm"></i>
                </button>
            </div>

            <!-- Resumen compacto -->
            <div class="flex-shrink-0 px-3 py-2 sm:px-4 border-b border-slate-100 bg-slate-50/80">
                <dl class="grid grid-cols-2 gap-x-3 gap-y-1 text-[11px] sm:text-xs">
                    <div class="min-w-0">
                        <dt class="text-[10px] uppercase tracking-wide text-slate-500">Solicitud</dt>
                        <dd class="font-medium text-slate-800 tabular-nums">{{ $solicitud->created_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div class="min-w-0 text-right">
                        <dt class="text-[10px] uppercase tracking-wide text-slate-500">Solicitante</dt>
                        <dd class="font-medium text-slate-800 truncate" title="{{ $solicitud->usuarioSolicitante->name ?? '—' }}">{{ $solicitud->usuarioSolicitante->name ?? '—' }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Cuerpo -->
            <div class="px-3 py-3 sm:px-4 sm:py-3 overflow-y-auto flex-1 space-y-3">
                <!-- Motivo -->
                <div class="rounded-xl border border-slate-200 overflow-hidden">
                    <div class="px-2.5 py-1.5 border-b border-slate-100 bg-white flex items-center gap-1.5">
                        <i class="fas fa-comment-dots text-slate-400 text-[10px]"></i>
                        <span class="text-xs font-semibold text-slate-900">Motivo</span>
                    </div>
                    <div class="px-2.5 py-2 bg-slate-50/50">
                        <p class="text-xs text-slate-700 whitespace-pre-wrap leading-relaxed">{{ $solicitud->motivo_solicitud }}</p>
                    </div>
                </div>

                @if($solicitud->observaciones_encargado)
                <div class="rounded-xl border border-slate-200 overflow-hidden">
                    <div class="px-2.5 py-1.5 border-b border-slate-100 bg-white flex items-center gap-1.5">
                        <i class="fas fa-clipboard-check text-slate-400 text-[10px]"></i>
                        <span class="text-xs font-semibold text-slate-900">Observaciones del encargado</span>
                    </div>
                    <div class="px-2.5 py-2 bg-slate-50/50">
                        <p class="text-xs text-slate-700 whitespace-pre-wrap leading-relaxed">{{ $solicitud->observaciones_encargado }}</p>
                        @if($solicitud->encargadoRevisor)
                            <p class="mt-1.5 text-[10px] text-slate-500">
                                <i class="fas fa-user-shield mr-1"></i>{{ $solicitud->encargadoRevisor->name }}
                                @if($solicitud->fecha_revision)
                                    <span class="text-slate-400">·</span> {{ \Carbon\Carbon::parse($solicitud->fecha_revision)->format('d/m/Y') }}
                                @endif
                            </p>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Firmas en dos columnas en pantallas medianas -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 sm:gap-3">
                    <div class="rounded-xl border border-slate-200 overflow-hidden flex flex-col min-h-0">
                        <div class="px-2.5 py-1.5 border-b border-slate-100 flex items-center justify-between gap-1">
                            <span class="text-xs font-semibold text-slate-900 flex items-center gap-1">
                                <i class="fas fa-user-edit text-slate-400 text-[10px]"></i>
                                Solicitante
                            </span>
                        </div>
                        <div class="p-2 flex-1 flex flex-col bg-slate-50/30">
                            @if($solicitud->firma_solicitante)
                                <p class="text-[10px] text-slate-500 mb-1.5">Al momento de la solicitud</p>
                                <div class="rounded-lg border border-slate-200 bg-white p-1.5 flex justify-center items-center min-h-[4.5rem]">
                                    <img src="{{ asset('storage/firmas/' . $solicitud->firma_solicitante) }}"
                                         alt="Firma del solicitante"
                                         class="max-w-full h-auto max-h-24 object-contain">
                                </div>
                                <p class="mt-1.5 text-[10px] font-medium text-slate-600 truncate text-center">{{ $solicitud->usuarioSolicitante->name ?? '—' }}</p>
                            @else
                                <div class="rounded-lg border border-amber-200 bg-amber-50 px-2 py-2 text-[11px] text-amber-800 flex items-start gap-1.5">
                                    <i class="fas fa-exclamation-triangle mt-0.5 text-amber-600 text-[10px] shrink-0"></i>
                                    <span>Sin firma registrada</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-200 overflow-hidden flex flex-col min-h-0">
                        <div class="px-2.5 py-1.5 border-b border-slate-100 flex items-center justify-between gap-1">
                            <span class="text-xs font-semibold text-slate-900 flex items-center gap-1">
                                <i class="fas fa-user-tie text-slate-400 text-[10px]"></i>
                                Director
                            </span>
                        </div>
                        <div class="p-2 flex-1 flex flex-col bg-slate-50/30">
                            @if($solicitud->firma_director)
                                <p class="text-[10px] text-slate-500 mb-1.5">Aprobación dirección</p>
                                <div class="rounded-lg border border-slate-200 bg-white p-1.5 flex justify-center items-center min-h-[4.5rem]">
                                    <img src="{{ asset('storage/firmas/' . $solicitud->firma_director) }}"
                                         alt="Firma del director"
                                         class="max-w-full h-auto max-h-24 object-contain">
                                </div>
                                <p class="mt-1.5 text-[10px] font-medium text-slate-600 truncate text-center">{{ $solicitud->directorRevisor->name ?? '—' }}</p>
                            @else
                                <div class="rounded-lg border border-slate-200 bg-slate-50 px-2 py-2 text-[11px] text-slate-600 flex items-start gap-1.5">
                                    <i class="fas fa-info-circle mt-0.5 text-slate-400 text-[10px] shrink-0"></i>
                                    <span>
                                        @if(($solicitud->etapa_actual ?? 'director') === 'director' && $solicitud->estado === 'pendiente')
                                            Pendiente de dirección
                                        @else
                                            Sin firma de dirección
                                        @endif
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-200 overflow-hidden flex flex-col min-h-0">
                        <div class="px-2.5 py-1.5 border-b border-slate-100 flex items-center justify-between gap-1">
                            <span class="text-xs font-semibold text-slate-900 flex items-center gap-1">
                                <i class="fas fa-user-shield text-slate-400 text-[10px]"></i>
                                Encargado
                            </span>
                        </div>
                        <div class="p-2 flex-1 flex flex-col bg-slate-50/30">
                            @if($solicitud->firma_encargado)
                                <p class="text-[10px] text-slate-500 mb-1.5">{{ $solicitud->estado === 'hecho' ? 'Registro final' : ($solicitud->estado === 'aprobada' ? 'Aprobación' : 'Revisión') }}</p>
                                <div class="rounded-lg border border-slate-200 bg-white p-1.5 flex justify-center items-center min-h-[4.5rem]">
                                    <img src="{{ asset('storage/firmas/' . $solicitud->firma_encargado) }}"
                                         alt="Firma del encargado"
                                         class="max-w-full h-auto max-h-24 object-contain">
                                </div>
                                <p class="mt-1.5 text-[10px] font-medium text-slate-600 truncate text-center">{{ $solicitud->encargadoRevisor->name ?? '—' }}</p>
                                @if($solicitud->fecha_revision)
                                    <p class="text-[10px] text-slate-400 text-center tabular-nums">{{ \Carbon\Carbon::parse($solicitud->fecha_revision)->format('d/m/Y') }}</p>
                                @endif
                            @else
                                <div class="rounded-lg border border-slate-200 bg-slate-50 px-2 py-2 text-[11px] text-slate-600 flex items-start gap-1.5">
                                    <i class="fas fa-info-circle mt-0.5 text-slate-400 text-[10px] shrink-0"></i>
                                    <span>
                                        @if($solicitud->estado === 'pendiente')
                                            Pendiente de revisión
                                        @else
                                            Sin firma del encargado
                                        @endif
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pie -->
            <div class="flex-shrink-0 px-3 py-2 sm:px-4 border-t border-slate-200 bg-white flex justify-end">
                <button type="button" onclick="closeFirmasModal({{ $solicitud->id }})"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-900 px-3 py-1.5 text-xs font-medium text-white hover:bg-slate-800 transition-colors">
                    <i class="fas fa-times text-[10px]"></i>
                    Cerrar
                </button>
            </div>
        </div>
    </div>
@endforeach

<script>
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
