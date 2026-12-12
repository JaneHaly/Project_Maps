
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import 'leaflet-routing-machine';
import 'leaflet-routing-machine/dist/leaflet-routing-machine.css';
import { renderIcons } from '../lib/icons';

console.log(
    'Leaflet Routing Machine tersedia:',
    Boolean(L.Routing)
);

// Warna marker berdasarkan konfigurasi tone.
const TONE_COLORS = {
    featured: '#1d4ed8',
    primary: '#2563eb',
    warning: '#d97706',
    success: '#059669',
};
// Label tombol navigasi saat rute belum/tidak aktif.
const NAVIGATION_LABEL_IDLE = 'Navigation';
// Label tombol navigasi saat rute sedang aktif.
const NAVIGATION_LABEL_ACTIVE = 'Stop Navigation';

// Class warna tombol saat navigasi belum/tidak aktif (desain awal).
const NAVIGATION_BUTTON_IDLE_CLASSES = ['bg-primary', 'hover:bg-primary/90'];
// Class warna tombol saat navigasi aktif: merah solid #DC2626.
const NAVIGATION_BUTTON_ACTIVE_CLASSES = ['bg-red-600', 'hover:bg-red-700'];

// Menyimpan lokasi GPS terakhir pengguna.
let userCurrentLocation = null;
// Menyimpan gedung yang sedang dipilih pengguna.
let selectedBuildingId = null;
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

    containers.forEach((container) => {
        const center = mapConfig.center;

        // Membuat peta.
        const map = L.map(container, {
            zoomControl: false,
        }).setView(
            [center.lat, center.lng],
            mapConfig.zoom
        );

        // Memasang layer OpenStreetMap.
        L.tileLayer(mapConfig.tile_url, {
            maxZoom: mapConfig.max_zoom,
            attribution: mapConfig.attribution,
        }).addTo(map);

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
                        building.id === selectedBuildingId
                    ),
                }
            ).addTo(map);

            // Ubah ikon Lucide menjadi SVG.
            renderMarkerIcon(marker);

            // Klik marker akan memilih gedung.
            marker.on('click', () => {
                document.dispatchEvent(
                    new CustomEvent('building:select', {
                        detail: { id: building.id },
                    })
                );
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
                const center = campusCenter(campusSlug);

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

        // Setiap peta (desktop dan mobile) mengikuti pergantian kampus.
        document.addEventListener('campus:changed', (event) => {
            applyCampusFilter(event.detail?.slug);
        });

        if (initialCampusSlug) {
            applyCampusFilter(initialCampusSlug);
        }

        // Ketika gedung dipilih, perbarui marker.
        document.addEventListener('building:selected', (event) => {
            const selectedId = event.detail.id;

            // Simpan ID gedung yang sedang dipilih.
            selectedBuildingId = selectedId;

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
        });

        // Menyesuaikan ukuran peta saat wadah berubah.
        const observer = new ResizeObserver(() => {
            map.invalidateSize();
        });

        observer.observe(container);

        // Simpan objek peta.
        container._leafletMap = map;
    });

    // Menghubungkan tombol zoom dengan Leaflet.

    // Menghubungkan tombol zoom dan GPS dengan Leaflet.
    document.querySelectorAll('[data-map-action]').forEach((button) => {
        button.addEventListener('click', () => {
            const action = button.dataset.mapAction;

            // Cari peta yang sedang terlihat.
            const visibleContainer = [...containers].find(
                (container) => container.getClientRects().length > 0
            );

            const map = visibleContainer?._leafletMap;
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

                        console.log('Lokasi GPS tersimpan:', userCurrentLocation);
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

    // Hentikan navigasi aktif ketika kampus berganti. Marker GPS dan
    // lingkaran akurasi tidak disentuh karena bukan bagian dari rute.
    document.addEventListener('campus:changed', () => {
        stopActiveNavigation();
    });

}


/**
 * Meminta rute pejalan kaki dari backend Laravel.
 */
async function requestWalkingRoute(startLocation, destination) {
    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    if (!csrfToken) {
        throw new Error('CSRF token tidak ditemukan.');
    }

    const response = await fetch('/routing/walking', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify({
            start_lat: startLocation.lat,
            start_lng: startLocation.lng,
            end_lat: Number(destination.lat),
            end_lng: Number(destination.lng),
        }),
    });

    const result = await response.json();

    if (!response.ok) {
        throw new Error(
            result.message || 'Gagal mendapatkan rute pejalan kaki.'
        );
    }

    return result;
}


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
 * Pesan error GPS yang ramah untuk pengguna.
 */
function geolocationErrorMessage(error) {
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
function applyGpsPositionToMap(map, position) {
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

    document.querySelectorAll('[data-leaflet-map]').forEach((container) => {
        const map = container._leafletMap;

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
 * Menghubungkan tombol Navigation / Stop Navigation.
 */
document.addEventListener('DOMContentLoaded', () => {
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

            if (!userCurrentLocation) {
                alert('Silakan tekan tombol GPS terlebih dahulu.');
                return;
            }

            const source = document.getElementById('campusmap-buildings');
            const data = JSON.parse(source.textContent);

            const destination = data.buildings.find(
                (building) => building.id === selectedBuildingId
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
                    userCurrentLocation,
                    destination
                );

                // Kampus berganti saat request berjalan: hasilnya dibuang.
                if (navigationToken !== navigationGeneration) {
                    return;
                }

                console.log('Data rute berhasil diterima:', routeData);

                // Cari peta yang sedang terlihat.
                const containers = [
                    ...document.querySelectorAll('[data-leaflet-map]'),
                ];

                const visibleContainer = containers.find(
                    (container) => container.getClientRects().length > 0
                );

                const activeMap = visibleContainer?._leafletMap;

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
});

