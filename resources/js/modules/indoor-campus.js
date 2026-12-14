const STORAGE_KEY = 'campusmap_campus';

/**
 * Samakan pilihan tersimpan dengan kampus pada URL Indoor yang valid.
 *
 * Harus dipanggil sebelum campus-selector.js diinisialisasi agar deep link
 * seperti /indoor?campus=kampus-b tidak ditimpa pilihan kampus lama.
 */
export function syncIndoorCampusFromUrl() {
    const page = document.querySelector('[data-indoor-page]');
    if (!page) return;

    const activeCampus = page.dataset.indoorCampus ?? '';
    if (!activeCampus) return;

    const requestedCampus = new URLSearchParams(window.location.search).get('campus');
    if (requestedCampus !== activeCampus) return;

    try {
        localStorage.setItem(STORAGE_KEY, activeCampus);
    } catch (e) {
        /* storage tidak tersedia */
    }
}

/**
 * Menyelaraskan pilihan kampus Indoor Explorer dengan mekanisme yang sudah
 * ada: campus-selector.js menyimpan pilihan dan mengirim event campus:changed.
 *
 * Halaman Indoor dirender server-side, sehingga perubahan kampus perlu memuat
 * ulang data gedung untuk kampus tersebut. Tidak ada mekanisme pemilihan
 * kampus baru yang dibuat di sini.
 */
export function initIndoorCampusNavigation() {
    const page = document.querySelector('[data-indoor-page]');
    if (!page) return;

    const activeCampus = page.dataset.indoorCampus ?? '';
    if (!activeCampus) return;

    let navigating = false;

    document.addEventListener('campus:changed', (event) => {
        const slug = event.detail?.slug;
        if (!slug || slug === activeCampus || navigating) return;

        navigating = true;

        const url = new URL(window.location.href);
        url.searchParams.set('campus', slug);
        url.searchParams.delete('building');
        url.searchParams.delete('floor');

        window.location.assign(url.toString());
    });
}
