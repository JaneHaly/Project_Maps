<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    /**
     * Seed data sistem fasilitas.
     */
    public function run(): void
    {
        $facilities = [
            ['slug' => 'parkir', 'name' => 'Parkir', 'icon' => 'bike'],
            ['slug' => 'wifi', 'name' => 'Wi-Fi', 'icon' => 'wifi'],
            ['slug' => 'masjid', 'name' => 'Masjid', 'icon' => 'moon-star'],
            ['slug' => 'toilet', 'name' => 'Toilet', 'icon' => 'bath'],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(
                ['slug' => $facility['slug']],
                [
                    'name' => $facility['name'],
                    'icon' => $facility['icon'],
                ]
            );
        }
    }
}
