<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Campus;
use App\Models\Facility;
use App\Models\FloorPlan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminBuildingPageTest extends TestCase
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

    public function test_building_index_page_is_accessible(): void
    {
        $campus = $this->makeCampus();
        $this->makeBuilding($campus, 'gedung-a', 'Gedung A');

        $response = $this->get('/admin/gedung');

        $response->assertOk();
        $response->assertSee('Gedung A');
        $response->assertSee('Kampus A');
        $response->assertSee('Detail');
        $response->assertDontSee('Hapus');
        $response->assertDontSee('Edit');
    }

    public function test_building_index_only_uses_database_data(): void
    {
        $campus = $this->makeCampus();
        $this->makeBuilding($campus, 'gedung-db', 'Gedung Database');

        config(['campusmap.buildings' => [
            'gedung-config' => [
                'name' => 'Gedung Dari Config',
                'campus' => 'Kampus A',
                'lat' => -7.1,
                'lng' => 112.1,
            ],
        ]]);

        $response = $this->get('/admin/gedung');

        $response->assertSee('Gedung Database');
        $response->assertDontSee('Gedung Dari Config');
    }

    public function test_building_index_is_sorted_by_name(): void
    {
        $campus = $this->makeCampus();
        $this->makeBuilding($campus, 'zeta', 'Zeta');
        $this->makeBuilding($campus, 'alpha', 'Alpha');
        $this->makeBuilding($campus, 'beta', 'Beta');

        $response = $this->get('/admin/gedung');

        $response->assertSeeInOrder(['Alpha', 'Beta', 'Zeta']);
    }

    public function test_building_index_paginates_ten_per_page(): void
    {
        $campus = $this->makeCampus();

        for ($i = 1; $i <= 12; $i++) {
            $number = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            $this->makeBuilding($campus, 'gedung-' . $i, 'Gedung ' . $number);
        }

        $first = $this->get('/admin/gedung');

        $first->assertOk();
        $first->assertSee('Gedung 01');
        $first->assertSee('Gedung 10');
        $first->assertDontSee('Gedung 11');
        $first->assertDontSee('Gedung 12');

        $second = $this->get('/admin/gedung?page=2');

        $second->assertOk();
        $second->assertSee('Gedung 11');
        $second->assertSee('Gedung 12');
        $second->assertDontSee('Gedung 01');
    }

    public function test_building_index_shows_campus_name(): void
    {
        $campus = $this->makeCampus('kampus-b', 'Kampus B');
        $this->makeBuilding($campus, 'gedung-b', 'Gedung B');

        $response = $this->get('/admin/gedung');

        $response->assertSee('Kampus B');
    }

    public function test_building_detail_page_is_accessible(): void
    {
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');

        $response = $this->get(route('admin.buildings.show', $building));

        $response->assertOk();
        $response->assertSee('Gedung A');
        $response->assertSee('Kampus A');
        $response->assertSee('Kembali ke daftar gedung');
    }

    public function test_building_detail_uses_building_service_photo_resolver(): void
    {
        $campus = $this->makeCampus();
        $withPhoto = $this->makeBuilding($campus, 'dengan-foto', 'Gedung Dengan Foto', [
            'photo_path' => 'images/buildings/fakultas-teknik.jpg',
        ]);
        $withoutPhoto = $this->makeBuilding($campus, 'tanpa-foto', 'Gedung Tanpa Foto', [
            'photo_path' => null,
        ]);

        $this->get(route('admin.buildings.show', $withPhoto))
            ->assertOk()
            ->assertSee(asset('images/buildings/fakultas-teknik.jpg'));

        $this->get(route('admin.buildings.show', $withoutPhoto))
            ->assertOk()
            ->assertSee(asset('images/buildings/placeholder.svg'));
    }

    public function test_building_detail_hides_empty_address_and_description(): void
    {
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'tanpa-alamat', 'Gedung Minimal');

        $response = $this->get(route('admin.buildings.show', $building));

        $response->assertDontSee('Alamat');
        $response->assertDontSee('Deskripsi');
        $response->assertSee('Belum ada fasilitas tersedia.');
        $response->assertSee('Denah lantai belum tersedia.');
    }

    public function test_building_detail_shows_address_and_description_when_present(): void
    {
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'lengkap', 'Gedung Lengkap', [
            'address' => 'Jl. Ketintang No. 1',
            'description' => 'Gedung serbaguna kampus.',
        ]);

        $response = $this->get(route('admin.buildings.show', $building));

        $response->assertSee('Alamat');
        $response->assertSee('Jl. Ketintang No. 1');
        $response->assertSee('Deskripsi');
        $response->assertSee('Gedung serbaguna kampus.');
    }

    public function test_building_detail_shows_facilities_and_ordered_floor_plans(): void
    {
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'relasi', 'Gedung Relasi');

        $wifi = Facility::create(['slug' => 'wifi', 'name' => 'Wi-Fi', 'icon' => 'wifi']);
        $parkir = Facility::create(['slug' => 'parkir', 'name' => 'Parkir', 'icon' => 'bike']);
        $building->facilities()->attach([$wifi->id, $parkir->id]);

        FloorPlan::create([
            'building_id' => $building->id,
            'floor_number' => 2,
            'image_path' => 'images/floors/lantai-2.jpg',
        ]);
        FloorPlan::create([
            'building_id' => $building->id,
            'floor_number' => 1,
            'image_path' => 'images/floors/lantai-1.jpg',
        ]);

        $response = $this->get(route('admin.buildings.show', $building));

        $response->assertSee('Wi-Fi');
        $response->assertSee('Parkir');
        $response->assertSee('2 denah');
        $response->assertSeeInOrder(['Lantai 1', 'Lantai 2']);
    }

    public function test_building_index_uses_relative_storage_url_for_uploaded_photo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('building-photos/foto-baru.jpg', 'isi');

        $campus = $this->makeCampus();
        $this->makeBuilding($campus, 'gedung-storage', 'Gedung Storage', [
            'photo_path' => 'building-photos/foto-baru.jpg',
        ]);

        $response = $this->get('/admin/gedung');

        $response->assertOk();
        $response->assertSee('/storage/building-photos/foto-baru.jpg', false);
        $response->assertDontSee('ngrok-free.dev/storage/building-photos/foto-baru.jpg');
    }

    public function test_building_detail_returns_404_for_missing_building(): void
    {
        $this->get('/admin/gedung/999999')->assertNotFound();
    }
}
