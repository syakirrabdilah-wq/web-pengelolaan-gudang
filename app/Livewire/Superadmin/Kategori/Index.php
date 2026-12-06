<?php

namespace App\Livewire\Superadmin\Kategori;

use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public ?int $categoryId = null;

    public string $name = '';

    public string $description = '';

    public bool $showModal = false;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function createCategory(): void
    {
        $this->authorizeAccess();
        $this->resetForm();
        $this->showModal = true;
    }

    public function editCategory(int $categoryId): void
    {
        $this->authorizeAccess();
        $category = Category::findOrFail($categoryId);

        $this->categoryId = $category->id;
        $this->name = $category->name;
        $this->description = $category->description ?? '';
        $this->showModal = true;
    }

    public function saveCategory(): void
    {
        $this->authorizeAccess();
        $validated = $this->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->ignore($this->categoryId),
            ],
            'description' => ['nullable', 'string'],
        ]);
        $validated['description'] = filled($validated['description']) ? $validated['description'] : null;

        if ($this->categoryId) {
            Category::findOrFail($this->categoryId)->update($validated);
            session()->flash('success', 'Kategori berhasil diperbarui.');
        } else {
            Category::create($validated);
            session()->flash('success', 'Kategori berhasil ditambahkan.');
        }

        $this->resetForm();
    }

    public function deleteCategory(int $categoryId): void
    {
        $this->authorizeAccess();
        $category = Category::findOrFail($categoryId);

        if (Schema::hasTable('items') && DB::table('items')->where('category_id', $categoryId)->exists()) {
            session()->flash('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh barang.');

            return;
        }

        $category->delete();
        session()->flash('success', 'Kategori berhasil dihapus.');
    }

    public function resetForm(): void
    {
        $this->reset(['categoryId', 'name', 'description', 'showModal']);
        $this->resetValidation();
    }

    private function authorizeAccess(): void
    {
        abort_unless(in_array(auth()->user()?->role, ['superadmin', 'admin'], true), 403);
    }

    public function render(): mixed
    {
        $categories = Category::query()
            ->when($this->search !== '', function ($query): void {
                $query->where('name', 'like', '%'.$this->search.'%');
            })
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.superadmin.kategori.index', compact('categories'));
    }
}
