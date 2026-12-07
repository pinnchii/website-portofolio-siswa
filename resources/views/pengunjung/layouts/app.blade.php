<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') · Projects Studio</title>
    <meta name="description" content="@yield('desc', 'Galeri karya siswa RPL SMK Negeri 1 Purwosari: aplikasi, game, dan website.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    {{-- Halaman landing (home) memakai landing.css sendiri, jadi pengunjung.css tidak dimuat --}}
    @sectionMissing('halaman_landing')
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('css/pengunjung.css') }}">
    @endif
    @stack('head')
</head>
<body>
<a href="#isi" class="sr-only">Lompat ke konten</a>

@sectionMissing('halaman_landing')
<header class="site-header">
    <div class="container nav">
        <a class="logo" href="{{ route('home') }}"><span class="brand-mark">R</span> Karya Siswa RPL</a>
        <button class="nav-toggle" type="button" data-toggle="#siteMenu" aria-expanded="false" aria-controls="siteMenu" aria-label="Buka menu">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
        <nav id="siteMenu" class="menu" aria-label="Menu utama">
            <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Beranda</a>
            <a href="{{ route('galeri.index') }}" @class(['active' => request()->routeIs('galeri.*', 'proyek.*')])>Karya</a>
            <a href="{{ route('profil.index') }}" @class(['active' => request()->routeIs('profil.*')])>Siswa</a>
            <form class="search" action="{{ route('galeri.index') }}" role="search">
                <label class="sr-only" for="cari-nav">Cari karya atau siswa</label>
                <input id="cari-nav" class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Cari karya atau siswa">
            </form>
            @if (Route::has('siswa.login'))
                @if (auth('siswa')->check())
                    <a class="btn btn-primary btn-sm" href="{{ route('siswa.dashboard') }}">Dashboard saya</a>
                @else
                    <a class="btn btn-outline btn-sm" href="{{ route('siswa.login') }}">Masuk siswa</a>
                @endif
            @endif
        </nav>
    </div>
</header>
@endif

<main id="isi">
    @sectionMissing('halaman_landing')
        <div class="container">@include('partials.flash')</div>
    @endif
    @yield('content')
</main>

@sectionMissing('halaman_landing')
<footer class="site-footer">
    <div class="container foot-grid">
        <div>
            <a class="logo" href="{{ route('home') }}"><span class="brand-mark">R</span> Karya Siswa RPL</a>
            <p class="muted small mt-1">Wadah karya siswa Rekayasa Perangkat Lunak SMK Negeri 1 Purwosari.</p>
        </div>
        <div class="small">
            <strong>Jelajahi</strong>
            <ul>
                <li><a href="{{ route('galeri.index') }}">Semua karya</a></li>
                <li><a href="{{ route('profil.index') }}">Profil siswa</a></li>
                @if (Route::has('siswa.login'))<li><a href="{{ route('siswa.login') }}">Masuk untuk upload karya</a></li>@endif
            </ul>
        </div>
    </div>
<div class="container foot-bottom small muted">
    <span>&copy; {{ date('Y') }} Kelompok 5 · XII RPL</span>

    @if (Route::has('admin.login'))
        <a href="{{ route('admin.login') }}"
           class="admin-login-link"
           aria-label="Masuk sebagai administrator">
            <span>Login Admin</span>
            <span aria-hidden="true">↗</span>
        </a>
    @endif
</div>
</footer>
@endif
<script src="{{ asset('js/base.js') }}"></script>
</body>
</html>
