import { renderIcons } from './lib/icons';
import { initCampusSelector } from './modules/campus-selector';
import { initIndoorCampusNavigation, syncIndoorCampusFromUrl } from './modules/indoor-campus';
import { initIndoorPlanViewer } from './modules/indoor-plan-viewer';
import { initBuildingSelector } from './modules/building-selector';
import { initLeafletMap } from './modules/leaflet-map';
import { initSidebar } from './modules/sidebar';
import { initSearch } from './modules/search';

//Tunggu sampai browser selesai membaca dan membentuk struktur HTML, baru jalankan kode di dalam fungsi ini.
document.addEventListener('DOMContentLoaded', () => {
    syncIndoorCampusFromUrl();
    initCampusSelector();
    // Indoor memakai event campus:changed untuk memuat kampus yang dipilih.
    initIndoorCampusNavigation();
    // Zoom/pan hanya aktif di halaman Indoor yang memiliki area denah.
    initIndoorPlanViewer();
    // Leaflet lebih dulu agar listener building:selected sudah terpasang
    // ketika Building Selector mengirim pilihan gedung awal.
    initLeafletMap();
    initBuildingSelector();
    initSidebar();
    initSearch();
    renderIcons(); // paling akhir: ubah semua <i data-lucide> menjadi SVG
});
