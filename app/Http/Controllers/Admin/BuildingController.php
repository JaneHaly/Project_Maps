<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBuildingRequest;
use App\Http\Requests\Admin\UpdateBuildingRequest;
use App\Models\Building;
use App\Models\Campus;
use App\Services\BuildingService;
use App\Services\FloorPlanImageService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BuildingController extends Controller
{
    public function __construct(
        private readonly BuildingService $buildings,
        private readonly FloorPlanImageService $floorPlanImages,
    ) {
    }

    /**
     * Daftar gedung (read-only) dengan pagination 10 per halaman.
     */
    public function index(): View
    {
        $buildings = Building::query()
            ->with('campus')
            ->orderBy('name')
            ->paginate(10);

        return view('pages.admin.buildings', [
            'buildings' => $buildings,
            // URL foto tetap memakai resolver BuildingService yang sama dengan Maps.
            'photoUrls' => $buildings->getCollection()
                ->mapWithKeys(fn (Building $building) => [
                    $building->id => $this->buildings->photoUrlFromPath($building->photo_path),
                ]),
        ]);
    }

    /**
     * Form tambah gedung.
     */
    public function create(): View
    {
        return view('pages.admin.building-create', [
            'campuses' => Campus::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Simpan gedung baru.
     */
    public function store(StoreBuildingRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Foto disimpan lebih dulu agar path-nya bisa ikut tersimpan.
        $photoPath = $request->hasFile('photo')
            ? $this->storePhoto($request->file('photo'))
            : null;

        try {
            $building = $this->createWithUniqueSlug($data, $photoPath);
        } catch (\Throwable $exception) {
            // Jangan tinggalkan file upload yang tidak dipakai database.
            if ($photoPath !== null) {
                Storage::disk('public')->delete($photoPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.buildings.show', $building)
            ->with('status', 'Gedung baru berhasil ditambahkan.');
    }

    /**
     * Buat gedung dengan slug unik. Jika terjadi bentrok slug (race condition),
     * coba lagi dengan suffix berikutnya.
     *
     * @param  array<string, mixed>  $data
     */
    private function createWithUniqueSlug(array $data, ?string $photoPath): Building
    {
        for ($attempt = 1; ; $attempt++) {
            try {
                return Building::create([
                    'campus_id' => $data['campus_id'],
                    'slug' => $this->uniqueSlug($data['name']),
                    'name' => $data['name'],
                    'address' => $data['address'] ?? null,
                    'description' => $data['description'] ?? null,
                    'latitude' => $data['latitude'],
                    'longitude' => $data['longitude'],
                    'photo_path' => $photoPath,
                ]);
            } catch (UniqueConstraintViolationException $exception) {
                if ($attempt >= 3) {
                    throw $exception;
                }
            }
        }
    }

    /**
     * Slug dari nama gedung; nama gedung sendiri tidak dipaksa unik.
     * $ignore dipakai saat edit agar gedung yang sedang diubah tidak dihitung.
     */
    private function uniqueSlug(string $name, ?Building $ignore = null): string
    {
        $base = Str::slug($name) ?: 'gedung';
        $slug = $base;
        $suffix = 2;

        while (Building::query()
            ->where('slug', $slug)
            ->when($ignore !== null, fn ($query) => $query->whereKeyNot($ignore->getKey()))
            ->exists()) {
            $slug = $base . '-' . $suffix;
            $suffix++;
        }

        return $slug;
    }

    /**
     * Simpan foto gedung baru pada disk public (folder building-photos).
     */
    private function storePhoto(UploadedFile $photo): string
    {
        return $photo->store(BuildingService::STORAGE_PHOTO_DIRECTORY, 'public');
    }

    /**
     * Form edit gedung. Kampus hanya ditampilkan, tidak dapat diubah.
     */
    public function edit(Building $building): View
    {
        $building->load('campus');

        return view('pages.admin.building-edit', [
            'building' => $building,
            'photoUrl' => $this->buildings->photoUrlFromPath($building->photo_path),
        ]);
    }

    /**
     * Perbarui gedung. campus_id sengaja tidak pernah dimasukkan ke data update.
     */
    public function update(UpdateBuildingRequest $request, Building $building): RedirectResponse
    {
        $data = $request->validated();
        $oldPhotoPath = $building->photo_path;
        $newPhotoPath = $request->hasFile('photo')
            ? $this->storePhoto($request->file('photo'))
            : null;

        $attributes = [
            'name' => $data['name'],
            'address' => $data['address'] ?? null,
            'description' => $data['description'] ?? null,
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
        ];

        if ($newPhotoPath !== null) {
            $attributes['photo_path'] = $newPhotoPath;
        }

        $renamed = $data['name'] !== $building->name;

        try {
            $this->updateWithUniqueSlug($building, $attributes, $renamed);
        } catch (\Throwable $exception) {
            // Foto baru belum dipakai database mana pun.
            if ($newPhotoPath !== null) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            throw $exception;
        }

        // Baru setelah database berhasil, foto lama boleh dibersihkan.
        if ($newPhotoPath !== null) {
            $this->deletePhotoIfUnused($oldPhotoPath, protectConfigFallback: true);
        }

        return redirect()
            ->route('admin.buildings.show', $building)
            ->with('status', 'Data gedung berhasil diperbarui.');
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function updateWithUniqueSlug(Building $building, array $attributes, bool $renamed): void
    {
        for ($attempt = 1; ; $attempt++) {
            try {
                $payload = $attributes;

                if ($renamed) {
                    $payload['slug'] = $this->uniqueSlug($attributes['name'], $building);
                }

                $building->update($payload);

                return;
            } catch (UniqueConstraintViolationException $exception) {
                if ($attempt >= 3) {
                    throw $exception;
                }
            }
        }
    }

    /**
     * Hapus gedung beserta relasi fasilitas dan denahnya.
     *
     * Cascade database menghapus pivot fasilitas dan record denah. File fisik
     * baru dibersihkan setelah transaksi database berhasil.
     */
    public function destroy(Building $building): RedirectResponse
    {
        $photoPath = $building->photo_path;
        $floorPlanPaths = $building->floorPlans()->pluck('image_path')->all();

        try {
            DB::transaction(fn () => $building->delete());
        } catch (\Throwable $exception) {
            report($exception);

            return redirect()
                ->route('admin.buildings.index')
                ->with('error', 'Gedung gagal dihapus. Silakan coba lagi.');
        }

        // Database sudah berhasil dihapus. Kegagalan pembersihan file hanya
        // dicatat agar pengguna tidak menerima informasi kegagalan database.
        try {
            $this->deletePhotoIfUnused($photoPath, protectConfigFallback: true);

            foreach ($floorPlanPaths as $path) {
                $this->floorPlanImages->deleteIfUnused($path);
            }
        } catch (\Throwable $exception) {
            report($exception);
        }

        return redirect()
            ->route('admin.buildings.index')
            ->with('status', 'Gedung berhasil dihapus.');
    }

    /**
     * Hapus file foto lama hanya jika tidak direferensikan gedung lain.
     */
    private function deletePhotoIfUnused(?string $path, bool $protectConfigFallback = false): void
    {
        if ($path === null || $path === '' || $path === BuildingService::PHOTO_PLACEHOLDER) {
            return;
        }

        if (Building::query()->where('photo_path', $path)->exists()) {
            return;
        }

        if ($protectConfigFallback && $this->legacyPhotoUsedByConfig($path)) {
            Log::warning('Foto legacy masih dipakai konfigurasi fallback, file dipertahankan: ' . $path);

            return;
        }

        if (str_starts_with($path, BuildingService::STORAGE_PHOTO_DIRECTORY . '/')) {
            Storage::disk('public')->delete($path);

            return;
        }

        File::delete(public_path($path));
    }

    /**
     * Apakah foto legacy masih direferensikan config/campusmap.php?
     */
    private function legacyPhotoUsedByConfig(string $path): bool
    {
        $normalized = ltrim($path, '/');

        return collect(config('campusmap.buildings', []))
            ->contains(function ($building) use ($normalized) {
                $photo = is_array($building) ? ($building['photo'] ?? null) : null;

                if (! is_string($photo) || $photo === '') {
                    return false;
                }

                $photoPath = str_starts_with($photo, 'images/') ? $photo : 'images/buildings/' . $photo;

                return ltrim($photoPath, '/') === $normalized;
            });
    }

    /**
     * Detail satu gedung beserta fasilitas dan denah lantainya.
     */
    public function show(Building $building): View
    {
        $building->load([
            'campus',
            'facilities',
            'floorPlans' => fn ($query) => $query->orderBy('floor_number'),
        ]);

        return view('pages.admin.building-detail', [
            'building' => $building,
            'photoUrl' => $this->buildings->photoUrlFromPath($building->photo_path),
        ]);
    }
}
