<?php

namespace Tests\Feature\Superadmin;

use App\Livewire\Superadmin\User\Index;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_create_an_admin_with_a_hashed_password(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'superadmin']));

        Livewire::test(Index::class)
            ->set('name', 'Petugas Gudang')
            ->set('email', 'petugas@example.test')
            ->set('password', 'secret-password')
            ->set('password_confirmation', 'secret-password')
            ->call('saveAdmin');

        $admin = User::query()->where('email', 'petugas@example.test')->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertSame(true, Hash::check('secret-password', $admin->password));
    }

    public function test_editing_admin_without_new_password_preserves_existing_password(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'superadmin']));
        $admin = User::factory()->create(['role' => 'admin']);
        $passwordHash = $admin->password;

        Livewire::test(Index::class)
            ->call('editAdmin', $admin->id)
            ->set('name', 'Nama Baru')
            ->call('saveAdmin');

        $this->assertSame($passwordHash, $admin->fresh()->password);
    }

    public function test_superadmin_cannot_delete_their_own_account(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);
        $this->actingAs($superadmin);

        Livewire::test(Index::class)
            ->call('deleteAdmin', $superadmin->id)
            ->assertSee('Akun yang sedang digunakan tidak dapat dihapus.');

        $this->assertDatabaseHas('users', ['id' => $superadmin->id]);
    }

    public function test_admin_list_does_not_include_superadmin_accounts(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'superadmin', 'email' => 'root@example.test']));
        User::factory()->create(['role' => 'admin', 'email' => 'staff@example.test']);

        Livewire::test(Index::class)
            ->assertSee('staff@example.test')
            ->assertDontSee('root@example.test');
    }

    public function test_admin_pagination_uses_bootstrap_markup_without_svg_arrows(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'superadmin']));
        User::factory()->count(11)->create(['role' => 'admin']);

        Livewire::test(Index::class)
            ->assertSee('page-link')
            ->assertDontSee('fill-rule');
    }
}
