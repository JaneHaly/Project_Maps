<?php

namespace Database\Seeders;

use App\Models\Campus;
use Illuminate\Database\Seeder;

class CampusSeeder extends Seeder
{
    /**
     * Seed data sistem kampus.
     */
    public function run(): void
    {
        $campuses = [
            ['slug' => 'kampus-a', 'name' => 'Kampus A'],
            ['slug' => 'kampus-b', 'name' => 'Kampus B'],
            ['slug' => 'kampus-c', 'name' => 'Kampus C'],
        ];

        foreach ($campuses as $campus) {
            Campus::updateOrCreate(
                ['slug' => $campus['slug']],
                ['name' => $campus['name']]
            );
        }
    }
}
