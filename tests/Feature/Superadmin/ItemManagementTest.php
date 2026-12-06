<?php

namespace Tests\Feature\Superadmin;

use App\Livewire\Superadmin\Barang\Index;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ItemManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_an_item_with_a_category(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $category = Category::factory()->create();

        Livewire::test(Index::class)
            ->set('code', 'BRG-100')
            ->set('name', 'Kardus Besar')
            ->set('categoryId', $category->id)
            ->set('unit', 'pcs')
            ->set('stock', 12)
            ->set('price', '12500.50')
            ->call('saveItem');

        $this->assertDatabaseHas('items', [
            'code' => 'BRG-100',
            'category_id' => $category->id,
            'stock' => 12,
            'price' => '12500.50',
        ]);
    }

    public function test_duplicate_item_code_is_rejected(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'superadmin']));
        $category = Category::factory()->create();
        Item::factory()->for($category)->create(['code' => 'BRG-100']);

        Livewire::test(Index::class)
            ->set('code', 'BRG-100')
            ->set('name', 'Barang Duplikat')
            ->set('categoryId', $category->id)
            ->set('unit', 'pcs')
            ->set('stock', 0)
            ->set('price', '')
            ->call('saveItem')
            ->assertHasErrors(['code' => 'unique']);

        $this->assertDatabaseCount('items', 1);
    }

    public function test_item_list_can_be_filtered_by_category(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $firstCategory = Category::factory()->create(['name' => 'Alat']);
        $secondCategory = Category::factory()->create(['name' => 'Bahan']);
        Item::factory()->for($firstCategory)->create(['code' => 'ALAT-001']);
        Item::factory()->for($secondCategory)->create(['code' => 'BAHAN-001']);

        Livewire::test(Index::class)
            ->set('categoryFilter', (string) $firstCategory->id)
            ->assertSee('ALAT-001')
            ->assertDontSee('BAHAN-001');
    }

    public function test_negative_stock_is_rejected(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $category = Category::factory()->create();

        Livewire::test(Index::class)
            ->set('code', 'BRG-NEG')
            ->set('name', 'Stok Tidak Valid')
            ->set('categoryId', $category->id)
            ->set('unit', 'pcs')
            ->set('stock', -1)
            ->set('price', '')
            ->call('saveItem')
            ->assertHasErrors(['stock' => 'min']);

        $this->assertDatabaseMissing('items', ['code' => 'BRG-NEG']);
    }

    public function test_item_pagination_uses_bootstrap_markup_without_svg_arrows(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $category = Category::factory()->create();
        Item::factory()->count(11)->for($category)->create();

        Livewire::test(Index::class)
            ->assertSee('page-link')
            ->assertDontSee('fill-rule');
    }
}
