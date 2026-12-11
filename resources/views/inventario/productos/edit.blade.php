@extends('layouts.inventario')

@section('title', 'Editar Producto')
@section('page-title', 'Editar Producto')
@section('page-description', 'Modifica los datos del producto')

@push('styles')
    @include('inventario.productos.partials.styles')
    @include('inventario.productos.partials.select2-identificador-styles')
    <style>
        .edit-producto-compact .form-section + .form-section { margin-top: 0; }
        .edit-producto-compact .form-section { border-radius: 1.35rem; }
        .edit-producto-compact .form-section-header { padding: 0.65rem 1rem !important; }
        .edit-producto-compact .form-section-body { padding: 1rem 1.15rem !important; gap: 0.9rem !important; }
        .edit-producto-compact .form-section-icon { width: 2.35rem !important; height: 2.35rem !important; font-size: 1rem !important; }
        .edit-producto-compact .form-section-title h2 { font-size: 0.95rem !important; margin-bottom: 0.05rem !important; }
        .edit-producto-compact .form-section-title p { font-size: 0.72rem !important; line-height: 1.35; }
        .edit-producto-compact .form-label { font-size: 0.7rem !important; margin-bottom: 0.25rem !important; }
        .edit-producto-compact .form-input,
        .edit-producto-compact .form-select,
        .edit-producto-compact .form-textarea { padding: 0.45rem 0.7rem !important; font-size: 0.9rem !important; border-radius: 0.85rem !important; }
        .edit-producto-compact .form-textarea { min-height: 72px !important; }
    </style>
@endpush

@section('content')
<form action="{{ route('inventario.productos.update', $producto) }}" method="POST" enctype="multipart/form-data" novalidate class="edit-producto-compact space-y-4 w-full max-w-none min-w-0 pb-8" id="form-editar-producto">
    @csrf
    @method('PUT')
    <input type="hidden" name="tipo_edicion" value="{{ $tipo }}">
    <input type="hidden" name="tipo" value="{{ $producto->tipo ?? 'tangible' }}">
    <input type="hidden" name="cantidad_agregada" value="{{ old('cantidad_agregada', $producto->cantidad_agregada) }}">

    <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 rounded-2xl px-4 md:px-6 py-4 shadow-lg text-white flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[10px] uppercase tracking-[0.35em] text-slate-300">Inventario · Edición</p>
            <h1 class="text-xl md:text-2xl font-semibold mt-1">Editar producto</h1>
            <p class="mt-1 text-xs md:text-sm text-slate-300 line-clamp-2">{{ $producto->nombre }} <span class="text-slate-400">· ID {{ $producto->id }}</span></p>
        </div>
        <div class="ml-auto flex items-center gap-2 shrink-0">
            <a href="{{ $urlRetorno }}"
                class="inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold text-slate-900 bg-white rounded-xl shadow-sm hover:bg-slate-100 transition-colors">
                <i class="fas fa-arrow-left"></i>
                Volver
            </a>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm px-4 md:px-5 py-4 space-y-3">
        <div class="rounded-xl border border-slate-200 bg-slate-50/80 px-3 py-2.5">
            <div class="flex items-center gap-2 mb-1">
                <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-slate-900/10 text-slate-700 text-xs">
                    <i class="fas fa-info-circle"></i>
                </span>
                <h2 class="text-xs font-semibold text-slate-800">Contexto de edición</h2>
            </div>
            <p class="text-xs text-slate-600 leading-snug">
                Los cambios se aplican solo a esta unidad (ID {{ $producto->id }}).
                @php($codMunicipal = $producto->loteRecepcion?->codigo ? trim((string) $producto->loteRecepcion->codigo) : '')
                @if($codMunicipal)
                    <span class="block mt-2">
                        <span class="inline-flex flex-wrap items-center gap-1">
                            <span class="text-slate-500">Lote municipal:</span>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-teal-100 text-teal-900 font-mono">{{ $codMunicipal }}</span>
                        </span>
                    </span>
                @endif
            </p>
        </div>

        @include('inventario.productos.partials.resumen_asignacion', [
            'asignacionActiva' => $asignacionActiva ?? null,
            'variante' => 'tarjeta_clara',
        ])

        @if(($producto->tipo ?? 'tangible') === 'tangible')
            @include('inventario.productos.partials.campo-imagen', ['producto' => $producto, 'inputId' => 'imagen_producto_edit'])
        @endif
    </div>

    {{-- Fila compacta: identificador | valoración | ingreso agrupado si aplica --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 {{ $editarTieneTarjetaIngreso ? 'xl:grid-cols-3' : '' }} gap-4 items-stretch">
        <section class="form-section flex flex-col min-w-0">
            <header class="form-section-header">
                <div class="form-section-title min-w-0">
                    <span class="form-section-icon bg-indigo-500/10 text-indigo-600 shrink-0"><i class="fas fa-barcode"></i></span>
                    <div class="min-w-0">
                        <h2>Identificador de catálogo</h2>
                        <p class="hidden sm:block">Código o licencia de esta unidad.</p>
                    </div>
                </div>
            </header>
            <div class="form-section-body flex-1">
                @if(($producto->tipo ?? 'tangible') === 'intangible')
                    @include('inventario.productos.partials.select2-identificador-field', [
                        'name' => 'nro_licencia',
                        'label' => 'Número de licencia',
                        'tipoFiltro' => 'intangible',
                        'value' => $producto->nro_licencia,
                        'placeholder' => 'Buscar licencia existente o escribir una nueva…',
                        'help' => 'Solo cambia el identificador de esta unidad (ID '.$producto->id.'). Otras unidades del mismo número no se modifican.',
                        'required' => true,
                    ])
                @else
                    @include('inventario.productos.partials.select2-identificador-field', [
                        'name' => 'codigo_barras',
                        'label' => 'Código de barras / SKU',
                        'tipoFiltro' => 'tangible',
                        'value' => $producto->codigo_barras,
                        'placeholder' => 'Buscar código existente o escribir uno nuevo…',
                        'help' => 'Solo cambia el identificador de esta unidad (ID '.$producto->id.'). Otras unidades del mismo código no se modifican.',
                    ])
                @endif
            </div>
        </section>

        <section class="form-section flex flex-col min-w-0">
            <header class="form-section-header">
                <div class="form-section-title">
                    <span class="form-section-icon bg-emerald-500/10 text-emerald-600"><i class="fas fa-coins"></i></span>
                    <div>
                        <h2>Valoración</h2>
                        <p>Precio unitario. Proveedor = orden de compra.</p>
                    </div>
                </div>
            </header>
            <div class="form-section-body flex-1">
                <x-ui.form-input name="precio_compra" type="number" label="Precio compra / valor unitario" step="0.01" min="0" :value="old('precio_compra', $producto->precio_compra)" />
            </div>
        </section>

        @if($editarTieneTarjetaIngreso)
        <section class="form-section flex flex-col min-w-0 lg:col-span-2 xl:col-span-1">
            <header class="form-section-header">
                <div class="form-section-title">
                    <span class="form-section-icon bg-amber-500/10 text-amber-700"><i class="fas fa-boxes"></i></span>
                    <div>
                        <h2>Ingreso agrupado</h2>
                        <p class="text-xs text-slate-600 font-normal">Mismo lote municipal o código de ingreso que otras unidades del grupo.</p>
                    </div>
                </div>
            </header>
            <div class="form-section-body flex-1 flex flex-col justify-center gap-2">
                @if($editarMunicipalCod !== '')
                    <p class="text-[11px] text-slate-500 uppercase tracking-wide font-semibold">Lote municipal</p>
                    <p class="text-sm font-mono font-semibold text-teal-900">{{ $editarMunicipalCod }}</p>
                @endif
                @if($editarIngresoCod !== '' && $editarIngresoCod !== $editarMunicipalCod)
                    <p class="text-[11px] text-slate-500 uppercase tracking-wide font-semibold {{ $editarMunicipalCod !== '' ? 'mt-2' : '' }}">Código de ingreso</p>
                    <p class="text-sm font-mono font-semibold text-amber-900">{{ $editarIngresoCod }}</p>
                @endif
                @if($editarVerLoteClave !== '')
                    <a href="{{ route('inventario.productos.ver-lote', $editarVerLoteClave) }}" class="text-xs font-semibold text-amber-800 underline hover:text-amber-950 w-fit">Ver todas las unidades de este ingreso</a>
                @endif
            </div>
        </section>
        @endif
    </div>

    <section class="form-section">
        <header class="form-section-header">
            <div class="form-section-title">
                <span class="form-section-icon bg-blue-500/10 text-blue-600"><i class="fas fa-cube"></i></span>
                <div>
                    <h2>Datos generales</h2>
                    <p>Nombre, marca y descripción de esta unidad.</p>
                </div>
            </div>
        </header>
        <div class="form-section-body grid-cols-1 md:grid-cols-2">
            @if($fichaCatalogo)
                <div id="edit-ficha-catalogo-panel" class="md:col-span-2 rounded-xl border border-indigo-200 bg-indigo-50/70 px-4 py-3 text-sm text-slate-800">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0">
                            <p class="font-semibold text-indigo-950">
                                <i class="fas fa-clone mr-1 text-indigo-600"></i>
                                Ficha predeterminada del catálogo
                                <span class="font-mono text-xs text-indigo-700">(ref. #<span id="ficha-catalogo-ref-id">{{ $fichaCatalogo->id }}</span>)</span>
                            </p>
                            <p class="mt-1 text-xs text-indigo-900/80 leading-relaxed">
                                Valores de referencia del identificador. Puedes personalizar esta unidad o copiar la ficha al formulario.
                            </p>
                        </div>
                        <button type="button" id="btn-aplicar-ficha-catalogo"
                                class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-700">
                            <i class="fas fa-download"></i>
                            Usar en el formulario
                        </button>
                    </div>
                    <dl class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
                        <div class="rounded-lg border border-indigo-100 bg-white/80 px-3 py-2">
                            <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Nombre</dt>
                            <dd id="ficha-catalogo-nombre" class="mt-0.5 text-sm font-medium text-slate-900 break-words">{{ $fichaCatalogo->nombre ?: '—' }}</dd>
                        </div>
                        <div class="rounded-lg border border-indigo-100 bg-white/80 px-3 py-2">
                            <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Marca</dt>
                            <dd id="ficha-catalogo-marca" class="mt-0.5 text-sm font-medium text-slate-900 break-words">{{ $fichaCatalogo->marca ?: '—' }}</dd>
                        </div>
                        <div class="rounded-lg border border-indigo-100 bg-white/80 px-3 py-2 sm:col-span-1">
                            <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Descripción</dt>
                            <dd id="ficha-catalogo-descripcion" class="mt-0.5 text-sm text-slate-800 break-words line-clamp-3">{{ $fichaCatalogo->descripcion ?: '—' }}</dd>
                        </div>
                    </dl>
                </div>
            @else
                <div id="edit-ficha-catalogo-panel" class="hidden md:col-span-2 rounded-xl border border-indigo-200 bg-indigo-50/70 px-4 py-3 text-sm text-slate-800">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0">
                            <p class="font-semibold text-indigo-950">
                                <i class="fas fa-clone mr-1 text-indigo-600"></i>
                                Ficha predeterminada del catálogo
                                <span class="font-mono text-xs text-indigo-700">(ref. #<span id="ficha-catalogo-ref-id">—</span>)</span>
                            </p>
                        </div>
                        <button type="button" id="btn-aplicar-ficha-catalogo"
                                class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg bg-indigo-600 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-700">
                            <i class="fas fa-download"></i>
                            Usar en el formulario
                        </button>
                    </div>
                    <dl class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
                        <div class="rounded-lg border border-indigo-100 bg-white/80 px-3 py-2">
                            <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Nombre</dt>
                            <dd id="ficha-catalogo-nombre" class="mt-0.5 text-sm font-medium text-slate-900 break-words">—</dd>
                        </div>
                        <div class="rounded-lg border border-indigo-100 bg-white/80 px-3 py-2">
                            <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Marca</dt>
                            <dd id="ficha-catalogo-marca" class="mt-0.5 text-sm font-medium text-slate-900 break-words">—</dd>
                        </div>
                        <div class="rounded-lg border border-indigo-100 bg-white/80 px-3 py-2">
                            <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Descripción</dt>
                            <dd id="ficha-catalogo-descripcion" class="mt-0.5 text-sm text-slate-800 break-words line-clamp-3">—</dd>
                        </div>
                    </dl>
                </div>
            @endif

            <x-ui.form-input name="nombre" label="Nombre" :value="$valorNombre" required
                :placeholder="$fichaCatalogo?->nombre"
                help="Nombre de esta unidad. El catálogo suele usar un nombre genérico." />
            <x-ui.form-input name="marca" label="Marca" :value="$valorMarca"
                :placeholder="$fichaCatalogo?->marca"
                help="Puede diferir del catálogo (ej. color o detalle por unidad)." />
            <div class="md:col-span-2">
                <x-ui.form-textarea name="descripcion" label="Descripción" :value="$valorDescripcion" rows="2"
                    :placeholder="$fichaCatalogo?->descripcion"
                    help="Detalle de esta unidad. El catálogo muestra la descripción de referencia arriba." />
            </div>
        </div>
    </section>

    {{-- Clasificación | Serie y vigencia en la misma fila (LG+) --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-stretch">
    <section class="form-section flex flex-col min-w-0">
        <header class="form-section-header">
            <div class="form-section-title">
                <span class="form-section-icon bg-amber-500/10 text-amber-600"><i class="fas fa-tags"></i></span>
                <div>
                    <h2>Clasificación</h2>
                    <p>Categoría y unidad.</p>
                </div>
            </div>
        </header>
        <div class="form-section-body grid-cols-1 md:grid-cols-2">
            <div class="flex flex-col gap-2">
                <label class="form-label" for="categoria_id">Categoría</label>
                <select id="categoria_id" name="categoria_id" class="form-select">
                    <option value="">Seleccionar categoría</option>
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}" {{ old('categoria_id', $producto->categoria_id) == $categoria->id ? 'selected' : '' }}>
                            {{ $categoria->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('categoria_id')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex flex-col gap-2">
                <label class="form-label" for="unidad_medida">Unidad de medida <span class="text-red-600">*</span></label>
                <select id="unidad_medida" name="unidad_medida" class="form-select" required>
                    <option value="">Seleccionar unidad</option>
                    <option value="unidad" {{ old('unidad_medida', $producto->unidad_medida) == 'unidad' ? 'selected' : '' }}>Unidad</option>
                    <option value="kg" {{ old('unidad_medida', $producto->unidad_medida) == 'kg' ? 'selected' : '' }}>Kilogramo</option>
                    <option value="g" {{ old('unidad_medida', $producto->unidad_medida) == 'g' ? 'selected' : '' }}>Gramo</option>
                    <option value="l" {{ old('unidad_medida', $producto->unidad_medida) == 'l' ? 'selected' : '' }}>Litro</option>
                    <option value="ml" {{ old('unidad_medida', $producto->unidad_medida) == 'ml' ? 'selected' : '' }}>Mililitro</option>
                    <option value="m" {{ old('unidad_medida', $producto->unidad_medida) == 'm' ? 'selected' : '' }}>Metro</option>
                    <option value="cm" {{ old('unidad_medida', $producto->unidad_medida) == 'cm' ? 'selected' : '' }}>Centímetro</option>
                    <option value="m²" {{ old('unidad_medida', $producto->unidad_medida) == 'm²' ? 'selected' : '' }}>Metro cuadrado</option>
                    <option value="caja" {{ old('unidad_medida', $producto->unidad_medida) == 'caja' ? 'selected' : '' }}>Caja</option>
                    <option value="paquete" {{ old('unidad_medida', $producto->unidad_medida) == 'paquete' ? 'selected' : '' }}>Paquete</option>
                </select>
                @error('unidad_medida')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
            @if(($producto->tipo ?? 'tangible') === 'tangible')
                <div class="md:col-span-2 flex flex-col gap-2">
                    <label class="form-label" for="es_fungible">Clasificación de uso</label>
                    <select id="es_fungible" name="es_fungible" class="form-select">
                        <option value="0" @selected(old('es_fungible', $producto->es_fungible ? '1' : '0') === '0')>No fungible (inventariable)</option>
                        <option value="1" @selected(old('es_fungible', $producto->es_fungible ? '1' : '0') === '1')>Fungible (consumo)</option>
                    </select>
                    <p class="text-[11px] text-slate-500 leading-snug">
                        La categoría <strong>Fungibles</strong> exige marcar el bien como fungible (consumo).
                    </p>
                    @error('es_fungible')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="md:col-span-2 rounded-xl border border-violet-200 bg-violet-50/60 px-3 py-2.5">
                    <input type="hidden" name="es_hechizo" value="0">
                    <label class="flex cursor-pointer items-start gap-2.5">
                        <input
                            type="checkbox"
                            name="es_hechizo"
                            value="1"
                            class="mt-0.5 h-4 w-4 rounded border-slate-300 text-violet-600 focus:ring-violet-500"
                            @checked(old('es_hechizo', $producto->es_hechizo ? '1' : '0') === '1')
                        >
                        <span class="min-w-0 text-xs leading-snug text-slate-700">
                            <span class="font-semibold text-slate-900">Bien hechizo</span>
                            <span class="block text-slate-600 mt-0.5">Taller o maestranza (municipal o externa).</span>
                        </span>
                    </label>
                    @error('es_hechizo')
                        <p class="form-error mt-1">{{ $message }}</p>
                    @enderror
                </div>
            @endif
        </div>
    </section>

        <section class="form-section flex flex-col min-w-0">
            <header class="form-section-header">
                <div class="form-section-title">
                    <span class="form-section-icon bg-sky-500/10 text-sky-600"><i class="fas fa-fingerprint"></i></span>
                    <div>
                        <h2>Serie y vigencia</h2>
                        <p>N.º serie y vencimiento (tangible).</p>
                    </div>
                </div>
            </header>
            <div class="form-section-body grid-cols-1 md:grid-cols-2">
                <div id="bloque-numero-serie">
                    <x-ui.form-input name="numero_serie" label="Número de serie" :value="old('numero_serie', $producto->numero_serie)" />
                </div>
                <div id="bloque-vencimiento-tangible" style="display: none;">
                    <x-ui.form-input
                        name="fecha_vencimiento"
                        id="fecha_vencimiento"
                        type="date"
                        label="Vencimiento (garantía / vida útil)"
                        :value="old('fecha_vencimiento', $producto->fecha_vencimiento ? $producto->fecha_vencimiento->format('Y-m-d') : '')"
                    />
                </div>
            </div>
        </section>
    </div>

    <section class="form-section">
        <header class="form-section-header">
            <div class="form-section-title">
                <span class="form-section-icon bg-teal-500/10 text-teal-600"><i class="fas fa-building"></i></span>
                <div>
                    <h2>Custodia y ubicación organizacional</h2>
                    <p>La asignación a <strong>oficina</strong> define el contexto; excepciones para bodega o tránsito.</p>
                </div>
            </div>
        </header>
        <div class="form-section-body">
            @if($asignacionActiva && $asignacionActiva->oficina)
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50/90 p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <i class="fas fa-link text-emerald-700"></i>
                        <h3 class="text-sm font-semibold text-emerald-900">Ubicación vía oficina asignada</h3>
                    </div>
                    <p class="text-sm text-emerald-800 leading-relaxed mb-3">
                        El bien está en la oficina <strong>{{ $asignacionActiva->oficina->nombre }}</strong>. Para cambiar departamento u oficina, usa el módulo de <strong>asignaciones</strong>.
                    </p>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-emerald-900">
                        <div class="rounded-xl bg-white/70 border border-emerald-100 px-3 py-2">
                            <dt class="text-emerald-600 font-medium text-xs uppercase tracking-wide">Departamento</dt>
                            <dd class="font-semibold">{{ $asignacionActiva->oficina->departamento->nombre ?? '—' }}</dd>
                        </div>
                        <div class="rounded-xl bg-white/70 border border-emerald-100 px-3 py-2">
                            <dt class="text-emerald-600 font-medium text-xs uppercase tracking-wide">Encargado</dt>
                            <dd class="font-semibold">{{ $asignacionActiva->oficina->encargado->name ?? '—' }}</dd>
                        </div>
                    </dl>
                    <input type="hidden" name="departamento_id" value="{{ $asignacionActiva->oficina->departamento_id }}">
                    <input type="hidden" name="oficina_id" value="{{ $asignacionActiva->oficina_id }}">
                </div>
            @elseif($asignacionActiva)
                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4">
                    <p class="text-sm font-semibold text-amber-900"><i class="fas fa-exclamation-triangle mr-1"></i> Asignación activa sin oficina vinculada</p>
                    <p class="text-sm text-amber-800 mt-1">Revisa el módulo de asignaciones. Esta edición no define departamento/oficina manualmente.</p>
                    <input type="hidden" name="departamento_id" value="">
                    <input type="hidden" name="oficina_id" value="">
                </div>
            @else
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-building text-slate-500 mt-0.5"></i>
                        <div>
                            <h3 class="text-sm font-semibold text-slate-800">Sin oficina asignada a esta unidad</h3>
                            <p class="text-sm text-slate-600 mt-1 leading-relaxed">
                                La custodia va por <strong>oficina</strong>: al asignar desde <strong>Asignaciones</strong>, se guardan departamento y oficina destino.
                            </p>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-3">
                        Sin asignación activa, departamento y oficina se mantienen vacíos hasta que exista una asignación a oficina.
                    </p>
                    <input type="hidden" name="departamento_id" value="">
                    <input type="hidden" name="oficina_id" value="">
                </div>
            @endif
        </div>
    </section>

    {{-- Compra (solo lectura) | Estado y grupo --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-stretch">
        <section class="form-section flex flex-col min-w-0">
            <header class="form-section-header">
                <div class="form-section-title min-w-0">
                    <span class="form-section-icon bg-slate-500/10 text-slate-600 shrink-0"><i class="fas fa-file-invoice-dollar"></i></span>
                    <div class="min-w-0 flex flex-col gap-1 sm:flex-row sm:items-center sm:gap-2">
                        <h2 class="shrink-0">Orden de compra</h2>
                        <span class="inline-flex w-fit items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-200/90 text-slate-600 border border-slate-300/60">
                            <i class="fas fa-lock mr-1 text-[9px] opacity-80"></i> Solo lectura
                        </span>
                    </div>
                </div>
            </header>
            <div class="form-section-body flex-1">
                @if($producto->ordenCompra)
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-3">
                        <dl class="grid grid-cols-1 gap-3 sm:grid-cols-3 sm:gap-4 text-sm">
                            <div class="min-w-0 sm:border-r sm:border-slate-200 sm:pr-4">
                                <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Proceso</dt>
                                <dd class="mt-0.5 text-slate-800 font-medium truncate" title="Orden #{{ $producto->ordenCompra->numero_orden }}">Orden #{{ $producto->ordenCompra->numero_orden }}</dd>
                            </div>
                            <div class="min-w-0 sm:border-r sm:border-slate-200 sm:pr-4">
                                <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Proveedor</dt>
                                <dd class="mt-0.5 text-slate-900 font-semibold leading-snug break-words">{{ $producto->ordenCompra->proveedor->razon_social ?? 'Sin proveedor' }}</dd>
                            </div>
                            <div class="min-w-0">
                                <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Precio referido</dt>
                                <dd class="mt-0.5 text-sm font-bold text-emerald-700 tabular-nums">${{ number_format($producto->precio_compra ?? 0, 0, ',', '.') }}</dd>
                            </div>
                        </dl>
                    </div>
                    @if(! \App\Support\ModalidadIngresoProducto::esPatrimonioHistorico($producto->origen_ingreso))
                        <div class="mt-3">
                            <x-ui.form-input
                                name="folio"
                                label="N° Folio (número de factura)"
                                :value="old('folio', $producto->folio ?? $producto->ordenCompra?->numero_factura)"
                                maxlength="50"
                                placeholder="Ej: 123456"
                                help="Aparece en la cartola QR de oficina. Si está vacío, se intentará usar el folio de la orden de compra."
                            />
                        </div>
                    @endif
                @else
                    <div class="rounded-xl border border-amber-200 bg-amber-50/80 px-3 py-2 flex gap-2">
                        <i class="fas fa-exclamation-triangle text-amber-600 text-xs mt-0.5"></i>
                        <div class="text-xs text-amber-900 leading-snug">
                            <strong>Sin orden de compra</strong>
                            <p class="text-amber-800 mt-0.5">No hay proceso de compra vinculado.</p>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <section class="form-section flex flex-col min-w-0">
            <header class="form-section-header">
                <div class="form-section-title">
                    <span class="form-section-icon bg-indigo-500/10 text-indigo-600"><i class="fas fa-chart-pie"></i></span>
                    <div>
                        <h2>Estado</h2>
                        <p>Estado operativo de esta unidad.</p>
                    </div>
                </div>
            </header>
            <div class="form-section-body grid-cols-1 flex-1">
                <div class="rounded-xl border border-slate-200 bg-white p-3">
                    <div>
                        <label class="form-label mb-1.5" for="estado">Estado operativo</label>
                        @if($estadoOperativo === 'reingresado')
                            <p class="text-[10px] rounded-lg border border-cyan-200 bg-cyan-50 text-cyan-900 px-2.5 py-2 leading-snug mb-2">
                                <i class="fas fa-redo mr-1"></i>
                                <strong>Reingresado:</strong> cumplió su vida útil y se extendió en
                                <a href="{{ route('inventario.vida-util') }}" class="font-semibold underline">Vida útil</a>.
                                Sigue operativa y se puede asignar; no es un disponible nuevo.
                            </p>
                        @endif
                        @include('inventario.productos.partials.select_estado_operativo', [
                            'estadoSeleccionado' => $estadoOperativo,
                            'soloManuales' => true,
                            'incluirReingresadoActual' => $estadoOperativo === 'reingresado',
                        ])
                        @error('estado')
                            <p class="form-error mt-1">{{ $message }}</p>
                        @enderror
                        <p class="form-help mt-1.5 mb-0 text-[10px] text-slate-500 leading-snug">
                            @if($estadoOperativo === 'reingresado')
                                Mantenga <strong>Reing.</strong> o elija otro estado si ya no aplica.
                            @else
                                <strong>Reing.</strong> solo se marca al extender vida útil vencida en Vida útil.
                            @endif
                        </p>
                    </div>
                    @if($asignacionActiva)
                        <p class="text-[10px] rounded-lg border border-amber-200 bg-amber-50 text-amber-900 px-2.5 py-2 leading-snug mt-3">
                            <i class="fas fa-info-circle mr-1"></i>
                            Asignación activa en <strong>{{ $asignacionActiva->oficina->nombre ?? 'oficina' }}</strong>.
                            Use <strong>Asig.</strong> o <strong>Reing.</strong> si aplica vida útil extendida.
                        </p>
                    @endif
                </div>
            </div>
        </section>
    </div>

    <input type="hidden" name="stock_minimo" value="{{ $producto->stock_minimo ?? 0 }}">

    <section class="form-section" id="campos-intangibles" style="display: none;">
        <header class="form-section-header">
            <div class="form-section-title">
                <span class="form-section-icon bg-violet-500/10 text-violet-600"><i class="fas fa-cloud"></i></span>
                <div>
                    <h2>Licencia (intangible)</h2>
                    <p>Tipo de licencia, cupos y vigencias.</p>
                </div>
            </div>
        </header>
        <div class="form-section-body grid-cols-1 md:grid-cols-2">
            <div class="md:col-span-2 flex flex-col gap-2">
                <label class="form-label" for="tipo_licencia">Tipo de licencia <span class="text-red-600">*</span></label>
                <select id="tipo_licencia" name="tipo_licencia" class="form-select">
                    <option value="">Seleccionar tipo</option>
                    <option value="concurrente" {{ old('tipo_licencia', $producto->tipo_licencia) == 'concurrente' ? 'selected' : '' }}>Concurrente</option>
                    <option value="named_user" {{ old('tipo_licencia', $producto->tipo_licencia) == 'named_user' ? 'selected' : '' }}>Usuario específico</option>
                    <option value="dispositivo" {{ old('tipo_licencia', $producto->tipo_licencia) == 'dispositivo' ? 'selected' : '' }}>Por dispositivo</option>
                </select>
                @error('tipo_licencia')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
            <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4" id="bloque-licencia-concurrente" style="display: none;">
                <x-ui.form-input name="usuarios_permitidos" type="number" label="Usuarios permitidos" min="1" max="1000" :value="old('usuarios_permitidos', $producto->usuarios_permitidos)" />
                <x-ui.form-input name="usuarios_asignados" type="number" label="Cupos en uso (concurrente)" min="0" max="1000" :value="old('usuarios_asignados', $producto->usuarios_asignados ?? 0)" />
            </div>
            <x-ui.form-input
                name="fecha_adquisicion"
                id="fecha_adquisicion"
                type="date"
                label="Fecha de adquisición"
                :value="old('fecha_adquisicion', $producto->fecha_adquisicion ? $producto->fecha_adquisicion->format('Y-m-d') : '')"
            />
            <x-ui.form-input
                name="fecha_vencimiento_licencia"
                id="fecha_vencimiento_licencia"
                type="date"
                label="Fecha de vencimiento de licencia"
                :value="old('fecha_vencimiento_licencia', $producto->fecha_vencimiento_licencia ? $producto->fecha_vencimiento_licencia->format('Y-m-d') : '')"
            />
        </div>
    </section>

    <section class="form-section">
        <header class="form-section-header">
            <div class="form-section-title">
                <span class="form-section-icon bg-purple-500/10 text-purple-600"><i class="fas fa-sticky-note"></i></span>
                <div>
                    <h2>Observaciones @if(!($asignacionActiva && $asignacionActiva->oficina))y ubicación física @endif</h2>
                    <p>
                        @if($asignacionActiva && $asignacionActiva->oficina)
                            La ubicación organizacional la marca la <strong>asignación a oficina</strong>. Aquí solo notas u observaciones.
                        @else
                            Notas del registro. Sin oficina asignada, la ubicación física se entiende en <strong>bodega</strong> por defecto; puedes afinar (estantería, sector, etc.) en el campo siguiente.
                        @endif
                    </p>
                </div>
            </div>
        </header>
        <div class="form-section-body grid-cols-1 md:grid-cols-2">
            <div class="md:col-span-2">
                <x-ui.form-textarea name="observaciones_individual" label="Observaciones individuales" :value="old('observaciones_individual', $producto->observaciones_individual)" rows="2" />
            </div>
            @unless($asignacionActiva && $asignacionActiva->oficina)
                <x-ui.form-input
                    name="ubicacion_fisica"
                    label="Ubicación física"
                    :value="old('ubicacion_fisica', filled(trim((string) ($producto->ubicacion_fisica ?? ''))) ? $producto->ubicacion_fisica : 'bodega')"
                    placeholder="Por defecto: bodega. Ej: Bodega central, estante 3…"
                />
            @endunless
            @if(($producto->tipo ?? 'tangible') == 'tangible')
                <div class="flex flex-col gap-2">
                    <label class="form-label" for="estado_fisico">Estado físico</label>
                    <select id="estado_fisico" name="estado_fisico" class="form-select">
                        <option value="">Seleccionar estado</option>
                        <option value="bueno" {{ old('estado_fisico', $producto->estado_fisico) == 'bueno' ? 'selected' : '' }}>Bueno</option>
                        <option value="regular" {{ old('estado_fisico', $producto->estado_fisico) == 'regular' ? 'selected' : '' }}>Regular</option>
                        <option value="malo" {{ old('estado_fisico', $producto->estado_fisico) == 'malo' ? 'selected' : '' }}>Malo</option>
                    </select>
                    @error('estado_fisico')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            @endif
        </div>
    </section>

    <section class="form-section">
        <div class="px-4 py-3 flex flex-col sm:flex-row sm:justify-end gap-2">
            <a href="{{ $urlRetorno }}"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-2xl bg-slate-100 text-slate-700 hover:bg-slate-200 text-sm font-semibold transition-colors">
                <i class="fas fa-times"></i>
                Cancelar
            </a>
            <button type="submit"
                class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-2xl bg-slate-900 text-white hover:bg-slate-700 text-sm font-semibold transition-colors shadow">
                <i class="fas fa-save"></i>
                Actualizar producto
            </button>
        </div>
    </section>
</form>
@endsection

@push('scripts')
@include('inventario.productos.partials.select2-identificador-scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const urlVerificarCatalogo = @json(route('inventario.productos.verificar-existente'));
    const tipoProductoCatalogo = @json($producto->tipo ?? 'tangible');
    const tipoVerificarCatalogo = tipoProductoCatalogo === 'intangible' ? 'nro_licencia' : 'codigo_barras';
    const nombreCampoIdentificador = tipoProductoCatalogo === 'intangible' ? 'nro_licencia' : 'codigo_barras';
    let fichaCatalogoPayload = @json($fichaCatalogoPayload);

    const panelFicha = document.getElementById('edit-ficha-catalogo-panel');
    const btnAplicarFicha = document.getElementById('btn-aplicar-ficha-catalogo');
    const formEditar = document.getElementById('form-editar-producto');

    const setValorCampo = (name, value) => {
        if (!formEditar) return;
        const el = formEditar.querySelector('[name="' + name + '"]');
        if (!el) return;
        el.value = value ?? '';
        el.dispatchEvent(new Event('input', { bubbles: true }));
    };

    const textoFicha = (valor) => (valor && String(valor).trim() !== '' ? String(valor) : '—');

    const actualizarPanelFicha = (p) => {
        if (!panelFicha || !p) return;
        const ref = document.getElementById('ficha-catalogo-ref-id');
        const nom = document.getElementById('ficha-catalogo-nombre');
        const mar = document.getElementById('ficha-catalogo-marca');
        const des = document.getElementById('ficha-catalogo-descripcion');
        if (ref) ref.textContent = p.id ? String(p.id) : '—';
        if (nom) nom.textContent = textoFicha(p.nombre);
        if (mar) mar.textContent = textoFicha(p.marca);
        if (des) des.textContent = textoFicha(p.descripcion);
        panelFicha.classList.remove('hidden');
    };

    const aplicarFichaAlFormulario = (p) => {
        if (!p) return;
        setValorCampo('nombre', p.nombre || '');
        setValorCampo('marca', p.marca || '');
        setValorCampo('descripcion', p.descripcion || '');
    };

    const consultarFichaCatalogo = async () => {
        const identInput = document.getElementById(nombreCampoIdentificador);
        if (!identInput) return;
        const codigo = (identInput.value || '').trim();
        if (codigo === '') {
            fichaCatalogoPayload = null;
            panelFicha?.classList.add('hidden');
            return;
        }
        try {
            const url = new URL(urlVerificarCatalogo, window.location.origin);
            url.searchParams.set('codigo', codigo);
            url.searchParams.set('tipo', tipoVerificarCatalogo);
            const response = await fetch(url.toString(), {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            const data = await response.json();
            if (data.existe && data.producto) {
                fichaCatalogoPayload = data.producto;
                actualizarPanelFicha(data.producto);
            } else {
                fichaCatalogoPayload = null;
                panelFicha?.classList.add('hidden');
            }
        } catch (e) {
            // Sin bloquear la edición si falla la consulta.
        }
    };

    btnAplicarFicha?.addEventListener('click', () => {
        if (fichaCatalogoPayload) {
            aplicarFichaAlFormulario(fichaCatalogoPayload);
        }
    });

    const identInput = document.getElementById(nombreCampoIdentificador);
    if (identInput && window.jQuery) {
        let debounceFicha = null;
        const programarConsulta = () => {
            clearTimeout(debounceFicha);
            debounceFicha = setTimeout(consultarFichaCatalogo, 400);
        };
        window.jQuery(identInput).on('select2:select select2:clear change', programarConsulta);
    }

    const tipoInput = document.querySelector('input[name="tipo"]');
    const tipoProducto = tipoInput ? tipoInput.value : 'tangible';

    function toggleCamposPorTipo() {
        const camposIntangibles = document.getElementById('campos-intangibles');
        const bloqueVencTangible = document.getElementById('bloque-vencimiento-tangible');
        const bloqueSerie = document.getElementById('bloque-numero-serie');

        if (tipoProducto === 'intangible') {
            if (camposIntangibles) camposIntangibles.style.display = 'block';
            if (bloqueVencTangible) bloqueVencTangible.style.display = 'none';
            if (bloqueSerie) bloqueSerie.style.display = 'block';
        } else {
            if (camposIntangibles) camposIntangibles.style.display = 'none';
            if (bloqueVencTangible) bloqueVencTangible.style.display = 'block';
            if (bloqueSerie) bloqueSerie.style.display = 'block';
        }
        toggleConcurrente();
    }

    function toggleConcurrente() {
        const sel = document.getElementById('tipo_licencia');
        const bloque = document.getElementById('bloque-licencia-concurrente');
        if (!bloque) return;
        if (tipoProducto === 'intangible' && sel && sel.value === 'concurrente') {
            bloque.style.display = 'grid';
        } else {
            bloque.style.display = 'none';
        }
    }

    toggleCamposPorTipo();

    const tipoLicSelect = document.getElementById('tipo_licencia');
    if (tipoLicSelect) {
        tipoLicSelect.addEventListener('change', toggleConcurrente);
    }

    function actualizarTiempoRestante() {
        const fechaVencimiento = document.getElementById('fecha_vencimiento_licencia');
        if (!fechaVencimiento || !fechaVencimiento.value) return;

        const fechaVenc = new Date(fechaVencimiento.value);
        const hoy = new Date();
        const diffTime = fechaVenc - hoy;
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));

        let elemento = document.getElementById('tiempo-restante');
        if (!elemento) {
            elemento = document.createElement('div');
            elemento.id = 'tiempo-restante';
            fechaVencimiento.parentNode.appendChild(elemento);
        }

        if (diffDays > 0) {
            elemento.innerHTML = `<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 mt-2">
                <i class="fas fa-clock mr-1"></i>Vence en ${diffDays} días
            </span>`;
        } else if (diffDays === 0) {
            elemento.innerHTML = `<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 mt-2">
                <i class="fas fa-exclamation-triangle mr-1"></i>Vence hoy
            </span>`;
        } else {
            elemento.innerHTML = `<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 mt-2">
                <i class="fas fa-times-circle mr-1"></i>Vencido hace ${Math.abs(diffDays)} días
            </span>`;
        }
    }

    const fechaVencimiento = document.getElementById('fecha_vencimiento_licencia');
    if (fechaVencimiento) {
        fechaVencimiento.addEventListener('change', actualizarTiempoRestante);
        actualizarTiempoRestante();
    }

    setInterval(actualizarTiempoRestante, 1000);
    actualizarTiempoRestante();
});
</script>
@endpush
