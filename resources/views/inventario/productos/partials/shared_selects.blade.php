@php
    $mostrarFungible = $mostrarFungible ?? false;
    $mostrarHechizo = $mostrarHechizo ?? true;
    $mostrarOrdenCompra = $mostrarOrdenCompra ?? true;
    $mostrarModalidadAlta = $mostrarModalidadAlta ?? false;
    $presetAlta = $preset ?? 'recepcion';
@endphp

<div class="space-y-3 w-full min-w-0">
<div class="grid w-full min-w-0 grid-cols-1 md:grid-cols-2 {{ $mostrarFungible ? ($mostrarOrdenCompra ? 'lg:grid-cols-3' : 'lg:grid-cols-2') : ($mostrarOrdenCompra ? 'lg:grid-cols-3' : 'lg:grid-cols-2') }} gap-3">
    @if($mostrarFungible)
        <div>
            <label class="form-label" for="es_fungible">Clasificación de uso</label>
            <select id="es_fungible" name="es_fungible" class="form-select">
                <option value="0" {{ old('es_fungible', '0') === '0' ? 'selected' : '' }}>No fungible (inventariable)</option>
                <option value="1" {{ old('es_fungible') === '1' ? 'selected' : '' }}>Fungible (consumo)</option>
            </select>
            <p class="form-help mt-1">Fungibles: consumibles (lápices, papel, etc.). Sin fecha de vencimiento patrimonial ni decreto de baja.</p>
        </div>
    @endif

    <div>
        <label class="form-label" for="categoria_id">Categoría</label>
        <div class="flex items-center gap-2">
            <select id="categoria_id" name="categoria_id" class="form-select flex-1">
                <option value="">Seleccionar categoría</option>
                @foreach($categorias as $categoria)
                    <option
                        value="{{ $categoria->id }}"
                        data-vida-util-meses="{{ $categoria->vida_util_meses ?? '' }}"
                        data-es-inventariable="{{ $categoria->es_inventariable ? '1' : '0' }}"
                        @selected(old('categoria_id') == $categoria->id)
                    >{{ $categoria->es_inventariable ? $categoria->nombre : $categoria->nombre.' (No inventariable)' }}</option>
                @endforeach
            </select>
            <button type="button" onclick="openCategoriaModal()" class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-slate-900 text-white hover:bg-slate-700 transition-colors" title="Crear nueva categoría">
                <i class="fas fa-plus"></i>
            </button>
        </div>
        <div id="categoria-no-inventariable-alert" class="mt-2 hidden rounded-lg border border-amber-300 bg-amber-50 px-3 py-2 text-xs text-amber-900">
            <strong>Categoría de consumo (no patrimonial).</strong>
            Solo puede usarse si el bien está marcado como <strong>fungible</strong> arriba.
        </div>
    </div>
    @if($mostrarOrdenCompra)
    <div class="{{ $mostrarFungible ? 'lg:col-span-1' : 'lg:col-span-2' }}">
        <label class="form-label" for="orden_compra_id">Orden de compra (opcional)</label>
        <div class="relative">
            <select id="orden_compra_id" name="orden_compra_id" class="form-select select2-orden-compra" data-placeholder="Buscar número, proveedor o financiamiento">
                <option value=""></option>
                @foreach($ordenes_compra as $orden)
                    @php
                        $fechaOrden = $orden->fecha_orden ? \Carbon\Carbon::parse($orden->fecha_orden)->format('d/m/Y') : 'Sin fecha';
                        $fechaOrdenIso = $orden->fecha_orden ? \Carbon\Carbon::parse($orden->fecha_orden)->format('Y-m-d') : '';
                        $proveedor = optional($orden->proveedor)->razon_social ?? 'Proveedor desconocido';
                    @endphp
                    <option value="{{ $orden->id }}"
                            data-numero="{{ $orden->numero_orden }}"
                            data-proveedor="{{ $proveedor }}"
                            data-fecha="{{ $fechaOrden }}"
                            data-fecha-iso="{{ $fechaOrdenIso }}"
                            data-financiamiento="{{ $orden->fuente_financiamiento ?? 'Sin financiamiento registrado' }}"
                            @selected((string) old('orden_compra_id', request('orden_compra_id')) === (string) $orden->id)>
                        {{ $orden->numero_orden }} - {{ $proveedor }} ({{ $fechaOrden }})
                    </option>
                @endforeach
            </select>
            <button type="button" id="orden_compra_clear" class="hidden absolute inset-y-0 right-3 items-center text-slate-400 hover:text-slate-600" title="Limpiar selección">
                <i class="fas fa-times-circle"></i>
            </button>
        </div>
        <p class="form-help mt-2">Escribe para filtrar por número, proveedor, fecha o fuente de financiamiento.</p>
    </div>
    @endif
</div>

@if($mostrarHechizo || $mostrarModalidadAlta)
    <div @class([
        'grid w-full min-w-0 gap-3 items-start',
        'grid-cols-1 lg:grid-cols-2' => $mostrarHechizo && $mostrarModalidadAlta,
    ])>
        @if($mostrarHechizo)
            <div class="rounded-xl border border-violet-200 bg-violet-50/60 px-4 py-3">
                <label class="flex cursor-pointer items-start gap-3">
                    <input
                        type="checkbox"
                        name="es_hechizo"
                        value="1"
                        class="mt-1 h-4 w-4 rounded border-slate-300 text-violet-600 focus:ring-violet-500"
                        @checked(old('es_hechizo') == '1' || old('es_hechizo') === true)
                    >
                    <span class="min-w-0">
                        <span class="block text-sm font-semibold text-slate-900">Bien hechizo</span>
                        <span class="mt-0.5 block text-xs leading-relaxed text-slate-600">
                            Marca esta opción si el bien fue confeccionado por taller o maestranza (municipal o externa). Según procedimiento, en la descripción puedes detallar origen y características.
                        </span>
                    </span>
                </label>
            </div>
        @endif
        @if($mostrarModalidadAlta)
            <div class="rounded-xl border border-indigo-200 bg-indigo-50/50 px-4 py-3">
                <label for="selector-tipo-alta" class="form-label">Modalidad</label>
                <select
                    id="selector-tipo-alta"
                    name="selector_tipo_alta_ui"
                    class="form-select w-full"
                    autocomplete="off"
                    title="Controla acta agrupada vs alta unitaria; no cambia el lote elegido arriba"
                >
                    <option value="recepcion" {{ $presetAlta === 'recepcion' ? 'selected' : '' }}>Acta común — varias unidades del mismo artículo (recepción agrupada)</option>
                    <option value="recepcion_individual" {{ $presetAlta === 'recepcion_individual' ? 'selected' : '' }}>Alta unitaria — un bien por envío (sin acta agrupada)</option>
                </select>
                <p class="form-help mt-2">
                    Para <strong>otro artículo distinto</strong> (otro código), guarda y vuelve a este formulario; el lote de recepción se puede conservar automáticamente.
                </p>
            </div>
        @endif
    </div>
@endif
</div>

@once
    @push('styles')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    @endpush

    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    @endpush
@endonce

@once
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (!window.jQuery || !window.$) return;

                const $ordenSelect = $('#orden_compra_id');
                if (!$ordenSelect.length) return;
                if ($ordenSelect.data('select2-initialized')) {
                    return;
                }
                $ordenSelect.data('select2-initialized', true);

                const $clearButton = $('#orden_compra_clear');

                $ordenSelect.select2({
                    placeholder: $ordenSelect.data('placeholder') || 'Buscar orden de compra',
                    width: '100%',
                    allowClear: false,
                    templateResult: formatoOrdenCompra,
                    templateSelection: formatoOrdenSeleccionada,
                    escapeMarkup: function (markup) { return markup; }
                });

                actualizarClear();
                $ordenSelect.on('change', actualizarClear);
                $clearButton.on('click', function () {
                    $ordenSelect.val(null).trigger('change');
                });

                function actualizarClear() {
                    if ($ordenSelect.val()) {
                        $clearButton.removeClass('hidden').addClass('flex');
                    } else {
                        $clearButton.addClass('hidden').removeClass('flex');
                    }
                }

                function formatoOrdenCompra (state) {
                    if (!state.id) {
                        return state.text || '';
                    }
                    const numero = $(state.element).data('numero');
                    const proveedor = $(state.element).data('proveedor');
                    const fecha = $(state.element).data('fecha');
                    const financiamiento = $(state.element).data('financiamiento');

                    return `
                        <div class="flex flex-col">
                            <span class="text-sm font-semibold text-slate-900">${numero}</span>
                            <span class="text-xs text-slate-500">${proveedor}</span>
                            <span class="text-[11px] text-slate-400">${fecha} · ${financiamiento}</span>
                        </div>
                    `;
                }

                function formatoOrdenSeleccionada (state) {
                    if (!state.id) {
                        return state.text || '';
                    }
                    const numero = $(state.element).data('numero');
                    const financiamiento = $(state.element).data('financiamiento');
                    return `<span class="text-sm font-medium text-slate-700">${numero}</span><span class="text-xs text-slate-400 ml-2">${financiamiento}</span>`;
                }
            });

            document.addEventListener('DOMContentLoaded', function () {
                const categoriaSelect = document.getElementById('categoria_id');
                const alertaNoInventariable = document.getElementById('categoria-no-inventariable-alert');
                const fungibleSelect = document.getElementById('es_fungible');
                if (!categoriaSelect || !alertaNoInventariable) return;

                const forms = categoriaSelect.closest('form');

                const esFungibleSeleccionado = () => fungibleSelect && fungibleSelect.value === '1';

                const toggleAvisoCategoria = () => {
                    const option = categoriaSelect.options[categoriaSelect.selectedIndex];
                    const esInventariable = option ? option.dataset.esInventariable === '1' : true;

                    if (!option || option.value === '' || esInventariable || esFungibleSeleccionado()) {
                        alertaNoInventariable.classList.add('hidden');
                        return;
                    }

                    alertaNoInventariable.classList.remove('hidden');
                };

                toggleAvisoCategoria();
                categoriaSelect.addEventListener('change', toggleAvisoCategoria);
                if (fungibleSelect) {
                    fungibleSelect.addEventListener('change', toggleAvisoCategoria);
                }

                if (forms) {
                    forms.addEventListener('submit', function (event) {
                        const option = categoriaSelect.options[categoriaSelect.selectedIndex];
                        const esInventariable = option ? option.dataset.esInventariable === '1' : true;
                        if (!option || option.value === '' || esInventariable || esFungibleSeleccionado()) {
                            return;
                        }

                        event.preventDefault();
                        alertaNoInventariable.classList.remove('hidden');
                        alert('La categoría seleccionada es de consumo. Marque el bien como fungible o elija una categoría inventariable.');
                    });
                }
            });
        </script>
    @endpush
@endonce
