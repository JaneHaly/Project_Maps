@props([
    'selectedBuilding' => null,
    'selectedFloor' => null,
    'campusSlug' => '',
    'emptyMessage' => 'Silakan pilih gedung terlebih dahulu.',
])

@php
    $floors = $selectedBuilding['floors'] ?? [];
    $activeFloor = null;

    foreach ($floors as $floor) {
        if ((int) $floor['floor_number'] === (int) $selectedFloor) {
            $activeFloor = $floor;
            break;
        }
    }

    $imageUrl = $activeFloor['image_url'] ?? null;
    $buildingName = $selectedBuilding['name'] ?? '';
    $buildingSlug = $selectedBuilding['slug'] ?? '';
    $floorNumber = $activeFloor['floor_number'] ?? null;
@endphp

<div {{ $attributes->class(['relative min-h-[220px] overflow-hidden rounded-lg border border-border bg-surface short:min-h-[96px]']) }}
     data-indoor-plan-stage
     data-indoor-plan-key="{{ $buildingSlug }}:{{ $floorNumber }}">
    @if ($imageUrl)
        {{-- object-contain menjaga rasio asli denah tanpa memotong gambar. --}}
        <div class="absolute inset-0 flex items-center justify-center p-gutter-lg md:p-gutter-xl short-mobile:p-gutter-sm"
             data-indoor-plan-viewport>
            <img src="{{ $imageUrl }}"
                 alt="Denah {{ $buildingName }} lantai {{ $floorNumber }}"
                 class="block max-h-full max-w-full origin-center select-none object-contain"
                 draggable="false"
                 data-indoor-floor-image>
        </div>

        <div data-indoor-plan-error
             aria-live="polite"
             class="absolute inset-0 z-10 hidden p-gutter-xl">
            <div class="flex h-full items-center justify-center text-center">
                <p class="max-w-sm rounded-md bg-error-container px-gutter-md py-gutter-sm font-title text-title-md text-on-error-container">
                    Denah gagal dimuat.
                </p>
            </div>
        </div>

        {{-- Pemilih lantai: hanya angka, vertikal, di kiri bawah area denah.
             max-height mengikuti tinggi card; tombol yang tidak muat dapat di-scroll. --}}
        <nav aria-label="Pilih lantai"
             data-indoor-floor-selector
             class="absolute bottom-gutter-md left-gutter-md z-20 flex max-h-[calc(100%-14px)] flex-col gap-gutter-xs overflow-y-auto overscroll-contain md:bottom-gutter-lg md:left-gutter-lg md:max-h-[calc(100%-18px)]">
            @foreach ($floors as $floor)
                @php $isActive = (int) $floor['floor_number'] === (int) $floorNumber; @endphp
                <a href="{{ route('indoor', ['campus' => $campusSlug, 'building' => $buildingSlug, 'floor' => $floor['floor_number']]) }}"
                   @if ($isActive) aria-current="true" data-floor-active="true" @endif
                   aria-label="{{ $floor['name'] ?: 'Lantai '.$floor['floor_number'] }}"
                   class="flex h-10 w-10 shrink-0 items-center justify-center rounded-md border font-label text-label-lg tabular-nums transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-primary md:h-11 md:w-11 {{ $isActive ? 'border-accent bg-accent text-on-accent shadow-sm' : 'border-border bg-surface/95 text-on-surface hover:bg-background' }}">
                    {{ $floor['floor_number'] }}
                </a>
            @endforeach
        </nav>

        {{-- Kontrol zoom: status disabled dikelola indoor-plan-viewer.js. --}}
        <div class="absolute bottom-gutter-md right-gutter-md z-20 flex flex-col divide-y divide-border overflow-hidden rounded-full border border-border bg-surface/95 shadow-md md:bottom-gutter-lg md:right-gutter-lg">
            <button type="button" disabled aria-disabled="true"
                    title="Perbesar denah"
                    aria-label="Perbesar denah"
                    class="flex h-10 w-10 cursor-pointer items-center justify-center text-primary disabled:cursor-not-allowed disabled:opacity-40 md:h-11 md:w-11"
                    data-indoor-zoom="in">
                <x-ui.icon name="plus" class="h-5 w-5" />
            </button>
            <button type="button" disabled aria-disabled="true"
                    title="Perkecil denah"
                    aria-label="Perkecil denah"
                    class="flex h-10 w-10 cursor-pointer items-center justify-center text-primary disabled:cursor-not-allowed disabled:opacity-40 md:h-11 md:w-11"
                    data-indoor-zoom="out">
                <x-ui.icon name="minus" class="h-5 w-5" />
            </button>
        </div>
    @else
        <div class="absolute inset-0 flex flex-col items-center justify-center gap-gutter-sm p-gutter-xl text-center">
            <span class="flex h-12 w-12 items-center justify-center rounded-full bg-accent-container/60 text-accent">
                <x-ui.icon name="layers" class="h-6 w-6" />
            </span>
            <p class="max-w-sm font-title text-title-md text-on-surface">{{ $emptyMessage }}</p>
        </div>
    @endif
</div>
