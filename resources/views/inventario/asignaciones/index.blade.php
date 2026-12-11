@extends('layouts.inventario')

@section('title', 'Asignaciones de Productos')
@section('page-title', 'Asignaciones de Productos')
@section('page-description', 'Gestiona todas las asignaciones del sistema')

@push('styles')
<style>
    /* Estilos para tabla compacta */
    table.text-sm {
        table-layout: fixed !important;
        width: 100% !important;
    }
    
    table.text-sm tbody tr {
        line-height: 1.3 !important;
    }
    
    table.text-sm td {
        vertical-align: middle !important;
    }
    
    /* Todas las columnas con el mismo ancho (9 columnas = ~11.11% cada una) */
    table.text-sm th,
    table.text-sm td {
        width: 11.11% !important;
        min-width: 0 !important;
    }
    
    /* Columnas más pequeñas (Cantidad, Observaciones, Acciones) un poco más estrechas */
    table.text-sm th:nth-child(4),
    table.text-sm td:nth-child(4) {
        width: 6% !important;
    }
    
    table.text-sm th:nth-child(9),
    table.text-sm td:nth-child(9) {
        width: 8% !important;
    }
    
    /* Redistribuir el espacio sobrante entre las otras columnas */
    table.text-sm th:nth-child(1),
    table.text-sm td:nth-child(1),
    table.text-sm th:nth-child(2),
    table.text-sm td:nth-child(2),
    table.text-sm th:nth-child(3),
    table.text-sm td:nth-child(3) {
        width: 12% !important;
    }
    
    table.text-sm th:nth-child(5),
    table.text-sm td:nth-child(5),
    table.text-sm th:nth-child(6),
    table.text-sm td:nth-child(6),
    table.text-sm th:nth-child(7),
    table.text-sm td:nth-child(7),
    table.text-sm th:nth-child(8),
    table.text-sm td:nth-child(8) {
        width: 11% !important;
    }
    
    /* Evitar que el texto se desborde */
    table.text-sm td {
        word-break: break-word !important;
        overflow-wrap: break-word !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
    }
    
    /* Permitir que algunas celdas muestren contenido completo */
    table.text-sm td > div,
    table.text-sm td > span {
        max-width: 100% !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
    }
    
    /* Badges más compactos */
    table.text-sm .inline-flex {
        line-height: 1.2 !important;
    }
    
    /* Botones más compactos */
    table.text-sm button {
        min-width: auto !important;
    }
</style>
@endpush

@section('content')
    <!-- Header Profesional -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl shadow-xl p-8 mb-8 text-white">
        <div class="text-center">
            <!-- Título Principal -->
            <div class="flex items-center justify-center mb-4">
                <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mr-4">
                    <i class="fas fa-user-check text-3xl text-white"></i>
                </div>
                <h1 class="text-4xl font-bold text-white">Asignaciones de Productos</h1>
            </div>

            <!-- Subtítulo -->
            <div class="flex items-center justify-center mb-6">
                <i class="fas fa-list mr-2 text-blue-200"></i>
                <p class="text-lg text-blue-100">Todas las asignaciones realizadas en el sistema</p>
            </div>

            <!-- Botones de Navegación -->
            <div class="flex justify-center gap-3">
                <button onclick="history.back()" 
                   class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white font-medium py-3 px-6 rounded-xl transition-all duration-200 flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>Volver
                </button>
                <a href="{{ route('inventario.asignaciones.asignar') }}" 
                   class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-medium py-3 px-6 rounded-xl transition-all duration-200 flex items-center shadow-lg hover:shadow-xl">
                    <i class="fas fa-plus mr-2"></i>Asignar Producto
                </a>
            </div>
        </div>
    </div>

    <!-- Estadísticas de Asignaciones -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-4 mb-6">
        <div class="flex items-center mb-4">
            <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center mr-2">
                <i class="fas fa-chart-bar text-white text-sm"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900">Estadísticas de Asignaciones</h3>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <!-- Total Asignaciones -->
            <div class="bg-gradient-to-br from-blue-100 to-blue-200 rounded-lg p-4 text-center border border-blue-300">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg flex items-center justify-center mx-auto mb-2">
                    <i class="fas fa-list text-white text-base"></i>
                </div>
                <div class="text-xl font-bold text-blue-800 mb-1">{{ $asignaciones->total() }}</div>
                <div class="text-xs text-blue-700 font-medium">Total Asignaciones</div>
            </div>

            <!-- Activas -->
            <div class="bg-gradient-to-br from-green-100 to-green-200 rounded-lg p-4 text-center border border-green-300">
                <div class="w-10 h-10 bg-gradient-to-br from-green-600 to-green-700 rounded-lg flex items-center justify-center mx-auto mb-2">
                    <i class="fas fa-check-circle text-white text-base"></i>
                </div>
                <div class="text-xl font-bold text-green-800 mb-1">{{ $asignaciones->where('estado', 'activa')->count() }}</div>
                <div class="text-xs text-green-700 font-medium">Activas</div>
            </div>

            <!-- Para Revisión -->
            <div class="bg-gradient-to-br from-yellow-100 to-yellow-200 rounded-lg p-4 text-center border border-yellow-300">
                <div class="w-10 h-10 bg-gradient-to-br from-yellow-600 to-yellow-700 rounded-lg flex items-center justify-center mx-auto mb-2">
                    <i class="fas fa-clipboard-check text-white text-base"></i>
                </div>
                <div class="text-xl font-bold text-yellow-800 mb-1">{{ $asignaciones->where('estado', 'para_revision')->count() }}</div>
                <div class="text-xs text-yellow-700 font-medium">Para Revisión</div>
            </div>

            <!-- Dadas de Baja -->
            <div class="bg-gradient-to-br from-red-100 to-red-200 rounded-lg p-4 text-center border border-red-300">
                <div class="w-10 h-10 bg-gradient-to-br from-red-600 to-red-700 rounded-lg flex items-center justify-center mx-auto mb-2">
                    <i class="fas fa-ban text-white text-base"></i>
                </div>
                <div class="text-xl font-bold text-red-800 mb-1">{{ $asignaciones->whereIn('estado', ['dado_de_baja', 'perdida'])->count() }}</div>
                <div class="text-xs text-red-700 font-medium">Dadas de Baja</div>
            </div>
        </div>
    </div>

    <!-- Tabla de Asignaciones -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-4 mb-6">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-lg flex items-center justify-center mr-2">
                    <i class="fas fa-table text-white text-sm"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">Lista de Asignaciones</h3>
            </div>
            <div class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                <i class="fas fa-list mr-1 text-xs"></i>{{ $asignaciones->total() }} asignaciones
            </div>
        </div>
        
        <!-- Filtros de Búsqueda -->
        <div class="mb-4 pb-4 border-b border-gray-200">
            <form method="GET" action="{{ route('inventario.asignaciones.index') }}" id="filtrosForm">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Buscar -->
                    <div>
                        <label for="search" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-search text-blue-500 mr-1"></i>Buscar
                        </label>
                        <input type="text" 
                               class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200" 
                               id="search" name="search" 
                               value="{{ request('search') }}" 
                               placeholder="Producto o funcionario">
                    </div>
                    
                    <!-- Estado -->
                    <div>
                        <label for="estado" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-flag text-yellow-500 mr-1"></i>Estado
                        </label>
                        <select class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200" 
                                id="estado" name="estado">
                            <option value="">Todos los estados</option>
                            <option value="activa" {{ request('estado') == 'activa' ? 'selected' : '' }}>Activa</option>
                            <option value="para_revision" {{ request('estado') == 'para_revision' ? 'selected' : '' }}>Para Revisión</option>
                            <option value="dado_de_baja" {{ request('estado') == 'dado_de_baja' ? 'selected' : '' }}>Dado de Baja</option>
                        </select>
                    </div>
                    
                    <!-- Departamento -->
                    <div>
                        <label for="departamento_id" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-building text-green-500 mr-1"></i>Departamento
                        </label>
                        <select class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200" 
                                id="departamento_id" name="departamento_id">
                            <option value="">Todos los departamentos</option>
                            @foreach($departamentos as $departamento)
                                <option value="{{ $departamento->id }}" {{ request('departamento_id') == $departamento->id ? 'selected' : '' }}>
                                    {{ $departamento->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Botón Limpiar -->
                    <div class="flex items-end">
                        <a href="{{ route('inventario.asignaciones.index') }}" 
                           class="w-full bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-200 flex items-center justify-center text-sm">
                            <i class="fas fa-times mr-2"></i>Limpiar
                        </a>
                    </div>
                </div>
            </form>
        </div>
        
        @if($asignaciones->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white rounded-xl shadow-lg overflow-hidden text-sm">
                    <thead class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
                        <tr>
                            <th class="px-2 py-2 text-left text-xs font-medium uppercase tracking-wider">
                                <div class="flex items-center">
                                    <i class="fas fa-box mr-1 text-xs"></i>Producto
                                </div>
                            </th>
                            <th class="px-2 py-2 text-left text-xs font-medium uppercase tracking-wider">
                                <div class="flex items-center">
                                    <i class="fas fa-building mr-1 text-xs"></i>Oficina
                                </div>
                            </th>
                            <th class="px-2 py-2 text-left text-xs font-medium uppercase tracking-wider">
                                <div class="flex items-center">
                                    <i class="fas fa-sitemap mr-1 text-xs"></i>Departamento
                                </div>
                            </th>
                            <th class="px-2 py-2 text-center text-xs font-medium uppercase tracking-wider">
                                <div class="flex items-center justify-center">
                                    <i class="fas fa-hashtag mr-1 text-xs"></i>Cant.
                                </div>
                            </th>
                            <th class="px-2 py-2 text-left text-xs font-medium uppercase tracking-wider">
                                <div class="flex items-center">
                                    <i class="fas fa-user-tie mr-1 text-xs"></i>Asignado
                                </div>
                            </th>
                            <th class="px-2 py-2 text-left text-xs font-medium uppercase tracking-wider">
                                <div class="flex items-center">
                                    <i class="fas fa-calendar-plus mr-1 text-xs"></i>F. Asig.
                                </div>
                            </th>
                            <th class="px-2 py-2 text-left text-xs font-medium uppercase tracking-wider">
                                <div class="flex items-center">
                                    <i class="fas fa-calendar-times mr-1 text-xs"></i>F. Venc.
                                </div>
                            </th>
                            <th class="px-2 py-2 text-center text-xs font-medium uppercase tracking-wider">
                                <div class="flex items-center justify-center">
                                    <i class="fas fa-flag mr-1 text-xs"></i>Estado
                                </div>
                            </th>
                            <th class="px-2 py-2 text-center text-xs font-medium uppercase tracking-wider">
                                <div class="flex items-center justify-center">
                                    <i class="fas fa-cogs mr-1 text-xs"></i>Acciones
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($asignaciones as $asignacion)
                            <tr class="hover:bg-gray-50 transition-colors duration-200" 
                                data-estado="{{ $asignacion->estado }}"
                                data-departamento-id="{{ $asignacion->oficina->departamento_id ?? '' }}"
                                data-producto-nombre="{{ strtolower($asignacion->producto->nombre ?? '') }}"
                                data-usuario-nombre="{{ strtolower($asignacion->oficina->nombre ?? '') }}"
                                data-usuario-rut="">
                                <td class="px-2 py-1.5">
                                    <div class="text-xs font-semibold text-gray-900 leading-tight">{{ $asignacion->producto->nombre }}</div>
                                    @if($asignacion->producto->codigo_barras)
                                        <code class="text-xs bg-gray-100 text-gray-800 px-1 py-0.5 rounded mt-0.5 inline-block">{{ $asignacion->producto->codigo_barras }}</code>
                                    @endif
                                    @if($asignacion->producto->categoria)
                                        <div class="mt-0.5">
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-indigo-100 text-indigo-800">
                                                {{ $asignacion->producto->categoria->nombre }}
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-2 py-1.5">
                                    <div class="text-xs font-semibold text-gray-900 leading-tight">{{ $asignacion->oficina->nombre ?? '—' }}</div>
                                    @if($asignacion->oficina && $asignacion->oficina->encargado)
                                        <div class="text-xs text-gray-500">Enc.: {{ $asignacion->oficina->encargado->name }}</div>
                                    @endif
                                </td>
                                <td class="px-2 py-1.5">
                                    @if($asignacion->oficina && $asignacion->oficina->departamento)
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                            <i class="fas fa-building mr-0.5 text-xs"></i>{{ $asignacion->oficina->departamento->nombre }}
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-500">Sin depto.</span>
                                    @endif
                                </td>
                                <td class="px-2 py-1.5 text-center">
                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                        {{ $asignacion->cantidad_asignada }}
                                    </span>
                                </td>
                                <td class="px-2 py-1.5">
                                    @if($asignacion->asignadoPor)
                                        <div class="text-xs font-semibold text-gray-900 leading-tight">{{ $asignacion->asignadoPor->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $asignacion->asignadoPor->rol }}</div>
                                    @else
                                        <span class="text-xs text-gray-500">-</span>
                                    @endif
                                </td>
                                <td class="px-2 py-1.5">
                                    <div class="text-xs text-gray-900">
                                        {{ $asignacion->fecha_asignacion ? $asignacion->fecha_asignacion->format('d/m/Y') : '-' }}
                                    </div>
                                </td>
                                <td class="px-2 py-1.5">
                                    @php
                                        $esDadoDeBaja = in_array($asignacion->estado, ['dado_de_baja', 'perdida']);
                                    @endphp
                                    
                                    @if($esDadoDeBaja)
                                        {{-- Si está dado de baja, mostrar fecha de baja --}}
                                        @if($asignacion->fecha_baja)
                                            @php
                                                $fechaBaja = \Carbon\Carbon::parse($asignacion->fecha_baja);
                                            @endphp
                                            <div class="text-xs text-gray-900">{{ $fechaBaja->format('d/m/Y') }}</div>
                                            <div class="text-xs text-red-600 font-medium">
                                                <i class="fas fa-ban mr-0.5 text-xs"></i>Baja
                                            </div>
                                        @else
                                            <span class="text-xs text-gray-500">N/A</span>
                                        @endif
                                    @else
                                        {{-- Si está activa, mostrar fecha de vencimiento normal --}}
                                        @php
                                            // Determinar qué fecha de vencimiento usar según el tipo de producto
                                            $fechaVencimiento = null;
                                            if ($asignacion->producto) {
                                                $tipoProducto = $asignacion->producto->tipo ?? 'tangible';
                                                if ($tipoProducto === 'intangible') {
                                                    // Para licencias, usar fecha_vencimiento_licencia
                                                    $fechaVencimiento = $asignacion->producto->fecha_vencimiento_licencia;
                                                } else {
                                                    // Para productos tangibles, usar fecha_vencimiento
                                                    $fechaVencimiento = $asignacion->producto->fecha_vencimiento;
                                                }
                                            }
                                            
                                            // Si no hay fecha en el producto, usar la de la asignación como fallback
                                            if (!$fechaVencimiento && $asignacion->fecha_vencimiento) {
                                                $fechaVencimiento = $asignacion->fecha_vencimiento;
                                            }
                                        @endphp
                                        
                                        @if($fechaVencimiento)
                                            @php
                                                $fechaVenc = \Carbon\Carbon::parse($fechaVencimiento);
                                                $diasRestantes = (int) floor(now()->diffInDays($fechaVenc, false));
                                            @endphp
                                            <div class="text-xs text-gray-900">{{ $fechaVenc->format('d/m/Y') }}</div>
                                            @if($fechaVenc->isPast())
                                                @php
                                                    $diasVencido = abs($diasRestantes);
                                                @endphp
                                                <div class="text-xs text-red-600 font-medium">
                                                    <i class="fas fa-exclamation-triangle mr-0.5 text-xs"></i>{{ $diasVencido }}d
                                                </div>
                                            @elseif($fechaVenc->isFuture())
                                                @php
                                                    $diasFaltantes = abs($diasRestantes);
                                                @endphp
                                                @if($diasFaltantes <= 7)
                                                    <div class="text-xs text-yellow-600 font-medium">
                                                        <i class="fas fa-clock mr-0.5 text-xs"></i>{{ $diasFaltantes }}d
                                                    </div>
                                                @elseif($diasFaltantes <= 30)
                                                    <div class="text-xs text-orange-600 font-medium">
                                                        <i class="fas fa-calendar-alt mr-0.5 text-xs"></i>{{ $diasFaltantes }}d
                                                    </div>
                                                @else
                                                    <div class="text-xs text-green-600 font-medium">
                                                        <i class="fas fa-check-circle mr-0.5 text-xs"></i>{{ $diasFaltantes }}d
                                                    </div>
                                                @endif
                                            @endif
                                        @else
                                            <span class="text-xs text-gray-500">-</span>
                                        @endif
                                    @endif
                                </td>
                                <td class="px-2 py-1.5 text-center">
                                    @php
                                        $estadoBadgeClass = '';
                                        $estadoIcono = '';
                                        $estadoTexto = '';
                                        switch($asignacion->estado) {
                                            case 'activa':
                                                $estadoBadgeClass = 'bg-green-100 text-green-800';
                                                $estadoIcono = 'check-circle';
                                                $estadoTexto = 'Activa';
                                                break;
                                            case 'dado_de_baja':
                                                $estadoBadgeClass = 'bg-red-100 text-red-800';
                                                $estadoIcono = 'ban';
                                                $estadoTexto = 'Dado de Baja';
                                                break;
                                            case 'para_revision':
                                                $estadoBadgeClass = 'bg-yellow-100 text-yellow-800';
                                                $estadoIcono = 'clipboard-check';
                                                $estadoTexto = 'Para Revisión';
                                                break;
                                            case 'perdida':
                                                // Compatibilidad: estados antiguos 'perdida' se muestran como 'Dado de Baja'
                                                $estadoBadgeClass = 'bg-red-100 text-red-800';
                                                $estadoIcono = 'ban';
                                                $estadoTexto = 'Dado de Baja';
                                                break;
                                            default:
                                                // Si hay otros estados antiguos, tratarlos como activa
                                                $estadoBadgeClass = 'bg-green-100 text-green-800';
                                                $estadoIcono = 'check-circle';
                                                $estadoTexto = 'Activa';
                                        }
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $estadoBadgeClass }} whitespace-nowrap">
                                        <i class="fas fa-{{ $estadoIcono }} mr-1 text-xs"></i>
                                        {{ $estadoTexto }}
                                    </span>
                                </td>
                                <td class="px-2 py-1.5 text-center">
                                    @php
                                        // Buscar todas las solicitudes de baja del producto (rechazadas y aprobadas)
                                        $solicitudesBaja = $asignacion->producto->solicitudesBaja()
                                            ->whereIn('estado', ['aprobada', 'rechazada'])
                                            ->orderBy('fecha_revision', 'desc')
                                            ->orderBy('created_at', 'desc')
                                            ->get();
                                        
                                        // Preparar observaciones del encargado agrupadas por estado
                                        $observacionesEncargado = [];
                                        foreach ($solicitudesBaja as $solicitud) {
                                            if ($solicitud->observaciones_encargado) {
                                                $estadoTexto = $solicitud->estado === 'aprobada' ? 'APROBADA' : 'RECHAZADA';
                                                // Intentar obtener fecha_revision, si no existe usar updated_at como fallback
                                                if ($solicitud->fecha_revision) {
                                                    $fecha = \Carbon\Carbon::parse($solicitud->fecha_revision)->format('d/m/Y');
                                                } elseif ($solicitud->updated_at) {
                                                    $fecha = \Carbon\Carbon::parse($solicitud->updated_at)->format('d/m/Y');
                                                } else {
                                                    $fecha = 'Sin fecha';
                                                }
                                                $observacionesEncargado[] = "[{$estadoTexto} - {$fecha}] " . $solicitud->observaciones_encargado;
                                            }
                                        }
                                        $observacionesEncargadoTexto = !empty($observacionesEncargado) ? addslashes(implode("\n\n", $observacionesEncargado)) : '';
                                        $tieneObservaciones = $asignacion->observaciones || !empty($observacionesEncargado);
                                    @endphp
                                    <div class="flex items-center justify-center gap-1">
                                        @if($asignacion->estado === 'para_revision')
                                            <button type="button" 
                                                    class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded text-xs font-medium transition-colors duration-200" 
                                                    onclick="mostrarModalRevision({{ $asignacion->id }}, {{ json_encode($asignacion->producto->nombre) }}, {{ json_encode($asignacion->oficina->nombre ?? 'Oficina') }})"
                                                    title="Revisar asignación">
                                                <i class="fas fa-clipboard-check text-xs"></i>
                                            </button>
                                        @endif
                                        @if($tieneObservaciones)
                                            <button type="button" 
                                                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded text-xs font-medium transition-colors duration-200" 
                                                    onclick="verObservaciones({{ json_encode($asignacion->observaciones ?? '') }}, {{ json_encode($observacionesEncargadoTexto) }}, {{ json_encode($asignacion->producto->nombre) }}, {{ json_encode($asignacion->oficina->nombre ?? 'Oficina') }})"
                                                    title="Ver observaciones">
                                                <i class="fas fa-sticky-note text-xs"></i>
                                            </button>
                                        @endif
                                        <button type="button" 
                                                class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs font-medium transition-colors duration-200" 
                                                onclick="eliminarAsignacion({{ $asignacion->id }}, {{ json_encode($asignacion->producto->nombre) }}, {{ json_encode($asignacion->oficina->nombre ?? 'Oficina') }}, {{ json_encode($asignacion->estado) }})"
                                                title="Eliminar asignación">
                                            <i class="fas fa-trash text-xs"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="flex justify-center mt-6">
                    {{ $asignaciones->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-user-check text-4xl text-gray-400"></i>
                    </div>
                    <h4 class="text-xl font-semibold text-gray-600 mb-2">No se encontraron asignaciones</h4>
                    <p class="text-gray-500 mb-6">
                        @if(request()->hasAny(['search', 'estado', 'departamento_id']))
                            No hay asignaciones que coincidan con los filtros aplicados.
                        @else
                            Aún no hay asignaciones registradas en el sistema.
                        @endif
                    </p>
                    <a href="{{ route('inventario.asignaciones.asignar') }}" 
                       class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-200 inline-flex items-center">
                        <i class="fas fa-plus mr-2"></i>Crear Asignación
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal de Observaciones -->
    <div id="modalObservaciones" class="fixed inset-0 bg-gray-900 bg-opacity-60 backdrop-blur-sm overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-5 md:top-10 mx-auto p-0 border-0 w-11/12 md:w-3/4 lg:w-2/3 xl:w-1/2 shadow-2xl rounded-xl bg-white overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-amber-500 via-yellow-500 to-amber-500 text-white px-4 py-3 rounded-t-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-sticky-note text-base"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold">Observaciones de la Asignación</h3>
                            <p class="text-xs text-amber-100">Información detallada del producto y observaciones</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeObservacionesModal()" 
                            class="w-7 h-7 bg-white bg-opacity-20 hover:bg-opacity-30 rounded-lg flex items-center justify-center transition-all duration-200 hover:rotate-90">
                        <i class="fas fa-times text-xs"></i>
                    </button>
                </div>
            </div>
            
            <!-- Body -->
            <div class="p-4 bg-gradient-to-b from-gray-50 to-white">
                <!-- Información del Producto y Usuario -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-4">
                    <div class="bg-white rounded-lg p-3 shadow-sm border border-gray-100">
                        <div class="flex items-center mb-1.5">
                            <div class="w-6 h-6 bg-blue-100 rounded flex items-center justify-center mr-2">
                                <i class="fas fa-box text-blue-600 text-xs"></i>
                            </div>
                            <strong class="text-xs font-semibold text-gray-600 uppercase tracking-wide">Producto</strong>
                        </div>
                        <p id="obs-producto-nombre" class="text-gray-900 font-medium text-sm ml-8"></p>
                    </div>
                    <div class="bg-white rounded-lg p-3 shadow-sm border border-gray-100">
                        <div class="flex items-center mb-1.5">
                            <div class="w-6 h-6 bg-green-100 rounded flex items-center justify-center mr-2">
                                <i class="fas fa-user text-green-600 text-xs"></i>
                            </div>
                            <strong class="text-xs font-semibold text-gray-600 uppercase tracking-wide">Asignado a</strong>
                        </div>
                        <p id="obs-usuario-nombre" class="text-gray-900 font-medium text-sm ml-8"></p>
                    </div>
                </div>
                
                <!-- Observaciones de la Asignación Inicial -->
                <div class="mb-3" id="obs-asignacion-inicial-container" style="display: none;">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-3 py-2 border-b border-blue-200">
                            <div class="flex items-center">
                                <div class="w-6 h-6 bg-blue-100 rounded flex items-center justify-center mr-2">
                                    <i class="fas fa-hand-holding text-blue-600 text-xs"></i>
                                </div>
                                <strong class="text-xs font-semibold text-gray-700 uppercase tracking-wide">Observaciones de la Asignación</strong>
                            </div>
                        </div>
                        <div class="p-3">
                            <p id="obs-asignacion-inicial-contenido" class="text-gray-800 whitespace-pre-wrap leading-relaxed text-sm"></p>
                        </div>
                    </div>
                </div>
                
                <!-- Motivo de Solicitud de Baja -->
                <div class="mb-3" id="obs-solicitud-baja-container" style="display: none;">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                        <div class="bg-gradient-to-r from-orange-50 to-amber-50 px-3 py-2 border-b border-orange-200">
                            <div class="flex items-center">
                                <div class="w-6 h-6 bg-orange-100 rounded flex items-center justify-center mr-2">
                                    <i class="fas fa-exclamation-triangle text-orange-600 text-xs"></i>
                                </div>
                                <strong class="text-xs font-semibold text-gray-700 uppercase tracking-wide">Motivo de Solicitud de Baja</strong>
                            </div>
                        </div>
                        <div class="p-3">
                            <p id="obs-solicitud-baja-contenido" class="text-gray-800 whitespace-pre-wrap leading-relaxed text-sm"></p>
                        </div>
                    </div>
                </div>
                
                <!-- Observaciones del Encargado (Aprobación/Rechazo de Baja) -->
                <div class="mb-3" id="obs-encargado-container" style="display: none;">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                        <div class="bg-gradient-to-r from-red-50 to-rose-50 px-3 py-2 border-b border-red-200">
                            <div class="flex items-center">
                                <div class="w-6 h-6 bg-red-100 rounded flex items-center justify-center mr-2">
                                    <i class="fas fa-user-shield text-red-600 text-xs"></i>
                                </div>
                                <strong class="text-xs font-semibold text-gray-700 uppercase tracking-wide">Observaciones del Encargado (Aprobación/Rechazo)</strong>
                            </div>
                        </div>
                        <div class="p-3">
                            <div id="obs-encargado-contenido" class="text-gray-800 text-sm">
                                <!-- El contenido se llenará dinámicamente con múltiples observaciones -->
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Observaciones de Revisión de Baja -->
                <div class="mb-3" id="obs-revision-baja-container" style="display: none;">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                        <div class="bg-gradient-to-r from-purple-50 to-pink-50 px-3 py-2 border-b border-purple-200">
                            <div class="flex items-center">
                                <div class="w-6 h-6 bg-purple-100 rounded flex items-center justify-center mr-2">
                                    <i class="fas fa-gavel text-purple-600 text-xs"></i>
                                </div>
                                <strong class="text-xs font-semibold text-gray-700 uppercase tracking-wide">Revisión de Baja (Aceptar/Rechazar)</strong>
                            </div>
                        </div>
                        <div class="p-3">
                            <p id="obs-revision-baja-contenido" class="text-gray-800 whitespace-pre-wrap leading-relaxed text-sm"></p>
                        </div>
                    </div>
                </div>
                
                <!-- Observaciones de Revisión de Vencimiento -->
                <div class="mb-3" id="obs-revision-vencimiento-container" style="display: none;">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden">
                        <div class="bg-gradient-to-r from-cyan-50 to-teal-50 px-3 py-2 border-b border-cyan-200">
                            <div class="flex items-center">
                                <div class="w-6 h-6 bg-cyan-100 rounded flex items-center justify-center mr-2">
                                    <i class="fas fa-calendar-check text-cyan-600 text-xs"></i>
                                </div>
                                <strong class="text-xs font-semibold text-gray-700 uppercase tracking-wide">Revisión de Vencimiento</strong>
                            </div>
                        </div>
                        <div class="p-3">
                            <p id="obs-revision-vencimiento-contenido" class="text-gray-800 whitespace-pre-wrap leading-relaxed text-sm"></p>
                        </div>
                    </div>
                </div>
                
                <!-- Mensaje si no hay observaciones -->
                <div id="obs-sin-observaciones" class="text-center py-8" style="display: none;">
                    <div class="w-16 h-16 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-3 shadow-inner">
                        <i class="fas fa-info-circle text-gray-400 text-2xl"></i>
                    </div>
                    <p class="text-gray-500 font-medium text-sm">No hay observaciones registradas</p>
                    <p class="text-gray-400 text-xs mt-1">Esta asignación no tiene observaciones adicionales</p>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="bg-gray-50 px-4 py-3 rounded-b-xl border-t border-gray-200 flex justify-end">
                <button type="button" onclick="closeObservacionesModal()" 
                        class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-medium py-2 px-5 rounded-lg transition-all duration-200 flex items-center shadow-md hover:shadow-lg text-sm">
                    <i class="fas fa-times mr-1.5 text-xs"></i>Cerrar
                </button>
            </div>
        </div>
    </div>

    <!-- Modal de Confirmación para Eliminar -->
    <div id="modalEliminarAsignacion" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 shadow-lg rounded-2xl bg-white">
            <!-- Header -->
            <div class="bg-gradient-to-r from-red-500 to-red-600 text-white px-6 py-4 rounded-t-2xl">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold flex items-center">
                        <i class="fas fa-exclamation-triangle mr-2"></i>Confirmar Eliminación
                    </h3>
                    <button type="button" onclick="closeEliminarModal()" class="text-white hover:text-gray-200">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            
            <!-- Body -->
            <div class="p-6">
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6 rounded-r-lg">
                    <div class="flex items-center">
                        <i class="fas fa-warning text-yellow-600 mr-2"></i>
                        <strong class="text-yellow-800">¡Atención!</strong>
                        <span class="text-yellow-700 ml-2">Esta acción no se puede deshacer.</span>
                    </div>
                </div>
                
                <p class="text-gray-700 mb-4">¿Estás seguro de que deseas eliminar la asignación de:</p>
                
                <div class="bg-gray-50 rounded-lg p-4 mb-4">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-box text-blue-500 mr-2"></i>
                        <strong class="text-gray-700">Producto:</strong>
                        <span id="producto-nombre" class="text-gray-600 ml-2"></span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-user text-green-500 mr-2"></i>
                        <strong class="text-gray-700">Usuario:</strong>
                        <span id="usuario-nombre" class="text-gray-600 ml-2"></span>
                    </div>
                </div>
                
                <div id="mensaje-inventario" class="bg-blue-50 border-l-4 border-blue-400 p-3 rounded-r-lg">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                        <p class="text-blue-700 text-sm mb-0">
                            Al eliminar la asignación, el producto permanecerá en el inventario. El stock disponible se actualizará automáticamente. Si el producto está dado de baja, mantendrá ese estado.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="bg-gray-50 px-6 py-4 rounded-b-2xl flex justify-end space-x-3">
                <button type="button" onclick="closeEliminarModal()" 
                        class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-200 flex items-center">
                    <i class="fas fa-times mr-2"></i>Cancelar
                </button>
                <form id="formEliminarAsignacion" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-200 flex items-center">
                        <i class="fas fa-trash mr-2"></i>Eliminar Asignación
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de Revisión de Asignación -->
    <div id="modalRevision" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 shadow-lg rounded-2xl bg-white">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-4 rounded-t-2xl">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold flex items-center">
                        <i class="fas fa-clipboard-check mr-2"></i>Revisar Asignación
                    </h3>
                    <button type="button" onclick="closeModalRevision()" class="text-white hover:text-gray-200">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            
            <!-- Body -->
            <div class="p-6">
                <div class="mb-4">
                    <div class="bg-blue-50 border-l-4 border-blue-400 p-3 rounded-r-lg mb-4">
                        <div class="flex items-center">
                            <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                            <p class="text-blue-700 text-sm mb-0">
                                Esta asignación ha vencido. Puedes extender la fecha de vencimiento del producto para mantener la asignación activa.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4">
                    <strong class="text-gray-700 flex items-center mb-2">
                        <i class="fas fa-box mr-2 text-blue-500"></i>Producto:
                    </strong>
                    <span id="rev-producto-nombre" class="text-gray-600 ml-6"></span>
                </div>
                <div class="mb-6">
                    <strong class="text-gray-700 flex items-center mb-2">
                        <i class="fas fa-user mr-2 text-green-500"></i>Asignado a:
                    </strong>
                    <span id="rev-usuario-nombre" class="text-gray-600 ml-6"></span>
                </div>
                
                <hr class="border-gray-200 mb-6">
                
                <form id="formRevision" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="dias" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-calendar-plus mr-1 text-blue-500"></i>Días a extender
                        </label>
                        <input type="number" 
                               id="dias" 
                               name="dias" 
                               min="1" 
                               max="365" 
                               value="30" 
                               required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200">
                        <p class="text-xs text-gray-500 mt-1">Ingresa cuántos días deseas extender la fecha de vencimiento (1-365 días)</p>
                    </div>
                    
                    <div class="mb-4">
                        <label for="observaciones" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-comment-dots mr-1 text-yellow-500"></i>Observaciones (opcional)
                        </label>
                        <textarea id="observaciones" 
                                  name="observaciones" 
                                  rows="3" 
                                  maxlength="500"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                                  placeholder="Describe el estado del producto y el motivo de la extensión..."></textarea>
                        <p class="text-xs text-gray-500 mt-1">Máximo 500 caracteres</p>
                    </div>
                </form>
            </div>
            
            <!-- Footer -->
            <div class="bg-gray-50 px-6 py-4 rounded-b-2xl flex justify-end space-x-3">
                <button type="button" onclick="closeModalRevision()" 
                        class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-200 flex items-center">
                    <i class="fas fa-times mr-2"></i>Cancelar
                </button>
                <button type="button" onclick="procesarRevision()" 
                        class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-200 flex items-center">
                    <i class="fas fa-check mr-2"></i>Extender Fecha
                </button>
            </div>
        </div>
    </div>

    <script>
        const rutasAsignaciones = {
            eliminar: @json(route('inventario.asignaciones.eliminar', ['asignacion' => '__ID__'])),
            revisar: @json(route('inventario.asignaciones.revisar', ['asignacion' => '__ID__'])),
        };

        function urlAsignacionConId(template, id) {
            return template.replace('__ID__', encodeURIComponent(id));
        }

        function verObservaciones(observacionesAsignacion, observacionesEncargado, productoNombre, usuarioNombre) {
            // Llenar información básica
            document.getElementById('obs-producto-nombre').textContent = productoNombre;
            document.getElementById('obs-usuario-nombre').textContent = usuarioNombre;
            
            // Contenedores
            const containerAsignacionInicial = document.getElementById('obs-asignacion-inicial-container');
            const containerSolicitudBaja = document.getElementById('obs-solicitud-baja-container');
            const containerEncargado = document.getElementById('obs-encargado-container');
            const containerRevisionBaja = document.getElementById('obs-revision-baja-container');
            const containerRevisionVencimiento = document.getElementById('obs-revision-vencimiento-container');
            const containerSinObs = document.getElementById('obs-sin-observaciones');
            
            // Resetear visibilidad
            containerAsignacionInicial.style.display = 'none';
            containerSolicitudBaja.style.display = 'none';
            containerEncargado.style.display = 'none';
            containerRevisionBaja.style.display = 'none';
            containerRevisionVencimiento.style.display = 'none';
            containerSinObs.style.display = 'none';
            
            let tieneObservaciones = false;
            
            // Separar observaciones por tipo
            if (observacionesAsignacion && observacionesAsignacion.trim() !== '') {
                // Separar por delimitadores comunes (| o \n)
                const partes = observacionesAsignacion.split(/\s*\|\s*|\n/).filter(p => p.trim() !== '');
                
                let asignacionInicial = [];
                let solicitudBaja = [];
                let revisionBaja = [];
                let revisionVencimiento = [];
                
                partes.forEach(parte => {
                    const parteTrim = parte.trim();
                    
                    if (parteTrim.includes('[SOLICITUD BAJA APROBADA - PENDIENTE REVISIÓN]')) {
                        // Extraer el motivo de la solicitud de baja
                        const motivo = parteTrim.replace('[SOLICITUD BAJA APROBADA - PENDIENTE REVISIÓN]', '').trim();
                        if (motivo) solicitudBaja.push(motivo);
                    } else if (parteTrim.includes('[REVISIÓN BAJA - ACEPTADA]') || parteTrim.includes('[REVISIÓN BAJA - RECHAZADA]')) {
                        // Observaciones de revisión de baja
                        revisionBaja.push(parteTrim);
                    } else if (parteTrim.includes('[REVISIÓN ASIGNACIÓN]')) {
                        // Observaciones de revisión de vencimiento
                        revisionVencimiento.push(parteTrim);
                    } else if (parteTrim.includes('Dado de baja:')) {
                        // Formato antiguo de baja
                        const motivo = parteTrim.replace('Dado de baja:', '').trim();
                        if (motivo) solicitudBaja.push(motivo);
                    } else if (parteTrim && !parteTrim.startsWith('[')) {
                        // Comentarios de asignación inicial (sin prefijos especiales)
                        asignacionInicial.push(parteTrim);
                    }
                });
                
                // Mostrar observaciones de asignación inicial
                if (asignacionInicial.length > 0) {
                    document.getElementById('obs-asignacion-inicial-contenido').textContent = asignacionInicial.join('\n\n');
                    containerAsignacionInicial.style.display = 'block';
                    tieneObservaciones = true;
                }
                
                // Mostrar motivo de solicitud de baja
                if (solicitudBaja.length > 0) {
                    document.getElementById('obs-solicitud-baja-contenido').textContent = solicitudBaja.join('\n\n');
                    containerSolicitudBaja.style.display = 'block';
                    tieneObservaciones = true;
                }
                
                // Mostrar observaciones de revisión de baja
                if (revisionBaja.length > 0) {
                    document.getElementById('obs-revision-baja-contenido').textContent = revisionBaja.join('\n\n');
                    containerRevisionBaja.style.display = 'block';
                    tieneObservaciones = true;
                }
                
                // Mostrar observaciones de revisión de vencimiento
                if (revisionVencimiento.length > 0) {
                    document.getElementById('obs-revision-vencimiento-contenido').textContent = revisionVencimiento.join('\n\n');
                    containerRevisionVencimiento.style.display = 'block';
                    tieneObservaciones = true;
                }
            }
            
            // Mostrar observaciones del encargado (aprobación/rechazo de solicitud)
            // Puede haber múltiples observaciones separadas por \n\n
            if (observacionesEncargado && observacionesEncargado.trim() !== '') {
                const contenedor = document.getElementById('obs-encargado-contenido');
                contenedor.innerHTML = ''; // Limpiar contenido
                
                // Separar múltiples observaciones si hay
                const observacionesSeparadas = observacionesEncargado.split('\n\n').filter(o => o.trim() !== '');
                
                observacionesSeparadas.forEach((obs, index) => {
                    // Crear un div para cada observación
                    const divObs = document.createElement('div');
                    divObs.className = index > 0 ? 'mt-3 pt-3 border-t border-red-200' : '';
                    
                    // Detectar si es aprobada o rechazada
                    let esAprobada = obs.includes('[APROBADA');
                    let esRechazada = obs.includes('[RECHAZADA');
                    
                    // Extraer la fecha y el texto
                    let texto = obs;
                    let fecha = '';
                    let estado = '';
                    
                    if (esAprobada || esRechazada) {
                        const match = obs.match(/\[(APROBADA|RECHAZADA)\s*-\s*([^\]]+)\]\s*(.*)/);
                        if (match) {
                            estado = match[1];
                            fecha = match[2];
                            texto = match[3].trim();
                        }
                    }
                    
                    // Crear estructura HTML
                    let html = '';
                    if (esAprobada || esRechazada) {
                        const badgeColor = esAprobada ? 'bg-green-100 text-green-800' : 'bg-orange-100 text-orange-800';
                        const icono = esAprobada ? 'fa-check-circle' : 'fa-times-circle';
                        html = `
                            <div class="mb-1.5">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold ${badgeColor}">
                                    <i class="fas ${icono} mr-1 text-xs"></i>${estado}
                                </span>
                                ${fecha ? `<span class="ml-2 text-xs text-gray-500">${fecha}</span>` : ''}
                            </div>
                        `;
                    }
                    
                    if (texto) {
                        html += `<p class="text-gray-800 leading-relaxed text-sm">${texto}</p>`;
                    } else {
                        html += `<p class="text-gray-800 leading-relaxed text-sm">${obs}</p>`;
                    }
                    
                    divObs.innerHTML = html;
                    contenedor.appendChild(divObs);
                });
                
                containerEncargado.style.display = 'block';
                tieneObservaciones = true;
            }
            
            // Si no hay ninguna observación, mostrar mensaje
            if (!tieneObservaciones) {
                containerSinObs.style.display = 'block';
            }
            
            // Mostrar modal
            document.getElementById('modalObservaciones').classList.remove('hidden');
        }

        function closeObservacionesModal() {
            document.getElementById('modalObservaciones').classList.add('hidden');
        }

        function eliminarAsignacion(asignacionId, productoNombre, usuarioNombre, estado) {
            // Llenar información en el modal
            document.getElementById('producto-nombre').textContent = productoNombre;
            document.getElementById('usuario-nombre').textContent = usuarioNombre;
            
            // Configurar el formulario
            const form = document.getElementById('formEliminarAsignacion');
            form.action = urlAsignacionConId(rutasAsignaciones.eliminar, asignacionId);
            
            // Mostrar modal
            document.getElementById('modalEliminarAsignacion').classList.remove('hidden');
        }

        function closeEliminarModal() {
            document.getElementById('modalEliminarAsignacion').classList.add('hidden');
        }

        // Funciones para el modal de revisión
        let asignacionIdRevision = null;

        function mostrarModalRevision(asignacionId, productoNombre, usuarioNombre) {
            asignacionIdRevision = asignacionId;
            document.getElementById('rev-producto-nombre').textContent = productoNombre;
            document.getElementById('rev-usuario-nombre').textContent = usuarioNombre;
            
            // Resetear formulario
            document.getElementById('dias').value = 30;
            document.getElementById('observaciones').value = '';
            
            // Actualizar action del formulario
            const form = document.getElementById('formRevision');
            form.action = urlAsignacionConId(rutasAsignaciones.revisar, asignacionId);
            
            // Mostrar modal
            document.getElementById('modalRevision').classList.remove('hidden');
        }

        function closeModalRevision() {
            document.getElementById('modalRevision').classList.add('hidden');
            asignacionIdRevision = null;
        }

        function procesarRevision() {
            const form = document.getElementById('formRevision');
            const dias = document.getElementById('dias').value;
            const observaciones = document.getElementById('observaciones').value;
            
            if (!dias || dias < 1 || dias > 365) {
                alert('Por favor, ingresa un número válido de días (1-365)');
                return;
            }
            
            // Enviar formulario
            form.submit();
        }


        // Filtrado en tiempo real
        function filtrarTabla() {
            const searchInput = document.getElementById('search');
            const estadoSelect = document.getElementById('estado');
            const departamentoSelect = document.getElementById('departamento_id');
            
            const searchTerm = (searchInput ? searchInput.value.toLowerCase() : '').trim();
            const estadoFiltro = estadoSelect ? estadoSelect.value : '';
            const departamentoFiltro = departamentoSelect ? departamentoSelect.value : '';
            
            const filas = document.querySelectorAll('tbody tr');
            let filasVisibles = 0;
            
            filas.forEach(fila => {
                // Obtener datos de la fila desde atributos data-*
                const estadoFila = fila.getAttribute('data-estado') || '';
                const departamentoId = fila.getAttribute('data-departamento-id') || '';
                const productoNombre = fila.getAttribute('data-producto-nombre') || '';
                const usuarioNombre = fila.getAttribute('data-usuario-nombre') || '';
                const usuarioRut = fila.getAttribute('data-usuario-rut') || '';
                
                // Verificar filtro de búsqueda
                let coincideBusqueda = true;
                if (searchTerm) {
                    coincideBusqueda = productoNombre.includes(searchTerm) || 
                                       usuarioNombre.includes(searchTerm) || 
                                       usuarioRut.includes(searchTerm) ||
                                       fila.textContent.toLowerCase().includes(searchTerm);
                }
                
                // Verificar filtro de estado
                let coincideEstado = true;
                if (estadoFiltro) {
                    if (estadoFiltro === 'dado_de_baja') {
                        // Incluir también 'perdida' para compatibilidad
                        coincideEstado = estadoFila === 'dado_de_baja' || estadoFila === 'perdida';
                    } else {
                        coincideEstado = estadoFila === estadoFiltro;
                    }
                }
                
                // Verificar filtro de departamento
                let coincideDepartamento = true;
                if (departamentoFiltro) {
                    coincideDepartamento = departamentoId === departamentoFiltro;
                }
                
                // Mostrar u ocultar fila
                if (coincideBusqueda && coincideEstado && coincideDepartamento) {
                    fila.style.display = '';
                    filasVisibles++;
                } else {
                    fila.style.display = 'none';
                }
            });
            
            // Mostrar mensaje si no hay resultados
            const tablaContainer = document.querySelector('.overflow-x-auto');
            let mensajeNoResultados = document.getElementById('mensaje-no-resultados');
            
            if (filasVisibles === 0) {
                if (!mensajeNoResultados) {
                    mensajeNoResultados = document.createElement('div');
                    mensajeNoResultados.id = 'mensaje-no-resultados';
                    mensajeNoResultados.className = 'text-center py-12';
                    mensajeNoResultados.innerHTML = `
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-search text-4xl text-gray-400"></i>
                        </div>
                        <h5 class="text-lg font-semibold text-gray-600 mb-2">No se encontraron asignaciones</h5>
                        <p class="text-gray-500">Intenta ajustar los filtros de búsqueda</p>
                    `;
                    if (tablaContainer && tablaContainer.parentNode) {
                        tablaContainer.parentNode.insertBefore(mensajeNoResultados, tablaContainer.nextSibling);
                    }
                }
                mensajeNoResultados.style.display = 'block';
                if (tablaContainer) tablaContainer.style.display = 'none';
            } else {
                if (mensajeNoResultados) {
                    mensajeNoResultados.style.display = 'none';
                }
                if (tablaContainer) tablaContainer.style.display = 'block';
            }
        }
        
        // Event listeners para filtrado en tiempo real
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('search');
            const estadoSelect = document.getElementById('estado');
            const departamentoSelect = document.getElementById('departamento_id');
            const filtrosForm = document.getElementById('filtrosForm');
            
            // Prevenir envío del formulario (filtrado en tiempo real)
            if (filtrosForm) {
                filtrosForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    filtrarTabla();
                });
            }
            
            if (searchInput) {
                searchInput.addEventListener('input', filtrarTabla);
                searchInput.addEventListener('keyup', filtrarTabla);
            }
            
            if (estadoSelect) {
                estadoSelect.addEventListener('change', filtrarTabla);
            }
            
            if (departamentoSelect) {
                departamentoSelect.addEventListener('change', filtrarTabla);
            }
            
            // Ejecutar filtrado inicial si hay valores en los filtros
            setTimeout(filtrarTabla, 100);
        });
    </script>
@endsection



