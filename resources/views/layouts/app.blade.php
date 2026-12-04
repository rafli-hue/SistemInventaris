<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — InvenPro</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #EEF1FA;
            color: #1E293B;
            min-height: 100vh;
        }

        /* Penyangga agar konten tidak tertutup sidebar */
        .sidebar-spacer {
            width: 112px;
            flex-shrink: 0;
        }

        /* Floating Sidebar yang melebar halus saat di-hover */
        .sidebar {
            position: fixed;
            top: 1.25rem;
            left: 1.25rem;
            bottom: 1.25rem;
            width: 82px;
            background: linear-gradient(180deg, #4844EB 0%, #3E3AD6 100%);
            border-radius: 2rem;
            padding: 1.4rem 17px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 10px 30px rgba(72, 68, 235, 0.18);
            transition: width 0.28s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.28s ease;
            overflow: hidden;
            z-index: 1040;
        }

        .sidebar:hover {
            width: 248px;
            box-shadow: 0 20px 45px rgba(72, 68, 235, 0.30);
        }

        /* Brand di atas sidebar */
        .sidebar-brand {
            display: flex;
            align-items: center;
            text-decoration: none;
            margin-bottom: 1.75rem;
        }
        .sidebar-brand-icon {
            width: 48px;
            min-width: 48px;
            height: 48px;
            background-color: rgba(255, 255, 255, 0.14);
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            font-size: 1.4rem;
        }

        /* Item navigasi */
        .sidebar .nav {
            width: 100%;
        }
        .sidebar .nav-item {
            width: 100%;
        }
        .sidebar .nav-link {
            width: 100%;
            height: 48px;
            border-radius: 1.05rem;
            display: flex;
            align-items: center;
            color: rgba(255, 255, 255, 0.72);
            margin-bottom: 0.6rem;
            padding: 0;
            transition: background-color 0.2s ease, color 0.2s ease;
            text-decoration: none;
        }
        .sidebar .nav-icon {
            width: 48px;
            min-width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
        .sidebar .nav-link:hover {
            color: #FFFFFF;
            background-color: rgba(255, 255, 255, 0.12);
        }
        .sidebar .nav-link.active {
            color: #4844EB;
            background-color: #FFFFFF;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.08);
        }

        /* Label teks yang muncul halus saat sidebar terbuka */
        .nav-text {
            white-space: nowrap;
            font-weight: 600;
            font-size: 0.9rem;
            margin-left: 0.45rem;
            opacity: 0;
            transform: translateX(-8px);
            transition: opacity 0.2s ease, transform 0.22s ease;
            pointer-events: none;
        }
        .sidebar:hover .nav-text {
            opacity: 1;
            transform: translateX(0);
            pointer-events: auto;
        }

        /* Tombol Keluar */
        .btn-logout {
            width: 100%;
            height: 48px;
            border-radius: 1.05rem;
            border: none;
            background-color: rgba(255, 255, 255, 0.10);
            color: rgba(255, 255, 255, 0.82);
            display: flex;
            align-items: center;
            padding: 0;
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        .btn-logout:hover {
            background-color: rgba(239, 68, 68, 0.22);
            color: #FCA5A5;
        }

        /* Area Konten */
        .content-area {
            flex-grow: 1;
            min-width: 0;
            padding: 1.5rem 2rem 1.5rem 0.5rem;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding: 0.5rem 0.5rem;
        }
        .topbar h3 {
            font-weight: 700;
            color: #0F172A;
            margin-bottom: 0.15rem;
        }
        .topbar .date-sub {
            color: #94A3B8;
            font-size: 0.82rem;
            font-weight: 500;
        }
        .btn-add, .btn-indigo {
            background-color: #4844EB;
            border-color: #4844EB;
            color: #FFFFFF;
            border-radius: 0.75rem;
            padding: 0.52rem 1.25rem;
            font-weight: 600;
            font-size: 0.88rem;
            box-shadow: 0 4px 12px rgba(72, 68, 235, 0.2);
            transition: transform 0.2s, background-color 0.15s;
            text-decoration: none;
        }
        .btn-add:hover, .btn-indigo:hover {
            background-color: #3733CA;
            border-color: #3733CA;
            color: #FFFFFF;
            transform: translateY(-1px);
        }

        .card-saas {
            background-color: #FFFFFF;
            border: none;
            border-radius: 1.25rem;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.02);
        }

        .table thead th {
            background-color: #F8FAFC;
            color: #64748B;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid #EEF1FA;
            padding: 0.85rem 1rem;
        }
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #EEF1FA;
        }
    </style>
</head>
<body>
    <div class="d-flex min-vh-100">
        <!-- Penyangga Ruang Sidebar -->
        <div class="sidebar-spacer"></div>

        <!-- Floating Sidebar Expandable -->
        <aside class="sidebar">
            <div>
                <a href="{{ route('dashboard') }}" class="sidebar-brand">
                    <div class="sidebar-brand-icon">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                    <div class="nav-text text-white lh-1">
                        <div class="fw-bold fs-5">InvenPro</div>
                        <small class="opacity-75 fw-normal" style="font-size: 0.7rem;">Asset System</small>
                    </div>
                </a>

                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="bi bi-house-door-fill"></i></span>
                            <span class="nav-text">Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('barang.index') }}" class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="bi bi-pc-display-horizontal"></i></span>
                            <span class="nav-text">Data Barang</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('kategori.index') }}" class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="bi bi-tags-fill"></i></span>
                            <span class="nav-text">Kategori</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('ruangan.index') }}" class="nav-link {{ request()->routeIs('ruangan.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="bi bi-building-fill"></i></span>
                            <span class="nav-text">Ruangan</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('supplier.index') }}" class="nav-link {{ request()->routeIs('supplier.*') ? 'active' : '' }}">
                            <span class="nav-icon"><i class="bi bi-truck"></i></span>
                            <span class="nav-text">Supplier</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Tombol Keluar -->
            <form method="POST" action="{{ route('logout') }}" class="w-100">
                @csrf
                <button type="submit" class="btn-logout">
                    <span class="nav-icon"><i class="bi bi-box-arrow-left"></i></span>
                    <span class="nav-text">Keluar Aplikasi</span>
                </button>
            </form>
        </aside>

        <!-- Area Konten Utama -->
        <div class="content-area">
            <header class="topbar">
                <div>
                    <h3>@yield('title', 'Dashboard')</h3>
                    <div class="date-sub">{{ \Carbon\Carbon::now()->translatedFormat('l, d M Y') }}</div>
                </div>
                <div class="d-flex align-items-center gap-4">
                    <a href="{{ route('barang.index') }}" class="fw-semibold text-muted text-decoration-none d-none d-md-inline">
                        Daftar Aset
                    </a>
                    <a href="{{ route('barang.create') }}" class="btn-add">
                        Tambah <i class="bi bi-plus-lg ms-1"></i>
                    </a>

                    <div class="d-flex align-items-center gap-2 border-start ps-4">
                        <div class="lh-1 text-end d-none d-sm-block">
                            <div class="fw-bold small text-dark">{{ Auth::user()->name }}</div>
                            <small class="text-muted" style="font-size: 0.72rem;">Administrator</small>
                        </div>
                        <div class="bg-primary bg-opacity-10 text-primary border rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i class="bi bi-person-fill"></i>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-grow-1">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4 p-3" role="alert">
                        <i class="bi bi-check-circle-fill me-2 text-success"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>