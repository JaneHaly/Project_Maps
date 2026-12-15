@props([
    'title' => 'Admin Management - CampusMap',
    'heading' => null,
    'description' => null,
])

@php
    $adminNav = [
        ['label' => 'Dashboard',    'route' => 'admin.dashboard',        'match' => 'admin.dashboard',      'icon' => 'layout-dashboard', 'hint' => 'Ringkasan area admin'],
        ['label' => 'Kampus',       'route' => 'admin.campuses.index',   'match' => 'admin.campuses.*',     'icon' => 'graduation-cap',   'hint' => 'Data kampus'],
        ['label' => 'Gedung',       'route' => 'admin.buildings.index',   'match' => 'admin.buildings.*',    'icon' => 'building-2',       'hint' => 'Kelola data gedung'],
        ['label' => 'Fasilitas',    'route' => 'admin.facilities.index',  'match' => 'admin.facilities.*',   'icon' => 'wifi',             'hint' => 'Fasilitas per gedung'],
        ['label' => 'Denah Lantai', 'route' => 'admin.floor-plans.index', 'match' => 'admin.floor-plans.*',  'icon' => 'layers',           'hint' => 'Denah per lantai gedung'],
    ];

    // Wildcard agar menu induk tetap aktif pada halaman turunannya.
    $isActive = fn (array $item) => request()->routeIs($item['match'] ?? $item['route']);
    $itemClass = fn (bool $active) => 'flex items-center gap-gutter-md rounded-md px-gutter-md py-gutter-sm font-label text-label-md transition-colors duration-state-change '
        . ($active ? 'bg-accent-container text-on-accent-container' : 'text-on-surface hover:bg-background');
@endphp

<x-layouts.app :title="$title">
    <div class="flex min-h-dvh flex-col bg-background lg:h-dvh lg:min-h-0 lg:overflow-hidden">

        {{-- Header admin: identitas CampusMap, konsisten dengan header aplikasi. --}}
        <header class="sticky top-0 z-30 flex h-16 shrink-0 items-center justify-between gap-gutter-md border-b border-border bg-surface px-page-margin md:px-gutter-lg lg:px-gutter-xl">
            <div class="flex min-w-0 items-center gap-gutter-md">
                <a href="{{ route('map') }}" class="shrink-0"><x-ui.logo size="sm" /></a>
                <span class="hidden sm:inline-flex"><x-ui.badge variant="accent">Admin</x-ui.badge></span>
                
                <a href="#"
                   {{-- TODO: ganti dengan route tambah admin, misal route('admin.users.create') --}}
                   class="inline-flex h-9 shrink-0 items-center justify-center gap-gutter-xs whitespace-nowrap rounded-md border border-border bg-surface px-gutter-md font-label text-label-md text-primary transition-colors duration-state-change hover:bg-background">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 shrink-0 text-accent" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <line x1="19" x2="19" y1="8" y2="14"/>
                        <line x1="22" x2="16" y1="11" y2="11"/>
                    </svg>
                    <span class="hidden sm:inline leading-none">Tambah Admin</span>
                </a>

            </div>

            <div class="flex items-center gap-gutter-sm">
                <a href="{{ route('map') }}"
                   class="inline-flex h-10 items-center gap-gutter-xs rounded-md border border-border px-gutter-md font-label text-label-md text-primary hover:bg-background">
                    <x-ui.icon name="map" class="w-4 h-4 text-accent" />
                    <span class="hidden sm:inline">Lihat Peta</span>
                </a>

                {{-- Menu admin untuk mobile/tablet. Desktop memakai sidebar. --}}
                <details class="relative lg:hidden">
                    <summary aria-label="Menu admin"
                             class="flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-md border border-border bg-surface text-primary [&::-webkit-details-marker]:hidden">
                        <x-ui.icon name="panel-left-open" class="w-4 h-4" />
                    </summary>
                    <div class="absolute right-0 top-full z-40 mt-gutter-xs w-64 rounded-md border border-border bg-surface p-gutter-xs shadow-lg">
                        <nav aria-label="Navigasi admin mobile" class="flex flex-col gap-gutter-xs">
                            @foreach ($adminNav as $item)
                                @php $active = $isActive($item); @endphp
                                <a href="{{ route($item['route']) }}"
                                   @if ($active) aria-current="page" @endif
                                   class="{{ $itemClass($active) }}">
                                    <x-ui.icon :name="$item['icon']" class="w-4 h-4 shrink-0" />
                                    <span class="min-w-0 flex-1 truncate">{{ $item['label'] }}</span>
                                </a>
                            @endforeach
                            <a href="#"
                               {{-- TODO: ganti dengan route profil admin, misal route('admin.profile') --}}
                               class="{{ $itemClass(false) }} border-t border-border mt-gutter-xs pt-gutter-sm">
                                <x-ui.icon name="user" class="w-4 h-4 shrink-0" />
                                <span class="min-w-0 flex-1 truncate">Profil</span>
                            </a>
                        </nav>
                    </div>
                </details>
            </div>
        </header>

        <div class="flex min-h-0 flex-1 flex-col lg:flex-row">

            {{-- Sidebar desktop. --}}
            <aside class="hidden w-[280px] shrink-0 flex-col border-r border-border bg-surface lg:flex">
                <div class="border-b border-border p-gutter-lg">
                    <p class="font-label text-label-sm uppercase tracking-wide text-on-surface-muted">Admin Management</p>
                    <p class="mt-gutter-xs font-title text-title-lg text-on-surface">CampusMap</p>
                </div>

                <nav aria-label="Navigasi admin" class="flex min-h-0 flex-1 flex-col gap-gutter-xs overflow-y-auto p-gutter-md">
                    @foreach ($adminNav as $item)
                        @php $active = $isActive($item); @endphp
                        <a href="{{ route($item['route']) }}"
                           @if ($active) aria-current="page" @endif
                           class="{{ $itemClass($active) }}">
                            <x-ui.icon :name="$item['icon']" class="w-4 h-4 shrink-0" />
                            <span class="min-w-0 flex-1">
                                <span class="block truncate">{{ $item['label'] }}</span>
                                <span class="block truncate text-body-sm {{ $active ? 'text-on-accent-container/75' : 'text-on-surface-muted' }}">{{ $item['hint'] }}</span>
                            </span>
                        </a>
                    @endforeach
                </nav>

                <div class="border-t border-border p-gutter-md">
                    <a href="#"
                       {{-- TODO: ganti dengan route profil admin, misal route('admin.profile') --}}
                       class="flex items-center gap-gutter-md rounded-md border border-border bg-background px-gutter-md py-gutter-sm font-label text-label-md text-on-surface transition-colors duration-state-change hover:bg-accent-container hover:text-on-accent-container">
                        <x-ui.icon name="user" class="w-4 h-4 shrink-0 text-accent" />
                        <span class="min-w-0 flex-1">
                            <span class="block truncate">Profil</span>
                            <span class="block truncate text-body-sm text-on-surface-muted">Pengaturan akun admin</span>
                        </span>
                    </a>
                </div>
            </aside>

            {{-- Area konten. --}}
            <main class="min-w-0 flex-1 lg:overflow-y-auto">
                <div class="mx-auto flex w-full max-w-6xl flex-col gap-gutter-md p-page-margin md:p-gutter-lg lg:p-gutter-xl">
                    @if ($heading || $description)
                        <div class="flex flex-col gap-gutter-xs">
                            @if ($heading)
                                <h1 class="font-title text-title-lg text-on-surface md:text-headline-md">{{ $heading }}</h1>
                            @endif
                            @if ($description)
                                <p class="text-body-md text-on-surface-muted">{{ $description }}</p>
                            @endif
                        </div>
                    @endif

                    @if (session('status'))
                        <div role="status"
                             class="rounded-md border border-success/30 bg-success-container px-gutter-md py-gutter-sm text-body-sm text-on-success-container">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div role="alert"
                             class="rounded-md border border-error/30 bg-error-container px-gutter-md py-gutter-sm text-body-sm text-on-error-container">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
</x-layouts.app>