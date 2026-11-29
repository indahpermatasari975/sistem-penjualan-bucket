@extends('layouts.admin')

@section('title', 'Tambah Opsi Rakit Buket')

@section('content')
<div class="page-header">
    <div><h1 class="page-title"><i class="bi bi-plus-circle"></i> Tambah Opsi</h1><p class="page-subtitle">Opsi yang ditambahkan akan tersedia pada rakit buket.</p></div>
    <a href="{{ route('custom-options.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>
<div class="row justify-content-center"><div class="col-lg-8">
    <div class="card"><div class="card-body p-4">
        <form action="{{ route('custom-options.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="category" class="form-label fw-semibold">Kategori opsi</label>
                <input id="category" name="category" value="{{ old('category') }}" class="form-control @error('category') is-invalid @enderror" required placeholder="Contoh: Bunga, Warna Buket, Pita">
                @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="name" class="form-label fw-semibold">Nama opsi</label>
                <input id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label for="price" class="form-label fw-semibold">Harga tambahan (Rp)</label>
                <input id="price" type="number" min="0" name="price" value="{{ old('price', 0) }}" class="form-control @error('price') is-invalid @enderror">
                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button class="btn-accent" type="submit"><i class="bi bi-save"></i> Simpan Opsi</button>
        </form>
    </div></div>
</div></div>
@endsection
