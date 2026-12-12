
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import 'leaflet-routing-machine';
import 'leaflet-routing-machine/dist/leaflet-routing-machine.css';
import { createBuildingLayer } from './map/building-layer';
import { applyGpsPositionToMap, geolocationErrorMessage, getUserLocation } from './map/geolocation';
import { createMapInstance } from './map/map-instance';
import { initNavigation } from './map/navigation';

console.log(
    'Leaflet Routing Machine tersedia:',
    Boolean(L.Routing)
);

// Menyimpan gedung yang sedang dipilih pengguna.
let selectedBuildingId = null;

/**
 * Menginisialisasi peta dan marker gedung.
 */
export function initLeafletMap() {
    const source = document.getElementById('campusmap-buildings');
    if (!source) return;

    const data = JSON.parse(source.textContent);
    const mapConfig = data.map;
    const buildings = data.buildings || [];

    selectedBuildingId = data.selected_id || null;

    // Kampus aktif sudah ditentukan Campus Selector sebelum modul ini berjalan.
    const initialCampusSlug = document.querySelector(
        '[data-campus-option][data-campus-active="true"]'
    )?.dataset.campusSlug;

    if (!mapConfig) {
        console.error('Konfigurasi peta tidak ditemukan.');
        return;
    }

    // Pusat peta untuk kampus tertentu. Kampus tanpa entri khusus
    // (misalnya Kampus A) memakai pusat default dari konfigurasi.
    const campusCenter = (campusSlug) => {
        const center =
            mapConfig.campus_centers?.[campusSlug] ?? mapConfig.center;
        const lat = Number(center?.lat);
        const lng = Number(center?.lng);

        return Number.isFinite(lat) && Number.isFinite(lng)
            ? [lat, lng]
            : null;
    };

    const containers = document.querySelectorAll('[data-leaflet-map]');

    // Cari peta yang sedang terlihat. Kembalikan null jika tidak ada.
    const getVisibleMap = () => {
        const visibleContainer = [...containers].find(
            (container) => container.getClientRects().length > 0
        );

        return visibleContainer?._leafletMap ?? null;
    };

    containers.forEach((container) => {
        const map = createMapInstance({ container, mapConfig });

        const buildingLayer = createBuildingLayer({
            map,
            container,
            buildings,
            mapConfig,
            resolveCampusCenter: campusCenter,
            initialSelectedId: selectedBuildingId,
            onSelectBuilding: (id) => {
                document.dispatchEvent(
                    new CustomEvent('building:select', {
                        detail: { id },
                    })
                );
            },
        });

        // Setiap peta (desktop dan mobile) mengikuti pergantian kampus.
        document.addEventListener('campus:changed', (event) => {
            buildingLayer.applyCampusFilter(event.detail?.slug);
        });

        if (initialCampusSlug) {
            buildingLayer.applyCampusFilter(initialCampusSlug);
        }

        // Ketika gedung dipilih, perbarui marker.
        document.addEventListener('building:selected', (event) => {
            const selectedId = event.detail.id;

            // Simpan ID gedung yang sedang dipilih.
            selectedBuildingId = selectedId;

            buildingLayer.setSelectedBuilding(selectedId);
        });
    });

    // Menghubungkan tombol zoom dan GPS dengan Leaflet.
    document.querySelectorAll('[data-map-action]').forEach((button) => {
        button.addEventListener('click', () => {
            const action = button.dataset.mapAction;

            // Cari peta yang sedang terlihat.
            const map = getVisibleMap();
            if (!map) return;

            if (action === 'zoom-in') {
                map.zoomIn();
            }

            if (action === 'zoom-out') {
                map.zoomOut();
            }

            // Fitur lokasi pengguna.
            if (action === 'reset') {
                if (!navigator.geolocation) {
                    alert('Browser kamu tidak mendukung GPS.');
                    return;
                }

                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;

                        // Simpan lokasi pengguna dan perbarui marker GPS.
                        applyGpsPositionToMap(map, position);

                        console.log('Lokasi GPS tersimpan:', getUserLocation());
                        // Pindahkan peta ke posisi pengguna.
                        map.flyTo([lat, lng], 18, {
                            animate: true,
                            duration: 1.5,
                        });
                    },
                    (error) => {
                        alert(geolocationErrorMessage(error));
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0,
                    }
                );
            }
        });
    });

    // Navigasi berjalan dikelola modul terpisah. Callback dipakai agar
    // modul navigasi tidak menyimpan salinan state milik facade.
    initNavigation({
        getSelectedBuildingId: () => selectedBuildingId,
        getVisibleMap,
        getMaps: () =>
            [...containers]
                .map((container) => container._leafletMap)
                .filter(Boolean),
    });

}
