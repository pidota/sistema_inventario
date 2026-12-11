<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
(function () {
    const urlBuscar = @json(route('inventario.reportes.folios-facturas'));
    const $select = jQuery('#folio_factura');

    if (!$select.length) {
        return;
    }

    function renderFolioFacturaResult(data) {
        if (!data.id) {
            return data.text;
        }

        const $wrap = jQuery('<div></div>');
        $wrap.append(
            jQuery('<span class="select2-folio-factura-result__title"></span>').text(data.folio || data.id)
        );

        const $meta = jQuery('<div class="select2-folio-factura-result__meta"></div>');
        if (data.numero_orden) {
            $meta.append(
                jQuery('<span class="select2-folio-factura-badge"></span>').text('OC: ' + data.numero_orden)
            );
        }
        if (data.unidades) {
            $meta.append(
                jQuery('<span class="select2-folio-factura-badge"></span>').text(data.unidades + ' unidad(es)')
            );
        }
        if (data.origen === 'factura_oc') {
            $meta.append(
                jQuery('<span class="select2-folio-factura-badge"></span>').text('Factura OC')
            );
        } else if (data.origen === 'folio_producto') {
            $meta.append(
                jQuery('<span class="select2-folio-factura-badge"></span>').text('Folio ingreso')
            );
        }
        if ($meta.children().length) {
            $wrap.append($meta);
        }

        return $wrap;
    }

    $select.select2({
        placeholder: 'Buscar folio o factura…',
        allowClear: true,
        width: '100%',
        minimumInputLength: 0,
        ajax: {
            url: urlBuscar,
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return { q: params.term || '' };
            },
            processResults: function (data) {
                return { results: data.results || [] };
            },
            cache: true,
        },
        templateResult: renderFolioFacturaResult,
        templateSelection: function (data) {
            return data.folio || data.id || data.text;
        },
        language: {
            inputTooShort: function () {
                return 'Escribe para filtrar o abre la lista';
            },
            noResults: function () {
                return 'No hay facturas o folios con ese texto';
            },
            searching: function () {
                return 'Buscando facturas…';
            },
        },
    });
})();
</script>
