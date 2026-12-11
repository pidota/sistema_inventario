<div id="qr-oficina-imagen-modal"
     class="producto-imagen-overlay fixed inset-0 z-[70] hidden items-center justify-center bg-slate-900/85 backdrop-blur-sm"
     role="dialog"
     aria-modal="true"
     aria-labelledby="qr-oficina-imagen-modal-titulo">
    <button type="button"
            id="qr-oficina-imagen-modal-cerrar"
            class="absolute right-3 top-3 inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-white sm:right-4 sm:top-4 sm:h-10 sm:w-10"
            aria-label="Cerrar imagen">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>
    <div class="producto-imagen-lightbox-panel" onclick="event.stopPropagation()">
        <p id="qr-oficina-imagen-modal-titulo" class="max-w-full truncate px-2 text-center text-sm font-semibold text-white"></p>
        <div class="producto-imagen-lightbox-frame">
            <img id="qr-oficina-imagen-modal-img"
                 src=""
                 alt=""
                 class="producto-imagen-ampliada">
        </div>
        <p class="hidden px-2 text-center text-[11px] text-slate-300 sm:block">Clic fuera de la imagen o Esc para cerrar</p>
    </div>
</div>
