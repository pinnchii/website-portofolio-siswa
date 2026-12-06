
@extends('pengunjung.layouts.app')
@section('title', 'Beranda')

{{-- Penanda: layout tidak menampilkan header/footer bawaan & pengunjung.css --}}
@section('halaman_landing', '1')

@push('head')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Nunito:wght@600;700;800&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v=3">
@endpush

@php
    // ====== AKUN SOSIAL MEDIA & KONTAK ======
    $sosial = [
        'instagram' => 'https://instagram.com/',
        'youtube'   => 'https://youtube.com/',
        'linkedin'  => 'https://linkedin.com/',
    ];

    // Kelompokkan nama kategori dari database ke 4 gaya kartu di Figma
    $kunciKategori = function (?string $nama): string {
        $n = strtolower($nama ?? '');

        return match (true) {
            str_contains($n, 'mobile') || str_contains($n, 'android') => 'mobile',
            str_contains($n, 'game') => 'game',
            (bool) preg_match('/\bui\b|ui\/ux|desain|design/', $n) => 'ui',
            default => 'web',
        };
    };

    $kategoriDari = fn (string $k) => $kategori->filter(
        fn ($x) => $kunciKategori($x->nama_kategori) === $k
    );

    $jumlahKategori = fn (string $k) => (int) $kategoriDari($k)->sum('proyek_count');

    $linkKategori = function (string $k) use ($kategoriDari) {
        $pertama = $kategoriDari($k)->first();

        return $pertama
            ? route('galeri.index', ['kategori' => $pertama->id_kategori])
            : route('galeri.index');
    };

    $angka = fn ($n) => number_format((int) $n, 0, ',', '.');

    $inisial = fn (?string $nama) => strtoupper(
        collect(preg_split('/\s+/', trim($nama ?? '')))
            ->take(2)
            ->map(fn ($w) => mb_substr($w, 0, 1))
            ->implode('')
    );

    // Tujuan tombol autentikasi siswa
    // Tidak menggunakan fallback ke beranda atau dashboard.
    $linkMasuk = route('siswa.login');
    $linkDaftar = route('siswa.register');

    $tematik = [
        'web' => 'thumb-web',
        'mobile' => 'thumb-mobile',
        'ui' => 'thumb-ui',
        'game' => 'thumb-game'
    ];

    // Ulasan contoh tampil bila belum ada testimoni berstatus Tampil
    $contohUlasan = [
        [
            'nama' => 'Riki Dwi',
            'peran' => 'Siswa',
            'isi' => 'Tampilan portofolionya rapi banget dan bikin karya siswa jadi jauh lebih mudah dipamerkan.'
        ],
        [
            'nama' => 'Nadia Putri',
            'peran' => 'Siswa',
            'isi' => 'Proses kurasi dan feedback-nya sangat membantu untuk menyempurnakan proyek sebelum ditampilkan ke publik.'
        ],
        [
            'nama' => 'Fajar Ramadhan',
            'peran' => 'Siswa',
            'isi' => 'Senang bisa melihat beragam karya website, mobile, dan desain dari teman-teman dalam satu tempat.'
        ],
    ];

    $kartuUlasan = $testimoni->isNotEmpty()
        ? $testimoni->map(fn ($t) => [
            'nama' => $t->nama,
            'peran' => $t->id_siswa ? 'Siswa' : 'Pengunjung',
            'isi' => $t->isi_testimoni,
            'foto' => $t->siswa?->foto_url,
        ])->all()
        : $contohUlasan;
@endphp

@section('content')
<div class="landing">

    {{-- ===================== NAVBAR ===================== --}}
    <header class="nav-landing" id="navLanding">

        {{-- LOGO --}}
        <a href="#beranda" class="logo" aria-label="Projects Studio">
            <img
                src="{{ asset('img/logo.png') }}"
                alt="Projects Studio"
                onerror="this.replaceWith(Object.assign(document.createElement('span'), {textContent: 'Projects Studio'}))"
            >
        </a>

        {{-- MENU NAVIGASI --}}
        <nav class="nav-menu" id="navMenu" aria-label="Menu utama">
            <a href="#beranda" class="nav-item aktif">Beranda</a>
            <a href="#tentang" class="nav-item">Tentang</a>
            <a href="#kategori" class="nav-item">Kategori Karya</a>
            <a href="#galeri" class="nav-item">Galeri Karya</a>

            {{-- Daftar khusus tampilan mobile --}}
            <a href="{{ $linkDaftar }}" class="nav-item nav-daftar-mobile">
                Daftar
            </a>
        </nav>

        {{-- TOMBOL AKSI NAVBAR --}}
        <div class="nav-aksi">

            {{-- Tombol Daftar --}}
            <a href="{{ $linkDaftar }}" class="tombol-putih">
                Daftar
            </a>

            {{-- Tombol Masuk --}}
            <a href="{{ $linkMasuk }}" class="tombol-masuk">
                Masuk
            </a>

            {{-- Tombol hamburger untuk mobile --}}
            <button
                class="nav-toggle"
                id="navToggle"
                type="button"
                aria-label="Buka menu"
                aria-expanded="false"
                aria-controls="navMenu"
            >
                <span></span>
                <span></span>
                <span></span>
            </button>

        </div>
    </header>

    {{-- ===================== HERO ===================== --}}
    <section id="beranda" class="hero">
        <div class="hero-body">

            <div class="hero-kiri">
                <h1>Mulai Tunjukkan<br>Karya, Buka Jalan<br>Karier</h1>

                <p>
                    Eksplorasi ribuan karya inovatif siswa. Bangun reputasi
                    kreatif yang terhubung dengan industri, dan kelola
                    portofolio dalam satu ruang terpadu.
                </p>

                <form class="hero-cari" method="GET" action="{{ route('galeri.index') }}" role="search">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="M20 20l-4-4"/>
                    </svg>

                    <label class="sr-only" for="cari-hero">
                        Cari karya atau siswa
                    </label>

                    <input
                        id="cari-hero"
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari inspirasi karya ..."
                    >

                    <button type="submit">Jelajahi Karya</button>
                </form>
            </div>

            <div class="hero-kanan">
                <svg class="hero-garis" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M74 66 V92 H27"/>
                </svg>

                <div class="hero-box">
                    <img
                        src="{{ asset('img/hero-ilus-1.png') }}"
                        alt="Ilustrasi Projects Studio"
                        onerror="this.style.display='none'"
                    >
                </div>

                <img
                    class="hero-chat"
                    src="{{ asset('img/hero-ilus-2.png') }}"
                    alt=""
                    aria-hidden="true"
                    onerror="this.style.display='none'"
                >

                <div class="kartu-hero kartu-atas">
                    <div class="kartu-judul">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ec4899" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0V4z"/>
                            <path d="M7 6H4v2a3 3 0 0 0 3 3M17 6h3v2a3 3 0 0 1-3 3"/>
                        </svg>
                        <strong>#1</strong>
                    </div>
                    <span>Dipercaya oleh<br>Ratusan Siswa</span>
                </div>

                <div class="kartu-hero kartu-bawah">
                    <strong>{{ $angka($statistik['siswa']) }}</strong>
                    <span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="9" cy="8" r="4"/>
                            <path d="M2 21v-1a6 6 0 0 1 12 0v1M16 3a4 4 0 0 1 0 8M22 21v-1a6 6 0 0 0-4-5.6"/>
                        </svg>
                        Pengguna Aktif
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== TENTANG ===================== --}}
    <section id="tentang" class="tentang">
        <div class="tentang-kiri reveal">
            <span class="pill">Tentang Projects Studio</span>

            <h2>
                Wadah Pembuktian Talenta<br>
                Digital <span class="teks-pink">Siswa</span>
            </h2>

            <p>
                Projects Studio didirikan untuk menjembatani kreativitas siswa SMK
                Rekayasa Perangkat Lunak dengan standar industri modern. Kami percaya
                setiap baris kode, prototipe desain, dan produk yang dihasilkan layak
                mendapatkan panggung profesional yang terkurasi.
            </p>

            <div class="stat-grid">
                <div class="stat-kartu">
                    <strong class="teks-pink">{{ $angka($statistik['karya']) }}</strong>
                    <span>Karya Terbit</span>
                </div>

                <div class="stat-kartu">
                    <strong class="teks-pink">{{ $angka($statistik['siswa']) }}</strong>
                    <span>Siswa Aktif</span>
                </div>

                <div class="stat-kartu">
                    <strong class="teks-hijau">{{ $angka($statistik['dilihat']) }}</strong>
                    <span>Kali Dilihat</span>
                </div>
            </div>
        </div>

        <div class="tentang-kanan reveal reveal-2">
            <div class="panel-penilaian">
                <h3>Penilaian &amp; Validasi Karya</h3>
                <p class="sub">Penilaian karya dan validasi karya siswa.</p>

                <div class="item-penilaian item-pink">
                    <span class="centang"></span>
                    <div>
                        <strong>Showcase Inovasi</strong>
                        <p>
                            Siswa dapat menampilkan ide dan teknologi yang
                            dikembangkan melalui karya.
                        </p>
                    </div>
                </div>

                <div class="item-penilaian">
                    <span class="centang"></span>
                    <div>
                        <strong>Persiapan Karier</strong>
                        <p>
                            Membantu siswa untuk mempersiapkan portofolio
                            guna memasuki dunia kerja.
                        </p>
                    </div>
                </div>

                <div class="item-penilaian item-pink">
                    <span class="centang"></span>
                    <div>
                        <strong>Feedback Karya</strong>
                        <p>
                            Pengunjung memberikan motivasi, feedback,
                            dan juga dukungan untuk siswa.
                        </p>
                    </div>
                </div>

                <div class="panel-footer">
                    <span class="hijau-titik">
                        {{ $angka($statistik['karya']) }} Karya Lolos Penilaian
                    </span>
                    <span>{{ date('Y') }}</span>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== KATEGORI ===================== --}}
    <section id="kategori" class="kategori">
        <div class="sec-head reveal">
            <span class="pill">Kategori Karya Siswa</span>
            <h2>Ragam Bidang Spesialisasi Teknologi</h2>
            <p>
                Karya dirancang dan dikembangkan sesuai minat spesialisasi
                industri digital terkini.
            </p>
        </div>

        <div class="kat-grid">

            <a href="{{ $linkKategori('web') }}" class="kat-card kat-web reveal">
                <span class="kat-ikon">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>
                    </svg>
                </span>

                <div class="kat-judul">
                    <h3>Web Development</h3>
                    <span class="badge badge-biru">{{ $angka($jumlahKategori('web')) }} Karya</span>
                </div>

                <p>
                    Aplikasi berbasis web modern dengan arsitektur tangguh,
                    terintegrasi basis data, dan antarmuka responsif.
                </p>

                <div class="tags tags-biru tags-bawah">
                    <span>Fullstack</span>
                    <span>Laravel</span>
                    <span>React</span>
                    <span>Tailwind</span>
                </div>
            </a>

            <a href="{{ $linkKategori('mobile') }}" class="kat-card kat-mobile reveal reveal-2">
                <span class="kat-ikon">
                    <svg viewBox="0 0 24 24">
                        <rect x="7" y="2" width="10" height="20" rx="2"/>
                        <path d="M11 18h2"/>
                    </svg>
                </span>

                <div class="kat-judul">
                    <h3>Mobile Apps</h3>
                    <span class="badge badge-ungu">{{ $angka($jumlahKategori('mobile')) }} Karya</span>
                </div>

                <p>
                    Pengembangan aplikasi mobile multi-platform yang intuitif,
                    cepat, dan siap digunakan pengguna Android maupun iOS.
                </p>

                <div class="tags tags-ungu">
                    <span>Flutter</span>
                    <span>Kotlin</span>
                    <span>React Native</span>
                </div>
            </a>

            <div class="kat-bawah">

                <a href="{{ $linkKategori('game') }}" class="kat-card kat-game reveal">
                    <span class="kat-ikon">
                        <svg viewBox="0 0 24 24">
                            <rect x="2" y="6" width="20" height="12" rx="4"/>
                            <path d="M6 12h4M8 10v4"/>
                            <circle cx="16" cy="11" r=".8"/>
                            <circle cx="18" cy="13" r=".8"/>
                        </svg>
                    </span>

                    <div class="kat-judul">
                        <h3>Game Development</h3>
                        <span class="badge badge-pink">{{ $angka($jumlahKategori('game')) }} Karya</span>
                    </div>

                    <p>
                        Karya permainan edukasi dan petualangan interaktif
                        dengan mekanik seru serta visual aset kreatif siswa.
                    </p>

                    <div class="tags tags-pink tags-bawah">
                        <span>Unity</span>
                        <span>Godot</span>
                        <span>2D/3D Assets</span>
                    </div>
                </a>

                <a href="{{ $linkKategori('ui') }}" class="kat-card kat-ui reveal reveal-2">
                    <span class="kat-ikon">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="3.5"/>
                            <path d="M5 20a7 7 0 0 1 14 0"/>
                        </svg>
                    </span>

                    <div class="kat-judul">
                        <h3>UI/UX Design</h3>
                        <span class="badge badge-kuning">{{ $angka($jumlahKategori('ui')) }} Karya</span>
                    </div>

                    <p>
                        Eksplorasi estetika dan fungsionalitas melalui riset pengguna,
                        wireframing, serta sistem desain interaktif.
                    </p>

                    <div class="tags tags-kuning tags-bawah">
                        <span>Design System</span>
                        <span>Figma Prototype</span>
                        <span>Wireframing</span>
                    </div>
                </a>

            </div>
        </div>
    </section>

    {{-- ===================== GALERI ===================== --}}
    <section id="galeri" class="galeri">
        <div class="galeri-head reveal">
            <div>
                <span class="pill">Galeri Unggulan</span>
                <h2>Karya Terbaru Pilihan Siswa</h2>
                <p>
                    Jelajahi inovasi digital dan desain terbaik yang telah
                    diselesaikan oleh para siswa.
                </p>
            </div>

            <div class="filter-pills" id="filterGaleri" role="group" aria-label="Filter kategori karya">
                <button type="button" class="aktif" data-filter="semua" aria-pressed="true">Semua</button>
                <button type="button" data-filter="web" aria-pressed="false">Web Dev</button>
                <button type="button" data-filter="mobile" aria-pressed="false">Mobile Apps</button>
                <button type="button" data-filter="ui" aria-pressed="false">UI/UX Design</button>
                <button type="button" data-filter="game" aria-pressed="false">Game Dev</button>
            </div>
        </div>

        <div class="galeri-grid">
            @foreach ($terbaru as $proyek)
                @php
                    $k = $kunciKategori($proyek->kategori?->nama_kategori);
                @endphp

                <article
                    class="kartu-karya reveal {{ ['', 'reveal-2', 'reveal-3'][$loop->index % 3] }}"
                    data-kategori="{{ $k }}"
                >
                    <div class="karya-thumb {{ $tematik[$k] }}">
                        <img
                            class="karya-gambar"
                            src="{{ $proyek->thumbnail_url }}"
                            alt=""
                            loading="lazy"
                            onerror="this.remove()"
                        >

                        <button type="button" class="btn-suka" aria-label="Sukai karya">
                            <svg viewBox="0 0 24 24">
                                <path d="M20.8 5.6a5.5 5.5 0 0 0-7.8 0L12 6.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 22l8.8-8.6a5.5 5.5 0 0 0 0-7.8z"/>
                            </svg>
                        </button>

                        @if ($proyek->kategori)
                            <span class="badge-thumb {{ in_array($k, ['mobile', 'ui']) ? 'ungu' : '' }}">
                                {{ $proyek->kategori->nama_kategori }}
                            </span>
                        @endif
                    </div>

                    <div class="karya-isi">
                        <h3>
                            <a href="{{ route('proyek.show', $proyek) }}">
                                {{ $proyek->judul_proyek }}
                            </a>
                        </h3>

                        <p class="deskripsi">
                            {{ str($proyek->deskripsi)->limit(120) }}
                        </p>

                        @if ($proyek->teknologi->isNotEmpty())
                            <div class="tags">
                                @foreach ($proyek->teknologi->take(2) as $t)
                                    <span>{{ $t->nama_teknologi }}</span>
                                @endforeach
                            </div>
                        @endif

                        @if ($proyek->siswa)
                            <a href="{{ route('profil.show', $proyek->siswa) }}" class="karya-penulis">
                                <span class="avatar-kecil">
                                    @if ($proyek->siswa->foto_url)
                                        <img src="{{ $proyek->siswa->foto_url }}" alt="">
                                    @else
                                        {{ $proyek->siswa->inisial }}
                                    @endif
                                </span>

                                <span>
                                    <b>{{ $proyek->siswa->nama_lengkap }}</b>
                                    <span class="role">• Siswa RPL</span>
                                </span>
                            </a>
                        @endif

                        <div class="karya-meta">
                            <div class="stat">
                                <span>
                                    <svg viewBox="0 0 24 24">
                                        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    {{ $angka($proyek->jumlah_view) }} Dilihat
                                </span>
                            </div>

                            <a href="{{ route('proyek.show', $proyek) }}">
                                Lihat Detail →
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <p class="galeri-kosong" id="galeriKosong" @if ($terbaru->isNotEmpty()) hidden @endif>
            @if ($terbaru->isEmpty())
                Belum ada karya yang tampil. Karya muncul setelah disetujui admin.
            @else
                Belum ada karya pada kategori ini.
            @endif
        </p>

        <div class="galeri-cta reveal">
            <a href="{{ route('galeri.index') }}" class="tombol-utama">
                Eksplorasi Semua Karya →
            </a>
        </div>
    </section>

    {{-- ===================== ULASAN ===================== --}}
    <section id="ulasan" class="ulasan-wrap">
        <div class="ulasan">

            <div class="ulasan-kiri reveal">
                <span class="bintang">★ ✦</span>

                <h2>
                    Apa Kata Mereka<br>
                    <span class="teks-pink">Tentang Projects Studio</span>
                </h2>

                <p>
                    Siswa, guru pembimbing, dan mitra industri berbagi pengalaman
                    serta apresiasi terhadap portofolio digital yang telah
                    terkurasi rapi di Projects Studio.
                </p>

                <div class="ulasan-aksi">
                    <a href="{{ route('galeri.index') }}" class="tombol-utama">
                        Lihat Semua →
                    </a>

                    <button type="button" class="tombol-garis-pink" id="bukaUlasan">
                        Tulis Ulasan
                    </button>
                </div>

                @if (session('success'))
                    <div class="ulasan-info" role="status">
                        {{ session('success') }}
                    </div>
                @endif
            </div>

            <div class="ulasan-kanan">
                @foreach ($kartuUlasan as $u)
                    <div class="kartu-testi {{ $loop->index === 1 ? 'kartu-testi-sorot' : '' }} reveal {{ ['', 'reveal-2', 'reveal-3'][$loop->index % 3] }}">
                        <span class="avatar-testi">
                            @if (! empty($u['foto']))
                                <img src="{{ $u['foto'] }}" alt="">
                            @else
                                {{ $inisial($u['nama']) }}
                            @endif
                        </span>

                        <div>
                            <strong>{{ $u['nama'] }}</strong>
                            <span>{{ $u['peran'] }}</span>
                            <p>&ldquo;{{ $u['isi'] }}&rdquo;</p>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>

        {{-- FORM TULIS ULASAN --}}
        <dialog class="dialog-ulasan" id="dialogUlasan" aria-labelledby="judulUlasan">
            <form method="POST" action="{{ route('testimoni.store') }}">
                @csrf

                <div class="du-kepala">
                    <h3 id="judulUlasan">Tulis Ulasan</h3>
                    <button type="button" class="du-tutup" data-tutup aria-label="Tutup">
                        &times;
                    </button>
                </div>

                @if ($errors->any())
                    <div class="du-error" role="alert">
                        <ul>
                            @foreach ($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (auth('siswa')->check())
                    <p class="du-sebagai">
                        Mengulas sebagai
                        <b>{{ auth('siswa')->user()->nama_lengkap }}</b>
                    </p>
                @else
                    <div class="du-isian">
                        <label for="du_nama">Nama</label>
                        <input
                            id="du_nama"
                            name="nama"
                            value="{{ old('nama') }}"
                            maxlength="100"
                            required
                            placeholder="Nama kamu"
                        >
                    </div>
                @endif

                <div class="du-isian">
                    <span class="du-label">Rating</span>

                    <div class="du-bintang">
                        @for ($i = 5; $i >= 1; $i--)
                            <input
                                type="radio"
                                name="rating"
                                id="rt{{ $i }}"
                                value="{{ $i }}"
                                @checked((int) old('rating', 5) === $i)
                                required
                            >
                            <label for="rt{{ $i }}" title="{{ $i }} bintang">★</label>
                        @endfor
                    </div>
                </div>

                <div class="du-isian">
                    <label for="du_isi">Ulasan</label>
                    <textarea
                        id="du_isi"
                        name="isi_testimoni"
                        rows="4"
                        minlength="5"
                        maxlength="500"
                        required
                        placeholder="Ceritakan pengalamanmu ..."
                    >{{ old('isi_testimoni') }}</textarea>
                </div>

                <div class="du-aksi">
                    <button type="button" class="tombol-garis-pink" data-tutup>
                        Batal
                    </button>

                    <button type="submit" class="tombol-utama">
                        Kirim Ulasan
                    </button>
                </div>
            </form>
        </dialog>
    </section>

    {{-- ===================== FOOTER ===================== --}}
    <footer class="footer">

        <div class="footer-cta reveal">
            <div>
                <h2>Wujudkan &amp; Pamerkan Karya<br>Terbaik Siswa.</h2>
                <p>
                    Platform terintegrasi untuk eksplorasi dan apresiasi karya siswa.
                </p>
            </div>

            <div class="cta-email">
                <span>Tetap Terhubung dengan Kami!</span>

                <form id="formEmail">
                    <input
                        type="email"
                        placeholder="Masukkan email Anda"
                        aria-label="Email"
                        required
                    >
                    <button type="submit">Kirim</button>
                </form>
            </div>
        </div>

        <div class="garis-hatch"></div>

        <div class="footer-kolom reveal">

            <div>
                <h4>Informasi Kontak</h4>

                <div class="kontak-item">
                    <span class="ikon-bulat">
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="M3 7l9 6 9-6"/>
                        </svg>
                    </span>
                    projectsstudio@gmail.com
                </div>

                <div class="kontak-item">
                    <span class="ikon-bulat">
                        <svg viewBox="0 0 24 24">
                            <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>
                        </svg>
                    </span>
                    +62 812-3456-7890
                </div>
            </div>

            <div>
                <h4>Tentang</h4>
                <a href="#tentang">Tentang Platform</a>
                <a href="#tentang">Penilaian dan Validasi</a>
            </div>

            <div>
                <h4>Karya &amp; Galeri</h4>
                <a href="{{ route('galeri.index') }}">Semua Karya</a>
                <a href="{{ route('profil.index') }}">Profil Siswa</a>
            </div>

            <div>
                <h4>Ikuti Kami</h4>

                <div class="sosial">
                    <a href="{{ $sosial['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram">
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="3" width="18" height="18" rx="5"/>
                            <circle cx="12" cy="12" r="4"/>
                            <circle cx="17.5" cy="6.5" r=".6"/>
                        </svg>
                    </a>

                    <a href="{{ $sosial['youtube'] }}" target="_blank" rel="noopener" aria-label="YouTube">
                        <svg viewBox="0 0 24 24">
                            <rect x="2" y="5" width="20" height="14" rx="4"/>
                            <path d="M10 9l5 3-5 3z"/>
                        </svg>
                    </a>

                    <a href="{{ $sosial['linkedin'] }}" target="_blank" rel="noopener" aria-label="LinkedIn">
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="3" width="18" height="18" rx="3"/>
                            <path d="M8 11v5M8 8v.01M12 16v-5M12 13a2.5 2.5 0 0 1 5 0v3"/>
                        </svg>
                    </a>
                </div>
            </div>

        </div>

        <div class="garis-hatch"></div>

        <div class="footer-bawah">
            <span>
                &copy; {{ date('Y') }} Projects Studio · Kelompok 5 XII RPL
            </span>

            <nav>
                @if (Route::has('admin.login'))
                    <a href="{{ route('admin.login') }}">Admin</a>
                @endif

                <a href="{{ $linkMasuk }}">Masuk Siswa</a>
            </nav>
        </div>
    </footer>

</div>

{{-- ===================== JAVASCRIPT ===================== --}}
<script>
    document.documentElement.classList.add('js');

    (function () {

        /* ---- Animasi muncul saat digulir ---- */
        var els = document.querySelectorAll('.landing .reveal');

        if (!('IntersectionObserver' in window)) {
            els.forEach(function (el) {
                el.classList.add('show');
            });
        } else {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) {
                    if (en.isIntersecting) {
                        en.target.classList.add('show');
                        io.unobserve(en.target);
                    }
                });
            }, { threshold: 0.12 });

            els.forEach(function (el) {
                io.observe(el);
            });
        }

        /* ---- Navbar: efek scroll + menu aktif ---- */
        var nav = document.getElementById('navLanding');
        var navMenu = document.getElementById('navMenu');
        var toggle = document.getElementById('navToggle');

        var links = document.querySelectorAll(
            '.nav-menu .nav-item[href^="#"]'
        );

        var ids = [
            'beranda',
            'tentang',
            'kategori',
            'galeri',
            'ulasan'
        ];

        var sections = ids.map(function (id) {
            return document.getElementById(id);
        });

        function setAktif(id) {
            links.forEach(function (a) {
                a.classList.toggle(
                    'aktif',
                    a.getAttribute('href') === '#' + id
                );
            });
        }

        function onScroll() {
            if (!nav) return;

            nav.classList.toggle(
                'scrolled',
                window.scrollY > 40
            );

            var garis = window.scrollY + window.innerHeight * 0.4;
            var aktif = ids[0];

            sections.forEach(function (sec, i) {
                if (!sec) return;

                if (
                    sec.getBoundingClientRect().top + window.scrollY <= garis
                ) {
                    aktif = ids[i];
                }
            });

            if (
                window.innerHeight + window.scrollY >=
                document.documentElement.scrollHeight - 4
            ) {
                aktif = 'ulasan';
            }

            setAktif(aktif);
        }

        var ticking = false;

        window.addEventListener('scroll', function () {
            if (ticking) return;

            ticking = true;

            requestAnimationFrame(function () {
                onScroll();
                ticking = false;
            });
        }, { passive: true });

        window.addEventListener('resize', onScroll);

        onScroll();

        /* ---- Menu hamburger ---- */
        function tutupMenu() {
            if (!nav || !navMenu) return;

            nav.classList.remove('buka');

            if (toggle) {
                toggle.setAttribute('aria-expanded', 'false');
                toggle.setAttribute('aria-label', 'Buka menu');
            }
        }

        if (toggle && nav && navMenu) {

            toggle.addEventListener('click', function (e) {
                e.stopPropagation();

                var buka = nav.classList.toggle('buka');

                toggle.setAttribute(
                    'aria-expanded',
                    buka ? 'true' : 'false'
                );

                toggle.setAttribute(
                    'aria-label',
                    buka ? 'Tutup menu' : 'Buka menu'
                );
            });

            document.addEventListener('click', function (e) {
                if (
                    !navMenu.contains(e.target) &&
                    !toggle.contains(e.target)
                ) {
                    tutupMenu();
                }
            });

            navMenu.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    tutupMenu();
                });
            });
        }

        /* ---- Scroll halus untuk link #section ---- */
        document.querySelectorAll('.landing a[href^="#"]').forEach(function (a) {
            a.addEventListener('click', function (e) {
                var id = a.getAttribute('href').slice(1);
                var target = id ? document.getElementById(id) : null;

                if (!target) return;

                e.preventDefault();

                tutupMenu();

                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });

                history.replaceState(null, '', '#' + id);
            });
        });

        /* ---- Filter galeri ---- */
        var tombol = document.querySelectorAll('#filterGaleri button');
        var kartu = document.querySelectorAll('#galeri .kartu-karya');
        var kosong = document.getElementById('galeriKosong');

        tombol.forEach(function (b) {
            b.addEventListener('click', function () {
                var f = b.getAttribute('data-filter');
                var jumlah = 0;

                tombol.forEach(function (x) {
                    x.classList.toggle('aktif', x === b);

                    x.setAttribute(
                        'aria-pressed',
                        x === b ? 'true' : 'false'
                    );
                });

                kartu.forEach(function (c) {
                    var cocok =
                        f === 'semua' ||
                        c.getAttribute('data-kategori') === f;

                    c.hidden = !cocok;

                    if (cocok) {
                        c.classList.add('show');
                        jumlah++;
                    }
                });

                if (kosong) {
                    kosong.hidden = jumlah > 0;

                    kosong.textContent = kartu.length
                        ? 'Belum ada karya pada kategori ini.'
                        : 'Belum ada karya yang tampil. Karya muncul setelah disetujui admin.';
                }
            });
        });

        /* ---- Tombol suka (tampilan saja) ---- */
        document.querySelectorAll('.btn-suka').forEach(function (b) {
            b.addEventListener('click', function () {
                b.classList.toggle('suka');
            });
        });

        /* ---- Form tulis ulasan ---- */
        var dlg = document.getElementById('dialogUlasan');
        var tombolBukaUlasan = document.getElementById('bukaUlasan');

        function bukaDlg() {
            if (!dlg) return;

            if (typeof dlg.showModal === 'function') {
                dlg.showModal();
            } else {
                dlg.setAttribute('open', '');
            }
        }

        function tutupDlg() {
            if (!dlg) return;

            if (typeof dlg.close === 'function') {
                dlg.close();
            } else {
                dlg.removeAttribute('open');
            }
        }

        if (tombolBukaUlasan && dlg) {
            tombolBukaUlasan.addEventListener('click', bukaDlg);

            dlg.querySelectorAll('[data-tutup]').forEach(function (b) {
                b.addEventListener('click', tutupDlg);
            });

            dlg.addEventListener('click', function (e) {
                if (e.target === dlg) {
                    tutupDlg();
                }
            });

            @if ($errors->any())
                bukaDlg();
            @endif
        }

        /* ---- Form email footer (tampilan saja) ---- */
        var form = document.getElementById('formEmail');

        if (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                var btn = form.querySelector('button');

                btn.textContent = 'Terkirim ✓';

                form.reset();

                setTimeout(function () {
                    btn.textContent = 'Kirim';
                }, 2500);
            });
        }

    })();
</script>
@endsection
