@props(['building' => null, 'campus' => null])

@php
    $floorCount = count($building['floors'] ?? []);
    $meta = array_values(array_filter([
        $campus['name'] ?? null,
        $floorCount > 0 ? $floorCount.' lantai tersedia' : null,
    ]));
@endphp

<div {{ $attributes->class(['flex flex-col gap-gutter-xs']) }}>
    <p class="font-label text-label-sm uppercase tracking-wide text-on-surface-muted">Gedung terpilih</p>

    @if ($building)
        <h2 class="font-title text-title-lg text-on-surface">{{ $building['name'] }}</h2>
        @if ($meta !== [])
            <p class="text-body-sm text-on-surface-muted">{{ implode(' · ', $meta) }}</p>
        @endif
    @else
        <p class="text-body-md text-on-surface">Belum ada gedung dipilih.</p>
        <p class="text-body-sm text-on-surface-muted">Pilih gedung dari daftar untuk melihat denah lantai.</p>
    @endif
</div>
