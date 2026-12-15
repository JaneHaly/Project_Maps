<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function actingAsAdmin(?User $admin = null): User
    {
        $admin ??= User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin);
        $this->withSession(['2fa_passed' => $admin->id]);

        return $admin;
    }
}
