<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Panel Siswa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/panel.css') }}">
</head>
<body class="panel">
<div class="topbar-mobile">
    <a class="brand" href="{{ route('siswa.dashboard') }}" style="padding:0"><span class="brand-mark">R</span> Panel Siswa</a>
    <button class="btn btn-outline btn-sm" type="button" data-toggle="#sidebar,#scrim" aria-controls="sidebar" aria-expanded="false">Menu</button>
</div>
<div class="scrim" id="scrim" data-toggle="#sidebar,#scrim"></div>

<div class="panel-shell">
    <aside class="sidebar" id="sidebar" aria-label="Menu siswa">
        <a class="brand" href="{{ route('siswa.dashboard') }}"><span class="brand-mark">R</span> Panel Siswa</a>
        <a class="side-link @if (request()->routeIs('siswa.dashboard')) active @endif" href="{{ route('siswa.dashboard') }}">Dashboard</a>
        <a class="side-link @if (request()->routeIs('siswa.proyek.index', 'siswa.proyek.edit')) active @endif" href="{{ route('siswa.proyek.index') }}">Karya saya</a>
        <a class="side-link @if (request()->routeIs('siswa.proyek.create')) active @endif" href="{{ route('siswa.proyek.create') }}">Tambah karya</a>
        <a class="side-link @if (request()->routeIs('siswa.profil')) active @endif" href="{{ route('siswa.profil') }}">Profil saya</a>
        <div class="side-label">Lainnya</div>
        <a class="side-link" href="{{ url('/') }}" target="_blank" rel="noopener">Lihat website publik</a>
        <div class="side-foot">
            <div class="flex" style="flex-wrap:nowrap;margin-bottom:.75rem">
                <span class="avatar">@if (auth('siswa')->user()->foto_url)<img src="{{ auth('siswa')->user()->foto_url }}" alt="">@else{{ auth('siswa')->user()->inisial }}@endif</span>
                <div class="small"><strong>{{ auth('siswa')->user()->nama_lengkap }}</strong><br><span class="muted">{{ auth('siswa')->user()->kelas }}</span></div>
            </div>
            <form method="POST" action="{{ route('siswa.logout') }}">@csrf
                <button class="btn btn-outline btn-block btn-sm" type="submit">Keluar</button>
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
