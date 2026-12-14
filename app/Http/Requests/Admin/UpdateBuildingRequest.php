<?php

namespace App\Http\Requests\Admin;

/**
 * Validasi edit gedung.
 *
 * Mewarisi otorisasi, pesan bahasa Indonesia, dan atribut dari
 * StoreBuildingRequest; hanya aturannya yang berbeda. campus_id tidak
 * termasuk field yang dapat diperbarui.
 */
class UpdateBuildingRequest extends StoreBuildingRequest
{
    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ];
    }
}
