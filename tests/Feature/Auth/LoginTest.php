<?php

namespace Tests\Feature\Auth;

use App\Livewire\Auth\Login;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_dashboard_to_login(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_valid_credentials_log_user_in_and_redirect_to_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'petugas@example.test',
            'password' => 'password-123',
            'role' => 'admin',
        ]);
        $response = $this->get(route('login'));
        preg_match('/wire:snapshot="([^"]+)"/', $response->getContent(), $snapshotMatch);
        $this->assertCount(2, $snapshotMatch);
        $snapshot = html_entity_decode($snapshotMatch[1], ENT_QUOTES | ENT_HTML5);

        $this->withHeader('X-Livewire', 'true')->postJson(route('default.livewire.update'), [
            'components' => [[
                'snapshot' => $snapshot,
                'updates' => [
                    'email' => 'petugas@example.test',
                    'password' => 'password-123',
                ],
                'calls' => [[
                    'method' => 'login',
                    'params' => [],
                    'path' => '',
                ]],
            ]],
        ])->assertOk();

        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_return_a_validation_error(): void
    {
        User::factory()->create([
            'email' => 'petugas@example.test',
            'password' => 'password-123',
            'role' => 'admin',
        ]);

        Livewire::test(Login::class)
            ->set('email', 'petugas@example.test')
            ->set('password', 'wrong-password')
            ->call('login')
            ->assertHasErrors(['email']);

        $this->assertGuest();
    }

    public function test_admin_cannot_open_user_management(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('superadmin.user.index'))
            ->assertForbidden();
    }

    public function test_admin_can_open_inventory_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('superadmin.kategori.index'))->assertOk();
        $this->actingAs($admin)->get(route('superadmin.barang.index'))->assertOk();
    }
}
