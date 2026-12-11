@extends('layouts.inventario')

@section('title', 'Información del Lote')
@section('page-title', 'Información del Lote')
@section('page-description', 'Vista detallada de todas las unidades del lote')

@section('content')
    <!-- Header Profesional -->
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-4 mb-4 border border-blue-100">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-gray-900 mb-1 flex items-center">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center mr-2">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
        </div>
                    Información del Lote
                </h1>
                <p class="text-sm text-gray-600 flex items-center">
                    <svg class="w-4 h-4 mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                    {{ $estadisticas['nombres_consolidados'] }}
                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        {{ $producto_representativo->lote }}
                    </span>
                </p>
        </div>
            <div>
                <a href="{{ route('inventario.productos.lotes') }}" class="bg-white border-2 border-blue-200 text-blue-600 hover:bg-blue-50 hover:border-blue-300 font-medium py-1.5 px-4 rounded-lg transition-all duration-200 flex items-center text-sm">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Volver
                </a>
            </div>
        </div>
    </div>

        <!-- Información General del Lote -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-4 mb-4">
        <div class="flex items-center mb-3">
            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center mr-2">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900">Información General</h3>
        </div>
        
        <!-- Estadísticas del Lote -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <div class="bg-gradient-to-br from-blue-100 to-blue-200 rounded-lg p-3 text-center border border-blue-300">
                <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg flex items-center justify-center mx-auto mb-2">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m-9 0h10a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V5a1 1 0 011-1z"></path>
                    </svg>
                </div>
                <div class="text-lg font-bold text-blue-800 mb-0.5">{{ $producto_representativo->lote }}</div>
                <div class="text-xs text-blue-700 font-medium">Código del Lote</div>
            </div>
            
            <div class="bg-gradient-to-br from-green-100 to-green-200 rounded-lg p-3 text-center border border-green-300">
                <div class="w-8 h-8 bg-gradient-to-br from-green-600 to-green-700 rounded-lg flex items-center justify-center mx-auto mb-2">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                </div>
                <div class="text-lg font-bold text-green-800 mb-0.5">{{ $unidades->groupBy('codigo_barras')->count() }}</div>
                <div class="text-xs text-green-700 font-medium">Productos Únicos</div>
                        </div>
            
            <div class="bg-gradient-to-br from-purple-100 to-purple-200 rounded-lg p-3 text-center border border-purple-300">
                <div class="w-8 h-8 bg-gradient-to-br from-purple-600 to-purple-700 rounded-lg flex items-center justify-center mx-auto mb-2">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                        </div>
                <div class="text-lg font-bold text-purple-800 mb-0.5">{{ $unidades->count() }}</div>
                <div class="text-xs text-purple-700 font-medium">Total Unidades</div>
                        </div>
                    </div>
                    
        <!-- Tabla de Productos Agrupados -->
        <div class="overflow-x-auto">
            <style>
                table.text-sm {
                    table-layout: fixed !important;
                    width: 100% !important;
                }
                table.text-sm tbody tr {
                    line-height: 1.3 !important;
                }
                table.text-sm td {
                    vertical-align: middle !important;
                    word-break: break-word !important;
                    overflow-wrap: break-word !important;
                    overflow: hidden !important;
                    text-overflow: ellipsis !important;
                }
                table.text-sm th, table.text-sm td {
                    padding: 0.75rem 1rem !important;
                }
            </style>
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                                Producto
                            </div>
                                    </th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m-9 0h10a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V5a1 1 0 011-1z"></path>
                                </svg>
                                Código
                            </div>
                                    </th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                Categoría
                            </div>
                                    </th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                </svg>
                                Proveedor
                            </div>
                                    </th>
                        <th class="px-4 py-3 text-center text-sm font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center justify-center">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                                Stock
                            </div>
                                    </th>
                        <th class="px-4 py-3 text-right text-sm font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center justify-end">
                                <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                </svg>
                                Precio
                            </div>
                                    </th>
                        <th class="px-4 py-3 text-right text-sm font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center justify-end">
                                <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                </svg>
                                Subtotal
                            </div>
                                    </th>
                        <th class="px-4 py-3 text-center text-sm font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center justify-center">
                                <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                </svg>
                                <div class="flex items-center gap-1 normal-case tracking-normal text-[11px] font-semibold text-slate-600">
                                    <span title="Di = Disponible">Di</span>
                                    <span>/</span>
                                    <span title="Pd = Pendiente decreto alta">Pd</span>
                                    <span>/</span>
                                    <span title="As = Asignado">As</span>
                                    <span>/</span>
                                    <span title="Do = Donado">Do</span>
                                    <span>/</span>
                                    <span title="Re = Remate">Re</span>
                                    <span>/</span>
                                    <span title="Db = Dado de baja">Db</span>
                                </div>
                            </div>
                                    </th>
                                </tr>
                            </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                                @php
                                    $productosAgrupados = $unidades->groupBy('codigo_barras');
                                @endphp
                                @foreach($productosAgrupados as $codigoBarras => $productosGrupo)
                                    @php
                                        $primerProducto = $productosGrupo->first();
                                        $cantidadTotal = $productosGrupo->count();
                                        $conteosGrupo = \App\Models\Producto::conteosColumnaInventario($productosGrupo);
                                        $disponibles = $conteosGrupo['disponible'];
                                        $asignados = $conteosGrupo['asignado'];
                                        $dadosBaja = $conteosGrupo['dado_de_baja'];
                                        $pendientesDecretoBaja = $conteosGrupo['pendiente_decreto_baja'];
                                        $donados = $conteosGrupo['donado'];
                                        $rematados = $conteosGrupo['rematado'];
                                        $pendientesDecreto = $conteosGrupo['pendiente_decreto_alta'];
                                    @endphp
                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                    <div class="text-sm font-medium text-gray-900">{{ $primerProducto->nombre }}</div>
                                            </div>
                                        </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <code class="text-sm bg-gray-100 text-gray-800 px-2 py-1 rounded">{{ $primerProducto->codigo_barras }}</code>
                                        </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                            @if($primerProducto->categoria)
                                    <span class="text-sm text-gray-900">{{ $primerProducto->categoria->nombre }}</span>
                                            @else
                                    <span class="text-sm text-gray-500">Sin categoría</span>
                                            @endif
                                        </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                            @php
                                                $proveedorNombre = 'Sin proveedor';
                                                if ($primerProducto->ordenCompra && $primerProducto->ordenCompra->proveedor) {
                                                    $proveedorNombre = $primerProducto->ordenCompra->proveedor->razon_social;
                                                } elseif ($primerProducto->proveedor) {
                                                    $proveedorNombre = $primerProducto->proveedor->razon_social;
                                                }
                                            @endphp
                                <span class="text-sm text-gray-900">{{ $proveedorNombre }}</span>
                                        </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                <span class="text-sm font-semibold text-gray-900">{{ $cantidadTotal }}</span>
                                        </td>
                            <td class="px-4 py-3 whitespace-nowrap text-right">
                                            @if($primerProducto->precio_compra)
                                    <div class="text-sm font-semibold text-green-600">${{ number_format($primerProducto->precio_compra, 0, ',', '.') }}</div>
                                            @else
                                    <span class="text-sm text-gray-500">-</span>
                                            @endif
                                        </td>
                            <td class="px-4 py-3 whitespace-nowrap text-right">
                                            @if($primerProducto->precio_compra)
                                    <div class="text-sm font-semibold text-green-600">${{ number_format($primerProducto->precio_compra * $cantidadTotal, 0, ',', '.') }}</div>
                                            @else
                                    <span class="text-sm text-gray-500">-</span>
                                            @endif
                                        </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                <div class="flex flex-wrap gap-1 justify-center">
                                                @if($disponibles > 0)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            {{ $disponibles }} Disp.
                                        </span>
                                                @endif
                                                @if($asignados > 0)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $asignados }} Asig.
                                        </span>
                                                @endif
                                                @if($dadosBaja > 0)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            {{ $dadosBaja }} Baja def.
                                        </span>
                                                @endif
                                                @if($pendientesDecretoBaja > 0)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-900">
                                            {{ $pendientesDecretoBaja }} Pend.dec.baja
                                        </span>
                                                @endif
                                                @if($donados > 0)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                            {{ $donados }} Don.
                                        </span>
                                                @endif
                                                @if($rematados > 0)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-fuchsia-100 text-fuchsia-800">
                                            {{ $rematados }} Re.
                                        </span>
                                                @endif
                                                @if($pendientesDecreto > 0)
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-sky-100 text-sky-800">
                                            {{ $pendientesDecreto }} Pend. dec.
                                        </span>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

    <!-- Estadísticas del Lote -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-4 mb-4">
        <div class="flex items-center mb-3">
            <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center mr-2">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900">Estadísticas</h3>
        </div>

        <div class="flex flex-nowrap gap-2 overflow-x-auto pb-1 [-webkit-overflow-scrolling:touch]">
            <!-- Total de Unidades -->
            <div class="flex-1 min-w-[5.5rem] bg-gradient-to-br from-blue-100 to-blue-200 rounded-lg p-3 text-center border border-blue-300">
                <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg flex items-center justify-center mx-auto mb-2">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <div class="text-lg font-bold text-blue-800 mb-0.5">{{ $estadisticas['total_unidades'] }}</div>
                <div class="text-xs text-blue-700 font-medium">Total</div>
                        </div>

                        <!-- Disponibles -->
            <div class="flex-1 min-w-[5.5rem] bg-gradient-to-br from-green-100 to-green-200 rounded-lg p-3 text-center border border-green-300">
                <div class="w-8 h-8 bg-gradient-to-br from-green-600 to-green-700 rounded-lg flex items-center justify-center mx-auto mb-2">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="text-lg font-bold text-green-800 mb-0.5">{{ $estadisticas['disponibles'] }}</div>
                <div class="text-xs text-green-700 font-medium">Disp.</div>
                        </div>

                        <!-- Asignados -->
            <div class="flex-1 min-w-[5.5rem] bg-gradient-to-br from-orange-100 to-orange-200 rounded-lg p-3 text-center border border-orange-300">
                <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg flex items-center justify-center mx-auto mb-2">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div class="text-lg font-bold text-orange-800 mb-0.5">{{ $estadisticas['asignados'] }}</div>
                <div class="text-xs text-orange-700 font-medium">Asig.</div>
                        </div>

            <!-- Reingresados -->
            <div class="flex-1 min-w-[5.5rem] rounded-lg p-3 text-center shadow-sm" style="background: linear-gradient(145deg, #ecfeff 0%, #cffafe 100%); border: 1px solid #67e8f9;">
                <div class="w-8 h-8 rounded-lg flex items-center justify-center mx-auto mb-2" style="background: linear-gradient(145deg, #0891b2 0%, #0e7490 100%);">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h5M20 20v-5h-5M4.58 9A8 8 0 0119 11M19.42 15A8 8 0 015 13"></path>
                    </svg>
                </div>
                <div class="text-lg font-bold mb-0.5" style="color:#0e7490;">{{ $estadisticas['reingresados'] ?? 0 }}</div>
                <div class="text-xs font-medium" style="color:#155e75;">Reing.</div>
            </div>

                        <!-- Dados de Baja -->
            <div class="flex-1 min-w-[5.5rem] bg-gradient-to-br from-red-100 to-red-200 rounded-lg p-3 text-center border border-red-300">
                <div class="w-8 h-8 bg-gradient-to-br from-red-600 to-red-700 rounded-lg flex items-center justify-center mx-auto mb-2">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                        </div>
                <div class="text-lg font-bold text-red-800 mb-0.5">{{ $estadisticas['dados_de_baja'] }}</div>
                <div class="text-xs text-red-700 font-medium">Baja def.</div>
                    </div>

            <!-- Pendientes decreto de baja -->
            <div class="flex-1 min-w-[5.5rem] bg-gradient-to-br from-orange-100 to-orange-200 rounded-lg p-3 text-center border border-orange-300">
                <div class="w-8 h-8 bg-gradient-to-br from-orange-600 to-orange-700 rounded-lg flex items-center justify-center mx-auto mb-2">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                        </div>
                <div class="text-lg font-bold text-orange-900 mb-0.5">{{ $estadisticas['pendientes_decreto_baja'] ?? 0 }}</div>
                <div class="text-xs text-orange-800 font-medium">Pend.dec.baja</div>
                    </div>

            <!-- Donados -->
            <div class="flex-1 min-w-[5.5rem] bg-gradient-to-br from-purple-100 to-purple-200 rounded-lg p-3 text-center border border-purple-300">
                <div class="w-8 h-8 bg-gradient-to-br from-purple-600 to-purple-700 rounded-lg flex items-center justify-center mx-auto mb-2">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                </div>
                <div class="text-lg font-bold text-purple-800 mb-0.5">{{ $estadisticas['donados'] ?? 0 }}</div>
                <div class="text-xs text-purple-700 font-medium">Don.</div>
            </div>

            <!-- Pendientes decreto -->
            <div class="flex-1 min-w-[5.5rem] bg-gradient-to-br from-indigo-100 to-indigo-200 rounded-lg p-3 text-center border border-indigo-300">
                <div class="w-8 h-8 bg-gradient-to-br from-indigo-600 to-indigo-700 rounded-lg flex items-center justify-center mx-auto mb-2">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <div class="text-lg font-bold text-indigo-800 mb-0.5">{{ $estadisticas['pendientes_decreto'] ?? 0 }}</div>
                <div class="text-xs text-indigo-700 font-medium">Pend. dec.</div>
            </div>

            <!-- Rematados: fondo e icono con estilos inline (visibles aunque falte utilidad en el CSS compilado) -->
            <div
                class="flex-1 min-w-[5.5rem] rounded-lg p-3 text-center shadow-sm"
                style="background: linear-gradient(145deg, #fce7f3 0%, #fbcfe8 100%); border: 1px solid #f9a8d4;"
            >
                <div
                    class="w-8 h-8 rounded-lg flex items-center justify-center mx-auto mb-2"
                    style="background: linear-gradient(145deg, #db2777 0%, #be185d 100%); box-shadow: inset 0 1px 0 rgba(255,255,255,0.2);"
                >
                    <i class="fas fa-gavel text-[11px] text-white drop-shadow-sm" aria-hidden="true"></i>
                </div>
                <div class="text-lg font-bold text-gray-900 mb-0.5">{{ $estadisticas['rematados'] ?? 0 }}</div>
                <div class="text-xs text-gray-700 font-medium">Rematados</div>
            </div>
        </div>
    </div>

    <!-- Proveedores del Lote -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-4 mb-4">
        <div class="flex items-center mb-3">
            <div class="w-8 h-8 bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg flex items-center justify-center mr-2">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900">Proveedores</h3>
                </div>
        
                    @php
                        // Obtener todos los proveedores del lote con sus cantidades
                        $proveedoresLote = [];
                        
                        foreach($unidades as $unidad) {
                            $proveedorInfo = null;
                            
                            // Intentar obtener proveedor desde orden de compra
                            if ($unidad->orden_compra_id && $unidad->ordenCompra && $unidad->ordenCompra->proveedor) {
                                $proveedorInfo = [
                                    'id' => $unidad->ordenCompra->proveedor->id,
                                    'nombre' => $unidad->ordenCompra->proveedor->razon_social,
                                    'rut' => $unidad->ordenCompra->proveedor->rut,
                                    'orden' => $unidad->ordenCompra->numero_orden,
                                    'fecha' => $unidad->ordenCompra->fecha_orden
                                ];
                            } 
                            // Intentar desde historial de compras
                            elseif ($unidad->historialCompras && $unidad->historialCompras->isNotEmpty()) {
                                $historial = $unidad->historialCompras->first();
                                if ($historial->proveedor) {
                                    $proveedorInfo = [
                                        'id' => $historial->proveedor->id,
                                        'nombre' => $historial->proveedor->razon_social,
                                        'rut' => $historial->proveedor->rut,
                                        'orden' => 'N/A',
                                        'fecha' => $historial->fecha_compra
                                    ];
                                }
                            }
                            // Fallback: proveedor directo
                            elseif ($unidad->proveedor) {
                                $proveedorInfo = [
                                    'id' => $unidad->proveedor->id,
                                    'nombre' => $unidad->proveedor->razon_social,
                                    'rut' => $unidad->proveedor->rut,
                                    'orden' => 'N/A',
                                    'fecha' => $unidad->created_at
                                ];
                            }
                            
                            if ($proveedorInfo) {
                                $key = $proveedorInfo['id'];
                                if (!isset($proveedoresLote[$key])) {
                                    $proveedoresLote[$key] = $proveedorInfo;
                                    $proveedoresLote[$key]['cantidad'] = 0;
                                    $proveedoresLote[$key]['ordenes'] = [];
                                }
                                $proveedoresLote[$key]['cantidad']++;
                                if (!in_array($proveedorInfo['orden'], $proveedoresLote[$key]['ordenes'])) {
                                    $proveedoresLote[$key]['ordenes'][] = $proveedorInfo['orden'];
                                }
                            }
                        }
                    @endphp
                    
                    @if(count($proveedoresLote) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($proveedoresLote as $prov)
                    <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-lg p-3 border border-orange-200">
                        <div class="flex items-center mb-2">
                            <div class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center mr-2">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>
                            <h4 class="text-sm font-semibold text-gray-900">Proveedor</h4>
                                        </div>
                        
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-orange-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                                <div>
                                    <div class="text-xs font-semibold text-gray-900">{{ $prov['nombre'] }}</div>
                                    <div class="text-xs text-gray-600">{{ $prov['cantidad'] }} unidad{{ $prov['cantidad'] > 1 ? 'es' : '' }}</div>
                                                </div>
                                            </div>
                            
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-orange-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                                </svg>
                                                <div>
                                    <div class="text-xs font-medium text-gray-700">RUT:</div>
                                    <div class="text-xs text-gray-600">{{ $prov['rut'] }}</div>
                                                </div>
                                            </div>
                            
                                            @if(count($prov['ordenes']) > 0 && $prov['ordenes'][0] !== 'N/A')
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 text-orange-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                                    <div>
                                        <div class="text-xs font-medium text-gray-700">Orden{{ count($prov['ordenes']) > 1 ? 'es' : '' }}:</div>
                                        <div class="text-xs text-gray-600">{{ implode(', ', array_filter($prov['ordenes'], fn($o) => $o !== 'N/A')) }}</div>
                                                    </div>
                                                </div>
                                            @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        @if(count($proveedoresLote) > 1)
                <div class="mt-3 bg-blue-50 border border-blue-200 rounded-lg p-3">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <div class="text-xs font-semibold text-blue-800">Múltiples Proveedores</div>
                            <div class="text-xs text-blue-700">
                                Este lote tiene productos de {{ count($proveedoresLote) }} proveedor{{ count($proveedoresLote) > 1 ? 'es' : '' }} diferente{{ count($proveedoresLote) > 1 ? 's' : '' }}.
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @else
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-center">
                <svg class="w-8 h-8 text-yellow-500 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 18.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
                <h3 class="text-sm font-semibold text-yellow-800 mb-1">No se encontró información de proveedores</h3>
                <p class="text-xs text-yellow-700">No se encontró información de proveedores para este lote.</p>
            </div>
        @endif
    </div>

    <!-- Tabla de Unidades Individuales -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-4 py-2 border-b border-gray-200">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center mr-2">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">Unidades Individuales</h3>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <style>
                /* Estilos para tabla de unidades individuales */
                table.text-sm tbody tr {
                    line-height: 1.5 !important;
                }
                table.text-sm td {
                    vertical-align: middle !important;
                    word-break: break-word !important;
                    overflow-wrap: break-word !important;
                    overflow: hidden !important;
                    text-overflow: ellipsis !important;
                }
                table.text-sm th, table.text-sm td {
                    padding: 0.75rem 1rem !important;
                }
            </style>
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                </svg>
                                ID
                            </div>
                                    </th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Código
                            </div>
                                    </th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                                Lote
                            </div>
                                    </th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                                </svg>
                                Estado
                            </div>
                                    </th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Ubicación
                            </div>
                                    </th>
                        <th class="px-4 py-3 text-right text-sm font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center justify-end">
                                <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                </svg>
                                Precio
                            </div>
                                    </th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                F. Creación
                            </div>
                                    </th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                Observaciones
                            </div>
                                    </th>
                        <th class="px-4 py-3 text-center text-sm font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center justify-center">
                                <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                </svg>
                                Acciones
                            </div>
                                    </th>
                                </tr>
                            </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($unidades as $unidad)
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                {{ $unidad->id }}
                            </span>
                                    </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <code class="text-sm bg-gray-100 text-gray-800 px-2 py-1 rounded">{{ $unidad->codigo_barras ?? 'N/A' }}</code>
                                    </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                                        @if($unidad->lote)
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                    {{ $unidad->lote }}
                                </span>
                                        @else
                                <span class="text-sm text-gray-500">N/A</span>
                                        @endif
                                    </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                                        @php
                                            // Verificar si el producto está realmente asignado
                                            $estaAsignado = \App\Models\ProductoOficina::where('producto_id', $unidad->id)
                                                ->where('estado', 'activa')
                                                ->exists();
                                            
                                            // Determinar el estado real
                                            if ($unidad->estado === 'dado_de_baja') {
                                                $estadoReal = 'dado_de_baja';
                                    $badgeClass = 'bg-red-100 text-red-800';
                                                $estadoTexto = 'Dado de Baja';
                                            } elseif ($unidad->estado === 'pendiente_decreto_baja') {
                                                $estadoReal = 'pendiente_decreto_baja';
                                    $badgeClass = 'bg-orange-100 text-orange-900';
                                                $estadoTexto = 'Pendiente decreto baja';
                                            } elseif ($unidad->estado === 'donado') {
                                                $estadoReal = 'donado';
                                    $badgeClass = 'bg-purple-100 text-purple-800';
                                                $estadoTexto = 'Donado';
                                            } elseif ($unidad->estado === 'rematado') {
                                                $estadoReal = 'rematado';
                                    $badgeClass = 'bg-fuchsia-100 text-fuchsia-800';
                                                $estadoTexto = 'Rematado';
                                            } elseif ($unidad->estado === 'pendiente_decreto_alta') {
                                                $estadoReal = 'pendiente_decreto_alta';
                                    $badgeClass = 'bg-sky-100 text-sky-800';
                                                $estadoTexto = 'Pendiente decreto alta';
                                            } elseif ($estaAsignado) {
                                                $estadoReal = 'asignado';
                                    $badgeClass = 'bg-yellow-100 text-yellow-800';
                                                $estadoTexto = 'Asignado';
                                            } else {
                                                $estadoReal = 'disponible';
                                    $badgeClass = 'bg-green-100 text-green-800';
                                                $estadoTexto = 'Disponible';
                                            }
                                            
                                            // Obtener ubicación física
                                            $ubicacion = $unidad->ubicacion_fisica;
                                            
                                            // Si está asignado, ubicación según oficina de custodia
                                            if ($estaAsignado) {
                                                $asignacion = \App\Models\ProductoOficina::where('producto_id', $unidad->id)
                                                    ->where('estado', 'activa')
                                                    ->with(['oficina'])
                                                    ->first();

                                                if ($asignacion && $asignacion->oficina) {
                                                    $ubicacion = 'Oficina: '.$asignacion->oficina->nombre;
                                                }
                                            }
                                        @endphp
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-sm font-medium {{ $badgeClass }}">
                                {{ $estadoTexto }}
                            </span>
                                    </td>
                        <td class="px-4 py-3">
                                        @if($estaAsignado)
                                            @php
                                                $asignacion = \App\Models\ProductoOficina::where('producto_id', $unidad->id)
                                                    ->where('estado', 'activa')
                                                    ->with(['oficina'])
                                                    ->first();
                                            @endphp
                                            @if($asignacion && $asignacion->oficina)
                                    <div class="flex flex-wrap gap-1">
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                                </svg>
                                                {{ $asignacion->oficina->nombre }}
                                                        </span>
                                                </div>
                                            @else
                                    <span class="text-sm text-gray-500">Sin ubicación</span>
                                            @endif
                                        @elseif($unidad->ubicacion_fisica)
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    {{ $unidad->ubicacion_fisica }}
                                            </span>
                                        @else
                                <span class="text-sm text-gray-500">Sin ubicación</span>
                                        @endif
                                    </td>
                        <td class="px-4 py-3 whitespace-nowrap text-right">
                            <div class="text-sm font-semibold text-green-600">${{ number_format($unidad->precio_compra, 0, ',', '.') }}</div>
                                    </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center text-sm text-gray-500">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                {{ $unidad->created_at->format('d/m/Y') }}
                            </div>
                                    </td>
                        <td class="px-4 py-3">
                                        @if($unidad->observaciones_individual)
                                <div class="text-sm text-gray-600 max-w-xs truncate" title="{{ $unidad->observaciones_individual }}">
                                    <svg class="w-4 h-4 inline mr-1 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    {{ $unidad->observaciones_individual }}
                                </div>
                                        @else
                                <span class="text-sm text-gray-500">-</span>
                                        @endif
                                    </td>
                        <td class="px-4 py-3 whitespace-nowrap text-center">
                            <div class="flex space-x-2">
                                            <a href="{{ route('inventario.productos.show-individual', $unidad) }}" 
                                   class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200"
                                   title="Ver detalles del producto individual">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                            </a>
                                            <a href="{{ route('inventario.productos.edit', $unidad) }}?retorno={{ urlencode(request()->fullUrl()) }}" 
                                   class="inline-flex items-center px-3 py-2 border border-yellow-300 shadow-sm text-sm leading-4 font-medium rounded-lg text-yellow-700 bg-yellow-50 hover:bg-yellow-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-all duration-200"
                                   title="Editar">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>
                                <button type="button" class="inline-flex items-center px-3 py-2 border border-red-300 shadow-sm text-sm leading-4 font-medium rounded-lg text-red-700 bg-red-50 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all duration-200" 
                                                    title="Eliminar esta unidad del lote"
                                                    onclick="confirmarEliminacionUnidad({{ $unidad->id }}, '{{ $unidad->numero_serie ?? 'Sin serie' }}')">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                        <td colspan="9" class="px-4 py-8 text-center">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            </div>
                            <h3 class="text-sm font-medium text-gray-900 mb-1">No se encontraron unidades individuales</h3>
                            <p class="text-xs text-gray-500">No se encontraron unidades individuales para este lote.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
        </div>
    </div>

<!-- Modal de Confirmación para Eliminar Unidad Individual -->
<div id="eliminarUnidadModal" class="fixed inset-0 bg-black bg-opacity-50 z-[9999] hidden" onclick="closeModal()">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-xl shadow-2xl border border-gray-200 overflow-hidden w-full max-w-lg" onclick="event.stopPropagation()">
            <div class="bg-red-500 text-white px-6 py-4">
                <div class="flex items-center justify-between">
                    <h5 class="text-lg font-semibold flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 18.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                        Confirmar Eliminación de Unidad
                </h5>
                    <button type="button" class="text-white hover:text-gray-200 transition-colors duration-200" onclick="closeModal()">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="p-6">
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-yellow-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 18.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                        <div>
                            <h6 class="font-semibold text-yellow-800">¡ATENCIÓN!</h6>
                            <p class="text-sm text-yellow-700">Esta acción eliminará la unidad individual seleccionada de forma permanente. Esta acción no se puede deshacer.</p>
                        </div>
                    </div>
                </div>
                <div class="space-y-3 mb-6">
                    <p><span class="font-semibold text-gray-700">Producto:</span> {{ $producto_representativo->nombre }}</p>
                    <p><span class="font-semibold text-gray-700">Lote:</span> {{ $producto_representativo->lote }}</p>
                    <p><span class="font-semibold text-gray-700">ID de la Unidad:</span> <span id="idUnidad"></span></p>
                    <p><span class="font-semibold text-gray-700">Número de Serie:</span> <span id="numeroSerieUnidad"></span></p>
                </div>
                
                <div class="flex items-center mb-6">
                    <input class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded" type="checkbox" id="confirmarEliminacionUnidad">
                    <label class="ml-3 text-sm text-gray-700" for="confirmarEliminacionUnidad">
                        Entiendo que esta acción es irreversible y eliminará esta unidad del lote
                    </label>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-3">
                <button type="button" class="px-4 py-2 border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 rounded-lg transition-all duration-200" onclick="closeModal()">
                    <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    Cancelar
                </button>
                <button type="button" class="px-4 py-2 bg-red-500 text-white hover:bg-red-600 rounded-lg transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed" id="confirmarEliminarUnidad" disabled>
                    <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Eliminar Unidad
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const rutasProductos = {
    destroy: @json(route('inventario.productos.destroy', ['producto' => '__ID__'])),
};

function urlProductoConId(template, id) {
    return template.replace('__ID__', encodeURIComponent(id));
}

// Variables globales
let unidadIdAEliminar = null;

// Función para cerrar modal
function closeModal() {
    document.getElementById('eliminarUnidadModal').classList.add('hidden');
}

// Función para confirmar eliminación de unidad individual
function confirmarEliminacionUnidad(id, numeroSerie) {
    unidadIdAEliminar = id;
    document.getElementById('idUnidad').textContent = id;
    document.getElementById('numeroSerieUnidad').textContent = numeroSerie;
    
    // Resetear checkbox de confirmación
    document.getElementById('confirmarEliminacionUnidad').checked = false;
    document.getElementById('confirmarEliminarUnidad').disabled = true;
    
    document.getElementById('eliminarUnidadModal').classList.remove('hidden');
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Event listener para el checkbox de confirmación de unidad individual
    document.getElementById('confirmarEliminacionUnidad').addEventListener('change', function() {
        document.getElementById('confirmarEliminarUnidad').disabled = !this.checked;
    });
    
    // Event listener para confirmar eliminación de unidad individual
    document.getElementById('confirmarEliminarUnidad').addEventListener('click', function() {
        eliminarUnidadConfirmada();
    });
});

// Función para eliminar unidad individual confirmada
function eliminarUnidadConfirmada() {
    if (unidadIdAEliminar) {
        // Crear formulario para eliminar la unidad individual
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = urlProductoConId(rutasProductos.destroy, unidadIdAEliminar);
        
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
        
        // Agregar al DOM y enviar
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush