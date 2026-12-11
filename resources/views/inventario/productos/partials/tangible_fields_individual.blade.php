<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="form-label" for="codigo_barras">Código de barras</label>
        <input type="text" id="codigo_barras" name="codigo_barras" class="form-input" placeholder="Ej: 1234567890123">
    </div>
    <div>
        <label class="form-label" for="numero_serie">Número de serie</label>
        <input type="text" id="numero_serie" name="numero_serie" class="form-input" placeholder="Opcional">
    </div>
    <div>
        <label class="form-label" for="nombre">Nombre del producto</label>
        <input type="text" id="nombre" name="nombre" class="form-input" placeholder="Ej: Laptop Dell Inspiron" required>
    </div>
    <div>
        <label class="form-label" for="marca">Marca</label>
        <input type="text" id="marca" name="marca" class="form-input" placeholder="Ej: Dell, HP, Samsung">
    </div>
    <div class="md:col-span-2">
        <label class="form-label" for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" rows="3" class="form-textarea" placeholder="Descripción detallada"></textarea>
    </div>
</div>

@include('inventario.productos.partials.shared_selects')

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
    <div>
        <label class="form-label" for="cantidad_agregada">Cantidad</label>
        <input type="number" id="cantidad_agregada" name="cantidad_agregada" class="form-input bg-slate-100" value="1" min="1" readonly>
    </div>
    <div>
        <label class="form-label" for="unidad_medida">Unidad de medida</label>
        <select id="unidad_medida" name="unidad_medida" class="form-select" required>
            <option value="unidad">Unidad</option>
            <option value="pieza">Pieza</option>
            <option value="equipo">Equipo</option>
        </select>
    </div>
    <div>
        <label class="form-label" for="precio_compra">Precio de compra (CLP)</label>
        <input type="number" id="precio_compra" name="precio_compra" class="form-input" min="0" step="1" placeholder="0">
    </div>
</div>

@include('inventario.productos.partials.shared_estado', ['mostrar_estado_fisico' => true])

<div class="mt-4">
    <label class="form-label" for="fecha_adquisicion">Fecha de adquisición</label>
    <input type="date" id="fecha_adquisicion" name="fecha_adquisicion" class="form-input">
</div>

<div class="mt-4">
    <label class="form-label" for="observaciones_individual">Observaciones específicas</label>
    <textarea id="observaciones_individual" name="observaciones_individual" rows="2" class="form-textarea" placeholder="Notas sobre esta unidad"></textarea>
</div>
