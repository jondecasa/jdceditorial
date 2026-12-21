// Galería de la ficha del libro: miniaturas y visor con zoom.
(() => {
    const gallery = document.querySelector('[data-gallery]');
    const dialog = document.querySelector('[data-zoom-dialog]');
    if (!gallery || !dialog) return;

    const main = gallery.querySelector('[data-gallery-main]');
    const thumbs = [...gallery.querySelectorAll('.gallery__thumb')];
    const stage = dialog.querySelector('[data-zoom-stage]');
    const img = stage.querySelector('img');
    const zoomIn = dialog.querySelector('[data-zoom-in]');
    const zoomOut = dialog.querySelector('[data-zoom-out]');
    let current = 0;
    let scale = 1;
    let drag = null;

    const select = (i) => {
        current = (i + thumbs.length) % thumbs.length;
        const t = thumbs[current];
        main.src = t.dataset.src;
        main.alt = t.dataset.alt;
        main.classList.toggle('cover--wide', 'wide' in t.dataset);
        thumbs.forEach((o) => o.classList.toggle('is-active', o === t));
    };

    // Ancho con el que la imagen cabe entera en el visor
    const fitWidth = () => Math.min(stage.clientWidth, stage.clientHeight * (img.naturalWidth / img.naturalHeight));
    // Hasta 1,5 veces el tamaño real de la imagen
    const maxScale = () => Math.max(2, (img.naturalWidth * 1.5) / fitWidth());

    // (x, y): punto del visor que debe quedarse quieto al cambiar el zoom
    const setScale = (value, x = stage.clientWidth / 2, y = stage.clientHeight / 2) => {
        if (!img.naturalWidth) return;
        const before = img.getBoundingClientRect();
        const box = stage.getBoundingClientRect();
        const fx = (box.left + x - before.left) / (before.width || 1);
        const fy = (box.top + y - before.top) / (before.height || 1);
        scale = Math.min(Math.max(value, 1), maxScale());
        img.style.width = `${fitWidth() * scale}px`;
        stage.classList.toggle('is-zoomed', scale > 1);
        const after = img.getBoundingClientRect();
        stage.scrollLeft += after.left + fx * after.width - (box.left + x);
        stage.scrollTop += after.top + fy * after.height - (box.top + y);
        zoomOut.disabled = scale <= 1;
        zoomIn.disabled = scale >= maxScale();
    };

    const show = (i) => {
        select(i);
        const t = thumbs[current];
        scale = 1;
        img.style.width = '';
        img.alt = t.dataset.alt;
        img.src = t.dataset.zoom;
        if (img.complete) setScale(1);
    };

    thumbs.forEach((t, i) => t.addEventListener('click', () => select(i)));
    img.addEventListener('load', () => setScale(1));
    gallery.querySelector('[data-gallery-zoom]').addEventListener('click', () => {
        dialog.showModal();
        document.documentElement.classList.add('is-zooming');
        show(current);
    });
    dialog.addEventListener('close', () => document.documentElement.classList.remove('is-zooming'));
    dialog.querySelector('[data-zoom-close]').addEventListener('click', () => dialog.close());
    dialog.querySelector('[data-zoom-prev]').addEventListener('click', () => show(current - 1));
    dialog.querySelector('[data-zoom-next]').addEventListener('click', () => show(current + 1));
    zoomIn.addEventListener('click', () => setScale(scale * 1.5));
    zoomOut.addEventListener('click', () => setScale(scale / 1.5));

    dialog.addEventListener('keydown', (e) => {
        if (e.key === '+') setScale(scale * 1.5);
        else if (e.key === '-') setScale(scale / 1.5);
        else if (e.key === 'ArrowLeft' && scale === 1) show(current - 1);
        else if (e.key === 'ArrowRight' && scale === 1) show(current + 1);
    });

    stage.addEventListener('wheel', (e) => {
        e.preventDefault();
        const box = stage.getBoundingClientRect();
        setScale(scale * (e.deltaY < 0 ? 1.2 : 1 / 1.2), e.clientX - box.left, e.clientY - box.top);
    }, { passive: false });

    // Con ratón se arrastra para moverse; con el dedo se usa el desplazamiento normal
    stage.addEventListener('pointerdown', (e) => {
        drag = { x: e.clientX, y: e.clientY, left: stage.scrollLeft, top: stage.scrollTop, moved: false };
    });
    window.addEventListener('pointermove', (e) => {
        if (!drag) return;
        if (Math.hypot(e.clientX - drag.x, e.clientY - drag.y) > 6) drag.moved = true;
        if (e.pointerType === 'mouse' && drag.moved) {
            stage.scrollLeft = drag.left - (e.clientX - drag.x);
            stage.scrollTop = drag.top - (e.clientY - drag.y);
        }
    });
    stage.addEventListener('click', (e) => {
        const moved = drag && drag.moved;
        drag = null;
        if (moved) return;
        if (e.target !== img) {
            dialog.close();
            return;
        }
        const box = stage.getBoundingClientRect();
        setScale(scale > 1 ? 1 : (stage.clientWidth < 700 ? 3.2 : 2.5), e.clientX - box.left, e.clientY - box.top);
    });
    window.addEventListener('pointerup', (e) => { if (!stage.contains(e.target)) drag = null; });
    window.addEventListener('pointercancel', () => { drag = null; });
    window.addEventListener('resize', () => { if (dialog.open) setScale(scale); });
})();
