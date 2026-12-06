<?php

namespace Tests\Feature\Superadmin;

use App\Livewire\Superadmin\Kategori\Index;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_superadmin_can_create_a_category(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'superadmin']));

        Livewire::test(Index::class)
            ->set('name', 'Peralatan')
            ->set('description', 'Peralatan gudang')
            ->call('saveCategory');

        $this->assertDatabaseHas('categories', [
            'name' => 'Peralatan',
            'description' => 'Peralatan gudang',
        ]);
    }

    public function test_duplicate_category_name_is_rejected(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'superadmin']));
        Category::factory()->create(['name' => 'Peralatan']);

        Livewire::test(Index::class)
            ->set('name', 'Peralatan')
            ->call('saveCategory')
            ->assertHasErrors(['name' => 'unique']);

        $this->assertDatabaseCount('categories', 1);
    }

    public function test_category_in_use_by_an_item_cannot_be_deleted(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'superadmin']));
        $category = Category::factory()->create();
        Item::factory()->for($category)->create();

        Livewire::test(Index::class)
            ->call('deleteCategory', $category->id)
            ->assertSee('Kategori tidak dapat dihapus karena masih digunakan oleh barang.');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_unused_category_can_be_deleted(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'superadmin']));
        $category = Category::factory()->create();

        Livewire::test(Index::class)->call('deleteCategory', $category->id);

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_pagination_uses_bootstrap_markup_without_svg_arrows(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        Category::factory()->count(11)->create();

        Livewire::test(Index::class)
            ->assertSee('page-link')
            ->assertDontSee('fill-rule');
    }
}
