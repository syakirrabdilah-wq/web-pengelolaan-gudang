<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <h1><i class="fas fa-user mr-2"></i>Manajemen User</h1>
            <button type="button" class="btn btn-primary" wire:click="createAdmin">
                <i class="fas fa-plus mr-1"></i>Tambah Admin
            </button>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @if (session()->has('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session()->has('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="card">
                <div class="card-header">
                    <div class="input-group input-group-sm" style="max-width: 320px">
                        <input type="search" class="form-control" placeholder="Cari nama atau email..." wire:model.live.debounce.300ms="search">
                        <div class="input-group-append">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                        </div>
                    </div>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap mb-0">
                        <thead>
                            <tr>
                                <th style="width: 60px">No.</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Peran</th>
                                <th style="width: 130px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr wire:key="admin-{{ $user->id }}">
                                    <td>{{ $users->firstItem() + $loop->index }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td><span class="badge badge-primary">Admin</span></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning" wire:click="editAdmin({{ $user->id }})" aria-label="Ubah akun {{ $user->name }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger" wire:click="deleteAdmin({{ $user->id }})" wire:confirm="Hapus akun admin {{ $user->name }}?" aria-label="Hapus akun {{ $user->name }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">Belum ada akun admin yang cocok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($users->hasPages())
                    <div class="card-footer">{{ $users->links() }}</div>
                @endif
            </div>
        </div>
    </section>

    @if ($showModal)
        <div class="modal d-block" tabindex="-1" role="dialog" aria-modal="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form wire:submit="saveAdmin">
                        <div class="modal-header">
                            <h5 class="modal-title">{{ $userId ? 'Ubah Akun Admin' : 'Tambah Akun Admin' }}</h5>
                            <button type="button" class="close" wire:click="resetForm" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="admin-name">Nama <span class="text-danger">*</span></label>
                                <input id="admin-name" type="text" class="form-control @error('name') is-invalid @enderror" wire:model="name" maxlength="255" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-group">
                                <label for="admin-email">Email <span class="text-danger">*</span></label>
                                <input id="admin-email" type="email" class="form-control @error('email') is-invalid @enderror" wire:model="email" maxlength="255" autocomplete="username" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-group">
                                <label for="admin-password">{{ $userId ? 'Password baru' : 'Password' }}{{ $userId ? '' : ' *' }}</label>
                                <input id="admin-password" type="password" class="form-control @error('password') is-invalid @enderror" wire:model="password" autocomplete="new-password" {{ $userId ? '' : 'required' }}>
                                @if ($userId)
                                    <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password.</small>
                                @endif
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-group mb-0">
                                <label for="admin-password-confirmation">Konfirmasi Password{{ $userId ? ' baru' : '' }}{{ $userId ? '' : ' *' }}</label>
                                <input id="admin-password-confirmation" type="password" class="form-control" wire:model="password_confirmation" autocomplete="new-password" {{ $userId ? '' : 'required' }}>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" wire:click="resetForm">Batal</button>
                            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="saveAdmin">
                                <span wire:loading.remove wire:target="saveAdmin">Simpan</span>
                                <span wire:loading wire:target="saveAdmin">Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal-backdrop show"></div>
    @endif
</div>
