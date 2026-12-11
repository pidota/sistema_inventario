@extends('layouts.inventario')

@section('title', 'Detalle de Proceso de Compra')
@section('page-title', 'Detalle de Proceso de Compra')
@section('page-description', 'Información detallada del proceso de compra')

@section('content')
    <!-- Header -->
    <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-2xl shadow-xl p-6 mb-6 text-white">
        <div class="flex items-center justify-between flex-wrap">
            <div class="mb-4 lg:mb-0">
                <h1 class="text-3xl font-bold mb-2 flex items-center">
                    <i class="fas fa-shopping-cart mr-3"></i>Proceso de Compra: {{ $orden->numero_orden }}
                </h1>
                <p class="text-red-100 flex items-center">
                    <i class="fas fa-info-circle mr-2"></i>Información detallada del proceso de compra
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                @if(empty($soloLectura))
                <a href="{{ route('inventario.ordenes-compra.edit', $orden) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                    <i class="fas fa-edit mr-2"></i>Editar
                </a>
                @endif
                <a href="{{ route('inventario.ordenes-compra.index') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>Volver
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Información General -->
        <div class="lg:col-span-8 space-y-6">
            <!-- Información del Proceso -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <i class="fas fa-info-circle mr-2"></i>Información del Proceso
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <div class="space-y-3">
                                <div class="flex items-start">
                                    <div class="text-sm font-semibold text-gray-700 w-40 flex-shrink-0">Número de Orden:</div>
                                    <div class="text-sm font-bold text-red-600">{{ $orden->numero_orden }}</div>
                                </div>
                                <div class="flex items-start">
                                    <div class="text-sm font-semibold text-gray-700 w-40 flex-shrink-0">Proveedor:</div>
                                    <div class="text-sm text-gray-900">{{ $orden->proveedor->razon_social }}</div>
                                </div>
                                <div class="flex items-start">
                                    <div class="text-sm font-semibold text-gray-700 w-40 flex-shrink-0">Fecha de Orden:</div>
                                    <div class="text-sm text-gray-900">{{ $orden->fecha_orden->format('d/m/Y') }}</div>
                                </div>
                                <div class="flex items-start">
                                    <div class="text-sm font-semibold text-gray-700 w-40 flex-shrink-0">Fuente de Financiamiento:</div>
                                    <div class="text-sm text-gray-900">{{ $orden->fuente_financiamiento ?? '—' }}</div>
                                </div>
                                <div class="flex items-start">
                                    <div class="text-sm font-semibold text-gray-700 w-40 flex-shrink-0">N° Factura (folio):</div>
                                    <div class="text-sm font-mono font-semibold text-gray-900">{{ filled($orden->numero_factura) ? $orden->numero_factura : '—' }}</div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="space-y-3">
                                <div class="flex items-start">
                                    <div class="text-sm font-semibold text-gray-700 w-40 flex-shrink-0">Creado por:</div>
                                    <div class="text-sm text-gray-900">
                                        {{ $orden->usuario->name ?? '—' }}
                                        <span class="ml-1 inline-flex rounded-md bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-700">{{ $orden->etiquetaOrigenCreador() }}</span>
                                    </div>
                                </div>
                                <div class="flex items-start">
                                    <div class="text-sm font-semibold text-gray-700 w-40 flex-shrink-0">Fecha de Creación:</div>
                                    <div class="text-sm text-gray-900">{{ $orden->created_at->format('d/m/Y H:i') }}</div>
                                </div>
                                <div class="flex items-start">
                                    <div class="text-sm font-semibold text-gray-700 w-40 flex-shrink-0">Última Actualización:</div>
                                    <div class="text-sm text-gray-900">{{ $orden->updated_at->format('d/m/Y H:i') }}</div>
                                </div>
                                <div class="flex items-start">
                                    <div class="text-sm font-semibold text-gray-700 w-40 flex-shrink-0">Documento Factura:</div>
                                    <div>
                                        @if($orden->tieneDocumento())
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fas fa-file-pdf mr-1"></i>{{ $orden->documento_nombre }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Sin documento</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lote de recepción municipal (1:1 con la orden) -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="px-6 py-4" style="background:linear-gradient(to right,#059669,#0d9488);">
                    <h3 class="text-lg font-semibold flex items-center" style="color:#fff;">
                        <i class="fas fa-layer-group mr-2"></i>Lote de recepción municipal
                    </h3>
                </div>
                <div class="p-6">
                    @if($orden->loteRecepcion)
                        <div class="rounded-lg border px-4 py-3 text-sm" style="border-color:#a7f3d0;background-color:#ecfdf5;color:#064e3b;">
                            <p class="font-semibold">Vinculado a esta orden de compra</p>
                            <p class="mt-1"><span class="font-medium">Código:</span> {{ $orden->loteRecepcion->codigo }}</p>
                            @if($orden->loteRecepcion->descripcion)
                                <p class="mt-2 leading-relaxed">{{ $orden->loteRecepcion->descripcion }}</p>
                            @endif
                        </div>
                        <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3">
                                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Recepción</p>
                                <p class="mt-1 text-sm font-semibold text-gray-900">
                                    {{ $orden->loteRecepcion->fecha_recepcion ? $orden->loteRecepcion->fecha_recepcion->format('d/m/Y') : '—' }}
                                </p>
                            </div>
                            <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3">
                                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Bienes en lote</p>
                                <p class="mt-1 text-sm font-semibold text-gray-900">{{ $orden->loteRecepcion->cantidad_total ?? 0 }}</p>
                            </div>
                            <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3">
                                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Disponibles</p>
                                <p class="mt-1 text-sm font-semibold text-gray-900">{{ $orden->loteRecepcion->cantidad_disponible ?? 0 }}</p>
                            </div>
                        </div>
                        <p class="mt-4 text-xs leading-relaxed" style="color:#047857;">
                            En <strong>Alta de inventario</strong>, al elegir esta orden, el sistema asocia automáticamente los bienes a este lote para mantener trazabilidad.
                        </p>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <a href="{{ route('inventario.productos.ver-lote', 'id-'.$orden->loteRecepcion->id) }}"
                               style="background-color:#059669;color:#fff;"
                               class="inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-medium hover:opacity-90">
                                <i class="fas fa-boxes"></i> Ver bienes del lote
                            </a>
                            <a href="{{ route('inventario.productos.create-bien', ['orden_compra_id' => $orden->id, 'lote_recepcion_id' => $orden->loteRecepcion->id]) }}"
                               class="inline-flex items-center gap-2 rounded-lg border px-4 py-2 text-sm font-medium bg-white hover:bg-gray-50"
                               style="border-color:#059669;color:#047857;">
                                <i class="fas fa-plus"></i> Alta de inventario
                            </a>
                        </div>
                    @else
                        <div class="rounded-lg border px-4 py-3 text-sm" style="border-color:#fcd34d;background-color:#fffbeb;color:#78350f;">
                            <p class="font-semibold">Aún no hay lote generado para esta orden.</p>
                            <p class="mt-1 leading-relaxed">
                                Edita y guarda la orden: el sistema creará automáticamente el lote de recepción vinculado.
                            </p>
                            <a href="{{ route('inventario.ordenes-compra.edit', $orden) }}"
                               class="mt-3 inline-flex items-center gap-2 rounded-lg border px-4 py-2 text-sm font-medium bg-white hover:bg-gray-50"
                               style="border-color:#d97706;color:#92400e;">
                                <i class="fas fa-edit"></i> Editar orden
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Productos Relacionados -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <i class="fas fa-boxes mr-2"></i>Productos Relacionados
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    @if($orden->productos->count() > 0)
                        <table class="min-w-full bg-white">
                            <thead class="bg-gradient-to-r from-green-50 to-green-100">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                        <i class="fas fa-hashtag mr-2"></i>ID
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                        <i class="fas fa-box mr-2"></i>Nombre
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                        <i class="fas fa-tag mr-2"></i>Categoría
                                    </th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                        <i class="fas fa-check-circle mr-2"></i>Estado
                                    </th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                        <i class="fas fa-calendar mr-2"></i>Fecha Creación
                                    </th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                        <i class="fas fa-cog mr-2"></i>Acciones
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($orden->productos as $producto)
                                <tr class="hover:bg-green-50 transition-colors duration-150">
                                    <td class="px-4 py-4">
                                        <div class="text-sm text-gray-900">{{ $producto->id }}</div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $producto->nombre }}</div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            {{ $producto->categoria->nombre ?? 'Sin categoría' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        @php
                                            $estadoVisible = $producto->estadoOperativoEfectivo();
                                            $badgeClass = match($estadoVisible) {
                                                'disponible' => 'bg-green-100 text-green-800',
                                                'asignado' => 'bg-yellow-100 text-yellow-800',
                                                'donado' => 'bg-blue-100 text-blue-800',
                                                'dado_de_baja' => 'bg-red-100 text-red-800',
                                                default => 'bg-gray-100 text-gray-800'
                                            };
                                            $estadoTexto = \App\Support\ProductoEstado::label($estadoVisible);
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badgeClass }}">{{ $estadoTexto }}</span>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <span class="text-sm text-gray-900">{{ $producto->created_at->format('d/m/Y') }}</span>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <a href="{{ route('inventario.productos.show', $producto) }}" class="inline-flex items-center bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 rounded-lg text-sm transition-colors duration-200">
                                            <i class="fas fa-eye mr-1.5"></i>Ver
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="p-12 text-center">
                            <div class="bg-blue-50 border-l-4 border-blue-400 p-4 rounded-r-lg mx-auto max-w-2xl">
                                <div class="flex items-center">
                                    <i class="fas fa-info-circle text-blue-400 mr-3"></i>
                                    <div class="text-left">
                                        <p class="text-blue-700 font-medium">No hay productos relacionados con este proceso de compra.</p>
                                        <p class="text-blue-600 text-sm mt-1">Los productos se pueden relacionar al crearlos desde el módulo de productos.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Panel Lateral -->
        <div class="lg:col-span-4 space-y-6">
            <!-- Documento Factura -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-yellow-500 to-orange-500 px-6 py-4">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <i class="fas fa-file-pdf mr-2"></i>Documento Factura
                    </h3>
                </div>
                <div class="p-6 text-center">
                    @if($orden->tieneDocumento())
                        <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-file-pdf text-4xl text-red-600"></i>
                        </div>
                        <p class="font-semibold text-gray-900 mb-4">{{ $orden->documento_nombre }}</p>
                        <a href="{{ route('inventario.ordenes-compra.ver-documento', $orden) }}" 
                           class="inline-flex items-center bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200" 
                           target="_blank">
                            <i class="fas fa-download mr-2"></i>Ver Documento
                        </a>
                    @else
                        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-file-upload text-4xl text-gray-400"></i>
                        </div>
                        <p class="text-gray-500 mb-4">No hay documento subido</p>
                        <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200 flex items-center mx-auto" 
                                onclick="abrirModalDocumento()">
                            <i class="fas fa-upload mr-2"></i>Subir Documento
                        </button>
                    @endif
                </div>
            </div>

            <!-- Anexos Adicionales -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-6 py-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <i class="fas fa-paperclip mr-2"></i>Anexos Adicionales
                        <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-white bg-opacity-20 text-white">
                            {{ $orden->cantidadAnexos() }}/5
                        </span>
                    </h3>
                    @if($orden->cantidadAnexos() < 5)
                        <button class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-3 py-1.5 rounded-lg text-sm transition-colors flex items-center" 
                                onclick="abrirModalAnexos()">
                            <i class="fas fa-plus mr-1.5"></i>Agregar
                        </button>
                    @endif
                </div>
                <div class="p-6">
                    @if($orden->tieneAnexos())
                        <div class="space-y-3">
                            @foreach($orden->anexos as $anexo)
                                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                    <div class="flex items-start justify-between">
                                        <div class="flex items-start flex-1">
                                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                                <i class="fas {{ $anexo->icono }} text-2xl text-blue-600"></i>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <h6 class="text-sm font-semibold text-gray-900 mb-1 truncate">{{ $anexo->nombre_archivo }}</h6>
                                                <div class="text-xs text-gray-500 space-y-1">
                                                    <div>{{ $anexo->tamanio_formateado }}</div>
                                                    <div>Subido por {{ $anexo->usuario->name ?? 'Sistema' }}</div>
                                                    <div>{{ $anexo->created_at->format('d/m/Y H:i') }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2 ml-3">
                                            <a href="{{ route('inventario.anexos.descargar', $anexo->id) }}" 
                                               class="bg-blue-500 hover:bg-blue-600 text-white px-2.5 py-1.5 rounded-lg text-sm transition-colors" 
                                               title="Descargar">
                                                <i class="fas fa-download"></i>
                                            </a>
                                            <form action="{{ route('inventario.anexos.eliminar', $anexo->id) }}" 
                                                  method="POST" 
                                                  onsubmit="return confirm('¿Estás seguro de eliminar este anexo?')"
                                                  class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-2.5 py-1.5 rounded-lg text-sm transition-colors" title="Eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-folder-open text-3xl text-gray-400"></i>
                            </div>
                            <p class="text-gray-500 mb-4">No hay anexos adicionales</p>
                            <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200 flex items-center mx-auto" 
                                    onclick="abrirModalAnexos()">
                                <i class="fas fa-plus mr-2"></i>Agregar Anexos
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Estadísticas -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-6 py-4">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <i class="fas fa-chart-bar mr-2"></i>Estadísticas
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 gap-4 text-center">
                        <div class="border-r border-gray-200 pr-4">
                            <div class="text-3xl font-bold text-blue-600 mb-1">{{ $orden->productos->count() }}</div>
                            <div class="text-xs text-gray-600 font-medium">Productos</div>
                        </div>
                        <div class="pl-4">
                            @php
                                $totalProductos = $orden->productos->count();
                                $dadosDeBaja = $orden->productos->where('estado', 'dado_de_baja')->count();
                                $donados = $orden->productos->where('estado', 'donado')->count();
                                $desechados = $orden->productos->where('estado', 'desechado')->count();
                                $productosIds = $orden->productos->pluck('id');
                                $asignados = \App\Models\ProductoOficina::whereIn('producto_id', $productosIds)
                                    ->where('estado', 'activa')
                                    ->count();
                                $disponibles = $totalProductos - $dadosDeBaja - $donados - $desechados - $asignados;
                            @endphp
                            <div class="text-3xl font-bold text-green-600 mb-1">{{ $disponibles }}</div>
                            <div class="text-xs text-gray-600 font-medium">Disponibles</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para subir documento -->
    <div id="subirDocumentoModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen p-4" onclick="cerrarModalDocumento(event)">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden" onclick="event.stopPropagation()">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <i class="fas fa-upload mr-2"></i>Subir Documento Factura
                    </h3>
                    <button type="button" onclick="cerrarModalDocumento(event)" class="text-white hover:text-gray-200">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <form action="{{ route('inventario.ordenes-compra.subir-documento', $orden) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="p-6 space-y-4">
                        <div>
                            <label for="numero_factura_modal" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-file-invoice text-green-500 mr-1"></i>Número de factura
                            </label>
                            <input type="text" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   id="numero_factura_modal" name="numero_factura"
                                   value="{{ old('numero_factura', $orden->numero_factura) }}"
                                   placeholder="Ej: 123456">
                        </div>
                        <div>
                            <label for="documento_factura" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-file text-blue-500 mr-1"></i>Seleccionar Archivo
                            </label>
                            <input type="file" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                   id="documento_factura" name="documento_factura" 
                                   accept=".pdf,.jpg,.jpeg,.png" required>
                            <small class="text-gray-500 text-xs mt-1 flex items-center">
                                <i class="fas fa-info-circle mr-1"></i>
                                Formatos permitidos: PDF, JPG, PNG
                            </small>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-4 flex justify-end gap-2 rounded-b-2xl border-t border-gray-200">
                        <button type="button" onclick="cerrarModalDocumento(event)" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                            Cancelar
                        </button>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center">
                            <i class="fas fa-upload mr-2"></i>Subir Documento
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para subir anexos -->
    <div id="subirAnexosModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen p-4" onclick="cerrarModalAnexos(event)">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden" onclick="event.stopPropagation()">
                <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-6 py-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <i class="fas fa-paperclip mr-2"></i>Subir Anexos Adicionales
                    </h3>
                    <button type="button" onclick="cerrarModalAnexos(event)" class="text-white hover:text-gray-200">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <form action="{{ route('inventario.ordenes-compra.subir-anexos', $orden) }}" method="POST" enctype="multipart/form-data" id="formSubirAnexos">
                    @csrf
                    <div class="p-6 space-y-4">
                        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 rounded-r">
                            <div class="flex items-center">
                                <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                                <div>
                                    <strong class="text-blue-800">Información:</strong>
                                    <p class="text-blue-700 text-sm mt-1">
                                        Puedes subir hasta <strong>{{ 5 - $orden->cantidadAnexos() }}</strong> archivo(s) más.
                                        <br>
                                        Actualmente tienes {{ $orden->cantidadAnexos() }} anexo(s) subido(s).
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="tipo_documento" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-tag text-blue-500 mr-1"></i>Tipo de Documento (Opcional)
                            </label>
                            <select class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                    id="tipo_documento" name="tipo_documento">
                                <option value="anexo">Anexo General</option>
                                <option value="cotizacion">Cotización</option>
                                <option value="comprobante">Comprobante de Pago</option>
                                <option value="especificaciones">Especificaciones Técnicas</option>
                                <option value="garantia">Garantía</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>

                        <div>
                            <label for="anexos" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-file-upload text-blue-500 mr-1"></i>Seleccionar Archivos
                            </label>
                            <input type="file" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                   id="anexos" name="anexos[]" 
                                   accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx" 
                                   multiple
                                   onchange="mostrarArchivosSeleccionados(this)">
                            <small class="text-gray-500 text-xs mt-1 flex items-center">
                                <i class="fas fa-info-circle mr-1"></i>
                                Formatos permitidos: PDF, JPG, PNG, DOC, DOCX, XLS, XLSX (Máximo 10MB por archivo)
                            </small>
                        </div>

                        <div id="archivos-preview" class="mt-4"></div>
                    </div>
                    <div class="bg-gray-50 px-6 py-4 flex justify-end gap-2 rounded-b-2xl border-t border-gray-200">
                        <button type="button" onclick="cerrarModalAnexos(event)" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center">
                            <i class="fas fa-times mr-2"></i>Cancelar
                        </button>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center">
                            <i class="fas fa-upload mr-2"></i>Subir Anexos
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    // Funciones para abrir/cerrar modales
    function abrirModalDocumento() {
        const modal = document.getElementById('subirDocumentoModal');
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function cerrarModalDocumento(event) {
        event.preventDefault();
        event.stopPropagation();
        const modal = document.getElementById('subirDocumentoModal');
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function abrirModalAnexos() {
        const modal = document.getElementById('subirAnexosModal');
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function cerrarModalAnexos(event) {
        event.preventDefault();
        event.stopPropagation();
        const modal = document.getElementById('subirAnexosModal');
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // Array para mantener los archivos seleccionados
    let archivosSeleccionados = [];

    function mostrarArchivosSeleccionados(input) {
        const preview = document.getElementById('archivos-preview');
        const maxAnexos = {{ 5 - $orden->cantidadAnexos() }};
        
        const nuevosArchivos = Array.from(input.files);
        
        if ((archivosSeleccionados.length + nuevosArchivos.length) > maxAnexos) {
            alert(`Solo puedes subir hasta ${maxAnexos} archivo(s) en total.`);
            input.value = '';
            return;
        }

        archivosSeleccionados = archivosSeleccionados.concat(nuevosArchivos);
        input.value = '';
        actualizarPreviewAnexos();
    }

    function actualizarPreviewAnexos() {
        const preview = document.getElementById('archivos-preview');
        preview.innerHTML = '';
        
        if (archivosSeleccionados.length === 0) {
            return;
        }

        const container = document.createElement('div');
        container.className = 'space-y-3';
        
        archivosSeleccionados.forEach((file, index) => {
            const ext = file.name.split('.').pop().toLowerCase();
            let icono = 'fa-file';
            let colorIcono = 'text-gray-600';
            if (ext === 'pdf') {
                icono = 'fa-file-pdf';
                colorIcono = 'text-red-600';
            } else if (['jpg', 'jpeg', 'png'].includes(ext)) {
                icono = 'fa-file-image';
                colorIcono = 'text-blue-600';
            } else if (['doc', 'docx'].includes(ext)) {
                icono = 'fa-file-word';
                colorIcono = 'text-blue-500';
            } else if (['xls', 'xlsx'].includes(ext)) {
                icono = 'fa-file-excel';
                colorIcono = 'text-green-600';
            }
            
            const tamanio = (file.size / 1024 / 1024).toFixed(2);
            const nombreSinExt = file.customName || file.name.substring(0, file.name.lastIndexOf('.')) || file.name;
            
            const item = document.createElement('div');
            item.className = 'bg-gray-50 border border-gray-200 rounded-lg p-4';
            item.innerHTML = `
                <div class="flex items-start gap-3">
                    <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas ${icono} text-2xl ${colorIcono}"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-2">
                            <input type="text" class="flex-1 px-3 py-1.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm" 
                                   value="${nombreSinExt}" 
                                   onchange="actualizarNombreArchivo(${index}, this.value)"
                                   placeholder="Nombre del archivo">
                            <span class="text-sm text-gray-600 font-medium">.${ext}</span>
                        </div>
                        <div class="text-xs text-gray-500">
                            <i class="fas fa-info-circle mr-1"></i>${tamanio} MB • Archivo ${index + 1}
                        </div>
                    </div>
                    <button type="button" class="bg-red-500 hover:bg-red-600 text-white px-2.5 py-1.5 rounded-lg transition-colors flex-shrink-0" 
                            onclick="eliminarArchivoPreview(${index})" 
                            title="Eliminar archivo">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            `;
            
            container.appendChild(item);
        });
        
        preview.appendChild(container);
    }

    function actualizarNombreArchivo(index, nuevoNombre) {
        archivosSeleccionados[index].customName = nuevoNombre;
    }

    function eliminarArchivoPreview(index) {
        archivosSeleccionados.splice(index, 1);
        actualizarPreviewAnexos();
    }

    document.getElementById('formSubirAnexos').addEventListener('submit', function(e) {
        const input = document.getElementById('anexos');
        
        if (archivosSeleccionados.length === 0) {
            e.preventDefault();
            alert('Por favor selecciona al menos un archivo.');
            return false;
        }

        const dataTransfer = new DataTransfer();
        archivosSeleccionados.forEach(file => {
            if (file.customName) {
                const ext = file.name.split('.').pop();
                const nuevoNombre = file.customName + '.' + ext;
                const nuevoFile = new File([file], nuevoNombre, { type: file.type });
                dataTransfer.items.add(nuevoFile);
            } else {
                dataTransfer.items.add(file);
            }
        });
        
        input.files = dataTransfer.files;
    });

    // Limpiar array cuando se cierra el modal
    const anexosModal = document.getElementById('subirAnexosModal');
    if (anexosModal) {
        anexosModal.addEventListener('click', function(e) {
            if (e.target === anexosModal) {
                archivosSeleccionados = [];
                document.getElementById('archivos-preview').innerHTML = '';
                document.getElementById('anexos').value = '';
            }
        });
    }
    </script>
    @endpush
@endsection
