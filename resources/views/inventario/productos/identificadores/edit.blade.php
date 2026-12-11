@extends('layouts.inventario')

@push('styles')
    @include('inventario.productos.partials.styles')
    @include('inventario.productos.partials.select2-identificador-styles')
@endpush

@section('title', 'Editar identificador')
@section('page-title', 'Editar ficha de catálogo')
@section('page-description', $identificador)

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <a href="{{ route('inventario.productos.identificadores.index') }}"
           class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
            <i class="fas fa-arrow-left text-xs"></i>
            Volver a identificadores
        </a>
        <a href="{{ route('inventario.productos.show-individual', $referencia) }}"
           class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
            <i class="fas fa-eye text-xs"></i>
            Ver unidad ref. #{{ $referencia->id }}
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
            {{ session('error') }}
        </div>
    @endif

    <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50/90 px-4 py-3 text-sm text-amber-950">
        <p class="font-semibold">Referencia de catálogo · ID #{{ $referencia->id }}</p>
        <p class="mt-1 leading-relaxed">
            Este formulario edita la <strong>ficha del identificador</strong> usada como plantilla al crear nuevas unidades.
            Si cambias el <strong>tipo</strong> o el <strong>código/licencia</strong>, las <strong>{{ $unidades }}</strong> unidad(es) del grupo se actualizan con el nuevo identificador.
            El nombre de catálogo, marca y descripción de referencia no se copian a unidades ya creadas; cada unidad conserva su marca y descripción propias.
        </p>
    </div>

    <form action="{{ route('inventario.productos.identificadores.update') }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')
        <input type="hidden" name="tipo_original" value="{{ $tipo }}">
        <input type="hidden" name="identificador_original" value="{{ $identificador }}">

        <section class="form-section">
            <header class="form-section-header">
                <div class="form-section-title">
                    <span class="form-section-icon bg-violet-500/10 text-violet-600"><i class="fas fa-barcode"></i></span>
                    <div>
                        <h2>Identificador</h2>
                        <p class="text-xs font-normal text-slate-500 mt-0.5">Agrupa las unidades en catálogo. Al guardar, aplica a todas las unidades del grupo.</p>
                    </div>
                </div>
            </header>
            <div class="form-section-body grid-cols-1 md:grid-cols-2">
                <div>
                    <label for="tipo" class="form-label">Tipo</label>
                    <select name="tipo" id="tipo" class="form-select" required>
                        <option value="tangible" @selected(old('tipo', $tipo) === 'tangible')>Tangible (código de barras)</option>
                        <option value="intangible" @selected(old('tipo', $tipo) === 'intangible')>Intangible (licencia)</option>
                    </select>
                    @error('tipo') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div id="identificador-field-wrap">
                    @include('inventario.productos.partials.select2-identificador-field', [
                        'name' => 'identificador',
                        'label' => old('tipo', $tipo) === 'intangible' ? 'Número de licencia' : 'Código de barras',
                        'tipoFiltro' => old('tipo', $tipo),
                        'value' => old('identificador', $identificador),
                        'placeholder' => old('tipo', $tipo) === 'intangible'
                            ? 'Buscar licencia existente o escribir una nueva…'
                            : 'Buscar código existente o escribir uno nuevo…',
                        'help' => 'Debe ser único para ese tipo. No puede coincidir con otro grupo de catálogo distinto.',
                        'required' => true,
                    ])
                </div>
            </div>
        </section>

        <section class="form-section">
            <header class="form-section-header">
                <div class="form-section-title">
                    <span class="form-section-icon bg-blue-500/10 text-blue-600"><i class="fas fa-cube"></i></span>
                    <div>
                        <h2>Ficha de catálogo</h2>
                        <p class="text-xs font-normal text-slate-500 mt-0.5">Nombre genérico y clasificación del artículo.</p>
                    </div>
                </div>
            </header>
            <div class="form-section-body grid-cols-1 md:grid-cols-2">
                <x-ui.form-input name="nombre" label="Nombre del artículo" :value="old('nombre', $referencia->nombre)" required
                    help="Genérico: «Basurero», «Estante». No incluyas color aquí." />
                <x-ui.form-input name="marca" label="Marca (referencia)" :value="old('marca', $referencia->marca)"
                    help="Referencia para nuevos ingresos; cada unidad puede tener otra marca." />
                <div class="md:col-span-2">
                    <x-ui.form-textarea name="descripcion" label="Descripción de referencia" rows="3"
                        :value="old('descripcion', $referencia->descripcion)"
                        help="Texto orientativo al crear unidades. El detalle (color, estado) va en cada unidad nueva." />
                </div>
                <div>
                    <label for="categoria_id" class="form-label">Categoría</label>
                    <select name="categoria_id" id="categoria_id" class="form-select">
                        <option value="">— Sin categoría —</option>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}" @selected((string) old('categoria_id', $referencia->categoria_id) === (string) $categoria->id)>
                                {{ $categoria->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('categoria_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="unidad_medida" class="form-label">Unidad de medida</label>
                    <select name="unidad_medida" id="unidad_medida" class="form-select" required>
                        @foreach(['unidad' => 'Unidad', 'caja' => 'Caja', 'kg' => 'Kilogramo', 'litro' => 'Litro', 'metro' => 'Metro', 'par' => 'Par', 'equipo' => 'Equipo', 'pieza' => 'Pieza', 'licencia' => 'Licencia'] as $val => $label)
                            <option value="{{ $val }}" @selected(old('unidad_medida', $referencia->unidad_medida) === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('unidad_medida') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/80 px-4 py-3">
                    <input type="hidden" name="es_fungible" value="0">
                    <input type="checkbox" name="es_fungible" id="es_fungible" value="1" class="h-4 w-4 rounded border-slate-300 text-violet-600 focus:ring-violet-500"
                        @checked(old('es_fungible', $referencia->es_fungible))>
                    <label for="es_fungible" class="text-sm font-medium text-slate-800">Es fungible</label>
                </div>
                <x-ui.form-input name="stock_minimo" type="number" label="Stock mínimo (catálogo)" min="0"
                    :value="old('stock_minimo', $referencia->stock_minimo)"
                    help="Al guardar se propaga a todas las unidades de este identificador." />
            </div>
        </section>

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">
                <i class="fas fa-save"></i>
                Guardar ficha del identificador
            </button>
            <a href="{{ route('inventario.productos.identificadores.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Cancelar
            </a>
        </div>
    </form>

    <section class="form-section mt-8 border border-rose-200/80">
        <header class="form-section-header">
            <div class="form-section-title">
                <span class="form-section-icon bg-rose-500/10 text-rose-600"><i class="fas fa-object-group"></i></span>
                <div>
                    <h2>Fusionar otro catálogo en este identificador</h2>
                    <p class="text-xs font-normal text-slate-500 mt-0.5">
                        Elimina un catálogo duplicado del mismo artículo (ej. el grupo del ID 22) y deja solo las unidades de este identificador (ID {{ $referencia->id }}).
                    </p>
                </div>
            </div>
        </header>
        <div class="form-section-body grid-cols-1">
            <div class="rounded-xl border border-rose-100 bg-rose-50/60 px-4 py-3 text-sm text-rose-950 leading-relaxed">
                <p class="font-semibold">¿Cuándo usar esto?</p>
                <p class="mt-1">
                    Si cargaste el mismo artículo con <strong>dos códigos distintos</strong> por error, indica el ID de cualquier unidad del catálogo equivocado
                    (por ejemplo <strong>22</strong>). Esas unidades se <strong>eliminan</strong> porque son duplicado del mismo bien; permanecen solo las de este catálogo (referencia #{{ $referencia->id }}).
                </p>
                <p class="mt-2 text-rose-900/90">
                    Ejemplo: si aquí hay <strong>2</strong> escritorios correctos y el otro catálogo tiene <strong>4</strong> cargas erróneas, tras fusionar quedarán <strong>2</strong> (las de este identificador), no 6.
                    Si el duplicado tenía asignaciones, también se eliminan junto con esas unidades erróneas.
                </p>
            </div>

            <form id="form-fusionar-catalogo" action="{{ route('inventario.productos.identificadores.fusionar') }}" method="POST"
                  class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-end">
                @csrf
                <input type="hidden" name="tipo_destino" value="{{ $tipo }}">
                <input type="hidden" name="identificador_destino" value="{{ $identificador }}">
                <div class="flex-1 min-w-0">
                    @include('inventario.productos.partials.select2-unidad-producto-field', [
                        'name' => 'producto_origen_id',
                        'label' => 'ID de unidad del catálogo a absorber',
                        'tipoFiltro' => $tipo,
                        'value' => old('producto_origen_id'),
                        'placeholder' => 'Buscar por ID, código, nombre o serie…',
                        'help' => 'Basta con una unidad del catálogo duplicado; se eliminan todas las de ese mismo código/licencia.',
                        'required' => true,
                    ])
                </div>
                <button type="submit" class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-rose-300 bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-rose-700">
                    <i class="fas fa-object-group"></i>
                    Fusionar (eliminar duplicado)
                </button>
            </form>

            <div id="fusion-preview" class="mt-4 hidden rounded-xl border border-slate-200 bg-white p-4 text-sm shadow-sm">
                <div id="fusion-preview-loading" class="hidden text-slate-500">
                    <i class="fas fa-spinner fa-spin mr-1"></i> Buscando unidad…
                </div>
                <div id="fusion-preview-error" class="hidden rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-red-900"></div>
                <div id="fusion-preview-content" class="hidden space-y-3">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Catálogo a eliminar</p>
                            <p class="mt-1 text-base font-semibold text-slate-900" id="fusion-preview-nombre"></p>
                            <p class="text-slate-600" id="fusion-preview-meta"></p>
                        </div>
                        <span id="fusion-preview-badge" class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold"></span>
                    </div>
                    <div id="fusion-preview-advertencias" class="hidden space-y-1"></div>
                    <div>
                        <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500">
                            Unidades que se eliminarían (<span id="fusion-preview-count">0</span>)
                        </p>
                        <ul id="fusion-preview-unidades" class="divide-y divide-slate-100 rounded-lg border border-slate-200 bg-slate-50/80"></ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
@include('inventario.productos.partials.select2-identificador-scripts')
@include('inventario.productos.partials.select2-unidad-producto-scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tipoSelect = document.getElementById('tipo');
        const identificadorLabel = document.querySelector('label[for="identificador"]');
        const identificadorSelect = document.getElementById('identificador');

        const etiquetaIdentificador = (tipo) => tipo === 'intangible' ? 'Número de licencia' : 'Código de barras';
        const placeholderIdentificador = (tipo) => tipo === 'intangible'
            ? 'Buscar licencia existente o escribir una nueva…'
            : 'Buscar código existente o escribir uno nuevo…';

        const reiniciarSelect2Identificador = (tipo) => {
            if (typeof jQuery === 'undefined' || !identificadorSelect) {
                return;
            }

            const $select = jQuery(identificadorSelect);
            if ($select.data('select2')) {
                $select.select2('destroy');
            }
            $select.removeData('select2-identificador-inited');
            $select.data('tipo-filtro', tipo);
            $select.data('placeholder', placeholderIdentificador(tipo));

            if (typeof window.initSelect2IdentificadorProducto === 'function') {
                window.initSelect2IdentificadorProducto($select);
            }
        };

        if (tipoSelect && identificadorLabel) {
            const actualizarTipoIdentificador = () => {
                const tipo = tipoSelect.value;
                identificadorLabel.innerHTML = etiquetaIdentificador(tipo) + ' <span class="text-red-500 normal-case tracking-normal">*</span>';
                reiniciarSelect2Identificador(tipo);
            };
            tipoSelect.addEventListener('change', actualizarTipoIdentificador);
        }

        const previewUrl = @json(route('inventario.productos.identificadores.vista-previa-fusion'));
        const tipoDestino = @json($tipo);
        const identificadorDestino = @json($identificador);
        const inputOrigen = document.getElementById('producto_origen_id');
        const previewBox = document.getElementById('fusion-preview');
        const previewLoading = document.getElementById('fusion-preview-loading');
        const previewError = document.getElementById('fusion-preview-error');
        const previewContent = document.getElementById('fusion-preview-content');
        const previewNombre = document.getElementById('fusion-preview-nombre');
        const previewMeta = document.getElementById('fusion-preview-meta');
        const previewBadge = document.getElementById('fusion-preview-badge');
        const previewAdvertencias = document.getElementById('fusion-preview-advertencias');
        const previewCount = document.getElementById('fusion-preview-count');
        const previewUnidades = document.getElementById('fusion-preview-unidades');
        const submitFusion = document.querySelector('#form-fusionar-catalogo button[type="submit"]');
        const formFusion = document.getElementById('form-fusionar-catalogo');
        let ultimaPreviaFusion = null;

        if (!inputOrigen || !previewBox) return;

        let debounceTimer = null;
        let requestSeq = 0;

        const ocultarTodo = () => {
            previewLoading.classList.add('hidden');
            previewError.classList.add('hidden');
            previewContent.classList.add('hidden');
        };

        const estadoEtiqueta = (u) => u.estado_label || u.estado || '—';

        const estadoBadgeClases = (estado) => {
            const mapa = {
                disponible: 'bg-emerald-100 text-emerald-800',
                asignado: 'bg-amber-100 text-amber-900',
                reingresado: 'bg-cyan-100 text-cyan-900',
                dado_de_baja: 'bg-slate-200 text-slate-700',
                pendiente_decreto_alta: 'bg-sky-100 text-sky-800',
                pendiente_decreto_baja: 'bg-orange-100 text-orange-900',
                donado: 'bg-indigo-100 text-indigo-800',
                rematado: 'bg-fuchsia-100 text-fuchsia-800',
            };
            return mapa[estado] || 'bg-slate-200 text-slate-700';
        };

        const renderPreview = (data) => {
            ocultarTodo();
            previewBox.classList.remove('hidden');

            if (!data.encontrado) {
                previewError.textContent = data.mensaje || 'No se encontró la unidad.';
                previewError.classList.remove('hidden');
                if (submitFusion) submitFusion.disabled = true;
                return;
            }

            if (!data.catalogo) {
                previewError.textContent = data.mensaje || 'No se pudo obtener el catálogo de la unidad.';
                previewError.classList.remove('hidden');
                if (submitFusion) submitFusion.disabled = true;
                return;
            }

            const cat = data.catalogo;
            const unidad = data.producto;

            previewContent.classList.remove('hidden');
            previewNombre.textContent = cat.nombre_referencia || unidad.nombre || '—';
            previewMeta.textContent = [
                cat.tipo_etiqueta + ': ' + cat.identificador,
                cat.categoria ? 'Categoría: ' + cat.categoria : null,
                cat.marca_referencia ? 'Marca ref.: ' + cat.marca_referencia : null,
                'Referencia #' + (cat.producto_referencia_id || unidad.id),
            ].filter(Boolean).join(' · ');

            previewCount.textContent = String(cat.unidades);
            previewUnidades.innerHTML = (cat.unidades_detalle || []).map((u) => {
                const serie = u.numero_serie ? ' · Serie ' + u.numero_serie : '';
                const marca = u.marca ? ' · ' + u.marca : '';
                const oficina = u.oficina_asignacion ? ' · Oficina: ' + u.oficina_asignacion : '';
                const resaltado = Number(u.id) === Number(unidad.id) ? ' ring-2 ring-violet-300 bg-violet-50/80' : '';
                const badge = estadoBadgeClases(u.estado);
                return '<li class="px-3 py-2' + resaltado + '"><span class="font-mono text-xs text-slate-500">#' + u.id + '</span> '
                    + '<span class="font-medium text-slate-900">' + (u.nombre || '—') + '</span>'
                    + '<span class="text-slate-600">' + marca + serie + oficina + '</span>'
                    + ' <span class="ml-1 rounded px-1.5 py-0.5 text-[10px] font-semibold uppercase ' + badge + '">' + estadoEtiqueta(u) + '</span></li>';
            }).join('');

            previewAdvertencias.innerHTML = '';
            previewAdvertencias.classList.add('hidden');
            if ((data.advertencias || []).length > 0) {
                previewAdvertencias.classList.remove('hidden');
                data.advertencias.forEach((msg) => {
                    const p = document.createElement('p');
                    p.className = 'rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-amber-950';
                    p.textContent = msg;
                    previewAdvertencias.appendChild(p);
                });
            }

            if (data.puede_fusionar) {
                if (data.tiene_asignaciones_activas) {
                    previewBadge.textContent = 'Listo: se quitarán asignaciones del duplicado';
                    previewBadge.className = 'inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-900';
                } else {
                    previewBadge.textContent = 'Listo para fusionar';
                    previewBadge.className = 'inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-800';
                }
                if (submitFusion) submitFusion.disabled = false;
            } else {
                previewBadge.textContent = 'No se puede fusionar';
                previewBadge.className = 'inline-flex rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-800';
                if (submitFusion) submitFusion.disabled = true;
            }
        };

        const obtenerValorOrigen = () => String(inputOrigen.value || '').trim();

        const buscarVistaPrevia = () => {
            const valor = obtenerValorOrigen();
            clearTimeout(debounceTimer);

            if (valor === '' || Number(valor) < 1) {
                previewBox.classList.add('hidden');
                ocultarTodo();
                if (submitFusion) submitFusion.disabled = false;
                return;
            }

            debounceTimer = setTimeout(async () => {
                const seq = ++requestSeq;
                previewBox.classList.remove('hidden');
                ocultarTodo();
                previewLoading.classList.remove('hidden');

                try {
                    const url = new URL(previewUrl, window.location.origin);
                    url.searchParams.set('producto_id', valor);
                    url.searchParams.set('tipo_destino', tipoDestino);
                    url.searchParams.set('identificador_destino', identificadorDestino);

                    const response = await fetch(url.toString(), {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    });

                    if (seq !== requestSeq) return;

                    const data = await response.json();
                    renderPreview(data);
            ultimaPreviaFusion = data;
                } catch (e) {
                    if (seq !== requestSeq) return;
                    ocultarTodo();
                    previewError.textContent = 'No se pudo cargar la vista previa.';
                    previewError.classList.remove('hidden');
                    if (submitFusion) submitFusion.disabled = true;
                }
            }, 350);
        };

        if (typeof jQuery !== 'undefined') {
            jQuery(inputOrigen).on('select2:select select2:clear change', buscarVistaPrevia);
        } else {
            inputOrigen.addEventListener('change', buscarVistaPrevia);
        }

        if (obtenerValorOrigen() !== '') {
            buscarVistaPrevia();
        }

        if (formFusion) {
            formFusion.addEventListener('submit', (event) => {
                let mensaje = '¿Eliminar todas las unidades del catálogo duplicado y conservar solo las de este identificador? Esta acción no se puede deshacer.';
                if (ultimaPreviaFusion?.tiene_asignaciones_activas) {
                    mensaje = '¿Fusionar? Se eliminarán las unidades duplicadas y sus asignaciones en oficinas. Las unidades de este catálogo no cambian.';
                }
                if (!confirm(mensaje)) {
                    event.preventDefault();
                }
            });
        }
    });
</script>
@endpush
