@props([
    'name',
    'label',
    'tipoFiltro' => 'tangible',
    'placeholder' => 'Buscar por código, nombre o ID interno…',
    'help' => 'Busca un identificador existente para reutilizar la ficha del bien o escribe uno nuevo. El ID interno (#1, #2…) es por unidad; el código agrupa artículos iguales aunque estén en distintas oficinas.',
    'required' => false,
    'value' => null,
])

@php
    $valor = old($name, $value);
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
        class="select2-identificador-producto w-full"
        data-tipo-filtro="{{ $tipoFiltro }}"
        data-placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
    >
        @if(filled($valor))
            <option value="{{ $valor }}" selected>{{ $valor }}</option>
        @endif
    </select>
    @if($help)
        <p class="form-help">{{ $help }}</p>
    @endif
    @error($name)
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>
