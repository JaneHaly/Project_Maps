<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Campus;
use App\Models\Facility;
use App\Models\FloorPlan;
use App\Services\BuildingService;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BuildingServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seluruh test pada file ini wajib berjalan di SQLite in-memory.
        $this->assertSame('sqlite', DB::connection()->getDriverName());
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());
    }

    public function test_database_is_primary_source_and_config_is_not_used(): void
    {
        $campus = Campus::create([
            'slug' => 'kampus-a',
            'name' => 'Kampus A',
        ]);

        Building::create([
            'campus_id' => $campus->id,
            'slug' => 'db-building',
            'name' => 'Database Building',
            'latitude' => -7.315705,
            'longitude' => 112.726982,
            'show_in_sidebar' => true,
        ]);

        config(['campusmap.buildings' => [
            'config-only' => [
                'name' => 'Config Building',
                'campus' => 'Kampus B',
                'lat' => -7.1,
                'lng' => 112.1,
            ],
        ]]);

        $all = (new BuildingService())->all();

        $this->assertArrayHasKey('db-building', $all);
        $this->assertArrayNotHasKey('config-only', $all);
        $this->assertSame('Database Building', $all['db-building']['name']);
        $this->assertSame('Kampus A', $all['db-building']['campus']);
    }

    public function test_config_fallback_is_used_when_database_is_empty(): void
    {
        $this->assertSame(0, Building::count());

        config(['campusmap.buildings' => [
            'fallback-building' => [
                'name' => 'Fallback Building',
                'campus' => 'Kampus B',
                'description' => 'Data dari config.',
                'badge' => ['label' => 'Buka', 'variant' => 'success'],
                'facilities' => [
                    ['icon' => 'wifi', 'label' => 'Wi-Fi'],
                ],
                'floors' => 2,
                'photo' => null,
                'in_sidebar' => true,
                'lat' => -7.1,
                'lng' => 112.1,
                'marker' => ['icon' => 'building-2', 'tone' => 'primary'],
            ],
        ]]);

        $service = new BuildingService();
        $all = $service->all();
        $building = $all['fallback-building'];

        $this->assertArrayHasKey('fallback-building', $all);
        $this->assertSame('fallback-building', $building['id']);
        $this->assertSame('Fallback Building', $building['name']);
        $this->assertSame('Kampus B', $building['meta_detail']);
        $this->assertTrue($building['in_sidebar']);

        $this->assertSame('fallback-building', $service->default()['id']);
        $this->assertCount(1, $service->forSidebar());
        $this->assertSame('fallback-building', $service->clientPayload()['selected_id']);

        foreach ([
            'id',
            'name',
            'campus',
            'description',
            'badge',
            'facilities',
            'floors',
            'photo',
            'photo_url',
            'in_sidebar',
            'lat',
            'lng',
            'marker',
            'summary',
            'meta',
            'meta_detail',
            'indoor_label',
        ] as $key) {
            $this->assertArrayHasKey($key, $building);
        }

        $this->assertStringContainsString('2 Lantai', $building['indoor_label']);
        $this->assertStringEndsWith('/images/buildings/placeholder.svg', $building['photo_url']);
    }

    public function test_query_exception_propagates_and_failed_result_is_not_cached(): void
    {
        // Fallback config tersedia, tetapi tidak boleh dipakai saat query gagal.
        $this->assertNotEmpty(config('campusmap.buildings'));

        $originalConnection = DB::getDefaultConnection();

        // Koneksi SQLite terpisah tanpa migration: tabel buildings tidak ada.
        config([
            'database.connections.sqlite_broken' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => false,
            ],
        ]);

        DB::purge('sqlite_broken');
        DB::setDefaultConnection('sqlite_broken');

        try {
            // Pastikan service benar-benar memakai koneksi sementara ini.
            $this->assertSame('sqlite_broken', DB::getDefaultConnection());
            $this->assertSame('sqlite', DB::connection()->getDriverName());
            $this->assertSame(':memory:', DB::connection()->getDatabaseName());

            $service = new BuildingService();

            $firstException = null;

            try {
                $service->all();
            } catch (QueryException $exception) {
                $firstException = $exception;
            }

            $this->assertInstanceOf(
                QueryException::class,
                $firstException,
                'Pemanggilan all() pertama seharusnya melempar QueryException.'
            );

            // Config fallback tetap ada, tetapi tidak boleh menggantikan query gagal.
            $this->assertNotEmpty(config('campusmap.buildings'));

            // Query kampus juga harus meneruskan exception, bukan fallback diam-diam.
            $campusException = null;

            try {
                $service->campuses();
            } catch (QueryException $exception) {
                $campusException = $exception;
            }

            $this->assertInstanceOf(
                QueryException::class,
                $campusException,
                'Query kampus yang gagal tidak boleh disamarkan oleh fallback config.'
            );

            // Panggilan kedua harus tetap gagal: kegagalan tidak boleh di-cache.
            $this->expectException(QueryException::class);
            $service->all();
        } finally {
            DB::setDefaultConnection($originalConnection);
            DB::purge('sqlite_broken');
        }
    }

    public function test_relations_are_mapped_to_service_array(): void
    {
        $campus = Campus::create([
            'slug' => 'kampus-a',
            'name' => 'Kampus A',
        ]);

        $facility = Facility::create([
            'slug' => 'wifi',
            'name' => 'Wi-Fi',
            'icon' => 'wifi',
        ]);

        $building = Building::create([
            'campus_id' => $campus->id,
            'slug' => 'relasi-lengkap',
            'name' => 'Gedung Relasi',
            'latitude' => -7.3,
            'longitude' => 112.7,
            'description' => 'Deskripsi gedung.',
            'address' => 'Jl. Contoh',
            'photo_path' => 'images/buildings/fakultas-teknik.jpg',
            'summary' => 'Ringkasan.',
            'badge_label' => 'Buka',
            'badge_variant' => 'success',
            'marker_icon' => 'building-2',
            'marker_tone' => 'featured',
            'show_in_sidebar' => true,
        ]);

        $building->facilities()->attach($facility);

        FloorPlan::create([
            'building_id' => $building->id,
            'floor_number' => 1,
            'name' => 'Lantai 1',
            'image_path' => 'images/floors/lantai-1.png',
        ]);

        FloorPlan::create([
            'building_id' => $building->id,
            'floor_number' => 2,
            'name' => 'Lantai 2',
            'image_path' => 'images/floors/lantai-2.png',
        ]);

        $building->refresh();

        $this->assertTrue($building->campus->is($campus));
        $this->assertCount(1, $building->facilities);
        $this->assertCount(2, $building->floorPlans);

        $data = (new BuildingService())->all()['relasi-lengkap'];

        $this->assertSame('Kampus A', $data['campus']);
        $this->assertSame([
            ['icon' => 'wifi', 'label' => 'Wi-Fi'],
        ], $data['facilities']);
        $this->assertSame(2, $data['floors']);
        $this->assertSame(['icon' => 'building-2', 'tone' => 'featured'], $data['marker']);
        $this->assertSame(['label' => 'Buka', 'variant' => 'success'], $data['badge']);
        $this->assertTrue($data['in_sidebar']);
        $this->assertEqualsWithDelta(-7.3, $data['lat'], 0.0000001);
        $this->assertEqualsWithDelta(112.7, $data['lng'], 0.0000001);
        $this->assertStringContainsString('2 Lantai', $data['indoor_label']);
        $this->assertSame(asset('images/buildings/fakultas-teknik.jpg'), $data['photo_url']);
    }

    public function test_photo_url_resolves_legacy_public_path(): void
    {
        $url = (new BuildingService())->photoUrlFromPath('images/buildings/fakultas-teknik.jpg');

        $this->assertSame(asset('images/buildings/fakultas-teknik.jpg'), $url);
        $this->assertFileExists(public_path('images/buildings/fakultas-teknik.jpg'));
    }

    public function test_photo_url_resolves_storage_public_path(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('building-photos/gedung-baru.jpg', 'isi');

        $url = (new BuildingService())->photoUrlFromPath('building-photos/gedung-baru.jpg');

        $this->assertSame(Storage::disk('public')->url('building-photos/gedung-baru.jpg'), $url);
        $this->assertSame('/storage/building-photos/gedung-baru.jpg', $url);
        $this->assertStringNotContainsString('ngrok', $url);
        $this->assertStringContainsString('building-photos/gedung-baru.jpg', $url);
        $this->assertStringNotContainsString('images/buildings', $url);
    }

    public function test_photo_url_uses_placeholder_for_empty_path(): void
    {
        $service = new BuildingService();
        $placeholder = asset('images/buildings/placeholder.svg');

        $this->assertSame($placeholder, $service->photoUrlFromPath(null));
        $this->assertSame($placeholder, $service->photoUrlFromPath(''));
        $this->assertSame($placeholder, $service->photoUrlFromPath('   '));
    }

    public function test_photo_url_uses_placeholder_when_file_is_missing(): void
    {
        Storage::fake('public');
        $service = new BuildingService();
        $placeholder = asset('images/buildings/placeholder.svg');

        $this->assertSame($placeholder, $service->photoUrlFromPath('images/buildings/tidak-ada.jpg'));
        $this->assertSame($placeholder, $service->photoUrlFromPath('building-photos/tidak-ada.jpg'));
    }

    public function test_campuses_come_from_database_in_name_order_including_campuses_without_buildings(): void
    {
        $campusC = Campus::create(['slug' => 'kampus-c', 'name' => 'Kampus C']);
        $campusA = Campus::create(['slug' => 'kampus-a', 'name' => 'Kampus A']);
        $campusB = Campus::create(['slug' => 'kampus-b', 'name' => 'Kampus B']);

        // Hanya Kampus A yang punya gedung; B dan C harus tetap terdaftar.
        Building::create([
            'campus_id' => $campusA->id,
            'slug' => 'gedung-a',
            'name' => 'Gedung A',
            'latitude' => -7.3,
            'longitude' => 112.7,
            'show_in_sidebar' => true,
        ]);

        $campuses = (new BuildingService())->campuses();

        $this->assertSame(['Kampus A', 'Kampus B', 'Kampus C'], $campuses->pluck('name')->all());
        $this->assertSame(['kampus-a', 'kampus-b', 'kampus-c'], $campuses->pluck('slug')->all());
        $this->assertSame([$campusA->id, $campusB->id, $campusC->id], $campuses->pluck('id')->all());
    }

    public function test_campuses_fall_back_to_config_when_database_has_no_campuses(): void
    {
        config(['campusmap.campuses' => [
            ['slug' => 'kampus-a', 'name' => 'Kampus A'],
            ['slug' => 'kampus-b', 'name' => 'Kampus B'],
        ]]);

        $campuses = (new BuildingService())->campuses();

        $this->assertSame(['kampus-a', 'kampus-b'], $campuses->pluck('slug')->all());
        $this->assertSame([null, null], $campuses->pluck('id')->all());
    }

    public function test_client_payload_includes_campus_identity_and_keeps_legacy_keys(): void
    {
        $campus = Campus::create(['slug' => 'kampus-a', 'name' => 'Kampus A']);

        Building::create([
            'campus_id' => $campus->id,
            'slug' => 'gedung-identitas',
            'name' => 'Gedung Identitas',
            'latitude' => -7.3,
            'longitude' => 112.7,
            'show_in_sidebar' => true,
        ]);

        $payload = (new BuildingService())->clientPayload('gedung-identitas');
        $building = $payload['buildings'][0];

        $this->assertSame($campus->id, $building['campus_id']);
        $this->assertSame('kampus-a', $building['campus_slug']);
        $this->assertSame($campus->id, $payload['selected_campus']['id']);
        $this->assertSame('kampus-a', $payload['selected_campus']['slug']);
        $this->assertSame('Kampus A', $payload['selected_campus']['name']);
        $this->assertSame(['kampus-a'], array_column($payload['campuses'], 'slug'));

        foreach ([
            'id',
            'name',
            'meta_detail',
            'description',
            'photo_url',
            'indoor_label',
            'lat',
            'lng',
            'marker',
        ] as $key) {
            $this->assertArrayHasKey($key, $building);
        }
    }
}
