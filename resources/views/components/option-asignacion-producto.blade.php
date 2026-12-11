@php
    /** @var \App\Models\ProductoOficina $a */
    $p = $a->producto;
    $nombreProducto = $p->nombre ?? 'Bien';
    $idUnidad = $p?->identificadorUnicoUnidad() ?? (string) ($a->producto_id ?? '');
    $codigoCatalogo = ($p && filled($p->codigo_barras)) ? trim((string) $p->codigo_barras) : '';
    $numeroSerie = ($p && filled($p->numero_serie)) ? trim((string) $p->numero_serie) : 'S/N';
    $tieneSerie = $numeroSerie !== 'S/N';
    $marcaVisible = $p?->marcaParaMostrar() ?? '';
    $imagenUrl = $p?->imagenUrl() ?? '';
    $oficinaNombre = $a->oficina->nombre ?? '—';
    $categoria = $p->categoria->nombre ?? '';
    $partesEtiqueta = array_filter([
        $nombreProducto,
        $marcaVisible !== '' ? $marcaVisible : null,
        'ID #'.$idUnidad,
        $codigoCatalogo !== '' ? 'Cat. '.$codigoCatalogo : null,
        'Serie: '.$numeroSerie,
        'Oficina: '.$oficinaNombre,
    ]);
    $textoBusqueda = mb_strtolower(trim(implode(' ', array_filter([
        $nombreProducto,
        $marcaVisible,
        $idUnidad,
        $codigoCatalogo,
        $tieneSerie ? $numeroSerie : '',
        $oficinaNombre,
        $categoria,
    ]))));
@endphp
<option value="{{ $a->id }}"
        @selected(old('producto_oficina_id') == $a->id)
        data-nombre="{{ $nombreProducto }}"
        data-id-unidad="{{ $idUnidad }}"
        data-codigo="{{ $codigoCatalogo }}"
        data-numero-serie="{{ $numeroSerie }}"
        data-marca="{{ $marcaVisible }}"
        data-imagen="{{ $imagenUrl }}"
        data-oficina="{{ $oficinaNombre }}"
        data-categoria="{{ $categoria }}"
        data-search="{{ $textoBusqueda }}">
    {{ implode(' · ', $partesEtiqueta) }}
</option>
