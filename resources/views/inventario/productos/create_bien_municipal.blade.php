@extends('layouts.inventario')

@section('title', 'Registrar bien físico')
@section('page-title', 'Registrar bien físico')
@section('page-description', 'Alta de bienes tangibles: elige recepción municipal (compras nuevas) o patrimonio histórico (sin orden de compra).')

@php
    $modalidadActual = old('modalidad_ingreso', request('modalidad', 'bien_municipal'));
    $esPatrimonioVista = $modalidadActual === 'patrimonio_historico';
    $prefillAsignacionPatrimonio = $asignacionPatrimonioPrefill ?? null;
@endphp

@push('navbar-title-extra')
    <span
        id="badge-modalidad-navbar"
        class="inline-flex shrink-0 items-center gap-1.5 rounded-lg border px-2.5 py-1 text-xs font-semibold {{ $esPatrimonioVista ? 'bg-amber-50 text-amber-900 border-amber-200' : 'bg-blue-50 text-blue-800 border-blue-200' }}"
        role="status"
    >
        <i class="fas {{ $esPatrimonioVista ? 'fa-landmark' : 'fa-layer-group' }} text-[10px] opacity-90" aria-hidden="true"></i>
        <span id="badge-modalidad-texto">{{ $esPatrimonioVista ? 'Patrimonio histórico' : 'Recepción municipal' }}</span>
    </span>
@endpush

@push('styles')
    @include('inventario.productos.partials.styles')
    @include('inventario.productos.partials.select2-identificador-styles')
@endpush

@section('content')
<form action="{{ route('inventario.productos.store') }}" method="POST" enctype="multipart/form-data" novalidate class="space-y-5" id="form-bien-municipal">
    @csrf
    <input type="hidden" name="tipo" value="tangible">
    <input type="hidden" name="from" value="{{ request('from', 'selector') }}">
    <input type="hidden" name="modalidad_ingreso" id="modalidad_ingreso" value="{{ $modalidadActual }}">
    <input type="hidden" name="orden_compra_id" id="orden_compra_id_sync" value="{{ old('orden_compra_id', request('orden_compra_id', $lotePinnado?->resolverOrdenCompraId() ?? '')) }}">
    @if(! in_array(request('from'), ['lista', 'lotes'], true))
        <input type="hidden" name="mantener_en_formulario" value="1">
    @endif

    {{-- Selector de modalidad --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-2 shadow-sm">
        <p class="px-2 pt-1 pb-2 text-[11px] font-semibold uppercase tracking-wide text-slate-500">Tipo de ingreso</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2" role="tablist" aria-label="Modalidad de ingreso">
            <button
                type="button"
                class="btn-modalidad-ingreso rounded-xl border px-4 py-3 text-left transition-all {{ ! $esPatrimonioVista ? 'border-slate-900 bg-slate-900 text-white shadow-md' : 'border-slate-200 bg-slate-50 text-slate-700 hover:border-slate-300 hover:bg-white' }}"
                data-modalidad="bien_municipal"
                aria-pressed="{{ ! $esPatrimonioVista ? 'true' : 'false' }}"
            >
                <span class="flex items-center gap-2 font-semibold text-sm">
                    <i class="fas fa-truck-loading opacity-90"></i>
                    Bien municipal
                </span>
                <span class="mt-1 block text-xs leading-snug {{ ! $esPatrimonioVista ? 'text-slate-200' : 'text-slate-500' }}">
                    Compras nuevas con lote de recepción y orden de compra opcional.
                </span>
            </button>
            <button
                type="button"
                class="btn-modalidad-ingreso rounded-xl border px-4 py-3 text-left transition-all {{ $esPatrimonioVista ? 'border-amber-600 bg-amber-600 text-white shadow-md' : 'border-slate-200 bg-slate-50 text-slate-700 hover:border-slate-300 hover:bg-white' }}"
                data-modalidad="patrimonio_historico"
                aria-pressed="{{ $esPatrimonioVista ? 'true' : 'false' }}"
            >
                <span class="flex items-center gap-2 font-semibold text-sm">
                    <i class="fas fa-landmark opacity-90"></i>
                    Patrimonio histórico
                </span>
                <span class="mt-1 block text-xs leading-snug {{ $esPatrimonioVista ? 'text-amber-100' : 'text-slate-500' }}">
                    Bienes ya existentes sin OC: datos mínimos, cantidad masiva y asignación directa.
                </span>
            </button>
        </div>
    </div>

    <div id="aviso-patrimonio" class="{{ $esPatrimonioVista ? '' : 'hidden' }} rounded-xl border border-amber-200 bg-amber-50/90 px-4 py-3 text-sm text-amber-950">
        <p class="font-semibold"><i class="fas fa-info-circle mr-1 text-amber-700"></i> Modo patrimonio histórico</p>
        <p class="mt-1 text-xs leading-relaxed text-amber-900/95">
            No se exige orden de compra ni lote municipal. Puedes indicar solo categoría, nombre y cantidad.
            Si no ingresas código de barras, se generará uno automático (<span class="font-mono">LEG-…</span>).
            El estado por defecto es <strong>Disponible</strong> para poder asignar a oficina al guardar.
            Al no registrar fecha de adquisición, el sistema asigna una <strong>vida útil de revisión de 365 días</strong> desde el ingreso (fecha de vencimiento del bien).
            La <strong>descripción y la marca son propias de cada bien</strong>: aunque reutilices un código de catálogo, puedes detallar estado, fabricante u observaciones de esa unidad.
        </p>
    </div>

    @include('inventario.productos.partials.shared_head', ['title' => 'Ingreso al inventario'])

    @if(! empty($lotePinnado) && ! $esPatrimonioVista)
        <div class="rounded-xl border border-emerald-200 bg-emerald-50/95 px-4 py-3 text-sm text-emerald-950 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                    <p class="font-semibold flex items-center gap-2">
                        <i class="fas fa-layer-group text-emerald-700" aria-hidden="true"></i>
                        Mismo lote de recepción activo
                    </p>
                    <p class="mt-1 font-mono text-emerald-900">{{ $lotePinnado->codigo }}</p>
                    @if($lotePinnado->ordenCompraEfectiva())
                        <p class="mt-1 text-xs text-emerald-800">OC {{ $lotePinnado->ordenCompraEfectiva()->numero_orden }}</p>
                    @endif
                    <p class="mt-2 text-xs text-emerald-800/95 leading-relaxed max-w-3xl">
                        Tras guardar puedes seguir registrando <strong>otro artículo</strong> contra este lote (otro código de barras).
                    </p>
                </div>
                <a href="{{ route('inventario.productos.create-bien', array_filter(['from' => request('from', 'selector')])) }}" class="shrink-0 inline-flex items-center rounded-lg border border-emerald-300 bg-white px-3 py-1.5 text-xs font-semibold text-emerald-900 hover:bg-emerald-100/80 transition-colors">
                    Quitar lote
                </a>
            </div>
        </div>
    @endif

    <section class="form-section">
        <header class="form-section-header">
            <div class="form-section-title">
                <span class="form-section-icon bg-blue-500/10 text-blue-600"><i class="fas fa-barcode"></i></span>
                <div>
                    <h2>Identificación del bien</h2>
                </div>
            </div>
        </header>
        {{-- Grid interno solo para las 3 columnas; el aviso de plantilla va fuera para evitar solapamiento (col-span-full en el mismo grid pisaba los labels). --}}
        <div class="form-section-body !flex !flex-col gap-3">
            <div class="grid grid-cols-1 gap-[0.62rem] md:grid-cols-3 lg:grid-cols-4">
                @include('inventario.productos.partials.select2-identificador-field', [
                    'name' => 'codigo_barras',
                    'label' => 'Código de barras / SKU',
                    'tipoFiltro' => 'tangible',
                    'placeholder' => 'Buscar código existente o escribir uno nuevo…',
                    'help' => 'Opcional en patrimonio histórico (se autogenera si queda vacío). En bien municipal conviene registrar el código real del artículo.',
                ])
                <x-ui.form-input name="nombre" label="Nombre del producto" placeholder="Ej: Silla oficina, Escritorio, Laptop…" required />
                <x-ui.form-input
                    name="marca"
                    label="Marca"
                    placeholder="Opcional en patrimonio histórico"
                    help="Puedes personalizarla por cada bien, aunque comparta el mismo código de catálogo."
                />
            </div>
            <div
                id="plantilla-codigo-existente"
                class="hidden w-full rounded-xl border border-indigo-200 bg-white px-4 py-3.5 text-sm text-slate-800 shadow-md ring-1 ring-indigo-100"
                role="region"
                aria-live="polite"
            >
                {{-- Layout en columna: evita que flex-row colapse el texto (flex-1 + min-w-0 en filas estrechas). --}}
                <div class="flex w-full max-w-full flex-col gap-4">
                    <div class="w-full max-w-full space-y-2">
                        <p class="font-semibold text-indigo-900">
                            <i class="fas fa-clone mr-1.5 text-indigo-600" aria-hidden="true"></i>
                            <span id="plantilla-codigo-titulo">Código ya registrado</span>
                        </p>
                        <p id="plantilla-codigo-detalle" class="w-full max-w-full break-words text-slate-700 leading-relaxed"></p>
                        <label class="flex w-full max-w-full cursor-pointer items-start gap-2.5 rounded-lg border border-slate-200/80 bg-slate-50/80 px-3 py-2.5 text-xs leading-snug text-slate-700 hover:bg-slate-50">
                            <input type="checkbox" id="plantilla-incluir-comercial" class="mt-0.5 h-4 w-4 shrink-0 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="min-w-0 flex-1 pt-px">Incluir también precio unitario, orden de compra y fechas del último ingreso</span>
                        </label>
                    </div>
                    <div class="flex w-full flex-col gap-2 sm:flex-row sm:flex-wrap sm:justify-end">
                        <button type="button" id="plantilla-btn-aplicar" class="inline-flex w-full items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-1 sm:w-auto">
                            Incluir precios y fechas
                        </button>
                        <button type="button" id="plantilla-btn-omitir" class="inline-flex w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-xs font-medium text-slate-700 hover:bg-slate-50 sm:w-auto">
                            No, gracias
                        </button>
                    </div>
                </div>
            </div>
            <div class="w-full min-w-0">
                <x-ui.form-textarea
                    name="descripcion"
                    label="Descripción"
                    placeholder="Especificaciones u observaciones de esta unidad"
                    help="Puedes personalizarla por cada bien, aunque comparta el mismo código de catálogo."
                    rows="3"
                />
            </div>
            @include('inventario.productos.partials.campo-imagen', ['producto' => null, 'inputId' => 'imagen_producto_create'])
        </div>
    </section>

    <section class="form-section">
        <header class="form-section-header">
            <div class="form-section-title">
                <span class="form-section-icon bg-amber-500/10 text-amber-600"><i class="fas fa-tags"></i></span>
                <div>
                    <h2>Clasificación</h2>
                </div>
            </div>
        </header>
        {{-- Una sola columna: si usáramos md:grid-cols-2 con un único hijo, solo ocuparía la mitad izquierda. --}}
        <div class="form-section-body grid-cols-1 w-full min-w-0">
            @include('inventario.productos.partials.shared_selects', [
                'mostrarFungible' => true,
                'mostrarOrdenCompra' => false,
                'mostrarModalidadAlta' => false,
            ])
        </div>
    </section>

    <section class="form-section" id="bloque-cantidades">
        <header class="form-section-header">
            <div class="form-section-title">
                <span class="form-section-icon bg-emerald-500/10 text-emerald-600"><i class="fas fa-coins"></i></span>
                <div>
                    <h2>Cantidades y costos</h2>
                </div>
            </div>
        </header>
        <div class="form-section-body grid-cols-1 sm:grid-cols-2 md:grid-cols-5">
            <div class="flex flex-col gap-2" id="wrapper-cantidad">
                <x-ui.form-input name="cantidad_agregada" id="cantidad_agregada" type="number" label="Cantidad" :value="old('cantidad_agregada', 1)" min="1" required />
            </div>
            <div id="wrapper-stock-minimo">
                <x-ui.form-input
                    name="stock_minimo"
                    type="number"
                    label="Stock mínimo del producto"
                    min="0"
                    help="Aplica a todo el artículo (mismo código), en todas las oficinas. No es un mínimo por oficina."
                />
            </div>
            <x-ui.form-select name="unidad_medida" label="Unidad de medida" :options="['unidad' => 'Unidad', 'caja' => 'Caja', 'kg' => 'Kilogramo', 'litro' => 'Litro', 'metro' => 'Metro', 'par' => 'Par', 'equipo' => 'Equipo', 'pieza' => 'Pieza']" />

            <div id="panel-precios-recepcion" class="contents">
                <x-ui.form-input name="precio_unitario" type="number" label="Precio unitario (CLP)" min="0" step="1" placeholder="0" />
                <x-ui.form-input name="precio_total_lote" type="number" label="Precio total del ingreso (CLP)" min="0" step="1" placeholder="0" readonly />
            </div>
        </div>
    </section>

    <section class="form-section {{ $esPatrimonioVista ? 'hidden' : '' }}" id="seccion-lote-municipal" data-solo-bien-municipal>
        <header class="form-section-header">
            <div class="form-section-title">
                <span class="form-section-icon bg-teal-500/10 text-teal-600"><i class="fas fa-inbox"></i></span>
                <div>
                    <h2>Lote municipal (destino)</h2>
                </div>
            </div>
        </header>
        <div class="form-section-body">
            <div class="max-w-3xl space-y-2">
                <label for="lote_recepcion_select" class="form-label">Lote municipal (recepción)</label>
                <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3">
                    <div class="flex flex-1 min-w-0 items-stretch gap-1.5">
                    <select
                        name="lote_recepcion_id"
                        id="lote_recepcion_select"
                        class="form-select flex-1 min-w-0"
                        data-placeholder="Buscar por código, OC o proveedor"
                    >
                        <option value="" @selected(! old('lote_recepcion_id', request('lote_recepcion_id')))>— Sin lote municipal (ingreso suelto o definir al guardar) —</option>
                        @foreach($lotesParaSelector ?? [] as $l)
                            @php
                                $ordenLote = $l->ordenCompraEfectiva();
                                $ordenIdLote = $l->resolverOrdenCompraId();
                                $ocTxt = $ordenLote?->numero_orden;
                                $numeroFacturaLote = $ordenLote?->numero_factura;
                                $provTxt = $l->proveedor?->razon_social;
                                $etiqueta = $l->codigo;
                                if ($ocTxt) {
                                    $etiqueta .= ' · OC '.$ocTxt;
                                }
                                if ($provTxt) {
                                    $etiqueta .= ' · '.\Illuminate\Support\Str::limit($provTxt, 42);
                                }
                            @endphp
                            <option
                                value="{{ $l->id }}"
                                data-codigo="{{ $l->codigo }}"
                                data-orden-compra-id="{{ $ordenIdLote ?? '' }}"
                                data-orden-numero="{{ $ocTxt ?? '' }}"
                                data-numero-factura="{{ $numeroFacturaLote ?? '' }}"
                                @selected((string) old('lote_recepcion_id', request('lote_recepcion_id')) === (string) $l->id)
                            >{{ $etiqueta }}</option>
                        @endforeach
                    </select>
                    <button
                        type="button"
                        id="btn_limpiar_lote_recepcion"
                        class="shrink-0 inline-flex h-[42px] w-10 items-center justify-center rounded-xl border border-slate-300 bg-white text-slate-600 shadow-sm transition hover:bg-slate-50 hover:text-slate-900 disabled:pointer-events-none disabled:opacity-35"
                        title="Quitar lote municipal de la selección"
                        aria-label="Quitar lote municipal de la selección"
                        disabled
                    >
                        <i class="fas fa-times text-sm" aria-hidden="true"></i>
                    </button>
                    </div>
                    <div class="flex flex-wrap gap-2 shrink-0">
                        <a href="{{ route('inventario.lotes.create') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center rounded-xl border border-teal-300 bg-white px-3 py-2 text-xs font-semibold text-teal-900 hover:bg-teal-50 transition-colors whitespace-nowrap">
                            <i class="fas fa-plus mr-1.5"></i> Nuevo lote
                        </a>
                        <a href="{{ route('inventario.productos.lotes') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-800 hover:bg-slate-100 transition-colors whitespace-nowrap">
                            Ver todos
                        </a>
                    </div>
                </div>
            </div>
            <div id="panel-lote-seleccion-resumen" class="mt-4 hidden rounded-xl border border-emerald-200 bg-emerald-50/90 px-4 py-3 text-sm text-emerald-900">
                <p class="font-semibold"><i class="fas fa-check-circle mr-1 text-emerald-600"></i> Lote municipal: <span id="lote-resumen-codigo" class="font-mono"></span></p>
                <p id="lote-resumen-oc" class="mt-1 text-xs text-emerald-800/95 hidden"></p>
                <p id="lote-resumen-descripcion" class="mt-1 text-xs text-emerald-800/95 hidden"></p>
            </div>
            <div id="panel-folio-recepcion" class="mt-4 max-w-md">
                <label for="folio_producto" class="form-label">N° Folio <span class="font-normal text-slate-500">(número de factura)</span></label>
                <input
                    type="text"
                    name="folio"
                    id="folio_producto"
                    value="{{ old('folio', $lotePinnado?->ordenCompraEfectiva()?->numero_factura) }}"
                    maxlength="50"
                    placeholder="Se autocompleta al elegir lote con factura"
                    class="form-input font-mono"
                    autocomplete="off"
                >
                <p class="form-help mt-1">Corresponde al folio del documento de compra. Puedes corregirlo si difiere por unidad.</p>
            </div>
        </div>
    </section>

    @include('inventario.productos.partials.category_modal')

    <section class="form-section">
        <header class="form-section-header">
            <div class="form-section-title">
                <span class="form-section-icon bg-purple-500/10 text-purple-600"><i class="fas fa-clipboard-check"></i></span>
                <div>
                    <h2>Estado físico</h2>
                </div>
            </div>
        </header>
        <div class="form-section-body">
            @include('inventario.productos.partials.shared_estado', [
                'solo_estado_fisico' => true,
                'mostrar_estado_fisico' => true,
                'estado' => old('estado', $esPatrimonioVista ? 'disponible' : 'pendiente_decreto_alta'),
            ])
        </div>
    </section>

    <section class="form-section" id="seccion-asignacion-oficina">
        <header class="form-section-header">
            <div class="form-section-title">
                <span class="form-section-icon bg-indigo-500/10 text-indigo-600"><i class="fas fa-building"></i></span>
                <div>
                    <h2>Asignación a oficina</h2>
                    <p class="text-xs text-slate-500 font-normal mt-0.5">Opcional en bien municipal; recomendado en patrimonio histórico.</p>
                </div>
            </div>
        </header>
        <div class="form-section-body !flex !flex-col gap-4">
            <label class="inline-flex cursor-pointer items-start gap-3 rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3">
                <input
                    type="checkbox"
                    name="asignar_a_oficina"
                    id="asignar_a_oficina"
                    value="1"
                    class="mt-1 h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                    @checked(old('asignar_a_oficina', data_get($prefillAsignacionPatrimonio, 'asignar_a_oficina', $esPatrimonioVista)))
                >
                <span class="min-w-0">
                    <span class="block text-sm font-semibold text-slate-900">Asignar a oficina al guardar</span>
                    <span class="mt-0.5 block text-xs text-slate-600 leading-relaxed">
                        Cada unidad registrada se asignará a la oficina seleccionada (1 unidad por fila de inventario).
                    </span>
                </span>
            </label>
            @error('asignar_a_oficina')
                <p class="form-error">{{ $message }}</p>
            @enderror

            <div id="panel-asignacion-oficina" class="grid grid-cols-1 md:grid-cols-2 gap-3 {{ old('asignar_a_oficina', data_get($prefillAsignacionPatrimonio, 'asignar_a_oficina', $esPatrimonioVista)) ? '' : 'hidden' }}">
                <div>
                    <label for="oficina_id" class="form-label">Oficina destino</label>
                    <select name="oficina_id" id="oficina_id" class="form-select w-full">
                        <option value="">Seleccionar oficina…</option>
                        @foreach($oficinas ?? [] as $oficina)
                            <option
                                value="{{ $oficina->id }}"
                                data-codigo="{{ $oficina->codigo }}"
                                @selected((string) old('oficina_id', data_get($prefillAsignacionPatrimonio, 'oficina_id', '')) === (string) $oficina->id)
                            >
                                {{ $oficina->etiqueta() }}@if($oficina->departamento) · {{ $oficina->departamento->nombre }}@endif
                            </option>
                        @endforeach
                    </select>
                    @error('oficina_id')
                        <p class="form-error mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="observaciones_asignacion" class="form-label">Observaciones de asignación</label>
                    <input
                        type="text"
                        name="observaciones_asignacion"
                        id="observaciones_asignacion"
                        class="form-input"
                        value="{{ old('observaciones_asignacion', data_get($prefillAsignacionPatrimonio, 'observaciones_asignacion', '')) }}"
                        placeholder="Ej: Levantamiento patrimonial 2026"
                    >
                </div>
            </div>
        </div>
    </section>

    <section class="form-section" id="bloque-trazabilidad-recepcion">
        <header class="form-section-header">
            <div class="form-section-title">
                <span class="form-section-icon bg-sky-500/10 text-sky-600"><i class="fas fa-barcode"></i></span>
                <div>
                    <h2>Series y observaciones</h2>
                </div>
            </div>
        </header>
        <div class="form-section-body grid-cols-1 md:grid-cols-2">
            <div class="md:col-span-2">
                <p class="form-label mb-1">Número de serie por unidad <span class="font-normal text-slate-500">(opcional)</span></p>
                @error('series_lote')
                    <p class="form-error mb-3">{{ $message }}</p>
                @enderror
                <div
                    id="contenedor-series-lote"
                    class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4 max-h-[min(32rem,65vh)] overflow-y-auto pr-1"
                    data-old-series="{{ e(json_encode(old('series_lote', [])) ?: '[]') }}"
                ></div>
            </div>
            <div class="md:col-span-2">
                <x-ui.form-textarea name="observaciones_individual" label="Observaciones de esta entrega" placeholder="Notas para auditoría municipal" rows="2" />
            </div>
        </div>
    </section>

    @include('inventario.productos.partials.shared_footer')
</form>
@endsection

@push('scripts')
@include('inventario.productos.partials.select2-identificador-scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalidadInput = document.getElementById('modalidad_ingreso');
    const btnsModalidad = document.querySelectorAll('.btn-modalidad-ingreso');
    const seccionLote = document.getElementById('seccion-lote-municipal');
    const avisoPatrimonio = document.getElementById('aviso-patrimonio');
    const plantillaBox = document.getElementById('plantilla-codigo-existente');
    const plantillaLabelComercial = document.getElementById('plantilla-incluir-comercial')?.closest('label');
    const plantillaBtnAplicar = document.getElementById('plantilla-btn-aplicar');
    const estadoHidden = document.getElementById('estado');
    const chkAsignar = document.getElementById('asignar_a_oficina');
    const panelAsignacion = document.getElementById('panel-asignacion-oficina');
    const badgeNavbar = document.getElementById('badge-modalidad-navbar');
    const badgeTexto = document.getElementById('badge-modalidad-texto');

    function esPatrimonioActivo() {
        return modalidadInput && modalidadInput.value === 'patrimonio_historico';
    }

    function aplicarEstilosBotonModalidad(btn, activo, tipoPatrimonio) {
        btn.setAttribute('aria-pressed', activo ? 'true' : 'false');
        btn.classList.remove('border-slate-900', 'bg-slate-900', 'text-white', 'shadow-md', 'border-amber-600', 'bg-amber-600', 'border-slate-200', 'bg-slate-50', 'text-slate-700');
        if (activo) {
            if (tipoPatrimonio) {
                btn.classList.add('border-amber-600', 'bg-amber-600', 'text-white', 'shadow-md');
            } else {
                btn.classList.add('border-slate-900', 'bg-slate-900', 'text-white', 'shadow-md');
            }
        } else {
            btn.classList.add('border-slate-200', 'bg-slate-50', 'text-slate-700');
        }
        const sub = btn.querySelector('span.mt-1');
        if (sub) {
            sub.classList.remove('text-slate-200', 'text-amber-100', 'text-slate-500');
            if (activo) {
                sub.classList.add(tipoPatrimonio ? 'text-amber-100' : 'text-slate-200');
            } else {
                sub.classList.add('text-slate-500');
            }
        }
    }

    function syncModalidadUI() {
        const patrimonio = esPatrimonioActivo();
        btnsModalidad.forEach(function (btn) {
            const esBtnPatrimonio = btn.getAttribute('data-modalidad') === 'patrimonio_historico';
            aplicarEstilosBotonModalidad(btn, patrimonio ? esBtnPatrimonio : !esBtnPatrimonio, esBtnPatrimonio);
        });

        if (seccionLote) seccionLote.classList.toggle('hidden', patrimonio);
        if (avisoPatrimonio) avisoPatrimonio.classList.toggle('hidden', !patrimonio);

        if (plantillaLabelComercial) {
            plantillaLabelComercial.classList.toggle('hidden', patrimonio);
        }
        if (plantillaBtnAplicar && patrimonio) {
            plantillaBtnAplicar.textContent = 'Cerrar aviso';
        } else if (plantillaBtnAplicar) {
            plantillaBtnAplicar.textContent = 'Incluir precios y fechas';
        }

        if (estadoHidden) {
            if (patrimonio || (chkAsignar && chkAsignar.checked)) {
                estadoHidden.value = 'disponible';
            } else {
                estadoHidden.value = 'pendiente_decreto_alta';
            }
        }

        if (chkAsignar && patrimonio && !chkAsignar.checked) {
            chkAsignar.checked = true;
            if (panelAsignacion) panelAsignacion.classList.remove('hidden');
        }

        if (badgeNavbar && badgeTexto) {
            badgeNavbar.classList.remove('bg-blue-50', 'text-blue-800', 'border-blue-200', 'bg-amber-50', 'text-amber-900', 'border-amber-200');
            if (patrimonio) {
                badgeNavbar.classList.add('bg-amber-50', 'text-amber-900', 'border-amber-200');
                badgeTexto.textContent = 'Patrimonio histórico';
            } else {
                badgeNavbar.classList.add('bg-blue-50', 'text-blue-800', 'border-blue-200');
                badgeTexto.textContent = 'Recepción municipal';
            }
        }

        liberarCamposFichaIndividualProducto();
    }

    btnsModalidad.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const modalidad = btn.getAttribute('data-modalidad');
            if (!modalidadInput || !modalidad) return;
            modalidadInput.value = modalidad;
            syncModalidadUI();
        });
    });

    if (chkAsignar && panelAsignacion) {
        chkAsignar.addEventListener('change', function () {
            panelAsignacion.classList.toggle('hidden', !chkAsignar.checked);
            syncModalidadUI();
        });
    }

    syncModalidadUI();

    const cantidadInput = document.getElementById('cantidad_agregada');
    const precioUnitarioInput = document.querySelector('input[name="precio_unitario"]');
    const precioTotalInput = document.querySelector('input[name="precio_total_lote"]');

    function actualizarPrecioTotalIngreso() {
        if (!cantidadInput || !precioUnitarioInput || !precioTotalInput) return;
        const cantidad = parseFloat(cantidadInput.value || 0);
        const pu = parseFloat(precioUnitarioInput.value || 0);
        const total = Math.round(cantidad * pu * 100) / 100;
        if (!isNaN(total)) precioTotalInput.value = total;
    }

    function leerValoresSeriesLoteActuales() {
        const box = document.getElementById('contenedor-series-lote');
        if (!box) return [];
        return Array.from(box.querySelectorAll('input[name="series_lote[]"]')).map(function (inp) {
            return inp.value;
        });
    }

    function renderSeriesLoteInputs() {
        const box = document.getElementById('contenedor-series-lote');
        if (!box || !cantidadInput) return;

        const maxUnidades = 500;
        let n = parseInt(String(cantidadInput.value || '1'), 10);
        if (isNaN(n) || n < 1) n = 1;
        if (n > maxUnidades) n = maxUnidades;

        const prev = leerValoresSeriesLoteActuales();
        let oldFromServer = [];
        try {
            const raw = box.getAttribute('data-old-series');
            if (raw) {
                const parsed = JSON.parse(raw);
                if (Array.isArray(parsed)) oldFromServer = parsed;
            }
        } catch (e) {}

        const prevTodosVacios = prev.length === 0 || prev.every(function (v) { return !String(v || '').trim(); });
        const usarOld = oldFromServer.length > 0 && prevTodosVacios;
        const fuente = usarOld ? oldFromServer : prev;

        box.innerHTML = '';
        if (usarOld) box.removeAttribute('data-old-series');

        for (let i = 0; i < n; i++) {
            const val = fuente[i] != null ? String(fuente[i]) : '';
            const wrap = document.createElement('div');
            wrap.className = 'flex flex-col gap-1 min-w-0';
            const lbl = document.createElement('label');
            lbl.className = 'form-label text-xs leading-tight';
            lbl.setAttribute('for', 'series_lote_' + i);
            lbl.textContent = 'Unidad ' + (i + 1) + ' (opcional)';
            const inp = document.createElement('input');
            inp.type = 'text';
            inp.name = 'series_lote[]';
            inp.id = 'series_lote_' + i;
            inp.className = 'form-input text-sm';
            inp.value = val;
            inp.placeholder = 'Opcional';
            inp.setAttribute('autocomplete', 'off');
            inp.maxLength = 100;
            wrap.appendChild(lbl);
            wrap.appendChild(inp);
            box.appendChild(wrap);
        }
    }

    if (cantidadInput) {
        cantidadInput.addEventListener('input', function () {
            actualizarPrecioTotalIngreso();
            renderSeriesLoteInputs();
        });
    }
    if (precioUnitarioInput) precioUnitarioInput.addEventListener('input', actualizarPrecioTotalIngreso);

    actualizarPrecioTotalIngreso();
    renderSeriesLoteInputs();

    const loteRecepcionSelect = document.getElementById('lote_recepcion_select');
    const panelLoteResumen = document.getElementById('panel-lote-seleccion-resumen');
    const loteResumenCodigo = document.getElementById('lote-resumen-codigo');
    const loteResumenOc = document.getElementById('lote-resumen-oc');
    const loteResumenDescripcion = document.getElementById('lote-resumen-descripcion');
    const ordenCompraSync = document.getElementById('orden_compra_id_sync');
    const folioInput = document.getElementById('folio_producto');

    const btnLimpiarLoteRecepcion = document.getElementById('btn_limpiar_lote_recepcion');

    function folioFueAutocompletado() {
        return folioInput && folioInput.dataset.autocompletado === '1';
    }

    function aplicarFolioDesdeOpcionLote(opt) {
        if (!folioInput || esPatrimonioActivo()) return;
        const numeroFactura = opt ? String(opt.getAttribute('data-numero-factura') || '').trim() : '';
        if (numeroFactura && folioInput.dataset.editadoManual !== '1') {
            folioInput.value = numeroFactura;
            folioInput.dataset.autocompletado = '1';
            return;
        }
        if (!numeroFactura && folioFueAutocompletado()) {
            folioInput.value = '';
            folioInput.dataset.autocompletado = '0';
        }
    }

    if (folioInput) {
        folioInput.addEventListener('input', function () {
            const valor = String(folioInput.value || '').trim();
            folioInput.dataset.editadoManual = valor !== '' ? '1' : '0';
            if (folioFueAutocompletado() && valor === '') {
                folioInput.dataset.autocompletado = '0';
            }
        });
        if (String(folioInput.value || '').trim() !== '') {
            folioInput.dataset.editadoManual = '1';
        }
    }

    function refrescarEstadoBotonLimpiarLote() {
        if (!btnLimpiarLoteRecepcion || !loteRecepcionSelect) return;
        const tiene = !!String(loteRecepcionSelect.value || '').trim();
        btnLimpiarLoteRecepcion.disabled = !tiene;
    }

    function limpiarLoteRecepcion() {
        if (!loteRecepcionSelect) return;
        if (window.jQuery && window.jQuery(loteRecepcionSelect).data('select2')) {
            window.jQuery(loteRecepcionSelect).val('').trigger('change');
        } else {
            loteRecepcionSelect.value = '';
            loteRecepcionSelect.dispatchEvent(new Event('change', { bubbles: true }));
        }
    }

    function ordenIdDesdeOpcionLote(opt) {
        if (!opt) return '';
        const desdeAttr = opt.getAttribute('data-orden-compra-id');
        if (desdeAttr) return desdeAttr;
        const cod = opt.getAttribute('data-codigo') || '';
        const m = cod.match(/^LOTE-OC-(\d+)/i);
        return m ? m[1] : '';
    }

    function actualizarResumenLoteSeleccionado() {
        if (!loteRecepcionSelect || !panelLoteResumen || !loteResumenCodigo) return;
        const opt = loteRecepcionSelect.options[loteRecepcionSelect.selectedIndex];
        const id = loteRecepcionSelect.value;
        if (!id) {
            panelLoteResumen.classList.add('hidden');
            if (ordenCompraSync) ordenCompraSync.value = '';
            aplicarFolioDesdeOpcionLote(null);
            refrescarEstadoBotonLimpiarLote();
            return;
        }
        const cod = opt ? opt.getAttribute('data-codigo') : '';
        const ordenId = ordenIdDesdeOpcionLote(opt);
        const ordenNumero = opt ? (opt.getAttribute('data-orden-numero') || '') : '';
        loteResumenCodigo.textContent = cod || opt?.textContent || '';
        if (ordenCompraSync) {
            ordenCompraSync.value = ordenId || '';
        }
        if (loteResumenOc) {
            if (ordenNumero) {
                loteResumenOc.textContent = 'Orden de compra: ' + ordenNumero;
                loteResumenOc.classList.remove('hidden');
            } else {
                loteResumenOc.classList.add('hidden');
            }
        }
        if (loteResumenDescripcion) loteResumenDescripcion.classList.add('hidden');
        aplicarFolioDesdeOpcionLote(opt);
        panelLoteResumen.classList.remove('hidden');
        refrescarEstadoBotonLimpiarLote();
    }

    if (btnLimpiarLoteRecepcion) {
        btnLimpiarLoteRecepcion.addEventListener('click', limpiarLoteRecepcion);
    }

    if (loteRecepcionSelect && window.jQuery) {
        const $ls = window.jQuery('#lote_recepcion_select');
        if (!$ls.data('select2-lote-inited')) {
            $ls.data('select2-lote-inited', true);
            $ls.select2({
                placeholder: $ls.data('placeholder') || 'Buscar lote municipal (código, OC o proveedor)',
                width: '100%',
                allowClear: false,
            });
        }
        $ls.on('change select2:select select2:clear', actualizarResumenLoteSeleccionado);
    } else if (loteRecepcionSelect) {
        loteRecepcionSelect.addEventListener('change', actualizarResumenLoteSeleccionado);
    }
    actualizarResumenLoteSeleccionado();

    const urlVerificarCodigo = @json(route('inventario.productos.verificar-existente'));
    const codigoBarrasInput = document.getElementById('codigo_barras');
    const plantillaBoxEl = document.getElementById('plantilla-codigo-existente');
    const plantillaTitulo = document.getElementById('plantilla-codigo-titulo');
    const plantillaDetalle = document.getElementById('plantilla-codigo-detalle');
    const plantillaChkComercial = document.getElementById('plantilla-incluir-comercial');
    const plantillaBtnAplicarEl = document.getElementById('plantilla-btn-aplicar');
    const plantillaBtnOmitir = document.getElementById('plantilla-btn-omitir');
    const plantillaLabelComercialEl = plantillaChkComercial ? plantillaChkComercial.closest('label') : null;
    let plantillaPayload = null;
    let plantillaDismissedParaCodigo = null;
    let plantillaDebounce = null;
    let identificadorCatalogoExistente = null;

    const camposFichaCatalogo = [
        { name: 'nombre', tipo: 'texto' },
        { name: 'categoria_id', tipo: 'select' },
        { name: 'es_fungible', tipo: 'select' },
        { name: 'stock_minimo', tipo: 'texto' },
        { name: 'unidad_medida', tipo: 'select' },
    ];

    function liberarCamposFichaIndividualProducto() {
        const formRoot = document.getElementById('form-bien-municipal');
        if (!formRoot) return;

        ['descripcion', 'marca'].forEach(function (nombreCampo) {
            const el = formRoot.querySelector('[name="' + nombreCampo + '"]');
            if (!el) return;

            delete el.dataset.catalogoBloqueado;
            el.readOnly = false;
            el.disabled = false;
            el.classList.remove('bg-slate-100', 'cursor-not-allowed');
            el.removeAttribute('aria-readonly');
        });
    }

    function setBloqueoFichaCatalogo(bloquear) {
        const formRoot = document.getElementById('form-bien-municipal');
        if (!formRoot) return;

        camposFichaCatalogo.forEach(function (campo) {
            const el = formRoot.querySelector('[name="' + campo.name + '"]');
            if (!el) return;

            const proxySelector = 'input[type="hidden"][data-catalogo-proxy="' + campo.name + '"]';
            const proxy = formRoot.querySelector(proxySelector);

            if (bloquear) {
                el.dataset.catalogoBloqueado = '1';
                el.classList.add('bg-slate-100', 'cursor-not-allowed');
                el.setAttribute('aria-readonly', 'true');

                if (campo.tipo === 'select') {
                    el.disabled = true;
                    let hidden = proxy;
                    if (!hidden) {
                        hidden = document.createElement('input');
                        hidden.type = 'hidden';
                        hidden.name = campo.name;
                        hidden.dataset.catalogoProxy = campo.name;
                        el.insertAdjacentElement('afterend', hidden);
                    }
                    hidden.value = el.value;
                } else {
                    el.readOnly = true;
                }
            } else {
                delete el.dataset.catalogoBloqueado;
                el.classList.remove('bg-slate-100', 'cursor-not-allowed');
                el.removeAttribute('aria-readonly');

                if (campo.tipo === 'select') {
                    el.disabled = false;
                    if (proxy) proxy.remove();
                } else {
                    el.readOnly = false;
                }
            }
        });

        if (bloquear) {
            liberarCamposFichaIndividualProducto();
        }
    }

    function bloquearFichaCatalogoExistente() {
        setBloqueoFichaCatalogo(true);
    }

    function desbloquearFichaCatalogo() {
        identificadorCatalogoExistente = null;
        setBloqueoFichaCatalogo(false);
    }

    function ocultarPlantillaCodigo() {
        if (!plantillaBoxEl) return;
        plantillaBoxEl.classList.add('hidden');
        plantillaPayload = null;
    }

    function resetPlantillaChrome() {
        if (plantillaTitulo) plantillaTitulo.textContent = 'Código ya registrado';
        if (plantillaBtnAplicarEl) plantillaBtnAplicarEl.classList.remove('hidden');
        if (plantillaLabelComercialEl) plantillaLabelComercialEl.classList.remove('hidden');
        if (plantillaChkComercial) plantillaChkComercial.checked = false;
    }

    function mostrarPlantillaTipoIncorrecto() {
        if (!plantillaBoxEl || !plantillaTitulo || !plantillaDetalle) return;
        resetPlantillaChrome();
        plantillaTitulo.textContent = 'Código ligado a otro tipo de bien';
        plantillaDetalle.textContent = 'Hay registros con este código en un producto no tangible. Revisa el identificador o registra la licencia desde «Registrar licencia / servicio intangible».';
        if (plantillaBtnAplicarEl) plantillaBtnAplicarEl.classList.add('hidden');
        if (plantillaLabelComercialEl) plantillaLabelComercialEl.classList.add('hidden');
        plantillaPayload = null;
        plantillaBoxEl.classList.remove('hidden');
    }

    function setValEnFormulario(formRoot, name, value) {
        const el = formRoot.querySelector('[name="' + name + '"]');
        if (!el || value === undefined || value === null) return;
        if (el.type === 'checkbox') {
            el.checked = Boolean(value);
        } else {
            el.value = value;
        }
    }

    function aplicarFichaCatalogoProducto(p) {
        const formRoot = document.getElementById('form-bien-municipal');
        if (!formRoot || !p) return;

        setValEnFormulario(formRoot, 'nombre', p.nombre || '');
        setValEnFormulario(formRoot, 'descripcion', p.descripcion || '');
        setValEnFormulario(formRoot, 'marca', p.marca || '');

        if (p.categoria_id) {
            setValEnFormulario(formRoot, 'categoria_id', String(p.categoria_id));
            const cat = document.getElementById('categoria_id');
            if (cat) cat.dispatchEvent(new Event('change', { bubbles: true }));
        }

        if (p.es_fungible !== undefined && p.es_fungible !== null) {
            setValEnFormulario(formRoot, 'es_fungible', p.es_fungible ? '1' : '0');
            const fungible = document.getElementById('es_fungible');
            if (fungible) fungible.dispatchEvent(new Event('change', { bubbles: true }));
        }

        if (p.stock_minimo !== undefined && p.stock_minimo !== null) {
            setValEnFormulario(formRoot, 'stock_minimo', String(p.stock_minimo));
        }

        if (p.unidad_medida) {
            setValEnFormulario(formRoot, 'unidad_medida', p.unidad_medida);
        }
    }

    function mostrarPlantillaOk(data) {
        if (!plantillaBoxEl || !plantillaDetalle) return;
        resetPlantillaChrome();
        const p = data.producto;
        const n = p.total_unidades ?? 1;
        const loteTxt = data.es_lote ? ' (agrupadas con la misma referencia de ingreso anterior)' : '';
        aplicarFichaCatalogoProducto(p);
        identificadorCatalogoExistente = obtenerCodigoBarrasActual();
        bloquearFichaCatalogoExistente();
        plantillaDetalle.textContent =
            'Hay ' + n + ' unidad(es) con este código en inventario' + loteTxt +
            '. Se copiaron los datos del primer ingreso (ID #' + p.id + '). Nombre, categoría y stock mínimo quedaron bloqueados para mantener el catálogo unificado. La descripción y la marca sí puedes ajustarlas para esta unidad' +
            (esPatrimonioActivo()
                ? ' (recomendado en patrimonio histórico para detallar el estado de cada bien).'
                : '. Puedes incluir también precios y fechas con el botón inferior.');
        plantillaPayload = data;
        if (esPatrimonioActivo() && plantillaLabelComercialEl) {
            plantillaLabelComercialEl.classList.add('hidden');
        }
        plantillaBoxEl.classList.remove('hidden');
    }

    function obtenerCodigoBarrasActual() {
        if (!codigoBarrasInput) return '';
        if (window.jQuery && window.jQuery(codigoBarrasInput).data('select2')) {
            return String(window.jQuery(codigoBarrasInput).val() || '').trim();
        }
        return String(codigoBarrasInput.value || '').trim();
    }

    async function consultarPlantillaDesdeCodigo() {
        if (!codigoBarrasInput || !plantillaBoxEl) return;
        const code = obtenerCodigoBarrasActual();
        if (code === '') {
            desbloquearFichaCatalogo();
            ocultarPlantillaCodigo();
            return;
        }
        if (plantillaDismissedParaCodigo === code) {
            if (identificadorCatalogoExistente === code) {
                bloquearFichaCatalogoExistente();
            }
            return;
        }
        try {
            const res = await fetch(
                urlVerificarCodigo + '?codigo=' + encodeURIComponent(code) + '&tipo=codigo_barras',
                { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' }
            );
            const data = await res.json();
            if (!data.existe) {
                desbloquearFichaCatalogo();
                ocultarPlantillaCodigo();
                return;
            }
            if (data.producto && data.producto.tipo !== 'tangible') {
                desbloquearFichaCatalogo();
                mostrarPlantillaTipoIncorrecto();
                return;
            }
            mostrarPlantillaOk(data);
        } catch (e) {
            desbloquearFichaCatalogo();
            ocultarPlantillaCodigo();
        }
    }

    function aplicarPlantillaDesdeCodigo() {
        if (!plantillaPayload || !plantillaPayload.producto) return;
        const p = plantillaPayload.producto;
        const incluirComercial = plantillaChkComercial && plantillaChkComercial.checked;
        const formRoot = document.getElementById('form-bien-municipal');
        if (!formRoot) return;

        aplicarFichaCatalogoProducto(p);

        if (incluirComercial) {
            const loteIdPlantilla = p.lote_id;
            const loteSelPlantilla = document.getElementById('lote_recepcion_select');
            if (loteSelPlantilla && loteIdPlantilla) {
                const optL = loteSelPlantilla.querySelector('option[value="' + String(loteIdPlantilla) + '"]');
                if (optL) {
                    loteSelPlantilla.value = String(loteIdPlantilla);
                    if (window.jQuery && window.jQuery(loteSelPlantilla).data('select2')) {
                        window.jQuery(loteSelPlantilla).val(String(loteIdPlantilla)).trigger('change');
                    } else {
                        loteSelPlantilla.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                    actualizarResumenLoteSeleccionado();
                }
            }
            if (p.fecha_adquisicion) setValEnFormulario(formRoot, 'fecha_adquisicion', p.fecha_adquisicion);
            if (p.fecha_vencimiento) setValEnFormulario(formRoot, 'fecha_vencimiento', p.fecha_vencimiento);
            if (p.precio_unitario != null) {
                setValEnFormulario(formRoot, 'precio_unitario', String(p.precio_unitario));
                actualizarPrecioTotalIngreso();
            }
            const fa = formRoot.querySelector('[name="fecha_adquisicion"]');
            if (fa) fa.dispatchEvent(new Event('change', { bubbles: true }));
        }

        renderSeriesLoteInputs();

        plantillaDismissedParaCodigo = codigoBarrasInput.value.trim();
        ocultarPlantillaCodigo();
    }

    if (codigoBarrasInput) {
        const dispararConsultaPlantilla = function () {
            const v = obtenerCodigoBarrasActual();
            if (plantillaDismissedParaCodigo && plantillaDismissedParaCodigo !== v) {
                plantillaDismissedParaCodigo = null;
            }
            clearTimeout(plantillaDebounce);
            plantillaDebounce = setTimeout(consultarPlantillaDesdeCodigo, 480);
        };

        codigoBarrasInput.addEventListener('change', dispararConsultaPlantilla);

        if (window.jQuery) {
            window.jQuery(codigoBarrasInput).on('select2:clear', function () {
                desbloquearFichaCatalogo();
                dispararConsultaPlantilla();
            });
            window.jQuery(codigoBarrasInput).on('select2:select', function (e) {
                const data = e.params && e.params.data ? e.params.data : {};
                if (data.newTag) {
                    desbloquearFichaCatalogo();
                }
                if (data.nombre && !data.newTag) {
                    const formRoot = document.getElementById('form-bien-municipal');
                    if (formRoot) {
                        setValEnFormulario(formRoot, 'nombre', data.nombre);
                    }
                }
                clearTimeout(plantillaDebounce);
                consultarPlantillaDesdeCodigo();
            });
        }

        if (obtenerCodigoBarrasActual()) {
            consultarPlantillaDesdeCodigo();
        }
    }

    if (plantillaBtnOmitir) {
        plantillaBtnOmitir.addEventListener('click', function () {
            if (codigoBarrasInput) plantillaDismissedParaCodigo = codigoBarrasInput.value.trim();
            ocultarPlantillaCodigo();
        });
    }
    if (plantillaBtnAplicarEl) {
        plantillaBtnAplicarEl.addEventListener('click', function () {
            if (esPatrimonioActivo()) {
                ocultarPlantillaCodigo();
                return;
            }
            aplicarPlantillaDesdeCodigo();
        });
    }
});
</script>
@endpush
