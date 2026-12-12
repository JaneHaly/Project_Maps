<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\Campus;
use Illuminate\Database\Seeder;

class BuildingSeeder extends Seeder
{
    /**
     * Seed enam gedung awal.
     *
     * Deskripsi, alamat, dan penugasan fasilitas sengaja dikosongkan agar
     * dapat diisi oleh admin pada tahap berikutnya.
     */
    public function run(): void
    {
        $campus = Campus::where('slug', 'kampus-a')->firstOrFail();

        $buildings = [
            [
                'slug' => 'fakultas-teknik',
                'name' => 'Fakultas Teknik',
                'latitude' => -7.315705,
                'longitude' => 112.726982,
                'photo_path' => 'images/buildings/fakultas-teknik.jpg',
                'summary' => null,
                'badge_label' => 'Buka',
                'badge_variant' => 'success',
                'marker_icon' => 'building-2',
                'marker_tone' => 'featured',
                'show_in_sidebar' => true,
            ],
            [
                'slug' => 'perpustakaan',
                'name' => 'Perpustakaan Pusat',
                'latitude' => -7.314178,
                'longitude' => 112.725980,
                'photo_path' => null,
                'summary' => 'Ruang baca tenang, coworking space, dan Wi-Fi cepat.',
                'badge_label' => 'Indoor',
                'badge_variant' => 'accent',
                'marker_icon' => 'waves',
                'marker_tone' => 'info',
                'show_in_sidebar' => true,
            ],
            [
                'slug' => 'gedung-a1',
                'name' => 'Gedung A1 · Rektorat',
                'latitude' => -7.317183,
                'longitude' => 112.725734,
                'photo_path' => null,
                'summary' => 'Pusat administrasi mahasiswa dan auditorium utama.',
                'badge_label' => 'Indoor',
                'badge_variant' => 'accent',
                'marker_icon' => 'graduation-cap',
                'marker_tone' => 'primary',
                'show_in_sidebar' => true,
            ],
            [
                'slug' => 'food-court',
                'name' => 'Food Court G1',
                'latitude' => -7.314301,
                'longitude' => 112.726751,
                'photo_path' => null,
                'summary' => '12 tenant makanan & minuman kampus.',
                'badge_label' => 'Kuliner',
                'badge_variant' => 'warning',
                'marker_icon' => 'utensils',
                'marker_tone' => 'warning',
                'show_in_sidebar' => true,
            ],
            [
                'slug' => 'masjid',
                'name' => 'Masjid Kampus',
                'latitude' => -7.313768,
                'longitude' => 112.725260,
                'photo_path' => null,
                'summary' => null,
                'badge_label' => null,
                'badge_variant' => null,
                'marker_icon' => 'moon-star',
                'marker_tone' => 'success',
                'show_in_sidebar' => false,
            ],
            [
                'slug' => 'parkir',
                'name' => 'Area Parkir FT',
                'latitude' => -7.316140,
                'longitude' => 112.727477,
                'photo_path' => null,
                'summary' => null,
                'badge_label' => null,
                'badge_variant' => null,
                'marker_icon' => 'parking-circle',
                'marker_tone' => 'warning',
                'show_in_sidebar' => false,
            ],
        ];

        foreach ($buildings as $building) {
            Building::updateOrCreate(
                ['slug' => $building['slug']],
                array_merge($building, [
                    'campus_id' => $campus->id,
                    'description' => null,
                    'address' => null,
                ])
            );
        }
    }
}
