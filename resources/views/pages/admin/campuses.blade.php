<x-layouts.admin
    title="Kampus - Admin CampusMap"
    heading="Kampus"
    description="Data kampus yang terdaftar pada sistem.">

    <div class="overflow-hidden rounded-lg border border-border bg-surface shadow-sm">
        <div class="border-b border-border p-gutter-lg">
            <h2 class="font-title text-title-md text-on-surface">Daftar Kampus</h2>
            <p class="mt-gutter-xs text-body-sm text-on-surface-muted">
                Halaman baca-saja. Nama, slug, dan koordinat pusat kampus tidak dapat diubah dari sini.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[560px] text-left">
                <thead class="bg-background">
                    <tr class="font-label text-label-sm uppercase tracking-wide text-on-surface-muted">
                        <th scope="col" class="px-gutter-lg py-gutter-sm">Nama Kampus</th>
                        <th scope="col" class="px-gutter-lg py-gutter-sm">Slug</th>
                        <th scope="col" class="px-gutter-lg py-gutter-sm">Koordinat Pusat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($campuses as $campus)
                        @php $center = $campusCenters[$campus->slug] ?? null; @endphp
                        <tr class="hover:bg-background">
                            <td class="px-gutter-lg py-gutter-md font-label text-label-md text-on-surface">
                                {{ $campus->name }}
                            </td>
                            <td class="px-gutter-lg py-gutter-md">
                                <code class="rounded-sm bg-background px-gutter-sm py-0.5 text-body-sm text-on-surface-muted">{{ $campus->slug }}</code>
                            </td>
                            <td class="px-gutter-lg py-gutter-md text-body-sm text-on-surface">
                                @if ($center)
                                    <span class="block tabular-nums">{{ $center['lat'] }}, {{ $center['lng'] }}</span>
                                    <span class="block text-on-surface-muted">Latitude, Longitude</span>
                                @else
                                    <span class="text-on-surface-muted">Belum tersedia</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-gutter-lg py-section text-center text-body-sm text-on-surface-muted">
                                Belum ada data kampus.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($campuses->hasPages())
            <div class="border-t border-border p-gutter-md">
                {{ $campuses->links() }}
            </div>
        @endif
    </div>
</x-layouts.admin>
