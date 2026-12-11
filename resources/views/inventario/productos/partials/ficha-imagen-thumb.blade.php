@props([
    'producto',
])

@php
    $imagenUrl = $producto->imagenUrl();
@endphp

<div class="bg-gray-50 rounded-lg p-2">
    <div class="flex items-center mb-1.5">
        <i class="fas fa-camera text-violet-500 mr-1 text-xs"></i>
        <span class="text-xs font-medium text-violet-600">Foto del producto</span>
    </div>
    <div class="flex items-center gap-2 min-h-0">
        @if($imagenUrl)
            <button type="button"
                    class="group relative inline-flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm hover:border-violet-300 hover:ring-2 hover:ring-violet-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-violet-400 cursor-zoom-in"
                    title="Ver imagen en grande"
                    data-producto-imagen-preview="{{ $imagenUrl }}"
                    data-producto-nombre="{{ $producto->nombre }}">
                <img src="{{ $imagenUrl }}"
                     alt="Foto de {{ $producto->nombre }}"
                     class="h-full w-full object-cover"
                     loading="lazy"
                     decoding="async">
                <span class="absolute inset-0 flex items-center justify-center bg-slate-900/0 text-white opacity-0 transition group-hover:bg-slate-900/40 group-hover:opacity-100">
                    <i class="fas fa-search-plus text-[10px]"></i>
                </span>
            </button>
            <span class="text-[10px] leading-snug text-gray-500">Clic para ampliar</span>
        @else
            <span class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-lg border border-dashed border-slate-200 bg-white text-slate-300"
                  title="Sin imagen">
                <i class="fas fa-image text-sm"></i>
            </span>
            <span class="text-xs text-gray-500 italic">Sin imagen</span>
        @endif
    </div>
</div>

@once
    @include('components.producto-imagen-lightbox')

    @push('scripts')
        <script>
        (function () {
            if (window.abrirImagenProducto) return;

            function abrirImagenProducto(url, titulo) {
                const lightbox = document.getElementById('producto-imagen-lightbox');
                const img = document.getElementById('producto-imagen-lightbox-img');
                const tituloEl = document.getElementById('producto-imagen-lightbox-titulo');
                if (!lightbox || !img || !url) return;

                img.src = url;
                img.alt = titulo || 'Imagen del producto';
                if (tituloEl) tituloEl.textContent = titulo || 'Imagen del producto';
                lightbox.classList.remove('hidden');
                lightbox.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }

            function cerrarImagenProducto() {
                const lightbox = document.getElementById('producto-imagen-lightbox');
                const img = document.getElementById('producto-imagen-lightbox-img');
                if (!lightbox) return;

                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');
                if (img) img.src = '';
                document.body.style.overflow = '';
            }

            window.abrirImagenProducto = abrirImagenProducto;
            window.cerrarImagenProducto = cerrarImagenProducto;

            document.addEventListener('DOMContentLoaded', function () {
                document.getElementById('producto-imagen-lightbox-cerrar')?.addEventListener('click', cerrarImagenProducto);
                document.getElementById('producto-imagen-lightbox')?.addEventListener('click', function (e) {
                    if (e.target.id === 'producto-imagen-lightbox') cerrarImagenProducto();
                });
                document.addEventListener('keydown', function (e) {
                    const lightbox = document.getElementById('producto-imagen-lightbox');
                    if (e.key === 'Escape' && lightbox && !lightbox.classList.contains('hidden')) {
                        cerrarImagenProducto();
                    }
                });
                document.addEventListener('click', function (e) {
                    const preview = e.target.closest('[data-producto-imagen-preview]');
                    if (!preview || preview.disabled) return;
                    const url = preview.getAttribute('data-producto-imagen-preview');
                    if (!url) return;
                    abrirImagenProducto(url, preview.getAttribute('data-producto-nombre') || 'Imagen del producto');
                });
            });
        })();
        </script>
    @endpush
@endonce
