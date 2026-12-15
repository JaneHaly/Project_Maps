<x-layouts.admin
    title="Gedung - Admin CampusMap"
    heading="Gedung"
    description="Daftar gedung yang terdaftar pada sistem.">

    @php $placeholder = asset('images/buildings/placeholder.svg'); @endphp

    <div class="overflow-hidden rounded-lg border border-border bg-surface shadow-sm">
        <div class="flex flex-col gap-gutter-sm border-b border-border p-gutter-lg sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-title text-title-md text-on-surface">Daftar Gedung</h2>
                <p class="mt-gutter-xs text-body-sm text-on-surface-muted">
                    Gunakan aksi Detail untuk melihat, mengedit, atau menghapus gedung.
                </p>
            </div>
            <a href="{{ route('admin.buildings.create') }}"
               class="inline-flex h-10 shrink-0 items-center justify-center gap-gutter-xs rounded-md bg-primary px-gutter-md font-label text-label-md text-on-primary hover:bg-primary/90">
                <x-ui.icon name="plus" class="w-4 h-4" />
                Tambah Gedung
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left">
                <thead class="bg-background">
                    <tr class="font-label text-label-sm uppercase tracking-wide text-on-surface-muted">
                        <th scope="col" class="px-gutter-lg py-gutter-sm">Gedung</th>
                        <th scope="col" class="px-gutter-lg py-gutter-sm">Kampus</th>
                        <th scope="col" class="px-gutter-lg py-gutter-sm">Latitude</th>
                        <th scope="col" class="px-gutter-lg py-gutter-sm">Longitude</th>
                        <th scope="col" class="px-gutter-lg py-gutter-sm">Foto</th>
                        <th scope="col" class="px-gutter-lg py-gutter-sm">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($buildings as $building)
                        <tr class="hover:bg-background">
                            <td class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface">
                                {{ $building->name }}
                            </td>
                            <td class="px-gutter-lg py-gutter-md text-body-md text-on-surface">
                                {{ $building->campus?->name ?? 'Kampus tidak tersedia' }}
                            </td>
                            <td class="px-gutter-lg py-gutter-md text-body-sm tabular-nums text-on-surface">
                                {{ $building->latitude }}
                            </td>
                            <td class="px-gutter-lg py-gutter-md text-body-sm tabular-nums text-on-surface">
                                {{ $building->longitude }}
                            </td>
                            <td class="px-gutter-lg py-gutter-md">
                                <img src="{{ $photoUrls[$building->id] ?? $placeholder }}"
                                     alt="Foto {{ $building->name }}"
                                     class="h-12 w-12 rounded-md border border-border bg-background object-contain">
                            </td>
                            <td class="px-gutter-lg py-gutter-md">
                                <a href="{{ route('admin.buildings.show', $building) }}"
                                   class="inline-flex items-center gap-gutter-xs rounded-md border border-border px-gutter-md py-gutter-xs font-label text-label-md text-primary hover:bg-background">
                                    <x-ui.icon name="eye" class="w-4 h-4" />
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-gutter-lg py-section text-center text-body-sm text-on-surface-muted">
                                Belum ada data gedung.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($buildings->hasPages())
            <div class="border-t border-border p-gutter-md">
                {{ $buildings->links() }}
            </div>
        @endif
    </div>
</x-layouts.admin>
