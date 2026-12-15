<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Campus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class AdminBuildingCreateTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAsAdmin();
    }

    /** PNG 1x1 valid (tanpa GD). */
    private const TINY_PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=';

    private function makeCampus(string $slug = 'kampus-a', string $name = 'Kampus A'): Campus
    {
        return Campus::create(['slug' => $slug, 'name' => $name]);
    }

    /**
     * File PNG sementara; extraBytes dipakai untuk menguji batas ukuran.
     */
    private function fakePng(string $name = 'denah.png', int $extraBytes = 0): UploadedFile
    {
        $base = tempnam(sys_get_temp_dir(), 'foto_');
        $path = $base . '.png';
        rename($base, $path);
        file_put_contents($path, base64_decode(self::TINY_PNG) . str_repeat("\0", $extraBytes));

        return new UploadedFile($path, $name, 'image/png', null, true);
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(Campus $campus, array $overrides = []): array
    {
        return array_merge([
            'name' => 'Gedung Baru',
            'campus_id' => $campus->id,
            'address' => 'Jl. Ketintang No. 1',
            'description' => 'Gedung untuk kegiatan perkuliahan.',
            'latitude' => -7.315705,
            'longitude' => 112.726982,
        ], $overrides);
    }

    public function test_create_form_can_be_opened(): void
    {
        $this->makeCampus();

        $response = $this->get('/admin/gedung/create');

        $response->assertOk();
        $response->assertSee('Tambah Gedung');
        $response->assertSee('Nama Gedung');
        $response->assertSee('Simpan Gedung');
        $response->assertSee('Batal');
    }

    public function test_create_form_lists_campuses_from_database(): void
    {
        $this->makeCampus('kampus-satu', 'Kampus Satu');
        $this->makeCampus('kampus-dua', 'Kampus Dua');

        $response = $this->get('/admin/gedung/create');

        $response->assertSee('Kampus Satu');
        $response->assertSee('Kampus Dua');
        $response->assertDontSee('Kampus A');
    }

    public function test_admin_can_store_valid_building(): void
    {
        Storage::fake('public');
        $campus = $this->makeCampus();

        $response = $this->followingRedirects()->post('/admin/gedung', $this->validPayload($campus));

        $response->assertOk();
        $response->assertSee('Gedung baru berhasil ditambahkan.');

        $building = Building::firstOrFail();

        $this->assertSame('Gedung Baru', $building->name);
        $this->assertSame($campus->id, $building->campus_id);
        $this->assertSame('Jl. Ketintang No. 1', $building->address);
        $this->assertSame('gedung-baru', $building->slug);
        $this->assertEqualsWithDelta(-7.315705, (float) $building->latitude, 0.0000001);
        $this->assertEqualsWithDelta(112.726982, (float) $building->longitude, 0.0000001);
    }

    public function test_duplicate_building_name_is_allowed(): void
    {
        $campus = $this->makeCampus();
        Building::create([
            'campus_id' => $campus->id,
            'slug' => 'gedung-sama',
            'name' => 'Gedung Sama',
            'latitude' => -7.3,
            'longitude' => 112.7,
        ]);

        $this->post('/admin/gedung', $this->validPayload($campus, ['name' => 'Gedung Sama']))
            ->assertRedirect();

        $this->assertSame(2, Building::where('name', 'Gedung Sama')->count());
        $this->assertSame(2, Building::count());
    }

    public function test_slug_is_generated_automatically_and_stays_unique(): void
    {
        $campus = $this->makeCampus();
        Building::create([
            'campus_id' => $campus->id,
            'slug' => 'gedung-sama',
            'name' => 'Gedung Sama',
            'latitude' => -7.3,
            'longitude' => 112.7,
        ]);

        $this->post('/admin/gedung', $this->validPayload($campus, ['name' => 'Gedung Sama']))->assertRedirect();
        $this->post('/admin/gedung', $this->validPayload($campus, ['name' => 'Gedung Sama']))->assertRedirect();

        $slugs = Building::orderBy('id')->pluck('slug')->all();

        $this->assertSame(['gedung-sama', 'gedung-sama-2', 'gedung-sama-3'], $slugs);
        $this->assertSame(3, Building::where('name', 'Gedung Sama')->count());
    }

    public function test_name_is_required(): void
    {
        $campus = $this->makeCampus();

        $response = $this->from('/admin/gedung/create')
            ->post('/admin/gedung', $this->validPayload($campus, ['name' => '']));

        $response->assertRedirect('/admin/gedung/create');
        $response->assertSessionHasErrors(['name' => 'Nama gedung wajib diisi.']);
        $this->assertSame(0, Building::count());
    }

    public function test_invalid_campus_is_rejected(): void
    {
        $campus = $this->makeCampus();

        $response = $this->post('/admin/gedung', $this->validPayload($campus, ['campus_id' => 999999]));

        $response->assertSessionHasErrors(['campus_id' => 'Kampus yang dipilih tidak ditemukan.']);
        $this->assertSame(0, Building::count());
    }

    public function test_address_longer_than_255_is_rejected(): void
    {
        $campus = $this->makeCampus();

        $response = $this->post('/admin/gedung', $this->validPayload($campus, ['address' => str_repeat('a', 256)]));

        $response->assertSessionHasErrors(['address' => 'Alamat maksimal 255 karakter.']);
        $this->assertSame(0, Building::count());
    }

    public function test_description_longer_than_500_is_rejected(): void
    {
        $campus = $this->makeCampus();

        $response = $this->post('/admin/gedung', $this->validPayload($campus, ['description' => str_repeat('a', 501)]));

        $response->assertSessionHasErrors(['description' => 'Deskripsi maksimal 500 karakter.']);
        $this->assertSame(0, Building::count());
    }

    public function test_latitude_out_of_range_is_rejected_and_old_input_is_kept(): void
    {
        $campus = $this->makeCampus();

        foreach ([91, -91] as $latitude) {
            $response = $this->from('/admin/gedung/create')
                ->post('/admin/gedung', $this->validPayload($campus, ['latitude' => $latitude]));

            $response->assertSessionHasErrors(['latitude' => 'Latitude harus berada di antara -90 sampai 90.']);
            $this->assertSame('Gedung Baru', session()->getOldInput('name'));
        }

        $this->assertSame(0, Building::count());
    }

    public function test_longitude_out_of_range_is_rejected(): void
    {
        $campus = $this->makeCampus();

        foreach ([181, -181] as $longitude) {
            $this->post('/admin/gedung', $this->validPayload($campus, ['longitude' => $longitude]))
                ->assertSessionHasErrors(['longitude' => 'Longitude harus berada di antara -180 sampai 180.']);
        }

        $this->assertSame(0, Building::count());
    }

    public function test_photo_must_be_png_jpg_or_jpeg(): void
    {
        Storage::fake('public');
        $campus = $this->makeCampus();

        $response = $this->post('/admin/gedung', $this->validPayload($campus, [
            'photo' => UploadedFile::fake()->create('denah.pdf', 10, 'application/pdf'),
        ]));

        $response->assertSessionHasErrors('photo');
        $this->assertSame(0, Building::count());
        $this->assertEmpty(Storage::disk('public')->allFiles());
    }

    public function test_photo_larger_than_five_mb_is_rejected(): void
    {
        Storage::fake('public');
        $campus = $this->makeCampus();

        $response = $this->post('/admin/gedung', $this->validPayload($campus, [
            'photo' => $this->fakePng('besar.png', 6 * 1024 * 1024),
        ]));

        $response->assertSessionHasErrors(['photo' => 'Ukuran foto maksimal 5 MB.']);
        $this->assertSame(0, Building::count());
        $this->assertEmpty(Storage::disk('public')->allFiles());
    }

    public function test_valid_photo_is_stored_on_public_disk(): void
    {
        Storage::fake('public');
        $campus = $this->makeCampus();

        $this->post('/admin/gedung', $this->validPayload($campus, [
            'photo' => $this->fakePng('denah.png'),
        ]))->assertRedirect();

        $building = Building::firstOrFail();

        $this->assertNotNull($building->photo_path);
        $this->assertStringStartsWith('building-photos/', $building->photo_path);
        Storage::disk('public')->assertExists($building->photo_path);
    }

    public function test_uploaded_photo_is_removed_when_database_fails(): void
    {
        Storage::fake('public');
        $campus = $this->makeCampus();

        Building::creating(function (): void {
            throw new RuntimeException('database gagal');
        });

        $this->withoutExceptionHandling();

        try {
            $this->post('/admin/gedung', $this->validPayload($campus, [
                'photo' => $this->fakePng('denah.png'),
            ]));
            $this->fail('Exception database seharusnya dilempar.');
        } catch (RuntimeException $exception) {
            $this->assertSame('database gagal', $exception->getMessage());
        }

        $this->assertEmpty(Storage::disk('public')->allFiles());
        $this->assertSame(0, Building::count());
    }
}
