<x-layouts.admin
    :title="'Denah ' . $floorPlan->building?->name . ' Lantai ' . $floorPlan->floor_number . ' - Admin CampusMap'"
    :heading="'Denah ' . ($floorPlan->building?->name ?? 'Gedung') . ' · Lantai ' . $floorPlan->floor_number"
    description="Informasi denah yang tersimpan pada database.">

    <div class="flex flex-col gap-gutter-md">
        <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
            <a href="{{ route('admin.floor-plans.index') }}"
               class="inline-flex w-fit items-center gap-gutter-xs rounded-md border border-border bg-surface px-gutter-md py-gutter-xs font-label text-label-md text-primary hover:bg-background">
                <span aria-hidden="true">&larr;</span>
                Kembali ke daftar denah
            </a>

            <div class="flex flex-wrap items-center gap-gutter-sm">
                <a href="{{ route('admin.floor-plans.edit', $floorPlan) }}"
                   class="inline-flex h-10 items-center justify-center gap-gutter-xs rounded-md bg-primary px-gutter-md font-label text-label-md text-on-primary hover:bg-primary/90">
                    <x-ui.icon name="pencil" class="w-4 h-4" />
                    Edit Denah
                </a>

                <details class="relative">
                    <summary class="inline-flex h-10 cursor-pointer list-none items-center justify-center gap-gutter-xs rounded-md border border-error px-gutter-md font-label text-label-md text-error hover:bg-error-container [&::-webkit-details-marker]:hidden">
                        <x-ui.icon name="trash-2" class="w-4 h-4" />
                        Hapus Denah
                    </summary>

                    <div class="fixed inset-x-4 top-20 z-40 rounded-md border border-error/30 bg-surface p-gutter-md shadow-lg sm:absolute sm:inset-x-auto sm:right-0 sm:top-full sm:z-20 sm:mt-gutter-xs sm:w-80">
                        <p class="font-title text-title-md text-on-surface">Hapus denah ini?</p>
                        <ul class="mt-gutter-sm list-disc space-y-1 pl-gutter-lg text-body-sm text-on-surface-muted">
                            <li>Denah Lantai {{ $floorPlan->floor_number }} pada {{ $floorPlan->building?->name }} akan dihapus.</li>
                            <li>Gedung dan denah lantai lainnya <strong>tidak</strong> ikut terhapus.</li>
                            <li>Tindakan ini tidak dapat dibatalkan.</li>
                        </ul>

                        <form method="POST" action="{{ route('admin.floor-plans.destroy', $floorPlan) }}"
                              class="mt-gutter-md flex flex-wrap justify-end gap-gutter-sm">
                            @csrf
                            @method('DELETE')
                            <button type="button" onclick="this.closest('details').removeAttribute('open')"
                                    class="inline-flex h-9 items-center justify-center rounded-md border border-border bg-surface px-gutter-md font-label text-label-md text-on-surface hover:bg-background">
                                Batal
                            </button>
                            <button type="submit"
                                    class="inline-flex h-9 items-center justify-center rounded-md bg-error px-gutter-md font-label text-label-md text-on-error hover:bg-error/90">
                                Ya, Hapus
                            </button>
                        </form>
                    </div>
                </details>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-gutter-md xl:grid-cols-[minmax(0,2fr)_minmax(0,3fr)]">
            <section class="flex flex-col gap-gutter-sm rounded-lg border border-border bg-surface p-gutter-lg shadow-sm">
                <h2 class="font-title text-title-md text-on-surface">Gambar Denah</h2>
                <div class="flex items-center justify-center rounded-md border border-border bg-background p-gutter-md">
                    @if ($imageUrl)
                        <img src="{{ $imageUrl }}" alt="Denah {{ $floorPlan->building?->name }} lantai {{ $floorPlan->floor_number }}"
                             class="max-h-[320px] w-auto max-w-full object-contain">
                    @else
                        <p class="text-body-sm text-on-surface-muted">Gambar tidak tersedia.</p>
                    @endif
                </div>
                <p class="text-body-sm text-on-surface-muted">Gambar ditampilkan dengan rasio asli.</p>
            </section>

            <section class="flex flex-col gap-gutter-md rounded-lg border border-border bg-surface p-gutter-lg shadow-sm">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <x-ui.badge variant="accent">{{ $floorPlan->building?->campus?->name ?? 'Kampus tidak tersedia' }}</x-ui.badge>
                    <x-ui.badge>{{ $floorPlan->building?->name ?? 'Gedung tidak tersedia' }}</x-ui.badge>
                </div>

                <dl class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                    <div>
                        <dt class="font-label text-label-sm uppercase tracking-wide text-on-surface-muted">Nomor Lantai</dt>
                        <dd class="mt-gutter-xs text-body-md tabular-nums text-on-surface">{{ $floorPlan->floor_number }}</dd>
                    </div>
                    <div>
                        <dt class="font-label text-label-sm uppercase tracking-wide text-on-surface-muted">Nama Lantai</dt>
                        <dd class="mt-gutter-xs text-body-md text-on-surface">{{ $floorPlan->name ?: 'Belum diberi nama' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="font-label text-label-sm uppercase tracking-wide text-on-surface-muted">File Gambar</dt>
                        <dd class="mt-gutter-xs break-all text-body-sm text-on-surface-muted">{{ $floorPlan->image_path }}</dd>
                    </div>
                </dl>

                <p class="border-t border-border pt-gutter-md text-body-sm text-on-surface-muted">
                    Perubahan pada denah ini akan terlihat di Indoor Explorer setelah halaman dimuat ulang.
                </p>
            </section>
        </div>
    </div>
</x-layouts.admin>
