@extends('layouts.funcionario')

@section('title', 'Productos de la Oficina')

@section('content')
<div class="py-4 sm:py-5">
    <!-- Selector de Oficina (si tiene múltiples) -->
    @if($oficinasEncargadas->count() > 1)
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 mb-6">
            <div class="bg-white border-b border-gray-200 px-6 py-4">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Seleccionar Oficina</h3>
                </div>
            </div>
            <div class="p-6">
                <select class="w-full max-w-md px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300" 
                        onchange="cambiarOficina(this.value)">
                    @foreach($oficinasEncargadas as $oficina)
                        <option value="{{ $oficina->id }}" {{ $oficinaSeleccionada->id == $oficina->id ? 'selected' : '' }}>
                            {{ $oficina->nombre }} ({{ $oficina->departamento->nombre ?? 'Sin departamento' }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    @endif

    <!-- Resumen de Productos -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Total Productos</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $stats['total_productos'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Funcionarios</p>
                    <p class="text-3xl font-bold text-green-600">{{ $stats['total_funcionarios'] }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Categorías</p>
                    <p class="text-3xl font-bold text-purple-600">{{ $stats['total_categorias'] }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm font-medium">Valor Total</p>
                    <p class="text-3xl font-bold text-orange-600">${{ number_format($stats['valor_total'], 0, ',', '.') }}</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tabla de Productos -->
    <div class="bg-white rounded-xl shadow-xl border border-gray-200 overflow-hidden">
        <div class="bg-white border-b border-gray-200 px-6 py-4">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900">Productos de {{ $oficinaSeleccionada->nombre }}</h3>
            </div>
        </div>
        
        @if($productosOficina->count() > 0)
            <x-etiqueta-qr-bulk-toolbar
                :imprimir-route="route('funcionario.productos.etiquetas-qr.imprimir')"
                target-table-id="tabla-productos-oficina-funcionario"
            />
            <div class="overflow-x-auto">
                <table id="tabla-productos-oficina-funcionario" class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="w-10 px-4 py-4"></th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    FUNCIONARIO
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                    PRODUCTO
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                    </svg>
                                    CATEGORÍA
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                    </svg>
                                    # CANTIDAD
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0 0h2m-6-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    CÓDIGO/SERIE
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    ASIGNADO
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    ASIGNADO POR
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    ESTADO
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">ACCIÓN</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">ETIQUETA QR</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($productosOficina as $asignacion)
                            @php
                                $qrImpreso = filled($asignacion->producto->etiqueta_qr_impresa_at);
                            @endphp
                            <tr class="hover:bg-gray-50 transition-colors duration-200 {{ $qrImpreso ? 'bg-emerald-50 border-l-4 border-emerald-500' : '' }}"
                                data-producto-row="{{ $asignacion->producto->id }}"
                                data-qr-impreso="{{ $qrImpreso ? '1' : '0' }}">
                                <td class="px-4 py-4 whitespace-nowrap align-top">
                                    <input type="checkbox"
                                           class="qr-item-bulk rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                           value="{{ $asignacion->producto->id }}"
                                           aria-label="Seleccionar {{ $asignacion->producto->nombre }}">
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center mr-3">
                                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="text-sm font-bold text-gray-900">{{ $asignacion->oficina->nombre ?? 'Oficina' }}</div>
                                            <div class="text-sm text-gray-500">Enc.: {{ $asignacion->oficina->encargado->name ?? '—' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <div class="text-sm font-bold text-gray-900">{{ $asignacion->producto->nombre }}</div>
                                            @if($asignacion->producto->marca)
                                                <div class="text-sm text-gray-500">{{ $asignacion->producto->marca }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                        {{ $asignacion->producto->categoria->nombre ?? 'Sin categoría' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                                        {{ $asignacion->cantidad_asignada }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($asignacion->producto->codigo_barras)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            {{ $asignacion->producto->codigo_barras }}
                                        </span>
                                    @elseif($asignacion->producto->numero_serie)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            {{ $asignacion->producto->numero_serie }}
                                        </span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $asignacion->fecha_asignacion ? $asignacion->fecha_asignacion->format('d/m/Y') : '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $asignacion->asignadoPor->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800">
                                        Activa
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button onclick="abrirModalDetalle({{ $asignacion->id }})" 
                                            class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors duration-200">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                        Ver
                                    </button>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium align-top">
                                    <x-etiqueta-qr-producto-acciones
                                        :producto="$asignacion->producto"
                                        :imprimir-route="route('funcionario.productos.etiquetas-qr.imprimir')"
                                        formato="1"
                                    />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-12">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">No hay productos asignados</h3>
                <p class="text-gray-600">No se encontraron productos activos en esta oficina.</p>
            </div>
        @endif
    </div>
    
    <!-- Footer Info -->
    <div class="mt-6 bg-white rounded-lg shadow-lg border border-gray-200 p-4">
        <div class="flex items-center text-gray-600">
            <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-sm font-medium">Mostrando productos activos de la oficina {{ $oficinaSeleccionada->nombre }}</p>
        </div>
    </div>
</div>

<script>
function cambiarOficina(oficinaId) {
    window.location.href = '{{ route("funcionario.productos.inventario-oficinas") }}?oficina_id=' + oficinaId;
}

function abrirModalDetalle(asignacionId) {
    const modal = document.getElementById('detalleProductoModal' + asignacionId);
    if (modal) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
}

function cerrarModalDetalle(asignacionId) {
    const modal = document.getElementById('detalleProductoModal' + asignacionId);
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
}

// Cerrar modal al hacer clic en el fondo (capa interna flex)
document.addEventListener('click', function (e) {
    const t = e.target;
    if (t.id && t.id.startsWith('detalleProductoModalInner')) {
        const suffix = t.id.replace('detalleProductoModalInner', '');
        if (suffix !== '') {
            cerrarModalDetalle(suffix);
        }
    }
});

// Cerrar modal con tecla Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modals = document.querySelectorAll('.modal:not(.hidden)');
        modals.forEach(modal => {
            modal.classList.add('hidden');
        });
        document.body.style.overflow = 'auto';
    }
});
</script>

<!-- Modales de Detalles de Productos -->
@foreach($productosOficina as $asignacion)
<div id="detalleProductoModal{{ $asignacion->id }}" class="modal fixed inset-0 z-50 hidden overflow-y-auto">
    <div id="detalleProductoModalInner{{ $asignacion->id }}" class="flex min-h-full items-center justify-center bg-black bg-opacity-60 p-4 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full transform transition-all duration-300 scale-95 opacity-0" id="modalContent{{ $asignacion->id }}">
            <div class="px-8 py-6 border-b border-gray-200 bg-white">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h5 class="text-xl font-bold text-gray-900">Detalles del Producto</h5>
                            <p class="text-gray-600 text-sm">Información completa del producto asignado</p>
                        </div>
                    </div>
                    <button onclick="cerrarModalDetalle({{ $asignacion->id }})" 
                            class="w-8 h-8 bg-gray-100 hover:bg-gray-200 rounded-lg flex items-center justify-center transition-colors duration-200">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            
            <div class="p-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Información del Producto -->
                    <div class="bg-white rounded-xl p-6 border border-gray-200">
                        <div class="flex items-center mb-4">
                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            </div>
                            <h6 class="text-lg font-bold text-blue-900">Información del Producto</h6>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="flex justify-between items-center py-2 border-b border-blue-200">
                                <span class="text-sm font-medium text-blue-700">Nombre:</span>
                                <span class="text-sm font-bold text-blue-900">{{ $asignacion->producto->nombre }}</span>
                            </div>
                            
                            @if($asignacion->producto->marca)
                            <div class="flex justify-between items-center py-2 border-b border-blue-200">
                                <span class="text-sm font-medium text-blue-700">Marca:</span>
                                <span class="text-sm font-bold text-blue-900">{{ $asignacion->producto->marca }}</span>
                            </div>
                            @endif
                            
                            <div class="flex justify-between items-center py-2 border-b border-blue-200">
                                <span class="text-sm font-medium text-blue-700">Categoría:</span>
                                <span class="text-sm font-bold text-blue-900">{{ $asignacion->producto->categoria->nombre ?? 'Sin categoría' }}</span>
                            </div>
                            
                            <div class="flex justify-between items-center py-2 border-b border-blue-200">
                                <span class="text-sm font-medium text-blue-700">Cantidad:</span>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-blue-100 text-blue-800">
                                    {{ $asignacion->cantidad_asignada }}
                                </span>
                            </div>
                            
                            @if($asignacion->producto->codigo_barras)
                            <div class="flex justify-between items-center py-2 border-b border-blue-200">
                                <span class="text-sm font-medium text-blue-700">Código de Barras:</span>
                                <code class="text-sm font-mono bg-blue-100 text-blue-800 px-2 py-1 rounded">{{ $asignacion->producto->codigo_barras }}</code>
                            </div>
                            @endif
                            
                            @if($asignacion->producto->numero_serie)
                            <div class="flex justify-between items-center py-2 border-b border-blue-200">
                                <span class="text-sm font-medium text-blue-700">Número de Serie:</span>
                                <code class="text-sm font-mono bg-blue-100 text-blue-800 px-2 py-1 rounded">{{ $asignacion->producto->numero_serie }}</code>
                            </div>
                            @endif
                            
                            @if($asignacion->producto->precio_compra)
                            <div class="flex justify-between items-center py-2">
                                <span class="text-sm font-medium text-blue-700">Precio:</span>
                                <span class="text-sm font-bold text-blue-900">${{ number_format($asignacion->producto->precio_compra, 0, ',', '.') }}</span>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Información de Asignación -->
                    <div class="bg-white rounded-xl p-6 border border-gray-200">
                        <div class="flex items-center mb-4">
                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <h6 class="text-lg font-bold text-green-900">Información de Asignación</h6>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="flex justify-between items-center py-2 border-b border-green-200">
                                <span class="text-sm font-medium text-green-700">Asignado a:</span>
                                <span class="text-sm font-bold text-green-900">{{ $asignacion->oficina->nombre ?? 'Oficina' }}</span>
                            </div>
                            
                            <div class="flex justify-between items-center py-2 border-b border-green-200">
                                <span class="text-sm font-medium text-green-700">Cargo:</span>
                                <span class="text-sm font-bold text-green-900">{{ $asignacion->oficina->encargado->name ?? 'Sin encargado' }}</span>
                            </div>
                            
                            <div class="flex justify-between items-center py-2 border-b border-green-200">
                                <span class="text-sm font-medium text-green-700">Fecha de Asignación:</span>
                                <span class="text-sm font-bold text-green-900">{{ $asignacion->fecha_asignacion ? $asignacion->fecha_asignacion->format('d/m/Y') : '-' }}</span>
                            </div>
                            
                            @if($asignacion->asignadoPor)
                            <div class="flex justify-between items-center py-2 border-b border-green-200">
                                <span class="text-sm font-medium text-green-700">Asignado por:</span>
                                <span class="text-sm font-bold text-green-900">{{ $asignacion->asignadoPor->name }}</span>
                            </div>
                            @endif
                            
                            @if($asignacion->fecha_vencimiento)
                            <div class="flex justify-between items-center py-2 border-b border-green-200">
                                <span class="text-sm font-medium text-green-700">Fecha de Vencimiento:</span>
                                <span class="text-sm font-bold text-green-900">{{ $asignacion->fecha_vencimiento->format('d/m/Y') }}</span>
                            </div>
                            @endif
                            
                            @if($asignacion->observaciones)
                            <div class="py-2">
                                <span class="text-sm font-medium text-green-700 block mb-2">Observaciones:</span>
                                <p class="text-sm text-green-900 bg-green-100 p-3 rounded-lg">{{ $asignacion->observaciones }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="px-8 py-6 bg-white border-t border-gray-200 flex justify-end">
                <button onclick="cerrarModalDetalle({{ $asignacion->id }})" 
                        class="px-6 py-3 bg-gray-600 hover:bg-gray-700 text-white font-bold rounded-lg transition-colors duration-200">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>
@endforeach

<script>
// Animaciones para los modales
document.addEventListener('DOMContentLoaded', function() {
    // Animar entrada de modales
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        const content = modal.querySelector('[id^="modalContent"]');
        if (content) {
            content.style.transform = 'scale(0.95)';
            content.style.opacity = '0';
        }
    });
});

// Función mejorada para abrir modal con animación
function abrirModalDetalle(asignacionId) {
    const modal = document.getElementById('detalleProductoModal' + asignacionId);
    const content = document.getElementById('modalContent' + asignacionId);
    
    if (modal && content) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        
        // Animar entrada
        setTimeout(() => {
            content.style.transform = 'scale(1)';
            content.style.opacity = '1';
        }, 10);
    }
}

// Función mejorada para cerrar modal con animación
function cerrarModalDetalle(asignacionId) {
    const modal = document.getElementById('detalleProductoModal' + asignacionId);
    const content = document.getElementById('modalContent' + asignacionId);
    
    if (modal && content) {
        // Animar salida
        content.style.transform = 'scale(0.95)';
        content.style.opacity = '0';
        
        setTimeout(() => {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }, 200);
    }
}
</script>

@endsection

@section('scripts')
    @include('components.etiqueta-qr-producto-script')
@endsection