@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container py-4 py-lg-5 mb-4">
    <header class="cart-hero mb-4 mb-lg-5">
        <div class="cart-hero-title">
            <div class="cart-hero-icon"><i class="bi bi-basket3"></i></div>
            <div>
                <h1>Keranjang Belanja</h1>
                <p>Periksa produk dan jumlah sebelum melanjutkan ke checkout <i class="bi bi-heart"></i></p>
            </div>
        </div>
        @if(count($cart) > 0)
            <form class="cart-hero-action" action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus semua isi keranjang?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger">
                    <i class="bi bi-trash me-1"></i> Hapus Semua
                </button>
            </form>
        @endif
    </header>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if(count($cart) > 0)
        @php $totalKeranjang = 0; @endphp

        <!-- Ambil session pilihan di luar loop -->
        @php
            $selectedItems = session('selected_items', $cart->pluck('id')->toArray());
        @endphp

        <!-- BUNGKUS DENGAN FORM UNTUK AUTO-SUBMIT CHECKBOX (PHP MURNI) -->
        <form action="{{ route('cart.update_selection') }}" method="POST" id="formPilihProduk">
            @csrf
            <div class="card border-0 shadow-sm p-3 p-md-4 cart-list-card">
                @foreach($cart as $item)
                    @php
                        $product = is_object($item) && isset($item->product) ? $item->product : null;
                        $isCustom = (is_object($item) && !empty($item->custom_text) && str_contains($item->custom_text, '[HARGA:'));
                        $namaProduk = $isCustom ? 'Buket Custom' : ($product ? $product->name : ($item['name'] ?? $item->name ?? 'Buket'));
                        $hargaProduk = (is_object($item) && isset($item->price)) ? $item->price : ($product ? $product->price : ($item['price'] ?? $item->price ?? 0));
                        $gambarProduk = $product ? $product->image : ($item['image'] ?? $item->image ?? null);
                        $qty = is_object($item) ? ($item->quantity ?? 1) : ($item['quantity'] ?? $item['qty'] ?? 1);
                        $customRincian = is_object($item) ? ($item->clean_custom_text ?? ($item->custom_text ?? null)) : ($item['custom_text'] ?? null);
                        $customRincian = preg_replace('/\[HARGA:\d+\]\s*/', '', $customRincian);

                        // Ambil ID keranjang (pastikan menggunakan ID dari database)
                        $cartId = is_object($item) ? ($item->id ?? 0) : ($item['id'] ?? $loop->index);

                        $subtotal = $hargaProduk * $qty;

                        // Cek apakah ID ini ada di session
                        $isChecked = in_array($cartId, $selectedItems);

                        // Jika dicentang, tambahkan ke total
                        if($isChecked) {
                            $totalKeranjang += $subtotal;
                        }
                    @endphp

                    <div class="row align-items-center border-bottom cart-product-row">
                        <!-- CHECKBOX PHP MURNI (AUTO SUBMIT SAAT DIKLIK) -->
                        <div class="col-1 col-md-1 text-center">
                            <input type="checkbox" name="selected_items[]" value="{{ $cartId }}"
                                   class="form-check-input" style="transform: scale(1.5); cursor: pointer;"
                                   onchange="document.getElementById('formPilihProduk').submit();"
                                   {{ $isChecked ? 'checked' : '' }}>
                        </div>

                        <div class="col-3 col-md-2">
                            @if(!empty($gambarProduk))
                                <img src="{{ asset('storage/' . $gambarProduk) }}" alt="{{ $namaProduk }}" class="cart-product-image">
                            @else
                                <div class="rounded d-flex align-items-center justify-content-center" style="height: 75px; background: #faf6f0;">
                                    <i class="bi bi-flower2" style="font-size: 2rem; color: #e9897d;"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-8 col-md-5">
                            <h5 class="fw-bold mb-1" style="color: #1e3d2f;">{{ $namaProduk }}</h5>
                            @if($isCustom && $customRincian)
                                <div class="cart-description" id="cartDescription{{ $cartId }}">
                                    <p class="cart-description-preview">{{ $customRincian }}</p>
                                    <div class="cart-description-full" hidden>{{ $customRincian }}</div>
                                    <button type="button" class="cart-description-toggle" aria-expanded="false" onclick="toggleRincian('{{ $cartId }}', this)">
                                        Lihat selengkapnya <i class="bi bi-chevron-down"></i>
                                    </button>
                                </div>
                            @else
                                <p class="text-muted small mb-1">{{ $customRincian ?: 'Produk buket' }}</p>
                            @endif
                            <small class="text-muted">Rp {{ number_format($hargaProduk, 0, ',', '.') }} per item</small>
                            <div class="cart-quantity mt-2" aria-label="Jumlah {{ $qty }}">
                                <button type="button" class="cart-quantity-btn" aria-label="Kurangi jumlah"
                                    onclick="ubahJumlah('{{ $cartId }}', -1)"><i class="bi bi-dash"></i></button>
                                <span>{{ $qty }}</span>
                                <button type="button" class="cart-quantity-btn" aria-label="Tambah jumlah"
                                    onclick="ubahJumlah('{{ $cartId }}', 1)"><i class="bi bi-plus"></i></button>
                            </div>
                        </div>
                        <div class="col-6 col-md-3 text-md-end mt-2 mt-md-0 fw-bold" style="color: #1e3d2f;">
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </div>
                        <div class="col-6 col-md-1 text-end mt-2 mt-md-0">
                            <!-- Tombol Hapus menggunakan JavaScript alert sederhana agar tidak bentrok dengan form checkbox -->
                            <button type="button" onclick="if(confirm('Hapus buket ini?')) { document.getElementById('formHapus{{ $cartId }}').submit(); }" class="btn btn-sm btn-outline-danger" title="Hapus Buket">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                @endforeach

                <div class="d-flex justify-content-between align-items-center py-3 cart-total-box">
                    <span class="fw-bold">Subtotal Terpilih</span>
                    <span class="fw-bold" style="color: #1e3d2f;">Rp {{ number_format($totalKeranjang, 0, ',', '.') }}</span>
                </div>
            </div>
        </form>

        <!-- FORM HAPUS DIPISAH DARI FORM CHECKBOX (AGAR TIDAK BENTROK) -->
        @foreach($cart as $item)
            @php $cartIdHapus = is_object($item) ? ($item->id ?? 0) : ($item['id'] ?? $loop->index); @endphp
            <form id="formJumlah{{ $cartIdHapus }}" action="{{ route('cart.quantity', $cartIdHapus) }}" method="POST" class="d-none">
                @csrf
                <input type="hidden" name="change" value="0">
            </form>
            <form id="formHapus{{ $cartIdHapus }}" action="{{ route('cart.remove', $cartIdHapus) }}" method="POST" class="d-none">
                @csrf
                @method('DELETE')
            </form>
        @endforeach

        <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mt-4">
            <a href="{{ route('home') }}" class="btn btn-outline-success">
                <i class="bi bi-arrow-left me-1"></i> Lanjut Belanja
            </a>
            <a href="{{ route('checkout.index') }}" class="btn text-white" style="background-color: #1e3d2f;">
                Lanjut ke Checkout <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    @else
        <div class="card border-0 shadow-sm p-5 text-center mx-auto" style="max-width: 650px; border-radius: 14px;">
            <i class="bi bi-cart-x mb-3" style="font-size: 4rem; color: #e9897d;"></i>
            <h4 class="fw-bold" style="color: #1e3d2f;">Keranjang Anda masih kosong</h4>
            <p class="text-muted">Pilih buket favorit Anda untuk mulai berbelanja.</p>
            <a href="{{ route('home') }}" class="btn text-white mx-auto" style="background-color: #1e3d2f;">
                <i class="bi bi-arrow-left me-1"></i> Kembali Belanja
            </a>
        </div>
    @endif
</div>

<style>
    .cart-hero{position:relative;display:flex;align-items:center;justify-content:space-between;gap:20px;min-height:150px;padding:10px 12px 10px 4px;isolation:isolate}
    .cart-hero::after{position:absolute;z-index:-1;content:"";top:-24px;right:-20px;width:320px;height:190px;background:linear-gradient(90deg,#fff9f6 0%,rgba(255,249,246,.3) 52%,rgba(255,249,246,.08) 100%),url("{{ asset('images/hero-buket.png') }}") center 38%/cover no-repeat;opacity:.55;mask-image:linear-gradient(90deg,transparent 0%,#000 40%)}
    .cart-hero-title{display:flex;align-items:center;gap:24px}.cart-hero-icon{display:grid;place-items:center;flex:0 0 96px;width:96px;height:96px;border-radius:50%;background:linear-gradient(145deg,#f77d9b,#ed4f79);color:#fff;font-size:2.8rem;box-shadow:0 10px 22px #ec658444}
    .cart-hero h1{margin:0;color:#1e3d2f;font-family:'Playfair Display',serif;font-size:clamp(2rem,4vw,3rem);font-weight:700}.cart-hero p{margin:4px 0 0;color:#637082;font-size:1.05rem}.cart-hero p i{color:#e94f7b}
    .cart-hero-action{flex:0 0 auto}.cart-hero-action .btn{padding:10px 17px;border-radius:13px;font-weight:600}
    .cart-quantity{display:inline-flex;align-items:center;gap:12px;padding:4px 7px;border:1px solid #eadfe1;border-radius:24px;background:#fff}
    .cart-quantity>span{min-width:18px;text-align:center;font-weight:700;color:#263c32}.cart-quantity-btn{display:grid;place-items:center;width:28px;height:28px;border:0;border-radius:50%;background:#fce5e2;color:#1e3d2f}.cart-quantity-btn:hover{background:#e9897d;color:#fff}
    .cart-product-row{padding:18px 0!important}.cart-product-image{display:block;width:100%;height:auto;object-fit:contain;object-position:center;border-radius:12px;padding:0;background:linear-gradient(145deg,#fffaf7,#fff1f4)}.cart-total-box{border-top:1px solid #eee5e5;margin-top:8px}
    .cart-description{max-width:100%;margin-bottom:4px}.cart-description-preview{overflow:hidden;margin:0 0 2px;color:#6c757d;font-size:.82rem;line-height:1.45;text-overflow:ellipsis;white-space:nowrap}.cart-description-full{margin:3px 0 5px;color:#626b66;font-size:.82rem;line-height:1.55;overflow-wrap:anywhere}.cart-description-toggle{padding:0;border:0;background:none;color:#28795d;font-size:.78rem;font-weight:600}.cart-description-toggle:hover{color:#e45378;text-decoration:underline}.cart-description-toggle i{margin-left:2px}
    @media(max-width:767.98px){.cart-hero{min-height:120px;padding:8px 0}.cart-hero-title{gap:14px}.cart-hero-icon{flex-basis:72px;width:72px;height:72px;font-size:2.2rem}.cart-hero p{max-width:330px;font-size:.9rem}.cart-hero::after{right:-22px;width:190px;height:145px;opacity:.3}}
    @media(max-width:575.98px){.cart-hero{align-items:flex-start;flex-direction:column;gap:14px;margin-bottom:1.5rem!important}.cart-hero h1{font-size:1.85rem}.cart-hero p{max-width:100%;font-size:.84rem}.cart-hero-icon{flex-basis:64px;width:64px;height:64px;font-size:1.9rem}.cart-hero-action{align-self:flex-end;margin-top:-4px}.cart-hero-action .btn{padding:8px 13px}.cart-quantity{gap:8px}.cart-quantity-btn{width:26px;height:26px}.cart-description-preview,.cart-description-full{font-size:.76rem}}
</style>

@push('scripts')
<script>
    function ubahJumlah(id, perubahan) {
        const form = document.getElementById('formJumlah' + id);
        form.querySelector('[name="change"]').value = perubahan;
        form.submit();
    }

    function toggleRincian(id, button) {
        const wrapper = document.getElementById('cartDescription' + id);
        const fullText = wrapper.querySelector('.cart-description-full');
        const expanded = button.getAttribute('aria-expanded') === 'true';

        fullText.hidden = expanded;
        button.setAttribute('aria-expanded', expanded ? 'false' : 'true');
        button.innerHTML = expanded
            ? 'Lihat selengkapnya <i class="bi bi-chevron-down"></i>'
            : 'Tutup detail <i class="bi bi-chevron-up"></i>';
    }
</script>
@endpush
@endsection
