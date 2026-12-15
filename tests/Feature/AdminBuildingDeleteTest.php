<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Campus;
use App\Models\Facility;
use App\Models\FloorPlan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class AdminBuildingDeleteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAsAdmin();
    }

    private function makeCampus(string $slug = 'kampus-a', string $name = 'Kampus A'): Campus
    {
        return Campus::create(['slug' => $slug, 'name' => $name]);
    }

    private function makeBuilding(Campus $campus, string $slug, string $name, array $overrides = []): Building
    {
        return Building::create(array_merge([
            'campus_id' => $campus->id,
            'slug' => $slug,
            'name' => $name,
            'latitude' => -7.3,
            'longitude' => 112.7,
        ], $overrides));
    }

    private function makeFloor(Building $building, int $number, string $imagePath): FloorPlan
    {
        return FloorPlan::create([
            'building_id' => $building->id,
            'floor_number' => $number,
            'image_path' => $imagePath,
        ]);
    }

    public function test_delete_route_is_available(): void
    {
        $this->assertTrue(Route::has('admin.buildings.destroy'));
    }

    public function test_building_is_deleted(): void
    {
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A');

        $this->delete(route('admin.buildings.destroy', $building))->assertRedirect(route('admin.buildings.index'));

        $this->assertDatabaseMissing('buildings', ['id' => $building->id]);
    }

    public function test_facility_pivot_of_deleted_building_is_removed(): void
    {
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');
        $facility = Facility::create(['slug' => 'wifi', 'name' => 'Wi-Fi', 'icon' => 'wifi']);
        $building->facilities()->attach($facility);

        $this->delete(route('admin.buildings.destroy', $building));

        $this->assertDatabaseMissing('building_facility', ['building_id' => $building->id, 'facility_id' => $facility->id]);
    }

    public function test_master_facilities_remain(): void
    {
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');
        $facility = Facility::create(['slug' => 'wifi', 'name' => 'Wi-Fi', 'icon' => 'wifi']);
        $building->facilities()->attach($facility);

        $this->delete(route('admin.buildings.destroy', $building));

        $this->assertDatabaseHas('facilities', ['id' => $facility->id, 'slug' => 'wifi']);
        $this->assertSame(1, Facility::count());
    }

    public function test_facility_pivot_of_other_building_is_kept(): void
    {
        $campus = $this->makeCampus();
        $deleted = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');
        $other = $this->makeBuilding($campus, 'gedung-b', 'Gedung B');
        $facility = Facility::create(['slug' => 'wifi', 'name' => 'Wi-Fi', 'icon' => 'wifi']);
        $other->facilities()->attach($facility);

        $this->delete(route('admin.buildings.destroy', $deleted));

        $this->assertDatabaseHas('building_facility', ['building_id' => $other->id, 'facility_id' => $facility->id]);
    }

    public function test_floor_plans_of_deleted_building_are_removed(): void
    {
        Storage::fake('public');
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A');
        $floor = $this->makeFloor($building, 1, 'floor-plans/lantai-1.jpg');

        $this->delete(route('admin.buildings.destroy', $building));

        $this->assertDatabaseMissing('floor_plans', ['id' => $floor->id]);
    }

    public function test_floor_plans_of_other_building_are_kept(): void
    {
        Storage::fake('public');
        $campus = $this->makeCampus();
        $deleted = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');
        $other = $this->makeBuilding($campus, 'gedung-b', 'Gedung B');
        $floor = $this->makeFloor($other, 1, 'floor-plans/other-1.jpg');

        $this->delete(route('admin.buildings.destroy', $deleted));

        $this->assertDatabaseHas('floor_plans', ['id' => $floor->id]);
    }

    public function test_campus_remains(): void
    {
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');

        $this->delete(route('admin.buildings.destroy', $building));

        $this->assertDatabaseHas('campuses', ['id' => $campus->id, 'slug' => 'kampus-a']);
    }

    public function test_storage_photo_is_deleted_when_unused(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('building-photos/lama.jpg', 'isi');
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A', ['photo_path' => 'building-photos/lama.jpg']);

        $this->delete(route('admin.buildings.destroy', $building));

        Storage::disk('public')->assertMissing('building-photos/lama.jpg');
    }

    public function test_storage_photo_is_kept_when_used_by_another_building(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('building-photos/bersama.jpg', 'isi');
        $campus = $this->makeCampus();
        $deleted = $this->makeBuilding($campus, 'gedung-a', 'Gedung A', ['photo_path' => 'building-photos/bersama.jpg']);
        $this->makeBuilding($campus, 'gedung-b', 'Gedung B', ['photo_path' => 'building-photos/bersama.jpg']);

        $this->delete(route('admin.buildings.destroy', $deleted));

        Storage::disk('public')->assertExists('building-photos/bersama.jpg');
    }

    public function test_placeholder_photo_is_never_deleted(): void
    {
        $placeholder = 'images/buildings/placeholder.svg';
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A', ['photo_path' => $placeholder]);

        $this->delete(route('admin.buildings.destroy', $building));

        $this->assertFileExists(public_path($placeholder));
    }

    public function test_legacy_photo_is_kept_when_used_by_database(): void
    {
        $legacy = 'images/buildings/fakultas-teknik.jpg';
        $campus = $this->makeCampus();
        $deleted = $this->makeBuilding($campus, 'gedung-a', 'Gedung A', ['photo_path' => $legacy]);
        $this->makeBuilding($campus, 'gedung-b', 'Gedung B', ['photo_path' => $legacy]);

        $this->delete(route('admin.buildings.destroy', $deleted));

        $this->assertFileExists(public_path($legacy));
    }

    public function test_legacy_photo_is_kept_when_used_by_config_fallback(): void
    {
        $legacy = 'images/buildings/fakultas-teknik.jpg';
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A', ['photo_path' => $legacy]);

        config(['campusmap.buildings' => [
            'config-only' => [
                'name' => 'Gedung Config',
                'campus' => 'Kampus A',
                'photo' => 'fakultas-teknik.jpg',
            ],
        ]]);

        $this->delete(route('admin.buildings.destroy', $building));

        $this->assertDatabaseMissing('buildings', ['id' => $building->id]);
        $this->assertFileExists(public_path($legacy));
    }

    public function test_floor_plan_file_is_deleted_when_unused(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('floor-plans/lantai-1.jpg', 'isi');
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A');
        $this->makeFloor($building, 1, 'floor-plans/lantai-1.jpg');

        $this->delete(route('admin.buildings.destroy', $building));

        Storage::disk('public')->assertMissing('floor-plans/lantai-1.jpg');
    }

    public function test_floor_plan_file_is_kept_when_used_by_another_record(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('floor-plans/bersama.jpg', 'isi');
        $campus = $this->makeCampus();
        $deleted = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');
        $other = $this->makeBuilding($campus, 'gedung-b', 'Gedung B');
        $this->makeFloor($deleted, 1, 'floor-plans/bersama.jpg');
        $shared = $this->makeFloor($other, 1, 'floor-plans/bersama.jpg');

        $this->delete(route('admin.buildings.destroy', $deleted));

        Storage::disk('public')->assertExists('floor-plans/bersama.jpg');
        $this->assertDatabaseHas('floor_plans', ['id' => $shared->id]);
    }

    public function test_files_are_kept_when_database_deletion_fails(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('building-photos/foto.jpg', 'isi');
        Storage::disk('public')->put('floor-plans/lantai-1.jpg', 'isi');
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A', ['photo_path' => 'building-photos/foto.jpg']);
        $this->makeFloor($building, 1, 'floor-plans/lantai-1.jpg');

        Building::deleting(function (): void {
            throw new RuntimeException('database gagal');
        });

        $response = $this->delete(route('admin.buildings.destroy', $building));

        $response->assertRedirect(route('admin.buildings.index'));
        $response->assertSessionHas('error', 'Gedung gagal dihapus. Silakan coba lagi.');
        $this->assertDatabaseHas('buildings', ['id' => $building->id]);
        $this->assertDatabaseHas('floor_plans', ['building_id' => $building->id]);
        Storage::disk('public')->assertExists('building-photos/foto.jpg');
        Storage::disk('public')->assertExists('floor-plans/lantai-1.jpg');
    }

    public function test_success_redirects_and_shows_notification(): void
    {
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A');

        $response = $this->delete(route('admin.buildings.destroy', $building));

        $response->assertRedirect(route('admin.buildings.index'));
        $response->assertSessionHas('status', 'Gedung berhasil dihapus.');
    }

    public function test_missing_building_returns_404(): void
    {
        $this->delete('/admin/gedung/999999')->assertNotFound();
    }
}
