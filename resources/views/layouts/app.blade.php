<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Materlearn</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --pink-bg: #fff5f7;
            --pink-soft: #fce4ec;
            --pink-accent: #ffb3c1;
            --pink-primary: #ec407a;
            --pink-dark: #c2185b;
            --blue-soft: #e3f2fd;
            --blue-primary: #1e88e5;
            --text-main: #2d3748;
        }

        body {
            background-color: var(--pink-bg);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-main);
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #ffffff 0%, #fff0f4 65%, #eef7ff 100%);
            border-right: 1px solid #f8bbd0;
            position: sticky;
            top: 0;
        }

        .brand-box {
            background: linear-gradient(135deg, #fce4ec 0%, #e3f2fd 100%);
            border-radius: 16px;
            padding: 14px 16px;
            border: 1px solid #f8bbd0;
        }

        .brand-title {
            color: var(--pink-dark);
            font-weight: 800;
            font-size: 1.25rem;
            letter-spacing: -0.3px;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #4a5568;
            text-decoration: none;
            border-radius: 14px;
            padding: 11px 15px;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 0.92rem;
            transition: all 0.25s ease;
        }

        .nav-link-custom:hover {
            background-color: #ffe4ec;
            color: var(--pink-dark);
            transform: translateX(4px);
        }

        .nav-link-custom.active {
            background: linear-gradient(135deg, #ec407a 0%, #f06292 100%);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(236, 64, 122, 0.28);
        }

        /* Topbar & Cards */
        .topbar {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(10px);
            border: 1px solid #fce4ec;
            border-radius: 18px;
            padding: 14px 22px;
            box-shadow: 0 4px 20px rgba(216, 27, 96, 0.04);
        }

        .card-soft {
            background: #ffffff;
            border: 1px solid #fce4ec;
            border-radius: 20px;
            box-shadow: 0 6px 24px rgba(216, 27, 96, 0.05);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(216, 27, 96, 0.11);
        }

        /* Buttons & Forms */
        .btn-pink {
            background: linear-gradient(135deg, #ec407a 0%, #d81b60 100%);
            border: none;
            color: #ffffff;
            border-radius: 12px;
            font-weight: 600;
            padding: 9px 18px;
            transition: all 0.2s ease;
        }

        .btn-pink:hover {
            background: linear-gradient(135deg, #d81b60 0%, #ad1457 100%);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(216, 27, 96, 0.25);
        }

        .btn-soft-blue {
            background-color: var(--blue-soft);
            color: var(--blue-primary);
            border: 1px solid #bbdefb;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-soft-blue:hover {
            background-color: #bbdefb;
            color: #1565c0;
        }

        .form-control, .form-select {
            border-radius: 12px;
            border: 1px solid #f3d1dc;
            padding: 9px 14px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--pink-primary);
            box-shadow: 0 0 0 0.2rem rgba(236, 64, 122, 0.15);
        }

        .table thead th {
            background-color: #fff5f7;
            color: #880e4f;
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            border-bottom: 2px solid #fce4ec;
            padding: 13px 14px;
        }

        .table tbody tr {
            transition: background-color 0.2s ease;
        }

        .table tbody tr:hover {
            background-color: #fff9fb;
        }

        .profile-pill {
            background: #ffffff;
            border: 1px solid #f8bbd0;
            border-radius: 14px;
            padding: 10px 12px;
        }
        @media (max-width: 768px) {
        form {
            flex-wrap: wrap !important;
            gap: 8px !important;
        }
        table {
            display: block !important;
            width: 100% !important;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
        }
        .card, [class*="card"], [class*="container"], main {
            max-width: 100% !important;
            overflow-x: hidden !important;
        }
    }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Desktop -->
        <aside class="col-md-3 col-lg-2 px-3 py-4 sidebar d-none d-md-flex flex-column">
            <div class="brand-box mb-4">
                <div class="brand-title"><i class="bi bi-journal-bookmark-fill me-1"></i> Materlearn</div>
                <small class="text-muted d-block mt-1" style="font-size: 0.76rem;">Digital Learning Repository</small>
            </div>

            <div class="small text-uppercase fw-bold text-muted px-2 mb-2" style="font-size: 0.72rem; letter-spacing: 0.6px;">Menu Utama</div>
            <nav class="mb-auto">
                <a href="{{ route('dashboard') }}" class="nav-link-custom {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                <a href="{{ route('mapel.index') }}" class="nav-link-custom {{ request()->routeIs('mapel.*') ? 'active' : '' }}">
                    <i class="bi bi-book-half"></i> Mata Pelajaran
                </a>
                <a href="{{ route('kategori.index') }}" class="nav-link-custom {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                    <i class="bi bi-tags-fill"></i> Kategori Materi
                </a>
                <a href="{{ route('materi.index') }}" class="nav-link-custom {{ request()->routeIs('materi.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-richtext-fill"></i> Materi Belajar
                </a>
            </nav>

            <div class="mt-4">
                <div class="profile-pill mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                             style="width: 36px; height: 36px; background: linear-gradient(135deg, #ec407a, #42a5f5); font-size: 0.85rem;">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                        <div class="overflow-hidden">
                            <div class="fw-bold text-truncate" style="font-size: 0.83rem;">{{ Auth::user()->name }}</div>
                            <div class="text-muted text-truncate" style="font-size: 0.72rem;">Guru Pengampu</div>
                        </div>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100 rounded-3 fw-semibold">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar Sistem
                    </button>
                </form>
            </div>
        </aside>

        <!-- Konten Utama -->
        <main class="col-md-9 col-lg-10 px-3 px-md-4 py-4">
            <!-- Topbar -->
            <div class="topbar d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-light border d-md-none rounded-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div>
                        <h5 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                                  style="width: 36px; height: 36px; background-color: #fce4ec; color: #d81b60;">
                                 <i class="bi @yield('page_icon', 'bi-grid-1x2-fill')"></i>
                            </span>
                            <span>@yield('page_title', 'Dashboard Materlearn')</span>
                        </h5>
                        <small class="text-muted" id="dynamicGreeting">Selamat datang kembali di portal materi digital</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background-color: #e3f2fd; color: #1565c0;">
                        <i class="bi bi-clock me-1"></i> <span id="liveClock">--:--:--</span> WIB
                    </span>
                </div>
            </div>

            <!-- Notifikasi Flash -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<!-- Offcanvas Sidebar Mobile -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" style="background: #fff5f7;">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title brand-title"><i class="bi bi-journal-bookmark-fill me-1"></i> Materlearn</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
        <nav class="mb-auto">
            <a href="{{ route('dashboard') }}" class="nav-link-custom {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
            <a href="{{ route('mapel.index') }}" class="nav-link-custom {{ request()->routeIs('mapel.*') ? 'active' : '' }}">
                <i class="bi bi-book-half"></i> Mata Pelajaran
            </a>
            <a href="{{ route('kategori.index') }}" class="nav-link-custom {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                <i class="bi bi-tags-fill"></i> Kategori Materi
            </a>
            <a href="{{ route('materi.index') }}" class="nav-link-custom {{ request()->routeIs('materi.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-richtext-fill"></i> Materi Belajar
            </a>
        </nav>
        <form action="{{ route('logout') }}" method="POST" class="mt-3">
            @csrf
            <button type="submit" class="btn btn-danger w-100 rounded-3">Keluar Sistem</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function updateClockAndGreeting() {
        const now = new Date();
        const jam = now.getHours();
        let sapaan = 'Selamat Malam';
        if (jam >= 4 && jam < 11) sapaan = 'Selamat Pagi';
        else if (jam >= 11 && jam < 15) sapaan = 'Selamat Siang';
        else if (jam >= 15 && jam < 18) sapaan = 'Selamat Sore';

        const greetingEl = document.getElementById('dynamicGreeting');
        if (greetingEl) {
            greetingEl.textContent = `${sapaan}, {{ Auth::user()->name }}! Kelola bahan ajar digital dengan rapi.`;
        }

        const clockEl = document.getElementById('liveClock');
        if (clockEl) {
            clockEl.textContent = now.toLocaleTimeString('id-ID', { hour12: false });
        }
    }
    updateClockAndGreeting();
    setInterval(updateClockAndGreeting, 1000);
</script>
@stack('scripts')
</body>
</html>