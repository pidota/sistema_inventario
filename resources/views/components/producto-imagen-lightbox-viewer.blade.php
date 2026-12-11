@include('components.producto-imagen-lightbox')

<script>
(function () {
    function abrirImagenProducto(url, titulo) {
        const lightbox = document.getElementById('producto-imagen-lightbox');
        const img = document.getElementById('producto-imagen-lightbox-img');
        const tituloEl = document.getElementById('producto-imagen-lightbox-titulo');
        if (!lightbox || !img || !url) {
            return;
        }

        img.src = url;
        img.alt = titulo || 'Imagen del producto';
        if (tituloEl) {
            tituloEl.textContent = titulo || 'Imagen del producto';
        }
        lightbox.classList.remove('hidden');
        lightbox.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function cerrarImagenProducto() {
        const lightbox = document.getElementById('producto-imagen-lightbox');
        const img = document.getElementById('producto-imagen-lightbox-img');
        if (!lightbox) {
            return;
        }

        lightbox.classList.add('hidden');
        lightbox.classList.remove('flex');
        if (img) {
            img.src = '';
        }
        document.body.style.overflow = '';
    }

    window.abrirImagenProducto = abrirImagenProducto;
    window.cerrarImagenProducto = cerrarImagenProducto;

    document.getElementById('producto-imagen-lightbox-cerrar')?.addEventListener('click', cerrarImagenProducto);
    document.getElementById('producto-imagen-lightbox')?.addEventListener('click', function (e) {
        if (e.target.id === 'producto-imagen-lightbox') {
            cerrarImagenProducto();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') {
            return;
        }
        const lightbox = document.getElementById('producto-imagen-lightbox');
        if (lightbox && !lightbox.classList.contains('hidden')) {
            cerrarImagenProducto();
        }
    });

    document.addEventListener('click', function (e) {
        const trigger = e.target.closest('.producto-imagen-ampliable');
        if (!trigger) {
            return;
        }
        e.preventDefault();
        const url = trigger.getAttribute('data-imagen-url') || trigger.getAttribute('href');
        const titulo = trigger.getAttribute('data-producto-nombre') || 'Imagen del producto';
        abrirImagenProducto(url, titulo);
    });
})();
</script>
