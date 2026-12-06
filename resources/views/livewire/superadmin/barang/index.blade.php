<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <h1><i class="fas fa-warehouse mr-2"></i>Data Barang</h1>
            <button type="button" class="btn btn-primary" wire:click="createItem">
                <i class="fas fa-plus mr-1"></i>Tambah Barang
            </button>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @if (session()->has('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card">
                <div class="card-header d-flex flex-wrap justify-content-between">
                    <div class="input-group input-group-sm mb-2 mb-md-0" style="max-width: 320px">
                        <input type="search" class="form-control" placeholder="Cari kode atau nama barang..." wire:model.live.debounce.300ms="search">
                        <div class="input-group-append">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                        </div>
                    </div>
                    <select class="form-control form-control-sm" style="max-width: 240px" wire:model.live="categoryFilter" aria-label="Filter kategori">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap mb-0">
                        <thead>
                            <tr>
                                <th style="width: 60px">No.</th>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Satuan</th>
                                <th class="text-right">Stok</th>
                                <th class="text-right">Harga</th>
                                <th style="width: 130px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($items as $item)
                                <tr wire:key="item-{{ $item->id }}">
                                    <td>{{ $items->firstItem() + $loop->index }}</td>
                                    <td>{{ $item->code }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->category->name }}</td>
                                    <td>{{ $item->unit }}</td>
                                    <td class="text-right">{{ number_format($item->stock, 0, ',', '.') }}</td>
                                    <td class="text-right">{{ $item->price === null ? '—' : 'Rp '.number_format((float) $item->price, 2, ',', '.') }}</td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning" wire:click="editItem({{ $item->id }})" aria-label="Ubah barang {{ $item->name }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-danger" wire:click="deleteItem({{ $item->id }})" wire:confirm="Hapus barang {{ $item->name }}?" aria-label="Hapus barang {{ $item->name }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">Belum ada barang yang cocok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($items->hasPages())
                    <div class="card-footer">{{ $items->links() }}</div>
                @endif
            </div>
        </div>
    </section>

    @if ($showModal)
        <div class="modal d-block" tabindex="-1" role="dialog" aria-modal="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <form wire:submit="saveItem">
                        <div class="modal-header">
                            <h5 class="modal-title">{{ $itemId ? 'Ubah Barang' : 'Tambah Barang' }}</h5>
                            <button type="button" class="close" wire:click="resetForm" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="item-code">Kode Barang <span class="text-danger">*</span></label>
                                    <input id="item-code" type="text" class="form-control @error('code') is-invalid @enderror" wire:model="code" maxlength="255" required>
                                    @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="item-name">Nama Barang <span class="text-danger">*</span></label>
                                    <input id="item-name" type="text" class="form-control @error('name') is-invalid @enderror" wire:model="name" maxlength="255" required>
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="item-category">Kategori <span class="text-danger">*</span></label>
                                    <select id="item-category" class="form-control @error('categoryId') is-invalid @enderror" wire:model="categoryId" required>
                                        <option value="">Pilih kategori</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('categoryId') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="item-unit">Satuan <span class="text-danger">*</span></label>
                                    <input id="item-unit" type="text" class="form-control @error('unit') is-invalid @enderror" wire:model="unit" maxlength="50" placeholder="pcs, box, kg" required>
                                    @error('unit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="row mb-0">
                                <div class="form-group col-md-6 mb-0">
                                    <label for="item-stock">Stok Awal <span class="text-danger">*</span></label>
                                    <input id="item-stock" type="number" class="form-control @error('stock') is-invalid @enderror" wire:model="stock" min="0" step="1" required>
                                    @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="form-group col-md-6 mb-0">
                                    <label for="item-price">Harga</label>
                                    <input id="item-price" type="number" class="form-control @error('price') is-invalid @enderror" wire:model="price" min="0" step="0.01">
                                    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" wire:click="resetForm">Batal</button>
                            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="saveItem">
                                <span wire:loading.remove wire:target="saveItem">Simpan</span>
                                <span wire:loading wire:target="saveItem">Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal-backdrop show"></div>
    @endif
</div>
