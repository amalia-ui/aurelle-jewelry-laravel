@extends('layouts.app')

@section('title', 'Edit Supplier')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Edit Supplier: {{ $supplier->name }}</h2>
        <a href="{{ route('suppliers.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>

    <form method="POST" action="{{ route('suppliers.update', $supplier) }}" class="card p-4">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Nama Supplier *</label>
            <input id="name" type="text" name="name" maxlength="120"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $supplier->name) }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="phone" class="form-label">Telepon</label>
                <input id="phone" type="text" name="phone" maxlength="30"
                       class="form-control @error('phone') is-invalid @enderror"
                       value="{{ old('phone', $supplier->phone) }}">
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" type="email" name="email" maxlength="120"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email', $supplier->email) }}">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Alamat</label>
            <textarea id="address" name="address" rows="3"
                      class="form-control @error('address') is-invalid @enderror">{{ old('address', $supplier->address) }}</textarea>
            @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <button type="submit" class="btn btn-primary">Perbarui Supplier</button>
        </div>
    </form>
</div>
@endsection
