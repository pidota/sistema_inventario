@php
    use App\Support\ProductoEstado;
    $estadoSeleccionado = $estadoSeleccionado ?? old('estado', 'pendiente_decreto_alta');
    $idCampo = $idCampo ?? 'estado';
    $claseSelect = $claseSelect ?? 'form-select w-full';
    $soloManuales = $soloManuales ?? false;
    $incluirReingresadoActual = $incluirReingresadoActual ?? false;
    $valores = $soloManuales ? ProductoEstado::valoresEditablesManualmente() : ProductoEstado::VALORES;
    if ($incluirReingresadoActual && $estadoSeleccionado === 'reingresado') {
        array_unshift($valores, 'reingresado');
        $valores = array_values(array_unique($valores));
    }
@endphp
<select id="{{ $idCampo }}" name="estado" class="{{ $claseSelect }}" required>
    @foreach ($valores as $valor)
        @php $meta = collect(ProductoEstado::opciones())->firstWhere('value', $valor); @endphp
        @if($meta)
            <option value="{{ $meta['value'] }}"
                    title="{{ $meta['title'] }}"
                    @selected($estadoSeleccionado === $meta['value'])>
                {{ $meta['abbr'] }} — {{ $meta['label'] }}
            </option>
        @endif
    @endforeach
</select>
