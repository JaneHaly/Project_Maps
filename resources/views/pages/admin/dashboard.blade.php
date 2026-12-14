<x-layouts.admin
    title="Dashboard Admin - CampusMap"
    heading="Dashboard"
    description="Selamat datang di area administrasi CampusMap.">

    <section class="rounded-lg border border-border bg-surface p-gutter-lg shadow-sm md:p-section">
        <div class="flex flex-col gap-gutter-sm md:flex-row md:items-start md:justify-between">
            <div class="max-w-2xl">
                <h2 class="font-title text-title-lg text-on-surface">Admin Management CampusMap</h2>
                <p class="mt-gutter-xs text-body-md text-on-surface-muted">
                    Gunakan menu di samping untuk membuka modul pengelolaan data kampus, gedung, fasilitas, dan denah lantai.
                    Perubahan data akan terlihat pada halaman peta dan Indoor Explorer setelah halaman dimuat ulang.
                </p>
            </div>
            <x-ui.badge variant="accent">Internal</x-ui.badge>
        </div>
    </section>

    <section class="flex flex-col gap-gutter-md">
        <h2 class="font-title text-title-md text-on-surface">Modul pengelolaan</h2>

        <div class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2 xl:grid-cols-4">
            @php
                $modules = [
                    ['label' => 'Kampus', 'route' => 'admin.campuses.index', 'icon' => 'graduation-cap', 'text' => 'Lihat data kampus yang tersedia.'],
                    ['label' => 'Gedung', 'route' => 'admin.buildings.index', 'icon' => 'building-2', 'text' => 'Kelola data gedung kampus.'],
                    ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'icon' => 'wifi', 'text' => 'Atur fasilitas tiap gedung.'],
                    ['label' => 'Denah Lantai', 'route' => 'admin.floor-plans.index', 'icon' => 'layers', 'text' => 'Kelola denah per lantai.'],
                ];
            @endphp

            @foreach ($modules as $module)
                <a href="{{ route($module['route']) }}"
                   class="group flex flex-col gap-gutter-sm rounded-lg border border-border bg-surface p-gutter-lg shadow-sm transition-colors duration-state-change hover:border-accent">
                    <span class="flex h-10 w-10 items-center justify-center rounded-md bg-accent-container/60 text-accent">
                        <x-ui.icon :name="$module['icon']" class="w-5 h-5" />
                    </span>
                    <span class="font-title text-title-md text-on-surface group-hover:text-accent">{{ $module['label'] }}</span>
                    <span class="text-body-sm text-on-surface-muted">{{ $module['text'] }}</span>
                </a>
            @endforeach
        </div>
    </section>

    <p class="rounded-md bg-background px-gutter-md py-gutter-sm text-body-sm text-on-surface-muted">
        Catatan: halaman admin belum dilindungi middleware role. Integrasi autentikasi admin akan dilakukan pada tahap berikutnya.
    </p>
</x-layouts.admin>
