<x-layouts.admin
    title="Fasilitas - Admin CampusMap"
    heading="Fasilitas"
    description="Kelola fasilitas yang terpasang pada setiap gedung.">

    {{-- A. Pemilih gedung --}}
    <section class="rounded-lg border border-border bg-surface p-gutter-lg shadow-sm">
        <div class="flex flex-col gap-gutter-md sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="font-title text-title-md text-on-surface">Pilih Gedung</h2>
                <p class="mt-gutter-xs text-body-sm text-on-surface-muted">
                    Fasilitas dikelola per gedung. Jenis fasilitas adalah data tetap sistem.
                </p>
            </div>

            @if ($buildings->isNotEmpty())
                <form method="GET" action="{{ route('admin.facilities.index') }}"
                      class="flex w-full flex-col gap-gutter-xs sm:w-auto sm:flex-row sm:items-center">
                    <label for="building" class="sr-only">Gedung</label>
                    <select id="building" name="building"
                            class="h-10 w-full rounded-md border border-border bg-surface px-gutter-md text-body-md text-on-surface focus:border-accent focus:ring-accent sm:w-auto sm:min-w-64">
                        @foreach ($buildings as $building)
                            <option value="{{ $building->id }}" @selected($selectedBuilding?->id === $building->id)>
                                {{ $building->name }}{{ $building->campus ? ' · ' . $building->campus->name : '' }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit"
                            class="inline-flex h-10 items-center justify-center rounded-md bg-primary px-gutter-md font-label text-label-md text-on-primary hover:bg-primary/90">
                        Tampilkan
                    </button>
                </form>
            @endif
        </div>

        @if ($buildings->isEmpty())
            <p class="mt-gutter-md rounded-md bg-background px-gutter-md py-gutter-md text-body-sm text-on-surface-muted">
                Belum ada gedung tersedia.
            </p>
        @endif
    </section>

    @if ($selectedBuilding)
        <div class="grid grid-cols-1 gap-gutter-md xl:grid-cols-2">

            {{-- B. Fasilitas terpasang --}}
            <section class="flex flex-col gap-gutter-sm rounded-lg border border-border bg-surface p-gutter-lg shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                    <h2 class="font-title text-title-md text-on-surface">Fasilitas {{ $selectedBuilding->name }}</h2>
                    <x-ui.badge variant="accent">{{ $attached->count() }} terpasang</x-ui.badge>
                </div>

                @if ($attached->isNotEmpty())
                    <ul class="flex flex-col gap-gutter-xs">
                        @foreach ($attached as $facility)
                            <li class="flex items-center justify-between gap-gutter-md rounded-md border border-border bg-background px-gutter-md py-gutter-sm">
                                <span class="flex min-w-0 items-center gap-gutter-sm">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-sm bg-surface text-primary">
                                        <x-ui.icon :name="$facility->icon ?? 'building-2'" class="w-4 h-4" />
                                    </span>
                                    <span class="truncate font-label text-label-md text-on-surface">{{ $facility->name }}</span>
                                </span>

                                <details class="relative shrink-0">
                                    <summary class="inline-flex h-9 cursor-pointer list-none items-center gap-gutter-xs rounded-md border border-error px-gutter-sm font-label text-label-md text-error hover:bg-error-container [&::-webkit-details-marker]:hidden">
                                        <x-ui.icon name="trash-2" class="w-4 h-4" />
                                        Hapus
                                    </summary>

                                    <div class="absolute right-0 top-full z-20 mt-gutter-xs w-64 rounded-md border border-error/30 bg-surface p-gutter-sm shadow-lg">
                                        <p class="text-body-sm text-on-surface">
                                            Hapus fasilitas <strong>{{ $facility->name }}</strong> dari {{ $selectedBuilding->name }}?
                                        </p>
                                        <div class="mt-gutter-sm flex flex-wrap justify-end gap-gutter-xs">
                                            <button type="button" onclick="this.closest('details').removeAttribute('open')"
                                                    class="inline-flex h-8 items-center justify-center rounded-md border border-border bg-surface px-gutter-sm font-label text-label-md text-on-surface hover:bg-background">
                                                Batal
                                            </button>
                                            <form method="POST" action="{{ route('admin.facilities.destroy', [$selectedBuilding, $facility]) }}">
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
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-body-sm text-on-surface-muted">Belum ada fasilitas pada gedung ini.</p>
                @endif
            </section>

            {{-- C. Tambah fasilitas --}}
            <section class="flex flex-col gap-gutter-sm rounded-lg border border-border bg-surface p-gutter-lg shadow-sm">
                <h2 class="font-title text-title-md text-on-surface">Tambahkan Fasilitas</h2>

                @if ($available->isNotEmpty())
                    <ul class="flex flex-col gap-gutter-xs">
                        @foreach ($available as $facility)
                            <li class="flex items-center justify-between gap-gutter-md rounded-md border border-border bg-background px-gutter-md py-gutter-sm">
                                <span class="flex min-w-0 items-center gap-gutter-sm">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-sm bg-surface text-primary">
                                        <x-ui.icon :name="$facility->icon ?? 'building-2'" class="w-4 h-4" />
                                    </span>
                                    <span class="truncate font-label text-label-md text-on-surface">{{ $facility->name }}</span>
                                </span>

                                <form method="POST" action="{{ route('admin.facilities.store', $selectedBuilding) }}">
                                    @csrf
                                    <input type="hidden" name="facility_id" value="{{ $facility->id }}">
                                    <button type="submit"
                                            class="inline-flex h-9 items-center gap-gutter-xs rounded-md border border-border px-gutter-sm font-label text-label-md text-primary hover:bg-background">
                                        <x-ui.icon name="plus" class="w-4 h-4" />
                                        Tambah
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-body-sm text-on-surface-muted">Semua fasilitas sudah ditambahkan.</p>
                @endif
            </section>
        </div>
    @endif

    {{-- D. Daftar master fasilitas (read-only) --}}
    <section class="overflow-hidden rounded-lg border border-border bg-surface shadow-sm">
        <div class="border-b border-border p-gutter-lg">
            <h2 class="font-title text-title-md text-on-surface">Jenis Fasilitas Sistem</h2>
            <p class="mt-gutter-xs text-body-sm text-on-surface-muted">
                Daftar tetap. Admin tidak dapat menambah, mengubah, atau menghapus jenis fasilitas.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[480px] text-left">
                <thead class="bg-background">
                    <tr class="font-label text-label-sm uppercase tracking-wide text-on-surface-muted">
                        <th scope="col" class="px-gutter-lg py-gutter-sm">Fasilitas</th>
                        <th scope="col" class="px-gutter-lg py-gutter-sm">Ikon</th>
                        <th scope="col" class="px-gutter-lg py-gutter-sm">Digunakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($facilityUsage as $facility)
                        <tr class="hover:bg-background">
                            <td class="flex items-center gap-gutter-sm px-gutter-lg py-gutter-md font-label text-label-md text-on-surface">
                                <x-ui.icon :name="$facility->icon ?? 'building-2'" class="w-4 h-4 text-primary" />
                                {{ $facility->name }}
                            </td>
                            <td class="px-gutter-lg py-gutter-md">
                                <code class="rounded-sm bg-background px-gutter-sm py-0.5 text-body-sm text-on-surface-muted">{{ $facility->icon ?? '-' }}</code>
                            </td>
                            <td class="px-gutter-lg py-gutter-md text-body-sm text-on-surface">{{ $facility->buildings_count }} gedung</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-gutter-lg py-section text-center text-body-sm text-on-surface-muted">
                                Belum ada jenis fasilitas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.admin>
