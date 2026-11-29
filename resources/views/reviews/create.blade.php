@extends('layouts.app')

@section('title', 'Beri Ulasan - ' . $product->name)

@section('content')
<div class="container py-4 py-lg-5">
    <a href="{{ route('pesanan.show', $order->id) }}" class="review-back text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke pesanan
    </a>

    <div class="review-form-card mt-3">
        <div class="review-product mb-4">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
            @else
                <div class="review-placeholder"><i class="bi bi-flower2"></i></div>
            @endif
            <div>
                <span class="text-muted small">Pesanan {{ $order->invoice_number }}</span>
                <h1 class="h4 fw-bold mb-1">{{ $product->name }}</h1>
                <span class="text-muted">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
            </div>
        </div>

        <h2 class="h5 fw-bold mb-3">Bagikan pengalaman Anda</h2>
        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('reviews.store', ['order' => $order->id, 'product' => $product->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="rating" class="form-label fw-semibold">Rating bintang</label>
                <div class="rating-stars" role="radiogroup" aria-label="Pilih rating bintang">
                    @for($star = 5; $star >= 1; $star--)
                        <input type="radio" id="rating-{{ $star }}" name="rating" value="{{ $star }}" @checked(old('rating') == $star) required>
                        <label for="rating-{{ $star }}" title="{{ $star }} bintang" aria-label="{{ $star }} bintang">★</label>
                    @endfor
                </div>
                <div class="form-text">Klik bintang untuk memberi rating 1 sampai 5.</div>
            </div>
            <div class="mb-3">
                <label for="comment" class="form-label fw-semibold">Komentar</label>
                <textarea class="form-control" name="comment" id="comment" rows="5" maxlength="2000" required placeholder="Ceritakan pengalaman Anda membeli buket ini...">{{ old('comment') }}</textarea>
            </div>
            <div class="mb-4">
                <label for="image" class="form-label fw-semibold">Foto hasil buket <span class="text-muted fw-normal">(opsional)</span></label>
                <input class="form-control" type="file" name="image" id="image" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                <div class="form-text">Format JPG, JPEG, atau PNG. Maksimal 5 MB.</div>
            </div>
            <button class="btn review-submit-btn" type="submit"><i class="bi bi-send me-1"></i> Kirim Ulasan</button>
        </form>
    </div>
</div>

<style>
    .review-back{color:#e94f7b;font-weight:600}.review-form-card{max-width:850px;margin:auto;padding:clamp(20px,4vw,38px);background:#fff;border:1px solid #f5d6df;border-radius:22px;box-shadow:0 8px 26px rgba(50,30,40,.08)}
    .review-product{display:flex;align-items:center;gap:18px;padding:16px;border-radius:16px;background:#fff7f8}.review-product img,.review-placeholder{width:100px;height:100px;object-fit:cover;border-radius:13px;flex:none}.review-placeholder{display:grid;place-items:center;color:#e94f7b;background:#fce6ed;font-size:2.8rem}
    .rating-stars{display:flex;flex-direction:row-reverse;justify-content:flex-end;gap:5px;width:max-content;margin:5px 0}.rating-stars input{position:absolute;opacity:0;width:1px;height:1px}.rating-stars label{font-size:2.6rem;line-height:1;color:#d8d3d5;cursor:pointer;transition:color .15s,transform .15s}.rating-stars input:checked~label,.rating-stars label:hover,.rating-stars label:hover~label{color:#ffc107}.rating-stars label:hover{transform:scale(1.08)}.rating-stars input:focus-visible+label{outline:2px solid #e94f7b;outline-offset:3px;border-radius:4px}
    .review-submit-btn{background:#e94f7b;color:#fff;border:0;border-radius:24px;padding:11px 24px;font-weight:600}.review-submit-btn:hover{background:#d94370;color:#fff}
    @media(max-width:575.98px){.review-product img,.review-placeholder{width:78px;height:78px}.review-product{gap:12px;padding:12px}}
</style>
@endsection
