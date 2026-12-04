
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2064%2064%22%3E%3Cdefs%3E%3ClinearGradient%20id%3D%22bg%22%20x1%3D%220%22%20y1%3D%220%22%20x2%3D%221%22%20y2%3D%221%22%3E%3Cstop%20stop-color%3D%22%231d563f%22%2F%3E%3Cstop%20offset%3D%221%22%20stop-color%3D%22%230d382b%22%2F%3E%3C%2FlinearGradient%3E%3ClinearGradient%20id%3D%22petal%22%20x1%3D%220%22%20y1%3D%220%22%20x2%3D%221%22%20y2%3D%221%22%3E%3Cstop%20stop-color%3D%22%23ff9cb5%22%2F%3E%3Cstop%20offset%3D%221%22%20stop-color%3D%22%23e74375%22%2F%3E%3C%2FlinearGradient%3E%3C%2Fdefs%3E%3Crect%20width%3D%2264%22%20height%3D%2264%22%20rx%3D%2217%22%20fill%3D%22url(%23bg)%22%2F%3E%3Ccircle%20cx%3D%2232%22%20cy%3D%2232%22%20r%3D%2226%22%20fill%3D%22none%22%20stroke%3D%22%23ffffff%22%20stroke-opacity%3D%22.18%22%20stroke-width%3D%221.2%22%2F%3E%3Cg%20fill%3D%22url(%23petal)%22%20stroke%3D%22%23ffe3e9%22%20stroke-width%3D%221.4%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22M32%2031C23%2027%2023%2017%2032%208c9%209%209%2019%200%2023Z%22%2F%3E%3Cpath%20d%3D%22M32%2031C23%2027%2023%2017%2032%208c9%209%209%2019%200%2023Z%22%20transform%3D%22rotate(45%2032%2032)%22%2F%3E%3Cpath%20d%3D%22M32%2031C23%2027%2023%2017%2032%208c9%209%209%2019%200%2023Z%22%20transform%3D%22rotate(90%2032%2032)%22%2F%3E%3Cpath%20d%3D%22M32%2031C23%2027%2023%2017%2032%208c9%209%209%2019%200%2023Z%22%20transform%3D%22rotate(135%2032%2032)%22%2F%3E%3Cpath%20d%3D%22M32%2031C23%2027%2023%2017%2032%208c9%209%209%2019%200%2023Z%22%20transform%3D%22rotate(180%2032%2032)%22%2F%3E%3Cpath%20d%3D%22M32%2031C23%2027%2023%2017%2032%208c9%209%209%2019%200%2023Z%22%20transform%3D%22rotate(225%2032%2032)%22%2F%3E%3Cpath%20d%3D%22M32%2031C23%2027%2023%2017%2032%208c9%209%209%2019%200%2023Z%22%20transform%3D%22rotate(270%2032%2032)%22%2F%3E%3Cpath%20d%3D%22M32%2031C23%2027%2023%2017%2032%208c9%209%209%2019%200%2023Z%22%20transform%3D%22rotate(315%2032%2032)%22%2F%3E%3C%2Fg%3E%3Ccircle%20cx%3D%2232%22%20cy%3D%2232%22%20r%3D%227%22%20fill%3D%22%23fff0c5%22%20stroke%3D%22%23fff%22%20stroke-width%3D%221.6%22%2F%3E%3Ccircle%20cx%3D%2232%22%20cy%3D%2232%22%20r%3D%222.4%22%20fill%3D%22%23df9b3f%22%2F%3E%3C%2Fsvg%3E">

    <title>@yield('title', 'Buket House')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #fff9f5;
            color: #1e3d2f;
            margin: 0;
        }

        a, button, input, select, textarea { transition: .2s ease; }
        .card { border-radius: 16px; }
        .form-control, .form-select { border-radius: 10px; }
        .form-control:focus, .form-select:focus { border-color: #8db49d; box-shadow: 0 0 0 .2rem rgba(49, 93, 73, .12); }

        /* =========================
           NAVBAR BUKET HOUSE
        ========================= */

        .navbar-custom {
            background: #1e3d2f;
            padding: 10px 0;
            min-height: 62px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.10);
        }

        .navbar-custom .container {
            display: flex;
            align-items: center;
        }

        /* Logo */
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 700;
            color: #fff !important;
            display: flex;
            align-items: center;
            gap: 7px;
            margin-right: auto;
            padding: 0;
            white-space: nowrap;
        }

        .navbar-brand i {
            color: #ef8987;
            font-size: 23px;
        }

        /* Menu navigasi */
        .navbar-nav {
            align-items: center;
            gap: 5px;
        }

        .navbar-custom .nav-link {
            color: #fff !important;
            font-size: 13px;
            font-weight: 500;
            padding: 8px 10px !important;
            margin: 0;
            white-space: nowrap;
            transition: 0.2s;
        }

        .navbar-custom .nav-link:hover {
            color: #ef8987 !important;
        }

        .navbar-custom .nav-link.active { color: #f49aad !important; }

        .navbar-custom .nav-link i {
            font-size: 14px;
            margin-right: 3px;
        }

        .navbar-search { width: min(230px, 22vw); margin: 0 18px; }
        .navbar-search .input-group { overflow: hidden; border: 1px solid rgba(255,255,255,.75); border-radius: 30px; }
        .navbar-search .form-control { min-width: 0; border: 0; border-radius: 30px 0 0 30px; background: transparent; color: #fff; font-size: 12px; padding: 8px 13px; }
        .navbar-search .form-control::placeholder { color: rgba(255,255,255,.76); }
        .navbar-search .form-control:focus { box-shadow: none; }
        .navbar-search .btn { border: 0; border-radius: 0 30px 30px 0; color: #fff; padding: 0 12px; }
        .navbar-search .btn:hover { color: #ef8987; }

        /* Bagian kanan navbar */
        .navbar-actions {
            display: flex;
            align-items: center;
            gap: 17px;
            margin-left: 15px;
        }

        /* Link keranjang dan pesanan */
        .navbar-icon {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #fff;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            white-space: nowrap;
            transition: 0.2s;
        }

        .navbar-icon i {
            font-size: 16px;
        }

        .navbar-icon:hover {
            color: #ef8987;
        }

        /* Badge jumlah */
        .navbar-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 17px;
            height: 17px;
            padding: 0 4px;
            border-radius: 50px;
            background: #ef5350;
            color: white;
            font-size: 10px;
            font-weight: 600;
            line-height: 1;
        }

        /* Tombol akun */
        .account-button {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 6px 11px;
            background: transparent;
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.65);
            border-radius: 7px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            font-weight: 500;
            white-space: nowrap;
        }

        .account-button:hover,
        .account-button:focus {
            color: #ef8987;
            border-color: #ef8987;
        }

        .account-button i {
            font-size: 14px;
        }

        /* Dropdown akun */
        .account-menu {
            width: 220px;
            border: none;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            padding: 9px;
            margin-top: 10px !important;
        }

        .account-info {
            padding: 10px;
            border-bottom: 1px solid #eee;
            margin-bottom: 5px;
        }

        .account-info strong {
            color: #1e3d2f;
            font-size: 13px;
        }

        .account-info small {
            font-size: 11px;
        }

        .account-menu .dropdown-item {
            font-size: 13px;
            padding: 9px 10px;
            border-radius: 6px;
        }

        /* Tombol masuk */
        .btn-masuk {
            background: #fce5e2;
            color: #1e3d2f;
            border-radius: 7px;
            padding: 7px 13px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .btn-masuk:hover {
            background: #ef8987;
            color: white;
        }

        /* Tombol menu HP */
        .navbar-toggler {
            border: 1px solid rgba(255, 255, 255, 0.5);
            padding: 5px 9px;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        .navbar-toggler-icon {
            width: 21px;
            height: 21px;
        }

        /* =========================
           FOOTER
        ========================= */

        footer {
            background: #1e3d2f;
            color: white;
            padding: 28px 0 18px;
            margin-top: 42px;
        }

        footer p {
            color: #ddd;
            font-size: 12px;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 991px) {

            .navbar-custom {
                padding: 10px 0;
            }

            .navbar-custom .container {
                flex-wrap: wrap;
            }

            .navbar-collapse {
                width: 100%;
                padding-top: 12px;
            }

            .navbar-nav {
                align-items: flex-start;
                gap: 0;
            }

            .navbar-custom .nav-link {
                padding: 9px 0 !important;
            }

            .navbar-actions {
                margin-left: 0;
                padding: 12px 0 5px;
                gap: 20px;
                flex-wrap: wrap;
            }

            .navbar-search { width: 100%; max-width: 420px; margin: 10px 0 0; }
        }

        @media (max-width: 400px) {

            .navbar-brand {
                font-size: 19px;
            }

            .navbar-actions {
                gap: 14px;
            }

            .navbar-icon {
                font-size: 12px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">

            <!-- LOGO -->
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-flower1"></i>
                <span>Buket House</span>
            </a>

            <!-- TOMBOL RESPONSIVE -->
            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarNav"
                    aria-controls="navbarNav"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>

            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <!-- MENU UTAMA -->
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                            <i class="bi bi-house-door"></i>
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('home') }}#katalog" class="nav-link {{ request()->routeIs('products.detail', 'reviews.*') ? 'active' : '' }}">
                            <i class="bi bi-bag"></i>
                            Produk
                        </a>
                    </li>

                </ul>

                <form action="{{ route('home') }}" method="GET" class="navbar-search">
                    <div class="input-group">
                        <input type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari buket..." aria-label="Cari buket">
                        <button type="submit" class="btn" aria-label="Cari"><i class="bi bi-search"></i></button>
                    </div>
                </form>

                <!-- MENU KANAN -->
                <div class="navbar-actions">

                    @auth

                        @php
                            // Menghitung jumlah produk di keranjang
                            $jumlahKeranjang = \App\Models\Cart::where('user_id', auth()->id())
                                ->sum('quantity');

                            // Jumlah pesanan yang belum selesai dikerjakan.
                            $jumlahPesanan = \App\Models\Order::where('user_id', auth()->id())
                                ->where(function ($query) {
                                    $query->whereNull('order_status')
                                          ->orWhereNotIn('order_status', ['Selesai', 'Dibatalkan']);
                                })
                                ->count();
                        @endphp

                        <!-- KERANJANG -->
                        <a href="{{ route('cart.index') }}" class="navbar-icon">

                            <i class="bi bi-cart3"></i>

                            <span>Keranjang</span>

                            @if($jumlahKeranjang > 0)
                                <span class="navbar-badge">
                                    {{ $jumlahKeranjang > 99 ? '99+' : $jumlahKeranjang }}
                                </span>
                            @endif

                        </a>

                        <!-- PESANAN SAYA -->
                        <a href="{{ route('pesanan.index') }}" class="navbar-icon">

                            <i class="bi bi-clipboard-check"></i>

                            <span>Pesanan Saya</span>

                            @if($jumlahPesanan > 0)
                                <span class="navbar-badge">
                                    {{ $jumlahPesanan > 99 ? '99+' : $jumlahPesanan }}
                                </span>
                            @endif

                        </a>

                        <!-- DROPDOWN AKUN -->
                        <div class="dropdown">

                            <button class="account-button dropdown-toggle"
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">

                                <i class="bi bi-person-fill"></i>

                                <span>{{ auth()->user()->name }}</span>

                            </button>

                            <div class="dropdown-menu dropdown-menu-end account-menu">

                                <div class="account-info">

                                    <strong>
                                        {{ auth()->user()->name }}
                                    </strong>

                                    <small class="d-block text-muted">
                                        {{ auth()->user()->email }}
                                    </small>

                                </div>

                                <a href="{{ route('profile.index') }}" class="dropdown-item">
                                    <i class="bi bi-person me-2"></i> Akun Saya
                                </a>

                                <form action="{{ route('logout') }}" method="POST">

                                    @csrf

                                    <button type="submit" class="dropdown-item text-danger">

                                        <i class="bi bi-box-arrow-right me-2"></i>
                                        Keluar

                                    </button>

                                </form>

                            </div>

                        </div>

                    @else

                        <!-- JIKA BELUM LOGIN -->
                        <a href="{{ route('login') }}" class="btn-masuk">

                            <i class="bi bi-person"></i>
                            Masuk

                        </a>

                    @endauth

                </div>

            </div>

        </div>
    </nav>

    <!-- ISI HALAMAN -->
    <main>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer>

        <div class="container">

            <div class="row">

                <div class="col-md-6">

                    <h4 style="font-family:'Playfair Display'">

                        <i class="bi bi-flower1" style="color:#ef8987"></i>

                        Buket House

                    </h4>

                    <p>
                        Rangkaian buket penuh makna untuk setiap momen istimewa Anda.
                    </p>

                </div>

                <div class="col-md-6 text-md-end">

                    <p>
                        &copy; {{ date('Y') }} Buket House. Hak cipta dilindungi.
                    </p>

                </div>

            </div>

        </div>

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

</body>
</html>
