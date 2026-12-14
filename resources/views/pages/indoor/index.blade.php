@php
    $activeCampus = $selected_campus;
    $selectedBuilding = $selected_building;
    $selectedFloorNumber = $selected_floor;
    $campusSlug = $activeCampus['slug'] ?? '';

    $emptyMessage = match ($building_state ?? 'no_selection') {
        'campus_empty' => 'Belum ada denah lantai tersedia untuk kampus ini.',
        'no_floor_plan' => 'Denah lantai belum tersedia.',
        default => 'Silakan pilih gedung terlebih dahulu.',
    };
@endphp

<x-layouts.app title="CampusMap - Indoor Explorer">

    <div class="flex min-h-dvh flex-col bg-background md:h-dvh md:min-h-0 md:overflow-hidden"
         data-indoor-page
         data-indoor-campus="{{ $campusSlug }}">

        {{-- Header utama (desktop/tablet). --}}
        <x-navigation.desktop-header :campuses="$campuses" :current="$activeCampus" />

        {{-- Header khusus mobile: logo dan dropdown kampus yang sama dengan Maps. --}}
        <header class="sticky top-0 z-30 flex h-16 shrink-0 items-center justify-between gap-gutter-sm border-b border-border bg-surface px-page-margin md:hidden">
            <a href="{{ route('map') }}" class="shrink-0"><x-ui.logo size="sm" /></a>
            <x-ui.campus-dropdown variant="mobile" :campuses="$campuses" :current="$activeCampus" />
        </header>

        {{-- Padding bawah hanya untuk mobile: ruang bottom navigation (64px)
             + safe area + jarak aman. Pada md ke atas bottom nav disembunyikan. --}}
        <div class="flex min-h-0 flex-1 flex-col pb-[calc(64px+env(safe-area-inset-bottom)+12px)] short-mobile:pb-[calc(64px+env(safe-area-inset-bottom)+4px)] md:pb-0 lg:flex-row">

            {{-- Sidebar (desktop): informasi gedung dan daftar gedung. --}}
            <aside class="hidden w-[320px] shrink-0 flex-col border-r border-border bg-surface lg:flex lg:w-[360px]">
                <div class="flex flex-col gap-gutter-md border-b border-border p-gutter-lg">
                    <div class="flex flex-col gap-gutter-xs">
                        <h1 class="font-title text-title-lg text-on-surface">Indoor Explorer</h1>
                        <p class="text-body-sm text-on-surface-muted">
                            {{ $activeCampus['name'] ?? 'Kampus belum tersedia' }}
                        </p>
                    </div>

                    <x-indoor.building-info :building="$selectedBuilding" :campus="$activeCampus" />
                </div>

                <div class="flex min-h-0 flex-1 flex-col gap-gutter-xs overflow-y-auto p-gutter-md">
                    <p class="px-gutter-sm py-gutter-xs font-label text-label-sm uppercase tracking-wide text-on-surface-muted">
                        Daftar gedung
                    </p>

                    @forelse ($buildings as $building)
                        @php $isActive = $building['slug'] === ($selected_id ?? null); @endphp
                        <a href="{{ route('indoor', ['campus' => $campusSlug, 'building' => $building['slug']]) }}"
                           @if ($isActive) aria-current="true" @endif
                           class="flex items-center gap-gutter-md rounded-md border px-gutter-md py-gutter-sm transition-colors duration-state-change {{ $isActive ? 'border-accent bg-accent-container/50' : 'border-transparent hover:border-border hover:bg-background' }}">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-sm {{ $isActive ? 'bg-accent text-on-accent' : 'bg-surface-subtle text-primary' }}">
                                <x-ui.icon name="building-2" class="h-4 w-4" />
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate font-label text-label-md text-on-surface">{{ $building['name'] }}</span>
                                <span class="block text-body-sm text-on-surface-muted">
                                    {{ count($building['floors'] ?? []) }} lantai
                                </span>
                            </span>
                        </a>
                    @empty
                        <p class="rounded-md bg-background px-gutter-md py-gutter-lg text-center text-body-sm text-on-surface-muted">
                            Belum ada gedung dengan denah pada kampus ini.
                        </p>
                    @endforelse
                </div>
            </aside>

            {{-- Panel mobile/tablet: dropdown gedung dan informasi gedung terpilih.
                 Dipakai sampai lg agar area denah di 768-1023px tidak menyempit. --}}
            <section class="flex flex-col gap-gutter-md px-page-margin pt-gutter-md short-mobile:gap-gutter-sm short-mobile:pt-gutter-sm lg:hidden">
                <div class="flex items-center justify-between gap-gutter-sm tiny:hidden">
                    <h1 class="font-title text-title-lg text-on-surface">Indoor Explorer</h1>
                    <span class="text-body-sm text-on-surface-muted">{{ $activeCampus['name'] ?? '' }}</span>
                </div>

                <details class="relative">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-gutter-sm rounded-md border border-border bg-surface px-gutter-md py-gutter-sm short-mobile:py-gutter-xs [&::-webkit-details-marker]:hidden">
                        <span class="flex min-w-0 items-center gap-gutter-sm">
                            <x-ui.icon name="building-2" class="h-4 w-4 shrink-0 text-accent" />
                            <span class="truncate font-label text-label-md text-on-surface">
                                {{ $selectedBuilding['name'] ?? 'Pilih gedung' }}
                            </span>
                        </span>
                        <x-ui.icon name="chevron-down" class="h-4 w-4 shrink-0 text-on-surface-muted" />
                    </summary>

                    <div class="absolute left-0 right-0 top-full z-30 mt-gutter-xs max-h-64 overflow-y-auto rounded-md border border-border bg-surface p-gutter-xs shadow-lg">
                        @forelse ($buildings as $building)
                            @php $isActive = $building['slug'] === ($selected_id ?? null); @endphp
                            <a href="{{ route('indoor', ['campus' => $campusSlug, 'building' => $building['slug']]) }}"
                               @if ($isActive) aria-current="true" @endif
                               class="flex items-center justify-between gap-gutter-sm rounded-sm px-gutter-md py-gutter-sm font-label text-label-md {{ $isActive ? 'bg-accent-container/60 text-on-accent-container' : 'text-on-surface hover:bg-background' }}">
                                <span class="truncate">{{ $building['name'] }}</span>
                                <span class="shrink-0 text-body-sm text-on-surface-muted">{{ count($building['floors'] ?? []) }} lantai</span>
                            </a>
                        @empty
                            <p class="px-gutter-md py-gutter-md text-center text-body-sm text-on-surface-muted">
                                Belum ada gedung dengan denah pada kampus ini.
                            </p>
                        @endforelse
                    </div>
                </details>

                <x-indoor.building-info class="tiny:hidden" :building="$selectedBuilding" :campus="$activeCampus" />
            </section>

            {{-- Area utama denah lantai. --}}
            <main class="flex min-h-0 flex-1 flex-col gap-gutter-md p-page-margin pt-gutter-md short-mobile:p-gutter-sm short-mobile:pt-gutter-sm md:p-gutter-lg">
                <x-indoor.plan-viewer
                    :selected-building="$selectedBuilding"
                    :selected-floor="$selectedFloorNumber"
                    :campus-slug="$campusSlug"
                    :empty-message="$emptyMessage"
                    class="flex-1" />
            </main>
        </div>

        {{-- Bottom navigation yang sudah dipakai halaman Maps. --}}
        <x-navigation.bottom-nav />
    </div>

</x-layouts.app>
