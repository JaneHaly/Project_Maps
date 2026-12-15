<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Campus;
use App\Models\Facility;
use App\Models\FloorPlan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminFloorPlanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAsAdmin();
    }

    private const TINY_PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=';

    private function makeCampus(string $slug = 'kampus-a', string $name = 'Kampus A'): Campus
    {
        return Campus::create(['slug' => $slug, 'name' => $name]);
    }

    private function makeBuilding(Campus $campus, string $slug, string $name): Building
    {
        return Building::create([
            'campus_id' => $campus->id,
            'slug' => $slug,
            'name' => $name,
            'latitude' => -7.3,
            'longitude' => 112.7,
        ]);
    }

    private function makeFloor(Building $building, int $number, array $overrides = []): FloorPlan
    {
        return FloorPlan::create(array_merge([
            'building_id' => $building->id,
            'floor_number' => $number,
            'name' => 'Lantai ' . $number,
            'image_path' => 'images/floors/lantai-' . $number . '.png',
        ], $overrides));
    }

    private function fakePng(int $extraBytes = 0): UploadedFile
    {
        $base = tempnam(sys_get_temp_dir(), 'denah_');
        $path = $base . '.png';
        rename($base, $path);
        file_put_contents($path, base64_decode(self::TINY_PNG) . str_repeat("\0", $extraBytes));

        return new UploadedFile($path, 'denah.png', 'image/png', null, true);
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(Building $building, array $overrides = []): array
    {
        return array_merge([
            'building_id' => $building->id,
            'floor_number' => 1,
            'name' => 'Lantai Satu',
            'image' => $this->fakePng(),
        ], $overrides);
    }

    public function test_index_page_can_be_opened(): void
    {
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A');
        $this->makeFloor($building, 1);

        $this->get('/admin/denah-lantai')
            ->assertOk()
            ->assertSee('Daftar Denah Lantai')
            ->assertSee('name="_method" value="DELETE"', false)
            ->assertSee('name="_token"', false);
    }

    public function test_floor_plan_list_comes_from_database(): void
    {
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A');
        $this->makeFloor($building, 1, ['name' => 'Denah Database']);

        $response = $this->get('/admin/denah-lantai');

        $response->assertSee('Denah Database');
        $response->assertSee('Gedung A');
    }

    public function test_floor_plans_are_ordered_by_building_then_floor(): void
    {
        $campus = $this->makeCampus();
        $beta = $this->makeBuilding($campus, 'beta', 'Beta');
        $alpha = $this->makeBuilding($campus, 'alpha', 'Alpha');

        $this->makeFloor($beta, 1, ['name' => 'Beta-L1']);
        $this->makeFloor($alpha, 2, ['name' => 'Alpha-L2']);
        $this->makeFloor($alpha, 1, ['name' => 'Alpha-L1']);

        $this->get('/admin/denah-lantai')->assertSeeInOrder(['Alpha-L1', 'Alpha-L2', 'Beta-L1']);
    }

    public function test_building_filter_works(): void
    {
        $campus = $this->makeCampus();
        $first = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');
        $second = $this->makeBuilding($campus, 'gedung-b', 'Gedung B');
        $this->makeFloor($first, 1, ['name' => 'Plan-A']);
        $this->makeFloor($second, 1, ['name' => 'Plan-B']);

        $response = $this->get('/admin/denah-lantai?building=' . $first->id);

        $response->assertSee('Plan-A');
        $response->assertDontSee('Plan-B');
    }

    public function test_pagination_ten_per_page(): void
    {
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A');

        for ($i = 1; $i <= 12; $i++) {
            $number = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            $this->makeFloor($building, $i, ['name' => 'Denah ' . $number]);
        }

        $first = $this->get('/admin/denah-lantai');
        $first->assertSee('Denah 01');
        $first->assertSee('Denah 10');
        $first->assertDontSee('Denah 11');
        $first->assertDontSee('Denah 12');

        $second = $this->get('/admin/denah-lantai?page=2');
        $second->assertSee('Denah 11');
        $second->assertSee('Denah 12');
        $second->assertDontSee('Denah 01');
    }

    public function test_create_page_can_be_opened(): void
    {
        $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A');

        $response = $this->get('/admin/denah-lantai/create');

        $response->assertOk();
        $response->assertSee('Tambah Denah Lantai');
        $response->assertSee('Simpan Denah');
        $response->assertSee('Gambar Denah');
    }

    public function test_floor_plan_can_be_created_with_image(): void
    {
        Storage::fake('public');
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A');

        $response = $this->post('/admin/denah-lantai', $this->validPayload($building));

        $floorPlan = FloorPlan::firstOrFail();

        $response->assertRedirect(route('admin.floor-plans.show', $floorPlan));
        $response->assertSessionHas('status', 'Denah lantai berhasil ditambahkan.');
        $this->assertSame($building->id, $floorPlan->building_id);
        $this->assertSame(1, $floorPlan->floor_number);
        $this->assertStringStartsWith('floor-plans/', $floorPlan->image_path);
        Storage::disk('public')->assertExists($floorPlan->image_path);
    }

    public function test_floor_number_zero_is_rejected(): void
    {
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A');

        $this->post('/admin/denah-lantai', $this->validPayload($building, ['floor_number' => 0]))
            ->assertSessionHasErrors(['floor_number' => 'Nomor lantai minimal 1.']);

        $this->assertSame(0, FloorPlan::count());
    }

    public function test_floor_number_above_255_is_rejected(): void
    {
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A');

        $this->post('/admin/denah-lantai', $this->validPayload($building, ['floor_number' => 256]))
            ->assertSessionHasErrors(['floor_number' => 'Nomor lantai maksimal 255.']);

        $this->assertSame(0, FloorPlan::count());
    }

    public function test_duplicate_floor_number_in_same_building_is_rejected(): void
    {
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A');
        $this->makeFloor($building, 1);

        $this->post('/admin/denah-lantai', $this->validPayload($building, ['floor_number' => 1]))
            ->assertSessionHasErrors(['floor_number' => 'Nomor lantai ini sudah memiliki denah pada gedung tersebut.']);

        $this->assertSame(1, FloorPlan::count());
    }

    public function test_same_floor_number_in_different_building_is_allowed(): void
    {
        Storage::fake('public');
        $campus = $this->makeCampus();
        $first = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');
        $second = $this->makeBuilding($campus, 'gedung-b', 'Gedung B');
        $this->makeFloor($first, 1);

        $this->post('/admin/denah-lantai', $this->validPayload($second, ['floor_number' => 1]))
            ->assertRedirect();

        $this->assertSame(2, FloorPlan::count());
    }

    public function test_invalid_file_format_is_rejected(): void
    {
        Storage::fake('public');
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A');

        $this->post('/admin/denah-lantai', $this->validPayload($building, [
            'image' => UploadedFile::fake()->create('denah.pdf', 10, 'application/pdf'),
        ]))->assertSessionHasErrors('image');

        $this->assertSame(0, FloorPlan::count());
        $this->assertEmpty(Storage::disk('public')->allFiles());
    }

    public function test_image_larger_than_five_mb_is_rejected(): void
    {
        Storage::fake('public');
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A');

        $this->post('/admin/denah-lantai', $this->validPayload($building, [
            'image' => $this->fakePng(6 * 1024 * 1024),
        ]))->assertSessionHasErrors(['image' => 'Ukuran gambar denah maksimal 5 MB.']);

        $this->assertSame(0, FloorPlan::count());
    }

    public function test_edit_without_new_image_keeps_old_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('floor-plans/lama.jpg', 'isi');
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A');
        $floorPlan = $this->makeFloor($building, 1, ['image_path' => 'floor-plans/lama.jpg']);

        $this->put(route('admin.floor-plans.update', $floorPlan), [
            'floor_number' => 3,
            'name' => 'Lantai Tiga',
        ])->assertRedirect(route('admin.floor-plans.show', $floorPlan));

        $fresh = $floorPlan->fresh();

        $this->assertSame('floor-plans/lama.jpg', $fresh->image_path);
        $this->assertSame(3, $fresh->floor_number);
        $this->assertSame('Lantai Tiga', $fresh->name);
        Storage::disk('public')->assertExists('floor-plans/lama.jpg');
    }

    public function test_replacing_image_updates_path(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('floor-plans/lama.jpg', 'isi');
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A');
        $floorPlan = $this->makeFloor($building, 1, ['image_path' => 'floor-plans/lama.jpg']);

        $this->put(route('admin.floor-plans.update', $floorPlan), [
            'floor_number' => 1,
            'image' => $this->fakePng(),
        ])->assertRedirect();

        $newPath = $floorPlan->fresh()->image_path;

        $this->assertNotSame('floor-plans/lama.jpg', $newPath);
        $this->assertStringStartsWith('floor-plans/', $newPath);
        Storage::disk('public')->assertExists($newPath);
    }

    public function test_old_image_is_kept_when_used_by_another_floor_plan(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('floor-plans/bersama.jpg', 'isi');
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A');
        $edited = $this->makeFloor($building, 1, ['image_path' => 'floor-plans/bersama.jpg']);
        $this->makeFloor($building, 2, ['image_path' => 'floor-plans/bersama.jpg']);

        $this->put(route('admin.floor-plans.update', $edited), [
            'floor_number' => 1,
            'image' => $this->fakePng(),
        ])->assertRedirect();

        Storage::disk('public')->assertExists('floor-plans/bersama.jpg');
    }

    public function test_unused_old_image_is_deleted_after_replace(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('floor-plans/lama.jpg', 'isi');
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A');
        $floorPlan = $this->makeFloor($building, 1, ['image_path' => 'floor-plans/lama.jpg']);

        $this->put(route('admin.floor-plans.update', $floorPlan), [
            'floor_number' => 1,
            'image' => $this->fakePng(),
        ])->assertRedirect();

        Storage::disk('public')->assertMissing('floor-plans/lama.jpg');
    }

    public function test_deleting_floor_plan_does_not_delete_building(): void
    {
        Storage::fake('public');
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A');
        $floorPlan = $this->makeFloor($building, 1, ['image_path' => 'floor-plans/hapus.jpg']);
        Storage::disk('public')->put('floor-plans/hapus.jpg', 'isi');

        $this->delete(route('admin.floor-plans.destroy', $floorPlan))
            ->assertRedirect(route('admin.floor-plans.index'))
            ->assertSessionHas('status', 'Denah lantai berhasil dihapus.');

        $this->assertDatabaseHas('buildings', ['id' => $building->id]);
        $this->assertDatabaseMissing('floor_plans', ['id' => $floorPlan->id]);
        Storage::disk('public')->assertMissing('floor-plans/hapus.jpg');
    }

    public function test_deleting_floor_plan_does_not_change_other_data(): void
    {
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');
        $facility = Facility::create(['slug' => 'wifi', 'name' => 'Wi-Fi', 'icon' => 'wifi']);
        $building->facilities()->attach($facility);
        $deleted = $this->makeFloor($building, 1);
        $other = $this->makeFloor($building, 2);

        $this->delete(route('admin.floor-plans.destroy', $deleted));

        $this->assertDatabaseHas('floor_plans', ['id' => $other->id]);
        $this->assertDatabaseHas('building_facility', ['building_id' => $building->id, 'facility_id' => $facility->id]);
    }

    public function test_shared_image_is_kept_when_floor_plan_is_deleted(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('floor-plans/bersama.jpg', 'isi');
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A');
        $deleted = $this->makeFloor($building, 1, ['image_path' => 'floor-plans/bersama.jpg']);
        $this->makeFloor($building, 2, ['image_path' => 'floor-plans/bersama.jpg']);

        $this->delete(route('admin.floor-plans.destroy', $deleted));

        Storage::disk('public')->assertExists('floor-plans/bersama.jpg');
    }

    public function test_indoor_uses_legacy_image_url(): void
    {
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A');
        $this->makeFloor($building, 1, ['image_path' => 'images/floors/lantai-1.png']);

        $this->get('/indoor?campus=kampus-a&building=gedung-a')
            ->assertOk()
            ->assertSee(asset('images/floors/lantai-1.png'));
    }

    public function test_indoor_uses_storage_image_url(): void
    {
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A');
        $this->makeFloor($building, 1, ['image_path' => 'floor-plans/lantai-2.jpg']);

        $expected = Storage::disk('public')->url('floor-plans/lantai-2.jpg');

        $this->assertSame('/storage/floor-plans/lantai-2.jpg', $expected);
        $this->assertStringNotContainsString('ngrok', $expected);

        $this->get('/indoor?campus=kampus-a&building=gedung-a')
            ->assertOk()
            ->assertSee($expected);
    }
}
