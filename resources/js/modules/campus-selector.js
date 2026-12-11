const STORAGE_KEY = 'campusmap_campus';

export function initCampusSelector() {
    const dropdowns = document.querySelectorAll('[data-campus]');
    if (!dropdowns.length) return;

    const getOptions = () => [...document.querySelectorAll('[data-campus-option]')];

    // Cocokkan nilai tersimpan: slug lebih dulu, lalu nama (format lama).
    const findCampus = (value) => {
        if (!value) return null;

        return (
            getOptions().find((option) => option.dataset.campusSlug === value) ??
            getOptions().find((option) => option.dataset.campusName === value) ??
            null
        );
    };

    // Kampus default dari server, lalu opsi pertama sebagai fallback.
    const defaultCampus = () =>
        getOptions().find((option) => option.dataset.campusActive === 'true') ??
        getOptions()[0] ??
        null;

    const closeAll = () => {
        document.querySelectorAll('[data-campus-menu]').forEach((m) => m.classList.add('hidden'));
        document.querySelectorAll('[data-campus-toggle]').forEach((b) => b.setAttribute('aria-expanded', 'false'));
    };

    let lastDispatchedSlug = null;

    const dispatchChanged = (option) => {
        if (!option || option.dataset.campusSlug === lastDispatchedSlug) return;

        lastDispatchedSlug = option.dataset.campusSlug;

        document.dispatchEvent(
            new CustomEvent('campus:changed', {
                detail: {
                    id: option.dataset.campusId ? Number(option.dataset.campusId) : null,
                    slug: option.dataset.campusSlug,
                    name: option.dataset.campusName,
                },
            })
        );
    };

    const setCampus = (option, persist = true, notify = true) => {
        if (!option) return;

        const { campusSlug, campusName } = option.dataset;

        // Sinkronkan label dan opsi aktif pada desktop maupun mobile.
        document.querySelectorAll('[data-campus-label]').forEach((el) => (el.textContent = campusName));

        getOptions().forEach((li) => {
            const selected = li.dataset.campusSlug === campusSlug;
            li.dataset.campusActive = String(selected);
            li.classList.toggle('bg-accent-container/60', selected);
            li.classList.toggle('hover:bg-background', !selected);
        });

        if (persist) {
            try { localStorage.setItem(STORAGE_KEY, campusSlug); } catch (e) { /* storage tidak tersedia */ }
        }

        if (notify) dispatchChanged(option);
    };

    // Pulihkan pilihan terakhir. Nilai lama berupa nama kampus
    // akan otomatis ditulis ulang sebagai slug oleh setCampus().
    let saved = null;
    try { saved = localStorage.getItem(STORAGE_KEY); } catch (e) { /* abaikan */ }

    const initialCampus = findCampus(saved) ?? defaultCampus();
    setCampus(initialCampus, true, false);

    // Kirim event awal setelah seluruh modul di app.js selesai diinisialisasi.
    queueMicrotask(() => dispatchChanged(initialCampus));

    document.addEventListener('click', (e) => {
        const toggle = e.target.closest('[data-campus-toggle]');
        const option = e.target.closest('[data-campus-option]');

        if (toggle) {
            const menu = toggle.closest('[data-campus]').querySelector('[data-campus-menu]');
            const willOpen = menu.classList.contains('hidden');
            closeAll();
            menu.classList.toggle('hidden', !willOpen);
            toggle.setAttribute('aria-expanded', String(willOpen));
            return;
        }

        if (option) setCampus(option);
        closeAll(); // klik opsi atau klik di luar dropdown
    });
}
