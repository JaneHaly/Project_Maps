<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Campus;
use App\Models\FloorPlan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNavigationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAsAdmin();
    }

    /**
     * @return array{0: Campus, 1: Building, 2: FloorPlan}
     */
    private function seedData(): array
    {
        $campus = Campus::create(['slug' => 'kampus-a', 'name' => 'Kampus A']);
        $building = Building::create([
            'campus_id' => $campus->id,
            'slug' => 'gedung-a',
            'name' => 'Gedung A',
            'latitude' => -7.3,
            'longitude' => 112.7,
        ]);
        $floorPlan = FloorPlan::create([
            'building_id' => $building->id,
            'floor_number' => 1,
            'image_path' => 'images/floors/lantai-1.png',
        ]);

        return [$campus, $building, $floorPlan];
    }

    /**
     * Sidebar desktop dan menu mobile memakai sumber status yang sama,
     * sehingga menu aktif harus muncul tepat dua kali dan tidak ada menu lain.
     */
    private function assertActiveMenu(string $url, string $routeName): void
    {
        $response = $this->get($url);
        $response->assertOk();

        $html = $response->getContent();
        $href = route($routeName);

        $this->assertSame(
            2,
            preg_match_all('/href="' . preg_quote($href, '/') . '"\s+aria-current="page"/', $html),
            "Menu {$routeName} tidak aktif pada {$url}."
        );

        $this->assertSame(
            2,
            substr_count($html, 'aria-current="page"'),
            "Ada menu aktif lain selain {$routeName} pada {$url}."
        );
    }

    public function test_dashboard_menu_is_only_active_on_dashboard(): void
    {
        $this->assertActiveMenu('/admin', 'admin.dashboard');
    }

    public function test_kampus_and_fasilitas_menus(): void
    {
        $this->seedData();

        $this->assertActiveMenu('/admin/kampus', 'admin.campuses.index');
        $this->assertActiveMenu('/admin/fasilitas', 'admin.facilities.index');
    }

    public function test_gedung_menu_is_active_on_all_building_pages(): void
    {
        [, $building] = $this->seedData();

        $this->assertActiveMenu('/admin/gedung', 'admin.buildings.index');
        $this->assertActiveMenu('/admin/gedung/create', 'admin.buildings.index');
        $this->assertActiveMenu('/admin/gedung/' . $building->id, 'admin.buildings.index');
        $this->assertActiveMenu('/admin/gedung/' . $building->id . '/edit', 'admin.buildings.index');
    }

    public function test_floor_plan_menu_is_active_on_all_floor_plan_pages(): void
    {
        [, , $floorPlan] = $this->seedData();

        $this->assertActiveMenu('/admin/denah-lantai', 'admin.floor-plans.index');
        $this->assertActiveMenu('/admin/denah-lantai/create', 'admin.floor-plans.index');
        $this->assertActiveMenu('/admin/denah-lantai/' . $floorPlan->id, 'admin.floor-plans.index');
        $this->assertActiveMenu('/admin/denah-lantai/' . $floorPlan->id . '/edit', 'admin.floor-plans.index');
    }
}
