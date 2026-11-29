@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="container mt-4 mb-5">
        <div class="row g-5 align-items-start">

            <!-- KOLOM KIRI: GAMBAR PRODUK -->
            <div class="col-md-5">
                <div class="product-image-card card border-0 shadow-sm p-3">
                    <div style="aspect-ratio: 1 / 1; width: 100%; overflow: hidden; background: #faf6f0; border-radius: 10px;" class="d-flex align-items-center justify-content-center">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <i class="bi bi-flower2" style="font-size: 8rem; color: #e9897d;"></i>
                        @endif
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: INFO PRODUK -->
            <div class="col-md-7">
                <!-- 1. Badge Kategori -->
                <span class="badge mb-2 text-white px-3 py-2" style="background-color: #1e3d2f; border-radius: 20px; font-size: 0.75rem; font-weight: 600;">
                    {{ strtoupper($product->category->name ?? 'BUKET') }}
                </span>

                <!-- 2. Judul & Harga -->
                <h2 class="fw-bold mb-1" style="color: #1e3d2f;">{{ $product->name }}</h2>
                <h3 class="fw-bold mb-4" style="color: #e9897d;">Rp {{ number_format($product->price, 0, ',', '.') }}</h3>
                <div class="mb-3">
                    @if($product->stock > 0)
                        <span class="product-stock-pill available"><i class="bi bi-check-circle-fill"></i> Stok tersedia: {{ $product->stock }}</span>
                    @else
                        <span class="product-stock-pill unavailable"><i class="bi bi-x-circle-fill"></i> Stok habis</span>
                    @endif
                </div>

                <!-- 3. Deskripsi Produk (Bagian Atas) -->
                <div class="mb-4">
                    <h6 class="fw-bold text-muted text-uppercase mb-2" style="font-size: 0.75rem; letter-spacing: 1px;">Deskripsi Produk</h6>
                    @if($product->description)
                        <p class="product-description text-muted mb-3">{!! nl2br(e($product->description)) !!}</p>
                    @else
                        <p class="text-muted mb-3">Deskripsi produk belum tersedia.</p>
                    @endif
                </div>

                <!-- 5. Banner Rakit Custom -->
                <div class="p-3 mb-4 rounded-3 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3" style="background-color: #ffffff; border: 1px solid #e9897d;">
                    <div>
                        <strong class="d-block mb-1" style="color: #1e3d2f; font-size: 0.85rem;">
                            <i class="bi bi-pencil-square text-danger me-1"></i> Ingin Rangkai Sendiri Buket Anda?
                        </strong>
                        <small class="text-muted" style="font-size: 0.75rem;">Pilih warna wrapping, bunga, boneka, dan ucapan sesuai selera.</small>
                    </div>
                    <a href="{{ route('custom.index', $product->id) }}" class="btn btn-sm text-white px-4 py-2 fw-semibold text-nowrap" style="background-color: #e9897d; border-radius: 20px; font-size: 0.8rem;">
                        Rakit Custom
                    </a>
                </div>

                <!-- 6. Tombol Aksi -->
                <form action="{{ route('checkout.direct') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <div class="row g-3 mb-3 product-detail-actions">
                        <!-- Tombol Keranjang -->
                        <div class="col-sm-6">
                            <button type="submit" formaction="{{ route('cart.add') }}" name="action" value="keranjang" class="btn btn-lg w-100 py-3 fw-bold" style="border: 1px solid #1e3d2f; color: #1e3d2f; background: white; font-size: 0.95rem;" {{ $product->stock < 1 ? 'disabled' : '' }}>
                                <i class="bi bi-cart-plus me-1"></i> {{ $product->stock > 0 ? 'Masukkan ke Keranjang' : 'Stok Habis' }}
                            </button>
                        </div>

                        <!-- Tombol Pesan -->
                        <div class="col-sm-6">
                            <button type="submit" class="btn btn-lg w-100 py-3 fw-bold text-white shadow-sm" style="background-color: #1e3d2f; border-color: #1e3d2f; font-size: 0.95rem;" {{ $product->stock < 1 ? 'disabled' : '' }}>
                                <i class="bi bi-bag-check me-1"></i> {{ $product->stock > 0 ? 'Pesan Sekarang' : 'Stok Habis' }}
                            </button>
                        </div>
                    </div>
                </form>

                <!-- 7. Link Kembali -->
                <div class="mt-2">
                    <a href="{{ route('home') }}" class="btn btn-link text-decoration-none px-0 text-muted" style="font-size: 0.85rem;">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog Produk
                    </a>
                </div>

            </div>
        </div>

        <section class="review-panel mt-5" id="ulasan">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <h2 class="review-heading mb-1"><i class="bi bi-flower1"></i> Ulasan &amp; Rating Pelanggan</h2>
                    <div class="text-muted small">{{ $reviewCount }} ulasan pelanggan</div>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="text-center">
                        <div class="review-score"><i class="bi bi-star-fill"></i> {{ number_format($averageRating, 1) }} <small>/ 5</small></div>
                        <small class="text-muted">dari {{ $reviewCount }} ulasan</small>
                    </div>
                    <a href="{{ route('reviews.index', $product) }}" class="btn review-outline-btn">Lihat Semua Ulasan <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($reviews->isEmpty())
                <div class="review-empty">Belum ada ulasan untuk produk ini</div>
            @else
                <div class="row g-3 align-items-stretch">
                    <div class="col-lg-3">
                        <div class="review-summary-card h-100">
                            <span class="text-muted small">Rating keseluruhan</span>
                            <div class="review-summary-score">{{ number_format($averageRating, 1) }}</div>
                            <div class="review-stars review-summary-stars" aria-label="Rating rata-rata {{ number_format($averageRating, 1) }} dari 5">
                                @for ($star = 1; $star <= 5; $star++)
                                    <i class="bi {{ $star <= round($averageRating) ? 'bi-star-fill' : 'bi-star' }}"></i>
                                @endfor
                            </div>
                            <span class="text-muted">dari {{ $reviewCount }} ulasan</span>
                        </div>
                    </div>
                    <div class="col-lg-9">
                        <div class="row g-3 h-100">
                            @foreach ($reviews as $review)
                                <div class="col-md-6 col-xl-4">
                                    <article class="review-card h-100">
                                        <strong>{{ $review->user->name }}</strong>
                                        <div class="review-stars" aria-label="Rating {{ $review->rating }} dari 5">
                                            @for ($star = 1; $star <= 5; $star++)
                                                <i class="bi {{ $star <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                                            @endfor
                                        </div>
                                        <p class="mb-3">{{ $review->comment }}</p>
                                        @if ($review->image)
                                            <img src="{{ asset('storage/' . $review->image) }}" alt="Foto buket dari {{ $review->user->name }}" class="review-photo">
                                        @endif
                                        <small class="text-muted d-block mt-3"><i class="bi bi-clock me-1"></i>{{ $review->created_at->translatedFormat('d M Y') }}</small>
                                    </article>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

        </section>
    </div>

    <style>
        .product-image-card{border-radius:18px;position:sticky;top:90px}
        .product-description{line-height:1.8;font-size:.95rem;white-space:normal}
        .product-detail-actions .btn{border-radius:13px;min-height:54px}
        .product-stock-pill{display:inline-flex;align-items:center;gap:6px;padding:6px 11px;border-radius:20px;font-size:.8rem;font-weight:600}.product-stock-pill.available{background:#e4f4e8;color:#287442}.product-stock-pill.unavailable{background:#f9e4e5;color:#a13c45}
        .review-panel{padding:28px;border:1px solid #f6c9d5;border-radius:22px;background:linear-gradient(135deg,#fff7f8,#fff 75%);box-shadow:0 8px 24px rgba(112,45,68,.07)}
        .review-heading{font-size:clamp(1.25rem,2.4vw,1.8rem);font-weight:700;color:#392b35}.review-heading i{color:#e94f7b;margin-right:8px}
        .review-score{font-weight:700;font-size:1.45rem;color:#3d303a}.review-score i,.review-stars{color:#ffb938}.review-score small{font-size:.8rem}
        .review-outline-btn{border:1px solid #ed5b82;border-radius:24px;color:#e94f7b;font-weight:600}.review-outline-btn:hover,.review-submit-btn:hover{background:#d94370;color:white}
        .review-card{padding:18px;border-radius:18px;background:#fff;box-shadow:0 3px 14px rgba(50,30,40,.06);color:#40343c;font-size:.9rem}.review-card p{line-height:1.65;margin-top:10px;overflow-wrap:anywhere}
        .review-photo{width:100%;height:160px;object-fit:cover;border-radius:12px}.review-summary-card{display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:220px;padding:18px;border-radius:18px;background:linear-gradient(145deg,#ffeaf0,#fff4f6);text-align:center}.review-summary-score{font-size:3.8rem;line-height:1.1;font-weight:700;color:#1e3d2f}.review-summary-stars{font-size:1.35rem;letter-spacing:2px}.review-stars{color:#ffb938;font-size:1rem;margin-top:5px}.review-empty{padding:28px;text-align:center;background:#fff;border-radius:16px;color:#766a72}
        @media(max-width:767.98px){.product-image-card{position:static}.review-panel{padding:20px}.review-photo{height:190px}}
        @media(max-width:575.98px){.review-panel{padding:18px}.review-card{gap:11px}.review-photo{height:170px}.review-outline-btn{font-size:.8rem}}
    </style>
@endsection
