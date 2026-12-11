<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="form-label" for="codigo_barras">Código de barras</label>
        <input type="text" id="codigo_barras" name="codigo_barras" class="form-input" placeholder="Ej: 1234567890123">
    </div>
    <div>
        <label class="form-label" for="nombre">Nombre del producto</label>
        <input type="text" id="nombre" name="nombre" class="form-input" placeholder="Ej: Laptop Dell Inspiron" required>
    </div>
    <div class="md:col-span-2">
        <label class="form-label" for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" rows="3" class="form-textarea" placeholder="Descripción detallada del lote"></textarea>
    </div>
</div>

@include('inventario.productos.partials.shared_selects')

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
    <div>
        <label class="form-label" for="cantidad_agregada">Cantidad agregada</label>
        <input type="number" id="cantidad_agregada" name="cantidad_agregada" class="form-input" value="{{ old('cantidad_agregada', 1) }}" min="1" required>
        <p class="form-help">Número total de unidades que ingresan al inventario.</p>
    </div>
    <div>
        <label class="form-label" for="stock_minimo">Stock mínimo</label>
        <input type="number" id="stock_minimo" name="stock_minimo" class="form-input" value="{{ old('stock_minimo') }}" min="0">
        <p class="form-help">Umbral para alertas de stock bajo.</p>
    </div>
    <div>
        <label class="form-label" for="unidad_medida">Unidad de medida</label>
        <select id="unidad_medida" name="unidad_medida" class="form-select" required>
            <option value="unidad">Unidad</option>
            <option value="caja">Caja</option>
            <option value="kg">Kilogramo</option>
            <option value="litro">Litro</option>
            <option value="metro">Metro</option>
            <option value="par">Par</option>
        </select>
    </div>
</div>

@include('inventario.productos.partials.shared_estado')

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
    <div>
        <label class="form-label" for="numero_serie">Número de serie base</label>
        <input type="text" id="numero_serie" name="numero_serie" class="form-input bg-slate-100" value="{{ old('numero_serie') }}" readonly>
        <p class="form-help">Se replica por cada unidad del lote.</p>
    </div>
</div>

<div class="mt-4">
    <label class="form-label" for="observaciones_individual">Observaciones del ingreso</label>
    <textarea id="observaciones_individual" name="observaciones_individual" rows="2" class="form-textarea" placeholder="Notas generales del lote"></textarea>
</div>
