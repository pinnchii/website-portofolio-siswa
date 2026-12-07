<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Siswa') · Projects Studio</title>
    <link rel="icon" href="{{ asset('img/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/form-panel.css') }}">
    @stack('head')
</head>
<body class="admin-app">
@php
    $saya = auth('siswa')->user();
    $menu = [
        ['siswa.dashboard', 'siswa.dashboard', 'Dashboard', '<rect x="3" y="3" width="7" height="9" rx="2"/><rect x="14" y="3" width="7" height="5" rx="2"/><rect x="14" y="12" width="7" height="9" rx="2"/><rect x="3" y="16" width="7" height="5" rx="2"/>'],
        ['siswa.proyek.index', 'siswa.proyek.index|siswa.proyek.edit', 'Karya Saya', '<path d="M4 4h16v12H4z"/><path d="M8 20h8M12 16v4"/>'],
        ['siswa.proyek.create', 'siswa.proyek.create', 'Tambah Karya', '<circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/>'],
        ['siswa.profil', 'siswa.profil', 'Profil Saya', '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>'],
    ];
    $pending = $saya->proyek()->where('status_proyek', 'pending')->count();
@endphp

<div class="admin-kerangka">
    {{-- ===================== SIDEBAR ===================== --}}
    <aside class="admin-sidebar" id="adminSidebar" aria-label="Menu siswa">
        <a href="{{ route('siswa.dashboard') }}" class="admin-logo">
            <span class="logo-tanda">P</span>
            <span>Projects Studio</span>
        </a>

        <nav class="admin-menu">
            @foreach ($menu as $m)
                <a href="{{ route($m[0]) }}" @class(['menu-item', 'aktif' => request()->routeIs(...explode('|', $m[1]))])>
                    <svg viewBox="0 0 24 24" aria-hidden="true">{!! $m[3] !!}</svg>
                    <span>{{ $m[2] }}</span>
                    @if ($m[0] === 'siswa.proyek.index' && $pending)
                        <span class="menu-angka" title="Karya menunggu persetujuan admin">{{ $pending }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="admin-sidebar-bawah">
            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="menu-item">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 3h7v7M10 14L21 3M21 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5"/></svg>
                <span>Lihat Website</span>
            </a>
            <form method="POST" action="{{ route('siswa.logout') }}">
                @csrf
                <button type="submit" class="menu-item menu-keluar">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>
    <div class="admin-tirai" id="adminTirai"></div>

    {{-- ===================== ISI ===================== --}}
    <div class="admin-isi">
        <header class="admin-topbar">
            <button type="button" class="admin-hamburger" id="adminHamburger" aria-label="Buka menu" aria-controls="adminSidebar" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
            <div class="admin-judul">
                <h1>@yield('judul', 'Dashboard')</h1>
                @hasSection('subjudul')<p>@yield('subjudul')</p>@endif
            </div>
            <div class="admin-topbar-aksi">
                <a href="{{ route('siswa.proyek.create') }}" class="tombol-pink" style="padding:9px 18px">+ Karya</a>
                <a href="{{ route('siswa.profil') }}" class="admin-profil">
                    <span class="admin-avatar" style="overflow:hidden">
                        @if ($saya->foto_url)<img src="{{ $saya->foto_url }}" alt="" style="width:100%;height:100%;object-fit:cover">@else{{ $saya->inisial }}@endif
                    </span>
                    <span class="admin-profil-teks">
                        <b>{{ $saya->nama_lengkap }}</b>
                        <small>{{ $saya->kelas ?: 'Siswa' }}</small>
                    </span>
                </a>
            </div>
        </header>

        <main class="admin-konten">
            @if (session('success'))
                <div class="notif notif-sukses" role="status">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="notif notif-gagal" role="alert">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="notif notif-gagal" role="alert">
                    <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="{{ asset('js/base.js') }}"></script>
<script>
    (function () {
        var sidebar = document.getElementById('adminSidebar');
        var tirai = document.getElementById('adminTirai');
        var tombol = document.getElementById('adminHamburger');
        function atur(buka) {
            sidebar.classList.toggle('buka', buka);
            tirai.classList.toggle('buka', buka);
            tombol.setAttribute('aria-expanded', buka ? 'true' : 'false');
        }
        tombol.addEventListener('click', function () { atur(!sidebar.classList.contains('buka')); });
        tirai.addEventListener('click', function () { atur(false); });
        document.querySelectorAll('.notif-sukses').forEach(function (n) {
            setTimeout(function () { n.classList.add('hilang'); }, 5000);
        });
    })();
</script>
@stack('scripts')
</body>
</html>
