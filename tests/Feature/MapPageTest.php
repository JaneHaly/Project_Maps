<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Campus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MapPageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Ekstrak payload JSON yang dirender oleh halaman Maps.
     *
     * @return array<string, mixed>
     */
    private function clientPayload(string $html): array
    {
        preg_match(
            '/<script type="application\/json" id="campusmap-buildings">(.*?)<\/script>/s',
            $html,
            $matches
        );

        $this->assertArrayHasKey(1, $matches, 'Payload campusmap-buildings tidak ditemukan.');

        $payload = json_decode($matches[1], true);

        $this->assertIsArray($payload, 'Payload campusmap-buildings bukan JSON yang valid.');

        return $payload;
    }

    public function test_map_page_renders_successfully_with_sqlite_in_memory_connection(): void
    {
        // Pastikan pengujian tidak menyentuh MySQL.
        $this->assertSame('sqlite', DB::connection()->getDriverName());
        $this->assertSame(':memory:', DB::connection()->getDatabaseName());

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('campusmap-buildings', false);
    }

    public function test_client_payload_keeps_keys_expected_by_frontend(): void
    {
        $payload = $this->clientPayload($this->get('/')->getContent());

        $this->assertArrayHasKey('map', $payload);
        $this->assertArrayHasKey('selected_id', $payload);
        $this->assertArrayHasKey('buildings', $payload);
        $this->assertArrayHasKey('campuses', $payload);
        $this->assertArrayHasKey('selected_campus', $payload);
        $this->assertIsArray($payload['buildings']);
        $this->assertIsArray($payload['campuses']);
        $this->assertIsArray($payload['selected_campus']);
        $this->assertNotEmpty($payload['campuses']);

        foreach (['id', 'slug', 'name'] as $key) {
            $this->assertArrayHasKey($key, $payload['selected_campus']);
        }

        if ($payload['buildings'] !== []) {
            $building = $payload['buildings'][0];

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

            $this->assertIsString($building['id']);
        }
    }

    public function test_map_page_survives_when_database_and_config_are_empty(): void
    {
        // Simulasikan database kosong dan fallback config kosong.
        config(['campusmap.buildings' => []]);

        $response = $this->get('/');

        $response->assertStatus(200);

        $payload = $this->clientPayload($response->getContent());

        $this->assertSame([], $payload['buildings']);
        $this->assertNull($payload['selected_id']);

        // Detail card tidak dirender saat tidak ada gedung.
        $response->assertDontSee('Detail lokasi terpilih');
    }

    public function test_map_page_uses_database_buildings_and_consistent_selected_id(): void
    {
        $campus = Campus::create([
            'slug' => 'kampus-a',
            'name' => 'Kampus A',
        ]);

        // Nama sengaja dibalik agar urutan membuktikan show_in_sidebar lebih dulu.
        Building::create([
            'campus_id' => $campus->id,
            'slug' => 'zeta-sidebar',
            'name' => 'Zeta Sidebar',
            'latitude' => -7.31,
            'longitude' => 112.72,
            'show_in_sidebar' => true,
        ]);

        Building::create([
            'campus_id' => $campus->id,
            'slug' => 'alpha-non-sidebar',
            'name' => 'Alpha Non Sidebar',
            'latitude' => -7.32,
            'longitude' => 112.73,
            'show_in_sidebar' => false,
        ]);

        // Config berisi data lain; tidak boleh menggantikan data database.
        config(['campusmap.buildings' => [
            'config-only' => [
                'name' => 'Config Only',
                'campus' => 'Kampus C',
                'lat' => -7.1,
                'lng' => 112.1,
            ],
        ]]);

        $response = $this->get('/');
        $response->assertStatus(200);

        $payload = $this->clientPayload($response->getContent());
        $ids = array_column($payload['buildings'], 'id');

        $this->assertSame(['zeta-sidebar', 'alpha-non-sidebar'], $ids);
        $this->assertSame('zeta-sidebar', $payload['selected_id']);
        $this->assertSame($ids[0], $payload['selected_id']);
        $this->assertSame('Zeta Sidebar', $payload['buildings'][0]['name']);
        $this->assertNotContains('config-only', $ids);

        foreach ($ids as $id) {
            $this->assertIsString($id);
        }
    }

    public function test_payload_lists_campuses_without_buildings_and_valid_selected_campus(): void
    {
        $campusA = Campus::create(['slug' => 'kampus-a', 'name' => 'Kampus A']);
        $campusB = Campus::create(['slug' => 'kampus-b', 'name' => 'Kampus B']);
        $campusC = Campus::create(['slug' => 'kampus-c', 'name' => 'Kampus C']);

        // Tidak ada gedung di database: daftar kampus tetap lengkap.
        $payload = $this->clientPayload($this->get('/')->getContent());

        $this->assertSame(
            ['Kampus A', 'Kampus B', 'Kampus C'],
            array_column($payload['campuses'], 'name')
        );
        $this->assertSame(
            [$campusA->id, $campusB->id, $campusC->id],
            array_column($payload['campuses'], 'id')
        );
        $this->assertSame('kampus-a', $payload['selected_campus']['slug']);
        $this->assertSame($campusA->id, $payload['selected_campus']['id']);
    }

    public function test_map_page_renders_campus_selector_for_desktop_and_mobile(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        // Satu tombol dropdown pada header desktop dan satu pada top bar mobile.
        $this->assertSame(2, substr_count($response->getContent(), 'data-campus-toggle'));
        $response->assertSee('data-campus-slug="kampus-a"', false);
        $response->assertSee('data-campus-name="Kampus A"', false);
    }

    public function test_detail_card_indoor_link_contains_campus_and_building(): void
    {
        $campus = Campus::create(['slug' => 'kampus-a', 'name' => 'Kampus A']);

        Building::create([
            'campus_id' => $campus->id,
            'slug' => 'gedung-a',
            'name' => 'Gedung A',
            'latitude' => -7.31,
            'longitude' => 112.72,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee(route('indoor', ['campus' => 'kampus-a', 'building' => 'gedung-a']));
        $response->assertSee('data-indoor-base="' . route('indoor') . '"', false);
        $response->assertDontSee('Halaman Indoor Explorer belum tersedia');

        // Detail card desktop dan mobile sama-sama memiliki tautan.
        $this->assertSame(2, substr_count($response->getContent(), 'data-detail="indoor"'));
    }

    public function test_detail_card_indoor_link_uses_campus_of_selected_building(): void
    {
        $campusA = Campus::create(['slug' => 'kampus-a', 'name' => 'Kampus A']);
        $campusB = Campus::create(['slug' => 'kampus-b', 'name' => 'Kampus B']);

        // "Alpha B" dipilih pertama karena urutan nama; kampusnya B.
        Building::create([
            'campus_id' => $campusB->id,
            'slug' => 'alpha-b',
            'name' => 'Alpha B',
            'latitude' => -7.3,
            'longitude' => 112.7,
        ]);

        Building::create([
            'campus_id' => $campusA->id,
            'slug' => 'zeta-a',
            'name' => 'Zeta A',
            'latitude' => -7.31,
            'longitude' => 112.72,
        ]);

        $response = $this->get('/');

        $response->assertSee(route('indoor', ['campus' => 'kampus-b', 'building' => 'alpha-b']));
        $response->assertDontSee(route('indoor', ['campus' => 'kampus-a', 'building' => 'alpha-b']));
    }
}
