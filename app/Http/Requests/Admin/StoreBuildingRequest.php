<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreBuildingRequest extends FormRequest
{
    /**
     * Route admin belum memakai middleware role, jadi otorisasi
     * ditangani di lapisan route.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'campus_id' => ['required', 'integer', 'exists:campuses,id'],
            'address' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:500'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama gedung wajib diisi.',
            'name.string' => 'Nama gedung harus berupa teks.',
            'name.max' => 'Nama gedung maksimal 100 karakter.',
            'campus_id.required' => 'Kampus wajib dipilih.',
            'campus_id.integer' => 'Kampus yang dipilih tidak valid.',
            'campus_id.exists' => 'Kampus yang dipilih tidak ditemukan.',
            'address.string' => 'Alamat harus berupa teks.',
            'address.max' => 'Alamat maksimal 255 karakter.',
            'description.string' => 'Deskripsi harus berupa teks.',
            'description.max' => 'Deskripsi maksimal 500 karakter.',
            'latitude.required' => 'Latitude wajib diisi.',
            'latitude.numeric' => 'Latitude harus berupa angka.',
            'latitude.between' => 'Latitude harus berada di antara -90 sampai 90.',
            'longitude.required' => 'Longitude wajib diisi.',
            'longitude.numeric' => 'Longitude harus berupa angka.',
            'longitude.between' => 'Longitude harus berada di antara -180 sampai 180.',
            'photo.image' => 'Foto harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat PNG, JPG, atau JPEG.',
            'photo.max' => 'Ukuran foto maksimal 5 MB.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama gedung',
            'campus_id' => 'kampus',
            'address' => 'alamat',
            'description' => 'deskripsi',
            'latitude' => 'latitude',
            'longitude' => 'longitude',
            'photo' => 'foto',
        ];
    }
}
