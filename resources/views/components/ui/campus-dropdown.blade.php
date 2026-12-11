@props([
    'variant'  => 'desktop', // desktop | mobile
    'campuses' => null,
    'current'  => null,
])
@php
    $mobile = $variant === 'mobile';
    $button = $mobile ? 'bg-surface/95 backdrop-blur-md border border-border shadow-sm' : 'bg-surface border border-border hover:bg-background';
    $menu   = $mobile ? 'shadow-lg' : 'shadow-[0_12px_32px_-4px_rgba(23,45,77,0.14)]';

    // Normalisasi: menerima array kampus baru maupun string nama lama.
    $campusList = collect($campuses ?? config('campusmap.campuses'))
        ->map(function ($campus) {
            if (is_array($campus)) {
                $name = (string) ($campus['name'] ?? '');

                return [
                    'id' => $campus['id'] ?? null,
                    'slug' => (string) ($campus['slug'] ?? \Illuminate\Support\Str::slug($name)),
                    'name' => $name,
                ];
            }

            return [
                'id' => null,
                'slug' => \Illuminate\Support\Str::slug((string) $campus),
                'name' => (string) $campus,
            ];
        })
        ->filter(fn ($campus) => $campus['slug'] !== '')
        ->values();

    $currentName = is_array($current)
        ? (string) ($current['name'] ?? '')
        : (string) ($current ?? config('campusmap.default_campus'));

    $currentSlug = is_array($current) ? (string) ($current['slug'] ?? '') : '';

    if ($currentSlug === '') {
        $currentSlug = (string) ($campusList->firstWhere('name', $currentName)['slug'] ?? '');
    }

    $currentOption = $campusList->firstWhere('slug', $currentSlug) ?? $campusList->first();
    $currentSlug = $currentOption['slug'] ?? '';
    $currentName = $currentOption['name'] ?? $currentName;
@endphp
<div class="relative" data-campus>
    <button type="button" data-campus-toggle aria-haspopup="listbox" aria-expanded="false"
            class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm rounded-full {{ $button }}">
        <x-ui.icon name="map-pin" class="w-4 h-4 text-accent" />
        <span data-campus-label class="font-label text-label-md text-primary">{{ $currentName }}</span>
        <x-ui.icon name="chevron-down" :class="($mobile ? 'w-3.5 h-3.5' : 'w-4 h-4') . ' text-on-surface-muted'" />
    </button>
    <ul data-campus-menu class="hidden absolute right-0 mt-gutter-xs w-48 bg-surface border border-border rounded-md p-gutter-xs z-40 {{ $menu }}">
        @foreach ($campusList as $campus)
            <li data-campus-option="{{ $campus['slug'] }}"
                data-campus-id="{{ $campus['id'] ?? '' }}"
                data-campus-slug="{{ $campus['slug'] }}"
                data-campus-name="{{ $campus['name'] }}"
                data-campus-active="{{ $campus['slug'] === $currentSlug ? 'true' : 'false' }}"
                class="px-gutter-md py-gutter-sm rounded-sm cursor-pointer font-label text-label-md {{ $campus['slug'] === $currentSlug ? 'bg-accent-container/60' : 'hover:bg-background' }}">{{ $campus['name'] }}</li>
        @endforeach
    </ul>
</div>
