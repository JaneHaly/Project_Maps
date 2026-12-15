{{-- Kartu detail lokasi terpilih. Elemen [data-detail] diperbarui oleh building-selector.js --}}
@props(['building' => null, 'variant' => 'desktop']) {{-- desktop = panel melayang | mobile = bottom sheet --}}
@php $mobile = $variant === 'mobile'; @endphp
@if ($building)
<section aria-label="Detail lokasi terpilih" data-detail-card
         class="absolute z-20 {{ $mobile ? 'left-0 right-0 bottom-[68px] px-gutter-sm' : 'right-gutter-xl bottom-gutter-xl w-[360px]' }}">
    <article class="bg-surface border border-border rounded-lg flex flex-col gap-gutter-sm {{ $mobile ? 'p-gutter-md max-h-[min(240px,calc(100dvh-84px))] overflow-y-auto overscroll-contain shadow-[0_-4px_24px_rgba(23,45,77,0.12)]' : 'p-gutter-lg shadow-[0_12px_32px_-4px_rgba(23,45,77,0.16)]' }}">

        <div class="flex items-start gap-gutter-md">
            <img data-detail="photo" src="{{ $building['photo_url'] }}" alt="{{ $building['name'] }}"
                 class="w-20 h-20 rounded-md object-cover shrink-0 border border-border">
            <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-gutter-xs">
                    <h2 data-detail="title" class="font-title text-title-md text-on-surface truncate">{{ $building['name'] }}</h2>
                    @if ($mobile)
                        <x-ui.badge variant="success" class="shrink-0">Buka</x-ui.badge>
                    @endif
                </div>
                <p data-detail="campus" class="font-label text-label-md text-accent tabular-nums mt-0.5">{{ $building['meta_detail'] }}</p>

                {{-- Fasilitas berada di kolom kanan dan diperbarui building-selector.js. --}}
                <div data-detail="facilities" class="flex flex-wrap gap-gutter-xs mt-1">
                    @forelse ($building['facilities'] ?? [] as $facility)
                        <span class="inline-flex items-center gap-gutter-xs rounded-sm bg-background px-gutter-sm py-gutter-xs text-body-sm text-on-surface">
                            <x-ui.icon :name="$facility['icon'] ?? 'building-2'" class="w-4 h-4 text-primary" />
                            <span>{{ $facility['label'] ?? '' }}</span>
                        </span>
                    @empty
                        <p class="text-body-sm text-on-surface-muted">Belum ada fasilitas tersedia.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-gutter-sm pt-gutter-xs">
            <button type="button" data-start-navigation class="inline-flex items-center justify-center gap-gutter-xs py-gutter-sm px-gutter-md rounded-md bg-primary text-on-primary hover:bg-primary/90">
                <x-ui.icon name="navigation" class="w-4 h-4" />
                <span class="font-label text-label-lg whitespace-nowrap">Navigation</span>
            </button>
            {{-- Tautan Indoor Explorer untuk gedung yang sedang dipilih.
                 href diperbarui building-selector.js saat pilihan berubah. --}}
            <a data-detail="indoor"
               data-indoor-base="{{ route('indoor') }}"
               href="{{ route('indoor', array_filter(['campus' => $building['campus_slug'] ?? null, 'building' => $building['id'] ?? null])) }}"
               class="inline-flex items-center justify-center gap-gutter-xs py-gutter-sm px-gutter-md rounded-md bg-surface text-primary border border-border">
                <x-ui.icon name="door-open" class="w-4 h-4" />
                <span class="font-label text-label-lg whitespace-nowrap">Indoor Explorer</span>
            </a>
        </div>
    </article>
</section>
@endif
