@include('components.producto-imagen-lightbox-viewer')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--single {
        min-height: 52px !important;
        border-radius: 0.75rem !important;
        border: 1px solid #e2e8f0 !important;
        display: flex !important;
        align-items: center !important;
        padding: 0.35rem 0.75rem !important;
        background-color: #fff !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #0f172a !important;
        font-size: 0.875rem !important;
        line-height: 1.35 !important;
        padding: 0 !important;
        width: 100%;
    }
    .select2-traspaso-selection {
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 0.5rem;
        padding-right: 1.25rem;
    }
    .select2-traspaso-selection__body {
        display: flex;
        flex-direction: column;
        gap: 0.15rem;
        min-width: 0;
    }
    .select2-traspaso-selection__title {
        font-weight: 600;
        font-size: 0.8125rem;
        color: #0f172a;
    }
    .select2-traspaso-selection__meta {
        font-size: 0.7rem;
        color: #64748b;
        white-space: normal;
    }
    .select2-traspaso-badge--id {
        background: #0f172a;
        color: #fff;
        border-color: #0f172a;
    }
    .select2-results__option--highlighted .select2-traspaso-badge--id {
        background: rgba(255, 255, 255, 0.22);
        color: #fff;
        border-color: rgba(255, 255, 255, 0.35);
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100% !important;
        right: 0.65rem !important;
    }
    .select2-container--default.select2-container--focus .select2-selection--single,
    .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #94a3b8 !important;
        box-shadow: 0 0 0 2px rgba(148, 163, 184, 0.35) !important;
    }
    .select2-dropdown {
        border-radius: 0.75rem !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 20px 40px -24px rgba(15, 23, 42, 0.35) !important;
        overflow: hidden;
        z-index: 80 !important;
    }
    .select2-search--dropdown .select2-search__field {
        border-radius: 0.5rem !important;
        border: 1px solid #e2e8f0 !important;
        font-size: 0.875rem !important;
        padding: 0.4rem 0.55rem !important;
    }
    .select2-results__option {
        padding: 0.5rem 0.75rem !important;
        font-size: 0.8125rem !important;
    }
    .select2-results__option--highlighted {
        background-color: #0f172a !important;
        color: #fff !important;
    }
    .select2-traspaso-result {
        display: flex;
        flex-direction: row;
        align-items: flex-start;
        gap: 0.55rem;
    }
    .select2-traspaso-result__body {
        display: flex;
        flex-direction: column;
        gap: 0.2rem;
        min-width: 0;
        flex: 1;
    }
    .select2-traspaso-result__title {
        font-weight: 600;
        color: inherit;
    }
    .select2-traspaso-result__meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.35rem;
    }
    .select2-traspaso-thumb {
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 0.5rem;
        object-fit: cover;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        flex-shrink: 0;
    }
    .select2-traspaso-thumb-btn {
        position: relative;
        padding: 0;
        margin: 0;
        border: 0;
        background: transparent;
        cursor: zoom-in;
        flex-shrink: 0;
        border-radius: 0.5rem;
        overflow: hidden;
        line-height: 0;
    }
    .select2-traspaso-thumb-btn:focus {
        outline: none;
        box-shadow: 0 0 0 2px rgba(15, 23, 42, 0.35);
    }
    .select2-traspaso-thumb-btn:hover .select2-traspaso-thumb {
        filter: brightness(0.92);
    }
    .select2-traspaso-thumb--empty {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #94a3b8;
        font-size: 0.7rem;
        border-style: dashed;
    }
    .select2-results__option--highlighted .select2-traspaso-thumb {
        border-color: rgba(255, 255, 255, 0.35);
    }
    .select2-traspaso-selection .select2-traspaso-thumb {
        width: 2rem;
        height: 2rem;
    }
    .select2-traspaso-badge {
        display: inline-flex;
        align-items: center;
        border-radius: 9999px;
        padding: 0.1rem 0.45rem;
        font-size: 0.65rem;
        font-weight: 600;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
    }
    .select2-results__option--highlighted .select2-traspaso-badge {
        background: rgba(255, 255, 255, 0.15);
        color: #f8fafc;
        border-color: rgba(255, 255, 255, 0.25);
    }
    #filtro_oficina_origen_traspaso + .select2-container {
        width: 100% !important;
    }
    #producto-imagen-lightbox {
        z-index: 120 !important;
    }
</style>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
(function () {
    const langEs = {
        noResults: function () { return 'Sin coincidencias'; },
        searching: function () { return 'Buscando…'; },
        inputTooShort: function () { return 'Escribe para buscar'; },
    };

    function normalizarTexto(texto) {
        return String(texto || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '');
    }

    function matcherConDataSearch(params, data) {
        if ($.trim(params.term) === '') {
            return data;
        }

        // Conserva grupos (optgroup) si algún hijo coincide.
        if (typeof data.children !== 'undefined') {
            const match = $.extend(true, {}, data);
            match.children = [];
            for (let i = 0; i < data.children.length; i++) {
                const child = matcherConDataSearch(params, data.children[i]);
                if (child !== null) {
                    match.children.push(child);
                }
            }
            return match.children.length > 0 ? match : null;
        }

        if (data.element === undefined || data.element === null) {
            return null;
        }

        const term = normalizarTexto(params.term);
        const tokens = term.split(/\s+/).filter(Boolean);
        const texto = normalizarTexto(
            $(data.element).attr('data-search') || data.text || ''
        );

        return tokens.every(function (token) {
            return texto.indexOf(token) > -1;
        }) ? data : null;
    }

    function attrOpcion($option, nombre) {
        return String($option.attr(nombre) || '').trim();
    }

    function miniaturaProducto(url, nombre) {
        if (url) {
            const $btn = $('<button type="button" class="select2-traspaso-thumb-btn" title="Ver imagen en grande"></button>')
                .attr('data-imagen-url', url)
                .attr('data-producto-nombre', nombre || 'Imagen del producto');
            $btn.append(
                $('<img class="select2-traspaso-thumb" alt="">')
                    .attr('src', url)
                    .attr('alt', 'Foto de ' + (nombre || 'producto'))
            );
            return $btn;
        }

        return $('<span class="select2-traspaso-thumb select2-traspaso-thumb--empty" aria-hidden="true"><i class="fas fa-box"></i></span>');
    }

    function plantillaAsignacion(data) {
        if (!data.id) {
            return data.text;
        }
        const $option = $(data.element);
        const nombre = attrOpcion($option, 'data-nombre') || data.text;
        const idUnidad = attrOpcion($option, 'data-id-unidad');
        const codigo = attrOpcion($option, 'data-codigo');
        const numeroSerie = attrOpcion($option, 'data-numero-serie') || 'S/N';
        const marca = attrOpcion($option, 'data-marca');
        const imagen = attrOpcion($option, 'data-imagen');
        const oficina = attrOpcion($option, 'data-oficina');
        const categoria = attrOpcion($option, 'data-categoria');

        const $wrap = $('<div class="select2-traspaso-result"></div>');
        $wrap.append(miniaturaProducto(imagen, nombre));

        const $body = $('<div class="select2-traspaso-result__body"></div>');
        $body.append($('<span class="select2-traspaso-result__title"></span>').text(nombre));

        const $meta = $('<div class="select2-traspaso-result__meta"></div>');
        if (idUnidad) {
            $meta.append($('<span class="select2-traspaso-badge select2-traspaso-badge--id"></span>').text('ID #' + idUnidad));
        }
        if (marca) {
            $meta.append($('<span class="select2-traspaso-badge"></span>').text(marca));
        }
        if (codigo) {
            $meta.append($('<span class="select2-traspaso-badge"></span>').text('Catálogo: ' + codigo));
        }
        $meta.append($('<span class="select2-traspaso-badge"></span>').text('Serie: ' + numeroSerie));
        if (oficina) {
            $meta.append($('<span class="select2-traspaso-badge"></span>').text('Oficina: ' + oficina));
        }
        if (categoria) {
            $meta.append($('<span class="select2-traspaso-badge"></span>').text(categoria));
        }
        $body.append($meta);
        $wrap.append($body);

        return $wrap;
    }

    function plantillaDestino(data) {
        if (!data.id) {
            return data.text;
        }
        const $option = $(data.element);
        const nombre = attrOpcion($option, 'data-nombre') || data.text;
        const codigo = attrOpcion($option, 'data-codigo');
        const departamento = attrOpcion($option, 'data-departamento');
        const encargado = attrOpcion($option, 'data-encargado');

        const $wrap = $('<div class="select2-traspaso-result"></div>');
        const $body = $('<div class="select2-traspaso-result__body"></div>');
        $body.append($('<span class="select2-traspaso-result__title"></span>').text(nombre));

        const $meta = $('<div class="select2-traspaso-result__meta"></div>');
        if (codigo) {
            $meta.append($('<span class="select2-traspaso-badge select2-traspaso-badge--id"></span>').text(codigo));
        }
        if (departamento) {
            $meta.append($('<span class="select2-traspaso-badge"></span>').text(departamento));
        }
        if (encargado) {
            $meta.append($('<span class="select2-traspaso-badge"></span>').text('Enc.: ' + encargado));
        }
        $body.append($meta);
        $wrap.append($body);

        return $wrap;
    }

    function seleccionAsignacion(data) {
        if (!data.id) {
            return data.text;
        }
        const $option = $(data.element);
        const nombre = attrOpcion($option, 'data-nombre') || data.text;
        const idUnidad = attrOpcion($option, 'data-id-unidad');
        const codigo = attrOpcion($option, 'data-codigo');
        const numeroSerie = attrOpcion($option, 'data-numero-serie') || 'S/N';
        const imagen = attrOpcion($option, 'data-imagen');
        const oficina = attrOpcion($option, 'data-oficina');

        const meta = [];
        if (idUnidad) {
            meta.push('ID #' + idUnidad);
        }
        if (codigo) {
            meta.push('Cat. ' + codigo);
        }
        meta.push('Serie: ' + numeroSerie);
        if (oficina) {
            meta.push(oficina);
        }

        const $wrap = $('<div class="select2-traspaso-selection"></div>');
        $wrap.append(miniaturaProducto(imagen, nombre));
        const $body = $('<div class="select2-traspaso-selection__body"></div>');
        $body.append($('<span class="select2-traspaso-selection__title"></span>').text(nombre));
        $body.append($('<span class="select2-traspaso-selection__meta"></span>').text(meta.join(' · ')));
        $wrap.append($body);
        return $wrap;
    }

    function seleccionDestino(data) {
        if (!data.id) {
            return data.text;
        }
        const $option = $(data.element);
        const nombre = attrOpcion($option, 'data-nombre') || data.text;
        const codigo = attrOpcion($option, 'data-codigo');
        const departamento = attrOpcion($option, 'data-departamento');

        const meta = [];
        if (codigo) {
            meta.push(codigo);
        }
        if (departamento) {
            meta.push(departamento);
        }

        const $wrap = $('<div class="select2-traspaso-selection"></div>');
        $wrap.append($('<span class="select2-traspaso-selection__title"></span>').text(nombre));
        if (meta.length) {
            $wrap.append($('<span class="select2-traspaso-selection__meta"></span>').text(meta.join(' · ')));
        }
        return $wrap;
    }

    function aplicarFiltroOficinaOrigen() {
        const oficinaId = String($('#filtro_oficina_origen_traspaso').val() || '');
        const $select = $('#producto_oficina_id');
        const seleccionado = String($select.val() || '');
        let visibleSeleccion = !seleccionado;

        $select.find('option').each(function () {
            const $opt = $(this);
            const valor = String($opt.val() || '');
            if (!valor) {
                return;
            }
            const coincide = !oficinaId || String($opt.attr('data-oficina-id')) === oficinaId;
            $opt.prop('disabled', !coincide);
            if (coincide && valor === seleccionado) {
                visibleSeleccion = true;
            }
        });

        if (seleccionado && !visibleSeleccion) {
            $select.val(null).trigger('change');
        } else {
            $select.trigger('change.select2');
        }

        actualizarDestinosSegunOrigen();
    }

    function actualizarDestinosSegunOrigen() {
        const $asignacion = $('#producto_oficina_id option:selected');
        const oficinaOrigenId = String($asignacion.attr('data-oficina-id') || '');
        const $destino = $('#oficina_destino_id');
        const destinoSeleccionado = String($destino.val() || '');

        $destino.find('option').each(function () {
            const $opt = $(this);
            const valor = String($opt.val() || '');
            if (!valor) {
                return;
            }
            const esMismaOficina = oficinaOrigenId && valor === oficinaOrigenId;
            $opt.prop('disabled', esMismaOficina);
        });

        if (destinoSeleccionado && oficinaOrigenId === destinoSeleccionado) {
            $destino.val(null).trigger('change');
        } else {
            $destino.trigger('change.select2');
        }
    }

    $(document).ready(function () {
        const $asignacion = $('#producto_oficina_id');
        const $destino = $('#oficina_destino_id');
        const $filtroOrigen = $('#filtro_oficina_origen_traspaso');

        if ($asignacion.length) {
            $asignacion.select2({
                placeholder: 'Buscar por nombre, ID unidad, catálogo, serie u oficina…',
                allowClear: true,
                width: '100%',
                language: langEs,
                minimumResultsForSearch: 0,
                dropdownParent: $(document.body),
                matcher: matcherConDataSearch,
                templateResult: plantillaAsignacion,
                templateSelection: seleccionAsignacion,
            });
        }

        $(document).on('mousedown', '.select2-traspaso-thumb-btn', function (e) {
            e.preventDefault();
            e.stopPropagation();
        });

        $(document).on('click', '.select2-traspaso-thumb-btn', function (e) {
            e.preventDefault();
            e.stopPropagation();

            const url = $(this).attr('data-imagen-url');
            const nombre = $(this).attr('data-producto-nombre') || 'Imagen del producto';
            if (!url) {
                return;
            }

            if ($asignacion.length) {
                $asignacion.select2('close');
            }
            if (typeof window.abrirImagenProducto === 'function') {
                window.abrirImagenProducto(url, nombre);
            }
        });

        if ($destino.length) {
            $destino.select2({
                placeholder: 'Escribe nombre, código o departamento…',
                allowClear: true,
                width: '100%',
                language: langEs,
                minimumResultsForSearch: 0,
                dropdownParent: $(document.body),
                matcher: matcherConDataSearch,
                templateResult: plantillaDestino,
                templateSelection: seleccionDestino,
            });
        }

        if ($filtroOrigen.length) {
            $filtroOrigen.select2({
                width: '100%',
                minimumResultsForSearch: 0,
                dropdownParent: $(document.body),
                language: langEs,
                placeholder: 'Filtrar por oficina origen…',
                allowClear: true,
            });
            $filtroOrigen.on('change', aplicarFiltroOficinaOrigen);
        }

        $asignacion.on('change', actualizarDestinosSegunOrigen);
        aplicarFiltroOficinaOrigen();
    });
})();
</script>
