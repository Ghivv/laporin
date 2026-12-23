<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Laporin — Sistem Pengaduan Fasilitas Kampus')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --laporin-primary: #3B82F6;
            --laporin-accent: #FBBF24;
            --laporin-bg: #F3F4F6;
            --laporin-text: #1F2937;
        }

        body {
            background-color: var(--laporin-bg);
            color: var(--laporin-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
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

        .text-primary-brand {
            color: var(--laporin-primary);
        }

        .bg-accent-brand {
            background-color: var(--laporin-accent);
            color: var(--laporin-text);
        }

        main {
            flex: 1;
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary-brand" href="{{ route('landing') }}">
                Laporin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <div class="ms-auto d-flex flex-column flex-lg-row gap-2 mt-3 mt-lg-0">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('mahasiswa.dashboard') }}" class="btn btn-outline-primary btn-sm">
                            Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm w-100">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-white border-top py-3 mt-auto">
        <div class="container text-center text-muted small">
            &copy; {{ date('Y') }} Laporin — Sistem Pengaduan Fasilitas Kampus.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
