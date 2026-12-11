<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
(function () {
    const urlBuscar = @json(route('inventario.productos.buscar'));

    function renderIdentificadorResult(data) {
        if (!data.id) {
            return data.text;
        }

        const $wrap = $('<div></div>');
        const identificador = data.identificador || data.id;
        const nombre = data.nombre || '';
        $wrap.append($('<span class="select2-identificador-result__title"></span>').text(identificador + (nombre ? ' — ' + nombre : '')));

        const $meta = $('<div class="select2-identificador-result__meta"></div>');
        if (data.categoria) {
            $meta.append($('<span class="select2-identificador-badge"></span>').text(data.categoria));
        }
        if (data.cantidad_unidades) {
            $meta.append($('<span class="select2-identificador-badge"></span>').text(data.cantidad_unidades + ' uds en inventario'));
        }
        if (data.producto_id) {
            $meta.append($('<span class="select2-identificador-badge"></span>').text('ref. ID #' + data.producto_id));
        }
        if ($meta.children().length) {
            $wrap.append($meta);
        }

        return $wrap;
    }

    function initSelect2Identificador($select) {
        if (!$select.length || $select.data('select2-identificador-inited')) {
            return;
        }

        const tipoFiltro = $select.data('tipo-filtro') || '';
        const placeholder = $select.data('placeholder') || 'Buscar identificador…';

        $select.data('select2-identificador-inited', true);
        $select.select2({
            placeholder: placeholder,
            allowClear: true,
            width: '100%',
            tags: true,
            minimumInputLength: 0,
            createTag: function (params) {
                const term = $.trim(params.term);
                if (term === '') {
                    return null;
                }
                return { id: term, text: term, newTag: true };
            },
            ajax: {
                url: urlBuscar,
                dataType: 'json',
                delay: 280,
                data: function (params) {
                    return {
                        q: params.term || '',
                        agrupado: 1,
                        tipo: tipoFiltro,
                    };
                },
                processResults: function (data) {
                    return { results: data.results || [] };
                },
                cache: true,
            },
            templateResult: renderIdentificadorResult,
            templateSelection: function (data) {
                return data.identificador || data.id || data.text;
            },
            language: {
                inputTooShort: function () {
                    return 'Escribe para filtrar o abre la lista para ver identificadores';
                },
                noResults: function () {
                    return 'Sin coincidencias — puedes escribir un identificador nuevo';
                },
                searching: function () {
                    return 'Buscando…';
                },
            },
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (typeof jQuery === 'undefined') {
            return;
        }
        jQuery('.select2-identificador-producto').each(function () {
            initSelect2Identificador(jQuery(this));
        });
    });

    window.initSelect2IdentificadorProducto = initSelect2Identificador;
})();
</script>
