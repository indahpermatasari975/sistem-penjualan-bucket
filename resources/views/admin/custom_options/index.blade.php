@extends('layouts.admin')

@section('title', 'Opsi Rakit Buket')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title"><i class="bi bi-sliders"></i> Opsi Rakit Buket</h1>
        <p class="page-subtitle">Kelola pilihan dan harga tambahan yang dipakai pelanggan.</p>
    </div>
    <a href="{{ route('custom-options.create') }}" class="btn-accent"><i class="bi bi-plus-circle"></i> Tambah Opsi</a>
</div>

<form action="{{ route('custom-options.index') }}" method="GET" class="card mb-3">
    <div class="card-body d-flex flex-column flex-md-row align-items-md-end gap-3">
        <div class="flex-grow-1">
            <label for="categoryFilter" class="form-label fw-semibold">Tampilkan kategori</label>
            <select name="category" id="categoryFilter" class="form-select">
                <option value="">Semua kategori ({{ $categories->sum('total') }})</option>
                @foreach($categories as $category)
                    <option value="{{ $category->category }}" {{ request('category') === $category->category ? 'selected' : '' }}>
                        {{ $category->category }} ({{ $category->total }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn-primary-custom"><i class="bi bi-funnel"></i> Filter</button>
            @if(request()->filled('category'))
                <a href="{{ route('custom-options.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
        <span class="text-muted small ms-md-auto">Menampilkan {{ $customOptions->firstItem() ?? 0 }}–{{ $customOptions->lastItem() ?? 0 }} dari {{ $customOptions->total() }} opsi</span>
    </div>
</form>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr><th>Kategori</th><th>Nama Opsi</th><th>Harga Tambahan</th><th class="text-end">Aksi</th></tr></thead>
                <tbody>
                    @forelse($customOptions as $option)
                        <tr>
                            <td><span class="category-pill">{{ $option->category }}</span></td>
                            <td class="fw-semibold">{{ $option->name }}</td>
                            <td>Rp {{ number_format($option->price, 0, ',', '.') }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('custom-options.edit', $option) }}" class="btn btn-sm btn-outline-success"><i class="bi bi-pencil"></i> Edit</a>
                                <form action="{{ route('custom-options.destroy', $option) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus opsi ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><div class="empty-state"><i class="bi bi-sliders"></i><h4>{{ request()->filled('category') ? 'Kategori ini belum memiliki opsi' : 'Belum Ada Opsi' }}</h4><p>{{ request()->filled('category') ? 'Pilih kategori lain atau tambahkan opsi baru.' : 'Opsi yang disimpan di database akan tampil di sini dan di halaman rakit buket.' }}</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@if($customOptions->hasPages())
    <div class="mt-3">
        {{ $customOptions->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection
