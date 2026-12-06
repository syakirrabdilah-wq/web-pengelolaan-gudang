<?php

namespace App\Livewire\Superadmin\Barang;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public string $search = '';

    public string $categoryFilter = '';

    public ?int $itemId = null;

    public string $code = '';

    public string $name = '';

    public ?int $categoryId = null;

    public string $unit = '';

    public int $stock = 0;

    public string $price = '';

    public bool $showModal = false;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function createItem(): void
    {
        $this->authorizeAccess();
        $this->resetForm();
        $this->showModal = true;
    }

    public function editItem(int $itemId): void
    {
        $this->authorizeAccess();
        $item = Item::findOrFail($itemId);

        $this->itemId = $item->id;
        $this->code = $item->code;
        $this->name = $item->name;
        $this->categoryId = $item->category_id;
        $this->unit = $item->unit;
        $this->stock = $item->stock;
        $this->price = $item->price ?? '';
        $this->showModal = true;
    }

    public function saveItem(): void
    {
        $this->authorizeAccess();
        $validated = $this->validate([
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('items', 'code')->ignore($this->itemId),
            ],
            'name' => ['required', 'string', 'max:255'],
            'categoryId' => ['required', 'integer', Rule::exists('categories', 'id')],
            'unit' => ['required', 'string', 'max:50'],
            'stock' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99', 'decimal:0,2'],
        ]);

        $validated['category_id'] = $validated['categoryId'];
        unset($validated['categoryId']);
        $validated['price'] = filled($validated['price'] ?? null) ? $validated['price'] : null;

        if ($this->itemId) {
            Item::findOrFail($this->itemId)->update($validated);
            session()->flash('success', 'Barang berhasil diperbarui.');
        } else {
            Item::create($validated);
            session()->flash('success', 'Barang berhasil ditambahkan.');
        }

        $this->resetForm();
    }

    public function deleteItem(int $itemId): void
    {
        $this->authorizeAccess();
        Item::findOrFail($itemId)->delete();
        $this->resetPage();
        session()->flash('success', 'Barang berhasil dihapus.');
    }

    public function resetForm(): void
    {
        $this->reset(['itemId', 'code', 'name', 'categoryId', 'unit', 'stock', 'price', 'showModal']);
        $this->stock = 0;
        $this->resetValidation();
    }

    private function authorizeAccess(): void
    {
        abort_unless(in_array(auth()->user()?->role, ['superadmin', 'admin'], true), 403);
    }

    public function render(): mixed
    {
        $items = Item::query()
            ->with('category:id,name')
            ->when($this->search !== '', function (Builder $query): void {
                $query->where(function (Builder $query): void {
                    $query->where('code', 'like', '%'.$this->search.'%')
                        ->orWhere('name', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->categoryFilter !== '', function (Builder $query): void {
                $query->where('category_id', $this->categoryFilter);
            })
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(10);

        return view('livewire.superadmin.barang.index', [
            'items' => $items,
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }
}
