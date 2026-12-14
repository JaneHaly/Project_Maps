import L from 'leaflet';

/**
 * Membuat satu instance Leaflet untuk satu container peta.
 * Setiap container (desktop dan mobile) memiliki instance sendiri.
 */
export function createMapInstance({ container, mapConfig }) {
    const center = mapConfig.center;

    // Membuat peta.
    const map = L.map(container, {
        zoomControl: false,
    }).setView([center.lat, center.lng], mapConfig.zoom);

    // Memasang layer OpenStreetMap.
    L.tileLayer(mapConfig.tile_url, {
        maxZoom: mapConfig.max_zoom,
        attribution: mapConfig.attribution,
    }).addTo(map);

    // Menyesuaikan ukuran peta saat wadah berubah.
    const observer = new ResizeObserver(() => {
        map.invalidateSize();
    });

    observer.observe(container);

    // Simpan objek peta pada container agar modul lain bisa menemukannya.
    container._leafletMap = map;

    return map;
}
