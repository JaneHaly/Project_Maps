<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Campus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRouteProtectionTest extends TestCase
{
    use RefreshDatabase;

    private function admin(bool $verified = true): User
    {
        $admin = User::factory()->create(['role' => 'admin']);

        if ($verified) {
            $this->withSession(['2fa_passed' => $admin->id]);
        }

        return $admin;
    }

    private function building(): Building
    {
        $campus = Campus::create(['slug' => 'kampus-a', 'name' => 'Kampus A']);

        return Building::create([
            'campus_id' => $campus->id,
            'slug' => 'gedung-a',
            'name' => 'Gedung A',
            'latitude' => -7.3,
            'longitude' => 112.7,
        ]);
    }

    public function test_guest_is_redirected_to_login_from_admin_pages(): void
    {
        foreach ([
            '/admin',
            '/admin/tambah-admin',
            '/admin/kampus',
            '/admin/gedung',
            '/admin/fasilitas',
            '/admin/denah-lantai',
        ] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_non_admin_user_is_forbidden_from_admin_pages(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_without_two_factor_is_redirected_to_two_factor_page(): void
    {
        $admin = $this->admin(false);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertRedirect(route('2fa.show'));
    }

    public function test_admin_with_two_factor_can_access_admin_dashboard(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk();
    }

    public function test_post_admin_route_is_protected(): void
    {
        $url = route('admin.buildings.store');

        $this->post($url)->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create(['role' => 'user']))
            ->post($url)
            ->assertForbidden();

        $this->actingAs($this->admin(false))
            ->post($url)
            ->assertRedirect(route('2fa.show'));

        $this->actingAs($this->admin())
            ->post($url)
            ->assertSessionHasErrors(['name', 'campus_id', 'latitude', 'longitude']);
    }

    public function test_put_admin_route_is_protected(): void
    {
        $url = route('admin.buildings.update', $this->building());

        $this->put($url, [])->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create(['role' => 'user']))
            ->put($url, [])
            ->assertForbidden();

        $this->actingAs($this->admin(false))
            ->put($url, [])
            ->assertRedirect(route('2fa.show'));

        $this->actingAs($this->admin())
            ->put($url, [])
            ->assertSessionHasErrors(['name']);
    }

    public function test_delete_admin_route_is_protected(): void
    {
        $building = $this->building();
        $url = route('admin.buildings.destroy', $building);

        $this->delete($url)->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create(['role' => 'user']))
            ->delete($url)
            ->assertForbidden();

        $this->actingAs($this->admin(false))
            ->delete($url)
            ->assertRedirect(route('2fa.show'));

        $this->actingAs($this->admin())
            ->delete($url)
            ->assertRedirect(route('admin.buildings.index'));

        $this->assertDatabaseMissing('buildings', ['id' => $building->id]);
    }

    public function test_admin_users_store_direct_route_is_protected(): void
    {
        $url = route('admin.users.store.direct');

        $this->post($url)->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create(['role' => 'user']))
            ->post($url)
            ->assertForbidden();

        $this->actingAs($this->admin(false))
            ->post($url)
            ->assertRedirect(route('2fa.show'));

        $this->actingAs($this->admin())
            ->post($url)
            ->assertSessionHasErrors(['name', 'email', 'password']);
    }
}
