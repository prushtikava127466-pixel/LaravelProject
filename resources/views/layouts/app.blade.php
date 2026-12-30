<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · Calibration Office</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="{{ route('dashboard') }}" aria-label="Calibration Office home">
            <span class="brand-mark" aria-hidden="true">+</span>
            <span><strong>Calibration</strong><small>Equipment office</small></span>
        </a>
        <nav class="main-nav" aria-label="Main navigation">
            <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Overview</a>
            @auth
                <a class="{{ request()->routeIs('records.*') ? 'active' : '' }}" href="{{ route('records.index') }}">Equipment records</a>
                <a class="{{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Admin</a>
                <form class="nav-logout" method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit">Sign out</button></form>
            @else
                <a href="{{ route('login') }}">Admin sign in</a>
            @endauth
        </nav>
        <div class="topbar-meta"><span class="online-dot"></span> Calibration office <span class="meta-divider">/</span> {{ now()->format('D, M j') }}</div>
    </header>

    <main class="page-shell">
        @if (session('success'))
            <div class="flash-success" role="status"><span class="flash-check">✓</span>{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
    <footer class="site-footer"><span>Calibration Office</span><span>Medical equipment records · {{ now()->year }}</span></footer>
    <script>
        document.querySelectorAll('[data-confirm]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (!window.confirm(form.dataset.confirm)) event.preventDefault();
            });
        });
    </script>
</body>
</html>
