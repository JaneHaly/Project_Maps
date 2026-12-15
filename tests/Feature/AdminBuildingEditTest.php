<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Campus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class AdminBuildingEditTest extends TestCase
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

    private function fakePng(string $name = 'denah.png'): UploadedFile
    {
        $base = tempnam(sys_get_temp_dir(), 'foto_');
        $path = $base . '.png';
        rename($base, $path);
        file_put_contents($path, base64_decode(self::TINY_PNG));

        return new UploadedFile($path, $name, 'image/png', null, true);
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Gedung Baru',
            'address' => 'Jl. Ketintang No. 2',
            'description' => 'Deskripsi baru.',
            'latitude' => -7.31,
            'longitude' => 112.72,
        ], $overrides);
    }

    public function test_edit_form_can_be_opened(): void
    {
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');

        $response = $this->get(route('admin.buildings.edit', $building));

        $response->assertOk();
        $response->assertSee('Edit Gedung');
        $response->assertSee('Simpan Perubahan');
        $response->assertSee('Batal');
    }

    public function test_edit_form_prefills_existing_data(): void
    {
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A', [
            'address' => 'Jl. Lama No. 1',
            'description' => 'Deskripsi lama.',
            'latitude' => -7.315705,
            'longitude' => 112.726982,
        ]);

        $response = $this->get(route('admin.buildings.edit', $building));

        $response->assertSee('Gedung A');
        $response->assertSee('Jl. Lama No. 1');
        $response->assertSee('Deskripsi lama.');
        $response->assertSee('-7.315705');
        $response->assertSee('112.726982');
    }

    public function test_edit_form_shows_campus_as_read_only(): void
    {
        $campus = $this->makeCampus('kampus-a', 'Kampus A');
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');

        $response = $this->get(route('admin.buildings.edit', $building));

        $response->assertSee('Kampus A');
        $response->assertSee('Read-only');
        $response->assertDontSee('name="campus_id"', false);
        $response->assertDontSee('<select id="campus_id"', false);
    }

    public function test_update_name_succeeds(): void
    {
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');

        $response = $this->put(route('admin.buildings.update', $building), $this->validPayload(['name' => 'Gedung Diperbarui']));

        $response->assertRedirect(route('admin.buildings.show', $building));
        $response->assertSessionHas('status', 'Data gedung berhasil diperbarui.');
        $this->assertSame('Gedung Diperbarui', $building->fresh()->name);
    }

    public function test_update_address_and_description_succeeds(): void
    {
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');

        $this->put(route('admin.buildings.update', $building), $this->validPayload([
            'name' => 'Gedung A',
            'address' => 'Jl. Baru No. 9',
            'description' => 'Deskripsi baru.',
        ]))->assertRedirect();

        $fresh = $building->fresh();

        $this->assertSame('Jl. Baru No. 9', $fresh->address);
        $this->assertSame('Deskripsi baru.', $fresh->description);
        // Nama tidak berubah -> slug lama dipertahankan.
        $this->assertSame('gedung-a', $fresh->slug);
    }

    public function test_update_coordinates_succeeds(): void
    {
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');

        $this->put(route('admin.buildings.update', $building), $this->validPayload([
            'latitude' => -7.4,
            'longitude' => 112.8,
        ]))->assertRedirect();

        $fresh = $building->fresh();

        $this->assertEqualsWithDelta(-7.4, (float) $fresh->latitude, 0.0000001);
        $this->assertEqualsWithDelta(112.8, (float) $fresh->longitude, 0.0000001);
    }

    public function test_campus_cannot_be_changed_via_request(): void
    {
        $campusA = $this->makeCampus('kampus-a', 'Kampus A');
        $campusB = $this->makeCampus('kampus-b', 'Kampus B');
        $building = $this->makeBuilding($campusA, 'gedung-a', 'Gedung A');

        $this->put(route('admin.buildings.update', $building), $this->validPayload([
            'campus_id' => $campusB->id,
        ]))->assertRedirect();

        $this->assertSame($campusA->id, $building->fresh()->campus_id);
    }

    public function test_name_is_required(): void
    {
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');

        $response = $this->from(route('admin.buildings.edit', $building))
            ->put(route('admin.buildings.update', $building), $this->validPayload(['name' => '']));

        $response->assertRedirect(route('admin.buildings.edit', $building));
        $response->assertSessionHasErrors(['name' => 'Nama gedung wajib diisi.']);
        $this->assertSame('Gedung A', $building->fresh()->name);
    }

    public function test_address_and_description_max_length(): void
    {
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');

        $response = $this->put(route('admin.buildings.update', $building), $this->validPayload([
            'address' => str_repeat('a', 256),
            'description' => str_repeat('b', 501),
        ]));

        $response->assertSessionHasErrors(['address' => 'Alamat maksimal 255 karakter.', 'description' => 'Deskripsi maksimal 500 karakter.']);
    }

    public function test_latitude_and_longitude_are_validated(): void
    {
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');

        $response = $this->put(route('admin.buildings.update', $building), $this->validPayload([
            'latitude' => 91,
            'longitude' => 181,
        ]));

        $response->assertSessionHasErrors([
            'latitude' => 'Latitude harus berada di antara -90 sampai 90.',
            'longitude' => 'Longitude harus berada di antara -180 sampai 180.',
        ]);
    }

    public function test_photo_format_is_validated(): void
    {
        Storage::fake('public');
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');

        $response = $this->put(route('admin.buildings.update', $building), $this->validPayload([
            'photo' => UploadedFile::fake()->create('denah.pdf', 10, 'application/pdf'),
        ]));

        $response->assertSessionHasErrors('photo');
        $this->assertNull($building->fresh()->photo_path);
    }

    public function test_existing_photo_is_kept_without_new_upload(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('building-photos/lama.jpg', 'isi');
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A', [
            'photo_path' => 'building-photos/lama.jpg',
        ]);

        $this->put(route('admin.buildings.update', $building), $this->validPayload())->assertRedirect();

        $this->assertSame('building-photos/lama.jpg', $building->fresh()->photo_path);
        Storage::disk('public')->assertExists('building-photos/lama.jpg');
    }

    public function test_new_photo_is_stored_on_public_disk(): void
    {
        Storage::fake('public');
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A');

        $this->put(route('admin.buildings.update', $building), $this->validPayload([
            'photo' => $this->fakePng(),
        ]))->assertRedirect();

        $path = $building->fresh()->photo_path;

        $this->assertNotNull($path);
        $this->assertStringStartsWith('building-photos/', $path);
        Storage::disk('public')->assertExists($path);
    }

    public function test_old_photo_is_deleted_when_unused(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('building-photos/lama.jpg', 'isi');
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A', [
            'photo_path' => 'building-photos/lama.jpg',
        ]);

        $this->put(route('admin.buildings.update', $building), $this->validPayload([
            'photo' => $this->fakePng(),
        ]))->assertRedirect();

        Storage::disk('public')->assertMissing('building-photos/lama.jpg');
        Storage::disk('public')->assertExists($building->fresh()->photo_path);
    }

    public function test_old_photo_is_kept_when_used_by_another_building(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('building-photos/bersama.jpg', 'isi');
        $campus = $this->makeCampus();
        $edited = $this->makeBuilding($campus, 'gedung-a', 'Gedung A', ['photo_path' => 'building-photos/bersama.jpg']);
        $this->makeBuilding($campus, 'gedung-b', 'Gedung B', ['photo_path' => 'building-photos/bersama.jpg']);

        $this->put(route('admin.buildings.update', $edited), $this->validPayload([
            'photo' => $this->fakePng(),
        ]))->assertRedirect();

        Storage::disk('public')->assertExists('building-photos/bersama.jpg');
    }

    public function test_legacy_photo_is_kept_when_still_referenced(): void
    {
        Storage::fake('public');
        $campus = $this->makeCampus();
        $legacy = 'images/buildings/fakultas-teknik.jpg';
        $edited = $this->makeBuilding($campus, 'gedung-a', 'Gedung A', ['photo_path' => $legacy]);
        $this->makeBuilding($campus, 'gedung-b', 'Gedung B', ['photo_path' => $legacy]);

        $this->put(route('admin.buildings.update', $edited), $this->validPayload([
            'photo' => $this->fakePng(),
        ]))->assertRedirect();

        $this->assertFileExists(public_path($legacy));
    }

    public function test_new_photo_is_removed_when_database_update_fails(): void
    {
        Storage::fake('public');
        $campus = $this->makeCampus();
        $building = $this->makeBuilding($campus, 'gedung-a', 'Gedung A', ['photo_path' => 'building-photos/lama.jpg']);

        Building::updating(function (): void {
            throw new RuntimeException('database gagal');
        });

        $this->withoutExceptionHandling();

        try {
            $this->put(route('admin.buildings.update', $building), $this->validPayload([
                'photo' => $this->fakePng(),
            ]));
            $this->fail('Exception database seharusnya dilempar.');
        } catch (RuntimeException $exception) {
            $this->assertSame('database gagal', $exception->getMessage());
        }

        $this->assertEmpty(Storage::disk('public')->allFiles());
        $this->assertSame('building-photos/lama.jpg', $building->fresh()->photo_path);
    }

    public function test_legacy_photo_is_not_deleted_when_used_by_config_on_update(): void
    {
        Storage::fake('public');
        File::spy();

        $legacy = 'images/buildings/fakultas-teknik.jpg';
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A', ['photo_path' => $legacy]);

        config(['campusmap.buildings' => [
            'config-only' => [
                'name' => 'Gedung Config',
                'campus' => 'Kampus A',
                'photo' => 'fakultas-teknik.jpg',
            ],
        ]]);

        $this->put(route('admin.buildings.update', $building), $this->validPayload([
            'photo' => $this->fakePng(),
        ]))->assertRedirect();

        // File legacy dilindungi: tidak ada operasi hapus file sama sekali.
        File::shouldNotHaveReceived('delete');
        $this->assertFileExists(public_path($legacy));

        $newPath = $building->fresh()->photo_path;
        $this->assertStringStartsWith('building-photos/', $newPath);
        Storage::disk('public')->assertExists($newPath);
    }

    public function test_placeholder_photo_is_not_deleted_on_update(): void
    {
        Storage::fake('public');
        File::spy();

        $placeholder = 'images/buildings/placeholder.svg';
        $building = $this->makeBuilding($this->makeCampus(), 'gedung-a', 'Gedung A', ['photo_path' => $placeholder]);

        $this->put(route('admin.buildings.update', $building), $this->validPayload([
            'photo' => $this->fakePng(),
        ]))->assertRedirect();

        File::shouldNotHaveReceived('delete');
        $this->assertFileExists(public_path($placeholder));
    }

    public function test_slug_is_updated_and_unique_after_rename(): void
    {
        $campus = $this->makeCampus();
        $renamed = $this->makeBuilding($campus, 'gedung-lama', 'Gedung Lama');
        $other = $this->makeBuilding($campus, 'gedung-baru', 'Gedung Baru');

        $this->put(route('admin.buildings.update', $renamed), $this->validPayload([
            'name' => 'Gedung Baru',
        ]))->assertRedirect();

        $this->assertSame('gedung-baru-2', $renamed->fresh()->slug);
        $this->assertSame('Gedung Baru', $renamed->fresh()->name);
        $this->assertSame('gedung-baru', $other->fresh()->slug);
    }
}
