@props([
    'name',
    'label' => null,
    'options' => [],
    'placeholder' => null,
    'containerClass' => '',
])

@php
    $resolvedLabel = $label ?? \Illuminate\Support\Str::headline($name);
    $currentValue = old($name, $attributes->get('value'));
@endphp

<div class="flex flex-col gap-2 {{ $containerClass }}">
    <label class="form-label" for="{{ $name }}">{{ $resolvedLabel }}</label>
    <select id="{{ $name }}" name="{{ $name }}" {!! $attributes->merge(['class' => 'form-select']) !!}>
        @if($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach($options as $value => $text)
            <option value="{{ $value }}" {{ (string) $currentValue === (string) $value ? 'selected' : '' }}>{{ $text }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="form-error">{{ $message }}</p>
    @enderror
</div>