{{-- Panel lokasi populer (mobile): daftar gedung sidebar kampus aktif.
     Item memakai [data-sidebar-card] agar search.js ikut memfilter kampus dan keyword. --}}
@props(['buildings' => [], 'activeCampusSlug' => ''])

@php
    // Sembunyikan kampus lain sejak render awal; search.js tetap mengatur ulang
    // visibilitas dan urutan A-Z setelah halaman dimuat.
    $activeCampusSlug = (string) $activeCampusSlug;
@endphp

<section data-location-panel aria-labelledby="mobile-location-title"
         class="hidden pointer-events-auto max-h-[30dvh] flex flex-col bg-surface/95 backdrop-blur-md border border-border rounded-lg shadow-sm overflow-hidden">
    <h2 id="mobile-location-title"
        class="shrink-0 px-gutter-md pt-gutter-md pb-gutter-xs font-label text-label-md uppercase tracking-wide text-on-surface-muted">
        LOKASI POPULER
    </h2>

    {{-- flex-1 + min-h-0: hanya daftar ini yang scroll di dalam batas tinggi panel. --}}
    <ul data-card-container="mobile" class="flex-1 min-h-0 overflow-y-auto no-scrollbar flex flex-col p-gutter-xs">
        @foreach ($buildings as $building)
            <li>
                <button type="button"
                        data-location-item
                        data-sidebar-card
                        data-card-scope="mobile"
                        data-select-building="{{ $building['id'] }}"
                        data-campus-slug="{{ $building['campus_slug'] ?? '' }}"
                        data-campus-id="{{ $building['campus_id'] ?? '' }}"
                        data-building-name="{{ $building['name'] }}"
                        class="w-full cursor-pointer rounded-md flex items-center gap-gutter-sm px-gutter-sm py-gutter-sm text-left hover:bg-background transition-colors duration-state-change {{ $activeCampusSlug !== '' && ($building['campus_slug'] ?? '') !== $activeCampusSlug ? 'hidden' : '' }}">
                    <span class="w-8 h-8 rounded-sm bg-accent-container/60 text-accent flex items-center justify-center shrink-0">
                        <x-ui.icon name="building-2" class="w-4 h-4" />
                    </span>
                    <span class="font-label text-label-lg text-on-surface truncate">{{ $building['name'] }}</span>
                </button>
            </li>
        @endforeach
    </ul>

    {{-- Ditampilkan oleh search.js saat kampus aktif kosong atau tidak ada hasil.
         Berada di luar <ul> agar tidak ikut area scroll daftar. --}}
    <div data-location-empty class="hidden shrink-0 py-gutter-xl text-center">
        <p data-location-empty-message class="text-body-md text-on-surface-muted">Gedung tidak ditemukan.</p>
    </div>
</section>
