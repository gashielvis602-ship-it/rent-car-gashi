<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Administrimi — Gashi')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="admin-body">
    <aside class="admin-sidebar">
        <a class="brand brand-light" href="{{ route('home') }}">
            <span class="brand-mark">G</span>
            <span>GASHI <small>ADMIN PANEL</small></span>
        </a>

        <nav>
            <a href="{{ route('admin.dashboard') }}">◫ Dashboard</a>
            <a href="{{ route('admin.vehicles.index') }}">▰ Automjetet</a>
            <a href="{{ route('admin.bookings.index') }}">▣ Rezervimet</a>
            <a href="{{ route('home') }}">↗ Shiko faqen</a>
        </nav>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">⏻ Dil</button>
        </form>
    </aside>

    <main class="admin-main">
        <header class="admin-top">
            <div>
                <p>Mirë se erdhe</p>
                <strong>{{ auth()->user()->name }}</strong>
            </div>
            <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
        </header>

        <div class="admin-content">
            @if(session('success'))
                <div class="alert success">{{ session('success') }}</div>
            @endif

            <?= $__env->yieldContent('content') ?>
        </div>
    </main>
</body>
</html>
