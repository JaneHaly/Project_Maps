<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

/**
 * Validasi edit denah. Gedung tidak dapat diubah, sehingga building_id
 * tidak termasuk field yang diperbarui.
 */
class UpdateFloorPlanRequest extends StoreFloorPlanRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $floorPlan = $this->route('floorPlan');

        return [
            'floor_number' => [
                'required',
                'integer',
                'min:1',
                'max:255',
                Rule::unique('floor_plans', 'floor_number')
                    ->where(fn ($query) => $query->where('building_id', $floorPlan?->building_id))
                    ->ignore($floorPlan),
            ],
            'name' => ['nullable', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:5120'],
        ];
    }
}
