<?php

namespace Tests\Feature;

use App\Models\Campus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCampusPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAsAdmin();
    }

    public function test_admin_campus_page_lists_campuses_read_only(): void
    {
        Campus::create(['slug' => 'kampus-a', 'name' => 'Kampus A']);
        Campus::create(['slug' => 'kampus-b', 'name' => 'Kampus B']);

        $response = $this->get('/admin/kampus');

        $response->assertOk();
        $response->assertSee('Kampus A');
        $response->assertSee('kampus-a');
        $response->assertSee('Kampus B');
        $response->assertSee('Halaman baca-saja');
        $response->assertDontSee('Tambah Kampus');
        $response->assertDontSee('Edit');
        $response->assertDontSee('Hapus');
    }

    public function test_admin_campus_page_shows_center_from_config_and_fallback(): void
    {
        Campus::create(['slug' => 'kampus-a', 'name' => 'Kampus A']);
        Campus::create(['slug' => 'kampus-x', 'name' => 'Kampus X']);

        $response = $this->get('/admin/kampus');

        $center = config('campusmap.map.campus_centers.kampus-a');

        $response->assertSee((string) $center['lat']);
        $response->assertSee((string) $center['lng']);
        $response->assertSee('Belum tersedia');
    }

    public function test_admin_campus_page_paginates_ten_rows(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            Campus::create([
                'slug' => 'kampus-' . $i,
                'name' => 'Kampus ' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
            ]);
        }

        $first = $this->get('/admin/kampus');

        $first->assertOk();
        $first->assertSee('Kampus 01');
        $first->assertSee('Kampus 10');
        $first->assertDontSee('Kampus 11');
        $first->assertDontSee('Kampus 12');

        $second = $this->get('/admin/kampus?page=2');

        $second->assertOk();
        $second->assertSee('Kampus 11');
        $second->assertSee('Kampus 12');
        $second->assertDontSee('Kampus 01');
    }
}
