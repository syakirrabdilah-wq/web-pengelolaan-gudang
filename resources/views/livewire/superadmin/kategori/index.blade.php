<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <h1><i class="fas fa-list mr-2"></i>Data Kategori</h1>
            <button type="button" class="btn btn-primary" wire:click="createCategory">
                <i class="fas fa-plus mr-1"></i>Tambah Kategori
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
                        <input type="search" class="form-control" placeholder="Cari kategori..." wire:model.live.debounce.300ms="search">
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
                                <th>Nama Kategori</th>
                                <th>Deskripsi</th>
                                <th style="width: 130px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories as $category)
                                <tr wire:key="category-{{ $category->id }}">
                                    <td>{{ $categories->firstItem() + $loop->index }}</td>
                                    <td>{{ $category->name }}</td>
                                    <td>{{ $category->description ?: '—' }}</td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning" wire:click="editCategory({{ $category->id }})" aria-label="Ubah kategori {{ $category->name }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger" wire:click="deleteCategory({{ $category->id }})" wire:confirm="Hapus kategori {{ $category->name }}?" aria-label="Hapus kategori {{ $category->name }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">Belum ada kategori yang cocok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($categories->hasPages())
                    <div class="card-footer">{{ $categories->links() }}</div>
                @endif
            </div>
        </div>
    </section>

    @if ($showModal)
        <div class="modal d-block" tabindex="-1" role="dialog" aria-modal="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <form wire:submit="saveCategory">
                        <div class="modal-header">
                            <h5 class="modal-title">{{ $categoryId ? 'Ubah Kategori' : 'Tambah Kategori' }}</h5>
                            <button type="button" class="close" wire:click="resetForm" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="category-name">Nama Kategori <span class="text-danger">*</span></label>
                                <input id="category-name" type="text" class="form-control @error('name') is-invalid @enderror" wire:model="name" maxlength="255" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-group mb-0">
                                <label for="category-description">Deskripsi</label>
                                <textarea id="category-description" class="form-control @error('description') is-invalid @enderror" wire:model="description" rows="3"></textarea>
                                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" wire:click="resetForm">Batal</button>
                            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="saveCategory">
                                <span wire:loading.remove wire:target="saveCategory">Simpan</span>
                                <span wire:loading wire:target="saveCategory">Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal-backdrop show"></div>
    @endif
</div>
