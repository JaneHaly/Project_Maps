<x-layouts.admin
    :title="$building->name . ' - Admin CampusMap'"
    :heading="$building->name"
    description="Detail gedung pada Admin Management.">

    <div class="flex flex-col gap-gutter-md">
        <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
            <a href="{{ route('admin.buildings.index') }}"
               class="inline-flex w-fit items-center gap-gutter-xs rounded-md border border-border bg-surface px-gutter-md py-gutter-xs font-label text-label-md text-primary hover:bg-background">
                <span aria-hidden="true">&larr;</span>
                Kembali ke daftar gedung
            </a>
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <a href="{{ route('admin.buildings.edit', $building) }}"
                   class="inline-flex h-10 items-center justify-center gap-gutter-xs rounded-md bg-primary px-gutter-md font-label text-label-md text-on-primary hover:bg-primary/90">
                    <x-ui.icon name="pencil" class="w-4 h-4" />
                    Edit Gedung
                </a>

                <details class="relative">
                    <summary class="inline-flex h-10 cursor-pointer list-none items-center justify-center gap-gutter-xs rounded-md border border-error px-gutter-md font-label text-label-md text-error hover:bg-error-container [&::-webkit-details-marker]:hidden">
                        <x-ui.icon name="trash-2" class="w-4 h-4" />
                        Hapus Gedung
                    </summary>

                    <div class="fixed inset-x-4 top-20 z-40 rounded-md border border-error/30 bg-surface p-gutter-md shadow-lg sm:absolute sm:inset-x-auto sm:right-0 sm:top-full sm:z-20 sm:mt-gutter-xs sm:w-80">
                        <p class="font-title text-title-md text-on-surface">Hapus {{ $building->name }}?</p>
                        <ul class="mt-gutter-sm list-disc space-y-1 pl-gutter-lg text-body-sm text-on-surface-muted">
                            <li>{{ $building->facilities->count() }} relasi fasilitas akan dilepas.</li>
                            <li>{{ $building->floorPlans->count() }} denah lantai akan dihapus.</li>
                            <li>Tindakan ini tidak dapat dibatalkan.</li>
                        </ul>

                        <form method="POST" action="{{ route('admin.buildings.destroy', $building) }}"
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

            {{-- Foto gedung --}}
            <section class="flex flex-col gap-gutter-sm rounded-lg border border-border bg-surface p-gutter-lg shadow-sm">
                <h2 class="font-title text-title-md text-on-surface">Foto Gedung</h2>
                <div class="flex items-center justify-center rounded-md border border-border bg-background p-gutter-md">
                    <img src="{{ $photoUrl }}"
                         alt="Foto {{ $building->name }}"
                         class="max-h-[320px] w-auto max-w-full object-contain">
                </div>
                <p class="text-body-sm text-on-surface-muted">Foto ditampilkan dengan rasio asli.</p>
            </section>

            {{-- Informasi gedung --}}
            <section class="flex flex-col gap-gutter-md rounded-lg border border-border bg-surface p-gutter-lg shadow-sm">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    <x-ui.badge variant="accent">{{ $building->campus?->name ?? 'Kampus tidak tersedia' }}</x-ui.badge>
                    <span class="font-label text-label-sm uppercase tracking-wide text-on-surface-muted">Gedung</span>
                </div>

                <dl class="grid grid-cols-1 gap-gutter-md sm:grid-cols-2">
                    <div>
                        <dt class="font-label text-label-sm uppercase tracking-wide text-on-surface-muted">Latitude</dt>
                        <dd class="mt-gutter-xs text-body-md tabular-nums text-on-surface">{{ $building->latitude }}</dd>
                    </div>
                    <div>
                        <dt class="font-label text-label-sm uppercase tracking-wide text-on-surface-muted">Longitude</dt>
                        <dd class="mt-gutter-xs text-body-md tabular-nums text-on-surface">{{ $building->longitude }}</dd>
                    </div>

                    @if ($building->address)
                        <div class="sm:col-span-2">
                            <dt class="font-label text-label-sm uppercase tracking-wide text-on-surface-muted">Alamat</dt>
                            <dd class="mt-gutter-xs text-body-md text-on-surface">{{ $building->address }}</dd>
                        </div>
                    @endif
                </dl>

                @if ($building->description)
                    <div class="flex flex-col gap-gutter-xs border-t border-border pt-gutter-md">
                        <h2 class="font-title text-title-md text-on-surface">Deskripsi</h2>
                        <p class="text-body-md text-on-surface-muted">{{ $building->description }}</p>
                    </div>
                @endif

                {{-- Fasilitas --}}
                <div class="flex flex-col gap-gutter-sm border-t border-border pt-gutter-md">
                    <h2 class="font-title text-title-md text-on-surface">Fasilitas</h2>
                    @if ($building->facilities->isNotEmpty())
                        <div class="flex flex-wrap gap-gutter-xs">
                            @foreach ($building->facilities as $facility)
                                <span class="inline-flex items-center gap-gutter-xs rounded-sm bg-background px-gutter-sm py-gutter-xs text-body-sm text-on-surface">
                                    <x-ui.icon :name="$facility->icon ?? 'building-2'" class="w-4 h-4 text-primary" />
                                    {{ $facility->name }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <p class="text-body-sm text-on-surface-muted">Belum ada fasilitas tersedia.</p>
                    @endif
                </div>

                {{-- Denah lantai --}}
                <div class="flex flex-col gap-gutter-sm border-t border-border pt-gutter-md">
                    <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                        <h2 class="font-title text-title-md text-on-surface">Denah Lantai</h2>
                        <x-ui.badge variant="accent">{{ $building->floorPlans->count() }} denah</x-ui.badge>
                    </div>

                    @if ($building->floorPlans->isNotEmpty())
                        <ul class="divide-y divide-border rounded-md border border-border">
                            @foreach ($building->floorPlans as $floor)
                                <li class="flex items-center justify-between gap-gutter-md px-gutter-md py-gutter-sm">
                                    <span class="flex min-w-0 items-center gap-gutter-sm text-body-md text-on-surface">
                                        <x-ui.icon name="layers" class="w-4 h-4 shrink-0 text-accent" />
                                        <span class="shrink-0">Lantai {{ $floor->floor_number }}</span>
                                        @if ($floor->name)
                                            <span class="truncate text-on-surface-muted">· {{ $floor->name }}</span>
                                        @endif
                                    </span>
                                    <span class="truncate text-body-sm text-on-surface-muted">{{ basename($floor->image_path) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-body-sm text-on-surface-muted">Denah lantai belum tersedia.</p>
                    @endif
                </div>
            </section>
        </div>
    </div>
</x-layouts.admin>
