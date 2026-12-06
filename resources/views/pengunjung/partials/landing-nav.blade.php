{{--
    Navbar gaya landing (Figma) untuk halaman pengunjung selain beranda.
    Pakai: @include('pengunjung.partials.landing-nav', ['aktif' => 'galeri'])
--}}
@php
    $aktif = $aktif ?? '';
    $beranda = route('home');
    $linkMasuk = Route::has('siswa.login') ? route('siswa.login') : $beranda;
    $linkDaftar = Route::has('siswa.register') ? route('siswa.register') : $linkMasuk;
    $menu = [
        'beranda'  => ['Beranda', $beranda],
        'tentang'  => ['Tentang', $beranda . '#tentang'],
        'kategori' => ['Kategori Karya', $beranda . '#kategori'],
        'galeri'   => ['Galeri Karya', route('galeri.index')],
        'ulasan'   => ['Ulasan', $beranda . '#ulasan'],
    ];
@endphp
<header class="nav-landing" id="navLanding">
    <a href="{{ $beranda }}" class="logo">
        <img src="{{ asset('img/logo.png') }}" alt="Projects Studio"
             onerror="this.replaceWith(Object.assign(document.createElement('span'),{textContent:'Projects Studio'}))">
    </a>

    <nav class="nav-menu" id="navMenu" aria-label="Menu utama">
        @foreach ($menu as $kunci => $item)
            <a href="{{ $item[1] }}" @class(['nav-item', 'aktif' => $aktif === $kunci])>{{ $item[0] }}</a>
        @endforeach
        <a href="{{ $linkDaftar }}" class="nav-item nav-daftar-mobile">Daftar</a>
    </nav>

    <div class="nav-aksi">
        @if (auth('siswa')->check() && Route::has('siswa.dashboard'))
            <a href="{{ route('siswa.dashboard') }}" class="tombol-masuk">Dashboard</a>
        @else
            <a href="{{ $linkDaftar }}" class="tombol-putih">Daftar</a>
            <a href="{{ $linkMasuk }}" class="tombol-masuk">Masuk</a>
        @endif
        <button type="button" class="nav-toggle" id="navToggle" aria-label="Buka menu" aria-expanded="false" aria-controls="navMenu">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>
