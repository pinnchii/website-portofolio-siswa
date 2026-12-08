@extends('pengunjung.layouts.app')
@section('title', $proyek->judul_proyek)
@section('desc', str($proyek->deskripsi)->limit(150))

{{-- Pakai tampilan landing: header/footer bawaan & pengunjung.css tidak dimuat --}}
@section('halaman_landing', '1')

@push('head')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Nunito:wght@600;700;800&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/galeri.css') }}">
    <link rel="stylesheet" href="{{ asset('css/detail.css') }}">
@endpush

@php
    $siswa = $proyek->siswa;
    $kategoriNama = $proyek->kategori?->nama_kategori ?? 'Karya';
    $peran = $siswa ? (collect([$siswa->kelas, $siswa->jurusan])->filter()->implode(' • ') ?: 'Siswa RPL') : '';
    // Gambar utama + gambar galeri pendukung
    $gambar = collect([['url' => $proyek->thumbnail_url, 'ket' => 'Tampilan utama ' . $proyek->judul_proyek]])
        ->concat($proyek->galeri->map(fn ($g, $i) => ['url' => $g->url, 'ket' => $g->keterangan ?: 'Gambar pendukung ' . ($i + 1)]))
        ->values();
    $inisial = fn (?string $nama) => strtoupper(collect(preg_split('/\s+/', trim($nama ?? '')))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode(''));
    $angka = fn ($n) => number_format((int) $n, 0, ',', '.');
    $sudahLogin = auth('siswa')->check();
    // Setelah kirim komentar (sukses / gagal) langsung buka tab Komentar
    $tabAwal = (session('success') || $errors->any()) ? 'komentar' : 'deskripsi';
@endphp

@section('content')
<div class="landing halaman-karya halaman-detail">

    @include('pengunjung.partials.landing-nav', ['aktif' => 'galeri'])

    <div class="detail-wadah">

        {{-- ===================== JUDUL HALAMAN ===================== --}}
        <header class="detail-kepala">
            <h1>Detail Eksplorasi Karya</h1>
            <p>Temukan inspirasi karya, beri apresiasi, dan masukan.</p>
        </header>

        <div class="detail-grid">

            {{-- ===================== KOLOM KIRI ===================== --}}
            <div class="detail-kiri">

                {{-- Slider gambar --}}
                <section class="kartu-putih carousel" aria-label="Galeri gambar karya">
                    <div class="carousel-layar">
                        <a href="{{ $gambar[0]['url'] }}" target="_blank" rel="noopener" id="tautanUtama" aria-label="Buka gambar ukuran penuh">
                            <img src="{{ $gambar[0]['url'] }}" alt="{{ $gambar[0]['ket'] }}" id="gambarUtama">
                        </a>
                        <span class="carousel-hitung" id="hitungGambar">1 / {{ $gambar->count() }}</span>
                    </div>
                    <p class="carousel-ket" id="ketGambar">{{ $gambar[0]['ket'] }}</p>

                    @if ($gambar->count() > 1)
                        <div class="carousel-nav">
                            <button type="button" class="carousel-panah" id="gambarSebelum" aria-label="Gambar sebelumnya">‹</button>
                            <div class="carousel-thumbs" id="daftarThumb">
                                @foreach ($gambar as $g)
                                    <button type="button" @class(['thumb', 'aktif' => $loop->first]) data-i="{{ $loop->index }}"
                                            data-src="{{ $g['url'] }}" data-alt="{{ $g['ket'] }}" aria-label="Lihat {{ $g['ket'] }}">
                                        <img src="{{ $g['url'] }}" alt="" loading="lazy">
                                    </button>
                                @endforeach
                            </div>
                            <button type="button" class="carousel-panah" id="gambarSesudah" aria-label="Gambar berikutnya">›</button>
                        </div>
                    @endif
                </section>

                {{-- Tab Deskripsi / Komentar --}}
                <section class="kartu-putih tab-kartu" id="komentar">
                    <div class="tab-daftar" role="tablist">
                        <button type="button" role="tab" id="tab-deskripsi" aria-controls="panel-deskripsi"
                                @class(['tab', 'aktif' => $tabAwal === 'deskripsi']) aria-selected="{{ $tabAwal === 'deskripsi' ? 'true' : 'false' }}">Deskripsi</button>
                        <button type="button" role="tab" id="tab-komentar" aria-controls="panel-komentar"
                                @class(['tab', 'aktif' => $tabAwal === 'komentar']) aria-selected="{{ $tabAwal === 'komentar' ? 'true' : 'false' }}">Komentar ({{ $komentar->count() }})</button>
                    </div>

                    {{-- Panel deskripsi --}}
                    <div class="tab-panel" id="panel-deskripsi" role="tabpanel" aria-labelledby="tab-deskripsi" @if ($tabAwal !== 'deskripsi') hidden @endif>
                        <div class="deskripsi-grid">
                            <div>
                                <span class="label-kategori">
                                    <svg viewBox="0 0 24 24"><path d="M12 3l2.5 5.5L20 11l-5.5 2.5L12 19l-2.5-5.5L4 11l5.5-2.5z"/></svg>
                                    {{ $kategoriNama }}
                                </span>
                                <h2>{{ $proyek->judul_proyek }}</h2>
                                @if ($proyek->tanggal_upload)
                                    <p class="deskripsi-tanggal">Diunggah {{ $proyek->tanggal_upload->translatedFormat('d F Y') }}</p>
                                @endif
                                <h3>Tentang Karya</h3>
                                <div class="deskripsi-isi">{!! nl2br(e($proyek->deskripsi)) !!}</div>
                            </div>

                            <div class="deskripsi-samping">
                                <h4>Teknologi yang Digunakan</h4>
                                @if ($proyek->teknologi->isNotEmpty())
                                    <div class="chip-daftar">
                                        @foreach ($proyek->teknologi as $t)
                                            <a href="{{ route('galeri.index', ['teknologi' => $t->id_teknologi]) }}" class="chip warna-{{ $loop->index % 4 }}">{{ $t->nama_teknologi }}</a>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="teks-redup">Belum dicantumkan.</p>
                                @endif

                                <div class="samping-baris">
                                    <h4>Kategori Karya</h4>
                                    <a href="{{ route('galeri.index', ['kategori' => $proyek->id_kategori]) }}" class="chip warna-biru">{{ $kategoriNama }}</a>
                                </div>

                                @if ($proyek->link_demo || $proyek->link_source_code)
                                    <h4>Tautan</h4>
                                    <div class="tautan-daftar">
                                        @if ($proyek->link_demo)
                                            <a href="{{ $proyek->link_demo }}" target="_blank" rel="noopener noreferrer">Buka Demo ↗</a>
                                        @endif
                                        @if ($proyek->link_source_code)
                                            <a href="{{ $proyek->link_source_code }}" target="_blank" rel="noopener noreferrer">Kode Sumber ↗</a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Panel komentar --}}
                    <div class="tab-panel" id="panel-komentar" role="tabpanel" aria-labelledby="tab-komentar" @if ($tabAwal !== 'komentar') hidden @endif>
                        @unless (\App\Support\Pengaturan::aktif('izinkan_komentar'))
                            <p class="komentar-nonaktif">Komentar untuk karya ini sedang dinonaktifkan oleh admin.</p>
                        @endunless
                        <div class="ajak-komentar" @unless (\App\Support\Pengaturan::aktif('izinkan_komentar')) style="display:none" @endunless>
                            <span class="ajak-ikon">
                                <svg viewBox="0 0 24 24"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg>
                            </span>
                            <div>
                                <strong>Ingin memberi masukan atau apresiasi?</strong>
                                <span>Tulis komentarmu untuk mendukung karya siswa ini.</span>
                            </div>
                            <button type="button" class="tombol-pink" id="bukaForm" aria-expanded="{{ $errors->any() ? 'true' : 'false' }}" aria-controls="formKomentar">Tulis Komentar</button>
                        </div>

                        @if (session('success'))
                            <div class="pesan pesan-sukses" role="status">{{ session('success') }}</div>
                        @endif
                        @if ($errors->any())
                            <div class="pesan pesan-gagal" role="alert">
                                <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                            </div>
                        @endif

                        <form class="form-komentar" id="formKomentar" @unless (\App\Support\Pengaturan::aktif('izinkan_komentar')) style="display:none" @endunless method="POST" action="{{ route('komentar.store', $proyek) }}" @unless ($errors->any()) hidden @endunless>
                            @csrf
                            @if (! $sudahLogin)
                                <div class="form-baris">
                                    <div class="form-isian">
                                        <label for="nama_pengunjung">Nama</label>
                                        <input id="nama_pengunjung" name="nama_pengunjung" value="{{ old('nama_pengunjung') }}" required maxlength="100" placeholder="Nama kamu">
                                    </div>
                                    <div class="form-isian">
                                        <label for="email_pengunjung">Email</label>
                                        <input id="email_pengunjung" type="email" name="email_pengunjung" value="{{ old('email_pengunjung') }}" required maxlength="100" placeholder="email@contoh.com">
                                        <small>Email tidak ditampilkan ke publik.</small>
                                    </div>
                                </div>
                            @else
                                <p class="form-sebagai">Berkomentar sebagai <b>{{ auth('siswa')->user()->nama_lengkap }}</b></p>
                            @endif
                            <div class="form-isian">
                                <label for="isi_komentar">Komentar</label>
                                <textarea id="isi_komentar" name="isi_komentar" rows="4" required minlength="3" maxlength="1000" placeholder="Tulis apresiasi atau masukan untuk karya ini ...">{{ old('isi_komentar') }}</textarea>
                            </div>
                            <div class="form-aksi">
                                <button type="button" class="tombol-batal" id="tutupForm">Batal</button>
                                <button type="submit" class="tombol-pink">Kirim Komentar</button>
                            </div>
                        </form>

                        <ul class="daftar-komentar">
                            @forelse ($komentar as $k)
                                <li>
                                    <span class="avatar-komentar">
                                        @if ($k->siswa?->foto_url)<img src="{{ $k->siswa->foto_url }}" alt="">@else{{ $inisial($k->penulis) }}@endif
                                    </span>
                                    <div class="komentar-isi">
                                        <div class="komentar-kepala">
                                            <b>{{ $k->penulis }}</b>
                                            @if ($k->id_siswa)
                                                <span class="label label-siswa">Siswa{{ $k->siswa?->kelas ? ' ' . $k->siswa->kelas : '' }}</span>
                                            @else
                                                <span class="label label-tamu">Pengunjung</span>
                                            @endif
                                            @if ($k->tanggal_komentar)<time>{{ $k->tanggal_komentar->diffForHumans() }}</time>@endif
                                        </div>
                                        <p>{{ $k->isi_komentar }}</p>
                                    </div>
                                </li>
                            @empty
                                <li class="komentar-kosong">Belum ada komentar. Jadilah yang pertama memberi apresiasi ✨</li>
                            @endforelse
                        </ul>
                    </div>
                </section>

                <a href="{{ route('galeri.index') }}" class="tautan-kembali">
                    <span>←</span> Kembali ke Eksplorasi Karya
                </a>
            </div>

            {{-- ===================== KOLOM KANAN ===================== --}}
            <aside class="detail-kanan">
                @if ($siswa)
                    <section class="kartu-putih">
                        <h2 class="kartu-judul">Pembuat Karya</h2>
                        <div class="pembuat">
                            <span class="avatar-pembuat">
                                @if ($siswa->foto_url)<img src="{{ $siswa->foto_url }}" alt="">@else{{ $siswa->inisial }}@endif
                            </span>
                            <div>
                                <b>{{ $siswa->nama_lengkap }}</b>
                                <span>{{ $peran }}</span>
                            </div>
                        </div>
                        @if (! empty($siswa->bio))
                            <p class="pembuat-bio">{{ str($siswa->bio)->limit(140) }}</p>
                        @endif
                        <a href="{{ route('profil.show', $siswa) }}" class="tombol-lembut-lebar">Lihat Profil →</a>
                    </section>
                @endif

                <section class="kartu-putih">
                    <h2 class="kartu-judul">Performa Karya</h2>
                    <div class="performa">
                        <div>
                            <span class="performa-ikon"><svg viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg></span>
                            <b>{{ $angka($proyek->jumlah_view) }}</b><small>Dilihat</small>
                        </div>
                        <div>
                            <span class="performa-ikon"><svg viewBox="0 0 24 24"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg></span>
                            <b>{{ $angka($komentar->count()) }}</b><small>Komentar</small>
                        </div>
                        <div>
                            <span class="performa-ikon"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="3"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 9"/></svg></span>
                            <b>{{ $angka($gambar->count()) }}</b><small>Gambar</small>
                        </div>
                    </div>
                </section>

                <section class="kartu-putih">
                    <h2 class="kartu-judul">Apresiasi</h2>
                    <button type="button" class="tombol-pink lebar" id="tombolApresiasi">
                        <svg viewBox="0 0 24 24"><path d="M20.8 5.6a5.5 5.5 0 0 0-7.8 0L12 6.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 22l8.8-8.6a5.5 5.5 0 0 0 0-7.8z"/></svg>
                        Beri Apresiasi
                    </button>
                    <button type="button" class="tombol-lembut-lebar" id="tombolBagikan" data-url="{{ url()->current() }}">Salin Tautan Karya</button>
                </section>
            </aside>
        </div>

        {{-- ===================== KARYA TERKAIT ===================== --}}
        @if ($terkait->isNotEmpty())
            <section class="detail-terkait">
                <div class="terkait-kepala">
                    <div>
                        <span class="pill">Karya Terkait</span>
                        <h2>Karya Lain di {{ $kategoriNama }}</h2>
                    </div>
                    <a href="{{ route('galeri.index', ['kategori' => $proyek->id_kategori]) }}" class="tombol-garis">Lihat Semua →</a>
                </div>
                <div class="galeri-grid">
                    @foreach ($terkait as $item)
                        @include('pengunjung.partials.kartu-karya', ['proyek' => $item, 'urutan' => $loop->index])
                    @endforeach
                </div>
            </section>
        @endif
    </div>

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

        /* Slider gambar */
        var thumbs = Array.prototype.slice.call(document.querySelectorAll('#daftarThumb .thumb'));
        var utama = document.getElementById('gambarUtama');
        var tautan = document.getElementById('tautanUtama');
        var hitung = document.getElementById('hitungGambar');
        var ket = document.getElementById('ketGambar');
        var posisi = 0;
        function tampilkan(i) {
            if (!thumbs.length) return;
            posisi = (i + thumbs.length) % thumbs.length;
            var t = thumbs[posisi];
            utama.src = t.dataset.src;
            utama.alt = t.dataset.alt;
            tautan.href = t.dataset.src;
            ket.textContent = t.dataset.alt;
            hitung.textContent = (posisi + 1) + ' / ' + thumbs.length;
            thumbs.forEach(function (x) { x.classList.toggle('aktif', x === t); });
            t.scrollIntoView({ block: 'nearest', inline: 'nearest' });
        }
        thumbs.forEach(function (t, i) { t.addEventListener('click', function () { tampilkan(i); }); });
        var sebelum = document.getElementById('gambarSebelum');
        var sesudah = document.getElementById('gambarSesudah');
        if (sebelum) sebelum.addEventListener('click', function () { tampilkan(posisi - 1); });
        if (sesudah) sesudah.addEventListener('click', function () { tampilkan(posisi + 1); });

        /* Tab Deskripsi / Komentar */
        var tabs = document.querySelectorAll('.tab-daftar .tab');
        function bukaTab(nama) {
            tabs.forEach(function (t) {
                var aktif = t.id === 'tab-' + nama;
                t.classList.toggle('aktif', aktif);
                t.setAttribute('aria-selected', aktif ? 'true' : 'false');
                document.getElementById(t.getAttribute('aria-controls')).hidden = !aktif;
            });
        }
        tabs.forEach(function (t) {
            t.addEventListener('click', function () { bukaTab(t.id.replace('tab-', '')); });
        });

        /* Form komentar: buka / tutup */
        var form = document.getElementById('formKomentar');
        var bukaForm = document.getElementById('bukaForm');
        function tampilForm(buka) {
            form.hidden = !buka;
            bukaForm.setAttribute('aria-expanded', buka ? 'true' : 'false');
            if (buka) {
                var isian = form.querySelector('input:not([type=hidden]), textarea');
                if (isian) isian.focus();
            }
        }
        bukaForm.addEventListener('click', function () { tampilForm(form.hidden); });
        document.getElementById('tutupForm').addEventListener('click', function () { tampilForm(false); });

        /* Tombol apresiasi: arahkan ke form komentar */
        document.getElementById('tombolApresiasi').addEventListener('click', function () {
            bukaTab('komentar');
            tampilForm(true);
            document.getElementById('komentar').scrollIntoView({ behavior: 'smooth', block: 'start' });
        });

        /* Link #komentar dari halaman lain langsung buka tab komentar */
        if (location.hash === '#komentar') bukaTab('komentar');

        /* Salin tautan karya */
        var bagikan = document.getElementById('tombolBagikan');
        bagikan.addEventListener('click', function () {
            var url = bagikan.dataset.url;
            var selesai = function () {
                bagikan.textContent = 'Tautan Disalin ✓';
                setTimeout(function () { bagikan.textContent = 'Salin Tautan Karya'; }, 2000);
            };
            if (navigator.clipboard) {
                navigator.clipboard.writeText(url).then(selesai, function () { prompt('Salin tautan ini:', url); });
            } else {
                prompt('Salin tautan ini:', url);
            }
        });

        /* Tombol suka di kartu terkait (tampilan saja) */
        document.querySelectorAll('.btn-suka').forEach(function (b) {
            b.addEventListener('click', function () { b.classList.toggle('suka'); });
        });

        /* Form email footer (tampilan saja) */
        var formEmail = document.getElementById('formEmail');
        if (formEmail) formEmail.addEventListener('submit', function (e) {
            e.preventDefault();
            var btn = formEmail.querySelector('button');
            btn.textContent = 'Terkirim ✓';
            formEmail.reset();
            setTimeout(function () { btn.textContent = 'Kirim'; }, 2500);
        });
    })();
</script>
@endsection