<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_profile_shows_the_logged_in_admin_details(): void
    {
        $admin = User::factory()->create([
            'name' => 'Petugas Gudang',
            'email' => 'petugas@example.test',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Petugas Gudang')
            ->assertSee('petugas@example.test')
            ->assertSee('Admin')
            ->assertSee('badge-info');
    }

    public function test_superadmin_profile_shows_the_logged_in_superadmin_details(): void
    {
        $superadmin = User::factory()->create([
            'name' => 'Pengelola Sistem',
            'email' => 'superadmin@example.test',
            'role' => 'superadmin',
        ]);

        $this->actingAs($superadmin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Pengelola Sistem')
            ->assertSee('superadmin@example.test')
            ->assertSee('Super Admin')
            ->assertSee('badge-warning');
    }
}
