<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetaRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_peta_url_is_kept_as_a_named_route(): void
    {
        $this->assertSame(url('/peta'), route('peta'));
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/peta')->assertRedirect(route('login'));
    }

    public function test_authenticated_user_is_redirected_to_maps(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/peta')
            ->assertRedirect(route('map'));
    }

    public function test_peta_alias_renders_the_maps_page_after_redirect(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->followingRedirects()
            ->get('/peta')
            ->assertOk();
    }
}
