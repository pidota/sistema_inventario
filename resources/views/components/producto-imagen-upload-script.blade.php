@include('components.producto-imagen-lightbox')

<script>
(function () {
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

    function marcarCargando(celda, activo) {
        const loading = celda?.querySelector('.producto-imagen-loading');
        if (!loading) return;
        loading.classList.toggle('hidden', !activo);
        loading.classList.toggle('flex', activo);
    }

    function actualizarCeldaConImagen(celda, imagenUrl, nombre) {
        const sizeWrap = celda.querySelector('.relative');
        const sizeClass = sizeWrap?.classList.contains('producto-imagen-celda-size-md')
            ? 'producto-imagen-celda-size-md'
            : 'producto-imagen-celda-size';
        const urlCache = imagenUrl + '?t=' + Date.now();
        celda.setAttribute('data-imagen-url', imagenUrl);

        const oldInput = celda.querySelector('.producto-imagen-input');
        const inputHtml = oldInput?.outerHTML
            || '<input type="file" class="producto-imagen-input hidden" accept="image/jpeg,image/png,image/webp" capture="environment">';
        oldInput?.remove();

        const contenedor = celda.querySelector('.relative') || celda;
        contenedor.outerHTML = ''
            + '<div class="relative ' + sizeClass + '">'
            + inputHtml
            + '<button type="button" class="producto-imagen-ver group flex h-full w-full items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-slate-50 shadow-sm hover:border-violet-300 hover:ring-2 hover:ring-violet-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-violet-400" title="Ver imagen en grande" data-imagen-url="' + imagenUrl + '" data-producto-nombre="' + nombre.replace(/"/g, '&quot;') + '">'
            + '<img src="' + urlCache + '" alt="Foto de ' + nombre.replace(/"/g, '&quot;') + '" class="producto-imagen-thumb">'
            + '<span class="absolute inset-0 flex items-center justify-center bg-slate-900/0 text-[9px] font-semibold text-white opacity-0 transition group-hover:bg-slate-900/45 group-hover:opacity-100"><i class="fas fa-search-plus mr-0.5"></i> Ver</span>'
            + '</button>'
            + '<button type="button" class="producto-imagen-cambiar absolute -right-1.5 -top-1.5 inline-flex h-5 w-5 items-center justify-center rounded-full border border-slate-200 bg-white text-[9px] text-slate-600 shadow-sm hover:bg-violet-50 hover:text-violet-700" title="Cambiar imagen"><i class="fas fa-camera"></i></button>'
            + '<span class="producto-imagen-loading pointer-events-none absolute inset-0 hidden items-center justify-center rounded-xl bg-white/80 text-violet-600"><i class="fas fa-spinner fa-spin text-sm"></i></span>'
            + '</div>';

        const asignacionId = celda.getAttribute('data-asignacion-id');
        if (asignacionId) {
            const modal = document.getElementById('detalleProductoModal' + asignacionId);
            const modalTrigger = modal?.querySelector('.producto-imagen-modal-trigger');
            let modalImg = modal?.querySelector('.producto-imagen-modal-foto');
            const modalWrap = modal?.querySelector('.producto-imagen-modal-wrap');
            if (modalTrigger && !modalImg) {
                modalTrigger.insertAdjacentHTML('afterbegin',
                    '<img src="' + urlCache + '" alt="Foto de ' + nombre.replace(/"/g, '&quot;') + '" class="producto-imagen-modal-foto producto-imagen-vista-media">'
                );
                modalImg = modalTrigger.querySelector('.producto-imagen-modal-foto');
            } else if (modalImg) {
                modalImg.src = urlCache;
            }
            if (modalTrigger) {
                modalTrigger.setAttribute('data-imagen-url', imagenUrl);
                modalTrigger.setAttribute('data-producto-nombre', nombre);
            }
            if (modalWrap) modalWrap.classList.remove('hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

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
            const verBtn = e.target.closest('.producto-imagen-ver, .producto-imagen-modal-trigger');
            if (verBtn) {
                e.preventDefault();
                abrirImagenProducto(
                    verBtn.getAttribute('data-imagen-url') || '',
                    verBtn.getAttribute('data-producto-nombre') || ''
                );
                return;
            }

            const cambiarBtn = e.target.closest('.producto-imagen-cambiar');
            if (cambiarBtn) {
                e.stopPropagation();
                cambiarBtn.closest('.producto-imagen-celda')?.querySelector('.producto-imagen-input')?.click();
                return;
            }

            const trigger = e.target.closest('.producto-imagen-trigger');
            if (trigger) {
                trigger.closest('.producto-imagen-celda')?.querySelector('.producto-imagen-input')?.click();
                return;
            }

            const preview = e.target.closest('[data-producto-imagen-preview]');
            if (preview) {
                abrirImagenProducto(
                    preview.getAttribute('data-producto-imagen-preview') || '',
                    preview.getAttribute('data-producto-nombre') || 'Imagen del producto'
                );
            }
        });

        document.addEventListener('change', async function (e) {
            if (!e.target.matches('.producto-imagen-input')) return;

            const input = e.target;
            const celda = input.closest('.producto-imagen-celda');
            const file = input.files?.[0];
            if (!celda || !file) return;

            const route = celda.getAttribute('data-upload-route');
            const nombre = celda.getAttribute('data-producto-nombre') || 'Producto';
            if (!route) return;

            const formData = new FormData();
            formData.append('imagen', file);
            marcarCargando(celda, true);

            try {
                const response = await fetch(route, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    body: formData,
                });
                const data = await response.json().catch(() => ({}));
                if (!response.ok) throw new Error(data.message || 'No se pudo guardar la imagen.');
                if (data.imagen_url) actualizarCeldaConImagen(celda, data.imagen_url, nombre);
            } catch (error) {
                alert(error.message || 'Error al subir la imagen.');
            } finally {
                input.value = '';
                marcarCargando(celda, false);
            }
        });
    });
})();
</script>
