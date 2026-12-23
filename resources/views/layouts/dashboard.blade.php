<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard — Laporin')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --laporin-primary: #3B82F6;
            --laporin-accent: #FBBF24;
            --laporin-bg: #F3F4F6;
            --laporin-text: #1F2937;
            --sidebar-width: 250px;
        }

        body {
            background-color: var(--laporin-bg);
            color: var(--laporin-text);
            overflow-x: hidden;
        }

        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background-color: #FFFFFF;
            border-right: 1px solid #E5E7EB;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            transition: transform 0.25s ease-in-out;
        }

        .sidebar-brand {
            color: var(--laporin-primary);
            font-weight: 700;
            font-size: 1.35rem;
            text-decoration: none;
        }

        .sidebar .nav-link {
            color: #4B5563;
            font-weight: 500;
            border-radius: 0.5rem;
            padding: 0.65rem 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            margin-bottom: 0.25rem;
        }

        .sidebar .nav-link:hover {
            background-color: #EFF6FF;
            color: var(--laporin-primary);
        }

        .sidebar .nav-link.active {
            background-color: var(--laporin-primary);
            color: #FFFFFF;
        }

        .sidebar .nav-link.disabled {
            color: #9CA3AF;
            pointer-events: none;
        }

        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.25s ease-in-out;
        }

        .topbar {
            background-color: #FFFFFF;
            border-bottom: 1px solid #E5E7EB;
            height: 64px;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(17, 24, 39, 0.4);
            z-index: 1030;
        }

        .sidebar-backdrop.show {
            display: block;
        }

        .btn-primary {
            background-color: var(--laporin-primary);
            border-color: var(--laporin-primary);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: #2563EB;
            border-color: #2563EB;
        }

        .stat-card {
            border: 0;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        }

        .stat-accent-bar {
            width: 4px;
            border-radius: 4px;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <aside class="sidebar d-flex flex-column p-3" id="dashboardSidebar">
        <div class="d-flex align-items-center justify-content-between mb-4 px-2">
            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('mahasiswa.dashboard') }}" class="sidebar-brand">
                Laporin
            </a>
            <button type="button" class="btn btn-sm btn-light d-lg-none" id="sidebarCloseBtn" aria-label="Tutup menu">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="px-2 mb-3">
            <span class="badge {{ auth()->user()->isAdmin() ? 'bg-dark' : 'bg-primary' }} rounded-pill px-3 py-1">
                {{ auth()->user()->isAdmin() ? 'Admin' : 'Mahasiswa' }}
            </span>
        </div>

        <nav class="nav flex-column flex-grow-1">
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
                @php($adminComplaintsExists = \Illuminate\Support\Facades\Route::has('admin.complaints.index'))
                <a href="{{ $adminComplaintsExists ? route('admin.complaints.index') : '#' }}" class="nav-link {{ request()->routeIs('admin.complaints.*') ? 'active' : '' }} {{ $adminComplaintsExists ? '' : 'disabled' }}">
                    <i class="bi bi-clipboard-check"></i>
                    <span>Kelola Laporan</span>
                </a>
                @php($adminCategoriesExists = \Illuminate\Support\Facades\Route::has('admin.categories.index'))
                <a href="{{ $adminCategoriesExists ? route('admin.categories.index') : '#' }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }} {{ $adminCategoriesExists ? '' : 'disabled' }}">
                    <i class="bi bi-tags"></i>
                    <span>Kelola Kategori</span>
                </a>
            @else
                <a href="{{ route('mahasiswa.dashboard') }}" class="nav-link {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
                @php($mhsCreateExists = \Illuminate\Support\Facades\Route::has('mahasiswa.complaints.create'))
                <a href="{{ $mhsCreateExists ? route('mahasiswa.complaints.create') : '#' }}" class="nav-link {{ request()->routeIs('mahasiswa.complaints.create') ? 'active' : '' }} {{ $mhsCreateExists ? '' : 'disabled' }}">
                    <i class="bi bi-plus-circle"></i>
                    <span>Buat Laporan</span>
                </a>
                @php($mhsIndexExists = \Illuminate\Support\Facades\Route::has('mahasiswa.complaints.index'))
                <a href="{{ $mhsIndexExists ? route('mahasiswa.complaints.index') : '#' }}" class="nav-link {{ request()->routeIs('mahasiswa.complaints.index', 'mahasiswa.complaints.show') ? 'active' : '' }} {{ $mhsIndexExists ? '' : 'disabled' }}">
                    <i class="bi bi-journal-text"></i>
                    <span>Riwayat Laporan</span>
                </a>
            @endif
        </nav>

        <div class="pt-3 border-top">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100 btn-sm d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="main-wrapper">
        <header class="topbar d-flex align-items-center justify-content-between px-3 px-md-4 sticky-top">
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-light btn-sm d-lg-none" id="sidebarToggleBtn" aria-label="Buka menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h1 class="h5 mb-0 fw-semibold">@yield('page_title', 'Dashboard')</h1>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="small text-muted d-none d-sm-inline">{{ auth()->user()->name }}</span>
            </div>
        </header>

        <main class="p-3 p-md-4 flex-grow-1">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="px-3 px-md-4 py-3 text-muted small border-top bg-white">
            &copy; {{ date('Y') }} Laporin — Sistem Pengaduan Fasilitas Kampus.
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const sidebar = document.getElementById('dashboardSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const closeBtn = document.getElementById('sidebarCloseBtn');

            function openSidebar() {
                sidebar.classList.add('show');
                backdrop.classList.add('show');
            }

            function closeSidebar() {
                sidebar.classList.remove('show');
                backdrop.classList.remove('show');
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', openSidebar);
            }
            if (closeBtn) {
                closeBtn.addEventListener('click', closeSidebar);
            }
            if (backdrop) {
                backdrop.addEventListener('click', closeSidebar);
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
