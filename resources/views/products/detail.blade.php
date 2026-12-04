@extends('layouts.app')

@section('title', $product->name . ' - Buket House')

@section('content')
    <div class="product-detail-page py-4 py-lg-5">
        <div class="container">

            {{-- Breadcrumb Navigasi --}}
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb mb-0 detail-breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}"><i class="bi bi-house-door me-1"></i>Beranda</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}#katalog">Katalog</a>
                    </li>
                    @if ($product->category)
                        <li class="breadcrumb-item">
                            <a href="{{ route('home', ['category' => $product->category->id]) }}">{{ $product->category->name }}</a>
                        </li>
                    @endif
                    <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
                </ol>
            </nav>

            <div class="row g-4 g-lg-5 align-items-start">

                <!-- KOLOM KIRI: GAMBAR PRODUK & JAMINAN LAYANAN -->
                <div class="col-lg-5">
                    <div class="detail-sticky-col">
                        <div class="product-image-card card border-0 p-3">
                            <div class="product-image-frame">
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         class="product-main-img"
                                         alt="{{ $product->name }}">
                                @else
                                    <div class="product-img-placeholder">
                                        <i class="bi bi-flower2"></i>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Highlight Layanan Buket House -->
                        <div class="detail-perks-grid mt-3">
                            <div class="detail-perk-item">
                                <i class="bi bi-stars"></i>
                                <span>Rangkaian Rapi</span>
                            </div>
                            <div class="detail-perk-item">
                                <i class="bi bi-envelope-heart"></i>
                                <span>Gratis Kartu Ucapan</span>
                            </div>
                            <div class="detail-perk-item">
                                <i class="bi bi-palette"></i>
                                <span>Bisa Request Custom</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: DETAIL PRODUK -->
                <div class="col-lg-7">
                    <div class="detail-info-card card border-0 p-4 p-md-5">

                        <!-- 1. Kategori, Rating, & Status Stok -->
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="detail-category-badge">
                                    <i class="bi bi-tag-fill me-1"></i>{{ strtoupper($product->category->name ?? 'BUKET') }}
                                </span>
                                @if($product->stock > 0)
                                    <span class="product-stock-pill available">
                                        <i class="bi bi-check-circle-fill"></i> Stok tersedia: {{ $product->stock }}
                                    </span>
                                @else
                                    <span class="product-stock-pill unavailable">
                                        <i class="bi bi-x-circle-fill"></i> Stok habis
                                    </span>
                                @endif
                            </div>

                            <a href="#ulasan" class="detail-rating-chip text-decoration-none">
                                <i class="bi bi-star-fill"></i>
                                <strong>{{ number_format($averageRating, 1) }}</strong>
                                <span>({{ $reviewCount }} ulasan)</span>
                            </a>
                        </div>

                        <!-- 2. Judul & Harga Produk -->
                        <h1 class="detail-product-title mb-3">{{ $product->name }}</h1>

                        <div class="detail-price-box mb-4">
                            <div>
                                <span class="detail-price-label">Harga Buket</span>
                                <div class="detail-price-value">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                            </div>
                            @if ($product->stock > 0 && $product->stock <= 5)
                                <span class="detail-low-stock-note">
                                    <i class="bi bi-fire me-1"></i>Sisa {{ $product->stock }} lagi!
                                </span>
                            @endif
                        </div>

                        <!-- 3. Deskripsi Produk Terstruktur -->
                        <div class="mb-4">
                            <h6 class="detail-section-label">
                                <i class="bi bi-card-text me-1"></i> Deskripsi Produk
                            </h6>

                            @php
                                $desc = $product->description ?? '';
                                $lines = preg_split('/\r\n|\r|\n/', $desc);

                                $pembuka = [];
                                $isi = [];
                                $info = [];
                                $catatan = [];
                                $mode = 'pembuka';

                                foreach ($lines as $line) {
                                    $line = trim($line);
                                    if ($line === '') {
                                        continue;
                                    }

                                    // Deteksi heading "Isi:" atau "Isi Buket:"
                                    if (preg_match('/^isi(\s+buket)?\s*:/i', $line, $m)) {
                                        $mode = 'isi';
                                        $sisa = trim(substr($line, strlen($m[0])));
                                        if ($sisa !== '') {
                                            $isi[] = $sisa;
                                        }
                                        continue;
                                    }

                                    // Deteksi heading "Catatan:"
                                    if (preg_match('/^catatan\s*:/i', $line, $m)) {
                                        $mode = 'catatan';
                                        $sisa = trim(substr($line, strlen($m[0])));
                                        if ($sisa !== '') {
                                            $catatan[] = $sisa;
                                        }
                                        continue;
                                    }

                                    // Deteksi baris bullet ("- ..." atau "• ...")
                                    if (preg_match('/^[-•]\s*(.+)/u', $line, $m)) {
                                        $item = trim($m[1]);
                                        if ($mode === 'isi') {
                                            $isi[] = $item;
                                        } elseif ($mode === 'catatan') {
                                            $catatan[] = $item;
                                        } else {
                                            $info[] = $item;
                                        }
                                        continue;
                                    }

                                    // Deteksi baris spesifikasi berformat "Label: Nilai" (misal Ukuran:, Cocok untuk:)
                                    if ($mode !== 'catatan' && strpos($line, ':') !== false) {
                                        $pos = strpos($line, ':');
                                        $labelPart = trim(substr($line, 0, $pos));
                                        if ($pos > 0 && strlen($labelPart) <= 25 && !preg_match('/^https?/i', $labelPart)) {
                                            $mode = 'info';
                                            $info[] = $line;
                                            continue;
                                        }
                                    }

                                    if ($mode === 'isi') {
                                        $isi[] = $line;
                                    } elseif ($mode === 'catatan') {
                                        $catatan[] = $line;
                                    } else {
                                        $pembuka[] = $line;
                                    }
                                }
                            @endphp

                            @if (trim($desc) === '')
                                <p class="text-muted mb-0">Deskripsi produk belum tersedia.</p>
                            @else
                                {{-- Paragraf Pembuka --}}
                                @foreach ($pembuka as $paragraf)
                                    <p class="product-description mb-3">{{ $paragraf }}</p>
                                @endforeach

                                {{-- Daftar Isi Buket --}}
                                @if (count($isi) > 0)
                                    <div class="detail-isi-wrapper mb-3">
                                        <div class="detail-sub-heading">
                                            <i class="bi bi-flower2 me-1"></i> Isi Rangkaian Buket
                                        </div>
                                        <ul class="detail-isi-list">
                                            @foreach ($isi as $item)
                                                <li>
                                                    <i class="bi bi-check2"></i>
                                                    <span>{{ $item }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                {{-- Spesifikasi / Info Tambahan (Ukuran, Cocok untuk, dll) --}}
                                @if (count($info) > 0)
                                    <div class="detail-spec-box mb-3">
                                        @foreach ($info as $row)
                                            @if (strpos($row, ':') !== false)
                                                @php
                                                    [$label, $value] = explode(':', $row, 2);
                                                @endphp
                                                <div class="detail-spec-row">
                                                    <span class="detail-spec-label">{{ trim($label) }}</span>
                                                    <span class="detail-spec-value">{{ trim($value) }}</span>
                                                </div>
                                            @else
                                                <p class="product-description mb-2">{{ $row }}</p>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif

                                {{-- Catatan Penting --}}
                                @if (count($catatan) > 0)
                                    <div class="detail-note-box">
                                        <i class="bi bi-info-circle-fill"></i>
                                        <div>
                                            <strong>Catatan Penting:</strong>
                                            @foreach ($catatan as $note)
                                                <p class="mb-1 last-mb-0">{{ $note }}</p>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>

                        <!-- 4. Banner Rakit Custom -->
                        <div class="detail-custom-banner mb-4">
                            <div class="d-flex align-items-start gap-3">
                                <div class="detail-custom-icon">
                                    <i class="bi bi-magic"></i>
                                </div>
                                <div>
                                    <strong class="d-block mb-1" style="color: #1e3d2f; font-size: 0.92rem;">
                                        Ingin Rangkai Sendiri Buket Anda?
                                    </strong>
                                    <small class="text-muted d-block" style="font-size: 0.8rem; line-height: 1.5;">
                                        Pilih warna wrapping, bunga, boneka, snack, uang, dan kartu ucapan sesuai selera.
                                    </small>
                                </div>
                            </div>
                            <a href="{{ route('custom.index', $product->id) }}" class="btn detail-custom-btn text-nowrap">
                                <i class="bi bi-brush me-1"></i> Rakit Custom
                            </a>
                        </div>

                        <!-- 5. Tombol Aksi -->
                        <form action="{{ route('checkout.direct') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            @if ($product->stock > 0)
                                <div class="row g-3 mb-3 product-detail-actions">
                                    <div class="col-sm-6">
                                        <button type="submit" formaction="{{ route('cart.add') }}" name="action" value="keranjang" class="btn btn-detail-cart w-100">
                                            <i class="bi bi-cart-plus me-2"></i>Masukkan ke Keranjang
                                        </button>
                                    </div>
                                    <div class="col-sm-6">
                                        <button type="submit" class="btn btn-detail-buy w-100">
                                            <i class="bi bi-bag-check me-2"></i>Pesan Sekarang
                                        </button>
                                    </div>
                                </div>
                            @else
                                <div class="detail-out-of-stock-alert mb-3">
                                    <i class="bi bi-exclamation-circle me-2"></i>
                                    <span>Stok ready produk ini sedang habis. Anda tetap bisa memesan versi <strong>Rakit Custom</strong> di atas!</span>
                                </div>
                                <div class="row g-3 mb-3 product-detail-actions">
                                    <div class="col-sm-6">
                                        <button type="submit" formaction="{{ route('cart.add') }}" name="action" value="keranjang" class="btn btn-detail-disabled w-100" disabled>
                                            <i class="bi bi-cart-x me-2"></i>Stok Habis
                                        </button>
                                    </div>
                                    <div class="col-sm-6">
                                        <button type="submit" class="btn btn-detail-disabled-solid w-100" disabled>
                                            <i class="bi bi-bag-x me-2"></i>Tidak Tersedia
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </form>

                        <!-- 6. Link Kembali -->
                        <div class="pt-2 border-top" style="border-color: #f1e9e2 !important;">
                            <a href="{{ route('home') }}" class="detail-back-link">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog Produk
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <!-- BAGIAN ULASAN PELANGGAN -->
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
    </div>

    <style>
        .product-detail-page { background: #fff9f5; }

        /* Breadcrumb */
        .detail-breadcrumb { font-size: .82rem; }
        .detail-breadcrumb a { color: #5f7066; text-decoration: none; font-weight: 500; }
        .detail-breadcrumb a:hover { color: #e9897d; }
        .detail-breadcrumb .breadcrumb-item.active { color: #1e3d2f; font-weight: 600; }

        /* Kolom Kiri (Foto & Perks) */
        .detail-sticky-col { position: sticky; top: 88px; }
        .product-image-card {
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 10px 30px rgba(30, 61, 47, .07);
            border: 1px solid #f2e8df !important;
        }
        .product-image-frame {
            aspect-ratio: 1 / 1;
            width: 100%;
            overflow: hidden;
            background: #faf6f0;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .product-main-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s ease;
        }
        .product-image-card:hover .product-main-img { transform: scale(1.03); }
        .product-img-placeholder i { font-size: 7.5rem; color: #e9897d; }

        .detail-perks-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
        .detail-perk-item {
            background: #fff;
            border: 1px solid #f1e6dd;
            border-radius: 14px;
            padding: 12px 10px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(30, 61, 47, .04);
        }
        .detail-perk-item i {
            display: block;
            font-size: 1.15rem;
            color: #e9897d;
            margin-bottom: 4px;
        }
        .detail-perk-item span {
            display: block;
            font-size: .73rem;
            font-weight: 600;
            color: #1e3d2f;
            line-height: 1.3;
        }

        /* Kolom Kanan (Info Card) */
        .detail-info-card {
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 10px 30px rgba(30, 61, 47, .07);
            border: 1px solid #f2e8df !important;
        }
        .detail-category-badge {
            display: inline-flex;
            align-items: center;
            background: #1e3d2f;
            color: #fff;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .6px;
        }
        .product-stock-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: .76rem;
            font-weight: 600;
        }
        .product-stock-pill.available { background: #e6f5ea; color: #246d3d; }
        .product-stock-pill.unavailable { background: #fbe8ea; color: #a73843; }

        .detail-rating-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 12px;
            border-radius: 30px;
            background: #fff8ea;
            border: 1px solid #f6e2b3;
            color: #4a3f28;
            font-size: .78rem;
        }
        .detail-rating-chip i { color: #f5a623; }
        .detail-rating-chip span { color: #7e7360; }

        .detail-product-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.75rem, 3vw, 2.3rem);
            font-weight: 700;
            color: #1e3d2f;
            line-height: 1.25;
        }

        .detail-price-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 14px 18px;
            background: #faf6f0;
            border-radius: 14px;
            border-left: 5px solid #e9897d;
        }
        .detail-price-label {
            display: block;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .8px;
            color: #7c857e;
            font-weight: 600;
        }
        .detail-price-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: #e9897d;
            line-height: 1.2;
        }
        .detail-low-stock-note {
            background: #fff1e6;
            color: #b45309;
            font-size: .76rem;
            font-weight: 600;
            padding: 5px 11px;
            border-radius: 20px;
        }

        /* Deskripsi Terstruktur */
        .detail-section-label {
            font-size: .76rem;
            font-weight: 700;
            letter-spacing: .9px;
            text-transform: uppercase;
            color: #6b766f;
            margin-bottom: 12px;
        }
        .product-description {
            color: #4f5c54;
            line-height: 1.75;
            font-size: .92rem;
        }
        .detail-isi-wrapper {
            background: #fcfaf7;
            border: 1px solid #f0e8df;
            border-radius: 14px;
            padding: 14px 16px;
        }
        .detail-sub-heading {
            font-size: .82rem;
            font-weight: 700;
            color: #1e3d2f;
            margin-bottom: 10px;
        }
        .detail-sub-heading i { color: #e9897d; }
        .detail-isi-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 8px 14px;
        }
        .detail-isi-list li {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            font-size: .86rem;
            color: #46534b;
            line-height: 1.45;
        }
        .detail-isi-list li i {
            color: #2f7a53;
            font-size: 1rem;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .detail-spec-box {
            border-top: 1px dashed #e6ddd3;
            border-bottom: 1px dashed #e6ddd3;
            padding: 8px 0;
        }
        .detail-spec-row {
            display: flex;
            flex-wrap: wrap;
            gap: 6px 12px;
            padding: 6px 0;
            font-size: .86rem;
        }
        .detail-spec-label {
            min-width: 115px;
            color: #77827b;
            font-weight: 500;
        }
        .detail-spec-value {
            flex: 1;
            color: #1e3d2f;
            font-weight: 600;
        }

        .detail-note-box {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            background: #fff8eb;
            border: 1px solid #f7e1b5;
            border-left: 4px solid #e6a84c;
            border-radius: 12px;
            padding: 13px 15px;
            font-size: .84rem;
            color: #72541d;
            line-height: 1.55;
        }
        .detail-note-box i {
            color: #e6a84c;
            font-size: 1.05rem;
            margin-top: 2px;
            flex-shrink: 0;
        }
        .detail-note-box strong {
            display: block;
            margin-bottom: 4px;
            font-size: .84rem;
        }
        .detail-note-box p:last-child { margin-bottom: 0 !important; }

        /* Banner Custom */
        .detail-custom-banner {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 16px 18px;
            border-radius: 16px;
            background: linear-gradient(135deg, #fff6f5 0%, #fdeceb 100%);
            border: 1px solid #f5c6c1;
        }
        .detail-custom-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: #fff;
            color: #e9897d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
            box-shadow: 0 3px 10px rgba(233, 137, 125, .18);
        }
        .detail-custom-btn {
            background: #e9897d;
            color: #fff;
            padding: 9px 20px;
            border-radius: 30px;
            font-size: .82rem;
            font-weight: 600;
            border: none;
            box-shadow: 0 4px 12px rgba(233, 137, 125, .28);
        }
        .detail-custom-btn:hover {
            background: #dc7367;
            color: #fff;
            transform: translateY(-2px);
        }

        /* Tombol Aksi */
        .product-detail-actions .btn {
            border-radius: 14px;
            min-height: 54px;
            font-size: .94rem;
            font-weight: 600;
        }
        .btn-detail-cart {
            border: 1.5px solid #1e3d2f;
            color: #1e3d2f;
            background: #fff;
        }
        .btn-detail-cart:hover {
            background: #f2f7f4;
            color: #1e3d2f;
            border-color: #1e3d2f;
        }
        .btn-detail-buy {
            background: #1e3d2f;
            color: #fff;
            border: 1.5px solid #1e3d2f;
            box-shadow: 0 6px 18px rgba(30, 61, 47, .2);
        }
        .btn-detail-buy:hover {
            background: #2b5441;
            color: #fff;
            transform: translateY(-1px);
        }
        .btn-detail-disabled {
            border: 1.5px solid #cfd6d2;
            color: #7d8982;
            background: #f8f9f8;
            cursor: not-allowed;
        }
        .btn-detail-disabled-solid {
            background: #9aa6a0;
            color: #fff;
            border: 1.5px solid #9aa6a0;
            cursor: not-allowed;
        }
        .detail-out-of-stock-alert {
            display: flex;
            align-items: center;
            padding: 11px 14px;
            border-radius: 12px;
            background: #fdf2f2;
            border: 1px solid #f5d0d3;
            color: #9b3540;
            font-size: .82rem;
        }

        .detail-back-link {
            display: inline-flex;
            align-items: center;
            color: #6c7770;
            text-decoration: none;
            font-size: .85rem;
            font-weight: 500;
            margin-top: 6px;
        }
        .detail-back-link:hover { color: #1e3d2f; }

        /* Bagian Ulasan */
        .review-panel{padding:28px;border:1px solid #f6c9d5;border-radius:22px;background:linear-gradient(135deg,#fff7f8,#fff 75%);box-shadow:0 8px 24px rgba(112,45,68,.07)}
        .review-heading{font-size:clamp(1.25rem,2.4vw,1.8rem);font-weight:700;color:#392b35}.review-heading i{color:#e94f7b;margin-right:8px}
        .review-score{font-weight:700;font-size:1.45rem;color:#3d303a}.review-score i,.review-stars{color:#ffb938}.review-score small{font-size:.8rem}
        .review-outline-btn{border:1px solid #ed5b82;border-radius:24px;color:#e94f7b;font-weight:600}.review-outline-btn:hover,.review-submit-btn:hover{background:#d94370;color:white}
        .review-card{padding:18px;border-radius:18px;background:#fff;box-shadow:0 3px 14px rgba(50,30,40,.06);color:#40343c;font-size:.9rem}.review-card p{line-height:1.65;margin-top:10px;overflow-wrap:anywhere}
        .review-photo{width:100%;height:160px;object-fit:cover;border-radius:12px}.review-summary-card{display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:220px;padding:18px;border-radius:18px;background:linear-gradient(145deg,#ffeaf0,#fff4f6);text-align:center}.review-summary-score{font-size:3.8rem;line-height:1.1;font-weight:700;color:#1e3d2f}.review-summary-stars{font-size:1.35rem;letter-spacing:2px}.review-stars{color:#ffb938;font-size:1rem;margin-top:5px}.review-empty{padding:28px;text-align:center;background:#fff;border-radius:16px;color:#766a72}

        @media(max-width:991.98px){
            .detail-sticky-col{position:static}
        }
        @media(max-width:575.98px){
            .detail-custom-banner{flex-direction:column;align-items:stretch}
            .detail-custom-btn{width:100%;text-align:center}
            .detail-perks-grid{grid-template-columns:1fr}
            .review-panel{padding:18px}.review-card{gap:11px}.review-photo{height:170px}.review-outline-btn{font-size:.8rem}
        }
    </style>
@endsection
