@props([
    'name',
    'label' => null,
    'rows' => 3,
    'placeholder' => null,
    'help' => null,
])

@php
    $resolvedLabel = $label ?? \Illuminate\Support\Str::headline($name);
    $value = old($name, $attributes->get('value'));
@endphp

<div class="flex flex-col gap-2">
    <label class="form-label" for="{{ $name }}">{{ $resolvedLabel }}</label>
    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        {!! $attributes->merge(['class' => 'form-textarea']) !!}
    >{{ $value }}</textarea>
    @if($help)
        <p class="form-help">{{ $help }}</p>
    @endif
    @error($name)
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>