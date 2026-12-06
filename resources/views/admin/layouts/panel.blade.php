<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dashboard') · Projects Studio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/panel.css?v=10') }}">
</head>

<body class="panel">

@php
    $jumlahPending = \App\Models\Proyek::where('status_proyek', 'pending')->count();
    $admin = auth('admin')->user();
    $namaAdmin = $admin->nama_lengkap ?? 'Administrator';
    $inisialAdmin = strtoupper(substr($namaAdmin, 0, 1));
@endphp

<div class="topbar-mobile">
    <a href="{{ route('admin.dashboard') }}" class="mobile-brand">
        <img src="{{ asset('img/logo.png') }}" alt="Projects Studio">
        <span>Projects Studio</span>
    </a>

    <button
        class="mobile-menu-button"
        type="button"
        data-toggle="#sidebar,#scrim"
        aria-controls="sidebar"
        aria-expanded="false">
        ☰
    </button>
</div>

<div class="scrim" id="scrim" data-toggle="#sidebar,#scrim"></div>

<div class="panel-shell">

    <aside class="sidebar" id="sidebar">

        <a class="brand" href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('img/logo.png') }}" alt="Projects Studio">
            <span>Projects Studio</span>
        </a>

        <nav class="sidebar-menu">

            <a class="side-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               href="{{ route('admin.dashboard') }}">
                <span class="nav-icon">⌂</span>
                <span>Dasbor</span>
            </a>

            <a class="side-link {{ request()->routeIs('admin.proyek.*') ? 'active' : '' }}"
               href="{{ route('admin.proyek.index') }}">
                <span class="nav-icon">▧</span>
                <span>Karya Siswa</span>

                @if ($jumlahPending > 0)
                    <span class="count">{{ $jumlahPending }}</span>
                @endif
            </a>

            <a class="side-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}"
               href="{{ route('admin.kategori.index') }}">
                <span class="nav-icon">▦</span>
                <span>Kategori</span>
            </a>

            <a class="side-link {{ request()->routeIs('admin.komentar.*') ? 'active' : '' }}"
               href="{{ route('admin.komentar.index') }}">
                <span class="nav-icon">▤</span>
                <span>Komentar</span>
            </a>

            <a class="side-link {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}"
               href="{{ route('admin.siswa.index') }}">
                <span class="nav-icon">♙</span>
                <span>Profil Siswa</span>
            </a>

            <a class="side-link {{ request()->routeIs('admin.testimoni.*') ? 'active' : '' }}"
               href="{{ route('admin.testimoni.index') }}">
                <span class="nav-icon">☆</span>
                <span>Testimoni</span>
            </a>

            <div class="side-link disabled-link" title="Fitur pengaturan belum tersedia">
                <span class="nav-icon">⚙</span>
                <span>Pengaturan</span>
            </div>

        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-admin">
                <div class="admin-avatar">{{ $inisialAdmin }}</div>
                <div class="admin-info">
                    <strong>{{ $namaAdmin }}</strong>
                    <span>Administrator</span>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="logout-button" type="submit">
                    <span>↪</span> Keluar
                </button>
            </form>
        </div>

    </aside>

    <main class="main">
        @include('partials.flash')
        @yield('content')
    </main>

</div>

<script src="{{ asset('js/base.js') }}"></script>

</body>
</html>