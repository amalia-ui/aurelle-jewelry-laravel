@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2>Daftar Produk Perhiasan</h2>
            <p class="text-muted mb-0">Kelola katalog, SKU unik, kategori, dan batas stok minimum.</p>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-primary">+ Tambah Produk</a>
    </div>

    <x-alert />

    {{-- Form Pencarian & Filter (GET) --}}
    <form method="GET" action="{{ route('products.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="search"
                   name="search"
                   class="form-control"
                   placeholder="Cari nama produk atau SKU..."
                   value="{{ request('search') }}">
        </div>
        <div class="col-md-4">
            <select name="category_id" class="form-select" aria-label="Filter kategori">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-secondary">Filter</button>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    {{-- Tabel Daftar Produk --}}
    <div class="table-responsive">
        <table class="table table-bordered align-middle bg-white">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td><code>{{ $product->sku }}</code></td>
                        <td>
                            <strong>{{ $product->name }}</strong>
                            <div class="small text-muted">Min. stok: {{ $product->minimum_stock }}</div>
                        </td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $product->isLowStock() ? 'bg-danger' : 'bg-success' }}">
                                {{ $product->stock }} unit{{ $product->isLowStock() ? ' (Rendah)' : '' }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('products.destroy', $product) }}"
                                      onsubmit="return confirm('Hapus produk {{ $product->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Tidak ada data produk yang cocok.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination mempertahankan query string (search & category_id) --}}
    <div class="mt-3">
        {{ $products->appends(request()->query())->links() }}
    </div>
</div>
@endsection
