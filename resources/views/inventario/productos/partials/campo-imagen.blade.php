@props([
    'producto' => null,
    'inputId' => 'imagen_producto',
])

@php
    $imagenUrl = $producto?->imagenUrl();
@endphp

<div class="rounded-xl border border-slate-200 bg-slate-50/80 p-4">
    <div class="flex items-start gap-3">
        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-900 text-white">
            <i class="fas fa-camera text-sm"></i>
        </span>
        <div class="min-w-0 flex-1">
            <label for="{{ $inputId }}" class="text-sm font-semibold text-slate-900">Imagen del producto</label>
            <p class="mt-0.5 text-xs text-slate-600 leading-snug">
                JPG, PNG o WebP. Se optimiza automáticamente a WebP (máx. {{ (int) config('producto_imagen.max_kb', 10240) / 1024 }} MB).
            </p>
            <input type="file"
                   name="imagen"
                   id="{{ $inputId }}"
                   accept="image/jpeg,image/png,image/webp"
                   capture="environment"
                   class="mt-3 block w-full text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-900 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-slate-800">
            @error('imagen')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
            @if($producto)
                <p id="{{ $inputId }}_eliminar_aviso" class="mt-2 hidden text-xs font-medium text-rose-700">
                    <i class="fas fa-trash-alt mr-1"></i>La foto se quitará al guardar los cambios.
                </p>
            @endif
        </div>
        <div class="relative shrink-0">
            @if($producto && $imagenUrl)
                <input type="hidden" name="eliminar_imagen" id="{{ $inputId }}_eliminar" value="{{ old('eliminar_imagen', '0') }}">
                <button type="button"
                        id="{{ $inputId }}_eliminar_btn"
                        class="{{ old('eliminar_imagen') ? 'hidden' : '' }} absolute -left-1.5 -top-1.5 z-10 flex h-6 w-6 items-center justify-center rounded-full border-2 border-white bg-rose-600 text-white shadow-md transition hover:bg-rose-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-400 focus-visible:ring-offset-1"
                        title="Quitar imagen al guardar"
                        aria-label="Quitar imagen al guardar">
                    <i class="fas fa-times text-[10px]" aria-hidden="true"></i>
                </button>
            @endif
            <button type="button"
                    id="{{ $inputId }}_preview"
                    class="producto-imagen-preview-box group relative flex items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-white {{ $imagenUrl && ! old('eliminar_imagen') ? 'cursor-zoom-in hover:border-violet-300 hover:ring-2 hover:ring-violet-100' : 'cursor-default' }}"
                    title="{{ $imagenUrl && ! old('eliminar_imagen') ? 'Ver imagen en grande' : 'Vista previa' }}"
                    data-producto-imagen-preview="{{ ($imagenUrl && ! old('eliminar_imagen')) ? $imagenUrl : '' }}"
                    data-producto-nombre="{{ $producto?->nombre ?? 'Imagen del producto' }}"
                    @if(! $imagenUrl || old('eliminar_imagen')) disabled @endif>
                @if($imagenUrl && ! old('eliminar_imagen'))
                    <img src="{{ $imagenUrl }}" alt="Vista previa" class="producto-imagen-thumb" id="{{ $inputId }}_preview_img">
                    <span class="absolute inset-0 flex items-center justify-center bg-slate-900/0 text-[9px] font-semibold text-white opacity-0 transition group-hover:bg-slate-900/45 group-hover:opacity-100">
                        <i class="fas fa-search-plus"></i>
                    </span>
                @else
                    <div class="flex h-full w-full items-center justify-center text-slate-300" id="{{ $inputId }}_preview_placeholder">
                        <i class="fas fa-image text-lg"></i>
                    </div>
                @endif
            </button>
        </div>
    </div>
</div>

@once
    @include('components.producto-imagen-lightbox')
@endonce

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById(@json($inputId));
        const previewBtn = document.getElementById(@json($inputId.'_preview'));
        const eliminarInput = document.getElementById(@json($inputId.'_eliminar'));
        const eliminarBtn = document.getElementById(@json($inputId.'_eliminar_btn'));
        const eliminarAviso = document.getElementById(@json($inputId.'_eliminar_aviso'));
        if (!input || !previewBtn) return;

        function mostrarPlaceholderPreview() {
            previewBtn.innerHTML = ''
                + '<div class="flex h-full w-full items-center justify-center text-slate-300" id="' + @json($inputId.'_preview_placeholder') + '">'
                + '<i class="fas fa-image text-lg"></i></div>';
            previewBtn.disabled = true;
            previewBtn.classList.remove('cursor-zoom-in', 'hover:border-violet-300', 'hover:ring-2', 'hover:ring-violet-100');
            previewBtn.classList.add('cursor-default');
            previewBtn.title = 'Vista previa';
            previewBtn.removeAttribute('data-producto-imagen-preview');
        }

        function marcarEliminacionImagen() {
            if (eliminarInput) eliminarInput.value = '1';
            if (eliminarBtn) eliminarBtn.classList.add('hidden');
            if (eliminarAviso) eliminarAviso.classList.remove('hidden');
            input.value = '';
            mostrarPlaceholderPreview();
        }

        if (eliminarBtn) {
            eliminarBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                marcarEliminacionImagen();
            });
        }

        if (eliminarInput && eliminarInput.value === '1') {
            mostrarPlaceholderPreview();
            if (eliminarBtn) eliminarBtn.classList.add('hidden');
            if (eliminarAviso) eliminarAviso.classList.remove('hidden');
        }

        input.addEventListener('change', function () {
            const file = input.files?.[0];
            if (!file) return;

            if (eliminarInput) eliminarInput.value = '0';
            if (eliminarBtn) eliminarBtn.classList.remove('hidden');
            if (eliminarAviso) eliminarAviso.classList.add('hidden');

            const reader = new FileReader();
            reader.onload = function (e) {
                const dataUrl = e.target.result;
                previewBtn.innerHTML = ''
                    + '<img src="' + dataUrl + '" alt="Vista previa" class="producto-imagen-thumb">'
                    + '<span class="absolute inset-0 flex items-center justify-center bg-slate-900/0 text-[9px] font-semibold text-white opacity-0 transition group-hover:bg-slate-900/45 group-hover:opacity-100">'
                    + '<i class="fas fa-search-plus"></i></span>';
                previewBtn.disabled = false;
                previewBtn.classList.add('cursor-zoom-in', 'hover:border-violet-300', 'hover:ring-2', 'hover:ring-violet-100');
                previewBtn.classList.remove('cursor-default');
                previewBtn.title = 'Ver imagen en grande';
                previewBtn.setAttribute('data-producto-imagen-preview', dataUrl);
            };
            reader.readAsDataURL(file);
        });
    });
</script>

@once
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
