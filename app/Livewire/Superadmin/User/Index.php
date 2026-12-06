<?php

namespace App\Livewire\Superadmin\User;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'bootstrap';

    public string $search = '';

    public ?int $userId = null;

    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public bool $showModal = false;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function createAdmin(): void
    {
        $this->authorizeAccess();
        $this->resetForm();
        $this->showModal = true;
    }

    public function editAdmin(int $userId): void
    {
        $this->authorizeAccess();
        $user = User::query()->where('role', 'admin')->findOrFail($userId);

        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->showModal = true;
    }

    public function saveAdmin(): void
    {
        $this->authorizeAccess();
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($this->userId),
            ],
            'password' => [
                $this->userId ? 'nullable' : 'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        unset($validated['password_confirmation']);
        $validated['role'] = 'admin';

        if ($this->userId) {
            if (! filled($validated['password'] ?? null)) {
                unset($validated['password']);
            }

            User::query()->where('role', 'admin')->findOrFail($this->userId)->update($validated);
            session()->flash('success', 'Akun admin berhasil diperbarui.');
        } else {
            User::create($validated);
            session()->flash('success', 'Akun admin berhasil ditambahkan.');
        }

        $this->resetForm();
    }

    public function deleteAdmin(int $userId): void
    {
        $this->authorizeAccess();

        if ($userId === auth()->id()) {
            session()->flash('error', 'Akun yang sedang digunakan tidak dapat dihapus.');

            return;
        }

        User::query()->where('role', 'admin')->findOrFail($userId)->delete();
        $this->resetPage();
        session()->flash('success', 'Akun admin berhasil dihapus.');
    }

    public function resetForm(): void
    {
        $this->reset(['userId', 'name', 'email', 'password', 'password_confirmation', 'showModal']);
        $this->resetValidation();
    }

    private function authorizeAccess(): void
    {
        abort_unless(auth()->user()?->role === 'superadmin', 403);
    }

    public function render(): mixed
    {
        $users = User::query()
            ->where('role', 'admin')
            ->when($this->search !== '', function (Builder $query): void {
                $query->where(function (Builder $query): void {
                    $query->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('email', 'like', '%'.$this->search.'%');
                });
            })
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(10);

        return view('livewire.superadmin.user.index', compact('users'));
    }
}
