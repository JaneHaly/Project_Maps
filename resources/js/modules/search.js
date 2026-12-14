// Satu-satunya sumber kata kunci pencarian untuk desktop dan mobile.
let query = '';

export function initSearch() {
    // Form pencarian belum mengirim ke server -> cegah reload halaman
    document.addEventListener('submit', (e) => {
        if (e.target.matches('form[role="search"]')) e.preventDefault();
    });

    const inputs = [...document.querySelectorAll('[data-search-input]')];
    if (!inputs.length) return;

    const emptyState = document.querySelector('[data-sidebar-empty]');
    const emptyMessage = emptyState?.querySelector('[data-sidebar-empty-message]') ?? emptyState;

    const mobileEmptyState = document.querySelector('[data-location-empty]');
    const mobileEmptyMessage = mobileEmptyState?.querySelector('[data-location-empty-message]') ?? mobileEmptyState;

    const mobilePanel = document.querySelector('[data-location-panel]');
    const mobileSearch = document.querySelector('[data-location-search]');

    const showMobilePanel = () => mobilePanel?.classList.remove('hidden');
    const hideMobilePanel = () => mobilePanel?.classList.add('hidden');

    // Kampus aktif dibaca dari opsi yang ditandai Campus Selector.
    const activeCampusSlug = () =>
        document.querySelector('[data-campus-option][data-campus-active="true"]')
            ?.dataset.campusSlug ?? '';

    // Samakan nilai seluruh input dengan state tanpa memicu event input.
    const syncInputs = (value) => {
        inputs.forEach((input) => {
            if (input.value !== value) input.value = value;
        });
    };

    const collator = new Intl.Collator('id', { sensitivity: 'base' });

    // Urutkan tiap daftar di container-nya sendiri. Kartu desktop dipindahkan
    // langsung; item mobile dipindahkan bersama wrapper <li>-nya.
    const sortCards = () => {
        const groups = new Map();

        document.querySelectorAll('[data-sidebar-card][data-card-scope]').forEach((card) => {
            const container = card.closest('[data-card-container]');
            if (!container) return;

            if (!groups.has(container)) groups.set(container, []);

            groups.get(container).push({
                card,
                wrapper: card.dataset.cardScope === 'mobile' ? card.closest('li') : card,
            });
        });

        groups.forEach((entries, container) => {
            const sortable = entries.filter(({ wrapper }) =>
                wrapper && wrapper.parentElement === container
            );

            if (sortable.length < 2) return;

            const sorted = [...sortable].sort((a, b) =>
                collator.compare(
                    a.card.dataset.buildingName ?? '',
                    b.card.dataset.buildingName ?? ''
                )
            );

            const orderChanged = sorted.some(
                (entry, index) => entry.wrapper !== sortable[index].wrapper
            );

            if (orderChanged) {
                sorted.forEach(({ wrapper }) => container.appendChild(wrapper));
            }
        });

        // Empty state desktop tetap berada di akhir daftar kartu desktop.
        if (emptyState?.parentElement && emptyState.parentElement.lastElementChild !== emptyState) {
            emptyState.parentElement.appendChild(emptyState);
        }
    };

    /**
     * Satu-satunya tempat yang menyembunyikan kartu sidebar.
     * Kartu tampil hanya jika kampusnya cocok DAN namanya cocok dengan state keyword.
     */
    const applySidebarFilters = () => {
        const campusSlug = activeCampusSlug();
        const keyword = query.trim().toLowerCase();

        sortCards();

        let visibleDesktopCount = 0;
        let campusHasDesktopBuildings = false;
        let visibleMobileCount = 0;
        let campusHasMobileBuildings = false;

        document.querySelectorAll('[data-sidebar-card]').forEach((card) => {
            const cardCampusSlug = card.dataset.campusSlug ?? '';
            const campusMatches = campusSlug === '' || cardCampusSlug === campusSlug;
            const nameMatches =
                keyword === '' ||
                (card.dataset.buildingName ?? '').toLowerCase().includes(keyword);
            const visible = campusMatches && nameMatches;

            card.classList.toggle('hidden', !visible);

            // Hitung tiap scope secara terpisah agar empty state desktop dan
            // mobile memakai jumlah kartunya masing-masing.
            const scope = card.dataset.cardScope;

            if (scope === 'desktop') {
                if (campusMatches) campusHasDesktopBuildings = true;
                if (visible) visibleDesktopCount += 1;
            } else if (scope === 'mobile') {
                if (campusMatches) campusHasMobileBuildings = true;
                if (visible) visibleMobileCount += 1;
            }
        });

        if (emptyState) {
            emptyState.classList.toggle('hidden', visibleDesktopCount > 0);

            if (emptyMessage && visibleDesktopCount === 0) {
                emptyMessage.textContent = campusHasDesktopBuildings
                    ? 'Gedung tidak ditemukan.'
                    : 'Belum ada gedung di kampus ini.';
            }
        }

        if (mobileEmptyState) {
            mobileEmptyState.classList.toggle('hidden', visibleMobileCount > 0);

            if (mobileEmptyMessage && visibleMobileCount === 0) {
                mobileEmptyMessage.textContent = campusHasMobileBuildings
                    ? 'Gedung tidak ditemukan.'
                    : 'Belum ada gedung di kampus ini.';
            }
        }
    };

    // Satu handler untuk event input dan search (tombol clear bawaan browser).
    const handleQueryChange = (event) => {
        const value = event.target.value;

        // Event search sering menyusul input dengan nilai yang sama.
        if (value === query) return;

        query = value;
        syncInputs(query);
        applySidebarFilters();

        // Ketikan pada search mobile memastikan panel tetap terlihat.
        if (mobileSearch?.contains(event.target)) showMobilePanel();
    };

    const selectFirstVisibleResult = (input) => {
        const scope = mobileSearch?.contains(input) ? 'mobile' : 'desktop';
        const container = document.querySelector(`[data-card-container="${scope}"]`);
        if (!container) return;

        const firstVisible = [...container.querySelectorAll('[data-sidebar-card]')]
            .find((card) => !card.classList.contains('hidden'));

        // Reuse mekanisme klik yang sudah dipakai building-selector.js.
        firstVisible?.click();
    };

    inputs.forEach((input) => {
        input.addEventListener('input', handleQueryChange);
        input.addEventListener('search', handleQueryChange);
        input.addEventListener('keydown', (event) => {
            if (event.key !== 'Enter' || event.isComposing) return;

            event.preventDefault();
            selectFirstVisibleResult(input);
        });
    });

    // Panel hanya dibuka dari search mobile agar perilaku desktop tidak berubah.
    mobileSearch?.addEventListener('focusin', showMobilePanel);
    mobileSearch?.addEventListener('click', showMobilePanel);

    // Klik di luar search/panel menutup panel; klik di dalam panel tidak dianggap luar.
    document.addEventListener('click', (event) => {
        if (!mobilePanel || mobilePanel.classList.contains('hidden')) return;

        const insideSearch = event.target.closest?.('[data-location-search]');
        const insidePanel = event.target.closest?.('[data-location-panel]');

        if (!insideSearch && !insidePanel) hideMobilePanel();
    });

    // Pemilihan gedung dari hasil, marker, atau perubahan kampus menutup panel.
    document.addEventListener('building:selected', (event) => {
        if (event.detail?.id) hideMobilePanel();
    });

    document.addEventListener('campus:changed', applySidebarFilters);

    // Inisialisasi: ambil nilai yang sudah ada (jika ada), samakan input,
    // lalu jalankan filter awal.
    query = inputs.find((input) => input.value !== '')?.value ?? '';
    syncInputs(query);
    applySidebarFilters();
}
