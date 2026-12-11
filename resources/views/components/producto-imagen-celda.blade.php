@props([
    'producto',
    'uploadRoute',
    'asignacionId' => null,
    'size' => 'sm',
])

@php
    $imagenUrl = $producto->imagenUrl();
    $sizeClasses = $size === 'md'
        ? 'producto-imagen-celda-size-md'
        : 'producto-imagen-celda-size';
@endphp

<div class="producto-imagen-celda inline-flex flex-col items-center gap-1"
     data-producto-id="{{ $producto->id }}"
     data-asignacion-id="{{ $asignacionId ?? '' }}"
     data-upload-route="{{ $uploadRoute }}"
     data-imagen-url="{{ $imagenUrl ?? '' }}"
     data-producto-nombre="{{ $producto->nombre }}"
     data-csrf="{{ csrf_token() }}">
    <input type="file"
           class="producto-imagen-input hidden"
           accept="image/jpeg,image/png,image/webp"
           capture="environment"
           aria-label="Subir imagen de {{ $producto->nombre }}">

    <div class="relative {{ $sizeClasses }}">
        @if($imagenUrl)
            <button type="button"
                    class="producto-imagen-ver group flex h-full w-full items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-slate-50 shadow-sm hover:border-violet-300 hover:ring-2 hover:ring-violet-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-violet-400"
                    title="Ver imagen en grande"
                    data-imagen-url="{{ $imagenUrl }}"
                    data-producto-nombre="{{ $producto->nombre }}">
                <img src="{{ $imagenUrl }}"
                     alt="Foto de {{ $producto->nombre }}"
                     class="producto-imagen-thumb h-full w-full object-cover"
                     loading="lazy"
                     decoding="async">
                <span class="absolute inset-0 flex items-center justify-center bg-slate-900/0 text-[9px] font-semibold text-white opacity-0 transition group-hover:bg-slate-900/45 group-hover:opacity-100">
                    <i class="fas fa-search-plus mr-0.5"></i> Ver
                </span>
            </button>
            <button type="button"
                    class="producto-imagen-cambiar absolute -right-1.5 -top-1.5 inline-flex h-5 w-5 items-center justify-center rounded-full border border-slate-200 bg-white text-[9px] text-slate-600 shadow-sm hover:bg-violet-50 hover:text-violet-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-violet-400"
                    title="Cambiar imagen">
                <i class="fas fa-camera"></i>
            </button>
        @else
            <button type="button"
                    class="producto-imagen-trigger flex h-full w-full flex-col items-center justify-center gap-0.5 overflow-hidden rounded-xl border border-slate-200 bg-slate-50 text-slate-500 shadow-sm hover:border-violet-300 hover:ring-2 hover:ring-violet-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-violet-400"
                    title="Agregar imagen">
                <i class="fas fa-camera text-sm"></i>
                <span class="text-[9px] font-semibold leading-none">Foto</span>
            </button>
        @endif
        <span class="producto-imagen-loading pointer-events-none absolute inset-0 hidden items-center justify-center rounded-xl bg-white/80 text-violet-600">
            <i class="fas fa-spinner fa-spin text-sm"></i>
        </span>
    </div>
</div>
