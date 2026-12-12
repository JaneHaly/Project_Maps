import L from 'leaflet';
import {
    applyGpsPositionToMap,
    geolocationErrorMessage,
    getUserLocation,
} from './geolocation';
import { requestWalkingRoute } from './routing-api';

// Label tombol navigasi saat rute belum/tidak aktif.
const NAVIGATION_LABEL_IDLE = 'Navigation';
// Label tombol navigasi saat rute sedang aktif.
const NAVIGATION_LABEL_ACTIVE = 'Stop Navigation';

// Class warna tombol saat navigasi belum/tidak aktif (desain awal).
const NAVIGATION_BUTTON_IDLE_CLASSES = ['bg-primary', 'hover:bg-primary/90'];
// Class warna tombol saat navigasi aktif: merah solid #DC2626.
const NAVIGATION_BUTTON_ACTIVE_CLASSES = ['bg-red-600', 'hover:bg-red-700'];

// Mencegah dua permintaan rute berjalan bersamaan dari tombol mana pun.
let navigationRequestInFlight = false;
// Menandai generasi navigasi agar hasil lama diabaikan setelah kampus berganti.
let navigationGeneration = 0;
// Status navigasi eksplisit: true saat rute aktif dan GPS berkala berjalan.
let isNavigating = false;
// ID watchPosition GPS yang sedang aktif (null jika tidak ada).
let navigationWatchId = null;
// Mencegah alert error GPS berulang selama satu sesi navigasi.
let navigationGpsErrorShown = false;

// Callback dari facade. Tidak menyimpan salinan state milik facade.
let dependencies = {
    getSelectedBuildingId: () => null,
    getVisibleMap: () => undefined,
    getMaps: () => [],
};

// Listener hanya dipasang sekali meskipun initLeafletMap dipanggil ulang.
let initialized = false;

/**
 * Mengubah label semua tombol navigasi (desktop & mobile) sekaligus.
 */
function setNavigationButtonsLabel(label) {
    document.querySelectorAll('[data-start-navigation]').forEach((button) => {
        const span = button.querySelector('span');

        if (span) {
            span.textContent = label;
        }
    });
}


/**
 * Mengubah status aktif/nonaktif semua tombol navigasi sekaligus.
 */
function setNavigationButtonsDisabled(disabled) {
    document.querySelectorAll('[data-start-navigation]').forEach((button) => {
        button.disabled = disabled;
    });
}


/**
 * Mengubah warna semua tombol navigasi sekaligus.
 * active = true -> merah solid; active = false -> warna desain awal.
 */
function setNavigationButtonsColor(active) {
    document.querySelectorAll('[data-start-navigation]').forEach((button) => {
        NAVIGATION_BUTTON_IDLE_CLASSES.forEach((className) => {
            button.classList.toggle(className, !active);
        });

        NAVIGATION_BUTTON_ACTIVE_CLASSES.forEach((className) => {
            button.classList.toggle(className, active);
        });
    });
}


/**
 * Mulai pembaruan GPS berkala selama navigasi aktif.
 * watchPosition tidak memicu permintaan rute baru; hanya memperbarui marker.
 */
function startNavigationWatch(map) {
    if (!navigator.geolocation) return;

    // Pastikan tidak ada watch ganda.
    stopNavigationWatch();

    navigationGpsErrorShown = false;

    try {
        navigationWatchId = navigator.geolocation.watchPosition(
            (position) => {
                if (!isNavigating) return;

                applyGpsPositionToMap(map, position);
            },
            (error) => {
                if (!isNavigating) return;

                console.error('Pembaruan GPS navigasi gagal:', error);

                // Tampilkan sekali agar alert tidak berulang setiap update gagal.
                if (!navigationGpsErrorShown) {
                    navigationGpsErrorShown = true;
                    alert(geolocationErrorMessage(error));
                }
            },
            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0,
            }
        );
    } catch (error) {
        console.error('Gagal memulai pembaruan GPS:', error);
        navigationWatchId = null;
    }
}


/**
 * Hentikan pembaruan GPS berkala tanpa menyentuh marker terakhir.
 */
function stopNavigationWatch() {
    if (navigationWatchId === null) return;

    if (navigator.geolocation) {
        navigator.geolocation.clearWatch(navigationWatchId);
    }

    navigationWatchId = null;
}


/**
 * Menghentikan navigasi aktif: hentikan GPS, hapus garis rute, pulihkan tombol.
 * Layer GPS (_userLocationMarker/_userAccuracyCircle) sengaja tidak diubah.
 */
function stopActiveNavigation() {
    // Hasil request yang masih berjalan tidak boleh menggambar rute baru.
    navigationGeneration += 1;

    // Hentikan pembaruan GPS berkala.
    stopNavigationWatch();

    isNavigating = false;

    dependencies.getMaps().forEach((map) => {
        if (map?._walkingRouteLayer) {
            map.removeLayer(map._walkingRouteLayer);
            map._walkingRouteLayer = null;
        }
    });

    setNavigationButtonsDisabled(false);
    setNavigationButtonsLabel(NAVIGATION_LABEL_IDLE);
    setNavigationButtonsColor(false);
}


/**
 * Menginisialisasi navigasi berjalan dan menghubungkan tombol
 * Navigation / Stop Navigation.
 *
 * getSelectedBuildingId, getVisibleMap, dan getMaps adalah callback ke facade
 * agar modul ini tidak menyimpan salinan state milik facade.
 */
export function initNavigation({
    getSelectedBuildingId,
    getVisibleMap,
    getMaps,
}) {
    // Selalu perbarui callback agar tetap menunjuk state facade terbaru.
    dependencies = {
        getSelectedBuildingId,
        getVisibleMap,
        getMaps,
    };

    // Jangan pasang listener ganda saat inisialisasi diulang.
    if (initialized) return;
    initialized = true;

    // Hentikan navigasi aktif ketika kampus berganti. Marker GPS dan
    // lingkaran akurasi tidak disentuh karena bukan bagian dari rute.
    document.addEventListener('campus:changed', () => {
        stopActiveNavigation();
    });

    const navigationButtons = document.querySelectorAll(
        '[data-start-navigation]'
    );

    navigationButtons.forEach((navigationButton) => {
        navigationButton.addEventListener('click', async () => {
            // Saat navigasi aktif, tombol yang sama berfungsi sebagai Stop.
            if (isNavigating) {
                stopActiveNavigation();
                return;
            }

            // Cegah permintaan rute kedua selama permintaan pertama berjalan.
            if (navigationRequestInFlight) {
                return;
            }

            if (!getUserLocation()) {
                alert('Silakan tekan tombol GPS terlebih dahulu.');
                return;
            }

            const source = document.getElementById('campusmap-buildings');
            const data = JSON.parse(source.textContent);

            const destination = data.buildings.find(
                (building) =>
                    building.id === dependencies.getSelectedBuildingId()
            );

            if (!destination) {
                alert('Gedung tujuan tidak ditemukan.');
                return;
            }

            const navigationToken = navigationGeneration;

            try {
                // Kunci bersama: hanya satu permintaan rute pada satu waktu.
                navigationRequestInFlight = true;
                setNavigationButtonsDisabled(true);
                setNavigationButtonsLabel('Mencari rute...');

                const routeData = await requestWalkingRoute(
                    getUserLocation(),
                    destination
                );

                // Kampus berganti saat request berjalan: hasilnya dibuang.
                if (navigationToken !== navigationGeneration) {
                    return;
                }

                console.log('Data rute berhasil diterima:', routeData);

                // Cari peta yang sedang terlihat.
                const activeMap = dependencies.getVisibleMap();

                if (!activeMap) {
                    throw new Error('Peta yang aktif tidak ditemukan.');
                }

                // Pastikan data GeoJSON memiliki fitur rute.
                if (!routeData.features || routeData.features.length === 0) {
                    throw new Error('Data rute tidak memiliki jalur.');
                }

                // Hapus garis rute sebelumnya jika ada.
                if (activeMap._walkingRouteLayer) {
                    activeMap.removeLayer(activeMap._walkingRouteLayer);
                }

                // Gambar garis rute baru.
                activeMap._walkingRouteLayer = L.geoJSON(routeData, {
                    style: {
                        color: '#2563eb',
                        weight: 6,
                        opacity: 0.85,
                    },
                }).addTo(activeMap);

                // Arahkan tampilan peta agar seluruh rute terlihat.
                const routeBounds = activeMap._walkingRouteLayer.getBounds();

                if (routeBounds.isValid()) {
                    activeMap.fitBounds(routeBounds, {
                        padding: [40, 40],
                    });
                }

                console.log('Garis rute berhasil ditampilkan.');

                // Navigasi aktif: kunci status, ubah label, dan mulai GPS berkala.
                isNavigating = true;
                setNavigationButtonsDisabled(false);
                setNavigationButtonsLabel(NAVIGATION_LABEL_ACTIVE);
                setNavigationButtonsColor(true);
                startNavigationWatch(activeMap);

                // Tampilkan ringkasan jarak & waktu dari GraphHopper (jika tersedia).
                const routeProps = routeData.features[0].properties || {};
                const distance = routeProps.distance
                    ? `${(routeProps.distance / 1000).toFixed(1)} km`
                    : null;
                const duration = routeProps.duration
                    ? `${Math.max(1, Math.round(routeProps.duration / 60))} menit`
                    : null;
                const summary = [distance, duration]
                    .filter(Boolean)
                    .join(' · ');

                alert(
                    summary
                        ? `Rute berhasil ditampilkan (${summary}).`
                        : 'Rute berhasil ditampilkan di peta!'
                );
            } catch (error) {
                // Error dari request lama diabaikan jika kampus sudah berganti.
                if (navigationToken === navigationGeneration) {
                    console.error('Kesalahan navigasi:', error);
                    alert(error.message);
                }
            } finally {
                // Selalu lepaskan kunci, baik sukses maupun gagal.
                navigationRequestInFlight = false;

                // Jangan menimpa label Stop Navigation saat rute berhasil aktif.
                if (!isNavigating) {
                    setNavigationButtonsDisabled(false);
                    setNavigationButtonsLabel(NAVIGATION_LABEL_IDLE);
                    setNavigationButtonsColor(false);
                }
            }
        });
    });
}
