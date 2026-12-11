@props([
    'name',
    'label' => null,
    'type' => 'text',
    'placeholder' => null,
    'readonly' => false,
    'help' => null,
    'containerClass' => '',
])

@php
    $resolvedLabel = $label ?? \Illuminate\Support\Str::headline($name);
    $value = old($name, $attributes->get('value'));
@endphp

<div class="flex flex-col gap-2 {{ $containerClass }}">
    <label class="form-label" for="{{ $name }}">{{ $resolvedLabel }}</label>
    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ $value }}"
        {{ $readonly ? 'readonly' : '' }}
        placeholder="{{ $placeholder }}"
        {!! $attributes->merge(['class' => 'form-input' . ($readonly ? ' bg-slate-100 cursor-not-allowed' : '')]) !!}
    >
    @if($help)
        <p class="form-help">{{ $help }}</p>
    @endif
    @error($name)
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>