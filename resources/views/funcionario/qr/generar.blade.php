@extends('layouts.funcionario')

@section('title', 'QR de Oficina - Funcionario')

@section('content')
<div class="py-3 sm:py-4">
    <div class="w-full">
    @if($totalProductos > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-5">
            <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-4 hover:shadow-xl transition-shadow duration-150">
                <div class="flex items-center justify-between">
                    <div class="min-w-0 pr-2">
                        <p class="text-xs font-semibold text-gray-600 uppercase tracking-wide">Oficina</p>
                        <p class="text-base font-bold text-blue-600 mt-1 truncate">{{ $datosQR['oficina']['nombre'] ?? $oficina->nombre }}</p>
                        <p class="text-[11px] text-gray-500 mt-0.5">{{ $datosQR['oficina']['departamento'] ?? ($oficina->departamento->nombre ?? 'Sin departamento') }}</p>
                    </div>
                    <div class="w-12 h-12 shrink-0 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-4 hover:shadow-xl transition-shadow duration-150">
                <div class="flex items-center justify-between">
                    <div class="min-w-0 pr-2">
                        <p class="text-xs font-semibold text-gray-600 uppercase tracking-wide">Total Productos</p>
                        <p class="text-2xl font-bold text-green-600 mt-1">{{ $totalProductos }}</p>
                        <p class="text-[11px] text-gray-500 mt-0.5">En la oficina</p>
                    </div>
                    <div class="w-12 h-12 shrink-0 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-4 hover:shadow-xl transition-shadow duration-150">
                <div class="flex items-center justify-between">
                    <div class="min-w-0 pr-2">
                        <p class="text-xs font-semibold text-gray-600 uppercase tracking-wide">Productos Únicos</p>
                        <p class="text-2xl font-bold text-purple-600 mt-1">{{ $productosLista->count() }}</p>
                        <p class="text-[11px] text-gray-500 mt-0.5">Tipos distintos</p>
                    </div>
                    <div class="w-12 h-12 shrink-0 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-4 hover:shadow-xl transition-shadow duration-150">
                <div class="flex items-center justify-between">
                    <div class="min-w-0 pr-2">
                        <p class="text-xs font-semibold text-gray-600 uppercase tracking-wide">Fecha Generación</p>
                        <p class="text-xl font-bold text-orange-600 mt-1 leading-tight">{{ $datosQR['fecha_generacion'] ?? '-' }}</p>
                        <p class="text-[11px] text-gray-500 mt-0.5">Última actualización</p>
                    </div>
                    <div class="w-12 h-12 shrink-0 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-4xl mx-auto mb-5">
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="bg-indigo-600 text-white px-4 py-4 sm:px-5 sm:py-5">
                    <div class="text-center">
                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-2">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                            </svg>
                        </div>
                        <h2 class="text-xl sm:text-2xl font-bold mb-1">QR de la oficina</h2>
                        <p class="text-indigo-100 text-sm sm:text-base leading-snug px-1">Escanea este código para ver el inventario público de la oficina</p>
                    </div>
                </div>

                <div class="p-4 sm:p-6">
                    @if($qrImagenUrl)
                        <div class="text-center">
                            <div class="inline-block p-4 bg-gray-50 rounded-2xl shadow-lg border-2 border-dashed border-gray-300">
                                <img src="{{ $qrImagenUrl }}"
                                     alt="Código QR de la oficina"
                                     class="w-52 h-52 sm:w-56 sm:h-56 mx-auto rounded-lg shadow-md object-contain">
                            </div>

                            <div class="mt-4 sm:mt-5">
                                <p class="text-xs sm:text-sm text-gray-600 mb-2">URL pública del inventario:</p>
                                <div class="flex items-stretch max-w-md mx-auto">
                                    <input type="text"
                                           id="qrUrl"
                                           value="{{ $publicUrl }}"
                                           readonly
                                           class="flex-1 min-w-0 px-3 py-2 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-gray-50 text-xs sm:text-sm">
                                    <button type="button"
                                            onclick="copiarUrl(this)"
                                            class="px-4 py-2 shrink-0 bg-blue-600 text-white text-sm rounded-r-lg hover:bg-blue-700 transition-colors duration-100 inline-flex items-center">
                                        <svg class="w-4 h-4 mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                        </svg>
                                        Copiar
                                    </button>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <h3 class="text-lg font-semibold text-gray-900 mb-1.5">No se pudo cargar la imagen del QR</h3>
                            <a href="{{ route('funcionario.qr.generar', ['regenerar' => 1]) }}" class="inline-flex items-center px-4 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                Regenerar QR
                            </a>
                        </div>
                    @endif
                </div>

                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:py-4 border-t border-gray-200">
                    <div class="flex flex-col sm:flex-row flex-wrap gap-2 sm:gap-3 justify-center">
                        <a href="{{ $publicUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors duration-100">
                            <svg class="w-4 h-4 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                            </svg>
                            Ver inventario público
                        </a>
                        <button type="button"
                                onclick="openProductosModal()"
                                class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium border border-indigo-300 text-indigo-700 rounded-lg hover:bg-indigo-50 transition-colors duration-100">
                            <svg class="w-4 h-4 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            Ver productos
                        </button>
                        <a href="{{ route('funcionario.qr.imprimir-oficina', $oficina->id) }}"
                           class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-100">
                            <svg class="w-4 h-4 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                            </svg>
                            Imprimir
                        </a>
                        <a href="{{ route('funcionario.qr.generar', ['regenerar' => 1]) }}"
                           class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors duration-100"
                           onclick="return confirm('¿Actualizar el código QR de la oficina? El enlace anterior dejará de funcionar.');">
                            <svg class="w-4 h-4 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            Regenerar QR
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 p-6 sm:p-8 text-center">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                    </svg>
                </div>
                <h3 class="text-xl sm:text-2xl font-bold text-gray-900 mb-2">Sin productos en la oficina</h3>
                <p class="text-gray-600 mb-5 text-sm sm:text-base leading-relaxed">No hay productos activos en tu oficina para generar un código QR. Contacta al encargado de inventario.</p>
                <a href="{{ route('funcionario.productos.productos-oficina') }}" class="inline-flex items-center px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-100 text-sm sm:text-base font-semibold">
                    Ver productos de oficina
                </a>
            </div>
        </div>
    @endif
    </div>
</div>

@if($totalProductos > 0)
<div id="productosModal" class="modal fixed inset-0 z-50 hidden overflow-y-auto">
    <div id="productosModalInner" class="flex min-h-full items-center justify-center bg-black bg-opacity-50 p-3 sm:p-4 backdrop-blur-sm" onclick="closeProductosModal()">
        <div class="bg-white rounded-2xl shadow-2xl border border-gray-200 w-full max-w-5xl max-h-[min(92vh,48rem)] overflow-y-auto" onclick="event.stopPropagation()">
            <div class="bg-indigo-600 text-white px-4 py-3 sm:p-4 rounded-t-2xl flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <h5 class="text-base sm:text-lg font-bold text-white truncate">Productos de la oficina</h5>
                    <p class="text-indigo-100 text-xs sm:text-sm truncate">{{ $datosQR['oficina']['nombre'] ?? $oficina->nombre }}</p>
                </div>
                <button type="button" class="shrink-0 text-white hover:text-indigo-200 p-1.5" onclick="closeProductosModal()">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="p-3 sm:p-4 overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Producto</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Categoría</th>
                            <th class="px-3 py-2 text-center text-xs font-semibold text-gray-600 uppercase">Cantidad</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold text-gray-600 uppercase">Código/Serie</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($productosLista as $producto)
                            <tr class="hover:bg-blue-50">
                                <td class="px-3 py-2 font-medium text-gray-900">{{ $producto['nombre'] }}</td>
                                <td class="px-3 py-2">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-purple-100 text-purple-800">{{ $producto['categoria'] }}</span>
                                </td>
                                <td class="px-3 py-2 text-center">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-green-100 text-green-800">{{ $producto['cantidad'] }}</span>
                                </td>
                                <td class="px-3 py-2 text-xs font-mono text-gray-700">
                                    @if(!empty($producto['codigo_barras']))
                                        {{ $producto['codigo_barras'] }}
                                    @elseif(!empty($producto['numero_serie']))
                                        {{ $producto['numero_serie'] }}
                                    @else
                                        <span class="italic text-gray-500">Sin identificador</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@section('scripts')
@if($totalProductos > 0)
<script>
    function copiarUrl(btn) {
        const urlInput = document.getElementById('qrUrl');
        urlInput.select();
        urlInput.setSelectionRange(0, 99999);

        navigator.clipboard.writeText(urlInput.value).then(function() {
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>Copiado';
            btn.classList.remove('bg-blue-600', 'hover:bg-blue-700');
            btn.classList.add('bg-green-600', 'hover:bg-green-700');
            setTimeout(function() {
                btn.innerHTML = originalHTML;
                btn.classList.remove('bg-green-600', 'hover:bg-green-700');
                btn.classList.add('bg-blue-600', 'hover:bg-blue-700');
            }, 2000);
        }).catch(function(err) {
            alert('Error al copiar la URL: ' + err);
        });
    }

    function openProductosModal() {
        const modal = document.getElementById('productosModal');
        modal.classList.remove('hidden');
        modal.style.display = 'block';
    }

    function closeProductosModal() {
        const modal = document.getElementById('productosModal');
        modal.classList.add('hidden');
        modal.style.display = 'none';
    }
</script>
@endif
@endsection
