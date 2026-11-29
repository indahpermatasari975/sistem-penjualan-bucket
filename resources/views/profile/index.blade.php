@extends('layouts.app')

@section('title', 'Akun Saya - Buket House')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-4">
                <span class="badge rounded-pill px-3 py-2" style="background:#fce5e2;color:#a84e5c">Akun pelanggan</span>
                <h1 class="mt-3 mb-1" style="font-family:'Playfair Display',serif;color:#1e3d2f">Akun Saya</h1>
                <p class="text-muted mb-0">Informasi akun yang tersimpan pada profil Anda.</p>
            </div>
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <div class="row g-4">
                        <div class="col-md-6"><small class="text-muted d-block">Nama</small><strong>{{ auth()->user()->name }}</strong></div>
                        <div class="col-md-6"><small class="text-muted d-block">Email</small><strong>{{ auth()->user()->email ?: 'Belum diisi' }}</strong></div>
                        <div class="col-md-6"><small class="text-muted d-block">Nomor handphone</small><strong>{{ auth()->user()->phone ?: 'Belum diisi' }}</strong></div>
                        <div class="col-md-6"><small class="text-muted d-block">Alamat</small><strong>{{ auth()->user()->address ?: 'Belum diisi' }}</strong></div>
                    </div>
                    <hr class="my-4">
                    <a href="{{ route('pesanan.index') }}" class="btn text-white" style="background:#1e3d2f"><i class="bi bi-receipt me-1"></i> Lihat Pesanan Saya</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
