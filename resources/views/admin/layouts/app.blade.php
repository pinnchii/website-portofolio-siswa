<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') · Projects Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @stack('head')
</head>
<body class="admin-app">
@php
    $admin = auth('admin')->user();
    $jumlahPending = \App\Models\Proyek::where('status_proyek', 'pending')->count();
    $namaAdmin = $admin?->nama_lengkap ?? 'Admin';
    $inisialAdmin = strtoupper(collect(preg_split('/\s+/', trim($namaAdmin)))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode(''));
    $menu = [
        ['admin.dashboard', 'admin.dashboard', 'Dasbor', '<rect x="3" y="3" width="7" height="9" rx="2"/><rect x="14" y="3" width="7" height="5" rx="2"/><rect x="14" y="12" width="7" height="9" rx="2"/><rect x="3" y="16" width="7" height="5" rx="2"/>'],
        ['admin.proyek.index', 'admin.proyek.*', 'Karya Siswa', '<path d="M4 4h16v12H4z"/><path d="M8 20h8M12 16v4"/>'],
        ['admin.kategori.index', 'admin.kategori.*', 'Kategori', '<path d="M3 7l9-4 9 4-9 4-9-4z"/><path d="M3 12l9 4 9-4M3 17l9 4 9-4"/>'],
        ['admin.komentar.index', 'admin.komentar.*', 'Komentar', '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/>'],
        ['admin.siswa.index', 'admin.siswa.*', 'Profil Siswa', '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>'],
        ['admin.testimoni.index', 'admin.testimoni.*', 'Testimoni', '<path d="M12 3l2.6 5.6 6 .7-4.5 4.1 1.2 6-5.3-3-5.3 3 1.2-6L3.4 9.3l6-.7z"/>'],
        ['admin.teknologi.index', 'admin.teknologi.*', 'Teknologi', '<path d="M8 6l-6 6 6 6M16 6l6 6-6 6"/>'],
    ];
@endphp

<div class="admin-kerangka">
    {{-- ===================== SIDEBAR ===================== --}}
    <aside class="admin-sidebar" id="adminSidebar" aria-label="Menu admin">
        <a href="{{ route('admin.dashboard') }}" class="admin-logo">
            <span class="logo-tanda">P</span>
            <span>Projects Studio</span>
        </a>

        <nav class="admin-menu">
            @foreach ($menu as $m)
                @if (Route::has($m[0]))
                    <a href="{{ route($m[0]) }}" @class(['menu-item', 'aktif' => request()->routeIs($m[1])])>
                        <svg viewBox="0 0 24 24" aria-hidden="true">{!! $m[3] !!}</svg>
                        <span>{{ $m[2] }}</span>
                        @if ($m[0] === 'admin.proyek.index' && $jumlahPending)
                            <span class="menu-angka" title="Karya menunggu verifikasi">{{ $jumlahPending }}</span>
                        @endif
                    </a>
                @endif
            @endforeach
        </nav>

        <div class="admin-sidebar-bawah">
            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="menu-item">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 3h7v7M10 14L21 3M21 14v5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5"/></svg>
                <span>Lihat Website</span>
            </a>
            <form method="POST" action="{{ route('admin.logout') }}">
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
                <h1>@yield('judul', 'Dasbor')</h1>
                @hasSection('subjudul')<p>@yield('subjudul')</p>@endif
            </div>
            <div class="admin-topbar-aksi">
                <a href="{{ route('admin.proyek.index') }}" class="ikon-bulat" aria-label="Cari karya">
                    <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
                </a>
                <a href="{{ route('admin.proyek.index', ['status' => 'pending']) }}" class="ikon-bulat" aria-label="Karya menunggu verifikasi">
                    <svg viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.7 21a2 2 0 0 1-3.4 0"/></svg>
                    @if ($jumlahPending)<span class="titik-notif"></span>@endif
                </a>
                <div class="admin-profil">
                    <span class="admin-avatar">{{ $inisialAdmin }}</span>
                    <span class="admin-profil-teks">
                        <b>{{ $namaAdmin }}</b>
                        <small>{{ ucfirst($admin?->role ?? 'Admin') }}</small>
                    </span>
                </div>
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

        // Notifikasi hilang sendiri setelah 5 detik
        document.querySelectorAll('.notif-sukses').forEach(function (n) {
            setTimeout(function () { n.classList.add('hilang'); }, 5000);
        });
    })();
</script>
@stack('scripts')
</body>
</html>
