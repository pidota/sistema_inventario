@props([
    'nombre',
    'descripcion' => null,
    'variante' => 'tabla',
])

@php
    $descripcionLimpia = filled($descripcion) ? trim((string) $descripcion) : null;
@endphp

@if($variante === 'movil')
    <h4 class="min-w-0 text-lg font-bold leading-snug text-white sm:text-xl">{{ $nombre }}</h4>
    @if($descripcionLimpia)
        <p class="mt-1.5 text-xs font-normal leading-relaxed text-slate-300/95">{{ $descripcionLimpia }}</p>
    @endif
@else
    <div class="inline-block w-full max-w-[11rem] text-left sm:max-w-[14rem] lg:max-w-[16rem]">
        <p class="text-sm font-semibold leading-snug text-gray-900">{{ $nombre }}</p>
        @if($descripcionLimpia)
            <p class="mt-1 border-t border-slate-100 pt-1 text-[11px] font-normal leading-relaxed text-slate-500 line-clamp-3"
               title="{{ $descripcionLimpia }}">
                {{ $descripcionLimpia }}
            </p>
        @endif
    </div>
@endif
