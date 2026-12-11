@extends('layouts.inventario')

@section('title', 'Crear Proceso de Compra')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-shopping-cart me-2"></i>Crear Proceso de Compra
                    </h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('inventario.ordenes-compra.store') }}" method="POST">
                        @csrf
                        
                        <!-- Información de la Orden -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <label class="form-label">Número de Orden <span class="text-danger">*</span></label>
                                <input type="text" name="numero_orden" class="form-control" value="{{ old('numero_orden') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Proveedor <span class="text-danger">*</span></label>
                                <select name="proveedor_id" class="form-control" required>
                                    <option value="">Seleccionar proveedor...</option>
                                    @foreach($proveedores as $proveedor)
                                        <option value="{{ $proveedor->id }}" {{ old('proveedor_id') == $proveedor->id ? 'selected' : '' }}>
                                            {{ $proveedor->razon_social }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Fecha Orden <span class="text-danger">*</span></label>
                                <input type="date" name="fecha_orden" class="form-control" value="{{ old('fecha_orden', date('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Fecha Entrega Esperada</label>
                                <input type="date" name="fecha_entrega_esperada" class="form-control" value="{{ old('fecha_entrega_esperada') }}">
                            </div>
                        </div>
                        
                        <!-- Selector Inteligente de Productos -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="card border-0 bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title mb-3">
                                            <i class="fas fa-box me-2"></i>Agregar Productos a la Orden
                                        </h6>
                                        
                                        <!-- Selector de Tipo -->
                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label fw-bold">Tipo de Producto</label>
                                                <div class="btn-group w-100" role="group">
                                                    <input type="radio" class="btn-check" name="tipo_producto_global" id="producto_nuevo" value="nuevo" checked>
                                                    <label class="btn btn-outline-primary" for="producto_nuevo">
                                                        <i class="fas fa-plus me-1"></i>Nuevo
                                                    </label>
                                                    
                                                    <input type="radio" class="btn-check" name="tipo_producto_global" id="producto_existente" value="existente">
                                                    <label class="btn btn-outline-success" for="producto_existente">
                                                        <i class="fas fa-search me-1"></i>Existente
                                                    </label>
                                                </div>
                                            </div>
                                            
                                            <!-- Búsqueda de Producto Existente -->
                                            <div class="col-md-8" id="busqueda_producto_container" style="display: none;">
                                                <label class="form-label fw-bold">Seleccionar Producto</label>
                                                <div class="input-group">
                                                    <select class="form-select" id="select_producto_existente">
                                                        <option value="">Seleccionar producto...</option>
                                                    </select>
                                                    <button class="btn btn-outline-secondary" type="button" id="btn_agregar_existente" disabled>
                                                        <i class="fas fa-plus me-1"></i>Agregar
                                                    </button>
                                                </div>
                                                
                                                <!-- Info del Producto Seleccionado -->
                                                <div id="info_producto_seleccionado" class="mt-2" style="display: none;">
                                                    <div class="alert alert-info py-2">
                                                        <small>
                                                            <i class="fas fa-info-circle me-1"></i>
                                                            <span id="info_texto"></span>
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Contenedor de Productos -->
                        <div id="productos-container">
                            <!-- Los productos se agregarán aquí dinámicamente -->
                        </div>
                        
                        <!-- Botones -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i>Crear Orden
                                </button>
                                <a href="{{ route('inventario.ordenes-compra.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-1"></i>Cancelar
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Template de Producto (oculto) -->
<template id="template-producto">
    <div class="producto-item border p-3 mb-3 rounded">
        <!-- Campos ocultos -->
        <input type="hidden" name="productos[INDEX][es_producto_existente]" value="0" class="es-producto-existente">
        <input type="hidden" name="productos[INDEX][producto_id_existente]" value="" class="producto-id-existente">
        
        <!-- Header del Producto -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0 text-primary">
                <i class="fas fa-box me-2"></i>
                <span class="producto-titulo">Producto Nuevo</span>
            </h6>
            <button type="button" class="btn btn-sm btn-outline-danger remove-producto">
                <i class="fas fa-trash"></i>
            </button>
        </div>
        
        <!-- Info del Producto Existente -->
        <div class="producto-existente-info mb-3" style="display: none;">
            <div class="alert alert-success py-2">
                <small>
                    <i class="fas fa-check-circle me-1"></i>
                    <strong>Producto:</strong> <span class="producto-nombre-info"></span> | 
                    <strong>Tipo:</strong> <span class="producto-tipo-info"></span> | 
                    <strong>ID:</strong> <span class="producto-identificador-info"></span>
                </small>
            </div>
        </div>
        
        <!-- Campos del Producto -->
        <div class="campos-producto">
            <!-- Campos para Producto Nuevo -->
            <div class="campos-producto-nuevo">
                <!-- Tipo y Categoría -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Tipo de Producto <span class="text-danger">*</span></label>
                        <select name="productos[INDEX][tipo]" class="form-control tipo-producto" required>
                            <option value="tangible">Tangible</option>
                            <option value="intangible">Intangible</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Categoría <span class="text-danger">*</span></label>
                        <select name="productos[INDEX][categoria_id]" class="form-control" required>
                            <option value="">Seleccionar categoría...</option>
                            @foreach($categorias as $categoria)
                                <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <!-- Identificadores -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Código de Barras</label>
                        <input type="text" name="productos[INDEX][codigo_barras]" class="form-control" placeholder="Opcional">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Número de Licencia</label>
                        <input type="text" name="productos[INDEX][nro_licencia]" class="form-control" placeholder="Opcional">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Número de Serie</label>
                        <input type="text" name="productos[INDEX][numero_serie]" class="form-control" placeholder="Opcional">
                    </div>
                </div>
                
                <!-- Información Básica -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Nombre del Producto <span class="text-danger">*</span></label>
                        <input type="text" name="productos[INDEX][nombre]" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Marca</label>
                        <input type="text" name="productos[INDEX][marca]" class="form-control" placeholder="Opcional">
                    </div>
                </div>
                
                <!-- Campos Intangibles (inicialmente ocultos) -->
                <div class="campos-intangibles" style="display: none;">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Tipo de Licencia</label>
                            <select name="productos[INDEX][tipo_licencia]" class="form-control">
                                <option value="">Seleccionar...</option>
                                <option value="individual">Individual</option>
                                <option value="empresarial">Empresarial</option>
                                <option value="estudiante">Estudiante</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Usuarios Permitidos</label>
                            <input type="number" name="productos[INDEX][usuarios_permitidos]" class="form-control" min="1" placeholder="Número de usuarios">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Campos para Producto Existente (simplificados) -->
            <div class="campos-producto-existente" style="display: none;">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Cantidad <span class="text-danger">*</span></label>
                        <input type="number" name="productos[INDEX][cantidad]" class="form-control cantidad-input" min="1" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Precio Unitario <span class="text-danger">*</span></label>
                        <input type="number" name="productos[INDEX][precio_unitario]" class="form-control precio-input" step="0.01" min="0" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Subtotal</label>
                        <input type="text" class="form-control subtotal-display" readonly>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Variables globales
    let productosData = [];
    let productoIndex = 0;
    
    // Elementos del DOM
    const tipoProductoNuevo = document.getElementById('producto_nuevo');
    const tipoProductoExistente = document.getElementById('producto_existente');
    const busquedaContainer = document.getElementById('busqueda_producto_container');
    const selectProductoExistente = document.getElementById('select_producto_existente');
    const btnAgregarExistente = document.getElementById('btn_agregar_existente');
    const productosContainer = document.getElementById('productos-container');
    
    // Event listeners
    if (tipoProductoNuevo) tipoProductoNuevo.addEventListener('change', toggleBusqueda);
    if (tipoProductoExistente) tipoProductoExistente.addEventListener('change', toggleBusqueda);
    
    // Toggle búsqueda de productos
    function toggleBusqueda() {
        if (tipoProductoExistente.checked) {
            busquedaContainer.style.display = 'block';
            cargarProductosEnSelect();
        } else {
            busquedaContainer.style.display = 'none';
        }
    }
    
    // Cargar productos en el select
    function cargarProductosEnSelect() {
        const xhr = new XMLHttpRequest();
        xhr.open('GET', @json(route('inventario.productos.buscar', ['todos' => 1])), true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.setRequestHeader('Accept', 'application/json');
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (csrfToken) {
            xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken.getAttribute('content'));
        }
        
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    productosData = Array.isArray(response) ? response : [];
                    
                    // Limpiar y poblar select
                    selectProductoExistente.innerHTML = '<option value="">Seleccionar producto...</option>';
                    
                    productosData.forEach(producto => {
                        const option = document.createElement('option');
                        option.value = producto.id;
                        
                        const identificador = producto.identificador || 'Sin ID';
                        const tipoTexto = producto.tipo === 'tangible' ? 'Tangible' : 'Intangible';
                        const cantidadInfo = producto.cantidad_unidades > 1 ? ` (${producto.cantidad_unidades} unidades)` : '';
                        
                        option.textContent = `${producto.nombre} - ${identificador} - ${tipoTexto}${cantidadInfo}`;
                        selectProductoExistente.appendChild(option);
                    });
                } catch (e) {
                    console.error('Error al cargar productos:', e);
                    selectProductoExistente.innerHTML = '<option value="">Error al cargar productos</option>';
                }
            }
        };
        
        xhr.send();
    }
    
    // Manejar selección de producto existente
    if (selectProductoExistente) {
        selectProductoExistente.addEventListener('change', function() {
            const infoDiv = document.getElementById('info_producto_seleccionado');
            const infoTexto = document.getElementById('info_texto');
            
            if (this.value) {
                const producto = productosData.find(p => p.id == this.value);
                if (producto) {
                    const identificador = producto.identificador || 'Sin ID';
                    const cantidadInfo = producto.cantidad_unidades > 1 ? ` (${producto.cantidad_unidades} unidades disponibles)` : '';
                    
                    infoTexto.textContent = `${producto.nombre} - ${identificador} - ${producto.tipo}${cantidadInfo}`;
                    infoDiv.style.display = 'block';
                    btnAgregarExistente.disabled = false;
                }
            } else {
                infoDiv.style.display = 'none';
                btnAgregarExistente.disabled = true;
            }
        });
    }
    
    // Manejar botón agregar producto existente
    if (btnAgregarExistente) {
        btnAgregarExistente.addEventListener('click', function() {
            const productoId = selectProductoExistente.value;
            if (productoId) {
                const producto = productosData.find(p => p.id == productoId);
                if (producto) {
                    agregarProductoExistente(producto);
                }
            }
        });
    }
    
    // Función para agregar producto existente
    function agregarProductoExistente(producto) {
        // Crear nuevo elemento de producto
        const nuevoProducto = crearProductoItem(productoIndex);
        
        // Configurar como producto existente
        nuevoProducto.querySelector('.es-producto-existente').value = '1';
        nuevoProducto.querySelector('.producto-id-existente').value = producto.id;
        nuevoProducto.querySelector('.producto-titulo').textContent = `Producto Existente: ${producto.nombre}`;
        
        // Mostrar información del producto
        const infoDiv = nuevoProducto.querySelector('.producto-existente-info');
        infoDiv.style.display = 'block';
        nuevoProducto.querySelector('.producto-nombre-info').textContent = producto.nombre;
        nuevoProducto.querySelector('.producto-tipo-info').textContent = producto.tipo;
        nuevoProducto.querySelector('.producto-identificador-info').textContent = producto.identificador;
        
        // Ocultar campos de producto nuevo
        nuevoProducto.querySelector('.campos-producto-nuevo').style.display = 'none';
        nuevoProducto.querySelector('.campos-producto-existente').style.display = 'block';
        
        // Mostrar el producto
        nuevoProducto.style.display = 'block';
        
        // Agregar al contenedor
        productosContainer.appendChild(nuevoProducto);
        
        // Limpiar selección
        selectProductoExistente.value = '';
        document.getElementById('info_producto_seleccionado').style.display = 'none';
        btnAgregarExistente.disabled = true;
        
        // Incrementar índice
        productoIndex++;
    }
    
    // Función para crear un nuevo item de producto
    function crearProductoItem(index) {
        const template = document.getElementById('template-producto');
        const nuevoProducto = template.content.cloneNode(true);
        
        // Actualizar índices en todos los campos
        nuevoProducto.querySelectorAll('input, select, textarea').forEach(input => {
            const name = input.getAttribute('name');
            if (name) {
                input.setAttribute('name', name.replace('[INDEX]', `[${index}]`));
            }
        });
        
        return nuevoProducto;
    }
});
</script>
@endsection


