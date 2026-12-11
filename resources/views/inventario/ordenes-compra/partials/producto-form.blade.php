<!-- Formulario completo de creación de producto para proceso de compra -->
<div class="campos-producto-nuevo">
    <!-- Tipo de Producto (Tangible/Intangible) -->
    <div class="row mb-4">
        <div class="col-12">
            <label class="form-label">Tipo de Producto <span class="text-danger">*</span></label>
            <div class="row">
                <div class="col-md-6">
                    <div class="card border-2" id="card-tangible-{{ $index }}" style="cursor: pointer; border-color: #007bff !important;">
                        <div class="card-body text-center">
                            <input type="radio" class="form-check-input" name="productos[{{ $index }}][tipo]" value="tangible" id="tipo_tangible_{{ $index }}" checked>
                            <label class="form-check-label w-100" for="tipo_tangible_{{ $index }}">
                                <i class="fas fa-box fa-2x text-primary mb-2"></i>
                                <h6 class="card-title">Producto Tangible</h6>
                                <p class="card-text small text-muted">Productos físicos, equipos, materiales y suministros</p>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-2" id="card-intangible-{{ $index }}" style="cursor: pointer; border-color: #6c757d !important;">
                        <div class="card-body text-center">
                            <input type="radio" class="form-check-input" name="productos[{{ $index }}][tipo]" value="intangible" id="tipo_intangible_{{ $index }}">
                            <label class="form-check-label w-100" for="tipo_intangible_{{ $index }}">
                                <i class="fas fa-cloud fa-2x text-info mb-2"></i>
                                <h6 class="card-title">Producto Intangible</h6>
                                <p class="card-text small text-muted">Software, licencias, suscripciones y servicios digitales</p>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tipo de Gestión (Individual/Lote) - Solo para Tangibles -->
    <div class="row mb-4" id="tipo-gestion-container-{{ $index }}">
        <div class="col-12">
            <label class="form-label">Tipo de Gestión <span class="text-danger">*</span></label>
            <div class="row">
                <div class="col-md-6">
                    <div class="card border-2" id="card-individual-{{ $index }}" style="cursor: pointer; border-color: #007bff !important;">
                        <div class="card-body text-center">
                            <input type="radio" class="form-check-input" name="productos[{{ $index }}][tipo_producto]" value="individual" id="tipo_individual_{{ $index }}" checked>
                            <label class="form-check-label w-100" for="tipo_individual_{{ $index }}">
                                <i class="fas fa-box fa-2x text-primary mb-2"></i>
                                <h6 class="card-title">Producto Individual</h6>
                                <p class="card-text small text-muted">Para productos únicos o comprados individualmente</p>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-2" id="card-lote-{{ $index }}" style="cursor: pointer; border-color: #6c757d !important;">
                        <div class="card-body text-center">
                            <input type="radio" class="form-check-input" name="productos[{{ $index }}][tipo_producto]" value="lote" id="tipo_lote_{{ $index }}">
                            <label class="form-check-label w-100" for="tipo_lote_{{ $index }}">
                                <i class="fas fa-boxes fa-2x text-secondary mb-2"></i>
                                <h6 class="card-title">Producto en Lote</h6>
                                <p class="card-text small text-muted">Para productos comprados en cantidad (múltiples unidades)</p>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Identificador (Código de Barras o Número de Licencia) -->
        <div class="col-md-6 mb-3">
            <label for="identificador_{{ $index }}" class="form-label" id="label-identificador-{{ $index }}">
                Código de Barras
            </label>
            <input type="text" class="form-control @error('codigo_barras') is-invalid @enderror" 
                   id="codigo_barras_{{ $index }}" name="productos[{{ $index }}][codigo_barras]" 
                   placeholder="Ej: 1234567890123">
            <input type="text" class="form-control @error('nro_licencia') is-invalid @enderror" 
                   id="nro_licencia_{{ $index }}" name="productos[{{ $index }}][nro_licencia]" 
                   placeholder="Ej: LIC-2024-001" 
                   style="display: none">
        </div>

        <!-- Nombre -->
        <div class="col-md-6 mb-3">
            <label for="nombre_{{ $index }}" class="form-label">Nombre del Producto <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                   id="nombre_{{ $index }}" name="productos[{{ $index }}][nombre]" 
                   placeholder="Ej: Laptop Dell Inspiron" required>
        </div>
    </div>


    <!-- Tipo de Licencia (solo para productos intangibles) -->
    <div class="row" id="campo-tipo-licencia-{{ $index }}" style="display: none;">
        <div class="col-md-6 mb-3">
            <label for="tipo_licencia_{{ $index }}" class="form-label">Tipo de Licencia <span class="text-danger">*</span></label>
            <select class="form-control @error('tipo_licencia') is-invalid @enderror" 
                    id="tipo_licencia_{{ $index }}" name="productos[{{ $index }}][tipo_licencia]">
                <option value="">Seleccionar tipo</option>
                <option value="named_user">Named User (Usuario específico)</option>
                <option value="concurrente">Concurrente (Múltiples usuarios)</option>
                <option value="dispositivo">Por Dispositivo</option>
                <option value="sitio">Licencia de Sitio</option>
            </select>
        </div>
    </div>
    
    <div class="row">
        <!-- Categoría -->
        <div class="col-md-4 mb-3">
            <label for="categoria_id_{{ $index }}" class="form-label">Categoría</label>
            <div class="input-group">
                <select class="form-control @error('categoria_id') is-invalid @enderror" 
                        id="categoria_id_{{ $index }}" name="productos[{{ $index }}][categoria_id]">
                    <option value="">Seleccionar categoría</option>
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                    @endforeach
                </select>
                <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#crearCategoriaModal">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
        </div>

        <!-- Stock Mínimo -->
        <div class="col-md-4 mb-3">
            <label for="stock_minimo_{{ $index }}" class="form-label">Stock Mínimo</label>
            <input type="number" class="form-control @error('stock_minimo') is-invalid @enderror" 
                   id="stock_minimo_{{ $index }}" name="productos[{{ $index }}][stock_minimo]" 
                   min="0" value="1">
        </div>

        <!-- Unidad de Medida -->
        <div class="col-md-4 mb-3">
            <label for="unidad_medida_{{ $index }}" class="form-label">Unidad de Medida <span class="text-danger">*</span></label>
            <select class="form-control @error('unidad_medida') is-invalid @enderror" 
                    id="unidad_medida_{{ $index }}" name="productos[{{ $index }}][unidad_medida]" required>
                <option value="unidad" selected>Unidad</option>
                <option value="caja">Caja</option>
                <option value="kg">Kilogramo</option>
                <option value="litro">Litro</option>
                <option value="metro">Metro</option>
                <option value="par">Par</option>
            </select>
        </div>
    </div>

    <div class="row">
        <!-- Estado -->
        <div class="col-md-4 mb-3">
            <label for="estado_{{ $index }}" class="form-label">Estado <span class="text-danger">*</span></label>
            <select class="form-control @error('estado') is-invalid @enderror" 
                    id="estado_{{ $index }}" name="productos[{{ $index }}][estado]" required>
                <option value="pendiente_decreto_alta" selected>Pendiente decreto alta</option>
                <option value="disponible">Disponible</option>
                <option value="asignado">Asignado</option>
                <option value="donado">Donado</option>
                <option value="rematado">Rematado</option>
                <option value="dado_de_baja">Dado de Baja</option>
            </select>
        </div>

        <!-- Fecha de Adquisición -->
        <div class="col-md-4 mb-3">
            <label for="fecha_adquisicion_{{ $index }}" class="form-label">Fecha de Adquisición</label>
            <input type="date" class="form-control @error('fecha_adquisicion') is-invalid @enderror" 
                   id="fecha_adquisicion_{{ $index }}" name="productos[{{ $index }}][fecha_adquisicion]" 
                   value="{{ date('Y-m-d') }}">
        </div>

        <!-- Fecha de Vencimiento -->
        <div class="col-md-4 mb-3">
            <label for="fecha_vencimiento_{{ $index }}" class="form-label" id="label-fecha-vencimiento-{{ $index }}">
                Fecha de Vencimiento
            </label>
            <input type="date" class="form-control @error('fecha_vencimiento') is-invalid @enderror" 
                   id="fecha_vencimiento_{{ $index }}" name="productos[{{ $index }}][fecha_vencimiento]">
            <input type="date" class="form-control @error('fecha_vencimiento_licencia') is-invalid @enderror" 
                   id="fecha_vencimiento_licencia_{{ $index }}" name="productos[{{ $index }}][fecha_vencimiento_licencia]"
                   style="display: none">
        </div>
    </div>

    <div class="row">
        <!-- Precio de Compra para la orden -->
        <div class="col-md-4 mb-3">
            <label for="precio_unitario_{{ $index }}" class="form-label">Precio de Compra (CLP) <span class="text-danger">*</span></label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">CLP</span>
                </div>
                <input type="number" class="form-control precio-input" 
                       id="precio_unitario_{{ $index }}" name="productos[{{ $index }}][precio_unitario]" 
                       min="0" step="1" placeholder="0" required>
            </div>
        </div>

        <!-- Cantidad para la orden -->
        <div class="col-md-4 mb-3">
            <label for="cantidad_solicitada_{{ $index }}" class="form-label">Cantidad <span class="text-danger">*</span></label>
            <input type="number" class="form-control cantidad-input" 
                   id="cantidad_solicitada_{{ $index }}" name="productos[{{ $index }}][cantidad_solicitada]" 
                   min="1" required>
        </div>

        <!-- Subtotal -->
        <div class="col-md-4 mb-3">
            <label class="form-label">Subtotal</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">CLP</span>
                </div>
                <input type="text" class="form-control subtotal-display" readonly>
            </div>
        </div>
    </div>

    <!-- Marca -->
    <div class="mb-3">
        <label for="marca_{{ $index }}" class="form-label">Marca</label>
        <input type="text" class="form-control @error('marca') is-invalid @enderror" 
               id="marca_{{ $index }}" name="productos[{{ $index }}][marca]" 
               placeholder="Ej: Dell, HP, Samsung">
    </div>

    <!-- Campos de Trazabilidad Individual (solo para productos en lote) -->
    <div class="card mt-4" id="trazabilidad-container-{{ $index }}" style="display: none;">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold text-info">
                <i class="fas fa-barcode me-2"></i>Información de Trazabilidad por Lote
            </h6>
            <small class="text-muted">Estos campos se generan automáticamente para el lote del producto</small>
        </div>
        <div class="card-body">
            <div class="row">
                <!-- Lote -->
                <div class="col-md-6 mb-3" id="campo-lote-{{ $index }}">
                    <label for="lote_{{ $index }}" class="form-label">
                        <span id="label-lote-{{ $index }}">Lote</span>
                    </label>
                    <input type="text" class="form-control @error('lote') is-invalid @enderror" 
                           id="lote_{{ $index }}" name="productos[{{ $index }}][lote]" 
                           placeholder="Se genera automáticamente" readonly>
                    <div class="form-text" id="help-lote-{{ $index }}">
                        Se genera automáticamente con formato: LOTE-YYYYMMDD-XXXX
                    </div>
                </div>

                <!-- Número de Serie (solo para productos individuales) -->
                <div class="col-md-6 mb-3" id="campo-numero-serie-{{ $index }}">
                    <label for="numero_serie_{{ $index }}" class="form-label">Número de Serie</label>
                    <input type="text" class="form-control @error('numero_serie') is-invalid @enderror" 
                           id="numero_serie_{{ $index }}" name="productos[{{ $index }}][numero_serie]" 
                           placeholder="Se genera automáticamente" readonly>
                    <div class="form-text">Se genera automáticamente para productos individuales</div>
                </div>
            </div>

            <div class="row">
                <!-- Observaciones Individuales -->
                <div class="col-md-12 mb-3">
                    <label for="observaciones_individual_{{ $index }}" class="form-label">Observaciones del Producto</label>
                    <textarea class="form-control @error('observaciones_individual') is-invalid @enderror" 
                              id="observaciones_individual_{{ $index }}" name="productos[{{ $index }}][observaciones_individual]" rows="2" 
                              placeholder="Observaciones específicas del producto"></textarea>
                    <div class="form-text">Opcional: Notas específicas del producto</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Descripción -->
    <div class="mb-3">
        <label for="descripcion_{{ $index }}" class="form-label">Descripción</label>
        <textarea class="form-control @error('descripcion') is-invalid @enderror" 
                  id="descripcion_{{ $index }}" name="productos[{{ $index }}][descripcion]" rows="3" 
                  placeholder="Descripción detallada del producto"></textarea>
    </div>
</div>
