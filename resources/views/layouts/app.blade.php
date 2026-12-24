<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Rent a Car Gashi')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="site-header">
        <nav class="nav container" aria-label="Navigimi kryesor">
            <a class="brand" href="{{ route('home') }}" aria-label="Gashi - faqja kryesore">
                <span class="brand-mark">G</span>
                <span>GASHI <small>RENT A CAR</small></span>
            </a>
            <button class="menu-toggle" type="button" aria-label="Hap menynë" aria-expanded="false">☰</button>
            <div class="nav-links">
                <a href="{{ route('home') }}">Kryefaqja</a>
                <a href="{{ route('vehicles.index') }}">Automjetet</a>
                <a href="{{ route('about') }}">Rreth nesh</a>
                <a href="{{ route('contact') }}">Kontakti</a>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}">Administrimi</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="logout-form">@csrf<button type="submit">Dil</button></form>
                @else
                    <a class="nav-login" href="{{ route('login') }}">Hyrje</a>
                @endauth
            </div>
        </nav>
    </header>
    @if(session('success'))
        <div class="alert success container">{{ session('success') }}</div>
    @endif
    <main>@yield('content')</main>
    <footer class="footer">
        <div class="container footer-grid">
            <div><a class="brand brand-light" href="{{ route('home') }}"><span class="brand-mark">G</span><span>GASHI <small>RENT A CAR</small></span></a><p>Automjete të besueshme për çdo udhëtim.</p></div>
            <div><h3>Faqe</h3><a href="{{ route('vehicles.index') }}">Automjetet</a><a href="{{ route('about') }}">Rreth nesh</a><a href="{{ route('contact') }}">Kontakti</a></div>
            <div><h3>Kontakt</h3><p>Prishtinë, Kosovë</p><p>+383 44 123 456</p><p>info@gashi-rent.com</p></div>
        </div>
        <div class="container footer-bottom"><span>© {{ date('Y') }} Rent a Car Gashi</span><span>Projekt akademik · Laravel & MySQL</span></div>
    </footer>
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
