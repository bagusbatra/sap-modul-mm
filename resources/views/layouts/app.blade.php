<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SAP MM Learning Portal')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <noscript><style>body{opacity:1 !important;} .reveal{opacity:1 !important; transform:none !important;}</style></noscript>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg app-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-cpu"></i> SAP MM Learning Portal
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('learning.*') ? 'active' : '' }}" href="{{ route('learning.index') }}">Learning</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('tcodes.*') ? 'active' : '' }}" href="{{ route('tcodes.index') }}">TCode</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('tables.*') ? 'active' : '' }}" href="{{ route('tables.index') }}">Tables</a></li>
                </ul>
                <form class="d-flex app-search" role="search" action="{{ route('search') }}" method="get">
                    <i class="bi bi-search"></i>
                    <input class="form-control" type="search" name="q" placeholder="Cari TCode / Tabel..." value="{{ request('q') }}">
                    <button type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        <div class="container py-4">
            @if (session('status'))
                <div class="alert alert-info">{{ session('status') }}</div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="app-footer py-4 mt-auto">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 text-center text-md-start">
            <span><i class="bi bi-cpu text-info"></i> SAP MM Learning Portal &mdash; Knowledge Base &amp; Reverse Engineering Documentation</span>
            <span class="d-flex gap-3">
                <a href="{{ route('learning.index') }}">Learning</a>
                <a href="{{ route('tcodes.index') }}">TCode</a>
                <a href="{{ route('tables.index') }}">Tables</a>
            </span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
