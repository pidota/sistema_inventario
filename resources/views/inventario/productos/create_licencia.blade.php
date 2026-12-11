@extends('layouts.inventario')

@section('title', 'Registrar Licencia / Servicio')
@section('page-title', 'Registrar Licencia o Servicio Intangible')
@section('page-description', 'Controla vigencias, usuarios y costos de tus licencias')

@push('styles')
    @include('inventario.productos.partials.styles')
    @include('inventario.productos.partials.select2-identificador-styles')
@endpush

@section('content')
<form id="form-registro-licencia" action="{{ route('inventario.productos.store') }}" method="POST" novalidate class="space-y-5">
    @csrf
    <input type="hidden" name="tipo" value="intangible">
    <input type="hidden" name="tipo_producto" value="individual">
    <input type="hidden" name="cantidad_agregada" value="1">
    <input type="hidden" name="unidad_medida" value="licencia">
    <input type="hidden" name="es_fungible" value="0">

    @include('inventario.productos.partials.shared_head', ['title' => 'Registrar licencia o servicio intangible'])
    @include('inventario.productos.partials.category_modal')

    <section class="form-section">
        <header class="form-section-header">
            <div class="form-section-title">
                <span class="form-section-icon bg-blue-500/10 text-blue-600"><i class="fas fa-cloud"></i></span>
                <div>
                    <h2>Datos principales de la licencia</h2>
                    <p>Número identificador, tipo de licencia y nombre comercial.</p>
                </div>
            </div>
        </header>
        <div class="form-section-body !flex !flex-col gap-3">
            <div class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-4">
                @include('inventario.productos.partials.select2-identificador-field', [
                    'name' => 'nro_licencia',
                    'label' => 'Número de licencia',
                    'tipoFiltro' => 'intangible',
                    'placeholder' => 'Buscar licencia existente o escribir una nueva…',
                    'help' => 'Busca un número ya registrado para reutilizar la ficha o escribe uno nuevo. Cada ingreso genera un ID interno distinto (#1, #2…).',
                    'required' => true,
                ])
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:col-span-2">
                    <div data-role="tipo-licencia">
                        <x-ui.form-select name="tipo_licencia" label="Tipo de licencia" :options="['named_user' => 'Named user (usuario específico)', 'concurrente' => 'Concurrente', 'dispositivo' => 'Por dispositivo']" placeholder="Seleccionar tipo" required />
                    </div>
                    <div id="usuarios_concurrentes_group">
                        <x-ui.form-input name="usuarios_permitidos" type="number" label="Usuarios permitidos" min="1" max="1000" placeholder="Ej: 10" value="{{ old('usuarios_permitidos', 1) }}" help="Solo editable para licencias concurrentes" />
                    </div>
                </div>
                <x-ui.form-input name="nombre" label="Producto asociado" placeholder="Ej: Adobe Creative Cloud" required />
                <x-ui.form-input name="marca" label="Marca/Proveedor del software" placeholder="Ej: Adobe, Microsoft, Autodesk" help="Puedes personalizarla por cada registro, aunque reutilices el número de licencia." />
                <div class="md:col-span-2 xl:col-span-4">
                    <x-ui.form-textarea name="descripcion" label="Descripción del servicio" placeholder="Incluye módulos, alcance, SLA" rows="2" help="Puedes personalizarla por cada registro, aunque reutilices el número de licencia." />
                </div>
            </div>
            <div
                id="plantilla-licencia-existente"
                class="hidden w-full rounded-xl border border-indigo-200 bg-white px-4 py-3.5 text-sm text-slate-800 shadow-md ring-1 ring-indigo-100"
                role="region"
                aria-live="polite"
            >
                <div class="flex w-full max-w-full flex-col gap-4">
                    <div class="w-full max-w-full space-y-2">
                        <p class="font-semibold text-indigo-900">
                            <i class="fas fa-clone mr-1.5 text-indigo-600" aria-hidden="true"></i>
                            <span id="plantilla-licencia-titulo">Número de licencia ya registrado</span>
                        </p>
                        <p id="plantilla-licencia-detalle" class="w-full max-w-full break-words text-slate-700 leading-relaxed"></p>
                        <label class="flex w-full max-w-full cursor-pointer items-start gap-2.5 rounded-lg border border-slate-200/80 bg-slate-50/80 px-3 py-2.5 text-xs leading-snug text-slate-700 hover:bg-slate-50">
                            <input type="checkbox" id="plantilla-licencia-incluir-comercial" class="mt-0.5 h-4 w-4 shrink-0 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="min-w-0 flex-1 pt-px">Incluir también costo, orden de compra y fechas del último ingreso</span>
                        </label>
                    </div>
                    <div class="flex w-full flex-col gap-2 sm:flex-row sm:flex-wrap sm:justify-end">
                        <button type="button" id="plantilla-licencia-btn-aplicar" class="inline-flex w-full items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-1 sm:w-auto">
                            Incluir costos y fechas
                        </button>
                        <button type="button" id="plantilla-licencia-btn-omitir" class="inline-flex w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-xs font-medium text-slate-700 hover:bg-slate-50 sm:w-auto">
                            No, gracias
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="form-section">
        <header class="form-section-header">
            <div class="form-section-title">
                <span class="form-section-icon bg-amber-500/10 text-amber-600"><i class="fas fa-handshake"></i></span>
                <div>
                    <h2>Clasificación y proveedor</h2>
                    <p>Relaciona la licencia con categoría, proveedor y orden de compra.</p>
                </div>
            </div>
        </header>
        <div class="form-section-body grid-cols-1 md:grid-cols-2">
            @include('inventario.productos.partials.shared_selects', ['mostrarHechizo' => false])
        </div>
    </section>

    <section class="form-section">
        <header class="form-section-header">
            <div class="form-section-title">
                <span class="form-section-icon bg-emerald-500/10 text-emerald-600"><i class="fas fa-calendar-check"></i></span>
                <div>
                    <h2>Fechas y costos</h2>
                    <p>Controla vigencia, renovación y valor contratado.</p>
                </div>
            </div>
        </header>
        <div class="form-section-body sm:grid-cols-2 xl:grid-cols-4">
            <div>
                <x-ui.form-input name="fecha_adquisicion" type="date" label="Fecha de contratación" />
            </div>
            <div>
                <x-ui.form-input name="fecha_vencimiento_licencia" type="date" label="Fecha de vencimiento" required />
            </div>
            <x-ui.form-input name="precio_compra" type="number" label="Costo (CLP)" min="0" step="1" placeholder="0" />
            @php
                $opcionesEstadoLicencia = collect(\App\Support\ProductoEstado::opciones())
                    ->filter(fn (array $o) => $o['value'] !== 'reingresado')
                    ->mapWithKeys(fn (array $o) => [$o['value'] => $o['abbr'].' — '.$o['label']])
                    ->all();
            @endphp
            <x-ui.form-select name="estado" label="Estado" :options="$opcionesEstadoLicencia" />
        </div>
    </section>

    <section class="form-section">
        <header class="form-section-header">
            <div class="form-section-title">
                <span class="form-section-icon bg-sky-500/10 text-sky-600"><i class="fas fa-comments"></i></span>
                <div>
                    <h2>Notas internas</h2>
                    <p>Documenta responsables, claves o instrucciones de uso.</p>
                </div>
            </div>
        </header>
        <div class="form-section-body">
            <x-ui.form-textarea name="observaciones_individual" label="Observaciones" placeholder="Anota claves, responsables, renovaciones, etc." rows="2" />
        </div>
    </section>

    @include('inventario.productos.partials.shared_footer')
</form>
@endsection

@push('scripts')
    @include('inventario.productos.partials.select2-identificador-scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tipoLicenciaWrapper = document.querySelector('[data-role="tipo-licencia"]');
            const tipoLicenciaSelect = tipoLicenciaWrapper ? tipoLicenciaWrapper.querySelector('select') : null;
            const usuariosGroup = document.getElementById('usuarios_concurrentes_group');
            const usuariosInput = usuariosGroup ? usuariosGroup.querySelector('input') : null;

            if (!tipoLicenciaSelect || !usuariosGroup || !usuariosInput) return;

            function toggleUsuarios() {
                if (tipoLicenciaSelect.value === 'concurrente') {
                    usuariosInput.value = usuariosInput.value || 1;
                    usuariosInput.removeAttribute('readonly');
                } else {
                    usuariosInput.value = 1;
                    usuariosInput.setAttribute('readonly', 'readonly');
                }
            }

            tipoLicenciaSelect.addEventListener('change', toggleUsuarios);
            toggleUsuarios();

            const urlVerificarLic = @json(route('inventario.productos.verificar-existente'));
            const nroLicInput = document.getElementById('nro_licencia');
            const licBox = document.getElementById('plantilla-licencia-existente');
            const licDetalle = document.getElementById('plantilla-licencia-detalle');
            const licTitulo = document.getElementById('plantilla-licencia-titulo');
            const licChkCom = document.getElementById('plantilla-licencia-incluir-comercial');
            const licBtnApp = document.getElementById('plantilla-licencia-btn-aplicar');
            const licBtnOmi = document.getElementById('plantilla-licencia-btn-omitir');
            const licLblCom = licChkCom ? licChkCom.closest('label') : null;
            let licPayload = null;
            let licDismissed = null;
            let licDebounce = null;
            let licIdentificadorExistente = null;

            const licCamposCatalogo = [
                { name: 'nombre', tipo: 'texto' },
                { name: 'categoria_id', tipo: 'select' },
                { name: 'tipo_licencia', tipo: 'select' },
                { name: 'usuarios_permitidos', tipo: 'texto' },
            ];

            function licLiberarCamposFichaIndividual() {
                const formRoot = document.getElementById('form-registro-licencia');
                if (!formRoot) return;

                ['descripcion', 'marca'].forEach(function (nombreCampo) {
                    const el = formRoot.querySelector('[name="' + nombreCampo + '"]');
                    if (!el) return;

                    el.readOnly = false;
                    el.disabled = false;
                    el.classList.remove('bg-slate-100', 'cursor-not-allowed');
                });
            }

            function licSetBloqueoCatalogo(bloquear) {
                const formRoot = document.getElementById('form-registro-licencia');
                if (!formRoot) return;

                licCamposCatalogo.forEach(function (campo) {
                    const el = formRoot.querySelector('[name="' + campo.name + '"]');
                    if (!el) return;

                    const proxy = formRoot.querySelector('input[data-catalogo-proxy="' + campo.name + '"]');

                    if (bloquear) {
                        el.classList.add('bg-slate-100', 'cursor-not-allowed');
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
                        el.classList.remove('bg-slate-100', 'cursor-not-allowed');
                        if (campo.tipo === 'select') {
                            el.disabled = false;
                            if (proxy) proxy.remove();
                        } else {
                            el.readOnly = false;
                        }
                    }
                });

                if (typeof toggleUsuarios === 'function') {
                    toggleUsuarios();
                }

                if (bloquear) {
                    licLiberarCamposFichaIndividual();
                }
            }

            function licDesbloquearCatalogo() {
                licIdentificadorExistente = null;
                licSetBloqueoCatalogo(false);
            }

            function licOcultar() {
                if (licBox) licBox.classList.add('hidden');
                licPayload = null;
            }

            function licResetChrome() {
                if (licTitulo) licTitulo.textContent = 'Número de licencia ya registrado';
                if (licBtnApp) licBtnApp.classList.remove('hidden');
                if (licLblCom) licLblCom.classList.remove('hidden');
                if (licChkCom) licChkCom.checked = false;
            }

            function licMostrarTipoIncorrecto() {
                if (!licBox || !licDetalle || !licTitulo) return;
                licResetChrome();
                licTitulo.textContent = 'Identificador usado en un bien tangible';
                licDetalle.textContent = 'Este número aparece en un producto tangible (código de barras). Revisa el identificador o registra el bien desde «Registrar bien municipal».';
                if (licBtnApp) licBtnApp.classList.add('hidden');
                if (licLblCom) licLblCom.classList.add('hidden');
                licPayload = null;
                licBox.classList.remove('hidden');
            }

            function licAplicarFichaCatalogo(p) {
                const formRoot = document.getElementById('form-registro-licencia');
                if (!formRoot || !p) return;

                const setV = function (name, value) {
                    if (value === undefined || value === null) return;
                    const el = formRoot.querySelector('[name="' + name + '"]');
                    if (!el) return;
                    el.value = value;
                };

                setV('nombre', p.nombre || '');
                setV('descripcion', p.descripcion || '');
                setV('marca', p.marca || '');
                if (p.categoria_id) {
                    setV('categoria_id', String(p.categoria_id));
                    const cat = document.getElementById('categoria_id');
                    if (cat) cat.dispatchEvent(new Event('change', { bubbles: true }));
                }
                if (p.tipo_licencia) {
                    setV('tipo_licencia', p.tipo_licencia);
                    tipoLicenciaSelect.dispatchEvent(new Event('change', { bubbles: true }));
                    toggleUsuarios();
                }
                if (p.usuarios_permitidos != null && tipoLicenciaSelect.value === 'concurrente') {
                    setV('usuarios_permitidos', String(p.usuarios_permitidos));
                }
            }

            function licMostrarOk(data) {
                if (!licBox || !licDetalle) return;
                licResetChrome();
                const p = data.producto;
                const n = p.total_unidades ?? 1;
                licAplicarFichaCatalogo(p);
                licIdentificadorExistente = (window.jQuery && window.jQuery(nroLicInput).data('select2'))
                    ? String(window.jQuery(nroLicInput).val() || '').trim()
                    : String(nroLicInput.value || '').trim();
                licSetBloqueoCatalogo(true);
                licDetalle.textContent =
                    'Hay ' + n + ' registro(s) con este número. Se copiaron los datos del ingreso ID #' + p.id +
                    '. Nombre, categoría y tipo de licencia quedaron bloqueados para mantener el catálogo unificado. La descripción y la marca sí puedes ajustarlas para este registro. Puedes incluir costos y fechas con el botón inferior.';
                licPayload = data;
                licBox.classList.remove('hidden');
            }

            async function licConsultar() {
                if (!nroLicInput || !licBox) return;
                const code = (window.jQuery && window.jQuery(nroLicInput).data('select2'))
                    ? String(window.jQuery(nroLicInput).val() || '').trim()
                    : String(nroLicInput.value || '').trim();
                if (code === '') {
                    licDesbloquearCatalogo();
                    licOcultar();
                    return;
                }
                if (licDismissed === code) {
                    if (licIdentificadorExistente === code) {
                        licSetBloqueoCatalogo(true);
                    }
                    return;
                }
                try {
                    const res = await fetch(
                        urlVerificarLic + '?codigo=' + encodeURIComponent(code) + '&tipo=nro_licencia',
                        { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' }
                    );
                    const data = await res.json();
                    if (!data.existe) {
                        licDesbloquearCatalogo();
                        licOcultar();
                        return;
                    }
                    if (data.producto && data.producto.tipo !== 'intangible') {
                        licDesbloquearCatalogo();
                        licMostrarTipoIncorrecto();
                        return;
                    }
                    licMostrarOk(data);
                } catch (e) {
                    licDesbloquearCatalogo();
                    licOcultar();
                }
            }

            function licAplicar() {
                if (!licPayload || !licPayload.producto) return;
                const p = licPayload.producto;
                const com = licChkCom && licChkCom.checked;

                licAplicarFichaCatalogo(p);

                if (com) {
                    const formRoot = document.getElementById('form-registro-licencia');
                    const setV = function (name, value) {
                        if (!formRoot || value === undefined || value === null) return;
                        const el = formRoot.querySelector('[name="' + name + '"]');
                        if (!el) return;
                        el.value = value;
                    };

                    const ordenId = p.orden_compra_id;
                    const ordenSel = document.getElementById('orden_compra_id');
                    if (ordenSel && ordenId) {
                        const opt = ordenSel.querySelector('option[value="' + String(ordenId) + '"]');
                        if (opt) {
                            ordenSel.value = String(ordenId);
                            if (window.jQuery && window.jQuery(ordenSel).data('select2')) {
                                window.jQuery(ordenSel).val(String(ordenId)).trigger('change');
                            } else {
                                ordenSel.dispatchEvent(new Event('change', { bubbles: true }));
                            }
                        }
                    }
                    if (p.precio_compra != null) setV('precio_compra', String(p.precio_compra));
                    if (p.fecha_adquisicion) setV('fecha_adquisicion', p.fecha_adquisicion);
                    if (p.fecha_vencimiento_licencia) setV('fecha_vencimiento_licencia', p.fecha_vencimiento_licencia);
                }

                licDismissed = nroLicInput.value.trim();
                licOcultar();
            }

            if (nroLicInput) {
                const obtenerNroLicenciaActual = function () {
                    if (window.jQuery && window.jQuery(nroLicInput).data('select2')) {
                        return String(window.jQuery(nroLicInput).val() || '').trim();
                    }
                    return String(nroLicInput.value || '').trim();
                };

                const dispararConsultaLic = function () {
                    const v = obtenerNroLicenciaActual();
                    if (licDismissed && licDismissed !== v) licDismissed = null;
                    clearTimeout(licDebounce);
                    licDebounce = setTimeout(licConsultar, 480);
                };

                nroLicInput.addEventListener('change', dispararConsultaLic);

                if (window.jQuery) {
                    window.jQuery(nroLicInput).on('select2:clear', function () {
                        licDesbloquearCatalogo();
                        dispararConsultaLic();
                    });
                    window.jQuery(nroLicInput).on('select2:select', function (e) {
                        const data = e.params && e.params.data ? e.params.data : {};
                        if (data.newTag) {
                            licDesbloquearCatalogo();
                        }
                        clearTimeout(licDebounce);
                        licConsultar();
                    });
                }

                if (obtenerNroLicenciaActual()) {
                    licConsultar();
                }
            }
            if (licBtnOmi) licBtnOmi.addEventListener('click', function () {
                if (nroLicInput) licDismissed = nroLicInput.value.trim();
                licOcultar();
            });
            if (licBtnApp) licBtnApp.addEventListener('click', licAplicar);
        });
    </script>
@endpush
