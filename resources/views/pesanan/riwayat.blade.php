@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<div class="orders-page">
    <div class="container py-4 py-lg-5">
        <header class="orders-hero mb-4 mb-lg-5">
            <div class="orders-title-wrap">
                <div class="orders-title-icon"><i class="bi bi-receipt-cutoff"></i></div>
                <div>
                    <h1>Pesanan Saya</h1>
                    <p>Lihat dan kelola pesanan Anda di sini <i class="bi bi-heart"></i></p>
                </div>
            </div>

        </header>

        @if($orders->isNotEmpty())
            <section class="orders-card">
                <div class="table-responsive">
                    <table class="table orders-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th><i class="bi bi-file-earmark-text"></i> No Invoice</th>
                                <th><i class="bi bi-calendar3"></i> Tanggal</th>
                                <th><i class="bi bi-tag"></i> Status Pesanan</th>
                                <th><i class="bi bi-coin"></i> Total</th>
                                <th class="text-center"><i class="bi bi-gear"></i> Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td class="invoice-cell">{{ $order->invoice_number }}</td>
                                    <td class="date-cell"><i class="bi bi-calendar3 me-2 d-lg-none"></i>{{ $order->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        @php
                                            $statusClass = match ($order->order_status) {
                                                'Selesai' => 'status-done',
                                                'Dikirim' => 'status-shipping',
                                                'Diproses' => 'status-processing',
                                                default => 'status-waiting',
                                            };
                                            $statusIcon = match ($order->order_status) {
                                                'Selesai' => 'bi-check-circle-fill',
                                                'Dikirim' => 'bi-truck',
                                                'Diproses' => 'bi-gear-wide-connected',
                                                default => 'bi-clock-fill',
                                            };
                                        @endphp
                                        <span class="order-status {{ $statusClass }}">
                                            <i class="bi {{ $statusIcon }}"></i>
                                            {{ $order->order_status ?? 'Menunggu' }}
                                        </span>
                                        <small class="payment-status">Pembayaran: {{ $order->status }}</small>
                                    </td>
                                    <td class="total-cell">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td>
                                        <div class="order-actions">
                                            @if(in_array($order->status, ['Belum Dibayar', 'menunggu'], true))
                                                <a href="{{ route('pembayaran.show', $order->id) }}" class="btn-order btn-pay">
                                                    <i class="bi bi-credit-card-fill"></i> Bayar
                                                </a>
                                            @endif

                                            @if($order->order_status === 'Selesai')
                                                @foreach($order->items->unique('product_id') as $item)
                                                    @if($item->product_id)
                                                        @php $review = $order->reviews->firstWhere('product_id', $item->product_id); @endphp
                                                        @if($review)
                                                            <a href="{{ route('reviews.index', $item->product_id) }}" class="btn-order btn-reviewed" title="{{ $item->product_name }}">
                                                                <i class="bi bi-check-lg"></i> Sudah Diulas
                                                            </a>
                                                        @else
                                                            <a href="{{ route('reviews.create', ['order' => $order->id, 'product' => $item->product_id]) }}" class="btn-order btn-review" title="{{ $item->product_name }}">
                                                                <i class="bi bi-star-fill"></i> Beri Ulasan
                                                            </a>
                                                        @endif
                                                    @endif
                                                @endforeach
                                            @endif

                                            <a href="{{ route('pesanan.show', $order->id) }}" class="btn-order btn-detail">
                                                Detail <i class="bi bi-arrow-right"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <footer class="orders-card-footer">
                    <span><i class="bi bi-info-circle-fill"></i> Menampilkan {{ $orders->firstItem() }}–{{ $orders->lastItem() }} dari {{ $orders->total() }} pesanan</span>
                    @if($orders->hasPages())
                        <div class="orders-pagination">{{ $orders->onEachSide(1)->links('pagination::bootstrap-5') }}</div>
                    @endif
                </footer>
            </section>
        @else
            <section class="orders-empty">
                <div class="orders-empty-icon"><i class="bi bi-bag-heart"></i></div>
                <h2>Belum ada pesanan</h2>
                <p>Pesanan Anda akan tampil di halaman ini.</p>
                <a href="{{ route('home') }}" class="btn-order btn-pay">Mulai Belanja <i class="bi bi-arrow-right"></i></a>
            </section>
        @endif
    </div>

    <div class="orders-flower-edge" aria-hidden="true"><i class="bi bi-flower1"></i><i class="bi bi-flower2"></i></div>
</div>

<style>
    .orders-page{position:relative;overflow:hidden;min-height:68vh;background:linear-gradient(180deg,#fff9f6 0%,#fff 70%,#fff2f5 100%);color:#172638}
    .orders-page>.container{position:relative;z-index:1}
    .orders-hero{position:relative;display:flex;align-items:center;justify-content:space-between;min-height:145px;padding:12px 22px 12px 6px}
    .orders-hero::after{position:absolute;z-index:-1;content:"";top:-30px;right:-32px;width:340px;height:210px;background:linear-gradient(90deg,#fff9f6 0%,rgba(255,249,246,.25) 45%,rgba(255,249,246,.04) 100%),url("{{ asset('images/hero-buket.png') }}") center 38%/cover no-repeat;opacity:.65;mask-image:linear-gradient(90deg,transparent 0%,#000 42%)}
    .orders-title-wrap{display:flex;align-items:center;gap:24px}.orders-title-icon{display:grid;place-items:center;width:104px;height:104px;border-radius:50%;background:linear-gradient(145deg,#f77d9b,#ed4f79);color:#fff;font-size:3rem;box-shadow:0 10px 22px #ec658444}
    .orders-hero h1{margin:0;color:#1e3d2f;font-family:'Playfair Display',serif;font-size:clamp(2rem,4vw,3rem);font-weight:700}.orders-hero p{margin:4px 0 0;color:#637082;font-size:1.12rem}.orders-hero p i,.orders-thanks i{color:#e94f7b}
    .orders-thanks{max-width:370px;margin-right:140px;color:#1e3d2f;font-family:'Playfair Display',serif;font-size:1.55rem;font-style:italic;text-align:center;transform:rotate(-2deg)}
    .orders-card{overflow:hidden;border:1px solid #f3dce2;border-radius:20px;background:#fff;box-shadow:0 12px 30px rgba(44,36,42,.11)}
    .orders-table{min-width:860px}.orders-table thead th{padding:18px 20px;border:0;background:linear-gradient(90deg,#ffe3e9,#fff0f3);color:#242331;font-size:1rem;font-weight:700;white-space:nowrap}.orders-table thead th i{margin-right:7px;color:#e94f7b}
    .orders-table tbody td{padding:17px 20px;border-color:#edf0f2}.orders-table tbody tr:last-child td{border-bottom:0}.invoice-cell{font-weight:700;color:#202338;white-space:nowrap}.date-cell{white-space:nowrap}.total-cell{font-weight:600;white-space:nowrap}
    .order-status{display:inline-flex;align-items:center;gap:7px;padding:5px 11px;border-radius:20px;font-size:.86rem;font-weight:700;white-space:nowrap}.status-done{background:#d9f3df;color:#116333}.status-shipping{background:#d9efff;color:#0755a2}.status-processing{background:#e4e5ff;color:#4446a5}.status-waiting{background:#fff0c8;color:#845000}.payment-status{display:block;margin-top:4px;color:#667085;font-size:.84rem;white-space:nowrap}
    .order-actions{display:flex;align-items:center;justify-content:flex-end;gap:8px;flex-wrap:wrap}.btn-order{display:inline-flex;align-items:center;justify-content:center;gap:7px;min-height:42px;padding:8px 16px;border:1px solid transparent;border-radius:14px;font-weight:600;text-decoration:none;white-space:nowrap;transition:all .18s ease}
    .btn-pay{background:#28795d;color:#fff;box-shadow:0 4px 9px #28795d2b}.btn-pay:hover{background:#1e624b;color:#fff;transform:translateY(-1px)}.btn-detail{border-color:#78b69b;background:#fff;color:#28795d}.btn-detail:hover{border-color:#28795d;background:#f1faf5;color:#1e624b}
    .btn-review{border-color:#ff9caf;background:#fff0f3;color:#bd2345}.btn-review:hover{background:#ffe2e9;color:#9f1a39}.btn-reviewed{background:#e2f6e6;color:#247442}.btn-reviewed:hover{background:#d3efd9;color:#185d32}
    .orders-card-footer{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:12px 20px;border-top:1px solid #edf0f2;color:#667085;font-size:.88rem}.orders-card-footer>span{white-space:nowrap}.orders-card-footer>span i{margin-right:6px;color:#e94f7b}.orders-pagination nav{margin:0}.orders-pagination nav>div:last-child{margin:0}.orders-pagination nav>div:last-child>div:first-child{display:none}.orders-pagination .pagination{gap:6px;margin:0}.orders-pagination .page-link{min-width:38px;height:38px;display:grid;place-items:center;border:1px solid #f0e5e8;border-radius:50%!important;color:#334155;box-shadow:0 2px 7px #0000000d}.orders-pagination .page-item.active .page-link{border-color:#f05b7e;background:#f05b7e;color:#fff}.orders-pagination .page-item.disabled .page-link{color:#a8a8a8}
    .orders-empty{padding:60px 24px;border:1px solid #f3dce2;border-radius:20px;background:#fff;text-align:center;box-shadow:0 12px 30px #2c242a12}.orders-empty-icon{color:#e94f7b;font-size:3.5rem}.orders-empty h2{color:#1e3d2f;font-weight:700}.orders-empty p{color:#667085}
    .orders-flower-edge{position:absolute;right:0;bottom:0;left:0;height:64px;display:flex;align-items:flex-end;justify-content:space-between;padding:0 25px;color:#f17c9b;font-size:2.4rem;opacity:.65;pointer-events:none}.orders-flower-edge::before{position:absolute;inset:22px 0 0;z-index:-1;content:"";background:linear-gradient(175deg,transparent 20%,#ffdce5 21%,#ffcfdd 100%);clip-path:polygon(0 45%,10% 15%,22% 45%,37% 18%,52% 44%,68% 8%,82% 40%,93% 18%,100% 42%,100% 100%,0 100%)}
    @media(max-width:991.98px){.orders-thanks{margin-right:100px;font-size:1.2rem}.orders-hero::after{width:260px;height:175px}.orders-table tbody td{padding:14px}}
    @media(max-width:767.98px){.orders-hero{min-height:125px;padding:8px 0}.orders-title-wrap{gap:14px}.orders-title-icon{width:72px;height:72px;font-size:2.2rem}.orders-hero p{font-size:.9rem}.orders-thanks{display:none}.orders-hero::after{right:-30px;width:170px;height:140px;opacity:.32}.orders-card-footer{align-items:flex-start;flex-direction:column}.order-actions{justify-content:flex-start}}
    @media(max-width:575.98px){.orders-page{min-height:75vh}.orders-hero h1{font-size:1.9rem}.orders-table{min-width:820px}.orders-table thead th{padding:14px;font-size:.9rem}.orders-card-footer{padding:14px}.orders-card-footer>span{font-size:.8rem}.orders-pagination{align-self:flex-end}}
</style>
@endsection
