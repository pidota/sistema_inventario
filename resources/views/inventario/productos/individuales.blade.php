@extends('layouts.inventario')

@section('title', 'Productos por categoría')
@section('page-title', 'Productos por categoría')
@section('page-description', 'Explora el inventario por categoría, con búsqueda y filtros para localizar cada unidad.')

@section('content')
    <!-- Breadcrumb -->
    @if(isset($categoriaActual))
        <nav class="mb-6">
            <ol class="flex items-center space-x-2 text-sm text-gray-500">
                <li>
                    <a href="{{ route('inventario.productos.individuales') }}" class="text-blue-600 hover:text-blue-800 transition-colors duration-200">
                        <i class="fas fa-folder mr-1"></i>Todas las Categorías
                    </a>
                </li>
                <li class="flex items-center">
                    <svg class="w-4 h-4 mx-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    <span class="text-gray-900 font-medium">{{ $categoriaActual->nombre ?? 'Sin Categoría' }}</span>
                </li>
            </ol>
        </nav>
    @endif

    <!-- Header Profesional -->
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-8 mb-8 border border-blue-100">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2 flex items-center">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mr-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
            @if(request('codigo'))
                Productos con Código {{ request('codigo') }}
            @elseif(isset($categoriaActual))
                Categoría {{ $categoriaActual->nombre ?? 'Sin Categoría' }}
            @else
                Productos por categoría
            @endif
                </h1>
            @if(request('codigo') || isset($categoriaActual))
                <p class="text-lg text-gray-600 flex items-center">
                    <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
            @if(request('codigo'))
                        Todas las unidades con el código de barras: <span class="font-mono bg-blue-100 text-blue-800 px-2 py-1 rounded">{{ request('codigo') }}</span>
            @else
                Productos de la categoría {{ $categoriaActual->nombre ?? 'sin categoría' }}
            @endif
                </p>
            @endif
        </div>
            <div class="flex items-center space-x-3">
            @if(request('codigo'))
                    <a href="{{ route('inventario.productos.individuales') }}" class="bg-white border-2 border-blue-200 text-blue-600 hover:bg-blue-50 hover:border-blue-300 font-medium py-3 px-6 rounded-xl transition-all duration-200 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Limpiar Filtro
                    </a>
                    <a href="{{ route('inventario.productos.index') }}" class="bg-white border-2 border-gray-200 text-gray-600 hover:bg-gray-50 hover:border-gray-300 font-medium py-3 px-6 rounded-xl transition-all duration-200 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Volver
                </a>
            @elseif(isset($categoriaActual) && $categoriaActual)
                @php
                    $urlCrear = route('inventario.productos.create') . '?categoria_id=' . $categoriaActual->id;
                @endphp
                    <a href="{{ $urlCrear }}" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white hover:from-blue-600 hover:to-blue-700 font-medium py-3 px-6 rounded-xl transition-all duration-200 flex items-center shadow-lg hover:shadow-xl">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Agregar producto a {{ $categoriaActual->nombre }}
                    </a>
                    <a href="{{ route('inventario.productos.individuales') }}" class="bg-white border-2 border-gray-200 text-gray-600 hover:bg-gray-50 hover:border-gray-300 font-medium py-3 px-6 rounded-xl transition-all duration-200 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Volver a Categorías
                </a>
            @else
                    <a href="{{ route('inventario.categorias.create', ['return' => request()->getRequestUri()]) }}" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white hover:from-blue-600 hover:to-blue-700 font-medium py-3 px-6 rounded-xl transition-all duration-200 flex items-center shadow-lg hover:shadow-xl">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        Crear categoría
                    </a>
                    <a href="{{ route('inventario.productos.index') }}" class="bg-white border-2 border-gray-200 text-gray-600 hover:bg-gray-50 hover:border-gray-300 font-medium py-3 px-6 rounded-xl transition-all duration-200 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Volver
                </a>
            @endif
            </div>
        </div>
    </div>


    <!-- Panel de Estadísticas -->
    @if(isset($estadisticas) && isset($categoriaActual))
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-8">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
            </div>
                <h3 class="text-xl font-semibold text-gray-900">Estadísticas de la categoría {{ $categoriaActual->nombre }}</h3>
            </div>
            <div class="overflow-x-auto pb-1">
                <div class="flex flex-nowrap gap-3 w-full" style="display:flex;flex-wrap:nowrap;gap:0.75rem;width:100%;">
                    <!-- Total Productos -->
                <div class="flex-1 min-w-[170px] bg-gradient-to-br from-blue-100 to-blue-200 rounded-xl p-6 text-center border border-blue-300">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-blue-700 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <div class="text-2xl font-bold text-blue-800 mb-1">{{ $estadisticas['total_productos'] }}</div>
                    <div class="text-sm text-blue-700 font-medium">Total</div>
                    </div>
                    
                    <!-- Disponibles -->
                <div class="flex-1 min-w-[170px] bg-gradient-to-br from-green-100 to-green-200 rounded-xl p-6 text-center border border-green-300">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-600 to-green-700 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="text-2xl font-bold text-green-800 mb-1">{{ $estadisticas['disponibles'] }}</div>
                    <div class="text-sm text-green-700 font-medium">Disponibles</div>
                    </div>

                    <!-- Pendiente de decreto -->
                <div class="flex-1 min-w-[170px] bg-gradient-to-br from-indigo-100 to-indigo-200 rounded-xl p-6 text-center border border-indigo-300">
                    <div class="w-12 h-12 bg-gradient-to-br from-indigo-600 to-indigo-700 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M9 8h6m2 12H7a2 2 0 01-2-2V6a2 2 0 012-2h6.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V18a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div class="text-2xl font-bold text-indigo-800 mb-1">{{ $estadisticas['pendientes_decreto'] ?? 0 }}</div>
                    <div class="text-sm text-indigo-700 font-medium">Pendiente decreto</div>
                    </div>
                    
                    <!-- Asignados -->
                <div class="flex-1 min-w-[170px] bg-gradient-to-br from-orange-100 to-orange-200 rounded-xl p-6 text-center border border-orange-300">
                    <div class="w-12 h-12 bg-gradient-to-br from-teal-600 to-teal-700 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <div class="text-2xl font-bold text-teal-800 mb-1">{{ $estadisticas['asignados'] }}</div>
                    <div class="text-sm text-teal-700 font-medium">Asignados</div>
                    </div>

                    <!-- Reingresados -->
                <div class="flex-1 min-w-[170px] rounded-xl p-6 text-center border" style="background: linear-gradient(135deg, #ecfeff 0%, #cffafe 100%); border-color: #67e8f9;">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center mx-auto mb-4" style="background: linear-gradient(135deg, #0891b2 0%, #0e7490 100%);">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h5M20 20v-5h-5M4.58 9A8 8 0 0119 11M19.42 15A8 8 0 015 13"></path>
                        </svg>
                    </div>
                    <div class="text-2xl font-bold mb-1" style="color:#0e7490;">{{ $estadisticas['reingresados'] ?? 0 }}</div>
                    <div class="text-sm font-medium" style="color:#155e75;">Reingresados</div>
                    </div>

                    <!-- Donados -->
                <div class="flex-1 min-w-[170px] bg-gradient-to-br from-purple-100 to-purple-200 rounded-xl p-6 text-center border border-purple-300">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-600 to-purple-700 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                    </div>
                    <div class="text-2xl font-bold text-purple-800 mb-1">{{ $estadisticas['donados'] ?? 0 }}</div>
                    <div class="text-sm text-purple-700 font-medium">Donados</div>
                    </div>

                    <!-- Rematados -->
                <div class="flex-1 min-w-[170px] rounded-xl p-6 text-center border" style="background: linear-gradient(135deg, #ffe4e6 0%, #fecdd3 100%); border-color: #fda4af;">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center mx-auto mb-4" style="background: linear-gradient(135deg, #e11d48 0%, #be123c 100%);">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h10M7 12h6m-2 5h2M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"></path>
                        </svg>
                    </div>
                    <div class="text-2xl font-bold mb-1" style="color:#881337;">{{ $estadisticas['rematados'] ?? 0 }}</div>
                    <div class="text-sm font-medium" style="color:#9f1239;">Rematados</div>
                    </div>

                    <!-- Pendiente decreto de baja -->
                <div class="flex-1 min-w-[170px] bg-gradient-to-br from-orange-100 to-orange-200 rounded-xl p-6 text-center border border-orange-300">
                    <div class="w-12 h-12 bg-gradient-to-br from-orange-600 to-orange-700 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-file-signature text-white text-xl"></i>
                    </div>
                    <div class="text-2xl font-bold text-orange-900 mb-1">{{ $estadisticas['pendientes_decreto_baja'] ?? 0 }}</div>
                    <div class="text-sm text-orange-800 font-medium">Pend. decreto baja</div>
                    </div>

                    
                    <!-- Dados de Baja -->
                <div class="flex-1 min-w-[170px] bg-gradient-to-br from-red-100 to-red-200 rounded-xl p-6 text-center border border-red-300">
                    <div class="w-12 h-12 bg-gradient-to-br from-red-600 to-red-700 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                    <div class="text-2xl font-bold text-red-800 mb-1">{{ $estadisticas['dados_de_baja'] }}</div>
                    <div class="text-sm text-red-700 font-medium">Bajas definitivas</div>
                    </div>
                    
                    <!-- Valor Total -->
                </div>
            </div>
        </div>
    @endif


    @if(isset($categoriaActual))
        <!-- Vista de Productos de una Categoría Específica -->
        @if($productos->count() > 0)
            <!-- Barra de Acciones Masivas -->
            <div id="bulkActions" class="bg-white rounded-xl shadow-lg border border-gray-200 p-6 mb-6">
                <div class="flex justify-between items-center">
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center">
                            <input class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2" type="checkbox" id="selectAllCards">
                            <label class="ml-2 text-sm font-semibold text-gray-700" for="selectAllCards">
                                    Seleccionar Todos
                                </label>
                            </div>
                        <span class="bg-blue-100 text-blue-800 text-sm font-medium px-3 py-1 rounded-full" id="selectedCount">0 productos seleccionados</span>
                        <button type="button" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-200 flex items-center" onclick="eliminarSeleccionados()">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Eliminar Seleccionados
                            </button>
                    </div>
                </div>
            </div>

            <!-- Vista de Productos en Tarjetas -->
            @if(($vista ?? request('vista', 'cards')) == 'cards')
                <div class="row">
                    @foreach($productos as $producto)
                        <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                            <div class="card h-100 producto-card-modern" style="transition: all 0.3s ease; border: none; border-radius: 12px; overflow: hidden;">
                                <!-- Header con gradiente -->
                                <div class="card-header-modern d-flex justify-content-between align-items-center" 
                                     style="background: linear-gradient(135deg, {{ ($producto->tipo ?? 'tangible') == 'tangible' ? '#667eea 0%, #764ba2 100%' : '#f093fb 0%, #f5576c 100%' }}); color: white; padding: 1rem;">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3" style="background: rgba(255,255,255,0.2); border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-{{ ($producto->tipo ?? 'tangible') == 'tangible' ? 'box' : 'cloud' }} fa-lg"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ Str::limit($producto->nombre, 20) }}</div>
                                            <small class="opacity-75">ID: {{ $producto->id }}</small>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge" style="background: rgba(255,255,255,0.3); color: white; border: 1px solid rgba(255,255,255,0.5);">
                                            {{ \App\Support\ProductoEstado::label($producto->estadoOperativoEfectivo()) }}
                                        </span>
                                        <div class="form-check">
                                            <input class="form-check-input producto-checkbox" type="checkbox" value="{{ $producto->id }}" id="producto_{{ $producto->id }}" style="transform: scale(1.2);">
                                        </div>
                                    </div>
                                </div>

                                <!-- Body con mejor diseño -->
                                <div class="card-body" style="padding: 1.5rem;">
                                    <!-- Información específica del tipo -->
                                    @if(($producto->tipo ?? 'tangible') == 'intangible')
                                        @if($producto->nro_licencia)
                                            <div class="info-item mb-3">
                                                <div class="d-flex align-items-center mb-1">
                                                    <i class="fas fa-key text-info me-2"></i>
                                                    <small class="text-muted fw-bold">Número de Licencia</small>
                                                </div>
                                                <div class="bg-light p-2 rounded" style="font-family: monospace; font-size: 0.9rem;">
                                                    {{ $producto->nro_licencia }}
                                                </div>
                                            </div>
                                        @endif
                                        
                                        @if($producto->tipo_licencia == 'concurrente' && $producto->usuarios_permitidos)
                                            <div class="info-item mb-3">
                                                <div class="d-flex align-items-center justify-content-between">
                                                    <span class="badge bg-info d-flex align-items-center">
                                                        <i class="fas fa-users me-1"></i>
                                                        Licencia Concurrente
                                                    </span>
                                                    <span class="badge bg-primary">{{ $producto->usuarios_permitidos }} usuarios</span>
                                                </div>
                                            </div>
                                        @endif
                                    @else
                                        @if($producto->codigo_barras)
                                            <div class="info-item mb-3">
                                                <div class="d-flex align-items-center mb-1">
                                                    <i class="fas fa-barcode text-primary me-2"></i>
                                                    <small class="text-muted fw-bold">Código de Barras</small>
                                                </div>
                                                <div class="bg-light p-2 rounded" style="font-family: monospace; font-size: 0.9rem;">
                                                    {{ $producto->codigo_barras }}
                                                </div>
                                            </div>
                                        @endif
                                        
                                        @if($producto->tieneNumeroSerieRealVisible())
                                            <div class="info-item mb-3">
                                                <div class="d-flex align-items-center mb-1">
                                                    <i class="fas fa-hashtag text-secondary me-2"></i>
                                                    <small class="text-muted fw-bold">Número de Serie</small>
                                                </div>
                                                <div class="bg-light p-2 rounded" style="font-family: monospace; font-size: 0.9rem;">
                                                    {{ $producto->numeroSerieParaMostrar() }}
                                                </div>
                                            </div>
                                        @endif
                                    @endif

                                    <!-- Precio destacado -->
                                    @if($producto->precio_compra)
                                        <div class="price-section mb-3 p-3 rounded" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div>
                                                    <small class="opacity-75">Precio de Compra</small>
                                                    <div class="fw-bold fs-5">${{ number_format($producto->precio_compra, 0, ',', '.') }}</div>
                                                </div>
                                                <i class="fas fa-dollar-sign fa-2x opacity-50"></i>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Categoría -->
                                    @if($producto->categoria)
                                        <div class="category-section mb-3">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-tag text-primary me-2"></i>
                                                <span class="badge bg-primary bg-opacity-10 text-light border border-primary">
                                                    {{ $producto->categoria->nombre }}
                                                </span>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                <!-- Footer con botones mejorados -->
                                <div class="card-footer" style="background: #f8f9fa; border-top: 1px solid #e9ecef; padding: 1rem;">
                                    <div class="d-flex justify-content-between">
                                        <a href="{{ route('inventario.productos.show-individual', $producto->id) }}" 
                                           class="inventario-btn inventario-btn-outline inventario-btn-sm d-flex align-items-center" title="Ver detalles">
                                            <i class="fas fa-eye me-1"></i>
                                            <span class="d-none d-sm-inline">Ver</span>
                                        </a>
                                        <a href="{{ route('inventario.productos.edit', $producto->id) }}?retorno={{ urlencode(request()->fullUrl()) }}" 
                                           class="inventario-btn inventario-btn-warning inventario-btn-sm d-flex align-items-center" title="Editar">
                                            <i class="fas fa-edit me-1"></i>
                                            <span class="d-none d-sm-inline">Editar</span>
                                        </a>
                                        <button type="button" class="inventario-btn inventario-btn-danger inventario-btn-sm d-flex align-items-center" 
                                                onclick="confirmarEliminacion({{ $producto->id }}, '{{ $producto->nombre }}')" title="Eliminar">
                                            <i class="fas fa-trash me-1"></i>
                                            <span class="d-none d-sm-inline">Eliminar</span>
                                        </button>
                                        <button type="button" class="inventario-btn inventario-btn-info inventario-btn-sm d-flex align-items-center" 
                                                onclick="mostrarVistaRapida({{ $producto->id }})" title="Vista rápida">
                                            <i class="fas fa-info-circle me-1"></i>
                                            <span class="d-none d-sm-inline">Info</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Paginación -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $productos->appends(request()->query())->links() }}
                </div>
            @else
                <!-- Vista de Lista -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                    <!-- Header de la tabla -->
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mr-3">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">Lista de Productos</h3>
                                    <p class="text-sm text-gray-600">{{ $productos->total() }} productos encontrados</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Filtros dentro de la tabla (solo vista general) -->
                    @if(!isset($categoriaActual))
                    <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                        <form id="filtrosForm" method="GET" action="{{ isset($categoriaActual) ? route('inventario.productos.por-categoria', $categoriaActual->id ?? 0) : route('inventario.productos.individuales') }}">
                            <div class="flex items-center mb-3">
                                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center mr-2">
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.207A1 1 0 013 6.5V4z"></path>
                                    </svg>
                                </div>
                                <h4 class="text-sm font-semibold text-gray-700">Filtros de Búsqueda</h4>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-3 items-end">
                                <div>
                                    <label for="searchInput" class="block text-xs font-medium text-gray-700 mb-1">
                                        <i class="fas fa-search text-blue-500 mr-1"></i>Buscar
                                    </label>
                                    <input type="text" 
                                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200" 
                                           id="searchInput" name="search" 
                                           value="{{ request('search') }}" 
                                           placeholder="{{ isset($categoriaActual) ? 'Buscar en ' . $categoriaActual->nombre . '...' : 'Nombre, código, licencia...' }}"
                                           onkeyup="debounceFiltrar()">
                                </div>
                                
                                @if(!isset($categoriaActual))
                                <!-- Solo mostrar filtro de categoría cuando NO estamos en una categoría específica -->
                                <div>
                                    <label for="categoria_filtro" class="block text-xs font-medium text-gray-700 mb-1">
                                        <i class="fas fa-folder text-blue-500 mr-1"></i>Categoría
                                    </label>
                                    <select class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200" 
                                            id="categoria_filtro" name="categoria_filtro" onchange="filtrarEnTiempoReal()">
                                        <option value="">Todas las categorías</option>
                                        <option value="0" {{ request('categoria_filtro') == '0' ? 'selected' : '' }}>Sin Categoría</option>
                                        @foreach($categorias as $categoria)
                                            <option value="{{ $categoria->id }}" {{ request('categoria_filtro') == $categoria->id ? 'selected' : '' }}>
                                                {{ $categoria->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @endif
                                
                                <div>
                                    <label for="estado" class="block text-xs font-medium text-gray-700 mb-1">
                                        <i class="fas fa-flag text-blue-500 mr-1"></i>Estado
                                    </label>
                                    <select class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200" 
                                            id="estado" name="estado" onchange="filtrarEnTiempoReal()">
                                        <option value="">Todos los estados</option>
                                        <option value="disponible" {{ request('estado') == 'disponible' ? 'selected' : '' }}>Disponible</option>
                                        <option value="pendiente_decreto_alta" {{ request('estado') == 'pendiente_decreto_alta' ? 'selected' : '' }}>Pendiente decreto alta</option>
                                        <option value="asignado" {{ request('estado') == 'asignado' ? 'selected' : '' }}>Asignado</option>
                                        <option value="donado" {{ request('estado') == 'donado' ? 'selected' : '' }}>Donado</option>
                                        <option value="rematado" {{ request('estado') == 'rematado' ? 'selected' : '' }}>Rematado</option>
                                        <option value="vencido" {{ request('estado') == 'vencido' ? 'selected' : '' }}>Vencido</option>
                                        <option value="dado_de_baja" {{ request('estado') == 'dado_de_baja' ? 'selected' : '' }}>Dado de Baja</option>
                                        <option value="pendiente_decreto_baja" {{ request('estado') == 'pendiente_decreto_baja' ? 'selected' : '' }}>Pendiente decreto de baja</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="proveedor_id" class="block text-xs font-medium text-gray-700 mb-1">
                                        <i class="fas fa-truck text-blue-500 mr-1"></i>Proveedor
                                    </label>
                                    <select class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                                            id="proveedor_id" name="proveedor_id">
                                        <option value="">Todos los proveedores</option>
                                        @foreach($proveedores as $proveedor)
                                            <option value="{{ $proveedor->id }}" {{ (string)request('proveedor_id') === (string)$proveedor->id ? 'selected' : '' }}>
                                                {{ $proveedor->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="tipo" class="block text-xs font-medium text-gray-700 mb-1">
                                        <i class="fas fa-layer-group text-blue-500 mr-1"></i>Tipo
                                    </label>
                                    <select class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                                            id="tipo" name="tipo">
                                        <option value="">Todos</option>
                                        <option value="tangible" {{ request('tipo') == 'tangible' ? 'selected' : '' }}>Tangible</option>
                                        <option value="intangible" {{ request('tipo') == 'intangible' ? 'selected' : '' }}>Intangible</option>
                                        <option value="vehiculo" {{ request('tipo') == 'vehiculo' ? 'selected' : '' }}>Vehículo</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="tipo_licencia" class="block text-xs font-medium text-gray-700 mb-1">
                                        <i class="fas fa-key text-blue-500 mr-1"></i>Licencia
                                    </label>
                                    <select class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                                            id="tipo_licencia" name="tipo_licencia">
                                        <option value="">Todas</option>
                                        <option value="named_user" {{ request('tipo_licencia') == 'named_user' ? 'selected' : '' }}>Named user</option>
                                        <option value="concurrente" {{ request('tipo_licencia') == 'concurrente' ? 'selected' : '' }}>Concurrente</option>
                                        <option value="dispositivo" {{ request('tipo_licencia') == 'dispositivo' ? 'selected' : '' }}>Dispositivo</option>
                                    </select>
                                </div>
                                <div class="flex gap-2">
                                    <div class="flex-1">
                                        <label for="sort" class="block text-xs font-medium text-gray-700 mb-1">
                                            <i class="fas fa-sort text-blue-500 mr-1"></i>Ordenar por
                                        </label>
                                        <select class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200" 
                                                id="sort" name="sort" onchange="filtrarEnTiempoReal()">
                                            <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Fecha Creación</option>
                                            <option value="nombre" {{ request('sort') == 'nombre' ? 'selected' : '' }}>Nombre</option>
                                            <option value="codigo_barras" {{ request('sort') == 'codigo_barras' ? 'selected' : '' }}>Código</option>
                                            <option value="precio_compra" {{ request('sort') == 'precio_compra' ? 'selected' : '' }}>Precio</option>
                                            <option value="estado" {{ request('sort') == 'estado' ? 'selected' : '' }}>Estado</option>
                                        </select>
                                    </div>
                                    <div class="flex-1">
                                        <label for="direction" class="block text-xs font-medium text-gray-700 mb-1">Dirección</label>
                                        <select class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                                                id="direction" name="direction">
                                            <option value="desc" {{ request('direction', 'desc') == 'desc' ? 'selected' : '' }}>Descendente</option>
                                            <option value="asc" {{ request('direction') == 'asc' ? 'selected' : '' }}>Ascendente</option>
                                        </select>
                                    </div>
                                    <div class="flex items-end">
                                        <button type="submit"
                                                class="bg-blue-600 text-white hover:bg-blue-700 font-medium py-2 px-4 rounded-lg transition-all duration-200 flex items-center text-sm whitespace-nowrap">
                                            <i class="fas fa-filter mr-1"></i>
                                            Aplicar
                                        </button>
                                    </div>
                                    <div class="flex items-end">
                                        <a href="{{ isset($categoriaActual) ? route('inventario.productos.por-categoria', $categoriaActual->id ?? 0) : route('inventario.productos.individuales') }}" 
                                           class="border-2 border-gray-200 text-gray-600 hover:bg-gray-50 hover:border-gray-300 font-medium py-2 px-4 rounded-lg transition-all duration-200 flex items-center text-sm whitespace-nowrap">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            Limpiar
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    @endif
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white">
                            <thead class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Seleccionar
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                        </svg>
                                        ID
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                        </svg>
                                        Nombre
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                        </svg>
                                        Tipo
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"></path>
                                        </svg>
                                        Estado
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            @if(isset($categoriaActual))
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            @else
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                            @endif
                                        </svg>
                                        @if(isset($categoriaActual))
                                            Vida útil
                                        @else
                                            Categoría
                                        @endif
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Código / Licencia
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                        </svg>
                                        Precio
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-wider">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        Acciones
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($productos as $producto)
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="flex justify-center">
                                            <input type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2 producto-checkbox table-checkbox" value="{{ $producto->id }}" id="producto_{{ $producto->id }}">
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            {{ $producto->id }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            @if(($producto->tipo ?? 'tangible') == 'tangible')
                                                <svg class="w-5 h-5 text-blue-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                                </svg>
                                            @else
                                                <svg class="w-5 h-5 text-purple-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path>
                                                </svg>
                                            @endif
                                            <div class="text-sm font-medium text-gray-900">{{ Str::limit($producto->nombre, 30) }}</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if(($producto->tipo ?? 'tangible') == 'tangible')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                Tangible
                                        </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                Intangible
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            // Verificar si el producto está realmente asignado
                                            $estaAsignado = \App\Models\ProductoOficina::where('producto_id', $producto->id)
                                                ->where('estado', 'activa')
                                                ->exists();
                                            
                                            // Verificar si el producto está vencido
                                            $estaVencido = false;
                                            $tipoProducto = ($producto->tipo ?? 'tangible');
                                            if ($tipoProducto === 'intangible') {
                                                $fechaVencimiento = $producto->fecha_vencimiento_licencia;
                                            } else {
                                                $fechaVencimiento = $producto->fecha_vencimiento;
                                            }
                                            
                                            if ($fechaVencimiento && \Carbon\Carbon::parse($fechaVencimiento)->isPast()) {
                                                $estaVencido = true;
                                            }
                                            
                                            // Determinar el estado real
                                            if ($producto->estado === 'pendiente_decreto_alta') {
                                                $estadoBadge = 'bg-sky-100 text-sky-800';
                                                $estadoTexto = 'Pendiente decreto alta';
                                            } elseif ($producto->estado === 'donado') {
                                                $estadoBadge = 'bg-blue-100 text-blue-800';
                                                $estadoTexto = 'Donado';
                                            } elseif ($producto->estado === 'rematado') {
                                                $estadoBadge = 'bg-fuchsia-100 text-fuchsia-800';
                                                $estadoTexto = 'Rematado';
                                            } elseif ($producto->estado === 'pendiente_decreto_baja') {
                                                $estadoBadge = 'bg-orange-100 text-orange-900';
                                                $estadoTexto = 'Pendiente decreto baja';
                                            } elseif ($producto->estado === 'dado_de_baja') {
                                                $estadoBadge = 'bg-red-100 text-red-800';
                                                $estadoTexto = 'Dado de Baja';
                                            } elseif ($estaVencido) {
                                                $estadoBadge = 'bg-orange-100 text-orange-800';
                                                $estadoTexto = 'Vencido';
                                            } elseif ($estaAsignado) {
                                                $estadoBadge = 'bg-yellow-100 text-yellow-800';
                                                $estadoTexto = 'Asignado';
                                            } else {
                                                $estadoBadge = 'bg-green-100 text-green-800';
                                                $estadoTexto = 'Disponible';
                                            }
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $estadoBadge }}">
                                            {{ $estadoTexto }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if(isset($categoriaActual))
                                            @php
                                                $vidaMesesRef = $producto->vidaUtilMesesEfectiva();
                                                $vidaLinea = $vidaMesesRef !== null
                                                    ? $vidaMesesRef . ' meses (ref.)'
                                                    : 'Sin vida útil de referencia';
                                            @endphp
                                            <div class="text-xs space-y-1 max-w-[14rem]">
                                                <div class="font-medium text-slate-800">{{ $vidaLinea }}</div>
                                                @if(($producto->tipo ?? 'tangible') === 'intangible')
                                                    <div class="text-slate-600">{{ $producto->resumenVencimientoLicenciaListado() }}</div>
                                                @endif
                                            </div>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                                {{ $producto->categoria->nombre ?? 'Sin categoría' }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if(($producto->tipo ?? 'tangible') == 'intangible')
                                            @if($producto->nro_licencia)
                                                <div class="text-sm">
                                                    <svg class="w-4 h-4 text-purple-500 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                                                    </svg>
                                                    <code class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-xs">{{ Str::limit($producto->nro_licencia, 20) }}</code>
                                                </div>
                                            @else
                                                <span class="text-gray-400 text-sm">Sin licencia</span>
                                            @endif
                                        @else
                                            @if($producto->codigo_barras)
                                                <div class="text-sm">
                                                    <svg class="w-4 h-4 text-blue-500 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                    <code class="bg-gray-100 text-gray-800 px-2 py-1 rounded text-xs">{{ Str::limit($producto->codigo_barras, 20) }}</code>
                                                </div>
                                            @else
                                                <span class="text-gray-400 text-sm">Sin código de barras</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($producto->precio_compra)
                                            <div class="text-center">
                                                <span class="text-sm font-semibold text-green-600">${{ number_format($producto->precio_compra, 0, ',', '.') }}</span>
                                            </div>
                                        @else
                                            <span class="text-gray-400 text-sm">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ route('inventario.productos.show-individual', $producto->id) }}" 
                                               class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg text-xs font-medium transition-colors duration-200 flex items-center" title="Ver detalles">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                                Ver
                                            </a>
                                            <a href="{{ route('inventario.productos.edit', $producto->id) }}?retorno={{ urlencode(request()->fullUrl()) }}" 
                                               class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-lg text-xs font-medium transition-colors duration-200 flex items-center" title="Editar">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                                Editar
                                            </a>
                                            <button type="button" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-xs font-medium transition-colors duration-200 flex items-center" 
                                                    onclick="confirmarEliminacion({{ $producto->id }}, '{{ $producto->nombre }}')" title="Eliminar">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                                Eliminar
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>

                    <!-- Paginación -->
                    <div class="bg-gray-50 px-4 py-3 border-t border-gray-200">
                        <div class="flex justify-center">
                            {{ $productos->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
            @endif
        @else
            <div class="text-center py-5">
                <div class="info-card">
                    <div class="info-body text-center">
                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No se encontraron productos</h5>
                        <p class="text-muted">
                            No hay productos en esta categoría. Intenta ajustar los filtros de búsqueda.
                        </p>
                        @php
                            $urlCrearVacio = route('inventario.productos.create') . '?categoria_id=' . $categoriaActual->id;
                        @endphp
                        <a href="{{ $urlCrearVacio }}" class="inventario-btn inventario-btn-primary">
                            <i class="fas fa-plus me-1"></i>Crear Producto en {{ $categoriaActual->nombre }}
                        </a>
                    </div>
                </div>
            </div>
        @endif
    @else
        <!-- Vista de Categorías en Tabla -->
        @if($categorias->count() > 0)
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-8">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center mr-3">
                            <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-slate-900">Categorías de productos</h3>
                            <p class="text-sm text-slate-500">Selecciona una categoría para ver sus unidades y movimientos.</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                        {{ $categorias->count() }} categorías
                    </span>
                </div>

                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 mb-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-3 items-end">
                        <div>
                            <label for="categoriaSearch" class="block text-xs font-medium text-slate-700 mb-1">Buscar categoría</label>
                            <input id="categoriaSearch" type="text"
                                   class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-slate-500"
                                   placeholder="Nombre o descripción..." oninput="filtrarCategoriasTabla()">
                        </div>
                        <div>
                            <label for="categoriaEstadoFiltro" class="block text-xs font-medium text-slate-700 mb-1">Estado</label>
                            <select id="categoriaEstadoFiltro"
                                    class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-slate-500"
                                    onchange="filtrarCategoriasTabla()">
                                <option value="">Todas</option>
                                <option value="con_disponibles">Con disponibles</option>
                                <option value="con_asignados">Con asignados</option>
                                <option value="sin_productos">Sin productos</option>
                            </select>
                        </div>
                        <div>
                            <label for="categoriaSortFiltro" class="block text-xs font-medium text-slate-700 mb-1">Ordenar por</label>
                            <select id="categoriaSortFiltro"
                                    class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-slate-500 focus:border-slate-500"
                                    onchange="filtrarCategoriasTabla()">
                                <option value="nombre_asc">Nombre (A-Z)</option>
                                <option value="nombre_desc">Nombre (Z-A)</option>
                                <option value="total_desc">Total (Mayor a menor)</option>
                                <option value="total_asc">Total (Menor a mayor)</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button type="button" onclick="limpiarFiltrosCategorias()"
                                    class="w-full border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 px-3 py-2 rounded-lg text-sm font-medium transition-colors">
                                Limpiar filtros
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                            <thead>
                            <tr class="bg-slate-50 border-b border-slate-200">
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z"></path>
                                        </svg>
                                        Nombre
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Descripción
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <div class="flex items-center justify-center">
                                        <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                        </svg>
                                        Total
                                    </div>
                                </th>
                                <th class="px-4 py-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider" style="min-width:11rem">
                                    <div class="flex flex-col items-center justify-center gap-1">
                                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 7h14M5 17h14"></path>
                                        </svg>
                                        <span class="text-[10px] font-semibold text-slate-500">Estados</span>
                                        @include('inventario.productos.partials.estados_columna_inventario', ['modo' => 'header'])
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <div class="flex items-center justify-center">
                                        <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                        </svg>
                                        Valor
                                    </div>
                                </th>
                                <th class="px-6 py-4 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <div class="flex items-center justify-center">
                                        <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        Acciones
                                    </div>
                                </th>
                                </tr>
                            </thead>
                        <tbody class="bg-white divide-y divide-slate-200">
                                @foreach($categorias as $categoria)
                                    @php
                                        // Calcular estadísticas de la categoría
                                        $productosCategoria = $categoria->productos;
                                        $totalProductos = $productosCategoria->count();
                                        $conteosCategoria = \App\Models\Producto::conteosColumnaInventario($productosCategoria);
                                        $valorTotal = $productosCategoria->sum('precio_compra');
                                    @endphp
                                <tr class="hover:bg-slate-50 transition-colors duration-200 categoria-row"
                                    data-nombre="{{ Str::lower($categoria->nombre) }}"
                                    data-descripcion="{{ Str::lower($categoria->descripcion ?? '') }}"
                                    data-total="{{ $totalProductos }}"
                                    data-disponibles="{{ $conteosCategoria['disponible'] }}"
                                    data-asignados="{{ $conteosCategoria['asignado'] }}">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center mr-3">
                                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z"></path>
                                                </svg>
                                            </div>
                                            <div>
                                                <div class="text-sm font-semibold text-gray-900">{{ $categoria->nombre }}</div>
                                            </div>
                                            </div>
                                        </td>
                                    <td class="px-6 py-4">
                                            @if($categoria->descripcion)
                                            <span class="text-sm text-gray-600">{{ Str::limit($categoria->descripcion, 50) }}</span>
                                            @else
                                            <span class="text-sm text-gray-400 italic">Sin descripción</span>
                                            @endif
                                        </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $totalProductos }}
                                        </span>
                                        </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @include('inventario.productos.partials.estados_columna_inventario', [
                                            'modo' => 'celdas',
                                            'productosColeccion' => $productosCategoria,
                                        ])
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                            @if($valorTotal > 0)
                                            <span class="text-sm font-semibold text-green-600">${{ number_format($valorTotal, 0, ',', '.') }}</span>
                                            @else
                                            <span class="text-sm text-gray-400 italic">Sin precio</span>
                                            @endif
                                        </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="flex items-center justify-center space-x-2">
                                                <a href="{{ route('inventario.productos.por-categoria', $categoria->id) }}" 
                                               class="bg-blue-100 hover:bg-blue-200 text-blue-600 hover:text-blue-700 p-2 rounded-lg transition-colors duration-200" 
                                               title="Ver productos">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                                </a>
                                                <a href="{{ route('inventario.categorias.edit', $categoria->id) }}" 
                                               class="bg-yellow-100 hover:bg-yellow-200 text-yellow-600 hover:text-yellow-700 p-2 rounded-lg transition-colors duration-200" 
                                               title="Editar categoría">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div id="categoriasEmptyState" class="hidden text-center py-6 text-sm text-gray-500">
                            No hay categorías que coincidan con los filtros aplicados.
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-12 text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No se encontraron categorías</h3>
                <p class="text-gray-600 mb-6">
                            Intenta ajustar los filtros de búsqueda o crear una nueva categoría.
                        </p>
                <a href="{{ route('inventario.categorias.create', ['return' => request()->getRequestUri()]) }}" 
                   class="bg-gradient-to-r from-blue-500 to-blue-600 text-white hover:from-blue-600 hover:to-blue-700 font-medium py-3 px-6 rounded-xl transition-all duration-200 flex items-center justify-center mx-auto w-fit shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Crear Categoría
                </a>
            </div>
        @endif
    @endif

    <!-- Modal de Confirmación de Eliminación -->
    <div id="modalEliminar" class="fixed inset-0 bg-black bg-opacity-50 z-[9999] hidden backdrop-blur-sm" onclick="closeEliminarModal()">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden w-full max-w-lg transform transition-all duration-300" onclick="event.stopPropagation()">
                <!-- Header -->
                <div class="bg-gradient-to-r from-red-500 to-red-600 text-white px-6 py-4">
                    <div class="flex items-center justify-between">
                        <h5 class="text-lg font-semibold flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 18.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                            Confirmar Eliminación
                    </h5>
                        <button type="button" class="text-white hover:text-gray-200 transition-colors duration-200" onclick="closeEliminarModal()">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                </div>
                    </div>
                
                <!-- Body -->
                <div class="p-6">
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-4 rounded-r-lg">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-yellow-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 18.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                            <strong class="text-yellow-800">¡Atención!</strong>
                            <span class="text-yellow-700 ml-1">Esta acción no se puede deshacer.</span>
                        </div>
                    </div>
                    
                    <p class="text-gray-700 mb-4">¿Estás seguro de que deseas eliminar el siguiente producto?</p>
                    
                    <div class="bg-gray-50 rounded-lg p-4 mb-4">
                        <h6 class="font-semibold text-gray-900 mb-1" id="nombreProducto"></h6>
                        <p class="text-gray-600 text-sm">ID: <span id="idProducto" class="font-mono bg-gray-200 px-2 py-1 rounded"></span></p>
                    </div>
                    
                    <div class="bg-blue-50 border-l-4 border-blue-400 p-3 rounded-r-lg">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-blue-800 text-sm">El producto será eliminado permanentemente del sistema.</span>
                </div>
                    </div>
                </div>
                
                <!-- Footer -->
                <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-3">
                    <button type="button" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors duration-200 flex items-center" onclick="closeEliminarModal()">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Cancelar
                    </button>
                    <button type="button" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors duration-200 flex items-center" id="btnConfirmarEliminar">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Eliminar Producto
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Vista Rápida -->
    <div id="modalVistaRapida" class="fixed inset-0 bg-black bg-opacity-50 z-[9999] hidden backdrop-blur-sm" onclick="closeVistaRapidaModal()">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden w-full max-w-4xl transform transition-all duration-300" onclick="event.stopPropagation()">
                <!-- Header -->
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-4">
                    <div class="flex items-center justify-between">
                        <h5 class="text-lg font-semibold flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            Vista Rápida del Producto
                    </h5>
                        <button type="button" class="text-white hover:text-gray-200 transition-colors duration-200" onclick="closeVistaRapidaModal()">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                </div>
                        </div>
                
                <!-- Body -->
                <div class="p-6" id="contenidoVistaRapida">
                    <div class="text-center py-8">
                        <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-100 rounded-full mb-4">
                            <svg class="w-6 h-6 text-blue-600 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                    </div>
                        <p class="text-gray-600 text-lg">Cargando...</p>
                        <p class="text-gray-500 text-sm mt-2">Cargando detalles del producto...</p>
                </div>
                </div>
                
                <!-- Footer -->
                <div class="bg-gray-50 px-6 py-4 flex justify-between items-center">
                    <button type="button" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors duration-200 flex items-center" onclick="closeVistaRapidaModal()">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Cerrar
                    </button>
                    <a href="#" id="btnVerDetallesCompletos" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors duration-200 flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Ver Detalles Completos
                    </a>
                </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
const rutasProductos = {
    destroy: @json(route('inventario.productos.destroy', ['producto' => '__ID__'])),
    detallesRapidos: @json(route('inventario.productos.detalles-rapidos', ['producto' => '__ID__'])),
    showIndividual: @json(route('inventario.productos.show-individual', ['producto' => '__ID__'])),
};

function urlProductoConId(template, id) {
    return template.replace('__ID__', encodeURIComponent(id));
}

// Variable para debounce
let debounceTimer;

// Función de debounce para el campo de búsqueda
function debounceFiltrar() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        filtrarEnTiempoReal();
    }, 300); // Reducido a 300ms para mejor respuesta
}

function filtrarCategoriasTabla() {
    const searchInput = document.getElementById('categoriaSearch');
    const estadoFiltro = document.getElementById('categoriaEstadoFiltro');
    const sortFiltro = document.getElementById('categoriaSortFiltro');
    const categoriasRows = Array.from(document.querySelectorAll('.categoria-row'));
    const tbody = categoriasRows.length > 0 ? categoriasRows[0].closest('tbody') : null;

    if (!searchInput || !estadoFiltro || !sortFiltro || !tbody) {
        return;
    }

    const search = searchInput.value.trim().toLowerCase();
    const estado = estadoFiltro.value;
    const sort = sortFiltro.value;

    const filtradas = categoriasRows.filter((row) => {
        const nombre = row.dataset.nombre || '';
        const descripcion = row.dataset.descripcion || '';
        const total = parseInt(row.dataset.total || '0', 10);
        const disponibles = parseInt(row.dataset.disponibles || '0', 10);
        const asignados = parseInt(row.dataset.asignados || '0', 10);

        const matchSearch = search === '' || nombre.includes(search) || descripcion.includes(search);
        let matchEstado = true;
        if (estado === 'con_disponibles') {
            matchEstado = disponibles > 0;
        } else if (estado === 'con_asignados') {
            matchEstado = asignados > 0;
        } else if (estado === 'sin_productos') {
            matchEstado = total === 0;
        }

        return matchSearch && matchEstado;
    });

    const comparators = {
        nombre_asc: (a, b) => (a.dataset.nombre || '').localeCompare(b.dataset.nombre || ''),
        nombre_desc: (a, b) => (b.dataset.nombre || '').localeCompare(a.dataset.nombre || ''),
        total_desc: (a, b) => parseInt(b.dataset.total || '0', 10) - parseInt(a.dataset.total || '0', 10),
        total_asc: (a, b) => parseInt(a.dataset.total || '0', 10) - parseInt(b.dataset.total || '0', 10),
    };
    filtradas.sort(comparators[sort] || comparators.nombre_asc);

    categoriasRows.forEach((row) => {
        row.classList.add('hidden');
    });
    filtradas.forEach((row) => {
        row.classList.remove('hidden');
        tbody.appendChild(row);
    });

    const emptyState = document.getElementById('categoriasEmptyState');
    if (emptyState) {
        emptyState.classList.toggle('hidden', filtradas.length > 0);
    }
}

function limpiarFiltrosCategorias() {
    const searchInput = document.getElementById('categoriaSearch');
    const estadoFiltro = document.getElementById('categoriaEstadoFiltro');
    const sortFiltro = document.getElementById('categoriaSortFiltro');

    if (searchInput) {
        searchInput.value = '';
    }
    if (estadoFiltro) {
        estadoFiltro.value = '';
    }
    if (sortFiltro) {
        sortFiltro.value = 'nombre_asc';
    }

    filtrarCategoriasTabla();
}

// Función para filtrado en tiempo real SIN recargar página
function filtrarEnTiempoReal() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const categoriaFiltro = document.getElementById('categoria_filtro') ? document.getElementById('categoria_filtro').value : '';
    const estadoFiltro = document.getElementById('estado').value;
    const sortFiltro = document.getElementById('sort').value;
    
    // Filtrar tabla si existe
    const tableRows = document.querySelectorAll('tbody tr');
    if (tableRows.length > 0) {
        filtrarTabla(tableRows, searchTerm, categoriaFiltro, estadoFiltro);
    }
    
    // Filtrar tarjetas si existen
    const cards = document.querySelectorAll('.producto-card-modern');
    if (cards.length > 0) {
        filtrarTarjetas(cards, searchTerm, categoriaFiltro, estadoFiltro);
    }
    
    // Actualizar contador de resultados
    actualizarContadorResultados();
}

// Función para filtrar tabla
function filtrarTabla(tableRows, searchTerm, categoriaFiltro, estadoFiltro) {
    tableRows.forEach(row => {
        let showRow = true;
        
        // Filtrar por término de búsqueda
        if (searchTerm) {
            const nombre = row.querySelector('td:nth-child(3)')?.textContent.toLowerCase() || '';
            const codigoBarras = row.querySelector('td:nth-child(7)')?.textContent.toLowerCase() || '';
            
            if (!nombre.includes(searchTerm) && !codigoBarras.includes(searchTerm)) {
                showRow = false;
            }
        }
        
        // Filtrar por categoría
        if (categoriaFiltro && showRow) {
            const categoriaText = row.querySelector('td:nth-child(6)')?.textContent.toLowerCase() || '';
            if (categoriaFiltro === '0') {
                if (!categoriaText.includes('sin categoría')) {
                    showRow = false;
                }
            }
        }
        
        // Filtrar por estado
        if (estadoFiltro && showRow) {
            const estadoText = row.querySelector('td:nth-child(5)')?.textContent.toLowerCase() || '';
            const estadoMap = {
                'disponible': 'disponible',
                'asignado': 'asignado',
                'dado_de_baja': 'dado de baja',
                'pendiente_decreto_baja': 'pendiente decreto baja',
                'donado': 'donado',
                'rematado': 'rematado',
                'pendiente_decreto_alta': 'pendiente decreto alta'
            };
            
            if (!estadoText.includes(estadoMap[estadoFiltro] || estadoFiltro)) {
                showRow = false;
            }
        }
        
        // Mostrar u ocultar la fila
        row.style.display = showRow ? '' : 'none';
    });
}

// Función para filtrar tarjetas
function filtrarTarjetas(cards, searchTerm, categoriaFiltro, estadoFiltro) {
    cards.forEach(card => {
        let showCard = true;
        
        // Filtrar por término de búsqueda
        if (searchTerm) {
            const nombre = card.querySelector('.fw-bold')?.textContent.toLowerCase() || '';
            const codigoBarras = card.querySelector('.badge.bg-secondary')?.textContent.toLowerCase() || '';
            
            if (!nombre.includes(searchTerm) && !codigoBarras.includes(searchTerm)) {
                showCard = false;
            }
        }
        
        // Filtrar por estado
        if (estadoFiltro && showCard) {
            const estadoText = card.querySelector('.badge')?.textContent.toLowerCase() || '';
            const estadoMap = {
                'disponible': 'disponible',
                'asignado': 'asignado',
                'dado_de_baja': 'dado de baja',
                'pendiente_decreto_baja': 'pendiente decreto baja',
                'donado': 'donado',
                'rematado': 'rematado',
                'pendiente_decreto_alta': 'pendiente decreto alta'
            };
            
            if (!estadoText.includes(estadoMap[estadoFiltro] || estadoFiltro)) {
                showCard = false;
            }
        }
        
        // Mostrar u ocultar la tarjeta
        card.style.display = showCard ? '' : 'none';
    });
}

// Función para actualizar el contador de resultados visibles (eliminada)
// La información de resultados se muestra en la paginación de Laravel
function actualizarContadorResultados() {
    // Eliminar cualquier contador existente
    const contador = document.getElementById('contadorResultados');
    if (contador) {
        contador.remove();
    }
}

// Función para limpiar filtros
function limpiarFiltros() {
    // Limpiar todos los campos del formulario
    document.getElementById('searchInput').value = '';
    if (document.getElementById('categoria_filtro')) {
        document.getElementById('categoria_filtro').value = '';
    }
    document.getElementById('estado').value = '';
    document.getElementById('sort').value = 'created_at';
    
    // Mostrar todas las filas de la tabla
    const tableRows = document.querySelectorAll('tbody tr');
    tableRows.forEach(row => {
        row.style.display = '';
    });
    
    // Mostrar todas las tarjetas
    const cards = document.querySelectorAll('.producto-card-modern');
    cards.forEach(card => {
        card.style.display = '';
    });
    
    // Contador eliminado - la información se muestra en la paginación
}

// Funciones para acciones masivas
function eliminarSeleccionados() {
    const selected = document.querySelectorAll('.producto-checkbox:checked');
    if (selected.length === 0) {
        alert('Por favor selecciona al menos un producto para eliminar.');
        return;
    }
    
    if (confirm(`¿Estás seguro de que deseas eliminar ${selected.length} producto(s) seleccionado(s)?`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("inventario.productos.bulk-delete") }}';
        
        // Agregar token CSRF
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        // Agregar IDs de productos seleccionados
        selected.forEach(checkbox => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'productos[]';
            input.value = checkbox.value;
            form.appendChild(input);
        });
        
        document.body.appendChild(form);
        form.submit();
    }
}


function mostrarVistaRapida(productoId) {
    // Mostrar loading
    const modal = document.getElementById('modalVistaRapida');
    const modalBody = modal.querySelector('.modal-body');
    modalBody.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Cargando...</span>
            </div>
            <p class="mt-2">Cargando información del producto...</p>
        </div>
    `;
    
    // Mostrar modal
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    
    // Cargar datos del producto
    fetch(urlProductoConId(rutasProductos.detallesRapidos, productoId))
        .then(response => response.json())
        .then(data => {
            modalBody.innerHTML = `
                <div class="row">
                    <div class="col-md-8">
                        <!-- Header del producto -->
                        <div class="d-flex align-items-center mb-4 p-3 rounded" style="background: linear-gradient(135deg, ${(data.tipo ?? 'tangible') == 'tangible' ? '#667eea 0%, #764ba2 100%' : '#f093fb 0%, #f5576c 100%'}); color: white;">
                            <div class="me-3" style="background: rgba(255,255,255,0.2); border-radius: 50%; width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-${(data.tipo ?? 'tangible') == 'tangible' ? 'box' : 'cloud'} fa-2x"></i>
                            </div>
                            <div>
                                <h3 class="mb-1 fw-bold">${data.nombre}</h3>
                                <div class="d-flex gap-2">
                                    <span class="badge" style="background: rgba(255,255,255,0.3); color: white; border: 1px solid rgba(255,255,255,0.5);">
                                        ${data.estado == 'disponible' ? 'Disponible' :
                                          data.estado == 'pendiente_decreto_alta' ? 'Pendiente decreto alta' :
                                          data.estado == 'asignado' ? 'Asignado' :
                                          data.estado == 'donado' ? 'Donado' :
                                          data.estado == 'rematado' ? 'Rematado' :
                                          data.estado == 'pendiente_decreto_baja' ? 'Pendiente decreto baja' :
                                          'Dado de Baja'}
                                    </span>
                                    <span class="badge" style="background: rgba(255,255,255,0.3); color: white; border: 1px solid rgba(255,255,255,0.5);">
                                        ${(data.tipo ?? 'tangible') == 'tangible' ? 'Tangible' : 'Intangible'}
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Información del producto -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card h-100">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Información Básica</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <strong class="text-primary">ID del Producto:</strong>
                                            <div class="mt-1">
                                                <span class="badge bg-primary">${data.id}</span>
                                            </div>
                                        </div>
                                        ${data.codigo_barras ? `
                                        <div class="mb-3">
                                            <strong class="text-primary">Código de Barras:</strong>
                                            <div class="mt-1">
                                                <code class="bg-light p-2 rounded d-block">${data.codigo_barras}</code>
                                            </div>
                                        </div>
                                        ` : ''}
                                        ${data.numero_serie ? `
                                        <div class="mb-3">
                                            <strong class="text-primary">Número de Serie:</strong>
                                            <div class="mt-1">
                                                <code class="bg-light p-2 rounded d-block">${data.numero_serie}</code>
                                            </div>
                                        </div>
                                        ` : ''}
                                        ${data.nro_licencia ? `
                                        <div class="mb-3">
                                            <strong class="text-primary">Número de Licencia:</strong>
                                            <div class="mt-1">
                                                <code class="bg-light p-2 rounded d-block">${data.nro_licencia}</code>
                                            </div>
                                        </div>
                                        ` : ''}
                                        ${data.precio_compra ? `
                                        <div class="mb-3">
                                            <strong class="text-primary">Precio de Compra:</strong>
                                            <div class="mt-1">
                                                <span class="badge bg-success fs-6">$${Math.floor(data.precio_compra).toLocaleString()}</span>
                                            </div>
                                        </div>
                                        ` : ''}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card h-100">
                                    <div class="card-header bg-info text-white">
                                        <h6 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Categoría y Ubicación</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <strong class="text-info">Categoría:</strong>
                                            <div class="mt-1">
                                                <span class="badge bg-info">${data.categoria || 'Sin categoría'}</span>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <strong class="text-info">Proveedor:</strong>
                                            <div class="mt-1">${data.proveedor || 'Sin proveedor'}</div>
                                        </div>
                                        <div class="mb-3">
                                            <strong class="text-info">Departamento:</strong>
                                            <div class="mt-1">${data.departamento || 'Sin departamento'}</div>
                                        </div>
                                        <div class="mb-3">
                                            <strong class="text-info">Oficina:</strong>
                                            <div class="mt-1">${data.oficina || 'Sin oficina'}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Estadísticas</h6>
                            </div>
                            <div class="card-body text-center">
                                <div class="mb-4">
                                    <div class="d-flex align-items-center justify-content-center mb-2">
                                        <i class="fas fa-building fa-2x text-success me-3"></i>
                                        <div>
                                            <div class="h3 mb-0 fw-bold text-success">${data.usuarios_asignados || 0}</div>
                                            <small class="text-muted">Asignaciones activas a oficina</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        })
        .catch(error => {
            modalBody.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Error al cargar la información del producto. Por favor, intenta nuevamente.
                </div>
            `;
        });
}

// Funcionalidad de selección masiva
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar contador de resultados
    actualizarContadorResultados();
    const selectAllCheckbox = document.getElementById('selectAll');
    const selectAllCardsCheckbox = document.getElementById('selectAllCards');
    const productCheckboxes = document.querySelectorAll('.producto-checkbox');
    const bulkActions = document.getElementById('bulkActions');
    const selectedCount = document.getElementById('selectedCount');
    

    // Función para actualizar el contador
    function updateBulkActions() {
        const selected = document.querySelectorAll('.producto-checkbox:checked');
        const count = selected.length;
        
        // Actualizar contador
        selectedCount.textContent = `${count} producto${count > 1 ? 's' : ''} seleccionado${count > 1 ? 's' : ''}`;
        
        // Actualizar estado de "Seleccionar todos" (vista de lista)
        if (selectAllCheckbox) {
            selectAllCheckbox.checked = count === productCheckboxes.length;
            selectAllCheckbox.indeterminate = count > 0 && count < productCheckboxes.length;
        }
        
        // Actualizar estado de "Seleccionar Todos" (vista de tarjetas)
        if (selectAllCardsCheckbox) {
            selectAllCardsCheckbox.checked = count === productCheckboxes.length;
            selectAllCardsCheckbox.indeterminate = count > 0 && count < productCheckboxes.length;
        }
        
        // Agregar/quitar clase 'selected' a las cards
        productCheckboxes.forEach(checkbox => {
            const card = checkbox.closest('.producto-card-modern');
            if (card) {
                if (checkbox.checked) {
                    card.classList.add('selected');
                } else {
                    card.classList.remove('selected');
                }
            }
        });
    }

    // Event listener para "Seleccionar todos" (vista de lista)
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            productCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateBulkActions();
        });
    }

    // Event listener para "Seleccionar Todos" (vista de tarjetas)
    if (selectAllCardsCheckbox) {
        selectAllCardsCheckbox.addEventListener('change', function() {
            productCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateBulkActions();
        });
    }

    // Event listeners para checkboxes individuales
    productCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateBulkActions);
    });

    // Función para eliminar productos seleccionados
    window.eliminarSeleccionados = function() {
        const selected = document.querySelectorAll('.producto-checkbox:checked');
        const productIds = Array.from(selected).map(checkbox => checkbox.value);
        
        if (productIds.length === 0) {
            alert('Por favor selecciona al menos un producto para eliminar.');
            return;
        }

        const confirmMessage = `¿Estás seguro de que quieres eliminar ${productIds.length} producto${productIds.length > 1 ? 's' : ''}?\n\nEsta acción no se puede deshacer.`;
        
        if (confirm(confirmMessage)) {
            // Crear formulario para envío
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("inventario.productos.bulk-delete") }}';
            
            // Agregar token CSRF
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);
            
            // Agregar IDs de productos
            productIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'product_ids[]';
                input.value = id;
                form.appendChild(input);
            });
            
            // Agregar al DOM y enviar
            document.body.appendChild(form);
            form.submit();
        }
    };
});
let productoIdAEliminar = null;

function confirmarEliminacion(id, nombre) {
    productoIdAEliminar = id;
    document.getElementById('idProducto').textContent = id;
    document.getElementById('nombreProducto').textContent = nombre;
    
    // Mostrar modal de Tailwind CSS
    const modal = document.getElementById('modalEliminar');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeVistaRapidaModal() {
    const modal = document.getElementById('modalVistaRapida');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('btnConfirmarEliminar').addEventListener('click', function() {
        if (productoIdAEliminar) {
            // Crear formulario para enviar DELETE request
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = urlProductoConId(rutasProductos.destroy, productoIdAEliminar);
            
            // Agregar token CSRF
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);
            
            // Agregar método DELETE
            const methodField = document.createElement('input');
            methodField.type = 'hidden';
            methodField.name = '_method';
            methodField.value = 'DELETE';
            form.appendChild(methodField);
            
            // Cerrar modal antes de enviar
            closeEliminarModal();
            
            // Agregar al DOM y enviar
            document.body.appendChild(form);
            form.submit();
        }
    });

    // Actualización en tiempo real del tiempo restante
    function actualizarTiempoRestante() {
        const elementosTiempo = document.querySelectorAll('.tiempo-restante');
        
        elementosTiempo.forEach(function(elemento) {
            const fechaVencimiento = elemento.getAttribute('data-fecha-vencimiento');
            const ahora = new Date();
            const vencimiento = new Date(fechaVencimiento);
            
            // Calcular diferencia
            const diferencia = vencimiento - ahora;
            
            if (diferencia <= 0) {
                // Licencia vencida
                elemento.className = 'badge bg-danger small';
                elemento.innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i>Vencida';
                elemento.title = 'Licencia vencida';
                return;
            }
            
            // Calcular días, horas, minutos y segundos
            const dias = Math.floor(diferencia / (1000 * 60 * 60 * 24));
            const horas = Math.floor((diferencia % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutos = Math.floor((diferencia % (1000 * 60 * 60)) / (1000 * 60));
            const segundos = Math.floor((diferencia % (1000 * 60)) / 1000);
            
            // Formatear tiempo
            let tiempoFormateado;
            if (dias > 0) {
                tiempoFormateado = `${dias} días, ${horas.toString().padStart(2, '0')}:${minutos.toString().padStart(2, '0')}:${segundos.toString().padStart(2, '0')}`;
            } else {
                tiempoFormateado = `${horas.toString().padStart(2, '0')}:${minutos.toString().padStart(2, '0')}:${segundos.toString().padStart(2, '0')}`;
            }
            
            // Actualizar contenido
            const tiempoTexto = elemento.querySelector('.tiempo-texto');
            if (tiempoTexto) {
                tiempoTexto.textContent = tiempoFormateado;
            }
            
            // Actualizar tooltip
            elemento.title = `Licencia vence en: ${tiempoFormateado}`;
            
            // Cambiar color según proximidad
            if (dias === 0 && horas < 24) {
                elemento.className = 'badge bg-danger small tiempo-restante';
            } else if (dias <= 7) {
                elemento.className = 'badge bg-warning small tiempo-restante';
            } else {
                elemento.className = 'badge bg-info small tiempo-restante';
            }
        });
    }
    
    // Actualizar cada segundo
    setInterval(actualizarTiempoRestante, 1000);
    
    // Actualizar inmediatamente al cargar
    actualizarTiempoRestante();
});

// Función para vista rápida
function verDetallesRapidos(productoId) {
    const modal = document.getElementById('modalVistaRapida');
    const contenido = document.getElementById('contenidoVistaRapida');
    const btnDetalles = document.getElementById('btnVerDetallesCompletos');
    
    // Mostrar modal
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    
    // Mostrar loading
    contenido.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Cargando...</span>
            </div>
            <p class="mt-2">Cargando detalles del producto...</p>
        </div>
    `;
    
    modal.show();
    
    // Cargar datos del producto
    fetch(urlProductoConId(rutasProductos.detallesRapidos, productoId))
        .then(response => response.json())
        .then(data => {
            const producto = data.producto || {};
            const oficinas = Array.isArray(data.oficinas_asignadas) ? data.oficinas_asignadas : [];
            const historial = data.historial_stats;
            
            contenido.innerHTML = `
                <div class="vista-rapida-content">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-${(producto.tipo ?? 'tangible') == 'tangible' ? 'box' : 'cloud'} fa-2x text-${(producto.tipo ?? 'tangible') == 'tangible' ? 'primary' : 'secondary'} me-3"></i>
                                <div>
                                    <h4 class="mb-1">${producto.nombre}</h4>
                                    <span class="badge bg-${producto.estado == 'disponible' ? 'success' :
                                                                        producto.estado == 'pendiente_decreto_alta' ? 'info' :
                                                                        producto.estado == 'asignado' ? 'warning' :
                                                                        producto.estado == 'donado' ? 'primary' :
                                                                        producto.estado == 'rematado' ? 'secondary' :
                                                                        producto.estado == 'pendiente_decreto_baja' ? 'warning' :
                                                                        'danger'}">
                                        ${producto.estado == 'disponible' ? 'Disponible' :
                                          producto.estado == 'pendiente_decreto_alta' ? 'Pendiente decreto alta' :
                                          producto.estado == 'asignado' ? 'Asignado' :
                                          producto.estado == 'donado' ? 'Donado' :
                                          producto.estado == 'rematado' ? 'Rematado' :
                                          producto.estado == 'pendiente_decreto_baja' ? 'Pendiente decreto baja' :
                                          'Dado de Baja'}
                                    </span>
                                    <span class="badge bg-${(producto.tipo ?? 'tangible') == 'tangible' ? 'info' : 'secondary'} ms-2">
                                        ${(producto.tipo ?? 'tangible') == 'tangible' ? 'Tangible' : 'Intangible'}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Código/Licencia:</strong><br>
                                    <code>${(producto.tipo ?? 'tangible') == 'intangible' ? (producto.nro_licencia || 'Sin licencia') : (producto.codigo_barras || 'Sin código')}</code>
                                </div>
                                <div class="col-md-6">
                                    <strong>Precio:</strong><br>
                                    ${producto.precio_compra ? '$' + new Intl.NumberFormat('es-CL').format(producto.precio_compra) : 'Sin precio'}
                                </div>
                            </div>
                            
                            ${producto.descripcion ? `
                                <div class="mb-3">
                                    <strong>Descripción:</strong><br>
                                    <p class="text-muted mb-0">${producto.descripcion}</p>
                                </div>
                            ` : ''}
                            
                            ${(producto.tipo ?? 'tangible') == 'intangible' && producto.tipo_licencia ? `
                                <div class="alert alert-info">
                                    <strong>Tipo de Licencia:</strong> ${producto.tipo_licencia.charAt(0).toUpperCase() + producto.tipo_licencia.slice(1)}
                                    ${producto.tipo_licencia === 'concurrente' ? `
                                        <br><strong>Usuarios:</strong> ${producto.usuarios_asignados || 0} / ${producto.usuarios_permitidos}
                                    ` : ''}
                                </div>
                            ` : ''}
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">Información Adicional</h6>
                                    ${producto.marca ? `<p class="mb-1"><strong>Marca:</strong> ${producto.marca}</p>` : ''}
                                    ${producto.lote ? `<p class="mb-1"><strong>Lote:</strong> ${producto.lote}</p>` : ''}
                                    ${producto.numero_serie ? `<p class="mb-1"><strong>Serie:</strong> ${producto.numero_serie}</p>` : ''}
                                    <p class="mb-1"><strong>Agregado:</strong> ${new Date(producto.created_at).toLocaleDateString('es-CL')}</p>
                                    ${producto.categoria ? `<p class="mb-0"><strong>Categoría:</strong> ${producto.categoria.nombre}</p>` : ''}
                                </div>
                            </div>
                            
                            ${oficinas.length > 0 ? `
                                <div class="card mt-3">
                                    <div class="card-body">
                                        <h6 class="card-title">Oficinas con custodia (${oficinas.length})</h6>
                                        <div class="list-group list-group-flush">
                                            ${oficinas.slice(0, 3).map(o => `
                                                <div class="list-group-item px-0 py-1">
                                                    <small>${o.name} (${o.cantidad_asignada})</small>
                                                </div>
                                            `).join('')}
                                            ${oficinas.length > 3 ? `<small class="text-muted">... y ${oficinas.length - 3} más</small>` : ''}
                                        </div>
                                    </div>
                                </div>
                            ` : ''}
                        </div>
                    </div>
                </div>
            `;
            
            // Actualizar enlace de detalles completos
            btnDetalles.href = urlProductoConId(rutasProductos.showIndividual, productoId);
        })
        .catch(error => {
            console.error('Error:', error);
            contenido.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Error al cargar los detalles del producto. Intenta nuevamente.
                </div>
            `;
        });
}

// Mejorar funcionalidad de selección para tabla
document.addEventListener('DOMContentLoaded', function() {
    const selectAllTable = document.getElementById('selectAllTable');
    if (selectAllTable) {
        selectAllTable.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.producto-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateBulkActions();
        });
    }
    
    // Auto-submit del formulario de filtros cuando cambian los selects
    const form = document.querySelector('form[method="GET"]');
    if (form) {
        const selects = form.querySelectorAll('select');
        selects.forEach(select => {
            select.addEventListener('change', function() {
                if (this.name !== 'vista') { // No auto-submit para cambio de vista
                    form.submit();
                }
            });
        });
    }
    
    // Mejorar experiencia de filtros avanzados
    const toggleFiltros = document.querySelector('[data-bs-target="#filtrosAvanzados"]');
    if (toggleFiltros) {
        toggleFiltros.addEventListener('click', function() {
            const icon = this.querySelector('i');
            if (this.getAttribute('aria-expanded') === 'true') {
                icon.className = 'fas fa-chevron-down me-1';
            } else {
                icon.className = 'fas fa-chevron-up me-1';
            }
        });
    }
});
</script>
@endpush
