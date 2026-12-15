
import { renderIcons } from '../lib/icons';

/**
 * Mengatur pemilihan gedung.
 * Memperbarui kartu detail dan memberi tahu Leaflet
 * ketika pengguna memilih gedung.
 */
export function initBuildingSelector() {
    const source = document.getElementById('campusmap-buildings');
    if (!source) return;

    const data = JSON.parse(source.textContent);
    const buildings = data.buildings;

    // Mencari data gedung berdasarkan ID.
    const findBuilding = (id) =>
        buildings.find((building) => building.id === id);

    const detailCards = () => document.querySelectorAll('[data-detail-card]');

    const showDetail = () => {
        detailCards().forEach((card) => card.classList.remove('hidden'));
    };

    const hideDetail = () => {
        detailCards().forEach((card) => card.classList.add('hidden'));
    };

    // Render fasilitas milik gedung terpilih ke semua varian detail card.
    const renderFacilities = (facilities) => {
        document.querySelectorAll('[data-detail="facilities"]').forEach((container) => {
            container.replaceChildren();

            if (!Array.isArray(facilities) || facilities.length === 0) {
                const empty = document.createElement('p');
                empty.className = 'text-body-sm text-on-surface-muted';
                empty.textContent = 'Belum ada fasilitas tersedia.';
                container.appendChild(empty);
                return;
            }

            facilities.forEach((facility) => {
                const chip = document.createElement('span');
                chip.className = 'inline-flex items-center gap-gutter-xs rounded-sm bg-background px-gutter-sm py-gutter-xs text-body-sm text-on-surface';

                const icon = document.createElement('i');
                icon.setAttribute('data-lucide', facility.icon || 'building-2');
                icon.className = 'w-4 h-4 text-primary';

                const label = document.createElement('span');
                label.textContent = facility.label ?? '';

                chip.append(icon, label);
                container.appendChild(chip);
            });

            renderIcons(container);
        });
    };

    // Memperbarui informasi pada kartu detail.
    const updateDetail = (building) => {
        showDetail();

        const setText = (key, value) => {
            document.querySelectorAll(`[data-detail="${key}"]`)
                .forEach((el) => {
                    el.textContent = value ?? '';
                });
        };

        setText('title', building.name);
        setText('campus', building.meta_detail);
        renderFacilities(building.facilities);

        document.querySelectorAll('[data-detail="photo"]')
            .forEach((img) => {
                img.src = building.photo_url;
                img.alt = building.name;
            });

        updateIndoorLinks(building);
    };

    // Tautan Indoor Explorer membawa kampus & gedung yang sedang dipilih.
    const updateIndoorLinks = (building) => {
        document.querySelectorAll('[data-detail="indoor"]').forEach((link) => {
            const base = link.dataset.indoorBase;
            if (!base) return;

            const url = new URL(base, window.location.origin);
            url.searchParams.delete('campus');
            url.searchParams.delete('building');
            url.searchParams.delete('floor');

            if (building.campus_slug) url.searchParams.set('campus', building.campus_slug);
            if (building.id) url.searchParams.set('building', building.id);

            link.setAttribute('href', url.pathname + url.search);
        });
    };

    // Mengatur tampilan kartu sidebar desktop yang aktif.
    const updateActiveCard = (selectedId) => {
        document.querySelectorAll('[data-sidebar-card][data-card-scope="desktop"]')
            .forEach((card) => {
                const active = card.dataset.selectBuilding === selectedId;

                card.classList.toggle('border-accent', active);
                card.classList.toggle('shadow-sm', active);
                card.classList.toggle('border-border', !active);
            });
    };

    // Tidak ada gedung terpilih: sembunyikan detail dan bersihkan selection.
    const clearSelection = () => {
        updateActiveCard(null);
        hideDetail();

        document.querySelectorAll('[data-detail]').forEach((el) => {
            if (el.tagName === 'IMG') {
                el.removeAttribute('src');
                el.alt = '';
            } else {
                el.textContent = '';
            }
        });

        document.dispatchEvent(
            new CustomEvent('building:selected', {
                detail: { id: null, building: null },
            })
        );
    };

    // Satu fungsi untuk semua cara memilih gedung.
    const selectBuilding = (id) => {
        const building = findBuilding(id);
        if (!building) return;

        updateDetail(building);
        updateActiveCard(id);

        document.dispatchEvent(
            new CustomEvent('building:selected', {
                detail: { id, building },
            })
        );
    };

    const firstBuildingOfCampus = (slug) =>
        buildings.find((building) => building.campus_slug === slug) ?? null;

    // Ikuti kampus aktif: pilih gedung pertama, atau kosongkan selection.
    const applyCampus = (slug) => {
        const building = firstBuildingOfCampus(slug);

        if (building) {
            selectBuilding(building.id);
        } else {
            clearSelection();
        }
    };

    // Klik kartu gedung di sidebar.
    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-select-building]');
        if (!trigger) return;

        selectBuilding(trigger.dataset.selectBuilding);
    });

    // Pemilihan gedung dari marker Leaflet.
    document.addEventListener('building:select', (event) => {
        selectBuilding(event.detail.id);
    });

    // Pergantian kampus dari Campus Selector.
    document.addEventListener('campus:changed', (event) => {
        applyCampus(event.detail?.slug);
    });

    // Sinkronisasi awal: jangan memilih gedung dari kampus lain.
    const initialCampusSlug = document.querySelector(
        '[data-campus-option][data-campus-active="true"]'
    )?.dataset.campusSlug;

    if (initialCampusSlug) {
        applyCampus(initialCampusSlug);
    } else {
        selectBuilding(data.selected_id);
    }
}
