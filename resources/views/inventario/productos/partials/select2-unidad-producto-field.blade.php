@props([
    'name' => 'producto_id',
    'label' => 'Unidad de inventario',
    'tipoFiltro' => null,
    'placeholder' => 'Buscar por ID, código, nombre o serie…',
    'help' => null,
    'required' => false,
    'value' => null,
    'optionText' => null,
])

@php
    $valor = old($name, $value);
    $textoOpcion = $optionText ?? (filled($valor) ? '#'.$valor : null);
@endphp

<div class="flex flex-col gap-2">
    <label class="form-label" for="{{ $name }}">
        {{ $label }}
        @if($required)
            <span class="text-red-500 normal-case tracking-normal">*</span>
        @endif
    </label>
    <select
        name="{{ $name }}"
        id="{{ $name }}"
        class="select2-unidad-producto w-full"
        @if($tipoFiltro) data-tipo-filtro="{{ $tipoFiltro }}" @endif
        data-placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
    >
        @if(filled($valor))
            <option value="{{ $valor }}" selected>{{ $textoOpcion }}</option>
        @endif
    </select>
    @if($help)
        <p class="form-help">{{ $help }}</p>
    @endif
    @error($name)
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>
