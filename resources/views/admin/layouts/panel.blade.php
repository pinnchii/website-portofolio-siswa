<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/panel.css') }}">
</head>
<body class="panel">
@php($jumlahPending = \App\Models\Proyek::where('status_proyek', 'pending')->count())
<div class="topbar-mobile">
    <a class="brand" href="{{ route('admin.dashboard') }}" style="padding:0"><span class="brand-mark">A</span> Admin</a>
    <button class="btn btn-outline btn-sm" type="button" data-toggle="#sidebar,#scrim" aria-controls="sidebar" aria-expanded="false">Menu</button>
</div>
<div class="scrim" id="scrim" data-toggle="#sidebar,#scrim"></div>

<div class="panel-shell">
    <aside class="sidebar" id="sidebar" aria-label="Menu admin">
        <a class="brand" href="{{ route('admin.dashboard') }}"><span class="brand-mark">A</span> Admin</a>
        <a class="side-link @if (request()->routeIs('admin.dashboard')) active @endif" href="{{ route('admin.dashboard') }}">Dashboard</a>
        <div class="side-label">Konten</div>
        <a class="side-link @if (request()->routeIs('admin.proyek.*')) active @endif" href="{{ route('admin.proyek.index') }}">Karya @if ($jumlahPending)<span class="count">{{ $jumlahPending }}</span>@endif</a>
        <a class="side-link @if (request()->routeIs('admin.komentar.*')) active @endif" href="{{ route('admin.komentar.index') }}">Komentar</a>
        <a class="side-link @if (request()->routeIs('admin.testimoni.*')) active @endif" href="{{ route('admin.testimoni.index') }}">Testimoni</a>
        <div class="side-label">Data master</div>
        <a class="side-link @if (request()->routeIs('admin.siswa.*')) active @endif" href="{{ route('admin.siswa.index') }}">Akun siswa</a>
        <a class="side-link @if (request()->routeIs('admin.kategori.*')) active @endif" href="{{ route('admin.kategori.index') }}">Kategori</a>
        <a class="side-link @if (request()->routeIs('admin.teknologi.*')) active @endif" href="{{ route('admin.teknologi.index') }}">Teknologi</a>
        <div class="side-label">Lainnya</div>
        <a class="side-link" href="{{ url('/') }}" target="_blank" rel="noopener">Lihat website publik</a>
        <div class="side-foot">
            <div class="small" style="margin-bottom:.75rem"><strong>{{ auth('admin')->user()->nama_lengkap }}</strong><br><span class="muted">{{ ucfirst(auth('admin')->user()->role) }}</span></div>
            <form method="POST" action="{{ route('admin.logout') }}">@csrf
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
