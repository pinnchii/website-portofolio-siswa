@extends('admin.layouts.app')
@section('title', 'Dasbor')
@section('judul', 'Halo, ' . (str(auth('admin')->user()->nama_lengkap ?? 'Admin')->before(' ')) . '!')
@section('subjudul', 'Berikut adalah informasi mengenai semua karya siswa.')

@php
    $angka = fn($x) => number_format((int) $x, 0, ',', '.');

    /* ---------- Grafik aktivitas (kurva halus) ---------- */
    $n = max(1, $aktivitas->count());
    $skala = max(4, (int) (ceil(max(1, (int) $aktivitas->max('total')) / 4) * 4));
    $kiri = 44;
    $kanan = 620;
    $atas = 16;
    $bawah = 176;
    $lebar = 640;
    $tinggi = 214;
    $langkah = $n > 1 ? ($kanan - $kiri) / ($n - 1) : ($kanan - $kiri);
    $pts = $aktivitas->values()->map(fn($it, $i) => [
        'x' => round($kiri + ($n > 1 ? $i * $langkah : $langkah / 2), 1),
        'y' => round($bawah - ($it['total'] / $skala) * ($bawah - $atas), 1),
    ])->all();
    $kurva = 'M' . $pts[0]['x'] . ',' . $pts[0]['y'];
    for ($i = 0; $i < $n - 1; $i++) {
        $p0 = $pts[max($i - 1, 0)];
        $p1 = $pts[$i];
        $p2 = $pts[$i + 1];
        $p3 = $pts[min($i + 2, $n - 1)];
        $c1x = round($p1['x'] + ($p2['x'] - $p0['x']) / 6, 1);
        $c1y = round(min($bawah, $p1['y'] + ($p2['y'] - $p0['y']) / 6), 1);
        $c2x = round($p2['x'] - ($p3['x'] - $p1['x']) / 6, 1);
        $c2y = round(min($bawah, $p2['y'] - ($p3['y'] - $p1['y']) / 6), 1);
        $kurva .= " C{$c1x},{$c1y} {$c2x},{$c2y} {$p2['x']},{$p2['y']}";
    }
    $area = $kurva . ' L' . end($pts)['x'] . ',' . $bawah . ' L' . $pts[0]['x'] . ',' . $bawah . ' Z';
    $tick = collect(range(0, 4))->map(fn($k) => ['nilai' => (int) round($skala * $k / 4), 'y' => round($bawah - ($bawah - $atas) * $k / 4, 1)]);

    /* ---------- Cincin kategori ---------- */
    $warnaCincin = ['#ec4899', '#a78bfa', '#fbbf24', '#38bdf8', '#34d399'];
    $radius = [80, 67, 54, 41, 28];
    $maksKat = max(1, (int) $perKategori->max('proyek_count'));
    $totalKat = (int) $perKategori->sum('proyek_count');

    $status = [
        'disetujui' => ['Publikasi', 'st-hijau'],
        'pending' => ['Review', 'st-kuning'],
        'ditolak' => ['Ditolak', 'st-merah'],
    ];
    $namaPeriode = ['semua' => 'Semua Waktu', 'minggu' => 'Minggu Ini', 'bulan' => 'Bulanan', 'tahun' => 'Tahun Ini'];

    $kartuStat = [
        ['Total Pengguna', $statistik['pengguna'], 'pink', '<circle cx="9" cy="8" r="4"/><path d="M2 21v-1a6 6 0 0 1 12 0v1M16 3a4 4 0 0 1 0 8M22 21v-1a6 6 0 0 0-4-5.6"/>'],
        ['Total Karya', $statistik['proyek'], 'pink', '<path d="M4 4h16v12H4z"/><path d="M8 20h8M12 16v4"/>'],
        ['Perlu Direview', $statistik['pending'], 'pink', '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>'],
        ['Sudah Diproses', $statistik['diproses'], 'pink', '<path d="M20 6L9 17l-5-5"/>'],
    ];
@endphp

@section('content')
    {{-- ===================== STATISTIK ===================== --}}
    <section class="statbar muncul" style="--d:0" aria-label="Ringkasan">
        @foreach ($kartuStat as $s)
            <div class="statbar-sel">
                <div>
                    <strong data-hitung="{{ (int) $s[1] }}">{{ $angka($s[1]) }}</strong>
                    <span>{{ $s[0] }}</span>
                </div>
                <i class="statbar-ikon"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $s[3] !!}</svg></i>
            </div>
        @endforeach
    </section>

    {{-- ===================== GRAFIK + KATEGORI ===================== --}}
    <div class="dash-grid dash-grid-2">
        <section class="kartu-admin muncul" style="--d:1">
            <div class="kepala-bagian">
                <div>
                    <h2>Aktivitas Karya</h2>
                    <p>Jumlah karya yang diunggah selama 12 bulan terakhir</p>
                </div>

                <form method="GET" action="{{ route('admin.dashboard') }}" class="pill-pilih">
                    <span>{{ $tahunDipilih }}</span>

                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M6 9l6 6 6-6" />
                    </svg>

                    <select name="tahun" aria-label="Pilih tahun aktivitas karya" onchange="this.form.submit()">
                        @foreach ($daftarTahun as $tahun)
                            <option value="{{ $tahun }}" @selected((int) $tahunDipilih === (int) $tahun)>
                                {{ $tahun }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>

            <div class="grafik" id="grafik" data-lebar="{{ $lebar }}" data-tinggi="{{ $tinggi }}" data-bawah="{{ $bawah }}">
                <svg viewBox="0 0 {{ $lebar }} {{ $tinggi }}" role="img"
                    aria-label="Grafik jumlah karya yang diunggah per bulan">
                    <defs>
                        <linearGradient id="gArea" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#ec4899" stop-opacity=".22" />
                            <stop offset="100%" stop-color="#ec4899" stop-opacity="0" />
                        </linearGradient>
                        <linearGradient id="gBar" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#ec4899" />
                            <stop offset="100%" stop-color="#f9a8d4" stop-opacity=".35" />
                        </linearGradient>
                    </defs>

                    @foreach ($tick as $t)
                        <line x1="{{ $kiri }}" y1="{{ $t['y'] }}" x2="{{ $kanan }}" y2="{{ $t['y'] }}" class="g-garis" />
                        <text x="{{ $kiri - 10 }}" y="{{ $t['y'] + 4 }}" class="g-sumbu"
                            text-anchor="end">{{ $t['nilai'] }}</text>
                    @endforeach

                    <path d="{{ $area }}" class="g-area" fill="url(#gArea)" />
                    <rect id="gBarAktif" class="g-bar" x="0" y="{{ $bawah }}" width="16" height="0" rx="8"
                        fill="url(#gBar)" />
                    <path d="{{ $kurva }}" class="g-kurva" pathLength="1" />
                    <circle id="gTitik" class="g-titik" cx="{{ end($pts)['x'] }}" cy="{{ end($pts)['y'] }}" r="5" />

                    @foreach ($aktivitas as $i => $it)
                        <text x="{{ $pts[$i]['x'] }}" y="{{ $tinggi - 8 }}" class="g-sumbu"
                            text-anchor="middle">{{ $it['label'] }}</text>
                        <rect class="g-hit" tabindex="0" x="{{ $pts[$i]['x'] - $langkah / 2 }}" y="0" width="{{ $langkah }}"
                            height="{{ $bawah + 10 }}" data-x="{{ $pts[$i]['x'] }}" data-y="{{ $pts[$i]['y'] }}"
                            data-label="{{ $it['penuh'] }}" data-total="{{ $it['total'] }}"
                            aria-label="{{ $it['penuh'] }}: {{ $it['total'] }} karya" />
                    @endforeach
                </svg>
                <div class="g-tip" id="gTip" role="status"><span id="gTipBulan"></span><b id="gTipTotal"></b></div>
            </div>
        </section>

        <section class="kartu-admin muncul" style="--d:2">
            <div class="kepala-bagian">
                <div>
                    <h2>Kategori Karya</h2>
                    <p>Distribusi karya berdasarkan kategori</p>
                </div>
            </div>

            <div class="cincin-wrap">
                <div class="cincin">
                    <svg viewBox="0 0 200 200" role="img" aria-label="Statistik karya per kategori">
                        @foreach ($perKategori as $i => $k)
                            @php
                                $r = $radius[$i];
                                $kel = 2 * M_PI * $r;
                                $maks = $kel * 0.75;
                                $isi = $k->proyek_count > 0 ? max(0.04 * $kel, ($k->proyek_count / $maksKat) * $maks) : 0;
                            @endphp
                            <circle class="c-jalur" cx="100" cy="100" r="{{ $r }}"
                                style="stroke-dasharray: {{ round($maks, 2) }} {{ round($kel, 2) }}" />
                            @if ($isi > 0)
                                <circle class="c-isi" cx="100" cy="100" r="{{ $r }}" stroke="{{ $warnaCincin[$i] }}"
                                    style="--busur: {{ round($isi, 2) }}; --kel: {{ round($kel, 2) }}; animation-delay: {{ 0.25 + $i * 0.12 }}s" />
                            @endif
                        @endforeach
                    </svg>
                    <div class="cincin-isi"><strong
                            data-hitung="{{ $totalKat }}">{{ $angka($totalKat) }}</strong><span>Total Karya</span></div>
                </div>

                <ul class="cincin-legenda">
                    @forelse ($perKategori as $i => $k)
                        <li><i
                                style="background: {{ $warnaCincin[$i] }}"></i><span>{{ $k->nama_kategori }}</span><b>{{ $k->proyek_count }}</b>
                        </li>
                    @empty
                        <li class="teks-redup">Belum ada kategori karya.</li>
                    @endforelse
                </ul>
            </div>
        </section>
    </div>

    {{-- ===================== KARYA TERBARU ===================== --}}
    <section class="kartu-admin muncul" style="--d:3" id="karya-terbaru">
        <div class="kepala-bagian">
            <div>
                <h2>Karya Terbaru</h2>
                <p>Daftar karya siswa yang terakhir diunggah</p>
            </div>
            <form method="GET" action="{{ route('admin.dashboard') }}#karya-terbaru" class="pill-pilih" id="formPeriode">
                <span>{{ $namaPeriode[$periodeDipilih] }}</span>
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6 9l6 6 6-6" />
                </svg>
                <select name="periode" aria-label="Periode karya" onchange="this.form.submit()">
                    @foreach (['semua' => 'Semua Waktu', 'minggu' => 'Minggu Ini', 'bulan' => 'Bulan Ini', 'tahun' => 'Tahun Ini'] as $v => $l)
                        <option value="{{ $v }}" @selected($periodeDipilih === $v)>{{ $l }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="tabel-bungkus">
            <table class="tabel-admin tabel-karya">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Karya</th>
                        <th>Tanggal Unggah</th>
                        <th>Terakhir Diperbarui</th>
                        <th>Pemilik Karya</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th class="kolom-aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($karyaTerbaru as $i => $p)
                        @php $st = $status[$p->status_proyek] ?? [ucfirst($p->status_proyek), 'st-kuning']; @endphp
                        <tr data-id="{{ $p->id_proyek }}" data-judul="{{ $p->judul_proyek }}"
                            data-pemilik="{{ $p->siswa->nama_lengkap ?? 'Siswa' }}"
                            data-kategori="{{ $p->kategori->nama_kategori ?? '-' }}" data-status="{{ $p->status_proyek }}"
                            data-catatan="{{ $p->catatan_verifikasi }}">
                            <td>{{ $karyaTerbaru->firstItem() + $i }}</td>
                            <td><a href="{{ route('admin.proyek.show', $p->id_proyek) }}"
                                    class="tautan-judul">{{ $p->judul_proyek }}</a></td>
                            <td>{{ $p->tanggal_upload?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td>{{ ($p->updated_at ?? $p->tanggal_upload)?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td>{{ $p->siswa->nama_lengkap ?? 'Siswa' }}</td>
                            <td>{{ $p->kategori->nama_kategori ?? '-' }}</td>
                            <td><span class="pill-status {{ $st[1] }}"><i></i>{{ $st[0] }}</span></td>
                            <td class="kolom-aksi">
                                <button type="button" class="titik-tombol" aria-label="Aksi untuk {{ $p->judul_proyek }}"
                                    aria-haspopup="true" aria-expanded="false">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <circle cx="5" cy="12" r="1.6" />
                                        <circle cx="12" cy="12" r="1.6" />
                                        <circle cx="19" cy="12" r="1.6" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="kosong">Belum ada karya pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="baris-halaman">
            <span>Menampilkan {{ $karyaTerbaru->count() }} dari {{ $karyaTerbaru->total() }} karya</span>
            @if ($karyaTerbaru->hasPages())
                @include('admin.partials.paginasi', ['data' => $karyaTerbaru])
            @endif
        </div>
    </section>

    {{-- Menu titik tiga (satu untuk semua baris) --}}
    <div class="menu-aksi" id="menuAksi" role="menu" hidden>
        <button type="button" role="menuitem" id="menuEdit">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z" />
            </svg>Edit Karya
        </button>
        <a role="menuitem" id="menuLihat" href="#">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                <circle cx="12" cy="12" r="3" />
            </svg>Lihat Detail
        </a>
        <button type="button" role="menuitem" id="menuHapus" class="bahaya">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v6M14 11v6" />
            </svg>Hapus Karya
        </button>
    </div>

    {{-- Modal: Edit Karya (tinjau & ubah status) --}}
    <div class="modal-latar" id="modalEdit" hidden>
        <form class="modal" method="POST" action="#" id="formEdit" role="dialog" aria-modal="true"
            aria-labelledby="modalEditJudul">
            @csrf
            <input type="hidden" name="dari_dasbor" value="1">
            <input type="hidden" name="id_modal" id="editIdModal" value="{{ old('id_modal') }}">

            <div class="modal-kepala">
                <span class="modal-ikon"><svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z" />
                    </svg></span>
                <div>
                    <h3 id="modalEditJudul">Edit Karya</h3>
                    <p>Periksa karya dan perbarui status publikasinya.</p>
                </div>
                <button type="button" class="modal-tutup" data-tutup aria-label="Tutup">&times;</button>
            </div>

            <div class="modal-badan">
                <div class="isian"><label for="editJudul">Judul Karya</label><input id="editJudul" type="text" disabled>
                </div>
                <div class="isian"><label for="editPemilik">Pemilik Karya</label><input id="editPemilik" type="text"
                        disabled></div>
                <div class="isian"><label for="editKategori">Kategori</label><input id="editKategori" type="text" disabled>
                </div>
                <div class="isian">
                    <label for="editStatus">Status Karya</label>
                    <select id="editStatus" name="status_proyek">
                        <option value="disetujui">Publikasi</option>
                        <option value="pending">Review</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                </div>
                <div class="isian penuh">
                    <label for="editCatatan">Catatan Review <small id="editCatatanWajib" hidden>(wajib saat
                            ditolak)</small></label>
                    <textarea id="editCatatan" name="catatan_verifikasi" maxlength="255"
                        placeholder="Tulis catatan untuk siswa…"></textarea>
                </div>
            </div>

            <div class="modal-kaki">
                <button type="button" class="tombol-garis" data-tutup>Batal</button>
                <button type="submit" class="tombol-pink">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2zM17 21v-8H7v8M7 3v5h8" />
                    </svg>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- Modal: konfirmasi hapus --}}
    <div class="modal-latar" id="modalHapus" hidden>
        <form class="modal modal-kecil" method="POST" action="#" id="formHapus" role="alertdialog" aria-modal="true"
            aria-labelledby="hapusJudul">
            @csrf @method('DELETE')
            <input type="hidden" name="dari_dasbor" value="1">
            <div class="modal-badan satu">
                <span class="modal-ikon merah"><svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6" />
                    </svg></span>
                <h3 id="hapusJudul">Hapus karya ini?</h3>
                <p>“<b id="hapusNama"></b>” beserta gambar dan komentarnya akan dihapus permanen.</p>
            </div>
            <div class="modal-kaki tengah">
                <button type="button" class="tombol-garis" data-tutup>Batal</button>
                <button type="submit" class="tombol-pink merah">Ya, Hapus</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var $ = function (s, r) { return (r || document).querySelector(s); };
            var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
            var kurangGerak = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            /* ---------- Angka menghitung naik ---------- */
            $$('[data-hitung]').forEach(function (el) {
                var akhir = parseInt(el.dataset.hitung, 10) || 0;
                if (kurangGerak || akhir === 0) return;
                var mulai = null, durasi = 900;
                function langkah(t) {
                    if (mulai === null) mulai = t;
                    var p = Math.min(1, (t - mulai) / durasi), e = 1 - Math.pow(1 - p, 3);
                    el.textContent = Math.round(akhir * e).toLocaleString('id-ID');
                    if (p < 1) requestAnimationFrame(langkah);
                }
                el.textContent = '0';
                requestAnimationFrame(langkah);
            });

            /* ---------- Grafik: sorot bulan saat disentuh ---------- */
            var grafik = $('#grafik');
            if (grafik) {
                var LEBAR = +grafik.dataset.lebar, TINGGI = +grafik.dataset.tinggi, BAWAH = +grafik.dataset.bawah;
                var bar = $('#gBarAktif'), titik = $('#gTitik'), tip = $('#gTip'), tipBulan = $('#gTipBulan'), tipTotal = $('#gTipTotal');
                var hits = $$('.g-hit', grafik);
                function sorot(h) {
                    var x = +h.dataset.x, y = +h.dataset.y;
                    bar.setAttribute('x', x - 8); bar.setAttribute('y', y); bar.setAttribute('height', Math.max(0, BAWAH - y));
                    titik.setAttribute('cx', x); titik.setAttribute('cy', y);
                    tip.style.left = Math.min(88, Math.max(12, x / LEBAR * 100)) + '%';
                    tip.style.top = (y / TINGGI * 100) + '%';
                    tipBulan.textContent = h.dataset.label; tipTotal.textContent = h.dataset.total + ' Karya';
                    tip.classList.add('tampil');
                }
                hits.forEach(function (h) {
                    ['mouseenter', 'focus', 'click', 'touchstart'].forEach(function (ev) { h.addEventListener(ev, function () { sorot(h); }, { passive: true }); });
                });
                if (hits.length) sorot(hits[hits.length - 1]);
            }

            /* ---------- Menu titik tiga + modal ---------- */
            var menu = $('#menuAksi'), barisAktif = null, tombolAktif = null;

            // Pindahkan menu dan modal keluar dari main
            // agar posisi fixed mengikuti seluruh viewport
            if (menu) {
                document.body.appendChild(menu);
            }

            var modalEdit = $('#modalEdit');
            var modalHapus = $('#modalHapus');

            if (modalEdit) {
                document.body.appendChild(modalEdit);
            }

            if (modalHapus) {
                document.body.appendChild(modalHapus);
            }
            var urlVerifikasi = @json(route('admin.proyek.verifikasi', '__ID__'));
            var urlHapus = @json(route('admin.proyek.destroy', '__ID__'));
            var urlLihat = @json(route('admin.proyek.show', '__ID__'));

            function tutupMenu() { menu.hidden = true; if (tombolAktif) tombolAktif.setAttribute('aria-expanded', 'false'); tombolAktif = null; }
            $$('.titik-tombol').forEach(function (t) {
                t.addEventListener('click', function (e) {
                    e.stopPropagation();
                    if (tombolAktif === t) { tutupMenu(); return; }
                    tutupMenu();
                    barisAktif = t.closest('tr'); tombolAktif = t;
                    t.setAttribute('aria-expanded', 'true');

                    barisAktif = t.closest('tr');
                    $('#menuLihat').href = urlLihat.replace('__ID__', barisAktif.dataset.id);

                    // Tampilkan menu sebelum menghitung ukurannya
                    menu.hidden = false;

                    // Ambil ukuran dan posisi tombol
                    var r = t.getBoundingClientRect();
                    var lebarMenu = menu.offsetWidth;
                    var tinggiMenu = menu.offsetHeight;
                    var jarak = 6;
                    var batas = 12;

                    // Hitung posisi horizontal
                    var kiri = Math.max(
                        12,
                        Math.min(
                            window.innerWidth - lebarMenu - 16,
                            r.right - lebarMenu
                        )
                    );

                    // Hitung posisi vertikal
                    var ruangBawah = window.innerHeight - r.bottom - batas;
                    var ruangAtas = r.top - batas;
                    var atas;

                    if (ruangBawah >= tinggiMenu + jarak) {
                        atas = r.bottom + jarak;
                    } else if (ruangAtas >= tinggiMenu + jarak) {
                        atas = r.top - tinggiMenu - jarak;
                    } else {
                        atas = Math.max(
                            batas,
                            Math.min(
                                r.bottom + jarak,
                                window.innerHeight - tinggiMenu - batas
                            )
                        );
                    }

                    menu.style.left = kiri + 'px';
                    menu.style.top = atas + 'px';
                });
            });

            document.addEventListener('click', function (e) { if (!menu.contains(e.target)) tutupMenu(); });
            window.addEventListener('scroll', tutupMenu, { passive: true });
            window.addEventListener('resize', tutupMenu);

            function bukaModal(m) { m.hidden = false; document.body.classList.add('modal-buka'); var f = $('input:not([disabled]):not([type=hidden]), select, textarea, button', m); if (f) setTimeout(function () { f.focus(); }, 60); }
            function tutupModal(m) { m.hidden = true; if (!$('.modal-latar:not([hidden])')) document.body.classList.remove('modal-buka'); }
            $$('.modal-latar').forEach(function (m) {
                m.addEventListener('mousedown', function (e) { if (e.target === m) tutupModal(m); });
                $$('[data-tutup]', m).forEach(function (b) { b.addEventListener('click', function () { tutupModal(m); }); });
            });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') $$('.modal-latar:not([hidden])').forEach(tutupModal); });

            /* Edit */
            var status = $('#editStatus'), catatan = $('#editCatatan'), wajib = $('#editCatatanWajib');
            function aturWajib() { var tolak = status.value === 'ditolak'; catatan.required = tolak; wajib.hidden = !tolak; }
            status.addEventListener('change', aturWajib);
            function isiEdit(tr) {
                $('#formEdit').action = urlVerifikasi.replace('__ID__', tr.dataset.id);
                $('#editIdModal').value = tr.dataset.id;
                $('#editJudul').value = tr.dataset.judul; $('#editPemilik').value = tr.dataset.pemilik; $('#editKategori').value = tr.dataset.kategori;
                status.value = tr.dataset.status; catatan.value = tr.dataset.catatan || ''; aturWajib();
            }
            $('#menuEdit').addEventListener('click', function () { var tr = barisAktif; tutupMenu(); if (!tr) return; isiEdit(tr); bukaModal($('#modalEdit')); });

            /* Hapus */
            $('#menuHapus').addEventListener('click', function () {
                var tr = barisAktif; tutupMenu(); if (!tr) return;
                $('#formHapus').action = urlHapus.replace('__ID__', tr.dataset.id);
                $('#hapusNama').textContent = tr.dataset.judul;
                bukaModal($('#modalHapus'));
            });

            /* Buka kembali modal bila validasi gagal (mis. ditolak tanpa catatan) */
            @if ($errors->any() && old('dari_dasbor') && old('id_modal'))
                var gagal = document.querySelector('tr[data-id="{{ (int) old('id_modal') }}"]');
                if (gagal) { isiEdit(gagal); status.value = @json(old('status_proyek')); catatan.value = @json(old('catatan_verifikasi', '')); aturWajib(); bukaModal($('#modalEdit')); }
            @endif
                            })();
    </script>
@endpush