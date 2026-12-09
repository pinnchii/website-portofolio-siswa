<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') · Projects Studio</title>
    <link rel="icon" href="{{ asset('img/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-dasbor.css') }}">
    <link rel="stylesheet" href="{{ asset('css/form-panel.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-karya.css') }}">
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
        ['admin.pengaturan', 'admin.pengaturan*', 'Pengaturan', '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/>'],
    ];

    // ===== NOTIFIKASI (diambil dari data nyata) =====
    $ikonNotif = [
        'unggah'   => ['ik-pink',   '<path d="M7 18a4 4 0 0 1-.6-7.96A6 6 0 0 1 18 9a4.5 4.5 0 0 1 .5 9H7z"/><path d="M12 17v-5M9.5 14.5L12 12l2.5 2.5"/>'],
        'komentar' => ['ik-ungu',   '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/>'],
        'review'   => ['ik-kuning', '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>'],
        'siswa'    => ['ik-biru',   '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>'],
        'bintang'  => ['ik-pink',   '<path d="M12 3l2.6 5.6 6 .7-4.5 4.1 1.2 6-5.3-3-5.3 3 1.2-6L3.4 9.3l6-.7z"/>'],
        'sistem'   => ['ik-hijau',  '<path d="M20 6L9 17l-5-5"/>'],
    ];
    $notif = collect();

    \App\Support\Pengaturan::aktif('notif_karya_baru') && \App\Models\Proyek::with('siswa')->where('status_proyek', 'pending')->latest('tanggal_upload')->take(3)->get()
        ->each(fn ($p) => $notif->push([
            'id' => 'p' . $p->id_proyek, 'jenis' => 'aktivitas', 'ikon' => 'unggah', 'judul' => 'Karya baru diunggah',
            'teks' => '“' . \Illuminate\Support\Str::limit($p->judul_proyek, 38) . '” oleh ' . ($p->siswa->nama_lengkap ?? 'siswa'),
            'waktu' => $p->tanggal_upload, 'url' => route('admin.proyek.show', $p->id_proyek),
        ]));

    \App\Models\Komentar::with(['proyek', 'siswa'])->where('status', 'disembunyikan')->latest('tanggal_komentar')->take(3)->get()
        ->each(fn ($k) => $notif->push([
            'id' => 'k' . $k->id_komentar, 'jenis' => 'komentar', 'ikon' => 'komentar', 'judul' => 'Komentar menunggu moderasi',
            'teks' => $k->penulis . ' menulis pada karya “' . \Illuminate\Support\Str::limit($k->proyek->judul_proyek ?? 'karya', 28) . '”',
            'waktu' => $k->tanggal_komentar, 'url' => route('admin.komentar.index'),
        ]));

    \App\Models\Testimoni::where('status', 'disembunyikan')->latest('tanggal')->take(2)->get()
        ->each(fn ($t) => $notif->push([
            'id' => 't' . $t->id_testimoni, 'jenis' => 'komentar', 'ikon' => 'bintang', 'judul' => 'Testimoni menunggu persetujuan',
            'teks' => 'Dari ' . $t->nama, 'waktu' => $t->tanggal, 'url' => route('admin.testimoni.index'),
        ]));

    \App\Models\Siswa::whereNotNull('created_at')->where('created_at', '>=', now()->subDays(7))->latest('created_at')->take(2)->get()
        ->each(fn ($s) => $notif->push([
            'id' => 's' . $s->id_siswa, 'jenis' => 'aktivitas', 'ikon' => 'siswa', 'judul' => 'Siswa baru mendaftar',
            'teks' => $s->nama_lengkap . ' · ' . ($s->kelas ?: 'tanpa kelas'), 'waktu' => $s->created_at, 'url' => route('admin.siswa.edit', $s->id_siswa),
        ]));

    $notif->push($jumlahPending > 0
        ? ['id' => 'sis-' . $jumlahPending, 'jenis' => 'sistem', 'ikon' => 'review', 'judul' => 'Karya menunggu review',
           'teks' => "Ada {$jumlahPending} karya yang belum diperiksa.", 'waktu' => now(), 'url' => route('admin.proyek.index', ['status' => 'pending'])]
        : ['id' => 'sis-aman', 'jenis' => 'sistem', 'ikon' => 'sistem', 'judul' => 'Semua beres',
           'teks' => 'Tidak ada karya yang menunggu pemeriksaan.', 'waktu' => now(), 'url' => route('admin.proyek.index')]);

    $notif = $notif->sortByDesc('waktu')->take(9)->values();
@endphp

<div class="admin-kerangka">
    {{-- ===================== SIDEBAR ===================== --}}
    <aside class="admin-sidebar" id="adminSidebar" aria-label="Menu admin">
        <a href="{{ route('admin.dashboard') }}" class="admin-logo" aria-label="Projects Studio">
            <img src="{{ asset('img/logo.png') }}" alt="Projects Studio" class="logo-img"
                 onerror="this.outerHTML='<span class=&quot;logo-tanda&quot;>P</span><span>Projects Studio</span>'">
        </a>

        <nav class="admin-menu">
            @foreach ($menu as $m)
                @if (Route::has($m[0]))
                    <a href="{{ route($m[0]) }}" @class(['menu-item', 'aktif' => request()->routeIs($m[1])]) @if (request()->routeIs($m[1])) aria-current="page" @endif>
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
                {{-- ---------- PENCARIAN ---------- --}}
                <div class="cari-admin" id="cariAdmin">
                    <form class="cari-kotak" id="cariForm" action="{{ route('admin.proyek.index') }}" method="GET" role="search">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
                        <input type="search" name="q" id="cariInput" placeholder="Cari karya, siswa, kategori…" autocomplete="off" aria-label="Cari di panel admin">
                        <kbd aria-hidden="true">/</kbd>
                    </form>
                    <button type="button" class="ikon-bulat" id="cariTombol" aria-label="Cari" aria-expanded="false" aria-controls="cariHasil">
                        <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
                    </button>
                    <div class="cari-hasil" id="cariHasil" hidden></div>
                </div>

                {{-- ---------- NOTIFIKASI ---------- --}}
                <div class="notif-wrap" id="notifWrap">
                    <button type="button" class="ikon-bulat" id="notifTombol" aria-label="Notifikasi" aria-expanded="false" aria-controls="notifPanel">
                        <svg viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.7 21a2 2 0 0 1-3.4 0"/></svg>
                        <span class="titik-notif" id="notifTitik" @if ($notif->isEmpty()) hidden @endif></span>
                    </button>

                    <div class="notif-panel" id="notifPanel" role="dialog" aria-label="Notifikasi" hidden>
                        <div class="notif-kepala">
                            <div class="notif-judul"><i></i><b>Notifikasi</b><span class="notif-jumlah" id="notifJumlah">0 Baru</span></div>
                            <button type="button" class="notif-tandai" id="notifTandai">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>Tandai Semua Dibaca
                            </button>
                        </div>

                        <div class="notif-tab" role="tablist">
                            <button type="button" class="aktif" data-tab="semua" role="tab">Semua</button>
                            <button type="button" data-tab="aktivitas" role="tab">Aktivitas</button>
                            <button type="button" data-tab="komentar" role="tab">Komentar</button>
                            <button type="button" data-tab="sistem" role="tab">Sistem</button>
                        </div>

                        <div class="notif-daftar" id="notifDaftar">
                            @foreach ($notif as $n)
                                @php [$kelasIkon, $svgIkon] = $ikonNotif[$n['ikon']]; @endphp
                                <a href="{{ $n['url'] }}" class="notif-item" data-id="{{ $n['id'] }}" data-jenis="{{ $n['jenis'] }}">
                                    <span class="notif-ikon {{ $kelasIkon }}"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $svgIkon !!}</svg></span>
                                    <span class="notif-isi">
                                        <span class="notif-baris"><b>{{ $n['judul'] }}</b><em class="pill-baru">Baru</em></span>
                                        <span class="notif-teks">{{ $n['teks'] }}</span>
                                        <small>{{ $n['waktu']?->diffForHumans() }}</small>
                                    </span>
                                </a>
                            @endforeach
                            <div class="notif-kosong" id="notifKosong" hidden>
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.7 21a2 2 0 0 1-3.4 0"/></svg>
                                <span>Belum ada notifikasi di sini.</span>
                            </div>
                        </div>

                        <a href="{{ route('admin.proyek.index', ['status' => 'pending']) }}" class="notif-kaki">Lihat Semua Notifikasi &rarr;</a>
                    </div>
                </div>

                {{-- ---------- PROFIL ---------- --}}
                <a href="{{ route('admin.pengaturan') }}" class="admin-profil" aria-label="Pengaturan akun">
                    <span class="admin-avatar" style="overflow:hidden">@if ($admin?->foto_url)<img src="{{ $admin->foto_url }}" alt="" style="width:100%;height:100%;object-fit:cover">@else{{ $inisialAdmin }}@endif</span>
                    <span class="admin-profil-teks">
                        <b>{{ $namaAdmin }}</b>
                        <small>{{ ucfirst($admin?->role ?? 'Admin') }}</small>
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

<script>
    (function () {
        var $ = function (s, r) { return (r || document).querySelector(s); };
        var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

        /* ---------- Sidebar (layar kecil) ---------- */
        var sidebar = $('#adminSidebar'), tirai = $('#adminTirai'), hamburger = $('#adminHamburger');
        function aturSidebar(buka) {
            sidebar.classList.toggle('buka', buka);
            tirai.classList.toggle('buka', buka);
            hamburger.setAttribute('aria-expanded', buka ? 'true' : 'false');
        }
        hamburger.addEventListener('click', function () { aturSidebar(!sidebar.classList.contains('buka')); });
        tirai.addEventListener('click', function () { aturSidebar(false); });

        /* ---------- Pesan sukses hilang sendiri ---------- */
        $$('.notif-sukses').forEach(function (n) { setTimeout(function () { n.classList.add('hilang'); }, 5000); });

        /* ---------- Pencarian cepat ---------- */
        var cari = $('#cariAdmin'), cariTombol = $('#cariTombol'), cariInput = $('#cariInput'), cariHasil = $('#cariHasil');
        var urlCari = @json(route('admin.cari'));
        var timerCari = null, kontrol = null;

        function bukaCari(buka) {
            cari.classList.toggle('buka', buka);
            cariTombol.setAttribute('aria-expanded', buka ? 'true' : 'false');
            if (buka) { tutupNotif(); setTimeout(function () { cariInput.focus(); }, 80); }
            else { cariHasil.hidden = true; }
        }
        function pesanCari(teks) {
            cariHasil.innerHTML = '';
            var d = document.createElement('div'); d.className = 'cari-pesan'; d.textContent = teks;
            cariHasil.appendChild(d); cariHasil.hidden = false;
        }
        function tampilHasil(data, kata) {
            cariHasil.innerHTML = '';
            var ada = false;
            [['karya', 'Karya'], ['siswa', 'Siswa'], ['kategori', 'Kategori']].forEach(function (g) {
                var daftar = data[g[0]] || [];
                if (!daftar.length) return;
                ada = true;
                var h = document.createElement('div'); h.className = 'cari-grup'; h.textContent = g[1]; cariHasil.appendChild(h);
                daftar.forEach(function (it) {
                    var a = document.createElement('a'); a.href = it.url; a.className = 'cari-item';
                    var b = document.createElement('b'); b.textContent = it.judul;
                    var s = document.createElement('small'); s.textContent = it.meta;
                    a.appendChild(b); a.appendChild(s); cariHasil.appendChild(a);
                });
            });
            if (!ada) { pesanCari('Tidak ada hasil untuk “' + kata + '”.'); return; }
            cariHasil.hidden = false;
        }
        cariTombol.addEventListener('click', function () { bukaCari(!cari.classList.contains('buka')); });
        cariInput.addEventListener('input', function () {
            clearTimeout(timerCari);
            var kata = cariInput.value.trim();
            if (kata.length < 2) { cariHasil.hidden = true; return; }
            timerCari = setTimeout(function () {
                if (kontrol) kontrol.abort();
                kontrol = new AbortController();
                pesanCari('Mencari…');
                fetch(urlCari + '?q=' + encodeURIComponent(kata), { headers: { 'Accept': 'application/json' }, signal: kontrol.signal })
                    .then(function (r) { return r.json(); })
                    .then(function (d) { tampilHasil(d, kata); })
                    .catch(function (e) { if (e.name !== 'AbortError') pesanCari('Gagal memuat hasil. Coba lagi.'); });
            }, 250);
        });

        /* ---------- Notifikasi ---------- */
        var KUNCI = 'admin_notif_dibaca';
        var notifWrap = $('#notifWrap'), notifTombol = $('#notifTombol'), notifPanel = $('#notifPanel');
        var notifJumlah = $('#notifJumlah'), notifTitik = $('#notifTitik'), notifTandai = $('#notifTandai'), notifKosong = $('#notifKosong');
        var tabAktif = 'semua';

        function dibaca() { try { return JSON.parse(localStorage.getItem(KUNCI) || '[]'); } catch (e) { return []; } }
        function simpanDibaca(a) { try { localStorage.setItem(KUNCI, JSON.stringify(a.slice(-300))); } catch (e) {} }
        function segarkanNotif() {
            var sudah = dibaca(), baru = 0, tampil = 0;
            $$('.notif-item').forEach(function (el) {
                var belum = sudah.indexOf(el.dataset.id) === -1;
                el.classList.toggle('baru', belum);
                el.querySelector('.pill-baru').hidden = !belum;
                if (belum) baru++;
                var cocok = tabAktif === 'semua' || el.dataset.jenis === tabAktif;
                el.hidden = !cocok;
                if (cocok) tampil++;
            });
            notifJumlah.textContent = baru + ' Baru';
            notifJumlah.hidden = baru === 0;
            notifTitik.hidden = baru === 0;
            notifTandai.disabled = baru === 0;
            notifKosong.hidden = tampil > 0;
        }
        function tutupNotif() { notifPanel.hidden = true; notifTombol.setAttribute('aria-expanded', 'false'); }
        notifTombol.addEventListener('click', function () {
            var buka = notifPanel.hidden;
            if (buka) bukaCari(false);
            notifPanel.hidden = !buka;
            notifTombol.setAttribute('aria-expanded', buka ? 'true' : 'false');
        });
        notifTandai.addEventListener('click', function () {
            var d = dibaca();
            $$('.notif-item').forEach(function (el) { if (d.indexOf(el.dataset.id) === -1) d.push(el.dataset.id); });
            simpanDibaca(d); segarkanNotif();
        });
        $$('.notif-tab button').forEach(function (b) {
            b.addEventListener('click', function () {
                tabAktif = b.dataset.tab;
                $$('.notif-tab button').forEach(function (x) { x.classList.toggle('aktif', x === b); });
                segarkanNotif();
            });
        });
        $$('.notif-item').forEach(function (el) {
            el.addEventListener('click', function () {
                var d = dibaca(); if (d.indexOf(el.dataset.id) === -1) { d.push(el.dataset.id); simpanDibaca(d); }
            });
        });
        segarkanNotif();

        /* ---------- Modal umum: [data-modal-buka="#id"], [data-tutup], overlay, Esc ---------- */
        window.bukaModalAdmin = function (m) {
            if (!m) return;
            m.hidden = false; document.body.classList.add('modal-buka');
            var f = m.querySelector('textarea, input:not([type=hidden]):not([disabled]), select, button:not([data-tutup])');
            if (f) setTimeout(function () { f.focus(); }, 60);
        };
        function tutupModalAdmin(m) {
            m.hidden = true;
            if (!document.querySelector('.modal-latar:not([hidden])')) document.body.classList.remove('modal-buka');
        }
        $$('[data-modal-buka]').forEach(function (b) {
            b.addEventListener('click', function () { window.bukaModalAdmin(document.querySelector(b.dataset.modalBuka)); });
        });
        $$('.modal-latar').forEach(function (m) {
            m.addEventListener('mousedown', function (e) { if (e.target === m) tutupModalAdmin(m); });
            $$('[data-tutup]', m).forEach(function (b) { b.addEventListener('click', function () { tutupModalAdmin(m); }); });
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') $$('.modal-latar:not([hidden])').forEach(tutupModalAdmin);
        });

        /* ---------- Klik di luar / tombol Esc / pintasan "/" ---------- */
        document.addEventListener('click', function (e) {
            if (!notifWrap.contains(e.target)) tutupNotif();
            if (!cari.contains(e.target)) bukaCari(false);
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { tutupNotif(); bukaCari(false); aturSidebar(false); }
            var tag = (document.activeElement && document.activeElement.tagName) || '';
            if (e.key === '/' && !/INPUT|TEXTAREA|SELECT/.test(tag)) { e.preventDefault(); bukaCari(true); }
        });
    })();
</script>
@stack('scripts')
</body>
</html>
