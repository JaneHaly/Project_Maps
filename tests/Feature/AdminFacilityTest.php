<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Campus;
use App\Models\Facility;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use PDOException;
use Tests\TestCase;

class AdminFacilityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAsAdmin();
    }

    private function makeCampus(): Campus
    {
        return Campus::create(['slug' => 'kampus-a', 'name' => 'Kampus A']);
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

    private function makeFacility(string $slug, string $name, ?string $icon = null): Facility
    {
        return Facility::create(['slug' => $slug, 'name' => $name, 'icon' => $icon]);
    }

    public function test_facilities_page_can_be_opened(): void
    {
        $campus = $this->makeCampus();
        $this->makeBuilding($campus, 'gedung-a', 'Gedung A');
        $this->makeFacility('wifi', 'Wi-Fi', 'wifi');

        $this->get('/admin/fasilitas')->assertOk();
    }

    public function test_four_master_facilities_are_displayed(): void
    {
        $this->makeFacility('parkir', 'Parkir', 'bike');
        $this->makeFacility('wifi', 'Wi-Fi', 'wifi');
        $this->makeFacility('masjid', 'Masjid', 'moon-star');
        $this->makeFacility('toilet', 'Toilet', 'bath');

        $response = $this->get('/admin/fasilitas');

        $response->assertSee('Parkir');
        $response->assertSee('Wi-Fi');
        $response->assertSee('Masjid');
        $response->assertSee('Toilet');
        $response->assertSee('Jenis Fasilitas Sistem');
    }

    public function test_building_list_comes_from_database(): void
    {
        $campus = $this->makeCampus();
        $this->makeBuilding($campus, 'gedung-a', 'Gedung Alpha');
        $this->makeBuilding($campus, 'gedung-b', 'Gedung Beta');

        $response = $this->get('/admin/fasilitas');

        $response->assertSee('Gedung Alpha');
        $response->assertSee('Gedung Beta');
        $response->assertSee('Kampus A');
    }

    public function test_first_building_is_default_when_not_selected(): void
    {
        $campus = $this->makeCampus();
        $this->makeBuilding($campus, 'beta', 'Beta');
        $alpha = $this->makeBuilding($campus, 'alpha', 'Alpha');
        $facility = $this->makeFacility('wifi', 'Wi-Fi', 'wifi');
        $alpha->facilities()->attach($facility);

        $response = $this->get('/admin/fasilitas');

        $response->assertSee('value="' . $alpha->id . '" selected', false);
        $response->assertSee('action="' . route('admin.facilities.destroy', [$alpha, $facility]) . '"', false);
    }

    public function test_building_query_selects_the_requested_building(): void
    {
        $campus = $this->makeCampus();
        $this->makeBuilding($campus, 'alpha', 'Alpha');
        $beta = $this->makeBuilding($campus, 'beta', 'Beta');
        $facility = $this->makeFacility('wifi', 'Wi-Fi', 'wifi');
        $beta->facilities()->attach($facility);

        $response = $this->get('/admin/fasilitas?building=' . $beta->id);

        $response->assertSee('value="' . $beta->id . '" selected', false);
        $response->assertSee('action="' . route('admin.facilities.destroy', [$beta, $facility]) . '"', false);
    }

    public function test_attached_facilities_are_displayed(): void
    {
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');
        $facility = $this->makeFacility('wifi', 'Wi-Fi', 'wifi');
        $building->facilities()->attach($facility);

        $response = $this->get('/admin/fasilitas');

        $response->assertSee('Wi-Fi');
        $response->assertSee('action="' . route('admin.facilities.destroy', [$building, $facility]) . '"', false);
        $response->assertSee('name="_method" value="DELETE"', false);
        $response->assertSee('name="_token"', false);
    }

    public function test_unattached_facilities_are_available_to_add(): void
    {
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');
        $attached = $this->makeFacility('wifi', 'Wi-Fi', 'wifi');
        $available = $this->makeFacility('parkir', 'Parkir', 'bike');
        $building->facilities()->attach($attached);

        $response = $this->get('/admin/fasilitas');

        $response->assertSee('name="facility_id" value="' . $available->id . '"', false);
        $response->assertDontSee('name="facility_id" value="' . $attached->id . '"', false);
    }

    public function test_post_adds_facility_relation(): void
    {
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');
        $facility = $this->makeFacility('wifi', 'Wi-Fi', 'wifi');

        $response = $this->post(route('admin.facilities.store', $building), ['facility_id' => $facility->id]);

        $response->assertRedirect(route('admin.facilities.index', ['building' => $building->id]));
        $response->assertSessionHas('status', 'Fasilitas "Wi-Fi" berhasil ditambahkan.');
        $this->assertDatabaseHas('building_facility', ['building_id' => $building->id, 'facility_id' => $facility->id]);
    }

    public function test_post_duplicate_does_not_create_second_relation(): void
    {
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');
        $facility = $this->makeFacility('wifi', 'Wi-Fi', 'wifi');
        $building->facilities()->attach($facility);

        $response = $this->post(route('admin.facilities.store', $building), ['facility_id' => $facility->id]);

        $response->assertSessionHas('error', 'Fasilitas "Wi-Fi" sudah terpasang pada gedung ini.');
        $this->assertSame(1, $building->facilities()->count());
    }

    public function test_post_with_invalid_facility_is_rejected(): void
    {
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');

        $response = $this->post(route('admin.facilities.store', $building), ['facility_id' => 999999]);

        $response->assertSessionHasErrors('facility_id');
        $this->assertDatabaseCount('building_facility', 0);
    }

    public function test_delete_detaches_relation(): void
    {
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');
        $facility = $this->makeFacility('wifi', 'Wi-Fi', 'wifi');
        $building->facilities()->attach($facility);

        $response = $this->delete(route('admin.facilities.destroy', [$building, $facility]));

        $response->assertRedirect(route('admin.facilities.index', ['building' => $building->id]));
        $response->assertSessionHas('status', 'Fasilitas "Wi-Fi" berhasil dihapus dari gedung.');
        $this->assertDatabaseMissing('building_facility', ['building_id' => $building->id, 'facility_id' => $facility->id]);
    }

    public function test_delete_keeps_master_facility(): void
    {
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');
        $facility = $this->makeFacility('wifi', 'Wi-Fi', 'wifi');
        $building->facilities()->attach($facility);

        $this->delete(route('admin.facilities.destroy', [$building, $facility]));

        $this->assertDatabaseHas('facilities', ['id' => $facility->id, 'slug' => 'wifi']);
        $this->assertSame(1, Facility::count());
    }

    public function test_delete_does_not_change_other_building_relations(): void
    {
        $campus = $this->makeCampus();
        $first = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');
        $second = $this->makeBuilding($campus, 'gedung-b', 'Gedung B');
        $facility = $this->makeFacility('wifi', 'Wi-Fi', 'wifi');
        $first->facilities()->attach($facility);
        $second->facilities()->attach($facility);

        $this->delete(route('admin.facilities.destroy', [$first, $facility]));

        $this->assertDatabaseMissing('building_facility', ['building_id' => $first->id, 'facility_id' => $facility->id]);
        $this->assertDatabaseHas('building_facility', ['building_id' => $second->id, 'facility_id' => $facility->id]);
    }

    public function test_usage_count_is_updated(): void
    {
        $campus = $this->makeCampus();
        $first = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');
        $second = $this->makeBuilding($campus, 'gedung-b', 'Gedung B');
        $facility = $this->makeFacility('wifi', 'Wi-Fi', 'wifi');
        $first->facilities()->attach($facility);

        $this->get('/admin/fasilitas')->assertSee('1 gedung');

        $this->post(route('admin.facilities.store', $second), ['facility_id' => $facility->id]);

        $this->get('/admin/fasilitas')->assertSee('2 gedung');
    }

    /**
     * Gedung tiruan dengan relasi fasilitas yang dikendalikan test.
     */
    private function mockBuildingWithRelation(callable $configure): Building
    {
        $relation = \Mockery::mock(BelongsToMany::class);
        $relation->shouldReceive('where')->andReturnSelf();
        $relation->shouldReceive('exists')->andReturnFalse();
        $configure($relation);

        $building = \Mockery::mock(Building::class)->makePartial();
        $building->setAttribute('id', 99);
        $building->shouldReceive('facilities')->andReturn($relation);

        // Route model binding diarahkan ke gedung tiruan untuk test ini.
        Route::bind('building', fn () => $building);

        return $building;
    }

    public function test_unique_violation_on_attach_is_reported_as_already_attached(): void
    {
        $facility = $this->makeFacility('wifi', 'Wi-Fi', 'wifi');

        $building = $this->mockBuildingWithRelation(function (BelongsToMany $relation) {
            $relation->shouldReceive('syncWithoutDetaching')->andThrow(
                new UniqueConstraintViolationException(
                    'sqlite',
                    'insert into "building_facility" ("building_id", "facility_id") values (?, ?)',
                    [],
                    new PDOException('UNIQUE constraint failed: building_facility.building_id, building_facility.facility_id')
                )
            );
        });

        $response = $this->post('/admin/gedung/' . $building->id . '/fasilitas', ['facility_id' => $facility->id]);

        $response->assertRedirect(route('admin.facilities.index', ['building' => $building->id]));
        $response->assertSessionHas('error', 'Fasilitas "Wi-Fi" sudah terpasang pada gedung ini.');
        $this->assertDatabaseCount('building_facility', 0);
    }

    public function test_non_unique_database_failure_is_not_masked_as_duplicate(): void
    {
        $facility = $this->makeFacility('wifi', 'Wi-Fi', 'wifi');

        $building = $this->mockBuildingWithRelation(function (BelongsToMany $relation) {
            $relation->shouldReceive('syncWithoutDetaching')->andThrow(
                new QueryException('sqlite', 'insert into "building_facility" ...', [], new PDOException('disk I/O error'))
            );
        });

        $this->withoutExceptionHandling();

        try {
            $this->post('/admin/gedung/' . $building->id . '/fasilitas', ['facility_id' => $facility->id]);
            $this->fail('QueryException seharusnya dilempar.');
        } catch (QueryException $exception) {
            $this->assertNotInstanceOf(UniqueConstraintViolationException::class, $exception);
            $this->assertStringContainsString('disk I/O error', $exception->getMessage());
        }
    }

    public function test_attach_does_not_change_other_building_relations(): void
    {
        $campus = $this->makeCampus();
        $first = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');
        $second = $this->makeBuilding($campus, 'gedung-b', 'Gedung B');
        $wifi = $this->makeFacility('wifi', 'Wi-Fi', 'wifi');
        $parkir = $this->makeFacility('parkir', 'Parkir', 'bike');
        $first->facilities()->attach($wifi);
        $second->facilities()->attach($parkir);

        $this->post(route('admin.facilities.store', $second), ['facility_id' => $wifi->id])->assertRedirect();

        $this->assertDatabaseHas('building_facility', ['building_id' => $first->id, 'facility_id' => $wifi->id]);
        $this->assertDatabaseHas('building_facility', ['building_id' => $second->id, 'facility_id' => $wifi->id]);
        $this->assertDatabaseHas('building_facility', ['building_id' => $second->id, 'facility_id' => $parkir->id]);
    }

    public function test_no_master_facility_crud_routes(): void
    {
        $this->assertFalse(Route::has('admin.facilities.create'));
        $this->assertFalse(Route::has('admin.facilities.edit'));
        $this->assertFalse(Route::has('admin.facilities.update'));

        $this->get('/admin/fasilitas/create')->assertNotFound();
    }

    public function test_empty_state_when_no_buildings(): void
    {
        $this->makeFacility('wifi', 'Wi-Fi', 'wifi');

        $response = $this->get('/admin/fasilitas');

        $response->assertOk();
        $response->assertSee('Belum ada gedung tersedia.');
        $response->assertDontSee('Tambahkan Fasilitas');
    }
}
