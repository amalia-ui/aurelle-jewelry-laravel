@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Edit Produk: {{ $product->name }}</h2>
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>

    <x-alert />

    <form method="POST" action="{{ route('products.update', $product) }}" class="card p-4">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="category_id" class="form-label">Kategori *</label>
            <select id="category_id"
                    name="category_id"
                    class="form-select @error('category_id') is-invalid @enderror"
                    required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="sku" class="form-label">SKU *</label>
            <input id="sku"
                   type="text"
                   name="sku"
                   maxlength="50"
                   class="form-control @error('sku') is-invalid @enderror"
                   value="{{ old('sku', $product->sku) }}"
                   required>
            @error('sku')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="name" class="form-label">Nama Produk *</label>
            <input id="name"
                   type="text"
                   name="name"
                   maxlength="150"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $product->name) }}"
                   required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Harga (Rp) *</label>
            <input id="price"
                   type="number"
                   name="price"
                   min="0"
                   step="0.01"
                   class="form-control @error('price') is-invalid @enderror"
                   value="{{ old('price', $product->price) }}"
                   required>
            @error('price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="stock" class="form-label">Stok Saat Ini *</label>
                <input id="stock"
                       type="number"
                       name="stock"
                       min="0"
                       step="1"
                       class="form-control @error('stock') is-invalid @enderror"
                       value="{{ old('stock', $product->stock) }}"
                       required>
                @error('stock')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="minimum_stock" class="form-label">Minimum Stok *</label>
                <input id="minimum_stock"
                       type="number"
                       name="minimum_stock"
                       min="0"
                       step="1"
                       class="form-control @error('minimum_stock') is-invalid @enderror"
                       value="{{ old('minimum_stock', $product->minimum_stock) }}"
                       required>
                @error('minimum_stock')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div>
            <button type="submit" class="btn btn-primary">Perbarui Produk</button>
        </div>
    </form>
</div>
@endsection
