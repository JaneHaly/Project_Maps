<?php

namespace App\Services;

use App\Models\FloorPlan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * Satu tempat untuk URL dan pembersihan file gambar denah.
 *
 * Gambar lama tersimpan langsung di public (images/floors/...) dan gambar
 * baru dari Admin tersimpan pada disk public (floor-plans/...).
 */
class FloorPlanImageService
{
    public const STORAGE_DIRECTORY = 'floor-plans';

    public const LEGACY_DIRECTORY = 'images/floors';

    /**
     * URL gambar denah untuk path legacy maupun Storage.
     */
    public function url(?string $path): ?string
    {
        $path = $this->normalize($path);

        if ($path === '') {
            return null;
        }

        if (str_starts_with($path, self::STORAGE_DIRECTORY . '/')) {
            return Storage::disk('public')->url($path);
        }

        return asset($path);
    }

    /**
     * Hapus file hanya jika tidak direferensikan record denah lain.
     */
    public function deleteIfUnused(?string $path): void
    {
        $path = $this->normalize($path);

        if ($path === '') {
            return;
        }

        if (FloorPlan::query()->where('image_path', $path)->exists()) {
            return;
        }

        if (str_starts_with($path, self::STORAGE_DIRECTORY . '/')) {
            Storage::disk('public')->delete($path);

            return;
        }

        if (str_starts_with($path, self::LEGACY_DIRECTORY . '/')) {
            File::delete(public_path($path));

            return;
        }

        // Lokasi tidak dikenali: pertahankan file dan catat untuk ditangani manual.
        Log::warning('File denah tidak dihapus karena lokasinya tidak dikenali: ' . $path);
    }

    private function normalize(?string $path): string
    {
        return $path !== null ? ltrim(trim($path), '/') : '';
    }
}
