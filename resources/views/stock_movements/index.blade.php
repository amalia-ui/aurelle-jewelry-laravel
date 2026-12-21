@extends('layouts.app')

@section('title', 'Transaksi Stok')

@section('content')
<div class="container">
    <h2 class="mb-3">Transaksi & Riwayat Stok</h2>

    <x-alert />

    {{-- Form Catat Transaksi Stok --}}
    <div class="card mb-4">
        <div class="card-header">Catat Barang Masuk (IN) / Keluar (OUT)</div>
        <div class="card-body">
            <form method="POST" action="{{ route('stock-movements.store') }}" class="row g-3">
                @csrf

                <div class="col-md-4">
                    <label for="product_id" class="form-label">Produk *</label>
                    <select id="product_id" name="product_id"
                            class="form-select @error('product_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>
                                {{ $product->sku }} - {{ $product->name }} (Stok: {{ $product->stock }})
                            </option>
                        @endforeach
                    </select>
                    @error('product_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-2">
                    <label for="type" class="form-label">Jenis *</label>
                    <select id="type" name="type"
                            class="form-select @error('type') is-invalid @enderror" required>
                        <option value="IN" @selected(old('type') === 'IN')>Masuk (IN)</option>
                        <option value="OUT" @selected(old('type') === 'OUT')>Keluar (OUT)</option>
                    </select>
                    @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-2">
                    <label for="quantity" class="form-label">Jumlah *</label>
                    <input id="quantity" type="number" name="quantity" min="1" step="1"
                           class="form-control @error('quantity') is-invalid @enderror"
                           value="{{ old('quantity', 1) }}" required>
                    @error('quantity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="note" class="form-label">Catatan</label>
                    <input id="note" type="text" name="note" maxlength="255"
                           class="form-control @error('note') is-invalid @enderror"
                           value="{{ old('note') }}" placeholder="Contoh: Restock supplier">
                    @error('note')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Filter & Tabel Riwayat --}}
    <form method="GET" action="{{ route('stock-movements.index') }}" class="d-flex gap-2 mb-3">
        <select name="type" class="form-select w-auto">
            <option value="">Semua Jenis</option>
            <option value="IN" @selected(request('type') === 'IN')>Masuk (IN)</option>
            <option value="OUT" @selected(request('type') === 'OUT')>Keluar (OUT)</option>
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered align-middle bg-white">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Produk</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($movements as $movement)
                    <tr>
                        <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $movement->product->sku ?? '-' }} — {{ $movement->product->name ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $movement->type === 'IN' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $movement->type }}
                            </span>
                        </td>
                        <td>{{ $movement->quantity }}</td>
                        <td>{{ $movement->note ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada riwayat transaksi stok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $movements->appends(request()->query())->links() }}
    </div>
</div>
@endsection
