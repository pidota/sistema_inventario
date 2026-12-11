@extends('layouts.inventario')

@section('title', 'Asignar Productos a Oficinas')
@section('page-title', 'Asignar Productos a Oficinas')
@section('page-description', 'Asigna productos disponibles a oficinas.')

@section('content')
    <div class="asignar-page">
    <!-- Header Profesional -->
    <div class="asignar-hero bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl shadow-xl p-6 mb-6 text-white">
        <div class="flex items-center justify-between flex-wrap">
            <div class="mb-4 lg:mb-0">
                <h1 class="text-3xl font-bold mb-2 flex items-center">
                    <i class="fas fa-building mr-3"></i>Asignar Productos a Oficinas
                </h1>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('inventario.asignaciones.index') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                    <i class="fas fa-list mr-2"></i>Ver Asignaciones
                </a>
                <button type="button" onclick="history.back()" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>Volver
                </button>
            </div>
        </div>
    </div>

    <!-- Contenedor para alertas dinámicas de JavaScript -->
    <div id="alert-container"></div>

    <div class="grid grid-cols-1 gap-6">
        <!-- Formulario de Asignación -->
        <div>
            <div class="asignar-card bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-4 py-2.5">
                    <h3 class="text-base font-semibold text-white flex items-center">
                        <i class="fas fa-plus-circle mr-2 text-sm"></i>Registrar asignación
                    </h3>
                </div>
                <div class="p-3">
                    <form id="asignacionForm" action="{{ route('inventario.asignaciones.asignar.guardar') }}" method="POST" onsubmit="return false;">
                        @csrf
                        
                        @php
                            $departamentosFiltro = $oficinas
                                ->filter(fn($oficina) => $oficina->departamento)
                                ->map(fn($oficina) => $oficina->departamento)
                                ->unique('id')
                                ->sortBy('nombre');
                        @endphp

                        <div class="mb-3 grid grid-cols-1 md:grid-cols-3 gap-2">
                            <div class="rounded-xl border border-blue-100 bg-blue-50 p-2.5">
                                <h6 class="text-xs font-semibold text-blue-900 mb-1">
                                    <i class="fas fa-building text-blue-600 mr-1"></i>Oficinas
                                </h6>
                                <p class="text-blue-700 font-medium text-sm">{{ $oficinas->count() }} oficinas registradas</p>
                            </div>
                            <div class="rounded-xl border border-green-100 bg-green-50 p-2.5">
                                <h6 class="text-xs font-semibold text-green-900 mb-1">
                                    <i class="fas fa-boxes text-green-600 mr-1"></i>Productos disponibles
                                </h6>
                                <p class="text-green-700 font-medium text-sm">{{ $productosAgrupados->count() }} productos con stock</p>
                            </div>
                            <div class="rounded-xl border border-amber-100 bg-amber-50 p-2.5">
                                <h6 class="text-xs font-semibold text-amber-900 mb-1">
                                    <i class="fas fa-sitemap text-amber-600 mr-1"></i>Departamentos
                                </h6>
                                <p class="text-amber-700 font-medium text-sm">{{ $departamentosFiltro->count() }} departamentos</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 mb-3 items-start">
                            <div class="md:col-span-3">
                                <label for="filtro_departamento" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-filter text-slate-500 mr-1"></i>Departamento
                                </label>
                                <select id="filtro_departamento" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                                    <option value="">Todos</option>
                                    @foreach($departamentosFiltro as $departamento)
                                        <option value="{{ $departamento->id }}">{{ $departamento->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="md:col-span-4">
                                <label for="oficina_id" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-building text-blue-500 mr-1"></i>Oficina destino <span class="text-red-500">*</span>
                                </label>
                                <select class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('oficina_id') border-red-500 @enderror {{ $errors->has('oficina_id') ? '' : 'border-gray-300' }} select2-oficina"
                                        id="oficina_id" name="oficina_id" required>
                                    <option value="">Escribe para buscar oficina...</option>
                                    @foreach($oficinas as $oficina)
                                        <option value="{{ $oficina->id }}"
                                                data-departamento="{{ $oficina->departamento_id }}"
                                                data-departamento-nombre="{{ $oficina->departamento->nombre ?? '' }}"
                                                data-encargado-nombre="{{ $oficina->encargado->name ?? 'Sin encargado' }}"
                                                data-nombre="{{ $oficina->nombre }}"
                                                data-codigo="{{ $oficina->codigo }}"
                                                {{ old('oficina_id') == $oficina->id ? 'selected' : '' }}>
                                            {{ $oficina->etiqueta() }}
                                            @if($oficina->departamento)
                                                — {{ $oficina->departamento->nombre }}
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('oficina_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-3">
                                <label for="producto_id" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-box text-blue-500 mr-1"></i>Producto <span class="text-red-500">*</span>
                                </label>
                                <select class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('producto_id') border-red-500 @enderror {{ $errors->has('producto_id') ? '' : 'border-gray-300' }} select2-producto"
                                        id="producto_id" name="producto_id" required>
                                    <option value="">Escribe para buscar producto...</option>
                                    @foreach($productosAgrupados as $identificador => $producto)
                                        @php
                                            $stockDisponibleSelect = $producto->cantidadDisponibleCatalogo();
                                        @endphp
                                        @if($stockDisponibleSelect > 0)
                                            @php
                                                $codigoDisplay = $producto->codigo_barras ?? $producto->nro_licencia ?? $producto->numero_serie ?? 'Sin código';
                                            @endphp
                                            <option value="{{ $producto->id }}"
                                                    data-stock="{{ $stockDisponibleSelect }}"
                                                    data-precio="{{ $producto->precio_compra }}"
                                                    data-fecha-vencimiento="{{ $producto->fecha_vencimiento ? $producto->fecha_vencimiento->format('Y-m-d') : '' }}"
                                                    data-nombre="{{ $producto->nombre }}"
                                                    data-categoria="{{ $producto->categoria->nombre ?? 'Sin categoría' }}"
                                                    data-codigo="{{ $codigoDisplay }}"
                                                    data-producto-id="{{ $producto->id }}"
                                                    data-tipo="{{ ($producto->tipo ?? 'tangible') === 'tangible' ? 'Tangible' : 'Intangible' }}"
                                                    {{ old('producto_id') == $producto->id ? 'selected' : '' }}>
                                                ID #{{ $producto->id }} · {{ $codigoDisplay }} · {{ $producto->nombre }} · Disp: {{ $stockDisponibleSelect }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                                @error('producto_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror

                                <!-- Indicador informativo de fecha de vencimiento -->
                                <div class="hidden mt-2" id="indicador-fecha-producto">
                                    <div class="w-full bg-blue-50 border-l-4 border-blue-400 p-2 rounded-r">
                                        <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm leading-tight">
                                            <i class="fas fa-calendar-alt text-blue-500 text-sm"></i>
                                            <strong class="text-blue-800">Fecha de vencimiento:</strong>
                                            <span id="fecha-vencimiento-producto" class="text-blue-700 font-semibold"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="md:col-span-2">
                                <label for="cantidad_asignada" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-hashtag text-blue-500 mr-1"></i>Cantidad <span class="text-red-500">*</span>
                                </label>
                                <input type="number"
                                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('cantidad_asignada') border-red-500 @enderror {{ $errors->has('cantidad_asignada') ? '' : 'border-gray-300' }}"
                                       id="cantidad_asignada" name="cantidad_asignada"
                                       value="{{ old('cantidad_asignada', 1) }}" min="1" required>
                                @error('cantidad_asignada')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">Stock: <span id="stock-disponible" data-initial="true" class="font-semibold text-blue-600">-</span></p>
                            </div>

                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-3">
                            <div class="md:col-span-4">
                                <label for="observaciones" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-sticky-note text-blue-500 mr-1 text-xs"></i>Observaciones
                                </label>
                                <textarea class="w-full px-3 py-2 text-sm border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none @error('observaciones') border-red-500 @enderror {{ $errors->has('observaciones') ? '' : 'border-gray-300' }}" 
                                          id="observaciones" name="observaciones" rows="2" 
                                          placeholder="Observaciones adicionales sobre la asignación...">{{ old('observaciones') }}</textarea>
                                @error('observaciones')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="carrito-asignacion rounded-2xl border border-slate-200 bg-gradient-to-br from-slate-50 to-white p-3 mb-3 shadow-sm">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="text-sm font-semibold text-slate-800">
                                    <i class="fas fa-cart-plus mr-1 text-blue-600"></i>Carrito de asignación
                                </h4>
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center rounded-full bg-slate-100 border border-slate-200 px-2.5 py-1 text-[11px] text-slate-600">Líneas: <strong id="carrito-count" class="ml-1 text-slate-800">0</strong></span>
                                    <button type="button" id="btn-vaciar-carrito" class="hidden text-xs font-semibold text-rose-600 hover:text-rose-700 hover:underline" onclick="vaciarCarritoAsignaciones()">
                                        Vaciar carrito
                                    </button>
                                </div>
                            </div>
                            <div id="carrito-empty" class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-3 py-2.5 text-xs text-slate-500">Aún no hay productos en el carrito.</div>
                            <div id="carrito-lista" class="hidden overflow-x-auto rounded-xl border border-slate-200 bg-white">
                                <table class="w-full text-xs carrito-tabla">
                                    <thead>
                                        <tr class="text-slate-500 bg-slate-50">
                                            <th class="text-left py-2 px-2.5">Producto</th>
                                            <th class="text-center py-2 px-2.5">Cantidad</th>
                                            <th class="text-left py-2 px-2.5">Obs.</th>
                                            <th class="text-right py-2 px-2.5">Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody id="carrito-body"></tbody>
                                </table>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-end gap-2">
                            <button type="button" class="border border-slate-300 bg-white text-slate-700 px-4 py-2.5 rounded-lg text-sm font-semibold transition hover:bg-slate-50 flex items-center" onclick="agregarAlCarrito()">
                                <i class="fas fa-cart-plus mr-2"></i>Agregar al carrito
                            </button>
                            <button type="button" id="btn-asignar-carrito" style="background:#059669;color:#ffffff;border:1px solid #047857;" class="inline-flex bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition-all duration-200 shadow items-center disabled:opacity-60 disabled:cursor-not-allowed" onclick="procesarCarritoAsignaciones()" disabled>
                                <i class="fas fa-check-double mr-2"></i><span>Asignar carrito</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Productos Disponibles -->
    <div class="asignar-card bg-white rounded-2xl shadow-lg border border-gray-100 mt-6 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-6 py-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white flex items-center">
                    <i class="fas fa-boxes mr-2"></i>Productos Disponibles
                </h3>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-white bg-opacity-20 text-white">
                    {{ $productosAgrupados->count() }}
                </span>
            </div>
        </div>
        <div class="p-4">
            <!-- Buscador y Filtro para la Tabla -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-2 mb-3">
                <div class="md:col-span-2">
                    <input type="text" 
                           class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                           id="buscarProducto" 
                           placeholder="🔍 Buscar por nombre, código o categoría...">
                </div>
                <div>
                    <select class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                            id="filtroTipoProducto">
                        <option value="">Todos los tipos</option>
                        <option value="tangible">Tangible</option>
                        <option value="intangible">Intangible</option>
                    </select>
                </div>
                <div>
                    <select class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                            id="filtroDisponibilidad">
                        <option value="">Todos</option>
                        <option value="disponible">Solo Disponibles</option>
                        <option value="sin_stock">Sin Stock</option>
                    </select>
                </div>
            </div>
            
            <!-- Controles de Paginación Superior -->
            <div class="flex flex-col sm:flex-row justify-between items-center mb-2 gap-2 text-xs">
                <div class="text-xs text-gray-600">
                    <i class="fas fa-info-circle mr-1"></i>
                    Mostrando <span id="productosVisibles" class="font-semibold">{{ $productosAgrupados->count() }}</span> de <span id="totalProductos" class="font-semibold">{{ $productosAgrupados->count() }}</span> productos
                    <span id="paginaInfo" class="ml-1"></span>
                </div>
                <div class="flex items-center gap-1">
                    <label class="text-xs text-gray-600">Por página:</label>
                    <select class="px-2 py-1 text-xs border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" id="productosPorPagina">
                        <option value="10">10</option>
                        <option value="20" selected>20</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                        <option value="all">Todos</option>
                    </select>
                </div>
            </div>
            
            @if($productosAgrupados->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white text-sm">
                        <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                            <tr>
                                <th class="px-2 py-1.5 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    <i class="fas fa-box mr-1 text-xs"></i>Producto
                                </th>
                                <th class="px-2 py-1.5 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    <i class="fas fa-layer-group mr-1 text-xs"></i>Tipo
                                </th>
                                <th class="px-2 py-1.5 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    <i class="fas fa-tag mr-1 text-xs"></i>Categoría
                                </th>
                                <th class="px-2 py-1.5 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    <i class="fas fa-dollar-sign mr-1 text-xs"></i>Precio
                                </th>
                                <th class="px-2 py-1.5 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    <i class="fas fa-check-circle mr-1 text-xs"></i>Estado
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($productosAgrupados as $identificador => $producto)
                                <tr class="producto-row hover:bg-gray-50 transition-colors duration-150" 
                                    data-nombre="{{ strtolower($producto->nombre) }}"
                                    data-codigo="{{ strtolower($producto->codigo_barras ?? $producto->numero_licencia ?? $producto->numero_serie ?? '') }}"
                                    data-categoria="{{ strtolower($producto->categoria->nombre ?? '') }}"
                                    data-tipo="{{ $producto->tipo ?? 'tangible' }}"
                                    data-disponible="{{ ($producto->tipo ?? 'tangible') === 'intangible' ? (($producto->tipo_licencia === 'concurrente' ? max(0, ($producto->usuarios_permitidos ?? 0) - ($producto->usuarios_asignados ?? 0)) : (\App\Models\ProductoOficina::where('producto_id', $producto->id)->where('estado', 'activa')->exists() ? 0 : 1))) : 'calculado' }}">
                                    <td class="px-2 py-1.5 text-left">
                                        <div class="text-xs font-semibold text-gray-900 leading-tight">{{ $producto->nombre }}</div>
                                        @if($producto->codigo_barras)
                                            <code class="text-xs text-gray-500 bg-gray-100 px-1.5 py-0.5 rounded mt-0.5 inline-block">{{ $producto->codigo_barras }}</code>
                                        @elseif($producto->numero_licencia)
                                            <code class="text-xs text-gray-500 bg-gray-100 px-1.5 py-0.5 rounded mt-0.5 inline-block">{{ $producto->numero_licencia }}</code>
                                        @elseif($producto->numero_serie)
                                            <code class="text-xs text-gray-500 bg-gray-100 px-1.5 py-0.5 rounded mt-0.5 inline-block">{{ $producto->numero_serie }}</code>
                                        @endif
                                    </td>
                                    <td class="px-2 py-1.5 text-center">
                                        @php
                                            $tipoProducto = $producto->tipo ?? 'tangible';
                                        @endphp
                                        @if($tipoProducto === 'intangible')
                                            <div class="flex flex-col items-center gap-0.5">
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                                                    <i class="fas fa-cloud mr-0.5 text-xs"></i>Intangible
                                                </span>
                                                @if($producto->tipo_licencia)
                                                    @switch($producto->tipo_licencia)
                                                        @case('concurrente')
                                                            <small class="text-xs text-gray-600">
                                                                <i class="fas fa-users mr-0.5 text-xs"></i>Concurrente
                                                            </small>
                                                            @break
                                                        @case('named_user')
                                                            <small class="text-xs text-gray-600">
                                                                <i class="fas fa-user mr-0.5 text-xs"></i>Named User
                                                            </small>
                                                            @break
                                                        @case('dispositivo')
                                                            <small class="text-xs text-gray-600">
                                                                <i class="fas fa-desktop mr-0.5 text-xs"></i>Dispositivo
                                                            </small>
                                                            @break
                                                    @endswitch
                                                @endif
                                            </div>
                                        @else
                                            <div class="flex justify-center">
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                                    <i class="fas fa-box mr-0.5 text-xs"></i>Tangible
                                                </span>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-2 py-1.5 text-center">
                                        @if($producto->categoria)
                                            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                                {{ $producto->categoria->nombre }}
                                            </span>
                                        @else
                                            <span class="text-xs text-gray-400">Sin categoría</span>
                                        @endif
                                    </td>
                                    <td class="px-2 py-1.5 text-center">
                                        @if($producto->precio_compra)
                                            <span class="text-xs font-semibold text-gray-900">${{ number_format($producto->precio_compra, 0, ',', '.') }}</span>
                                        @else
                                            <span class="text-xs text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-2 py-1.5 text-center">
                                        @php
                                            // Verificar si es producto intangible (licencia)
                                            $esIntangible = ($producto->tipo ?? 'tangible') === 'intangible';
                                            
                                            if ($esIntangible) {
                                                // LÃ“GICA PARA LICENCIAS
                                                if ($producto->tipo_licencia === 'concurrente') {
                                                    // Licencia concurrente: múltiples usuarios simultáneos
                                                    $usuariosPermitidos = $producto->usuarios_permitidos ?? 0;
                                                    $usuariosAsignados = $producto->usuarios_asignados ?? 0;
                                                    $disponibles = max(0, $usuariosPermitidos - $usuariosAsignados);
                                                    $asignados = $usuariosAsignados;
                                                    $totalUnidades = $usuariosPermitidos;
                                                    $dadosDeBaja = 0; // Las licencias no se dan de baja por unidad
                                                } else {
                                                    // Licencia named_user o por dispositivo: 1 usuario por licencia
                                                    $asignadoLicencia = \App\Models\ProductoOficina::where('producto_id', $producto->id)
                                                        ->where('estado', 'activa')
                                                        ->exists();
                                                    $disponibles = $asignadoLicencia ? 0 : 1;
                                                    $asignados = $asignadoLicencia ? 1 : 0;
                                                    $totalUnidades = 1;
                                                    $dadosDeBaja = 0;
                                                }
                                            } else {
                                                // LÃ“GICA PARA PRODUCTOS TANGIBLES
                                                // Obtener todos los productos con el mismo código
                                                $todosLosProductos = collect([$producto]);
                                                if ($producto->codigo_barras) {
                                                    $todosLosProductos = \App\Models\Producto::where('codigo_barras', $producto->codigo_barras)->get();
                                                } elseif ($producto->lote) {
                                                    $todosLosProductos = \App\Models\Producto::where('lote', $producto->lote)->get();
                                                }
                                                
                                                $totalUnidades = $todosLosProductos->count();
                                                $dadosDeBaja = $todosLosProductos->where('estado', 'dado_de_baja')->count();
                                                $donados = $todosLosProductos->where('estado', 'donado')->count();
                                                
                                                // Contar asignados desde la tabla asignaciones_productos
                                                $productosIds = $todosLosProductos->pluck('id');
                                                $asignados = \App\Models\ProductoOficina::whereIn('producto_id', $productosIds)
                                                    ->where('estado', 'activa')
                                                    ->count();
                                                
                                                // Disponibles = Total - Dados de baja - Donados - Asignados
                                                $disponibles = $totalUnidades - $dadosDeBaja - $donados - $asignados;
                                            }
                                        @endphp
                                        
                                        <div class="flex flex-col items-center gap-0.5">
                                            @if($esIntangible)
                                                <!-- Visualización para LICENCIAS -->
                                                @if($producto->tipo_licencia === 'concurrente')
                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium {{ $disponibles > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                        <i class="fas fa-users mr-0.5 text-xs"></i>{{ $disponibles }}/{{ $usuariosPermitidos }}
                                                    </span>
                                                    @if($asignados > 0)
                                                        <small class="text-xs text-gray-500">{{ $asignados }} uso</small>
                                                    @endif
                                                @else
                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium {{ $disponibles > 0 ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                        <i class="fas fa-{{ $producto->tipo_licencia === 'named_user' ? 'user' : 'desktop' }} mr-0.5 text-xs"></i>
                                                        {{ $disponibles > 0 ? 'Disponible' : 'Asignada' }}
                                                    </span>
                                                @endif
                                            @else
                                                <!-- Visualización para PRODUCTOS TANGIBLES -->
                                                <div class="flex flex-wrap items-center justify-center gap-0.5">
                                                    @if($disponibles > 0)
                                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                                            <i class="fas fa-check-circle mr-0.5 text-xs"></i>{{ $disponibles }}
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">
                                                            <i class="fas fa-times-circle mr-0.5 text-xs"></i>0
                                                        </span>
                                                    @endif
                                                    
                                                    @if($asignados > 0)
                                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                                                            <i class="fas fa-user-check mr-0.5 text-xs"></i>{{ $asignados }}
                                                        </span>
                                                    @endif
                                                    
                                                    @if($dadosDeBaja > 0)
                                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">
                                                            <i class="fas fa-ban mr-0.5 text-xs"></i>{{ $dadosDeBaja }}
                                                        </span>
                                                    @endif
                                                    
                                                    @if($donados > 0)
                                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-purple-100 text-purple-800">
                                                            <i class="fas fa-gift mr-0.5 text-xs"></i>{{ $donados }}
                                                        </span>
                                                    @endif
                                                </div>
                                                <small class="text-xs text-gray-500 mt-0.5">Total: {{ $totalUnidades }}</small>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Controles de Paginación Inferior -->
                <div class="flex justify-center mt-3" id="paginacionContainer">
                    <nav aria-label="Paginación de productos">
                        <ul class="flex space-x-2" id="paginacion">
                            <!-- Se genera dinámicamente con JavaScript -->
                        </ul>
                    </nav>
                </div>
            @else
                <div class="text-center py-12">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-boxes text-4xl text-gray-400"></i>
                    </div>
                    <h5 class="text-lg font-semibold text-gray-600 mb-2">No hay productos disponibles</h5>
                    <p class="text-gray-500 mb-6">No hay productos con stock disponible para asignar.</p>
                    <a href="{{ route('inventario.productos.create') }}" class="inline-flex items-center bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 shadow-lg hover:shadow-xl">
                        <i class="fas fa-plus mr-2"></i>Agregar Productos
                    </a>
                </div>
            @endif
        </div>
    </div>


    </div>
    <!-- Modal de confirmación para acciones del carrito -->
    <div id="confirmarCarritoModal" class="fixed inset-0 bg-black/50 z-50 hidden" onclick="cerrarModalCarrito(event)">
        <div class="min-h-screen flex items-center justify-center p-4" onclick="event.stopPropagation()">
            <div class="w-full max-w-lg rounded-2xl bg-white shadow-2xl overflow-hidden" style="background:#ffffff;color:#0f172a;">
                <div class="px-5 py-4 text-white" style="background:linear-gradient(90deg,#1f2937 0%,#334155 100%);color:#ffffff;">
                    <h4 class="text-base font-semibold flex items-center" style="color:#ffffff;">
                        <i class="fas fa-shield-alt mr-2" style="color:#ffffff;"></i>Confirmación requerida
                    </h4>
                </div>
                <div class="p-5">
                    <p id="modal-carrito-mensaje" class="text-sm text-slate-700 mb-4"></p>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-xs text-slate-600 space-y-1">
                        <p><strong>Oficina:</strong> <span id="modal-carrito-oficina">—</span></p>
                        <p><strong>Líneas del carrito:</strong> <span id="modal-carrito-lineas">0</span></p>
                    </div>
                </div>
                <div class="px-5 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-2">
                    <button type="button" class="px-4 py-2 rounded-lg text-sm font-semibold border border-slate-300 text-slate-700 hover:bg-slate-100" onclick="cerrarModalCarrito(event)">
                        Cancelar
                    </button>
                    <button type="button" id="modal-carrito-confirmar" class="px-4 py-2 rounded-lg text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700" onclick="confirmarAccionCarrito()">
                        Confirmar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Función para cerrar alertas
    function closeAlert(alertId) {
        const alert = document.getElementById(alertId);
        if (alert) {
            alert.remove();
        }
    }

    let carritoAsignaciones = [];
    let carritoOficinaId = null;
    let accionPendienteCarrito = null;
    const LABEL_BTN_ASIGNAR_CARRITO = '<i class="fas fa-check-double mr-2"></i><span>Asignar carrito</span>';

    function cantidadReservadaEnCarrito(productoId) {
        if (!productoId) return 0;
        return carritoAsignaciones
            .filter(item => String(item.producto_id) === String(productoId))
            .reduce((acc, item) => acc + (parseInt(item.cantidad_asignada, 10) || 0), 0);
    }

    function renderCarritoAsignaciones() {
        const empty = document.getElementById('carrito-empty');
        const lista = document.getElementById('carrito-lista');
        const body = document.getElementById('carrito-body');
        const count = document.getElementById('carrito-count');
        const btnAsignar = document.getElementById('btn-asignar-carrito');
        const btnVaciar = document.getElementById('btn-vaciar-carrito');
        if (!empty || !lista || !body || !count || !btnAsignar || !btnVaciar) return;

        count.textContent = String(carritoAsignaciones.length);
        btnAsignar.disabled = carritoAsignaciones.length === 0;
        btnVaciar.classList.toggle('hidden', carritoAsignaciones.length === 0);
        if (carritoAsignaciones.length > 0 && !btnAsignar.dataset.loading) {
            btnAsignar.innerHTML = LABEL_BTN_ASIGNAR_CARRITO;
        }

        if (carritoAsignaciones.length === 0) {
            empty.classList.remove('hidden');
            lista.classList.add('hidden');
            body.innerHTML = '';
            updateStock();
            if (typeof jQuery !== 'undefined') {
                jQuery('.select2-producto').trigger('change.select2');
            }
            return;
        }

        empty.classList.add('hidden');
        lista.classList.remove('hidden');
        body.innerHTML = carritoAsignaciones.map((item, idx) => `
            <tr>
                <td class="text-slate-700">
                    <span class="font-semibold">${item.producto_nombre}</span>
                </td>
                <td class="text-center font-semibold text-slate-700">
                    <span class="inline-flex items-center rounded-full bg-blue-50 border border-blue-200 px-2 py-0.5 text-[11px] text-blue-700">${item.cantidad_asignada}</span>
                </td>
                <td class="text-slate-500">${item.observaciones ? item.observaciones : '—'}</td>
                <td class="text-right">
                    <button type="button" class="text-rose-600 hover:text-rose-700 text-xs font-semibold" onclick="quitarDelCarrito(${idx})">
                        Quitar
                    </button>
                </td>
            </tr>
        `).join('');
        updateStock();
        if (typeof jQuery !== 'undefined') {
            jQuery('.select2-producto').trigger('change.select2');
        }
    }

    function agregarAlCarrito() {
        const productoSelect = document.getElementById('producto_id');
        const oficinaSelect = document.getElementById('oficina_id');
        const cantidadInput = document.getElementById('cantidad_asignada');
        const observacionesInput = document.getElementById('observaciones');
        const stockSpan = document.getElementById('stock-disponible');

        if (!productoSelect || !oficinaSelect || !cantidadInput) return;
        if (!oficinaSelect.value) {
            mostrarAlerta('warning', 'Primero selecciona la oficina destino de la custodia.');
            return;
        }
        if (!productoSelect.value) {
            mostrarAlerta('warning', 'Selecciona un producto para agregar al carrito.');
            return;
        }

        updateStock();

        const cantidad = parseInt(cantidadInput.value || '0', 10);
        const stockOption = productoSelect.options[productoSelect.selectedIndex];
        const stockReal = parseInt(stockSpan?.dataset.stockReal || '0', 10);
        if (cantidad <= 0) {
            mostrarAlerta('warning', 'La cantidad debe ser mayor a 0.');
            return;
        }
        if (!Number.isNaN(stockReal) && cantidad > stockReal) {
            mostrarAlerta('warning', `La cantidad no puede superar el stock disponible real (${stockReal}).`);
            return;
        }

        if (carritoOficinaId && carritoOficinaId !== oficinaSelect.value) {
            mostrarAlerta('warning', 'El carrito ya tiene productos para otra oficina. Limpia el carrito o mantén la misma oficina.');
            return;
        }
        carritoOficinaId = oficinaSelect.value;

        const existenteIdx = carritoAsignaciones.findIndex(i => String(i.producto_id) === String(productoSelect.value));
        if (existenteIdx >= 0) {
            carritoAsignaciones[existenteIdx].cantidad_asignada += cantidad;
            if (observacionesInput && observacionesInput.value.trim()) {
                carritoAsignaciones[existenteIdx].observaciones = observacionesInput.value.trim();
            }
        } else {
            carritoAsignaciones.push({
                producto_id: productoSelect.value,
                producto_nombre: stockOption?.getAttribute('data-nombre') || stockOption?.textContent || 'Producto',
                cantidad_asignada: cantidad,
                observaciones: observacionesInput ? observacionesInput.value.trim() : '',
            });
        }

        if (observacionesInput) observacionesInput.value = '';
        cantidadInput.value = '1';
        if (typeof jQuery !== 'undefined' && jQuery('.select2-producto').length) {
            jQuery('.select2-producto').val(null).trigger('change');
        } else {
            productoSelect.value = '';
            updateStock();
        }
        renderCarritoAsignaciones();
        mostrarAlerta('success', 'Producto agregado al carrito.');
    }

    function quitarDelCarrito(index) {
        carritoAsignaciones.splice(index, 1);
        if (carritoAsignaciones.length === 0) {
            carritoOficinaId = null;
        }
        renderCarritoAsignaciones();
    }

    function vaciarCarritoAsignaciones() {
        if (carritoAsignaciones.length === 0) return;
        abrirModalCarrito('vaciar');
    }

    function procesarCarritoAsignaciones() {
        const oficinaSelect = document.getElementById('oficina_id');
        if (!oficinaSelect || !oficinaSelect.value || carritoAsignaciones.length === 0) {
            mostrarAlerta('warning', 'Selecciona oficina y agrega al menos un producto al carrito.');
            return;
        }
        abrirModalCarrito('asignar');
    }

    function abrirModalCarrito(tipoAccion) {
        const modal = document.getElementById('confirmarCarritoModal');
        const mensaje = document.getElementById('modal-carrito-mensaje');
        const oficinaEl = document.getElementById('modal-carrito-oficina');
        const lineasEl = document.getElementById('modal-carrito-lineas');
        const btnConfirmar = document.getElementById('modal-carrito-confirmar');
        const oficinaSelect = document.getElementById('oficina_id');
        if (!modal || !mensaje || !oficinaEl || !lineasEl || !btnConfirmar || !oficinaSelect) return;

        const opcion = oficinaSelect.options[oficinaSelect.selectedIndex];
        const nombreOficina = opcion?.getAttribute('data-nombre') || opcion?.textContent || '—';
        oficinaEl.textContent = nombreOficina;
        lineasEl.textContent = String(carritoAsignaciones.length);
        accionPendienteCarrito = tipoAccion;

        if (tipoAccion === 'vaciar') {
            mensaje.textContent = 'Vas a eliminar todas las líneas del carrito. Esta acción no se puede deshacer.';
            btnConfirmar.className = 'px-4 py-2 rounded-lg text-sm font-semibold text-white bg-rose-600 hover:bg-rose-700';
            btnConfirmar.innerHTML = '<i class="fas fa-trash mr-1"></i>Vaciar carrito';
        } else {
            mensaje.textContent = 'Se procesará la asignación masiva con todas las líneas del carrito para la oficina seleccionada.';
            btnConfirmar.className = 'px-4 py-2 rounded-lg text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700';
            btnConfirmar.innerHTML = '<i class="fas fa-check-double mr-1"></i>Confirmar asignación';
        }

        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function cerrarModalCarrito(event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        const modal = document.getElementById('confirmarCarritoModal');
        if (!modal) return;
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function confirmarAccionCarrito() {
        if (accionPendienteCarrito === 'vaciar') {
            carritoAsignaciones = [];
            carritoOficinaId = null;
            renderCarritoAsignaciones();
            mostrarAlerta('info', 'Carrito vaciado.');
            cerrarModalCarrito();
            return;
        }

        const payload = {
            oficina_id: document.getElementById('oficina_id').value,
            items: carritoAsignaciones.map(i => ({
                producto_id: i.producto_id,
                cantidad_asignada: i.cantidad_asignada,
                observaciones: i.observaciones || null,
            }))
        };

        const btn = document.getElementById('btn-asignar-carrito');
        if (btn) {
            btn.dataset.loading = '1';
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Asignando...';
        }

        fetch('{{ route("inventario.asignaciones.asignar.masivo") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        })
        .then(async response => {
            const data = await response.json();
            if (!response.ok || !data.success) {
                throw new Error(data.message || 'No fue posible procesar el carrito.');
            }
            return data;
        })
        .then(data => {
            mostrarAlerta('success', data.message || 'Asignación masiva completada.');
            carritoAsignaciones = [];
            carritoOficinaId = null;
            renderCarritoAsignaciones();
            setTimeout(() => location.reload(), 1200);
        })
        .catch(error => {
            mostrarAlerta('danger', error.message);
        })
        .finally(() => {
            if (btn) {
                delete btn.dataset.loading;
                btn.innerHTML = LABEL_BTN_ASIGNAR_CARRITO;
                btn.disabled = carritoAsignaciones.length === 0;
            }
            cerrarModalCarrito();
        });
    }

    // ============================================
    // FILTRADO, BÚSQUEDA Y PAGINACIÃ"N DE PRODUCTOS
    // ============================================
    let paginaActual = 1;
    let productosPorPagina = 20;
    let productosFiltrados = [];
    
    document.addEventListener('DOMContentLoaded', function() {
        const buscarInput = document.getElementById('buscarProducto');
        const filtroTipo = document.getElementById('filtroTipoProducto');
        const filtroDisponibilidad = document.getElementById('filtroDisponibilidad');
        const selectPorPagina = document.getElementById('productosPorPagina');
        
        // Inicializar
        filtrarYPaginar();
        renderCarritoAsignaciones();
        
        // Event listeners para filtros
        if (buscarInput) {
            buscarInput.addEventListener('keyup', function() {
                paginaActual = 1; // Resetear a primera página al buscar
                filtrarYPaginar();
            });
        }
        if (filtroTipo) {
            filtroTipo.addEventListener('change', function() {
                paginaActual = 1;
                filtrarYPaginar();
            });
        }
        if (filtroDisponibilidad) {
            filtroDisponibilidad.addEventListener('change', function() {
                paginaActual = 1;
                filtrarYPaginar();
            });
        }
        if (selectPorPagina) {
            selectPorPagina.addEventListener('change', function() {
                productosPorPagina = this.value === 'all' ? 999999 : parseInt(this.value);
                paginaActual = 1;
                filtrarYPaginar();
            });
        }
    });
    
    function filtrarYPaginar() {
        const buscarInput = document.getElementById('buscarProducto');
        const filtroTipo = document.getElementById('filtroTipoProducto');
        const filtroDisponibilidad = document.getElementById('filtroDisponibilidad');
        const productosVisiblesSpan = document.getElementById('productosVisibles');
        const totalProductosSpan = document.getElementById('totalProductos');
        const paginaInfoSpan = document.getElementById('paginaInfo');
        
        const busqueda = buscarInput ? buscarInput.value.toLowerCase() : '';
        const tipoSeleccionado = filtroTipo ? filtroTipo.value : '';
        const disponibilidadSeleccionada = filtroDisponibilidad ? filtroDisponibilidad.value : '';
        
        const todasLasFilas = document.querySelectorAll('.producto-row');
        productosFiltrados = [];
        
        // Primero filtrar todos los productos
        todasLasFilas.forEach(fila => {
            const nombre = fila.getAttribute('data-nombre');
            const codigo = fila.getAttribute('data-codigo');
            const categoria = fila.getAttribute('data-categoria');
            const tipo = fila.getAttribute('data-tipo');
            const disponible = fila.getAttribute('data-disponible');
            
            let mostrar = true;
            
            // Filtro de búsqueda
            if (busqueda) {
                const coincide = nombre.includes(busqueda) || 
                               codigo.includes(busqueda) || 
                               categoria.includes(busqueda);
                if (!coincide) mostrar = false;
            }
            
            // Filtro de tipo
            if (tipoSeleccionado && tipo !== tipoSeleccionado) {
                mostrar = false;
            }
            
            // Filtro de disponibilidad
            if (disponibilidadSeleccionada) {
                // Buscar badge de disponible en la columna de estado
                const columnaEstado = fila.querySelector('td:last-child');
                let tieneDisponible = false;
                
                if (columnaEstado) {
                    // Buscar badges verdes (disponibles) - bg-green-100 es el fondo del badge disponible
                    const badgesVerdes = columnaEstado.querySelectorAll('.bg-green-100');
                    
                    badgesVerdes.forEach(badge => {
                        const texto = badge.textContent.trim();
                        const textoLower = texto.toLowerCase();
                        
                        // Verificar si el badge indica disponibilidad
                        // Puede ser: número > 0, o texto que contenga "disponible"
                        if (textoLower.includes('disponible') || textoLower.includes('disponibles')) {
                            tieneDisponible = true;
                        } else {
                            // Si es solo un número, verificar que sea > 0
                            const numero = parseInt(texto);
                            if (!isNaN(numero) && numero > 0) {
                                // Verificar que no sea un badge de "dado de baja" (que también puede ser rojo/verde)
                                // Los badges de disponibles tienen icono fa-check-circle
                                const icono = badge.querySelector('i');
                                if (icono && (icono.classList.contains('fa-check-circle') || icono.classList.contains('fa-users'))) {
                                    tieneDisponible = true;
                                }
                            }
                        }
                    });
                    
                    // También verificar para productos intangibles usando data-disponible
                    if (tipo === 'intangible') {
                        if (disponible !== '0' && disponible !== '' && disponible !== null && disponible !== 'calculado') {
                            const disponibleNum = parseInt(disponible);
                            if (!isNaN(disponibleNum) && disponibleNum > 0) {
                                tieneDisponible = true;
                            }
                        }
                    }
                }
                
                if (disponibilidadSeleccionada === 'disponible') {
                    if (!tieneDisponible) {
                        mostrar = false;
                    }
                } else if (disponibilidadSeleccionada === 'sin_stock') {
                    if (tieneDisponible) {
                        mostrar = false;
                    }
                }
            }
            
            if (mostrar) {
                productosFiltrados.push(fila);
            }
        });
        
        // Actualizar contador total
        if (totalProductosSpan) {
            totalProductosSpan.textContent = productosFiltrados.length;
        }
        
        // Calcular paginación
        const totalPaginas = Math.ceil(productosFiltrados.length / productosPorPagina);
        
        // Asegurarse de que la página actual sea válida
        if (paginaActual > totalPaginas && totalPaginas > 0) {
            paginaActual = totalPaginas;
        }
        if (paginaActual < 1) {
            paginaActual = 1;
        }
        
        // Calcular índices
        const inicio = (paginaActual - 1) * productosPorPagina;
        const fin = inicio + productosPorPagina;
        
        // Ocultar todas las filas primero
        todasLasFilas.forEach(fila => {
            fila.style.display = 'none';
        });
        
        // Mostrar solo las filas de la página actual
        let visibles = 0;
        productosFiltrados.forEach((fila, index) => {
            if (index >= inicio && index < fin) {
                fila.style.display = '';
                visibles++;
            }
        });
        
        // Actualizar contador visible
        if (productosVisiblesSpan) {
            productosVisiblesSpan.textContent = visibles;
        }
        
        // Actualizar info de página
        if (paginaInfoSpan && productosFiltrados.length > 0) {
            const itemInicio = inicio + 1;
            const itemFin = Math.min(fin, productosFiltrados.length);
            paginaInfoSpan.textContent = `(${itemInicio}-${itemFin})`;
        } else if (paginaInfoSpan) {
            paginaInfoSpan.textContent = '';
        }
        
        // Generar controles de paginación
        generarPaginacion(totalPaginas);
    }
    
    function generarPaginacion(totalPaginas) {
        const paginacionUl = document.getElementById('paginacion');
        const paginacionContainer = document.getElementById('paginacionContainer');
        
        if (!paginacionUl) return;
        
        // Limpiar paginación
        paginacionUl.innerHTML = '';
        
        // Ocultar paginación si no hay suficientes productos
        if (totalPaginas <= 1) {
            paginacionContainer.style.display = 'none';
            return;
        }
        
        paginacionContainer.style.display = 'flex';
        
        // Botón Anterior
        const liAnterior = document.createElement('li');
        liAnterior.className = paginaActual === 1 ? 'opacity-50 cursor-not-allowed' : '';
        liAnterior.innerHTML = `
            <a class="px-3 py-2 ${paginaActual === 1 ? 'pointer-events-none' : 'hover:bg-gray-100'} rounded-lg ${paginaActual === 1 ? 'bg-gray-100 text-gray-400' : 'bg-white text-gray-700 border border-gray-300'} transition-colors duration-200" 
               href="#" onclick="cambiarPagina(${paginaActual - 1}); return false;">
                <i class="fas fa-chevron-left"></i>
            </a>
        `;
        paginacionUl.appendChild(liAnterior);
        
        // Números de página
        let paginasAMostrar = [];
        
        if (totalPaginas <= 7) {
            // Mostrar todas las páginas si son pocas
            for (let i = 1; i <= totalPaginas; i++) {
                paginasAMostrar.push(i);
            }
        } else {
            // Lógica para muchas páginas
            paginasAMostrar.push(1);
            
            if (paginaActual > 3) {
                paginasAMostrar.push('...');
            }
            
            for (let i = Math.max(2, paginaActual - 1); i <= Math.min(totalPaginas - 1, paginaActual + 1); i++) {
                if (!paginasAMostrar.includes(i)) {
                    paginasAMostrar.push(i);
                }
            }
            
            if (paginaActual < totalPaginas - 2) {
                paginasAMostrar.push('...');
            }
            
            if (!paginasAMostrar.includes(totalPaginas)) {
                paginasAMostrar.push(totalPaginas);
            }
        }
        
        paginasAMostrar.forEach(pagina => {
            const li = document.createElement('li');
            
            if (pagina === '...') {
                li.className = 'opacity-50';
                li.innerHTML = '<span class="px-3 py-2 text-gray-500">...</span>';
            } else {
                const isActive = paginaActual === pagina;
                li.innerHTML = `
                    <a class="px-3 py-2 rounded-lg transition-colors duration-200 ${isActive ? 'bg-blue-600 text-white border border-blue-600 font-semibold' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-100'}" 
                       href="#" onclick="cambiarPagina(${pagina}); return false;">
                        ${pagina}
                    </a>
                `;
            }
            
            paginacionUl.appendChild(li);
        });
        
        // Botón Siguiente
        const liSiguiente = document.createElement('li');
        liSiguiente.className = paginaActual === totalPaginas ? 'opacity-50 cursor-not-allowed' : '';
        liSiguiente.innerHTML = `
            <a class="px-3 py-2 ${paginaActual === totalPaginas ? 'pointer-events-none' : 'hover:bg-gray-100'} rounded-lg ${paginaActual === totalPaginas ? 'bg-gray-100 text-gray-400' : 'bg-white text-gray-700 border border-gray-300'} transition-colors duration-200" 
               href="#" onclick="cambiarPagina(${paginaActual + 1}); return false;">
                <i class="fas fa-chevron-right"></i>
            </a>
        `;
        paginacionUl.appendChild(liSiguiente);
    }
    
    function cambiarPagina(nuevaPagina) {
        paginaActual = nuevaPagina;
        filtrarYPaginar();
        
        // Scroll suave hasta la tabla
        const tabla = document.querySelector('.overflow-x-auto');
        if (tabla) {
            tabla.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }
    
    // Función simple para actualizar stock (descontando lo reservado en carrito)
    function updateStock() {
        var select = document.getElementById('producto_id');
        var stockSpan = document.getElementById('stock-disponible');
        var cantidadInput = document.getElementById('cantidad_asignada');
        
        if (select && stockSpan) {
            var selectedOption = select.options[select.selectedIndex];
            var stock = selectedOption ? selectedOption.getAttribute('data-stock') : null;
            
            if (stock && stock !== 'null' && stock !== '' && stock !== 'undefined') {
                var stockBase = parseInt(stock) || 0;
                var reservado = cantidadReservadaEnCarrito(select.value);
                var stockReal = Math.max(0, stockBase - reservado);
                stockSpan.textContent = stockReal;
                stockSpan.dataset.stockReal = String(stockReal);
                stockSpan.dataset.stockBase = String(stockBase);
                stockSpan.dataset.stockReservado = String(reservado);
                if (cantidadInput) {
                    cantidadInput.setAttribute('max', stockReal);
                    // Validar cantidad actual
                    validarCantidad();
                }
                
                // Mostrar fecha de vencimiento del producto
                mostrarFechaVencimientoProducto(selectedOption);
            } else {
                stockSpan.textContent = '-';
                stockSpan.dataset.stockReal = '';
                if (cantidadInput) {
                    cantidadInput.removeAttribute('max');
                }
                
                // Ocultar indicador de fecha
                ocultarFechaVencimientoProducto();
            }
        }
    }
    
    function mostrarFechaVencimientoProducto(selectedOption) {
        var fechaVencimiento = selectedOption.getAttribute('data-fecha-vencimiento');
        var indicador = document.getElementById('indicador-fecha-producto');
        var fechaSpan = document.getElementById('fecha-vencimiento-producto');
        
        if (fechaVencimiento && fechaVencimiento !== '') {
            // Convertir fecha de YYYY-MM-DD a DD/MM/YYYY
            var fecha = new Date(fechaVencimiento);
            var fechaFormateada = fecha.getDate().toString().padStart(2, '0') + '/' + 
                                 (fecha.getMonth() + 1).toString().padStart(2, '0') + '/' + 
                                 fecha.getFullYear();
            
            fechaSpan.textContent = fechaFormateada;
            indicador.classList.remove('hidden');
        } else {
            ocultarFechaVencimientoProducto();
        }
    }
    
    function ocultarFechaVencimientoProducto() {
        var indicador = document.getElementById('indicador-fecha-producto');
        if (indicador) {
            indicador.classList.add('hidden');
        }
    }
    
    function closeModalDuplicado(event) {
        event.preventDefault();
        event.stopPropagation();
        const modal = document.getElementById('confirmarAsignacionModal');
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // Función para validar cantidad
    function validarCantidad() {
        var cantidadInput = document.getElementById('cantidad_asignada');
        var stockSpan = document.getElementById('stock-disponible');
        
        if (cantidadInput && stockSpan) {
            var cantidad = parseInt(cantidadInput.value) || 0;
            var stockDisponible = parseInt(stockSpan.textContent) || 0;
            
            // Si la cantidad es mayor al stock disponible, ajustarla
            if (cantidad > stockDisponible && stockDisponible > 0) {
                cantidadInput.value = stockDisponible;
                mostrarAlerta('warning', 'La cantidad no puede ser mayor al stock disponible (' + stockDisponible + ')');
            }
            
            // Si la cantidad es 0 o negativa, establecer a 1
            if (cantidad <= 0) {
                cantidadInput.value = 1;
            }
        }
    }


    // Ejecutar cuando la página esté lista
    document.addEventListener('DOMContentLoaded', function() {
        updateStock();
        
        var select = document.getElementById('producto_id');
        var cantidadInput = document.getElementById('cantidad_asignada');
        if (select) {
            select.addEventListener('change', function() {
                updateStock();
            });
        }

        if (cantidadInput) {
            // Validar al escribir
            cantidadInput.addEventListener('input', validarCantidad);
            
            // Validar al perder el foco
            cantidadInput.addEventListener('blur', validarCantidad);
            
            // Validar al presionar Enter
            cantidadInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    validarCantidad();
                }
            });
        }

        // Interceptar el envío del formulario para verificar duplicados
        const form = document.getElementById('asignacionForm');
        if (form) {
            
            // Remover cualquier event listener existente para evitar duplicados
            form.removeEventListener('submit', handleFormSubmit);
            
            // Agregar el nuevo event listener
            form.addEventListener('submit', handleFormSubmit);
        } else {
            console.error('âŒ No se encontró el formulario con ID "asignacionForm"');
        }
    });

    // Función separada para manejar el submit del formulario
    function handleFormSubmit(e) {
        e.preventDefault();
        e.stopPropagation();
        verificarAsignacionDuplicada();
        return false;
    }

    // También ejecutar cuando la ventana esté completamente cargada
    window.addEventListener('load', function() {
        updateStock();
        
        // Verificación adicional del formulario
        const form = document.getElementById('asignacionForm');
        if (form) {
            
            // Interceptar también el evento click del botón
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    verificarAsignacionDuplicada();
                    return false;
                });
            }
        }
    });
    </script>


<!-- Modal de Confirmación para Productos Duplicados -->
<div id="confirmarAsignacionModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden overflow-y-auto" onclick="closeModalDuplicado(event)">
    <div class="flex items-center justify-center min-h-screen p-4" onclick="event.stopPropagation()">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl overflow-hidden">
            <div class="bg-gradient-to-r from-yellow-500 to-orange-500 px-6 py-4 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-white flex items-center">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Producto Ya Asignado
                </h3>
                <button type="button" onclick="closeModalDuplicado(event)" class="text-white hover:text-gray-200">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="p-6 space-y-4">
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-yellow-600 mr-2"></i>
                        <strong class="text-yellow-800">Este producto ya está asignado a la oficina seleccionada.</strong>
                    </div>
                </div>
                
                <div class="bg-gray-50 rounded-xl border border-gray-200 overflow-hidden">
                    <div class="bg-gray-100 px-4 py-3 border-b border-gray-200">
                        <h6 class="font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-box mr-2"></i>
                            Información de la Asignación Existente
                        </h6>
                    </div>
                    <div class="p-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <strong class="text-gray-700">Producto:</strong>
                                <p id="modal-producto-nombre" class="text-gray-900"></p>
                            </div>
                            <div>
                                <strong class="text-gray-700">Categoría:</strong>
                                <p id="modal-producto-categoria" class="text-gray-900"></p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <div>
                                <strong class="text-gray-700">Cantidad Actual:</strong>
                                <p id="modal-cantidad-actual" class="text-gray-900"></p>
                            </div>
                            <div>
                                <strong class="text-gray-700">Fecha Asignación:</strong>
                                <p id="modal-fecha-asignacion" class="text-gray-900"></p>
                            </div>
                        </div>
                        <div class="mt-4">
                            <strong class="text-gray-700">Última Actualización:</strong>
                            <p id="modal-fecha-actualizacion" class="text-gray-600 text-sm"></p>
                        </div>
                        <div id="modal-observaciones" class="hidden mt-4">
                            <strong class="text-gray-700">Observaciones:</strong>
                            <p id="modal-observaciones-texto" class="text-gray-900"></p>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-xl border border-gray-200 overflow-hidden">
                    <div class="bg-gray-100 px-4 py-3 border-b border-gray-200">
                        <h6 class="font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-cogs mr-2"></i>
                            ¿Qué desea hacer?
                        </h6>
                    </div>
                    <div class="p-4">
                        <p class="text-gray-600 mb-4">Seleccione una de las siguientes opciones:</p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="border-2 border-blue-500 rounded-xl overflow-hidden hover:shadow-lg transition-shadow">
                                <div class="bg-white p-6 text-center">
                                    <i class="fas fa-plus-circle text-blue-500 text-4xl mb-3"></i>
                                    <h6 class="font-semibold text-gray-900 mb-2">Aumentar Stock</h6>
                                    <p class="text-sm text-gray-600 mb-4">
                                        Sumar la nueva cantidad a la asignación existente
                                    </p>
                                    <button type="button" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-medium transition-colors" onclick="procesarOpcion('aumentar')">
                                        <i class="fas fa-plus mr-2"></i>
                                        Aumentar Stock
                                    </button>
                                </div>
                            </div>
                            <div class="border-2 border-gray-300 rounded-xl overflow-hidden hover:shadow-lg transition-shadow">
                                <div class="bg-white p-6 text-center">
                                    <i class="fas fa-layer-group text-gray-600 text-4xl mb-3"></i>
                                    <h6 class="font-semibold text-gray-900 mb-2">Agregar Separado</h6>
                                    <p class="text-sm text-gray-600 mb-4">
                                        Crear una nueva asignación independiente
                                    </p>
                                    <button type="button" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors" onclick="procesarOpcion('separado')">
                                        <i class="fas fa-layer-group mr-2"></i>
                                        Agregar Separado
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-4 flex justify-end rounded-b-2xl border-t border-gray-200">
                <button type="button" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors" onclick="closeModalDuplicado(event)">
                    <i class="fas fa-times mr-2"></i>
                    Cancelar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Variables globales para manejar la asignación duplicada
let asignacionDuplicada = null;
let opcionSeleccionada = null;

// Función para verificar si hay asignación duplicada
function verificarAsignacionDuplicada() {
    
    const form = document.getElementById('asignacionForm');
    const formData = new FormData(form);
    
    const productoId = formData.get('producto_id');
    const oficinaId = formData.get('oficina_id');

    if (!productoId || !oficinaId) {
        mostrarAlerta('warning', 'Por favor seleccione un producto y una oficina');
        return;
    }
    
    // Mostrar indicador de carga
    const submitBtn = form.querySelector('button[type="button"]');
    if (!submitBtn) {
        console.error('âŒ No se encontró el botón de submit');
        return;
    }
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Verificando...';
    submitBtn.disabled = true;
    
    // Verificar si existe asignación duplicada
    const url = '{{ route("inventario.asignaciones.verificar") }}';
    
    fetch(url, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        return response.json();
    })
    .then(data => {
        
        // Restaurar botón
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        
        if (data.existe) {
            // Mostrar modal de confirmación
            mostrarModalConfirmacion(data.asignacion);
        } else {
            // No hay duplicado, proceder con asignación normal
            procesarAsignacionNormal();
        }
    })
    .catch(error => {
        console.error('âŒ Error completo:', error);
        // Restaurar botón
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        mostrarAlerta('danger', 'Error al verificar la asignación: ' + error.message);
    });
}

// Función para procesar asignación normal (sin duplicados)
function procesarAsignacionNormal() {
    const form = document.getElementById('asignacionForm');
    const formData = new FormData(form);
    
    // Agregar indicador de asignación normal
    formData.append('aumentar_stock', '0');
    
    // Enviar el formulario
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Mostrar mensaje de éxito con alerta de Bootstrap
            mostrarAlerta('success', data.message);
            // Recargar después de 1.5 segundos para que se vea el mensaje
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            // Mostrar error
            mostrarAlerta('danger', data.message || 'Error desconocido');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        mostrarAlerta('danger', 'Error al procesar la asignación: ' + error.message);
    });
}

// Función para mostrar el modal de confirmación
function mostrarModalConfirmacion(asignacion) {
    asignacionDuplicada = asignacion;
    
    // Llenar la información en el modal
    document.getElementById('modal-producto-nombre').textContent = asignacion.producto.nombre;
    document.getElementById('modal-producto-categoria').textContent = asignacion.producto.categoria;
    document.getElementById('modal-cantidad-actual').textContent = asignacion.cantidad_asignada;
    document.getElementById('modal-fecha-asignacion').textContent = asignacion.fecha_asignacion;
    document.getElementById('modal-fecha-actualizacion').textContent = asignacion.fecha_actualizacion || 'No disponible';
    
    // Mostrar observaciones si existen
    if (asignacion.observaciones) {
        document.getElementById('modal-observaciones').style.display = 'block';
        document.getElementById('modal-observaciones-texto').textContent = asignacion.observaciones;
    } else {
        document.getElementById('modal-observaciones').style.display = 'none';
    }
    
    // Mostrar el modal
    const modal = document.getElementById('confirmarAsignacionModal');
    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

// Función para procesar la opción seleccionada
function procesarOpcion(opcion) {
    opcionSeleccionada = opcion;
    
    if (opcion === 'aumentar') {
        // Procesar como aumento de stock
        procesarAsignacion(true);
    } else if (opcion === 'separado') {
        // Procesar como asignación separada
        procesarAsignacion(false);
    }
    
    // Cerrar el modal
    const modal = document.getElementById('confirmarAsignacionModal');
    modal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}
// Función para procesar la asignación con la opción seleccionada
function procesarAsignacion(aumentarStock) {
    const form = document.getElementById('asignacionForm');
    const formData = new FormData(form);
    
    // Agregar la opción seleccionada
    formData.append('aumentar_stock', aumentarStock ? '1' : '0');
    
    if (aumentarStock && asignacionDuplicada) {
        // Agregar el ID de la asignación existente
        formData.append('asignacion_existente_id', asignacionDuplicada.id);
    }
    
    // Enviar el formulario
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Mostrar mensaje de éxito con alerta de Bootstrap
            mostrarAlerta('success', data.message);
            // Recargar después de 1.5 segundos para que se vea el mensaje
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            // Mostrar error
            mostrarAlerta('danger', data.message || 'Error desconocido');
        }
    })
    .catch(error => {
        console.error('âŒ Error completo:', error);
        mostrarAlerta('danger', 'Error al procesar la asignación: ' + error.message);
    });
}

// Función para mostrar alertas dinámicas
function mostrarAlerta(tipo, mensaje) {
    const alertContainer = document.getElementById('alert-container');
    const colores = {
        'success': { bg: 'bg-green-50', border: 'border-green-400', text: 'text-green-800', icon: 'text-green-400' },
        'danger': { bg: 'bg-red-50', border: 'border-red-400', text: 'text-red-800', icon: 'text-red-400' },
        'warning': { bg: 'bg-yellow-50', border: 'border-yellow-400', text: 'text-yellow-800', icon: 'text-yellow-400' },
        'info': { bg: 'bg-blue-50', border: 'border-blue-400', text: 'text-blue-800', icon: 'text-blue-400' }
    };
    const iconos = {
        'success': 'fa-check-circle',
        'danger': 'fa-exclamation-circle',
        'warning': 'fa-exclamation-triangle',
        'info': 'fa-info-circle'
    };
    
    const estilo = colores[tipo] || colores.info;
    
    const alerta = document.createElement('div');
    alerta.className = `${estilo.bg} border-l-4 ${estilo.border} p-4 mb-4 rounded-r-lg`;
    alerta.setAttribute('role', 'alert');
    alerta.innerHTML = `
        <div class="flex items-center">
            <i class="fas ${iconos[tipo] || 'fa-info-circle'} ${estilo.icon} mr-3"></i>
            <p class="${estilo.text} font-medium flex-1">${mensaje}</p>
            <button type="button" onclick="this.closest('.border-l-4').remove()" class="${estilo.icon} hover:opacity-70">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>
    `;
    
    alertContainer.appendChild(alerta);
    
    // Hacer scroll hasta la alerta
    alerta.scrollIntoView({ behavior: 'smooth', block: 'center' });
    
    // Auto-eliminar la alerta después de 5 segundos
    setTimeout(() => {
        alerta.remove();
    }, 5000);
}
</script>

@endsection

@push('styles')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
    .asignar-page {
        width: 100%;
        max-width: none;
        margin-inline: 0;
    }
    .asignar-page .asignar-hero {
        position: relative;
        z-index: 0;
        overflow: hidden;
        border: 1px solid rgb(191 219 254 / 0.45);
        box-shadow: 0 14px 40px -18px rgb(30 64 175 / 0.55);
    }
    .asignar-page .asignar-hero::after {
        content: "";
        position: absolute;
        right: -2.5rem;
        top: -2.5rem;
        width: 11rem;
        height: 11rem;
        border-radius: 9999px;
        background: rgb(255 255 255 / 0.15);
        filter: blur(2px);
        pointer-events: none;
    }
    .asignar-page .asignar-card {
        position: relative;
        z-index: 0;
        border-color: rgb(226 232 240);
        box-shadow: 0 8px 28px -18px rgb(15 23 42 / 0.45);
    }
    .asignar-page .asignar-card .bg-gradient-to-r.from-blue-500.to-indigo-600,
    .asignar-page .asignar-card .bg-gradient-to-r.from-indigo-500.to-purple-600 {
        background-image: linear-gradient(to right, rgb(30 64 175), rgb(67 56 202));
    }
    .asignar-page .asignar-card .bg-blue-50 {
        background-color: rgb(248 250 252);
        border-color: rgb(219 234 254);
    }
    .asignar-page input:not([type="checkbox"]):not([type="radio"]),
    .asignar-page select,
    .asignar-page textarea {
        border-color: rgb(203 213 225) !important;
        border-radius: 0.75rem !important;
        font-size: 0.875rem;
        transition: border-color .2s ease, box-shadow .2s ease, background-color .2s ease;
    }
    .asignar-page input:focus,
    .asignar-page select:focus,
    .asignar-page textarea:focus {
        border-color: rgb(59 130 246) !important;
        box-shadow: 0 0 0 3px rgb(59 130 246 / 0.12) !important;
    }
    .asignar-page table {
        border-collapse: separate;
        border-spacing: 0;
    }
    .asignar-page thead tr {
        background: linear-gradient(to right, rgb(248 250 252), rgb(241 245 249)) !important;
    }
    .asignar-page thead th {
        font-size: 0.72rem !important;
        letter-spacing: 0.02em;
        color: rgb(71 85 105) !important;
        border-bottom: 1px solid rgb(226 232 240);
    }
    .asignar-page tbody td {
        border-bottom: 1px solid rgb(241 245 249);
    }
    .asignar-page tbody tr:hover {
        background-color: rgb(239 246 255);
    }
    .asignar-page .bg-green-100,
    .asignar-page .bg-yellow-100,
    .asignar-page .bg-red-100,
    .asignar-page .bg-purple-100 {
        border: 1px solid rgb(226 232 240 / 0.85);
    }
    .asignar-page #paginacion a {
        min-width: 2.1rem;
        text-align: center;
        font-size: 0.8rem;
        border-radius: 0.6rem !important;
    }
    .asignar-page .bg-gradient-to-r.from-blue-600.to-indigo-600:hover,
    .asignar-page .bg-gradient-to-r.from-blue-500.to-blue-600:hover {
        filter: saturate(1.08) brightness(0.98);
    }
    .asignar-page .carrito-tabla tbody tr td {
        border-top: 1px solid rgb(241 245 249);
        padding: 0.55rem 0.65rem;
    }
    .asignar-page .carrito-tabla tbody tr:hover {
        background-color: rgb(248 250 252);
    }
    @media (max-width: 1024px) {
        .asignar-page .asignar-hero h1 {
            font-size: 1.6rem;
        }
    }

    /* Estilos mejorados para Select2 con Tailwind */
    .select2-container--default .select2-selection--single {
        height: 42px !important;
        border: 1px solid #d1d5db !important;
        border-radius: 0.75rem !important;
        padding: 0 !important;
        display: flex !important;
        align-items: center !important;
        background: white !important;
        transition: all 0.2s ease !important;
    }
    .select2-container--default .select2-selection--single:hover {
        border-color: #9ca3af !important;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1) !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: normal !important;
        padding-left: 1rem !important;
        padding-right: 3.5rem !important;
        display: flex !important;
        align-items: center !important;
        height: 100% !important;
        color: #111827 !important;
        font-size: 0.875rem !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100% !important;
        right: 0.75rem !important;
        top: 0 !important;
        width: 20px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow b {
        top: 50% !important;
        transform: translateY(-50%) !important;
        border-color: #6b7280 transparent transparent transparent !important;
        border-width: 5px 4px 0 4px !important;
    }
    /* Mover el botón de limpiar (X) a la derecha */
    .select2-container--default .select2-selection--single .select2-selection__clear {
        position: absolute !important;
        right: 2.5rem !important;
        left: auto !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        cursor: pointer !important;
        font-weight: bold !important;
        color: #9ca3af !important;
        font-size: 1.125rem !important;
        width: 20px !important;
        height: 20px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 50% !important;
        transition: all 0.2s ease !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__clear:hover {
        color: #ef4444 !important;
        background-color: #fee2e2 !important;
    }
    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
        outline: none !important;
    }
    .select2-dropdown {
        border: 1px solid #e5e7eb !important;
        border-radius: 0.75rem !important;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
        margin-top: 4px !important;
        overflow: hidden !important;
    }
    .select2-results__option {
        padding: 0.5rem 0.75rem !important;
        transition: all 0.15s ease !important;
        border-bottom: 1px solid #f3f4f6 !important;
        font-size: 0.875rem !important;
    }
    .select2-results__option:last-child {
        border-bottom: none !important;
    }
    .select2-results__option--highlighted {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
        color: white !important;
    }
    .select2-results__option--highlighted .select2-badge {
        background-color: rgba(255, 255, 255, 0.25) !important;
        color: white !important;
        border-color: rgba(255, 255, 255, 0.4) !important;
    }
    .select2-results__option--highlighted .select2-result-rut {
        color: rgba(255, 255, 255, 0.9) !important;
    }
    .select2-results__option--highlighted .select2-result-name {
        color: white !important;
    }
    .select2-search--dropdown {
        padding: 0.5rem !important;
        background: #f9fafb !important;
        border-bottom: 1px solid #e5e7eb !important;
    }
    .select2-search--dropdown .select2-search__field {
        border: 1px solid #d1d5db !important;
        border-radius: 0.5rem !important;
        padding: 0.5rem 0.625rem !important;
        font-size: 0.875rem !important;
        transition: all 0.2s ease !important;
    }
    .select2-search--dropdown .select2-search__field:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
        outline: none !important;
    }
    /* Ocultar opciones deshabilitadas en Select2 */
    .select2-results__option[aria-disabled="true"] {
        display: none !important;
    }
    .select2-results__option[disabled] {
        display: none !important;
    }
    /* Estilos para badges en Select2 - más compactos */
    .select2-badge {
        display: inline-flex !important;
        align-items: center !important;
        padding: 0.125rem 0.375rem !important;
        border-radius: 0.25rem !important;
        font-size: 0.6875rem !important;
        font-weight: 500 !important;
        margin-left: 0.375rem !important;
        white-space: nowrap !important;
        line-height: 1.2 !important;
    }
    .select2-badge-departamento {
        background-color: #dbeafe !important;
        color: #1e40af !important;
        border: 1px solid #93c5fd !important;
    }
    .select2-badge-oficina {
        background-color: #fef3c7 !important;
        color: #92400e !important;
        border: 1px solid #fde68a !important;
    }
    .select2-result-text {
        display: flex !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 0.375rem !important;
        line-height: 1.3 !important;
    }
    .select2-result-name {
        font-weight: 500 !important;
        color: inherit !important;
        font-size: 0.875rem !important;
    }
    .select2-result-rut {
        color: #6b7280 !important;
        font-size: 0.75rem !important;
        font-weight: 400 !important;
        font-family: 'Courier New', monospace !important;
        letter-spacing: 0.025em !important;
    }
    /* Asegurar visibilidad del RUT en estado destacado */
    .select2-results__option--highlighted .select2-result-rut {
        color: rgba(255, 255, 255, 0.95) !important;
        opacity: 1 !important;
        font-weight: 500 !important;
    }
    /* Mejorar el espaciado entre elementos */
    .select2-result-text > span {
        display: inline-flex !important;
        align-items: center !important;
    }
    
    /* Estilos para tabla compacta de productos */
    .producto-row td {
        vertical-align: middle !important;
    }
    
    /* Reducir altura de filas de tabla */
    table.text-sm tbody tr {
        line-height: 1.3 !important;
    }
    
    /* Badges más compactos en la tabla */
    table.text-sm .inline-flex {
        line-height: 1.2 !important;
    }
</style>
@endpush

@push('scripts')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Inicializar Select2 para el campo de producto
    $('.select2-producto').select2({
        placeholder: 'Escribe para buscar producto...',
        allowClear: true,
        language: {
            noResults: function() {
                return "No se encontraron productos";
            },
            searching: function() {
                return "Buscando...";
            }
        },
        width: '100%',
        // Template para mostrar opciones de productos con mejor formato
        templateResult: function(data) {
            if (!data.id) {
                return data.text;
            }
            
            var $option = $(data.element);
            var nombre = $option.data('nombre') || '';
            var categoria = $option.data('categoria') || '';
            var codigo = $option.data('codigo') || '';
            var productoId = $option.data('producto-id') || data.id || '';
            var stockBase = parseInt($option.data('stock') || '0', 10);
            var reservado = cantidadReservadaEnCarrito(data.id);
            var stockReal = Math.max(0, (isNaN(stockBase) ? 0 : stockBase) - reservado);
            
            if (!nombre && data.text) {
                // Si no hay datos, usar el texto original
                return data.text;
            }
            
            var $container = $('<div class="select2-result-text"></div>');
            
            if (nombre) {
                $container.append($('<span class="select2-result-name"></span>').text(nombre));
            }

            if (productoId) {
                $container.append($('<span class="select2-badge select2-badge-departamento"></span>').text('ID #' + productoId));
            }

            if (codigo) {
                $container.append($('<span class="select2-badge select2-badge-departamento"></span>').text(codigo));
            }
            
            if (categoria) {
                $container.append($('<span class="select2-badge select2-badge-departamento"></span>').text(categoria));
            }
            
            $container.append(
                $('<span class="select2-badge select2-badge-oficina"></span>')
                    .text('Stock real: ' + stockReal)
                    .css({
                        'background-color': stockReal > 0 ? '#fef3c7' : '#fee2e2',
                        'color': stockReal > 0 ? '#92400e' : '#991b1b',
                        'border-color': stockReal > 0 ? '#fde68a' : '#fecaca'
                    })
            );
            
            return $container.length ? $container : data.text;
        },
        templateSelection: function(data) {
            if (!data.id) {
                return data.text;
            }
            
            var $option = $(data.element);
            var nombre = $option.data('nombre') || '';
            var codigo = $option.data('codigo') || '';
            var productoId = $option.data('producto-id') || data.id || '';
            
            if (!nombre && data.text) {
                var parts = data.text.split(' · ');
                nombre = parts.length >= 3 ? parts.slice(2, -1).join(' · ') : (parts[0] || data.text);
            }

            if (productoId && codigo) {
                return 'ID #' + productoId + ' · ' + codigo + ' · ' + (nombre || data.text);
            }
            
            return nombre || data.text;
        }
    });
    
    function actualizarFiltrosOficinas() {
        var departamentoSeleccionado = String($('#filtro_departamento').val() || '');
        var $select = $('#oficina_id');
        var oficinaSeleccionada = String($select.val() || '');
        var limpiarSeleccion = false;

        $select.find('option').each(function() {
            var $option = $(this);
            var optionValue = String($option.val() || '');
            if (!optionValue) {
                return;
            }

            var departamentoOption = String($option.attr('data-departamento') || '');
            var visible = !departamentoSeleccionado || departamentoOption === departamentoSeleccionado;
            $option.prop('disabled', !visible);

            if (!visible && oficinaSeleccionada && optionValue === oficinaSeleccionada) {
                limpiarSeleccion = true;
            }
        });

        if (limpiarSeleccion) {
            $select.val(null).trigger('change');
        }

        if ($('.select2-oficina').length) {
            $('.select2-oficina').trigger('change.select2');
        }
    }

    $('.select2-oficina').select2({
        placeholder: 'Escribe para buscar oficina...',
        allowClear: true,
        language: {
            noResults: function() {
                return "No se encontraron oficinas";
            },
            searching: function() {
                return "Buscando...";
            }
        },
        width: '100%',
        templateResult: function(data) {
            if (!data.id) {
                return data.text;
            }

            if (!data.element) {
                return data.text;
            }

            var $option = $(data.element);
            var nombre = $option.attr('data-nombre') || '';
            var departamento = $option.attr('data-departamento-nombre') || '';
            var encargado = $option.attr('data-encargado-nombre') || '';

            if (!nombre && data.text) {
                nombre = data.text;
            }

            var $container = $('<div class="select2-result-text"></div>');

            if (nombre) {
                $container.append($('<span class="select2-result-name"></span>').text(nombre));
            }

            if (departamento || encargado) {
                var $badgesRow = $('<span></span>').css({
                    'display': 'inline-flex',
                    'align-items': 'center',
                    'gap': '0.25rem',
                    'margin-left': '0.5rem'
                });

                if (departamento) {
                    $badgesRow.append($('<span class="select2-badge select2-badge-departamento"></span>').text(departamento));
                }

                if (encargado) {
                    $badgesRow.append($('<span class="select2-badge select2-badge-oficina"></span>').text(encargado));
                }

                $container.append($badgesRow);
            }

            if ($container.children().length === 0) {
                return data.text;
            }

            return $container;
        },
        templateSelection: function(data) {
            if (!data.id) {
                return data.text;
            }

            if (!data.element) {
                return data.text;
            }

            var $option = $(data.element);
            var nombre = $option.attr('data-nombre') || '';
            if (!nombre && data.text) {
                nombre = data.text;
            }

            return nombre || data.text;
        }
    });

    $('#filtro_departamento').on('change', function() {
        actualizarFiltrosOficinas();
    });

    actualizarFiltrosOficinas();

    $('.select2-producto').on('change', function() {
        updateStock();
    });
});
</script>
@endpush



