@props([
    'imagenUrl' => null,
    'nombre' => 'Producto',
])

@if($imagenUrl)
    <button type="button"
            class="qr-imagen-modal-trigger producto-imagen-celda-size group relative inline-flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-slate-800 shadow-sm hover:border-violet-300 hover:ring-2 hover:ring-violet-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-violet-400"
            title="Ver imagen en grande"
            data-imagen-url="{{ $imagenUrl }}"
            data-producto-nombre="{{ $nombre }}">
        <img src="{{ $imagenUrl }}"
             alt="Foto de {{ $nombre }}"
             class="producto-imagen-thumb h-full w-full object-cover"
             loading="lazy"
             decoding="async">
        <span class="absolute inset-0 flex items-center justify-center bg-slate-900/0 text-[9px] font-semibold text-white opacity-0 transition group-hover:bg-slate-900/45 group-hover:opacity-100">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path>
            </svg>
        </span>
    </button>
@else
    <span class="producto-imagen-celda-size inline-flex items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50 text-slate-300" title="Sin imagen">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
        </svg>
    </span>
@endif
