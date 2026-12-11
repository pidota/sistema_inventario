@props([
    'producto',
    'toggleRoute' => null,
    'size' => 'sm',
])

@php
    $qrImpreso = filled($producto->etiqueta_qr_impresa_at);
    $toggleUrl = $toggleRoute ?? route('productos.etiqueta-qr.estado', $producto);
    $sizeClasses = $size === 'md'
        ? 'px-2.5 py-1 text-[11px]'
        : 'px-2 py-0.5 text-[10px]';
@endphp

<button type="button"
        class="btn-etiqueta-qr-estado inline-flex items-center gap-1 rounded-full font-semibold transition-colors hover:ring-2 hover:ring-offset-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-1 {{ $sizeClasses }} {{ $qrImpreso ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200 focus-visible:ring-emerald-400' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 focus-visible:ring-slate-400' }}"
        data-producto-id="{{ $producto->id }}"
        data-impreso="{{ $qrImpreso ? '1' : '0' }}"
        data-toggle-url="{{ $toggleUrl }}"
        data-csrf="{{ csrf_token() }}"
        title="{{ $qrImpreso ? 'Clic para marcar como pendiente' : 'Clic para marcar como impresa' }}">
    @if($qrImpreso)
        <i class="fas fa-check text-[9px]" aria-hidden="true"></i>
        Impresa
    @else
        Pendiente
    @endif
</button>
