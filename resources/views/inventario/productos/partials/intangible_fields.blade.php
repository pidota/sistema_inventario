<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="form-label" for="nro_licencia">Número de licencia</label>
        <input type="text" id="nro_licencia" name="nro_licencia" class="form-input" placeholder="Ej: LIC-2024-001" required>
    </div>
    <div>
        <label class="form-label" for="tipo_licencia">Tipo de licencia</label>
        <select id="tipo_licencia" name="tipo_licencia" class="form-select" required>
            <option value="">Seleccionar tipo</option>
            <option value="named_user">Named user (usuario específico)</option>
            <option value="concurrente">Concurrente</option>
            <option value="dispositivo">Por dispositivo</option>
        </select>
    </div>
    <div id="campo-usuarios-permitidos">
        <label class="form-label" for="usuarios_permitidos">Usuarios permitidos</label>
        <input type="number" id="usuarios_permitidos" name="usuarios_permitidos" class="form-input" min="1" max="1000" placeholder="Ej: 10">
        <p class="form-help">Obligatorio para licencias concurrentes.</p>
    </div>
    <div>
        <label class="form-label" for="nombre">Nombre / producto asociado</label>
        <input type="text" id="nombre" name="nombre" class="form-input" required>
    </div>
    <div class="md:col-span-2">
        <label class="form-label" for="descripcion">Descripción del servicio</label>
        <textarea id="descripcion" name="descripcion" rows="3" class="form-textarea" placeholder="Detalles de la cobertura, módulos, etc."></textarea>
    </div>
</div>

@include('inventario.productos.partials.shared_selects', ['mostrarHechizo' => false])

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
    <div>
        <label class="form-label" for="fecha_adquisicion">Fecha de contratación</label>
        <input type="date" id="fecha_adquisicion" name="fecha_adquisicion" class="form-input">
    </div>
    <div>
        <label class="form-label" for="fecha_vencimiento_licencia">Fecha de vencimiento</label>
        <input type="date" id="fecha_vencimiento_licencia" name="fecha_vencimiento_licencia" class="form-input" required>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
    <div>
        <label class="form-label" for="precio_compra">Costo (CLP)</label>
        <input type="number" id="precio_compra" name="precio_compra" class="form-input" min="0" step="1" placeholder="0">
    </div>
    <div>
        <label class="form-label" for="estado">Estado</label>
        <select id="estado" name="estado" class="form-select" required>
            <option value="pendiente_decreto_alta">Pendiente decreto alta</option>
            <option value="disponible">Disponible</option>
            <option value="asignado">Asignado</option>
            <option value="donado">Donado</option>
            <option value="rematado">Rematado</option>
            <option value="dado_de_baja">Dado de baja</option>
        </select>
    </div>
</div>

<div class="mt-4">
    <label class="form-label" for="observaciones_individual">Observaciones</label>
    <textarea id="observaciones_individual" name="observaciones_individual" rows="2" class="form-textarea" placeholder="Notas sobre acuerdos, usuarios asignados, soporte, etc."></textarea>
</div>
