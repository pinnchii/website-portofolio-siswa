@extends('pengunjung.layouts.app')
@section('title', 'Galeri Karya')

{{-- Pakai tampilan landing: header/footer bawaan & pengunjung.css tidak dimuat --}}
@section('halaman_landing', '1')

@push('head')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Nunito:wght@600;700;800&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/galeri.css') }}">
@endpush

@php
    // Pertahankan pencarian & urutan saat pindah kategori
    $filterDasar = array_filter(request()->only(['q', 'urut', 'teknologi']));
    $kategoriAktif = (string) request('kategori', '');
    $linkMasuk = Route::has('siswa.login') ? route('siswa.login') : route('home');
    $linkDaftar = Route::has('siswa.register') ? route('siswa.register') : $linkMasuk;
    $linkUnggah = auth('siswa')->check() && Route::has('siswa.proyek.create') ? route('siswa.proyek.create') : $linkMasuk;

    // Nomor halaman yang ditampilkan: 1 … (sekitar halaman aktif) … terakhir
    $hal = $proyek->currentPage();
    $akhir = $proyek->lastPage();
    $nomor = collect([1, $hal - 1, $hal, $hal + 1, $akhir])
        ->filter(fn ($n) => $n >= 1 && $n <= $akhir)->unique()->sort()->values();
@endphp

@section('content')
<div class="landing halaman-karya">

    @include('pengunjung.partials.landing-nav', ['aktif' => 'galeri'])

    {{-- ===================== JUDUL ===================== --}}
    <section class="karya-hero">
        <span class="pill">Katalog Karya Siswa</span>
        <h1>Eksplorasi Karya Siswa</h1>
        <p>Temukan berbagai proyek web, aplikasi mobile, UI/UX, dan game karya terbaik siswa berbakat yang siap menembus industri profesional.</p>
    </section>

    {{-- ===================== PENCARIAN & FILTER ===================== --}}
    <section class="karya-panel">
        <form class="karya-cari" method="GET" action="{{ route('galeri.index') }}" role="search" id="formCari">
            <div class="cari-input">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
                <label class="sr-only" for="q">Cari karya</label>
                <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul karya, teknologi, atau nama siswa ...">
            </div>

            @php
                $urut = in_array(request('urut'), ['terlama', 'populer'], true) ? request('urut') : 'terbaru';
                $namaUrut = ['terbaru' => 'Terbaru', 'terlama' => 'Terlama', 'populer' => 'Terpopuler'];
            @endphp
            <div class="cari-urut">
                <svg class="urut-ikon" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4v16M7 20l-3-3M7 20l3-3M17 20V4M17 4l-3 3M17 4l3 3"/></svg>
                <span class="urut-label">Urutkan:</span>
                <strong class="urut-nilai">{{ $namaUrut[$urut] }}</strong>
                <svg class="urut-panah" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                {{-- Select menutupi seluruh pill, jadi menekan bagian mana pun membuka pilihan --}}
                <select id="urut" name="urut" class="urut-pilih" aria-label="Urutkan karya" onchange="this.form.submit()">
                    <option value="terbaru" @selected($urut === 'terbaru')>Terbaru</option>
                    <option value="terlama" @selected($urut === 'terlama')>Terlama</option>
                    <option value="populer" @selected($urut === 'populer')>Terpopuler</option>
                </select>
            </div>

            @if ($kategoriAktif !== '')<input type="hidden" name="kategori" value="{{ $kategoriAktif }}">@endif
            @if (request('teknologi'))<input type="hidden" name="teknologi" value="{{ request('teknologi') }}">@endif
            {{-- Tekan Enter untuk mencari (sesuai Figma tidak ada tombol Cari) --}}
            <button type="submit" class="sr-only">Cari</button>
        </form>

        <div class="karya-filter">
            <nav class="filter-scroll" aria-label="Filter kategori">
                <a href="{{ route('galeri.index', $filterDasar) }}" @class(['aktif' => $kategoriAktif === ''])>Semua Karya</a>
                @foreach ($kategori as $k)
                    <a href="{{ route('galeri.index', $filterDasar + ['kategori' => $k->id_kategori]) }}"
                       @class(['aktif' => $kategoriAktif === (string) $k->id_kategori])>{{ $k->nama_kategori }}</a>
                @endforeach
            </nav>
            <span class="filter-info">
                <i class="titik" aria-hidden="true"></i>
                Menampilkan <b>{{ $proyek->count() }}</b> dari <b>{{ $proyek->total() }}</b> karya
                @if (request()->hasAny(['q', 'kategori', 'teknologi']) && array_filter(request()->only(['q', 'kategori', 'teknologi'])))
                    <a href="{{ route('galeri.index') }}">· Reset</a>
                @endif
            </span>
        </div>
    </section>

    {{-- ===================== DAFTAR KARYA ===================== --}}
    <section class="karya-daftar">
        @if ($proyek->isEmpty())
            <div class="karya-kosong">
                <strong>Tidak ada karya yang cocok.</strong>
                <span>Coba kata kunci lain atau <a href="{{ route('galeri.index') }}">reset filter</a>.</span>
            </div>
        @else
            <div class="galeri-grid">
                @foreach ($proyek as $item)
                    @include('pengunjung.partials.kartu-karya', ['proyek' => $item, 'urutan' => $loop->index])
                @endforeach
            </div>

            <div class="karya-bawah">
                <span class="karya-jumlah">Menampilkan {{ $proyek->firstItem() }}–{{ $proyek->lastItem() }} dari {{ $proyek->total() }} karya</span>

                @if ($proyek->hasPages())
                    <nav class="paginasi" aria-label="Halaman">
                        @if ($proyek->onFirstPage())
                            <span class="hal-panah" aria-disabled="true">‹</span>
                        @else
                            <a class="hal-panah" href="{{ $proyek->previousPageUrl() }}" aria-label="Sebelumnya">‹</a>
                        @endif

                        @foreach ($nomor as $i => $n)
                            @if ($i > 0 && $n - $nomor[$i - 1] > 1)<span class="hal-titik">…</span>@endif
                            @if ($n === $hal)
                                <span class="hal aktif" aria-current="page">{{ $n }}</span>
                            @else
                                <a class="hal" href="{{ $proyek->url($n) }}">{{ $n }}</a>
                            @endif
                        @endforeach

                        @if ($proyek->hasMorePages())
                            <a class="hal-panah" href="{{ $proyek->nextPageUrl() }}" aria-label="Berikutnya">›</a>
                        @else
                            <span class="hal-panah" aria-disabled="true">›</span>
                        @endif
                    </nav>
                @endif
            </div>
        @endif

        {{-- ===================== AJAKAN UNGGAH ===================== --}}
        <div class="karya-ajakan reveal">
            <span class="ajakan-ikon">
                <svg viewBox="0 0 24 24"><path d="M12 3l2.5 5.5L20 11l-5.5 2.5L12 19l-2.5-5.5L4 11l5.5-2.5z"/></svg>
            </span>
            <div class="ajakan-teks">
                <strong>Punya karya inovatif yang ingin ditunjukkan di Projects Studio?</strong>
                <span>Daftar sebagai siswa untuk mempublikasikan proyek dan dapatkan apresiasi dari pengunjung.</span>
            </div>
            <div class="ajakan-aksi">
                <a href="{{ $linkUnggah }}" class="tombol-lembut">Unggah Karya</a>
                <a href="{{ $linkDaftar }}" class="tombol-garis">Buat Akun</a>
            </div>
        </div>
    </section>

    @include('pengunjung.partials.landing-footer')
</div>

<script>
    document.documentElement.classList.add('js');
    (function () {
        /* Animasi muncul saat digulir */
        var els = document.querySelectorAll('.landing .reveal');
        if (!('IntersectionObserver' in window)) {
            els.forEach(function (el) { el.classList.add('show'); });
        } else {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) {
                    if (en.isIntersecting) { en.target.classList.add('show'); io.unobserve(en.target); }
                });
            }, { threshold: 0.12 });
            els.forEach(function (el) { io.observe(el); });
        }

        /* Navbar: efek saat digulir + menu hamburger */
        var nav = document.getElementById('navLanding');
        var toggle = document.getElementById('navToggle');
        function onScroll() { nav.classList.toggle('scrolled', window.scrollY > 40); }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
        toggle.addEventListener('click', function () {
            var buka = nav.classList.toggle('buka');
            toggle.setAttribute('aria-expanded', buka ? 'true' : 'false');
        });
        document.addEventListener('click', function (e) {
            if (!nav.contains(e.target)) { nav.classList.remove('buka'); toggle.setAttribute('aria-expanded', 'false'); }
        });

        /* Geser filter aktif agar terlihat di layar kecil */
        var wadah = document.querySelector('.filter-scroll');
        var aktif = wadah && wadah.querySelector('a.aktif');
        if (aktif && wadah.scrollWidth > wadah.clientWidth) {
            wadah.scrollLeft = aktif.offsetLeft - (wadah.clientWidth - aktif.offsetWidth) / 2;
        }

        /* Tombol suka (tampilan saja) */
        document.querySelectorAll('.btn-suka').forEach(function (b) {
            b.addEventListener('click', function () { b.classList.toggle('suka'); });
        });

        /* Form email footer (tampilan saja) */
        var form = document.getElementById('formEmail');
        if (form) form.addEventListener('submit', function (e) {
            e.preventDefault();
            var btn = form.querySelector('button');
            btn.textContent = 'Terkirim ✓';
            form.reset();
            setTimeout(function () { btn.textContent = 'Kirim'; }, 2500);
        });
    })();
</script>
@endsection