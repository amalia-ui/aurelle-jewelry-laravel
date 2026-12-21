@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Dashboard Inventory Aurelle Jewelry</h2>
            <p class="text-muted mb-0">Ringkasan stok perhiasan, nilai aset, dan pergerakan barang terkini.</p>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-primary mt-2 mt-md-0">
            <i class="bi bi-plus-lg me-1"></i> Tambah Produk
        </a>
    </div>

    <x-alert />

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg">
            <div class="card p-3 border-0 text-white h-100" style="background: linear-gradient(135deg, #c76f8e, #9b4867);">
                <div class="small opacity-75">Total Produk</div>
                <div class="fs-3 fw-bold mt-1">{{ $totalProducts }}</div>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="card p-3 border-0 text-white h-100" style="background: linear-gradient(135deg, #d49b63, #b0763e);">
                <div class="small opacity-75">Nilai Inventory</div>
                <div class="fs-5 fw-bold mt-2">Rp {{ number_format($inventoryValue, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="card p-3 border-0 text-white h-100" style="background: linear-gradient(135deg, #dc5c73, #b5344c);">
                <div class="small opacity-75">Stok Rendah</div>
                <div class="fs-3 fw-bold mt-1">{{ $lowStockCount }}</div>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="card p-3 border-0 text-white h-100" style="background: linear-gradient(135deg, #43a384, #287a60);">
                <div class="small opacity-75">Barang Masuk (IN)</div>
                <div class="fs-3 fw-bold mt-1">{{ $totalIn }}</div>
            </div>
        </div>
        <div class="col-12 col-lg">
            <div class="card p-3 border-0 text-white h-100" style="background: linear-gradient(135deg, #8b6cb8, #63468f);">
                <div class="small opacity-75">Barang Keluar (OUT)</div>
                <div class="fs-3 fw-bold mt-1">{{ $totalOut }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-exclamation-triangle me-1"></i> Perhatian Stok Rendah</span>
                    <a href="{{ route('products.index') }}" class="small text-decoration-none" style="color: var(--aurelle-rose-deep);">Lihat Semua</a>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse ($lowStockProducts as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div>
                                <strong>{{ $item->name }}</strong>
                                <div class="small text-muted">{{ $item->sku }} &middot; Min: {{ $item->minimum_stock }}</div>
                            </div>
                            <span class="badge bg-danger rounded-pill px-3 py-2">Sisa {{ $item->stock }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted py-4 text-center">Semua stok dalam batas aman.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-clock-history me-1"></i> Transaksi Stok Terbaru</span>
                    <a href="{{ route('stock-movements.index') }}" class="small text-decoration-none" style="color: var(--aurelle-rose-deep);">Lihat Semua</a>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse ($recentMovements as $mv)
                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div>
                                <strong>{{ $mv->product->name ?? '-' }}</strong>
                                <div class="small text-muted">{{ $mv->created_at->format('d/m/Y H:i') }}</div>
                            </div>
                            <span class="badge rounded-pill px-3 py-2 {{ $mv->type === 'IN' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $mv->type }} ({{ $mv->quantity }})
                            </span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted py-4 text-center">Belum ada transaksi stok.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
