<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Dashboard</h1>
            <p class="text-muted mb-0">Ringkasan data gudang</p>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-4 col-12">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ number_format($categoryCount, 0, ',', '.') }}</h3>
                            <p>Total Kategori</p>
                        </div>
                        <div class="icon"><i class="fas fa-list"></i></div>
                        <a href="{{ route('superadmin.kategori.index') }}" class="small-box-footer">Buka kategori <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ number_format($itemCount, 0, ',', '.') }}</h3>
                            <p>Total Barang</p>
                        </div>
                        <div class="icon"><i class="fas fa-warehouse"></i></div>
                        <a href="{{ route('superadmin.barang.index') }}" class="small-box-footer">Buka barang <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                @if ($adminCount !== null)
                    <div class="col-lg-4 col-12">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>{{ number_format($adminCount, 0, ',', '.') }}</h3>
                                <p>Total User Admin</p>
                            </div>
                            <div class="icon"><i class="fas fa-users"></i></div>
                            <a href="{{ route('superadmin.user.index') }}" class="small-box-footer">Kelola user <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>
