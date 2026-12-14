<?php

namespace App\Services;

use App\Models\Building;
use App\Models\Campus;
use App\Models\Facility;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Satu-satunya tempat yang tahu dari mana data gedung berasal.
 *
 * Sumber utama adalah tabel buildings. Config/campusmap.php hanya dipakai
 * sebagai fallback jika query database berhasil tetapi tidak ada gedung.
 * Error koneksi/query tidak ditangkap agar tetap ditangani oleh Laravel.
 */
class BuildingService
{
    /** Cache hasil all() untuk instance service ini. */
    protected ?Collection $resolvedBuildings = null;

    /** Cache hasil campuses() untuk instance service ini. */
    protected ?Collection $resolvedCampuses = null;

    /** @return Collection<string, array> key = slug gedung */
    public function all(): Collection
    {
        if ($this->resolvedBuildings !== null) {
            return $this->resolvedBuildings;
        }

        $buildings = $this->databaseBuildings();

        if ($buildings->isNotEmpty()) {
            return $this->resolvedBuildings = $buildings->mapWithKeys(
                fn (Building $building) => [
                    $building->slug => $this->present(
                        $building->slug,
                        $this->fromDatabase($building)
                    ),
                ]
            );
        }

        return $this->resolvedBuildings = $this->configBuildings();
    }

    /**
     * Daftar kampus untuk selector.
     *
     * Database adalah sumber utama. Config hanya dipakai jika query berhasil
     * tetapi tidak menemukan kampus sama sekali. Kampus tanpa gedung tetap
     * ikut terdaftar karena query tidak bergantung pada tabel buildings.
     *
     * @return Collection<int, array{id: int|null, slug: string, name: string}>
     */
    public function campuses(): Collection
    {
        if ($this->resolvedCampuses !== null) {
            return $this->resolvedCampuses;
        }

        $campuses = Campus::query()
            ->orderBy('name')
            ->get(['id', 'slug', 'name'])
            ->map(fn (Campus $campus) => [
                'id' => $campus->id,
                'slug' => $campus->slug,
                'name' => $campus->name,
            ]);

        if ($campuses->isNotEmpty()) {
            return $this->resolvedCampuses = $campuses;
        }

        return $this->resolvedCampuses = $this->configCampuses();
    }

    public function forSidebar(): Collection
    {
        return $this->all()->filter(fn (array $b) => $b['in_sidebar']);
    }

    public function default(): ?array
    {
        return $this->all()->first();
    }

    /** Data minimal yang dikirim ke JavaScript (dipakai saat gedung dipilih). */
    public function clientPayload(?string $selectedId = null): array
    {
        $buildings = $this->all();
        $campuses = $this->campuses();

        $selectedId ??= $buildings->keys()->first();

        $selected = $selectedId !== null ? $buildings->get($selectedId) : null;

        // Kampus aktif diturunkan dari gedung terpilih, lalu dicocokkan
        // kembali ke daftar kampus agar identitasnya selalu valid.
        $selectedCampus = null;

        if ($selected !== null) {
            $selectedCampus = $campuses->first(
                fn (array $campus) => $campus['slug'] === ($selected['campus_slug'] ?? null)
            );

            if ($selectedCampus === null && ($selected['campus_id'] ?? null) !== null) {
                $selectedCampus = $campuses->first(
                    fn (array $campus) => $campus['id'] === $selected['campus_id']
                );
            }
        }

        $selectedCampus ??= $campuses->first();

        return [
            // Konfigurasi peta Leaflet
            'map' => config('campusmap.map'),

            // Gedung yang dipilih pertama kali
            'selected_id' => $selectedId,

            // Daftar kampus dan kampus aktif (identitas untuk selector).
            'campuses' => $campuses->values()->all(),
            'selected_campus' => $selectedCampus,

            // Data gedung untuk membuat marker Leaflet
            'buildings' => $buildings
                ->map(fn (array $b) => Arr::only($b, [
                    'id',
                    'name',
                    'meta_detail',
                    'description',
                    'photo_url',
                    'indoor_label',
                    'lat',
                    'lng',
                    'marker',
                    'campus_id',
                    'campus_slug',
                    'facilities',
                ]))
                ->values(),
        ];
    }

    /**
     * Query gedung dari database.
     *
     * Gedung sidebar diletakkan lebih dulu agar gedung pertama yang dipakai
     * MapController sebagai pilihan awal tetap berasal dari sidebar. Di dalam
     * masing-masing kelompok, urutan menggunakan nama secara alfabetis.
     *
     * @return EloquentCollection<int, Building>
     */
    protected function databaseBuildings(): EloquentCollection
    {
        return Building::query()
            ->with(['campus', 'facilities', 'floorPlans'])
            ->orderByDesc('show_in_sidebar')
            ->orderBy('name')
            ->get();
    }

    /** @return Collection<string, array> */
    protected function configBuildings(): Collection
    {
        return collect(config('campusmap.buildings', []))
            ->map(fn (array $building, string $id) => $this->present($id, $building));
    }

    /**
     * Daftar kampus dari config.
     *
     * Menerima dua bentuk agar kompatibel: string nama lama
     * ("Kampus A") maupun array eksplisit
     * (['slug' => 'kampus-a', 'name' => 'Kampus A']).
     *
     * @return Collection<int, array{id: null, slug: string, name: string}>
     */
    protected function configCampuses(): Collection
    {
        return collect(config('campusmap.campuses', []))
            ->map(function ($campus) {
                $name = is_array($campus)
                    ? (string) ($campus['name'] ?? '')
                    : (string) $campus;

                $slug = is_array($campus)
                    ? (string) ($campus['slug'] ?? '')
                    : '';

                return [
                    'id' => null,
                    'slug' => $slug !== '' ? $slug : Str::slug($name),
                    'name' => $name,
                ];
            })
            ->filter(fn (array $campus) => $campus['slug'] !== '' && $campus['name'] !== '')
            ->values();
    }

    /**
     * Ubah model Building menjadi bentuk array yang sama dengan data config.
     *
     * @return array<string, mixed>
     */
    protected function fromDatabase(Building $building): array
    {
        $badge = ($building->badge_label !== null || $building->badge_variant !== null)
            ? [
                'label' => $building->badge_label,
                'variant' => $building->badge_variant,
            ]
            : null;

        $marker = ($building->marker_icon !== null || $building->marker_tone !== null)
            ? [
                'icon' => $building->marker_icon,
                'tone' => $building->marker_tone,
            ]
            : null;

        $facilities = $building->facilities
            ->map(fn (Facility $facility) => [
                'icon' => $facility->icon,
                'label' => $facility->name,
            ])
            ->values()
            ->all();

        $floors = $building->floorPlans->count();

        return [
            'name' => $building->name,
            'campus' => $building->campus?->name ?? '',
            'campus_id' => $building->campus_id,
            'campus_slug' => $building->campus?->slug,
            'description' => $building->description,
            'badge' => $badge,
            'facilities' => $facilities,
            'floors' => $floors > 0 ? $floors : null,
            'photo' => null,
            'photo_url' => $this->photoUrl($building),
            'in_sidebar' => (bool) $building->show_in_sidebar,
            'lat' => (float) $building->latitude,
            'lng' => (float) $building->longitude,
            'marker' => $marker,
            'summary' => $building->summary,
        ];
    }

    /**
     * photo_path sudah berupa path relatif lengkap dari public, misalnya
     * "images/buildings/fakultas-teknik.jpg", sehingga tidak boleh diberi
     * prefix images/buildings/ lagi.
     */
    protected function photoUrl(Building $building): string
    {
        if ($building->photo_path) {
            return asset($building->photo_path);
        }

        return asset('images/buildings/placeholder.svg');
    }

    protected function present(string $id, array $b): array
    {
        $b += [
            'description' => null,
            'summary' => null,
            'badge' => null,
            'facilities' => [],
            'floors' => null,
            'photo' => null,
            'marker' => null,
            'in_sidebar' => false,
        ];

        $campus = $b['campus'] ?? '';
        $configCampus = $this->configCampuses()->firstWhere('name', $campus);
        $campusSlug = $configCampus['slug'] ?? Str::slug($campus);

        return $b + [
            'id' => $id,
            'campus_id' => null,
            'campus_slug' => $campusSlug !== '' ? $campusSlug : null,
            'meta' => $campus,
            'meta_detail' => $campus,
            'photo_url' => asset('images/buildings/'.($b['photo'] ?? 'placeholder.svg')),
            'indoor_label' => 'Explore Indoor Map'.($b['floors'] ? " · {$b['floors']} Lantai" : ''),
        ];
    }
}
