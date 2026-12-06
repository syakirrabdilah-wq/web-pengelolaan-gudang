<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_sees_category_item_and_admin_totals(): void
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);
        User::factory()->count(2)->create(['role' => 'admin']);
        $category = Category::factory()->create();
        Item::factory()->for($category)->create();

        $this->actingAs($superadmin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Total Kategori')
            ->assertSee('Total Barang')
            ->assertSee('Total User Admin');
    }

    public function test_admin_does_not_see_superadmin_only_admin_total(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Total Kategori')
            ->assertSee('Total Barang')
            ->assertDontSee('Total User Admin');
    }
}
