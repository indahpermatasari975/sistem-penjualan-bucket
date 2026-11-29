@extends(($adminMode ?? false) ? 'layouts.admin' : 'layouts.app')

@section('title', ($adminMode ?? false) ? 'Ulasan Pelanggan' : 'Ulasan ' . $product->name)

@section('content')
@if($adminMode ?? false)
<div class="page-header admin-reviews-header">
    <div>
        <h1 class="page-title"><i class="bi bi-star-half"></i> Ulasan Pelanggan</h1>
        <p class="page-subtitle">Lihat rating, komentar, foto, dan produk yang diulas pelanggan.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-4"><div class="admin-review-stat"><span>Total Ulasan</span><strong>{{ $reviewCount }}</strong></div></div>
    <div class="col-sm-4"><div class="admin-review-stat"><span>Rata-rata Rating</span><strong><i class="bi bi-star-fill"></i> {{ number_format($averageRating, 1) }} / 5</strong></div></div>
    <div class="col-sm-4"><div class="admin-review-stat"><span>Dengan Foto</span><strong>{{ $photoReviewCount }}</strong></div></div>
</div>

<form action="{{ route('admin.reviews.index') }}" method="GET" class="card mb-3">
    <div class="card-body">
        <div class="row g-3 align-items-end">
            <div class="col-md-7">
                <label for="reviewSearch" class="form-label fw-semibold">Cari ulasan</label>
                <input id="reviewSearch" name="search" value="{{ request('search') }}" class="form-control" placeholder="Nama pelanggan, produk, atau isi ulasan">
            </div>
            <div class="col-md-3">
                <label for="reviewRating" class="form-label fw-semibold">Rating</label>
                <select id="reviewRating" name="rating" class="form-select">
                    <option value="">Semua rating</option>
                    @for($star = 5; $star >= 1; $star--)
                        <option value="{{ $star }}" {{ request('rating') == $star ? 'selected' : '' }}>{{ $star }} bintang ({{ $ratingCounts[$star] ?? 0 }})</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn-primary-custom flex-grow-1" type="submit"><i class="bi bi-funnel"></i> Filter</button>
                @if(request()->hasAny(['search', 'rating']))<a href="{{ route('admin.reviews.index') }}" class="btn btn-outline-secondary">Reset</a>@endif
            </div>
        </div>
    </div>
</form>

<div class="card admin-review-card">
    <div class="card-header d-flex justify-content-between align-items-center gap-2 flex-wrap">
        <strong><i class="bi bi-chat-square-heart me-2"></i>Daftar Ulasan</strong>
        <span class="category-pill">{{ $reviews->total() }} ulasan</span>
    </div>
    <div class="table-responsive">
        <table class="table admin-review-table mb-0">
            <thead><tr><th>Pelanggan</th><th>Produk</th><th>Rating</th><th>Ulasan</th><th>Foto</th><th>Pesanan</th><th>Tanggal</th></tr></thead>
            <tbody>
                @forelse($reviews as $review)
                    <tr>
                        <td class="fw-semibold">{{ $review->user?->name ?? 'Pelanggan' }}</td>
                        <td>{{ $review->product?->name ?? 'Produk dihapus' }}</td>
                        <td class="admin-review-stars" aria-label="{{ $review->rating }} dari 5">
                            @for($star = 1; $star <= 5; $star++)<i class="bi {{ $star <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>@endfor
                        </td>
                        <td class="admin-review-comment">{{ $review->comment }}</td>
                        <td>
                            @if($review->image)
                                <a href="{{ asset('storage/' . $review->image) }}" title="Lihat foto ulasan" onclick="bukaFotoUlasan(event, this.href)">
                                    <img src="{{ asset('storage/' . $review->image) }}" alt="Foto ulasan dari {{ $review->user?->name ?? 'pelanggan' }}" class="admin-review-photo">
                                </a>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td class="text-nowrap">{{ $review->order?->invoice_number ?? '—' }}</td>
                        <td class="text-nowrap">{{ $review->created_at?->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="empty-state"><i class="bi bi-chat-square-text"></i><h4>Belum ada ulasan</h4><p class="mb-0">Ulasan pelanggan akan tampil di sini setelah dikirim.</p></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($reviews->hasPages())<div class="card-body">{{ $reviews->links('pagination::bootstrap-5') }}</div>@endif
</div>

<style>
    .admin-reviews-header .page-title i{color:#e9897d}.admin-review-stat{height:100%;padding:17px 19px;border:1px solid #e8e2d8;border-radius:14px;background:#fff;box-shadow:0 3px 12px #2d55440a}.admin-review-stat span{display:block;color:#788078;font-size:.83rem}.admin-review-stat strong{display:block;margin-top:5px;color:#1e3d2f;font-size:1.45rem}.admin-review-stat strong i,.admin-review-stars{color:#ffb938}.admin-review-card{overflow:hidden}.admin-review-card .card-header{background:#fff;border-bottom:1px solid #eee8df;color:#1e3d2f}.admin-review-table{min-width:960px}.admin-review-table thead th{background:linear-gradient(90deg,#ffe8ed,#fff1f4);color:#263c32;font-size:.76rem;text-transform:none}.admin-review-table tbody td{vertical-align:middle}.admin-review-comment{min-width:260px;max-width:420px;white-space:normal;overflow-wrap:anywhere}.admin-review-stars{white-space:nowrap}.admin-review-photo{width:54px;height:54px;object-fit:cover;border-radius:10px;border:1px solid #f1dce1}
</style>
@else
<div class="container py-4 py-lg-5">
    <a href="{{ route('products.detail', $product->id) }}" class="text-decoration-none review-back"><i class="bi bi-arrow-left me-1"></i> Kembali ke detail produk</a>

    <div class="review-product mt-3 mb-4">
        @if ($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
        @else
            <div class="review-placeholder"><i class="bi bi-flower2"></i></div>
        @endif
        <div class="flex-grow-1">
            <span class="badge rounded-pill text-bg-light mb-2">{{ $product->category->name ?? 'Buket House' }}</span>
            <h1 class="h3 fw-bold mb-2">{{ $product->name }}</h1>
            <div class="review-average"><i class="bi bi-star-fill"></i> {{ number_format($averageRating, 1) }} <small>/ 5 dari {{ $reviewCount }} ulasan</small></div>
        </div>
    </div>

    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="row g-4">
        <aside class="col-lg-3">
            <div class="rating-summary">
                <h2 class="h6 fw-bold mb-3">Ringkasan rating</h2>
                @for ($star = 5; $star >= 1; $star--)
                    @php $count = (int) ($ratingCounts[$star] ?? 0); $percent = $reviewCount ? ($count / $reviewCount) * 100 : 0; @endphp
                    <a href="{{ route('reviews.index', array_merge(['product' => $product->id], request()->except('page', 'rating'), ['rating' => $star])) }}" class="rating-row {{ request('rating') == $star ? 'active' : '' }}">
                        <span>{{ $star }} <i class="bi bi-star-fill"></i></span>
                        <span class="progress flex-grow-1"><span class="progress-bar" style="width: {{ $percent }}%"></span></span>
                        <small>{{ $count }}</small>
                    </a>
                @endfor
                @if (request()->filled('rating'))
                    <a href="{{ route('reviews.index', $product) }}" class="btn btn-sm btn-link px-0 mt-2">Hapus filter</a>
                @endif
            </div>
        </aside>
        <section class="col-lg-9">
            @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
            @if ($reviews->isEmpty())
                <div class="review-empty">Belum ada ulasan{{ request('rating') ? ' dengan rating ini' : '' }}.</div>
            @else
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold mb-0">Ulasan pelanggan</h2>
                    <span class="text-muted small">{{ $reviews->total() }} ulasan</span>
                </div>
                <div class="d-grid gap-3">
                    @foreach ($reviews as $review)
                        <article class="review-item">
                            @if ($review->image)
                                <a class="review-image-link" href="{{ asset('storage/' . $review->image) }}" aria-label="Lihat foto ulasan ukuran penuh" onclick="bukaFotoUlasan(event, this.href)">
                                    <img class="review-image" src="{{ asset('storage/' . $review->image) }}" alt="Foto buket dari {{ $review->user->name }}">
                                </a>
                            @endif
                            <div class="flex-grow-1">
                                <div class="d-flex flex-wrap justify-content-between gap-2">
                                    <strong>{{ $review->user->name }}</strong>
                                    <small class="text-muted">{{ $review->created_at->translatedFormat('d F Y') }}</small>
                                </div>
                                <div class="review-stars mt-1" aria-label="Rating {{ $review->rating }} dari 5">
                                    @for ($star = 1; $star <= 5; $star++)<i class="bi {{ $star <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>@endfor
                                </div>
                                <p class="mb-0 mt-2">{{ $review->comment }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="mt-4">{{ $reviews->links('pagination::bootstrap-5') }}</div>
            @endif
        </section>
    </div>
</div>

<style>
    .review-back{color:#e94f7b;font-weight:600}.review-product{display:flex;align-items:center;gap:20px;padding:22px;background:#fff;border:1px solid #f5d6df;border-radius:20px;box-shadow:0 5px 18px #4f29300b}
    .review-product>img,.review-placeholder{width:110px;height:110px;object-fit:cover;border-radius:15px}.review-placeholder{display:grid;place-items:center;background:#fff0f4;color:#e94f7b;font-size:3rem}
    .review-average{font-size:1.25rem;font-weight:700}.review-average i,.review-stars{color:#ffb938}.review-average small{font-size:.85rem;font-weight:400;color:#756a70}
    .rating-summary,.review-item,.review-empty{padding:20px;border:1px solid #f5d6df;border-radius:18px;background:#fff}.rating-row{display:flex;align-items:center;gap:9px;padding:6px 4px;color:#54474e;text-decoration:none;border-radius:7px}.rating-row:hover,.rating-row.active{background:#fff0f4}.rating-row>span:first-child{width:48px;white-space:nowrap}.rating-row i{color:#ffb938}.rating-row small{width:22px;text-align:right}.rating-row .progress{height:8px;background:#f5edf0}.rating-row .progress-bar{background:#ed6688}
    .review-item{display:flex;gap:18px;box-shadow:0 3px 12px #4f293008}.review-image-link{display:block;flex:none;border-radius:12px;cursor:zoom-in}.review-image{display:block;width:120px;height:150px;object-fit:cover;border-radius:12px;transition:transform .2s,box-shadow .2s}.review-image-link:hover .review-image{transform:scale(1.03);box-shadow:0 5px 15px #0002}.review-item p{line-height:1.7;color:#433840;overflow-wrap:anywhere}.review-empty{text-align:center;padding:36px;color:#766a72}
    @media(max-width:575.98px){.review-product{gap:13px;padding:16px}.review-product>img,.review-placeholder{width:80px;height:80px}.review-item{gap:12px;padding:15px}.review-image{width:82px;height:112px}}
</style>
@endif

<div id="reviewPhotoViewer" class="review-photo-viewer" hidden role="dialog" aria-modal="true" aria-label="Foto ulasan ukuran penuh">
    <div class="review-photo-toolbar">
        <button type="button" class="review-photo-back" onclick="tutupFotoUlasan()"><i class="bi bi-arrow-left"></i> Kembali ke Ulasan</button>
        <button type="button" class="review-photo-close" aria-label="Tutup foto" onclick="tutupFotoUlasan()"><i class="bi bi-x-lg"></i></button>
    </div>
    <img id="reviewPhotoViewerImage" src="" alt="Foto ulasan ukuran penuh">
</div>

<style>
    .review-photo-viewer[hidden]{display:none!important}.review-photo-viewer{position:fixed;inset:0;z-index:20000;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:18px;padding:20px;background:rgba(18,25,21,.94)}
    .review-photo-toolbar{position:absolute;top:18px;right:20px;left:20px;display:flex;align-items:center;justify-content:space-between}.review-photo-back,.review-photo-close{display:inline-flex;align-items:center;justify-content:center;gap:9px;min-height:44px;padding:9px 15px;border:1px solid #ffffff55;border-radius:12px;background:#ffffff18;color:#fff;font-weight:600}.review-photo-back:hover,.review-photo-close:hover{background:#ffffff30;color:#fff}.review-photo-close{width:44px;padding:0;font-size:18px}
    #reviewPhotoViewerImage{display:block;max-width:min(94vw,1200px);max-height:calc(100vh - 105px);object-fit:contain;border-radius:10px;box-shadow:0 15px 55px #0007}
    @media(max-width:575.98px){.review-photo-viewer{padding:12px}.review-photo-toolbar{top:12px;right:12px;left:12px}.review-photo-back{min-height:40px;padding:8px 12px;font-size:.88rem}.review-photo-close{width:40px;min-height:40px}#reviewPhotoViewerImage{max-width:96vw;max-height:calc(100vh - 85px)}}
</style>

@push('scripts')
<script>
    function bukaFotoUlasan(event, imageUrl) {
        event.preventDefault();
        const viewer = document.getElementById('reviewPhotoViewer');
        document.getElementById('reviewPhotoViewerImage').src = imageUrl;
        viewer.hidden = false;
        document.body.style.overflow = 'hidden';
    }

    function tutupFotoUlasan() {
        const viewer = document.getElementById('reviewPhotoViewer');
        viewer.hidden = true;
        document.getElementById('reviewPhotoViewerImage').src = '';
        document.body.style.overflow = '';
    }

    document.getElementById('reviewPhotoViewer')?.addEventListener('click', function (event) {
        if (event.target === this) tutupFotoUlasan();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !document.getElementById('reviewPhotoViewer')?.hidden) tutupFotoUlasan();
    });
</script>
@endpush
@endsection
