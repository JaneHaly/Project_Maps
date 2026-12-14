const MIN_ZOOM = 1;
const MAX_ZOOM = 4;
const ZOOM_STEP = 0.25;

const clamp = (value, min, max) => Math.min(Math.max(value, min), max);

/**
 * Tampilkan elemen lantai di dalam selector tanpa menggeser halaman.
 * Hanya scrollTop container selector yang diubah.
 */
function revealFloor(selector, floor) {
    if (!selector || !floor) return;

    const visibleTop = selector.scrollTop;
    const visibleBottom = visibleTop + selector.clientHeight;
    const floorTop = floor.offsetTop;
    const floorBottom = floorTop + floor.offsetHeight;
    const breathingRoom = 4;

    if (floorTop < visibleTop) {
        selector.scrollTop = Math.max(0, floorTop - breathingRoom);
        return;
    }

    if (floorBottom > visibleBottom) {
        selector.scrollTop = floorBottom - selector.clientHeight + breathingRoom;
    }
}

/**
 * Geser selector agar lantai aktif terlihat saat halaman dimuat.
 */
function scrollActiveFloorIntoView(selector) {
    if (!selector) return;

    const activeFloor = selector.querySelector('[data-floor-active="true"]');
    if (!activeFloor) return;

    revealFloor(selector, activeFloor);
}

/**
 * Zoom dan pan gambar denah Indoor Explorer.
 *
 * Hanya elemen gambar yang di-transform; ukuran panel dan layout halaman
 * tidak berubah. Pointer Events dipakai agar mouse dan sentuhan konsisten.
 */
export function initIndoorPlanViewer() {
    const stage = document.querySelector('[data-indoor-plan-stage]');
    if (!stage) return;

    const viewport = stage.querySelector('[data-indoor-plan-viewport]');
    const image = stage.querySelector('[data-indoor-floor-image]');
    const zoomInButton = stage.querySelector('[data-indoor-zoom="in"]');
    const zoomOutButton = stage.querySelector('[data-indoor-zoom="out"]');
    const errorMessage = stage.querySelector('[data-indoor-plan-error]');
    const floorSelector = stage.querySelector('[data-indoor-floor-selector]');

    if (!viewport || !image || !zoomInButton || !zoomOutButton) return;

    let zoom = MIN_ZOOM;
    let panX = 0;
    let panY = 0;
    let imageReady = false;
    let activePointerId = null;
    let dragging = false;
    let dragStartX = 0;
    let dragStartY = 0;
    let dragStartPanX = 0;
    let dragStartPanY = 0;

    const pixels = (value) => Number.parseFloat(value) || 0;

    /**
     * Ukuran area yang benar-benar tersedia untuk gambar, tanpa padding.
     */
    const measure = () => {
        const style = window.getComputedStyle(viewport);

        return {
            innerWidth: Math.max(
                0,
                viewport.clientWidth - pixels(style.paddingLeft) - pixels(style.paddingRight)
            ),
            innerHeight: Math.max(
                0,
                viewport.clientHeight - pixels(style.paddingTop) - pixels(style.paddingBottom)
            ),
            imageWidth: image.offsetWidth,
            imageHeight: image.offsetHeight,
        };
    };

    /**
     * Jarak geser maksimum dihitung dari bagian gambar yang melewati viewer.
     * Jika gambar masih lebih kecil dari viewer, nilai maksimumnya 0.
     */
    const maxPan = () => {
        const { innerWidth, innerHeight, imageWidth, imageHeight } = measure();

        return {
            x: Math.max(0, (imageWidth * zoom - innerWidth) / 2),
            y: Math.max(0, (imageHeight * zoom - innerHeight) / 2),
        };
    };

    const applyTransform = () => {
        image.style.transform = `translate3d(${panX}px, ${panY}px, 0) scale(${zoom})`;
    };

    const updateControls = (bounds = maxPan()) => {
        zoomInButton.disabled = !imageReady || zoom >= MAX_ZOOM;
        zoomOutButton.disabled = !imageReady || zoom <= MIN_ZOOM;

        zoomInButton.setAttribute('aria-disabled', String(zoomInButton.disabled));
        zoomOutButton.setAttribute('aria-disabled', String(zoomOutButton.disabled));

        const canPan = imageReady && (bounds.x > 0 || bounds.y > 0);

        // touch-action hanya dikunci saat gambar benar-benar bisa digeser,
        // sehingga halaman tetap dapat di-scroll pada zoom 1x.
        viewport.style.touchAction = canPan ? 'none' : '';
        viewport.style.cursor = canPan ? (dragging ? 'grabbing' : 'grab') : '';
    };

    const render = () => {
        const bounds = maxPan();

        panX = clamp(panX, -bounds.x, bounds.x);
        panY = clamp(panY, -bounds.y, bounds.y);

        applyTransform();
        updateControls(bounds);
    };

    const reset = () => {
        zoom = MIN_ZOOM;
        panX = 0;
        panY = 0;
        dragging = false;
        activePointerId = null;

        render();
    };

    const setZoom = (nextZoom) => {
        if (!imageReady) return;

        zoom = clamp(Math.round(nextZoom * 100) / 100, MIN_ZOOM, MAX_ZOOM);

        if (zoom === MIN_ZOOM) {
            panX = 0;
            panY = 0;
            dragging = false;
            activePointerId = null;
        }

        render();
    };

    zoomInButton.addEventListener('click', () => setZoom(zoom + ZOOM_STEP));
    zoomOutButton.addEventListener('click', () => setZoom(zoom - ZOOM_STEP));

    const showImageError = () => {
        imageReady = false;
        image.style.display = 'none';

        if (errorMessage) {
            errorMessage.classList.remove('hidden');
        }

        reset();
    };

    const markImageReady = () => {
        if (image.naturalWidth === 0 || image.naturalHeight === 0) {
            showImageError();
            return;
        }

        imageReady = true;

        if (errorMessage) {
            errorMessage.classList.add('hidden');
        }

        reset();
    };

    if (image.complete) {
        markImageReady();
    } else {
        image.addEventListener('load', markImageReady, { once: true });
        image.addEventListener('error', showImageError, { once: true });
    }

    image.addEventListener('dragstart', (event) => event.preventDefault());

    const canStartPan = (event) => {
        if (!imageReady || zoom <= MIN_ZOOM) return false;
        if (!event.isPrimary) return false;
        if (event.pointerType === 'mouse' && event.button !== 0) return false;

        const bounds = maxPan();

        return bounds.x > 0 || bounds.y > 0;
    };

    viewport.addEventListener('pointerdown', (event) => {
        if (activePointerId !== null || !canStartPan(event)) return;

        event.preventDefault();

        activePointerId = event.pointerId;
        dragging = true;
        dragStartX = event.clientX;
        dragStartY = event.clientY;
        dragStartPanX = panX;
        dragStartPanY = panY;

        try {
            viewport.setPointerCapture(event.pointerId);
        } catch (error) {
            /* pointer capture tidak tersedia */
        }

        updateControls();
    });

    viewport.addEventListener('pointermove', (event) => {
        if (!dragging || event.pointerId !== activePointerId) return;

        event.preventDefault();

        const bounds = maxPan();

        panX = clamp(dragStartPanX + (event.clientX - dragStartX), -bounds.x, bounds.x);
        panY = clamp(dragStartPanY + (event.clientY - dragStartY), -bounds.y, bounds.y);

        applyTransform();
    });

    const endDrag = (event) => {
        if (event.pointerId !== activePointerId) return;

        dragging = false;
        activePointerId = null;

        try {
            if (viewport.hasPointerCapture(event.pointerId)) {
                viewport.releasePointerCapture(event.pointerId);
            }
        } catch (error) {
            /* pointer capture sudah dilepas */
        }

        updateControls();
    };

    viewport.addEventListener('pointerup', endDrag);
    viewport.addEventListener('pointercancel', endDrag);

    // Jaga posisi tetap di dalam batas saat ukuran viewer berubah.
    window.addEventListener('resize', () => {
        if (imageReady) render();
    });

    // Kembalikan zoom/posisi saat halaman dipulihkan dari bfcache.
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) reset();
    });

    // Saat ini pergantian gedung/lantai memuat ulang halaman. Observer ini
    // menjadi pengaman bila nanti plan key diperbarui tanpa reload.
    const initialPlanKey = stage.dataset.indoorPlanKey ?? '';

    if (initialPlanKey !== '' && typeof MutationObserver !== 'undefined') {
        let observedPlanKey = initialPlanKey;

        new MutationObserver(() => {
            const nextPlanKey = stage.dataset.indoorPlanKey ?? '';

            if (nextPlanKey === observedPlanKey) return;

            observedPlanKey = nextPlanKey;
            reset();
        }).observe(stage, { attributes: true, attributeFilter: ['data-indoor-plan-key'] });
    }

    // Selector lantai dapat di-scroll bila tombolnya tidak muat. Hanya
    // scrollTop selector yang diubah; halaman dan viewport denah tidak ikut.
    const revealActiveFloor = () => scrollActiveFloorIntoView(floorSelector);

    revealActiveFloor();
    window.requestAnimationFrame(revealActiveFloor);
    window.addEventListener('resize', revealActiveFloor);

    floorSelector?.addEventListener('focusin', (event) => {
        const target = event.target instanceof Element ? event.target.closest('a') : null;

        if (target && floorSelector.contains(target)) {
            revealFloor(floorSelector, target);
        }
    });
}
