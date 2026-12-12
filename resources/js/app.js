//import './bootstrap';
import { renderIcons } from './lib/icons';
import { initCampusSelector } from './modules/campus-selector';
//import { initMapViewport } from './modules/map-viewport';
import { initBuildingSelector } from './modules/building-selector';
import { initLeafletMap } from './modules/leaflet-map';
import { initSidebar } from './modules/sidebar';
import { initSearch } from './modules/search';

//Tunggu sampai browser selesai membaca dan membentuk struktur HTML, baru jalankan kode di dalam fungsi ini.
document.addEventListener('DOMContentLoaded', () => {
    initCampusSelector();
    //initMapViewport();
    // Leaflet lebih dulu agar listener building:selected sudah terpasang
    // ketika Building Selector mengirim pilihan gedung awal.
    initLeafletMap();
    initBuildingSelector();
    initSidebar();
    initSearch();
    renderIcons(); // paling akhir: ubah semua <i data-lucide> menjadi SVG
});
