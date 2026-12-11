@extends('layouts.inventario')

@section('title', 'Editar Proceso de Compra')
@section('page-title', 'Editar Proceso de Compra')
@section('page-description', 'Modificar los datos del proceso de compra')

@section('content')
    <!-- Header -->
    <div class="bg-gradient-to-r from-yellow-600 to-orange-600 rounded-2xl shadow-xl p-6 mb-6 text-white">
        <div class="flex items-center justify-between flex-wrap">
            <div class="mb-4 lg:mb-0">
                <h1 class="text-3xl font-bold mb-2 flex items-center">
                    <i class="fas fa-edit mr-3"></i>Editar Proceso de Compra
                </h1>
                <p class="text-yellow-100 flex items-center">
                    <i class="fas fa-info-circle mr-2"></i>Modificar los datos del proceso
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('inventario.ordenes-compra.index') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>Volver
                </a>
            </div>
        </div>
    </div>

    <form action="{{ route('inventario.ordenes-compra.update', $orden) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Información Básica -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <i class="fas fa-info-circle mr-2"></i>Información del Proceso
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Número de Orden -->
                        <div class="md:col-span-2">
                            <label for="numero_orden" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-hashtag text-blue-500 mr-1"></i>Número de Proceso <span class="text-red-500">*</span>
                            </label>
                            <input type="text" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('numero_orden') border-red-500 @enderror {{ $errors->has('numero_orden') ? '' : 'border-gray-300' }}" 
                                   id="numero_orden" name="numero_orden" value="{{ old('numero_orden', $orden->numero_orden) }}" 
                                   placeholder="Ej: PC-2024-0001" required>
                            @error('numero_orden')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Fecha de Orden -->
                        <div>
                            <label for="fecha_orden" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-calendar text-blue-500 mr-1"></i>Fecha del Proceso <span class="text-red-500">*</span>
                            </label>
                            <input type="date" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('fecha_orden') border-red-500 @enderror {{ $errors->has('fecha_orden') ? '' : 'border-gray-300' }}" 
                                   id="fecha_orden" name="fecha_orden" value="{{ old('fecha_orden', $orden->fecha_orden->format('Y-m-d')) }}" required>
                            @error('fecha_orden')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Proveedor -->
                        <div>
                            <label for="proveedor_id" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-building text-blue-500 mr-1"></i>Proveedor <span class="text-red-500">*</span>
                            </label>
                            <select class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('proveedor_id') border-red-500 @enderror {{ $errors->has('proveedor_id') ? '' : 'border-gray-300' }}" 
                                    id="proveedor_id" name="proveedor_id" required>
                                <option value="">Seleccionar proveedor</option>
                                @foreach($proveedores as $proveedor)
                                    <option value="{{ $proveedor->id }}" {{ old('proveedor_id', $orden->proveedor_id) == $proveedor->id ? 'selected' : '' }}>
                                        {{ $proveedor->razon_social }}
                                    </option>
                                @endforeach
                            </select>
                            @error('proveedor_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Fuente de Financiamiento -->
                        <div>
                            <label for="fuente_financiamiento" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-dollar-sign text-blue-500 mr-1"></i>Fuente de Financiamiento <span class="font-normal text-gray-400">(opcional)</span>
                            </label>
                            <input type="number" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('fuente_financiamiento') border-red-500 @enderror {{ $errors->has('fuente_financiamiento') ? '' : 'border-gray-300' }}" 
                                   id="fuente_financiamiento" name="fuente_financiamiento" value="{{ old('fuente_financiamiento', $orden->fuente_financiamiento) }}" 
                                   placeholder="Ej: 12345">
                            @error('fuente_financiamiento')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documento Factura -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <i class="fas fa-file-invoice mr-2"></i>Documento Factura
                    </h3>
                </div>
                <div class="p-6">
                    @if($orden->documento_factura)
                        <div class="bg-green-50 border-l-4 border-green-400 p-4 rounded-r-lg mb-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <i class="fas fa-check-circle text-green-400 mr-3"></i>
                                    <div>
                                        <div class="text-green-800 font-medium">Documento actual:</div>
                                        <div class="text-green-700 text-sm">{{ basename($orden->documento_factura) }}</div>
                                    </div>
                                </div>
                                <a href="{{ route('inventario.ordenes-compra.ver-documento', $orden) }}" target="_blank" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 rounded-lg text-sm transition-colors flex items-center">
                                    <i class="fas fa-eye mr-1.5"></i>Ver
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg mb-4">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-triangle text-yellow-600 mr-3"></i>
                                <p class="text-yellow-800">No hay documento de factura subido para este proceso.</p>
                            </div>
                        </div>
                    @endif

                    <div class="mb-4">
                        <label for="numero_factura" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-file-invoice text-green-500 mr-1"></i>Número de factura <span class="font-normal text-gray-400">(folio proveedor)</span>
                        </label>
                        <input type="text" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('numero_factura') border-red-500 @enderror {{ $errors->has('numero_factura') ? '' : 'border-gray-300' }}"
                               id="numero_factura" name="numero_factura" value="{{ old('numero_factura', $orden->numero_factura) }}"
                               placeholder="Ej: 123456">
                        <small class="text-gray-500 text-xs mt-1 flex items-center">
                            <i class="fas fa-info-circle mr-1"></i>
                            Se propone al registrar bienes municipales vinculados a esta orden.
                        </small>
                        @error('numero_factura')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="documento_factura" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-upload text-green-500 mr-1"></i>Subir/Actualizar Factura
                        </label>
                        <input type="file" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 {{ $errors->has('documento_factura') ? 'border-red-500' : 'border-gray-300' }}" 
                               id="documento_factura" name="documento_factura" accept=".pdf,.jpg,.jpeg,.png">
                        <small class="text-gray-500 text-xs mt-1 flex items-center">
                            <i class="fas fa-info-circle mr-1"></i>
                            Formatos permitidos: PDF, JPG, JPEG, PNG. Máximo 10MB.
                        </small>
                        @error('documento_factura')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden mb-6">
            <div class="px-6 py-4" style="background:linear-gradient(to right,#059669,#0d9488);">
                <h3 class="text-lg font-semibold flex items-center" style="color:#fff;">
                    <i class="fas fa-layer-group mr-2"></i>Lote de recepción municipal
                </h3>
            </div>
            <div class="p-6">
                @if($orden->loteRecepcion)
                    <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                        <p class="font-semibold">Ya existe un lote vinculado a esta orden.</p>
                        <p class="mt-1"><strong>Código:</strong> {{ $orden->loteRecepcion->codigo }}</p>
                        @if($orden->loteRecepcion->descripcion)
                            <p class="mt-1 text-emerald-800">{{ $orden->loteRecepcion->descripcion }}</p>
                        @endif
                        <p class="mt-2 text-xs text-emerald-800/90">Los nuevos ingresos de inventario que marques con esta orden pueden asociarse automáticamente a este lote.</p>
                    </div>
                @else
                    <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
                        <p class="font-semibold">Sin lote de recepción vinculado</p>
                        <p class="mt-1 leading-relaxed">Al guardar esta orden se creará automáticamente el lote <code class="text-xs bg-white px-1 rounded">LOTE-OC-{{ $orden->id }}</code> para recepcionar los bienes en bodega.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Productos Asociados -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden mb-6">
            <div class="bg-gradient-to-r from-yellow-500 to-orange-500 px-6 py-4">
                <h3 class="text-lg font-semibold text-white flex items-center">
                    <i class="fas fa-boxes mr-2"></i>Productos Asociados a este Proceso
                </h3>
            </div>
            <div class="overflow-x-auto">
                @if($orden->productos && $orden->productos->count() > 0)
                    <table class="min-w-full bg-white">
                        <thead class="bg-gradient-to-r from-yellow-50 to-orange-50">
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
                                    <i class="fas fa-calendar mr-2"></i>Fecha Adquisición
                                </th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    <i class="fas fa-cog mr-2"></i>Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($orden->productos as $producto)
                                <tr class="hover:bg-yellow-50 transition-colors duration-150">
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
                                                'asignado' => 'bg-blue-100 text-blue-800',
                                                default => 'bg-gray-100 text-gray-800'
                                            };
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badgeClass }}">
                                            {{ \App\Support\ProductoEstado::label($estadoVisible) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        @php
                                            // Para productos de un lote, todos deberían tener la misma fecha
                                            // Prioridad: fecha_adquisicion del producto > fecha_orden de la orden de compra
                                            $fechaAdquisicion = $producto->fecha_adquisicion;
                                            
                                            // Si no tiene fecha_adquisicion, usar la fecha de la orden de compra
                                            // Esto asegura que todos los productos del mismo lote tengan la misma fecha
                                            if (!$fechaAdquisicion && $orden->fecha_orden) {
                                                $fechaAdquisicion = $orden->fecha_orden;
                                            }
                                            
                                            // Si aún no tiene, intentar obtenerla del historial de compras (último recurso)
                                            if (!$fechaAdquisicion && $producto->historialCompras && $producto->historialCompras->count() > 0) {
                                                $fechaAdquisicion = $producto->historialCompras->first()->fecha_compra;
                                            }
                                        @endphp
                                        <span class="text-sm text-gray-900">
                                            {{ $fechaAdquisicion ? \Carbon\Carbon::parse($fechaAdquisicion)->format('d/m/Y') : 'N/A' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <a href="{{ route('inventario.productos.show', $producto->id) }}" class="inline-flex items-center bg-blue-500 hover:bg-blue-600 text-white px-3 py-1.5 rounded-lg text-sm transition-colors duration-200" title="Ver Producto">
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
                                    <p class="text-blue-700 font-medium">No hay productos asociados a este proceso de compra.</p>
                                    <p class="text-blue-600 text-sm mt-1">Puedes agregarlos desde el formulario de creación de productos.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="flex justify-end gap-3">
            <a href="{{ route('inventario.ordenes-compra.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg font-semibold transition-colors duration-200 flex items-center">
                <i class="fas fa-arrow-left mr-2"></i>Cancelar
            </a>
            <button type="submit" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-6 py-2.5 rounded-lg font-semibold transition-all duration-200 shadow-lg hover:shadow-xl flex items-center">
                <i class="fas fa-save mr-2"></i>Guardar Cambios
            </button>
        </div>
    </form>
@endsection
