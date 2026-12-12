import L from 'leaflet';
import { renderIcons } from '../../lib/icons';

// Warna marker berdasarkan konfigurasi tone.
const TONE_COLORS = {
    featured: '#1d4ed8',
    primary: '#2563eb',
    warning: '#d97706',
    success: '#059669',
};

/**
 * Membuat tampilan ikon marker menggunakan Lucide.
 */
function createBuildingIcon(building, active = false) {
    const tone = building.marker?.tone || 'primary';
    const color = TONE_COLORS[tone] || TONE_COLORS.primary;
    const iconName = building.marker?.icon || 'map-pin';

    const background = active ? color : '#ffffff';
    const iconColor = active ? '#ffffff' : color;
    const size = active ? 46 : 40;

    return L.divIcon({
        className: 'campus-marker-container',
        html: `
            <div style="
                width: ${size}px;
                height: ${size}px;
                display: flex;
                align-items: center;
                justify-content: center;
                background: ${background};
                color: ${iconColor};
                border: 2px solid ${active ? '#ffffff' : color};
                border-radius: 50%;
                box-shadow: 0 3px 10px rgba(0,0,0,0.25);
                transform: ${active ? 'scale(1.08)' : 'scale(1)'};
                transition: all 0.2s ease;
            ">
                <i data-lucide="${iconName}"
                   style="width: 21px; height: 21px;"></i>
            </div>
        `,
        iconSize: [size, size],
        iconAnchor: [size / 2, size / 2],
    });
}

/**
 * Mengubah placeholder <i data-lucide> di dalam marker menjadi SVG.
 * Marker yang sedang tidak terpasang di peta tidak punya elemen DOM,
 * jadi fungsi ini harus dipanggil lagi setelah marker ditambahkan kembali.
 */
function renderMarkerIcon(marker) {
    const element = marker.getElement();

    if (element) {
        renderIcons(element);
    }
}

/**
 * Membuat layer marker gedung untuk satu instance peta.
 */
export function createBuildingLayer({
    map,
    container,
    buildings,
    mapConfig,
    resolveCampusCenter,
    initialSelectedId,
    onSelectBuilding,
}) {
    // Menyimpan marker berdasarkan ID gedung.
    const markers = new Map();

    buildings.forEach((building) => {
        if (
            !Number.isFinite(Number(building.lat)) ||
            !Number.isFinite(Number(building.lng))
        ) {
            return;
        }

        const marker = L.marker(
            [Number(building.lat), Number(building.lng)],
            {
                icon: createBuildingIcon(
                    building,
                    building.id === initialSelectedId
                ),
            }
        ).addTo(map);

        // Ubah ikon Lucide menjadi SVG.
        renderMarkerIcon(marker);

        // Klik marker akan memilih gedung.
        marker.on('click', () => {
            onSelectBuilding(building.id);
        });

        markers.set(building.id, marker);
    });

    // Kampus yang sedang ditampilkan oleh peta ini.
    let activeCampusSlug = null;

    // Tampilkan hanya marker milik kampus aktif. Layer GPS dan rute
    // tidak disentuh karena dikelola terpisah dari marker gedung.
    const applyCampusFilter = (campusSlug) => {
        if (!campusSlug || campusSlug === activeCampusSlug) return;

        activeCampusSlug = campusSlug;

        const matchingMarkers = [];

        markers.forEach((marker, id) => {
            const building = buildings.find((b) => b.id === id);
            const matches = building?.campus_slug === campusSlug;

            if (matches) {
                matchingMarkers.push(marker);

                if (!map.hasLayer(marker)) {
                    map.addLayer(marker);
                }

                // addLayer membuat ulang elemen marker dari HTML divIcon,
                // sehingga placeholder ikon Lucide perlu dirender lagi.
                renderMarkerIcon(marker);
            } else if (map.hasLayer(marker)) {
                map.removeLayer(marker);
            }
        });

        // Kampus tanpa gedung: pindahkan peta ke pusat kampus yang
        // dipilih agar Kampus B dan C menampilkan area yang benar.
        if (matchingMarkers.length === 0) {
            const center = resolveCampusCenter(campusSlug);

            if (center) {
                map.setView(center, mapConfig.zoom);
            }

            return;
        }

        const bounds = L.latLngBounds(
            matchingMarkers.map((marker) => marker.getLatLng())
        );

        if (bounds.isValid()) {
            if (container.getClientRects().length > 0) {
                map.fitBounds(bounds, {
                    padding: [40, 40],
                    maxZoom: mapConfig.max_zoom,
                });
            } else {
                // Wadah tersembunyi tidak punya ukuran; hindari fitBounds
                // yang bisa menurunkan zoom ke batas minimum.
                map.setView(bounds.getCenter(), mapConfig.zoom);
            }
        }
    };

    const setSelectedBuilding = (selectedId) => {
        markers.forEach((marker, id) => {
            const building = buildings.find((b) => b.id === id);

            if (building) {
                marker.setIcon(
                    createBuildingIcon(
                        building,
                        id === selectedId
                    )
                );

                // Marker yang sedang difilter tidak punya elemen DOM.
                renderMarkerIcon(marker);
            }
        });

        // Geser peta hanya jika wadah sedang terlihat.
        if (container.getClientRects().length > 0) {
            const selected = buildings.find(
                (b) => b.id === selectedId
            );

            if (selected) {
                map.panTo(
                    [Number(selected.lat), Number(selected.lng)],
                    { animate: true, duration: 0.5 }
                );
            }
        }
    };

    return {
        applyCampusFilter,
        setSelectedBuilding,
    };
}
