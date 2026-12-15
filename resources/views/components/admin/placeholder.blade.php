@props([
    'icon' => 'layers',
    'title' => 'Modul',
    'description' => null,
])

{{-- Placeholder modul admin: dipakai sampai CRUD tahap berikutnya dibuat. --}}
<div class="flex flex-col items-center justify-center gap-gutter-sm rounded-lg border border-dashed border-border-strong bg-surface p-section text-center">
    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-accent-container/60 text-accent">
        <x-ui.icon :name="$icon" class="w-6 h-6" />
    </span>
    <p class="font-title text-title-md text-on-surface">{{ $title }}</p>
    @if ($description)
        <p class="max-w-md text-body-sm text-on-surface-muted">{{ $description }}</p>
    @endif
    <p class="mt-gutter-xs rounded-full bg-background px-gutter-md py-0.5 font-label text-label-sm text-on-surface-muted">
        Belum tersedia pada tahap ini
    </p>
</div>
