@extends('layouts.inventario')

@section('title', 'Registrar Vehículo')
@section('page-title', 'Registrar Vehículo Municipal')
@section('page-description', 'Formulario específico para vehículos según requerimientos mínimos del protocolo')

@push('styles')
    @include('inventario.productos.partials.styles')
@endpush

@section('content')
<form method="POST" action="{{ route('inventario.productos.store-vehiculo') }}" novalidate class="space-y-5">
    @csrf
    <input type="hidden" name="es_fungible" value="0">
    <input type="hidden" name="es_hechizo" value="0">

    <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 rounded-2xl px-5 py-4 shadow-lg text-white flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-[0.4em] text-slate-300">Inventario · Vehículos</p>
            <h1 class="text-xl md:text-2xl font-semibold mt-1.5">Ingreso de vehículo</h1>
            <p class="mt-1 text-xs md:text-sm text-slate-300">Se registra en <strong>bodega</strong> con estado <strong>pendiente_decreto_alta</strong>. Luego debe decretarse para quedar disponible.</p>
        </div>
        <a href="{{ route('inventario.productos.create') }}" class="inline-flex items-center gap-2 px-3.5 py-1.5 text-xs md:text-sm font-semibold text-slate-900 bg-white rounded-xl shadow-sm hover:bg-slate-100 transition-colors">
            <i class="fas fa-arrow-left"></i>
            Volver al selector
        </a>
    </div>

    <section class="form-section">
        <header class="form-section-header">
            <div class="form-section-title">
                <span class="form-section-icon bg-emerald-500/10 text-emerald-600"><i class="fas fa-truck"></i></span>
                <div>
                    <h2>Datos técnicos del vehículo</h2>
                    <p>Completa los campos mínimos del protocolo para identificar y controlar el vehículo.</p>
                </div>
            </div>
        </header>
        <div class="form-section-body sm:grid-cols-2 xl:grid-cols-4">
            <div>
                <label class="form-label" for="nombre">Nombre del vehículo</label>
                <input id="nombre" type="text" name="nombre" value="{{ old('nombre') }}" class="form-input" placeholder="Ej: Camioneta Municipal Nissan" required>
                @error('nombre') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label" for="marca">Marca</label>
                <input id="marca" type="text" name="marca" value="{{ old('marca') }}" class="form-input" placeholder="Ej: Nissan" required>
                @error('marca') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label" for="modelo">Modelo</label>
                <input id="modelo" type="text" name="modelo" value="{{ old('modelo') }}" class="form-input" placeholder="Ej: Navara">
                @error('modelo') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="form-label" for="tipo_vehiculo">Tipo de vehículo</label>
                <select id="tipo_vehiculo" name="tipo_vehiculo" class="form-select" required>
                    <option value="">Seleccionar...</option>
                    @foreach(['automovil' => 'Automóvil', 'camioneta' => 'Camioneta', 'camion' => 'Camión', 'maquinaria' => 'Maquinaria', 'moto' => 'Motocicleta', 'otro' => 'Otro'] as $valor => $texto)
                        <option value="{{ $valor }}" @selected(old('tipo_vehiculo') === $valor)>{{ $texto }}</option>
                    @endforeach
                </select>
                @error('tipo_vehiculo') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label" for="anio_fabricacion">Año fabricación</label>
                <input id="anio_fabricacion" type="number" name="anio_fabricacion" value="{{ old('anio_fabricacion') }}" min="1950" max="{{ date('Y') + 1 }}" class="form-input" required>
                @error('anio_fabricacion') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label" for="patente">Patente</label>
                <input id="patente" type="text" name="patente" value="{{ old('patente') }}" class="form-input uppercase" placeholder="Ej: ABCD12" required>
                @error('patente') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="form-label" for="numero_motor">N° Motor</label>
                <input id="numero_motor" type="text" name="numero_motor" value="{{ old('numero_motor') }}" class="form-input" required>
                @error('numero_motor') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label" for="numero_chasis">N° Chasis</label>
                <input id="numero_chasis" type="text" name="numero_chasis" value="{{ old('numero_chasis') }}" class="form-input" required>
                @error('numero_chasis') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label" for="tipo_combustible">Tipo combustible</label>
                <select id="tipo_combustible" name="tipo_combustible" class="form-select" required>
                    <option value="">Seleccionar...</option>
                    @foreach(['bencina' => 'Bencina', 'diesel' => 'Diesel', 'electrico' => 'Eléctrico', 'hibrido' => 'Híbrido', 'gas' => 'Gas', 'otro' => 'Otro'] as $valor => $texto)
                        <option value="{{ $valor }}" @selected(old('tipo_combustible') === $valor)>{{ $texto }}</option>
                    @endforeach
                </select>
                @error('tipo_combustible') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>
    </section>

    <section class="form-section">
        <header class="form-section-header">
            <div class="form-section-title">
                <span class="form-section-icon bg-amber-500/10 text-amber-600"><i class="fas fa-tags"></i></span>
                <div>
                    <h2>Clasificación y compra</h2>
                    <p>Categoría interna, costo y vínculo con orden de compra.</p>
                </div>
            </div>
        </header>
        <div class="form-section-body md:grid-cols-3">
            <div>
                <label class="form-label" for="categoria_id">Categoría</label>
                <select id="categoria_id" name="categoria_id" class="form-select" required>
                    <option value="">Seleccionar categoría...</option>
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}" @selected((string) old('categoria_id') === (string) $categoria->id)>{{ $categoria->nombre }}</option>
                    @endforeach
                </select>
                @error('categoria_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label" for="precio_compra">Precio compra (CLP)</label>
                <input id="precio_compra" type="number" min="0" step="1" name="precio_compra" value="{{ old('precio_compra') }}" class="form-input">
                @error('precio_compra') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label" for="fecha_adquisicion">Fecha adquisición</label>
                <input id="fecha_adquisicion" type="date" name="fecha_adquisicion" value="{{ old('fecha_adquisicion') }}" class="form-input">
                @error('fecha_adquisicion') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-2 xl:col-span-4">
                <label class="form-label" for="orden_compra_id">Orden de compra (opcional)</label>
                <select id="orden_compra_id" name="orden_compra_id" class="form-select">
                    <option value="">Sin orden de compra</option>
                    @foreach($ordenes_compra as $orden)
                        <option value="{{ $orden->id }}" @selected((string) old('orden_compra_id') === (string) $orden->id)>
                            {{ $orden->numero_orden }} — {{ optional($orden->proveedor)->razon_social ?? 'Sin proveedor' }}
                        </option>
                    @endforeach
                </select>
                @error('orden_compra_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>
    </section>

    <section class="form-section">
        <header class="form-section-header">
            <div class="form-section-title">
                <span class="form-section-icon bg-sky-500/10 text-sky-600"><i class="fas fa-comments"></i></span>
                <div>
                    <h2>Descripción y observaciones</h2>
                    <p>Información adicional para auditoría y gestión interna.</p>
                </div>
            </div>
        </header>
        <div class="form-section-body sm:grid-cols-2">
            <div>
                <label class="form-label" for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="2" class="form-textarea" placeholder="Descripción general del vehículo">{{ old('descripcion') }}</textarea>
                @error('descripcion') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label" for="observaciones_individual">Observaciones internas</label>
                <textarea id="observaciones_individual" name="observaciones_individual" rows="2" class="form-textarea" placeholder="Notas para inventario / auditoría">{{ old('observaciones_individual') }}</textarea>
                @error('observaciones_individual') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>
    </section>

    <section class="form-section">
        <div class="px-4 py-3 flex flex-col md:flex-row md:items-center md:justify-end gap-2">
            <a href="{{ route('inventario.productos.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 text-xs md:text-sm font-semibold transition-colors">
                <i class="fas fa-arrow-left"></i>
                Cancelar
            </a>
            <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2 rounded-xl bg-slate-900 text-white hover:bg-slate-700 text-xs md:text-sm font-semibold transition-colors shadow">
                <i class="fas fa-save"></i>
                Registrar vehículo
            </button>
        </div>
    </section>
</form>
@endsection

