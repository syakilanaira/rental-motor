<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rental Motor') - ZOONARENTALMOTOR</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root{
            --primary:#2563eb;
            --primary-light:#60a5fa;
            --secondary:#eff6ff;
            --dark:#0f172a;
            --text:#334155;
            --border:#e2e8f0;
            --white:#ffffff;
            --success:#10b981;
            --warning:#f59e0b;
            --danger:#ef4444;
        }

        *{
            font-family:'Plus Jakarta Sans',sans-serif;
        }

        body{
            background:
                radial-gradient(circle at top left,#dbeafe 0%,transparent 30%),
                radial-gradient(circle at bottom right,#bfdbfe 0%,transparent 30%),
                #f8fbff;
            min-height:100vh;
            color:var(--text);
            overflow-x:hidden;
        }

        /* SIDEBAR */

        .sidebar{
            width:270px;
            min-height:100vh;
            position:fixed;
            top:0;
            left:0;
            background:rgba(15,23,42,.94);
            backdrop-filter:blur(12px);
            border-right:1px solid rgba(255,255,255,.05);
            padding:20px 16px;
            z-index:100;
        }

        .brand{
            height:72px;
            display:flex;
            align-items:center;
            padding:0 18px;
            border-radius:22px;
            background:linear-gradient(135deg,#2563eb,#60a5fa);
            color:white;
            font-size:1.2rem;
            font-weight:700;
            margin-bottom:28px;
            box-shadow:0 12px 30px rgba(37,99,235,.35);
        }

        .brand i{
            font-size:1.5rem;
            margin-right:12px;
        }

        .brand span{
            color:#dbeafe;
        }

        .nav-link{
            color:rgba(255,255,255,.72);
            border-radius:16px;
            padding:14px 16px;
            margin-bottom:10px;
            font-weight:500;
            transition:.25s ease;
            display:flex;
            align-items:center;
            gap:12px;
        }

        .nav-link i{
            font-size:1.1rem;
        }

        .nav-link:hover{
            background:rgba(255,255,255,.08);
            color:white;
            transform:translateX(4px);
        }

        .nav-link.active{
            background:linear-gradient(135deg,#2563eb,#3b82f6);
            color:white;
            box-shadow:0 8px 22px rgba(37,99,235,.35);
        }

        /* MAIN */

        .main-content{
            margin-left:270px;
            padding:24px;
        }

        /* TOPBAR */

        .topbar{
            background:rgba(255,255,255,.72);
            backdrop-filter:blur(12px);
            border:1px solid rgba(255,255,255,.45);
            border-radius:24px;
            padding:20px 24px;
            margin-bottom:24px;
            box-shadow:0 8px 30px rgba(15,23,42,.05);
        }

        .topbar h5{
            margin:0;
            font-size:1.5rem;
            font-weight:700;
            color:var(--dark);
        }

        .admin-box{
            background:rgba(255,255,255,.8);
            border:1px solid #e2e8f0;
            padding:8px 14px;
            border-radius:18px;
            box-shadow:0 8px 20px rgba(15,23,42,.05);
        }

        /* CONTENT */

        .content-area{
            padding:0 4px;
        }

        /* CARD */

        .stat-card{
            border:none;
            border-radius:28px;
            overflow:hidden;
            background:rgba(255,255,255,.78);
            backdrop-filter:blur(12px);
            box-shadow:0 10px 35px rgba(37,99,235,.08);
            transition:.3s ease;
        }

        .stat-card:hover{
            transform:translateY(-6px);
            box-shadow:0 18px 45px rgba(37,99,235,.18);
        }

        .stat-card .card-body{
            padding:24px;
        }

        .stat-card .icon{
            width:70px;
            height:70px;
            border-radius:22px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:1.8rem;
            color:white;
            flex-shrink:0;
        }

        .icon-blue{
            background:linear-gradient(135deg,#2563eb,#60a5fa);
        }

        .icon-green{
            background:linear-gradient(135deg,#10b981,#34d399);
        }

        .icon-orange{
            background:linear-gradient(135deg,#f59e0b,#fbbf24);
        }

        .icon-red{
            background:linear-gradient(135deg,#ef4444,#f87171);
        }

        /* TABLE CARD */

        .modern-card{
            border:none;
            border-radius:28px;
            overflow:hidden;
            background:rgba(255,255,255,.78);
            backdrop-filter:blur(12px);
            box-shadow:0 10px 35px rgba(15,23,42,.06);
        }

        .modern-card .card-header{
            background:transparent;
            border:none;
            padding:24px;
        }

        /* TABLE */

        .table{
            margin:0;
        }

        .table thead th{
            background:#eff6ff;
            color:#1e3a8a;
            font-size:.78rem;
            text-transform:uppercase;
            letter-spacing:.08em;
            border:none;
            padding:18px;
            font-weight:700;
        }

        .table tbody td{
            padding:18px;
            border-color:#f1f5f9;
            vertical-align:middle;
        }

        .table tbody tr{
            transition:.2s;
        }

        .table tbody tr:hover{
            background:#f8fbff;
        }

        /* BUTTON */

        .btn-primary{
            background:linear-gradient(135deg,#2563eb,#3b82f6);
            border:none;
            border-radius:14px;
            padding:10px 18px;
            font-weight:600;
            box-shadow:0 8px 20px rgba(37,99,235,.25);
        }

        .btn-primary:hover{
            transform:translateY(-2px);
        }

        .btn-outline-primary{
            border-radius:12px;
            font-weight:600;
            border:1px solid #bfdbfe;
            color:#2563eb;
        }

        /* BADGE */

        .badge{
            padding:8px 14px;
            border-radius:999px;
            font-weight:600;
        }

        .badge-aktif{
            background:#dbeafe;
            color:#1d4ed8;
        }

        .badge-tersedia{
            background:#d1fae5;
            color:#065f46;
        }

        .badge-disewa{
            background:#fef3c7;
            color:#92400e;
        }

        .badge-perawatan{
            background:#fee2e2;
            color:#991b1b;
        }

        .badge-selesai{
            background:#d1fae5;
            color:#065f46;
        }

        .badge-dibatalkan{
            background:#f3f4f6;
            color:#6b7280;
        }

        /* ALERT */

        .alert{
            border:none;
            border-radius:18px;
            padding:16px 20px;
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- SIDEBAR -->
<nav class="sidebar">

    <div class="brand">
        <i class="bi bi-scooter"></i>
        ZOONA<span>RENTAL</span>
    </div>

    <ul class="nav flex-column">

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
               href="{{ route('dashboard') }}">
                <i class="bi bi-grid-1x2-fill"></i>
                Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('motors.*') ? 'active' : '' }}"
               href="{{ route('motors.index') }}">
                <i class="bi bi-scooter"></i>
                Data Motor
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}"
               href="{{ route('peminjaman.index') }}">
                <i class="bi bi-journal-check"></i>
                Peminjaman
            </a>
        </li>

    </ul>

    <div style="position:absolute;bottom:25px;left:25px;color:rgba(255,255,255,.5)">
        © 2026 ZOONARENTALMOTOR
    </div>

</nav>

<!-- MAIN CONTENT -->
<div class="main-content">

    <!-- TOPBAR -->
    <div class="topbar d-flex justify-content-between align-items-center">

        <div>
            <h5>@yield('page-title', 'Dashboard')</h5>
            <small class="text-muted">
                Kelola rental motor lebih mudah 🚀
            </small>
        </div>

        <div class="d-flex align-items-center gap-3">

            <!-- SEARCH -->
            <div class="position-relative">
                <i class="bi bi-search position-absolute"
                   style="left:14px; top:10px; color:#94a3b8;"></i>

                <input type="text"
                       class="form-control ps-5"
                       placeholder="Cari..."
                       style="
                            border:none;
                            background:#f1f5f9;
                            border-radius:14px;
                            height:42px;
                            width:220px;
                            box-shadow:none;
                       ">
            </div>

            <!-- ADMIN -->
            <div class="admin-box d-flex align-items-center">

                <div class="me-2"
                     style="
                        width:38px;
                        height:38px;
                        border-radius:50%;
                        background:linear-gradient(135deg,#2563eb,#60a5fa);
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        color:white;
                     ">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div>
                    <div style="font-size:.85rem;font-weight:700;line-height:1;">
                        Admin
                    </div>
                    <small class="text-muted">ZOONARENTAL</small>
                </div>

            </div>

        </div>

    </div>

    <!-- CONTENT -->
    <div class="content-area">

        {{-- ALERT SUCCESS --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- ALERT ERROR --}}
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('error') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')

    </div>
</div>

<!-- BOOTSTRAP -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>