<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
(function () {
    if (!window.jQuery) {
        return;
    }

    const $oficina = jQuery('#oficina_id');
    const $departamento = jQuery('#departamento_id');

    if (!$oficina.length) {
        return;
    }

    function deptoSeleccionado() {
        return String($departamento.val() || '');
    }

    function matcherOficina(params, data) {
        if (typeof data.id === 'undefined') {
            return null;
        }

        // "Sin asignar"
        if (data.id === '' || data.id === null) {
            return data;
        }

        const deptoId = deptoSeleccionado();
        const optDepto = String(jQuery(data.element).data('departamento-id') || '');

        if (deptoId !== '' && optDepto !== deptoId) {
            return null;
        }

        const term = jQuery.trim(params.term || '').toLowerCase();
        if (term === '') {
            return data;
        }

        const text = String(data.text || '').toLowerCase();

        return text.indexOf(term) > -1 ? data : null;
    }

    function sincronizarSeleccionConDepartamento() {
        const deptoId = deptoSeleccionado();
        const seleccionActual = String($oficina.val() || '');

        if (seleccionActual === '' || deptoId === '') {
            return;
        }

        const $sel = $oficina.find('option[value="' + seleccionActual + '"]');
        const optDepto = String($sel.data('departamento-id') || '');

        if (optDepto !== deptoId) {
            $oficina.val(null).trigger('change');
        }
    }

    $oficina.select2({
        width: '100%',
        placeholder: 'Buscar oficina por nombre…',
        allowClear: true,
        matcher: matcherOficina,
        language: {
            noResults: function () { return 'No se encontró la oficina'; },
            searching: function () { return 'Buscando…'; },
        },
    });

    if ($departamento.length) {
        $departamento.on('change', function () {
            sincronizarSeleccionConDepartamento();
            $oficina.select2('close');
            $oficina.trigger('change.select2');
        });
    }
})();
</script>
