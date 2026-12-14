<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFloorPlanRequest extends FormRequest
{
    /**
     * Route admin belum memakai middleware role.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'building_id' => ['required', 'integer', 'exists:buildings,id'],
            'floor_number' => [
                'required',
                'integer',
                'min:1',
                'max:255',
                Rule::unique('floor_plans', 'floor_number')
                    ->where(fn ($query) => $query->where('building_id', $this->input('building_id'))),
            ],
            'name' => ['nullable', 'string', 'max:100'],
            'image' => ['required', 'image', 'mimes:png,jpg,jpeg', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'building_id.required' => 'Gedung wajib dipilih.',
            'building_id.integer' => 'Gedung yang dipilih tidak valid.',
            'building_id.exists' => 'Gedung yang dipilih tidak ditemukan.',
            'floor_number.required' => 'Nomor lantai wajib diisi.',
            'floor_number.integer' => 'Nomor lantai harus berupa angka bulat.',
            'floor_number.min' => 'Nomor lantai minimal 1.',
            'floor_number.max' => 'Nomor lantai maksimal 255.',
            'floor_number.unique' => 'Nomor lantai ini sudah memiliki denah pada gedung tersebut.',
            'name.string' => 'Nama lantai harus berupa teks.',
            'name.max' => 'Nama lantai maksimal 100 karakter.',
            'image.required' => 'Gambar denah wajib diunggah.',
            'image.image' => 'Gambar denah harus berupa gambar.',
            'image.mimes' => 'Gambar denah harus berformat PNG, JPG, atau JPEG.',
            'image.max' => 'Ukuran gambar denah maksimal 5 MB.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'building_id' => 'gedung',
            'floor_number' => 'nomor lantai',
            'name' => 'nama lantai',
            'image' => 'gambar denah',
        ];
    }
}
