<x-layouts.admin
    title="Denah Lantai - Admin CampusMap"
    heading="Denah Lantai"
    description="Kelola denah setiap lantai gedung.">

    <div class="overflow-hidden rounded-lg border border-border bg-surface shadow-sm">
        <div class="flex flex-col gap-gutter-sm border-b border-border p-gutter-lg lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="font-title text-title-md text-on-surface">Daftar Denah Lantai</h2>
                <p class="mt-gutter-xs text-body-sm text-on-surface-muted">
                    Satu gedung tidak boleh memiliki nomor lantai yang sama dua kali.
                </p>
            </div>

            <div class="flex flex-col gap-gutter-sm sm:flex-row sm:items-center">
                @if ($buildings->isNotEmpty())
                    <form method="GET" action="{{ route('admin.floor-plans.index') }}" class="flex items-center gap-gutter-xs">
                        <label for="building-filter" class="sr-only">Filter gedung</label>
                        <select id="building-filter" name="building"
                                class="h-10 w-full rounded-md border border-border bg-surface px-gutter-md text-body-md text-on-surface focus:border-accent focus:ring-accent sm:w-auto sm:min-w-56">
                            <option value="">Semua gedung</option>
                            @foreach ($buildings as $building)
                                <option value="{{ $building->id }}" @selected($selectedBuilding?->id === $building->id)>{{ $building->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit"
                                class="inline-flex h-10 items-center justify-center rounded-md border border-border px-gutter-md font-label text-label-md text-primary hover:bg-background">
                            Filter
                        </button>
                    </form>
                @endif

                <a href="{{ route('admin.floor-plans.create') }}"
                   class="inline-flex h-10 items-center justify-center gap-gutter-xs rounded-md bg-primary px-gutter-md font-label text-label-md text-on-primary hover:bg-primary/90">
                    <x-ui.icon name="plus" class="w-4 h-4" />
                    Tambah Denah
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left">
                <thead class="bg-background">
                    <tr class="font-label text-label-sm uppercase tracking-wide text-on-surface-muted">
                        <th scope="col" class="px-gutter-lg py-gutter-sm">Gedung</th>
                        <th scope="col" class="px-gutter-lg py-gutter-sm">Lantai</th>
                        <th scope="col" class="px-gutter-lg py-gutter-sm">Nama Lantai</th>
                        <th scope="col" class="px-gutter-lg py-gutter-sm">Gambar</th>
                        <th scope="col" class="px-gutter-lg py-gutter-sm">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($floorPlans as $floorPlan)
                        <tr class="hover:bg-background">
                            <td class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface">
                                {{ $floorPlan->building?->name ?? 'Gedung tidak tersedia' }}
                            </td>
                            <td class="px-gutter-lg py-gutter-md text-body-md tabular-nums text-on-surface">
                                Lantai {{ $floorPlan->floor_number }}
                            </td>
                            <td class="px-gutter-lg py-gutter-md text-body-md text-on-surface">
                                {{ $floorPlan->name ?: '—' }}
                            </td>
                            <td class="px-gutter-lg py-gutter-md">
                                @if ($imageUrls[$floorPlan->id] ?? null)
                                    <img src="{{ $imageUrls[$floorPlan->id] }}" alt="Denah {{ $floorPlan->building?->name }} lantai {{ $floorPlan->floor_number }}"
                                         class="h-12 w-12 rounded-md border border-border bg-background object-contain">
                                @else
                                    <span class="text-body-sm text-on-surface-muted">Tidak ada gambar</span>
                                @endif
                            </td>
                            <td class="px-gutter-lg py-gutter-md">
                                <div class="flex flex-wrap items-center gap-gutter-xs">
                                    <a href="{{ route('admin.floor-plans.show', $floorPlan) }}"
                                       class="inline-flex h-8 items-center gap-gutter-xs rounded-md border border-border px-gutter-sm font-label text-label-md text-primary hover:bg-background">
                                        <x-ui.icon name="eye" class="w-4 h-4" />
                                        Detail
                                    </a>
                                    <a href="{{ route('admin.floor-plans.edit', $floorPlan) }}"
                                       class="inline-flex h-8 items-center gap-gutter-xs rounded-md border border-border px-gutter-sm font-label text-label-md text-primary hover:bg-background">
                                        <x-ui.icon name="pencil" class="w-4 h-4" />
                                        Edit
                                    </a>
                                    <details>
                                        <summary class="inline-flex h-8 cursor-pointer list-none items-center gap-gutter-xs rounded-md border border-error px-gutter-sm font-label text-label-md text-error hover:bg-error-container [&::-webkit-details-marker]:hidden">
                                            <x-ui.icon name="trash-2" class="w-4 h-4" />
                                            Hapus
                                        </summary>

                                        {{-- Fixed di layar kecil agar tidak terpotong overflow-x tabel;
                                             statis di dalam sel pada layar lebar. --}}
                                        <div class="fixed inset-x-4 top-20 z-40 rounded-md border border-error/30 bg-surface p-gutter-sm shadow-lg lg:static lg:mt-gutter-xs lg:w-64">
                                            <p class="text-body-sm text-on-surface">
                                                Hapus denah lantai <strong>{{ $floorPlan->floor_number }}</strong>
                                                pada <strong>{{ $floorPlan->building?->name }}</strong>?
                                            </p>
                                            <p class="mt-gutter-xs text-body-sm text-on-surface-muted">Gedung tidak ikut terhapus.</p>
                                            <div class="mt-gutter-sm flex flex-wrap justify-end gap-gutter-xs">
                                                <button type="button" onclick="this.closest('details').removeAttribute('open')"
                                                        class="inline-flex h-8 items-center justify-center rounded-md border border-border bg-surface px-gutter-sm font-label text-label-md text-on-surface hover:bg-background">
                                                    Batal
                                                </button>
                                                <form method="POST" action="{{ route('admin.floor-plans.destroy', $floorPlan) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="inline-flex h-8 items-center justify-center rounded-md bg-error px-gutter-sm font-label text-label-md text-on-error hover:bg-error/90">
                                                        Ya, Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </details>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-gutter-lg py-section text-center text-body-sm text-on-surface-muted">
                                Belum ada denah lantai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($floorPlans->hasPages())
            <div class="border-t border-border p-gutter-md">
                {{ $floorPlans->links() }}
            </div>
        @endif
    </div>
</x-layouts.admin>
