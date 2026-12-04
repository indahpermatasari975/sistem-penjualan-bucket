
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2064%2064%22%3E%3Cdefs%3E%3ClinearGradient%20id%3D%22bg%22%20x1%3D%220%22%20y1%3D%220%22%20x2%3D%221%22%20y2%3D%221%22%3E%3Cstop%20stop-color%3D%22%231d563f%22%2F%3E%3Cstop%20offset%3D%221%22%20stop-color%3D%22%230d382b%22%2F%3E%3C%2FlinearGradient%3E%3ClinearGradient%20id%3D%22petal%22%20x1%3D%220%22%20y1%3D%220%22%20x2%3D%221%22%20y2%3D%221%22%3E%3Cstop%20stop-color%3D%22%23ff9cb5%22%2F%3E%3Cstop%20offset%3D%221%22%20stop-color%3D%22%23e74375%22%2F%3E%3C%2FlinearGradient%3E%3C%2Fdefs%3E%3Crect%20width%3D%2264%22%20height%3D%2264%22%20rx%3D%2217%22%20fill%3D%22url(%23bg)%22%2F%3E%3Ccircle%20cx%3D%2232%22%20cy%3D%2232%22%20r%3D%2226%22%20fill%3D%22none%22%20stroke%3D%22%23ffffff%22%20stroke-opacity%3D%22.18%22%20stroke-width%3D%221.2%22%2F%3E%3Cg%20fill%3D%22url(%23petal)%22%20stroke%3D%22%23ffe3e9%22%20stroke-width%3D%221.4%22%20stroke-linejoin%3D%22round%22%3E%3Cpath%20d%3D%22M32%2031C23%2027%2023%2017%2032%208c9%209%209%2019%200%2023Z%22%2F%3E%3Cpath%20d%3D%22M32%2031C23%2027%2023%2017%2032%208c9%209%209%2019%200%2023Z%22%20transform%3D%22rotate(45%2032%2032)%22%2F%3E%3Cpath%20d%3D%22M32%2031C23%2027%2023%2017%2032%208c9%209%209%2019%200%2023Z%22%20transform%3D%22rotate(90%2032%2032)%22%2F%3E%3Cpath%20d%3D%22M32%2031C23%2027%2023%2017%2032%208c9%209%209%2019%200%2023Z%22%20transform%3D%22rotate(135%2032%2032)%22%2F%3E%3Cpath%20d%3D%22M32%2031C23%2027%2023%2017%2032%208c9%209%209%2019%200%2023Z%22%20transform%3D%22rotate(180%2032%2032)%22%2F%3E%3Cpath%20d%3D%22M32%2031C23%2027%2023%2017%2032%208c9%209%209%2019%200%2023Z%22%20transform%3D%22rotate(225%2032%2032)%22%2F%3E%3Cpath%20d%3D%22M32%2031C23%2027%2023%2017%2032%208c9%209%209%2019%200%2023Z%22%20transform%3D%22rotate(270%2032%2032)%22%2F%3E%3Cpath%20d%3D%22M32%2031C23%2027%2023%2017%2032%208c9%209%209%2019%200%2023Z%22%20transform%3D%22rotate(315%2032%2032)%22%2F%3E%3C%2Fg%3E%3Ccircle%20cx%3D%2232%22%20cy%3D%2232%22%20r%3D%227%22%20fill%3D%22%23fff0c5%22%20stroke%3D%22%23fff%22%20stroke-width%3D%221.6%22%2F%3E%3Ccircle%20cx%3D%2232%22%20cy%3D%2232%22%20r%3D%222.4%22%20fill%3D%22%23df9b3f%22%2F%3E%3C%2Fsvg%3E">

    <title>@yield('title', 'Admin') - Buket House</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #315d49;
            --primary-dark: #1e3d2f;
            --primary-light: #4a8069;
            --accent: #e9897d;
            --accent-soft: #f7d5e0;
            --cream: #faf6f0;
            --line: #e8e2d8;
            --muted: #788078;
            --ink: #263c32;
        }

        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--cream);
            color: var(--ink);
        }

        h1, h2, h3, h4, h5 {
            font-family: 'Playfair Display', serif;
            color: var(--primary-dark);
        }

        /* =========================
           NAVBAR ATAS
        ========================= */

        .top-nav {
            width: 100%;
            min-height: 64px;
            padding: 10px 28px;
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 3px 12px rgba(0,0,0,0.10);
        }

        .top-nav .brand {
            color: white;
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .top-nav .brand i {
            color: var(--accent);
            font-size: 25px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            font-size: 13px;
        }

        .badge-role {
            padding: 5px 13px;
            border-radius: 20px;
            background: linear-gradient(135deg, var(--accent), #d4849c);
            color: white;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .btn-logout {
            background: rgba(255,255,255,0.13);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 12px;
            transition: .3s;
        }

        .btn-logout:hover {
            background: var(--accent);
            color: white;
        }

        /* =========================
           LAYOUT UTAMA
        ========================= */

        .wrapper {
            display: flex;
            align-items: stretch;
            min-height: calc(100vh - 64px);
        }

        /* =========================
           SIDEBAR
        ========================= */

        .sidebar {
            width: 250px;
            min-width: 250px;
            background: linear-gradient(180deg, var(--primary-dark), var(--primary));
            padding: 22px 0;
            min-height: calc(100vh - 64px);
            position: sticky;
            top: 64px;
            height: calc(100vh - 64px);
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,.3) transparent;
        }

        .sidebar-brand {
            text-align: center;
            padding: 5px 20px 22px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
            margin-bottom: 15px;
        }

        .sidebar-brand i {
            font-size: 2.5rem;
            color: var(--accent);
            display: block;
            margin-bottom: 8px;
        }

        .sidebar-brand h5 {
            color: white;
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            margin: 0;
            letter-spacing: 1px;
        }

        .sidebar-brand small {
            color: rgba(255,255,255,0.55);
            font-size: 11px;
        }

        .sidebar-section {
            color: rgba(255,255,255,0.45);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.4px;
            padding: 18px 26px 8px;
            font-weight: 700;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li {
            margin: 4px 12px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 15px;
            color: rgba(255,255,255,0.76);
            text-decoration: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            transition: .25s;
        }

        .sidebar-menu a i {
            font-size: 18px;
            width: 22px;
            text-align: center;
        }

        .sidebar-menu a:hover {
            background: rgba(255,255,255,0.10);
            color: white;
            transform: translateX(3px);
        }

        .sidebar-menu a.active {
            background: linear-gradient(135deg, var(--accent), #d4849c);
            color: white;
            box-shadow: 0 5px 14px rgba(232,164,184,0.28);
        }

        .sidebar-menu a .coming-soon {
            margin-left: auto;
            font-size: 10px;
            background: rgba(255,255,255,0.15);
            padding: 4px 9px;
            border-radius: 20px;
        }

        .sidebar-menu a .badge-count {
            margin-left: auto;
            background: var(--accent);
            color: white;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        /* =========================
           AREA KONTEN
        ========================= */

        .content {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-title i {
            color: var(--accent);
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 14px;
            margin-top: 5px;
            margin-bottom: 0;
        }

        /* =========================
           CARD
        ========================= */

        .card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 13px;
            box-shadow: 0 3px 12px rgba(45,85,68,0.06);
            transition: .25s;
        }

        .card:hover {
            box-shadow: 0 7px 18px rgba(45,85,68,0.10);
        }

        .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--line);
            border-radius: 13px 13px 0 0 !important;
        }

        .card-body {
            padding: 20px;
        }

        /* =========================
           TOMBOL
        ========================= */

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: .3s;
            text-decoration: none;
        }

        .btn-primary-custom:hover {
            background: var(--primary-dark);
            color: white;
            transform: translateY(-2px);
        }

        .btn-accent {
            background: linear-gradient(135deg, var(--accent), #d4849c);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 9px;
            font-weight: 600;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: .3s;
        }

        .btn-accent:hover {
            color: white;
            transform: translateY(-2px);
        }

        /* =========================
           KARTU STATISTIK
        ========================= */

        .stat-card {
            padding: 18px 20px;
            border-radius: 12px;
            background: white;
            border: 1px solid var(--line);
            height: 100%;
        }

        .stat-card.total {
            border-left: 4px solid var(--primary);
        }

        .stat-card.income {
            border-left: 4px solid var(--primary-light);
        }

        .stat-card.low {
            border-left: 4px solid #efb184;
        }

        .stat-card.out {
            border-left: 4px solid var(--accent);
        }

        .stat-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--muted);
            font-weight: 700;
        }

        .stat-value {
            font-size: 27px;
            font-weight: 700;
            margin: 7px 0 2px;
            color: var(--primary-dark);
        }

        /* =========================
           FILTER
        ========================= */

        .filter-bar {
            background: white;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 18px 20px;
            margin-bottom: 22px;
        }

        .filter-bar label {
            font-size: 11px;
            color: var(--muted);
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 6px;
            display: block;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            border: 1px solid var(--line);
            padding: 10px 13px;
            font-size: 13px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(74,128,105,0.12);
        }

        /* =========================
           TABEL
        ========================= */

        .table-responsive {
            border-radius: 12px;
        }

        .table {
            margin-bottom: 0;
            vertical-align: middle;
            min-width: 850px;
        }

        .table thead th {
            background: #f0f4ef;
            color: var(--primary-dark);
            padding: 15px 13px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .4px;
            font-weight: 700;
            white-space: nowrap;
            border-bottom: 1px solid var(--line);
        }

        .table tbody td {
            padding: 16px 13px;
            font-size: 13px;
            color: var(--ink);
            border-color: #f1ede7;
        }

        .table tbody tr:hover {
            background: #fcfaf7;
        }

        .table tbody td small {
            font-size: 11px;
        }

        /* =========================
           PRODUK
        ========================= */

        .bucket-card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 12px;
            overflow: hidden;
            transition: .3s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .bucket-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(45,85,68,0.12);
        }

        .bucket-img {
            width: 100%;
            height: auto;
            display: block;
            object-fit: contain;
            object-position: center;
            background: linear-gradient(145deg, #fffaf7, #fff1f4);
        }

        .bucket-placeholder {
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--accent-soft);
            color: var(--accent);
            font-size: 45px;
        }

        .stock-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .stock-badge.high {
            background: #d1e7dd;
            color: #0a3622;
        }

        .stock-badge.low {
            background: #fff3cd;
            color: #664d03;
        }

        .stock-badge.out {
            background: #f8d7da;
            color: #58151c;
        }

        .category-pill {
            background: #eaf0e7;
            color: var(--primary);
            font-weight: 600;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 11px;
            display: inline-block;
        }

        .product-actions {
            padding: 10px 12px;
            border-top: 1px solid var(--line);
            display: flex;
            gap: 6px;
            margin-top: auto;
        }

        /* =========================
           NOTIFIKASI
        ========================= */

        .toast-container-custom {
            position: fixed;
            top: 85px;
            right: 22px;
            z-index: 9999;
        }

        .toast-custom {
            min-width: 300px;
            max-width: 380px;
            padding: 15px 18px;
            background: white;
            border-radius: 11px;
            box-shadow: 0 10px 30px rgba(45,85,68,0.15);
            border-left: 4px solid var(--primary-light);
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
            animation: slideIn .4s ease;
        }

        .toast-custom.success {
            border-left-color: #28a745;
        }

        .toast-custom.error {
            border-left-color: #dc3545;
        }

        .toast-custom i {
            font-size: 23px;
        }

        .toast-custom.success i {
            color: #28a745;
        }

        .toast-custom.error i {
            color: #dc3545;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .empty-state {
            text-align: center;
            padding: 55px 20px;
            color: var(--muted);
        }

        .empty-state i {
            font-size: 55px;
            color: var(--accent-soft);
            display: block;
            margin-bottom: 15px;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 991px) {

            .sidebar {
                width: 220px;
                min-width: 220px;
            }

            .content {
                padding: 22px 18px;
            }

            .page-title {
                font-size: 24px;
            }
        }

        @media (max-width: 767px) {

            .top-nav {
                padding: 12px 16px;
            }

            .top-nav .brand {
                font-size: 18px;
            }

            .user-info {
                gap: 7px;
            }

            .badge-role {
                display: none;
            }

            .wrapper {
                flex-direction: column;
            }

            .sidebar {
                position: relative;
                top: 0;
                width: 100%;
                min-width: 100%;
                height: auto;
                min-height: auto;
                padding: 12px 0;
                overflow: visible;
            }

            .sidebar-brand {
                display: none;
            }

            .sidebar-section {
                padding: 12px 18px 5px;
            }

            .sidebar-menu {
                display: flex;
                flex-wrap: wrap;
                padding: 0 8px;
            }

            .sidebar-menu li {
                margin: 3px;
            }

            .sidebar-menu a {
                padding: 9px 12px;
                font-size: 12px;
            }

            .sidebar-menu a i {
                font-size: 15px;
            }

            .content {
                padding: 20px 14px;
            }

            .page-title {
                font-size: 22px;
            }

            .page-subtitle {
                font-size: 12px;
            }
        }

        /* =========================
           CETAK INVOICE
        ========================= */

        @media print {

            body {
                background: white !important;
            }

            .top-nav,
            .sidebar,
            .no-print,
            .toast-container-custom {
                display: none !important;
            }

            .wrapper {
                display: block !important;
                min-height: auto;
            }

            .content {
                padding: 0 !important;
                width: 100% !important;
            }

            .card {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
                break-inside: avoid;
            }

            .card-header {
                background: #f5f5f5 !important;
            }

            .table {
                width: 100% !important;
            }
        }

        /* Admin workspace layout */
        body { background: #fff9f6; }
        .top-nav {
            position: fixed; top: 0; left: 236px; z-index: 1020;
            width: calc(100% - 236px); min-height: 64px; padding: 10px 24px;
            background: rgba(255,253,252,.96); color: var(--primary-dark);
            box-shadow: 0 4px 18px rgba(44,55,47,.08); backdrop-filter: blur(12px);
        }
        .top-nav .brand { color: var(--primary-dark); font-size: 20px; }
        .top-nav .brand i { color: var(--accent); }
        .top-nav-left { display:flex; align-items:center; gap:20px; }
        .sidebar-toggle { display:grid; place-items:center; width:38px; height:38px; padding:0; border:0; border-radius:10px; background:transparent; color:var(--primary-dark); font-size:20px; }
        .sidebar-toggle:hover { background:#fce9ed; }
        .user-info { color:#293a32; }
        .sidebar {
            position:fixed; top:0; left:0; z-index:1030; width:236px; min-width:236px;
            height:100vh; min-height:100vh; padding:18px 0 24px;
            background:linear-gradient(180deg,#164936 0%,#0d3d2e 100%); transition:transform .25s ease;
        }
        .sidebar-brand { padding:0 18px 12px; border:0; margin-bottom:2px; }
        .sidebar-brand i { margin-bottom:2px; font-size:2.25rem; }
        .sidebar-brand h5 { font-size:21px; letter-spacing:0; }
        .sidebar-brand small { color:rgba(255,255,255,.88); font-size:13px; }
        .sidebar-bouquet { height:150px; margin:0 16px 8px; overflow:hidden; border-radius:14px; }
        .sidebar-bouquet img { width:100%; height:100%; object-fit:contain; object-position:center; mix-blend-mode:screen; opacity:.95; }
        .sidebar-section { padding:14px 26px 6px; }
        .sidebar-menu li { margin:3px 12px; }
        .sidebar-menu a { padding:10px 14px; border-radius:11px; }
        .wrapper { min-height:100vh; margin-left:236px; padding-top:64px; }
        .content { padding:26px 24px 36px; }
        .btn-logout { border-color:#e4e9e5; background:#fff; color:#315d49; }
        .btn-logout:hover { border-color:var(--accent); color:white; }
        body.sidebar-collapsed .sidebar { transform:translateX(-100%); }
        body.sidebar-collapsed .top-nav { left:0; width:100%; }
        body.sidebar-collapsed .wrapper { margin-left:0; }
        @media (max-width: 767px) {
            .top-nav { position:sticky; left:auto; width:100%; }
            .wrapper { margin-left:0; padding-top:0; }
            .sidebar {
                position:fixed; top:64px; left:0; z-index:1040; width:265px; min-width:265px;
                height:calc(100vh - 64px); min-height:calc(100vh - 64px); transform:translateX(-100%);
            }
            body.mobile-sidebar-open .sidebar { transform:translateX(0); }
            .sidebar-brand { display:block; }
            .sidebar-menu { display:block; }
            .sidebar-menu li { margin:3px 12px; }
            .sidebar-menu a { padding:10px 14px; }
            .sidebar-bouquet { height:125px; margin-right:16px; margin-left:16px; }
            body.sidebar-collapsed .top-nav { left:auto; width:100%; }
        }

    </style>

    @stack('styles')
</head>

<body>

    <!-- =========================
         NAVBAR ATAS
    ========================= -->

    <nav class="top-nav">

        <div class="top-nav-left">
            <button type="button" class="sidebar-toggle" id="adminSidebarToggle" aria-label="Buka atau tutup menu" aria-expanded="true">
                <i class="bi bi-list"></i>
            </button>
            <a href="{{ route('products.index') }}" class="brand">Buket House Admin</a>
        </div>

        <div class="user-info">

            <div class="d-none d-md-block text-end">
                <div>
                    Halo, {{ Auth::user()->name ?? 'Admin' }}
                </div>
            </div>

            <span class="badge-role">
                {{ Auth::user()->role ?? 'Admin' }}
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </button>
            </form>

        </div>

    </nav>


    <!-- =========================
         SIDEBAR DAN KONTEN
    ========================= -->

    <div class="wrapper">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="sidebar-brand">
                <i class="bi bi-flower1"></i>

                <h5>BUKET HOUSE</h5>

                <small>Admin Panel</small>
            </div>

            <div class="sidebar-bouquet" aria-hidden="true">
                <img src="{{ asset('images/hero-buket.png') }}" alt="">
            </div>


            <!-- MENU TRANSAKSI -->
            <div class="sidebar-section">
                Transaksi
            </div>

            <ul class="sidebar-menu">

                <li>
                    <a href="{{ route('admin.orders.index') }}"
                       class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">

                        <i class="bi bi-cart3"></i>
                        Pesanan

                        @php
                            $jumlahPesanan = \App\Models\Order::where('order_status', 'Menunggu')->count();
                        @endphp

                        @if($jumlahPesanan > 0)
                            <span class="badge-count">
                                {{ $jumlahPesanan > 99 ? '99+' : $jumlahPesanan }}
                            </span>
                        @endif

                    </a>
                </li>

            </ul>


            <!-- MENU PELANGGAN -->
            <div class="sidebar-section">
                Pelanggan
            </div>

            <ul class="sidebar-menu">

                <li>
                    <a href="{{ route('admin.users.index') }}"
                       class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">

                        <i class="bi bi-people"></i>
                        Daftar User

                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.reviews.index') }}"
                       class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                        <i class="bi bi-star-half"></i>
                        Ulasan
                        @php $jumlahUlasan = \App\Models\Review::count(); @endphp
                        @if($jumlahUlasan > 0)
                            <span class="badge-count">{{ $jumlahUlasan > 99 ? '99+' : $jumlahUlasan }}</span>
                        @endif
                    </a>
                </li>

            </ul>


            <!-- MENU PRODUK -->
            <div class="sidebar-section">
                Produk
            </div>

            <ul class="sidebar-menu">

                <li>
                    <a href="{{ route('products.index') }}"
                       class="{{ request()->routeIs('products.*') ? 'active' : '' }}">

                        <i class="bi bi-box-seam"></i>
                        Kelola Produk

                    </a>
                </li>

                <li>
                    <a href="{{ route('categories.index') }}"
                       class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">

                        <i class="bi bi-tags"></i>
                        Kelola Kategori

                    </a>
                </li>

                <li>
                    <a href="{{ route('custom-options.index') }}"
                       class="{{ request()->routeIs('custom-options.*') ? 'active' : '' }}">
                        <i class="bi bi-sliders"></i>
                        Opsi Rakit Buket
                    </a>
                </li>

            </ul>


            <!-- MENU LAINNYA -->
            <div class="sidebar-section">
                Lainnya
            </div>

            <ul class="sidebar-menu">

                <li>
                    <a href="{{ route('home') }}" target="_blank">
                        <i class="bi bi-globe"></i>
                        Lihat Toko
                    </a>
                </li>

            </ul>

        </aside>


        <!-- KONTEN HALAMAN -->
        <main class="content">

            @yield('content')

        </main>

    </div>


    <!-- =========================
         NOTIFIKASI
    ========================= -->

    <div class="toast-container-custom">

        @if(session('success'))

            <div class="toast-custom success">

                <i class="bi bi-check-circle-fill"></i>

                <div>
                    <strong>Berhasil!</strong>

                    <div style="font-size: 13px; color: #666;">
                        {{ session('success') }}
                    </div>
                </div>

            </div>

        @endif


        @if(session('error'))

            <div class="toast-custom error">

                <i class="bi bi-x-circle-fill"></i>

                <div>
                    <strong>Gagal!</strong>

                    <div style="font-size: 13px; color: #666;">
                        {{ session('error') }}
                    </div>
                </div>

            </div>

        @endif

    </div>


    <!-- JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const adminSidebarToggle = document.getElementById('adminSidebarToggle');
        adminSidebarToggle?.addEventListener('click', function () {
            const mobile = window.matchMedia('(max-width: 767px)').matches;
            const className = mobile ? 'mobile-sidebar-open' : 'sidebar-collapsed';
            document.body.classList.toggle(className);
            this.setAttribute('aria-expanded', document.body.classList.contains(className) ? 'true' : 'false');
        });

        // Menghilangkan notifikasi setelah 4 detik
        setTimeout(function () {

            document.querySelectorAll('.toast-custom').forEach(function (toast) {

                toast.style.transition = 'all 0.4s';
                toast.style.transform = 'translateX(120%)';
                toast.style.opacity = '0';

                setTimeout(function () {
                    toast.remove();
                }, 400);

            });

        }, 4000);
    </script>

    @stack('scripts')

</body>
</html>
