@extends('layouts.director')

@section('title', 'Código QR - Director')

@section('content')
<div class="space-y-3 py-2 min-w-0">

    @if($productosAsignados->count() > 0)
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-3.5">
                <div class="flex items-center min-w-0">
                    <div class="w-9 h-9 shrink-0 bg-gray-100 rounded-lg flex items-center justify-center mr-2.5">
                        <i class="fas fa-user-tie text-gray-600"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-sm sm:text-base font-bold text-gray-900 truncate">{{ $datosQR['funcionario']['nombre'] }}</h3>
                        <p class="text-gray-500 text-xs">Director</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-3.5">
                <div class="flex items-center">
                    <div class="w-9 h-9 shrink-0 bg-gray-100 rounded-lg flex items-center justify-center mr-2.5">
                        <i class="fas fa-boxes text-gray-600"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">{{ $datosQR['total_productos'] }}</h3>
                        <p class="text-gray-500 text-xs">Total productos</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-3.5">
                <div class="flex items-center">
                    <div class="w-9 h-9 shrink-0 bg-gray-100 rounded-lg flex items-center justify-center mr-2.5">
                        <i class="fas fa-list text-gray-600"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">{{ $productosAsignados->count() }}</h3>
                        <p class="text-gray-500 text-xs">Productos únicos</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-3.5">
                <div class="flex items-center min-w-0">
                    <div class="w-9 h-9 shrink-0 bg-gray-100 rounded-lg flex items-center justify-center mr-2.5">
                        <i class="fas fa-calendar text-gray-600"></i>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-sm sm:text-base font-bold text-gray-900 leading-tight truncate">{{ $datosQR['fecha_generacion'] }}</h3>
                        <p class="text-gray-500 text-xs">Fecha generación</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- QR Code Section -->
        <div class="grid grid-cols-1 gap-4">
            <div class="min-w-0">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gray-50 border-b border-gray-200 px-4 py-3 sm:px-5 sm:py-3.5">
                        <h2 class="text-lg font-bold text-gray-900 flex items-center">
                            <i class="fas fa-qrcode mr-2 text-gray-500"></i>
                            Código QR
                        </h2>
                        <p class="text-gray-600 text-xs sm:text-sm mt-1 leading-snug">
                            Escanea este código QR para acceder a la información de tus productos
                        </p>
                    </div>
                    <div class="p-4 sm:p-5 text-center">
                        @if($qrCodeBase64)
                            <div class="bg-gray-50 rounded-xl p-3 sm:p-4 inline-block">
                                <img src="data:image/png;base64,{{ $qrCodeBase64 }}" 
                                     alt="Código QR de Productos" 
                                     class="max-w-full h-auto w-48 sm:w-52 border-2 border-white rounded-lg shadow-lg mx-auto">
                            </div>
                            @if(isset($publicUrl))
                                <div class="mt-4">
                                    <p class="text-xs text-gray-500 mb-2">URL del QR</p>
                                    <div class="flex items-stretch max-w-md mx-auto">
                                        <input type="text" class="flex-1 min-w-0 px-3 py-2 border border-gray-300 rounded-l-lg text-center text-xs sm:text-sm bg-white" id="qrUrl" value="{{ $publicUrl }}" readonly>
                                        <button type="button" class="shrink-0 bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-2 rounded-r-lg border border-l-0 border-gray-300 transition-colors duration-200 text-sm" onclick="copiarUrl(this)" title="Copiar">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            @endif
                        @else
                            <div class="bg-red-50 border border-red-200 rounded-xl p-5 sm:p-6">
                                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-exclamation-triangle text-xl text-red-600"></i>
                                </div>
                                <h4 class="text-base font-semibold text-red-800 mb-1">Error generando código QR</h4>
                                <p class="text-red-600 text-sm mb-3">Intenta recargar la página</p>
                                <a href="{{ route('director.qr.generar') }}" class="bg-red-600 hover:bg-red-700 text-white text-sm font-semibold py-2 px-4 rounded-lg transition-colors duration-200 inline-flex items-center">
                                    <i class="fas fa-refresh mr-2"></i>
                                    Recargar
                                </a>
                            </div>
                        @endif
                    </div>
                    <div class="bg-gray-50 border-t border-gray-200 px-4 py-3 flex flex-col sm:flex-row gap-2 sm:gap-3">
                        <button type="button" class="flex-1 text-sm font-semibold py-2.5 px-4 rounded-lg border transition-colors duration-200 flex items-center justify-center" style="background-color:#374151;color:#ffffff;border-color:#374151;" onmouseover="this.style.backgroundColor='#1f2937'" onmouseout="this.style.backgroundColor='#374151'" onclick="openProductosModal()">
                            <i class="fas fa-eye mr-2"></i>
                            Ver productos
                        </button>
                        <a href="{{ route('director.qr.generar') }}" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white text-sm font-semibold py-2.5 px-4 rounded-lg transition-colors duration-200 flex items-center justify-center no-underline">
                            <i class="fas fa-refresh mr-2"></i>
                            Regenerar QR
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 sm:p-10 text-center">
            <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-qrcode text-2xl sm:text-3xl text-gray-400"></i>
            </div>
            <h4 class="text-lg font-semibold text-gray-700 mb-2">No tienes productos asignados</h4>
            <p class="text-gray-500 text-sm mb-4">No se puede generar un código QR sin productos asignados</p>
            <a href="{{ route('director.productos.mis-productos') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold py-2.5 px-5 rounded-lg transition-colors duration-200 inline-flex items-center no-underline">
                <i class="fas fa-boxes mr-2"></i>
                Ver mis productos
            </a>
        </div>
    @endif
</div>

<!-- Modal para mostrar productos -->
@if($productosAsignados->count() > 0)
<div id="productosModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 items-center justify-center p-3 sm:p-4" style="display: none;">
    <div class="bg-white rounded-xl shadow-2xl max-w-6xl w-full max-h-[92vh] overflow-hidden flex flex-col min-w-0">
        <div class="bg-gray-50 border-b border-gray-200 px-4 py-3 flex items-center justify-between gap-2 shrink-0">
            <h5 class="text-base sm:text-lg font-bold text-gray-900 flex items-center min-w-0">
                <i class="fas fa-boxes mr-2 text-indigo-600 shrink-0"></i>
                <span class="truncate">Productos — {{ $datosQR['funcionario']['nombre'] }}</span>
            </h5>
            <button type="button" class="text-gray-400 hover:text-gray-600 transition-colors shrink-0 p-1" onclick="closeProductosModal()" aria-label="Cerrar">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>
        <div class="p-4 sm:p-5 overflow-y-auto max-h-[calc(92vh-7.5rem)] min-h-0">
            <!-- Información del Funcionario -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 sm:gap-4 mb-4">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gray-50 border-b border-gray-200 px-3 py-2">
                        <h6 class="text-sm font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-user mr-2 text-indigo-600 text-xs"></i>
                            Información del director
                        </h6>
                    </div>
                    <div class="p-3">
                        <div class="mb-2">
                            <h6 class="text-base font-semibold text-gray-900 mb-0.5 truncate">{{ $datosQR['funcionario']['nombre'] }}</h6>
                            <p class="text-xs text-gray-500">{{ $datosQR['funcionario']['rut'] }}</p>
                        </div>
                        <div class="space-y-1.5 text-sm">
                            <div class="flex justify-between gap-2">
                                <span class="text-gray-600 shrink-0">Departamento</span>
                                <span class="font-medium text-gray-900 text-right">{{ $datosQR['funcionario']['departamento'] }}</span>
                            </div>
                            <div class="flex justify-between gap-2">
                                <span class="text-gray-600 shrink-0">Oficina</span>
                                <span class="font-medium text-gray-900 text-right">{{ $datosQR['funcionario']['oficina'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gray-50 border-b border-gray-200 px-3 py-2">
                        <h6 class="text-sm font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-chart-bar mr-2 text-green-600 text-xs"></i>
                            Resumen de inventario
                        </h6>
                    </div>
                    <div class="p-3">
                        <div class="grid grid-cols-2 gap-2 text-center mb-3">
                            <div class="bg-blue-50 rounded-lg p-2">
                                <div class="text-xl font-bold text-blue-600">{{ $datosQR['total_productos'] }}</div>
                                <div class="text-xs text-blue-700">Total</div>
                            </div>
                            <div class="bg-green-50 rounded-lg p-2">
                                <div class="text-xl font-bold text-green-600">{{ $productosAsignados->count() }}</div>
                                <div class="text-xs text-green-700">Únicos</div>
                            </div>
                        </div>
                        <div class="border-t border-gray-200 pt-2 text-sm flex justify-between gap-2">
                            <span class="text-gray-600">Fecha</span>
                            <span class="font-medium text-gray-900 text-right">{{ $datosQR['fecha_generacion'] }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lista de Productos -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-gray-50 border-b border-gray-200 px-3 py-2">
                    <h6 class="text-sm font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-list mr-2 text-purple-600 text-xs"></i>
                        Productos ({{ $productosAsignados->count() }})
                    </h6>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[32rem]">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-700 uppercase tracking-wide">Producto</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-700 uppercase tracking-wide">Categoría</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-700 uppercase tracking-wide">Cantidad</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-700 uppercase tracking-wide">Código/Serie</th>
                                <th class="px-3 py-2 text-left text-xs font-semibold text-gray-700 uppercase tracking-wide">Asignación</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @php
                                $productosAgrupados = $productosAsignados->groupBy('producto_id');
                                $totalFilas = $productosAsignados->count();
                            @endphp
                            @foreach($productosAgrupados as $productoId => $asignaciones)
                                @foreach($asignaciones as $index => $asignacion)
                                    <tr class="@if($index > 0) bg-gray-50 @endif hover:bg-gray-50 transition-colors duration-200">
                                        @if($index === 0)
                                            <td class="px-3 py-2 align-top" rowspan="{{ $asignaciones->count() }}">
                                                <div class="font-semibold text-gray-900 text-sm">{{ $asignacion->producto->nombre }}</div>
                                                @if($asignaciones->count() > 1)
                                                    <div class="text-xs text-gray-500 mt-0.5">({{ $asignaciones->count() }} asignaciones)</div>
                                                @endif
                                            </td>
                                            <td class="px-3 py-2 align-top" rowspan="{{ $asignaciones->count() }}">
                                                <span class="bg-gray-100 text-gray-800 px-2 py-0.5 rounded-full text-xs font-medium">
                                                    {{ $asignacion->producto->categoria->nombre ?? 'Sin categoría' }}
                                                </span>
                                            </td>
                                        @endif
                                        <td class="px-3 py-2">
                                            <span class="bg-blue-100 text-blue-800 px-2 py-0.5 rounded-full text-xs font-medium">
                                                {{ $asignacion->cantidad_asignada }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-2">
                                            @if($asignacion->producto->codigo_barras)
                                                <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs font-medium">
                                                    {{ $asignacion->producto->codigo_barras }}
                                                </span>
                                            @elseif($asignacion->producto->numero_serie)
                                                <span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs font-medium">
                                                    {{ $asignacion->producto->numero_serie }}
                                                </span>
                                            @else
                                                <span class="text-gray-400 text-xs">
                                                    Sin identificador
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-3 py-2">
                                            <span class="bg-gray-100 text-gray-800 px-2 py-0.5 rounded-full text-xs font-medium">
                                                {{ $asignacion->fecha_asignacion->format('d/m/Y') }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="bg-gray-50 border-t border-gray-200 px-4 py-3 flex justify-end shrink-0">
            <button type="button" class="bg-gray-600 hover:bg-gray-700 text-white text-sm font-semibold py-2 px-4 rounded-lg transition-colors duration-200 inline-flex items-center" onclick="closeProductosModal()">
                <i class="fas fa-times mr-2"></i>
                Cerrar
            </button>
        </div>
    </div>
</div>
@endif

@endsection

@section('scripts')
@if($productosAsignados->count() > 0)
<script>
    // Función para copiar URL al portapapeles
    function copiarUrl(btn) {
        const urlInput = document.getElementById('qrUrl');
        urlInput.select();
        urlInput.setSelectionRange(0, 99999); // Para móviles
        
        navigator.clipboard.writeText(urlInput.value).then(function() {
            // Cambiar el botón temporalmente
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i>';
            btn.classList.remove('bg-gray-200', 'hover:bg-gray-300');
            btn.classList.add('bg-green-500', 'hover:bg-green-600');
            
            setTimeout(function() {
                btn.innerHTML = originalHTML;
                btn.classList.remove('bg-green-500', 'hover:bg-green-600');
                btn.classList.add('bg-gray-200', 'hover:bg-gray-300');
            }, 2000);
        }).catch(function(err) {
            alert('Error al copiar la URL: ' + err);
        });
    }

    // Funciones para el modal
    function openProductosModal() {
        const modal = document.getElementById('productosModal');
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeProductosModal() {
        const modal = document.getElementById('productosModal');
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    // Cerrar modal al hacer clic fuera de él
    document.getElementById('productosModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeProductosModal();
        }
    });

    // Cerrar modal con tecla Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeProductosModal();
        }
    });

</script>
@endif
@endsection











