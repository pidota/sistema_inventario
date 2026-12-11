<script>
(function () {
    const urlBuscar = @json(route('inventario.productos.buscar'));

    function renderUnidadProductoResult(data) {
        if (!data.id) {
            return data.text;
        }

        const $wrap = $('<div></div>');
        const nombre = data.nombre || '';
        const identificador = data.identificador || '—';
        $wrap.append(
            $('<span class="select2-identificador-result__title"></span>')
                .text('#' + data.id + ' · ' + identificador + (nombre ? ' — ' + nombre : ''))
        );

        const $meta = $('<div class="select2-identificador-result__meta"></div>');
        if (data.categoria) {
            $meta.append($('<span class="select2-identificador-badge"></span>').text(data.categoria));
        }
        if (data.numero_serie) {
            $meta.append($('<span class="select2-identificador-badge"></span>').text('Serie: ' + data.numero_serie));
        }
        if (data.tipo) {
            $meta.append($('<span class="select2-identificador-badge"></span>').text(data.tipo === 'intangible' ? 'Intangible' : 'Tangible'));
        }
        if ($meta.children().length) {
            $wrap.append($meta);
        }

        return $wrap;
    }

    function initSelect2UnidadProducto($select) {
        if (!$select.length || $select.data('select2-unidad-inited')) {
            return;
        }

        const tipoFiltro = $select.data('tipo-filtro') || '';
        const placeholder = $select.data('placeholder') || 'Buscar unidad…';

        $select.data('select2-unidad-inited', true);
        $select.select2({
            placeholder: placeholder,
            allowClear: true,
            width: '100%',
            minimumInputLength: 1,
            ajax: {
                url: urlBuscar,
                dataType: 'json',
                delay: 280,
                data: function (params) {
                    return {
                        q: params.term || '',
                        unidades: 1,
                        tipo: tipoFiltro || undefined,
                    };
                },
                processResults: function (data) {
                    return { results: data.results || [] };
                },
                cache: true,
            },
            templateResult: renderUnidadProductoResult,
            templateSelection: function (data) {
                if (!data.id) {
                    return data.text;
                }
                const identificador = data.identificador || '';
                const nombre = data.nombre || '';
                if (identificador && nombre) {
                    return '#' + data.id + ' · ' + identificador + ' · ' + nombre;
                }
                return data.text || ('#' + data.id);
            },
            language: {
                inputTooShort: function () {
                    return 'Escribe al menos 1 carácter (ID, código o nombre)';
                },
                noResults: function () {
                    return 'No se encontraron unidades';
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
        jQuery('.select2-unidad-producto').each(function () {
            initSelect2UnidadProducto(jQuery(this));
        });
    });

    window.initSelect2UnidadProducto = initSelect2UnidadProducto;
})();
</script>
