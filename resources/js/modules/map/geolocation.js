import L from 'leaflet';

// Menyimpan lokasi GPS terakhir pengguna.
let userCurrentLocation = null;

/**
 * Pesan error GPS yang ramah untuk pengguna.
 */
export function geolocationErrorMessage(error) {
    if (error?.code === 1) {
        return 'Izin lokasi ditolak. Izinkan akses lokasi di browser.';
    }

    if (error?.code === 2) {
        return 'Lokasi perangkat tidak tersedia.';
    }

    if (error?.code === 3) {
        return 'Permintaan lokasi terlalu lama.';
    }

    return 'Gagal mendapatkan lokasi.';
}

/**
 * Terapkan posisi GPS ke marker dan lingkaran akurasi pada satu peta.
 * userCurrentLocation selalu diperbarui agar navigasi memakai posisi terbaru.
 */
export function applyGpsPositionToMap(map, position) {
    if (!map || !position?.coords) return;

    const lat = Number(position.coords.latitude);
    const lng = Number(position.coords.longitude);

    if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;

    const accuracy = Number(position.coords.accuracy);
    const radius = Number.isFinite(accuracy) ? accuracy : 0;

    userCurrentLocation = L.latLng(lat, lng);

    // Buat atau perbarui titik biru lokasi pengguna.
    if (!map._userLocationMarker) {
        map._userLocationMarker = L.circleMarker([lat, lng], {
            radius: 9,
            color: '#ffffff',
            weight: 3,
            fillColor: '#2563eb',
            fillOpacity: 1,
        }).addTo(map);
    } else {
        map._userLocationMarker.setLatLng([lat, lng]);
    }

    // Buat atau perbarui lingkaran akurasi GPS.
    if (!map._userAccuracyCircle) {
        map._userAccuracyCircle = L.circle([lat, lng], {
            radius,
            color: '#2563eb',
            weight: 1,
            fillColor: '#2563eb',
            fillOpacity: 0.1,
        }).addTo(map);
    } else {
        map._userAccuracyCircle.setLatLng([lat, lng]);
        map._userAccuracyCircle.setRadius(radius);
    }
}

/**
 * Mengambil lokasi GPS terakhir yang tersimpan.
 */
export function getUserLocation() {
    return userCurrentLocation;
}
