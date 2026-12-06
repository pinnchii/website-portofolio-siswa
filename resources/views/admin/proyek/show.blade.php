@extends('admin.layouts.app')
@section('title', $proyek->judul_proyek)
@section('judul', 'Detail Karya Siswa')
@section('subjudul', 'Melihat dan memeriksa detail karya yang telah diunggah oleh siswa.')

@php
    $siswa = $proyek->siswa;
    $angka = fn ($x) => number_format((int) $x, 0, ',', '.');
    $gambar = collect([['url' => $proyek->thumbnail_url, 'ket' => 'Tampilan utama karya']])
        ->concat($proyek->galeri->map(fn ($g, $i) => ['url' => $g->url, 'ket' => $g->keterangan ?: 'Gambar pendukung ' . ($i + 1)]))
        ->values();
    $status = [
        'disetujui' => ['Disetujui', 'status-hijau'],
        'pending'   => ['Menunggu Verifikasi', 'status-kuning'],
        'ditolak'   => ['Ditolak', 'status-merah'],
    ][$proyek->status_proyek] ?? [ucfirst($proyek->status_proyek), 'status-kuning'];
    $inisial = fn (?string $nama) => strtoupper(collect(preg_split('/\s+/', trim($nama ?? '')))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode(''));
    $tabAwal = request('tab') === 'komentar' || session('tab') === 'komentar' ? 'komentar' : 'deskripsi';
@endphp

@section('content')
    {{-- ===================== STRIP INFO SISWA ===================== --}}
    <section class="strip-info">
        @if ($siswa)
            <div class="strip-siswa">
                <span class="avatar-sedang">
                    @if ($siswa->foto_url)<img src="{{ $siswa->foto_url }}" alt="">@else{{ $siswa->inisial }}@endif
                </span>
                <div>
                    <small>Informasi Siswa</small>
                    <b>{{ $siswa->nama_lengkap }}</b>
                    <span>{{ collect([$siswa->kelas, $siswa->jurusan])->filter()->implode(' • ') }}</span>
                </div>
            </div>
        @endif
        <div class="strip-kanan">
            <span class="status {{ $status[1] }}">{{ $status[0] }}</span>
            @if ($proyek->tanggal_upload)
                <span class="strip-tanggal">
                    <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>
                    Diunggah: {{ $proyek->tanggal_upload->translatedFormat('d M Y') }}
                </span>
            @endif
        </div>
    </section>

    <div class="grid-detail-admin">
        {{-- ===================== KIRI ===================== --}}
        <div class="kolom-kiri">
            <section class="kartu-admin carousel">
                <h2 class="judul-karya">{{ $proyek->judul_proyek }}</h2>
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
                                <button type="button" @class(['thumb', 'aktif' => $loop->first]) data-src="{{ $g['url'] }}" data-alt="{{ $g['ket'] }}" aria-label="Lihat {{ $g['ket'] }}">
                                    <img src="{{ $g['url'] }}" alt="" loading="lazy">
                                </button>
                            @endforeach
                        </div>
                        <button type="button" class="carousel-panah" id="gambarSesudah" aria-label="Gambar berikutnya">›</button>
                    </div>
                @endif
            </section>

            <section class="kartu-admin tab-kartu">
                <div class="tab-daftar" role="tablist">
                    <button type="button" role="tab" id="tab-deskripsi" aria-controls="panel-deskripsi" @class(['tab', 'aktif' => $tabAwal === 'deskripsi'])>Deskripsi</button>
                    <button type="button" role="tab" id="tab-komentar" aria-controls="panel-komentar" @class(['tab', 'aktif' => $tabAwal === 'komentar'])>Komentar ({{ $komentar->count() }})</button>
                </div>

                <div class="tab-panel" id="panel-deskripsi" role="tabpanel" @if ($tabAwal !== 'deskripsi') hidden @endif>
                    <div class="deskripsi-grid">
                        <div>
                            <span class="label-kategori">{{ $proyek->kategori?->nama_kategori ?? 'Tanpa kategori' }}</span>
                            <h3>Tentang Karya</h3>
                            <div class="deskripsi-isi">{!! nl2br(e($proyek->deskripsi)) !!}</div>
                        </div>
                        <div class="deskripsi-samping">
                            <h4>Teknologi yang Digunakan</h4>
                            @if ($proyek->teknologi->isNotEmpty())
                                <div class="chip-daftar">
                                    @foreach ($proyek->teknologi as $t)<span class="chip warna-{{ $loop->index % 4 }}">{{ $t->nama_teknologi }}</span>@endforeach
                                </div>
                            @else
                                <p class="teks-redup">Belum dicantumkan.</p>
                            @endif

                            <h4>Kategori Karya</h4>
                            @if ($proyek->kategori)
                                <a href="{{ route('admin.kategori.show', $proyek->id_kategori) }}" class="chip warna-1">{{ $proyek->kategori->nama_kategori }}</a>
                            @endif

                            <h4>Tautan</h4>
                            <div class="tautan-daftar">
                                @if ($proyek->link_demo)<a href="{{ $proyek->link_demo }}" target="_blank" rel="noopener noreferrer">Buka Demo ↗</a>@endif
                                @if ($proyek->link_source_code)<a href="{{ $proyek->link_source_code }}" target="_blank" rel="noopener noreferrer">Kode Sumber ↗</a>@endif
                                @if (! $proyek->link_demo && ! $proyek->link_source_code)<p class="teks-redup">Tidak ada tautan.</p>@endif
                                @if ($proyek->status_proyek === 'disetujui')
                                    <a href="{{ route('proyek.show', $proyek) }}" target="_blank" rel="noopener">Lihat di Website ↗</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-panel" id="panel-komentar" role="tabpanel" @if ($tabAwal !== 'komentar') hidden @endif>
                    <ul class="daftar-komentar">
                        @forelse ($komentar as $k)
                            <li @class(['tersembunyi' => $k->status !== 'tampil'])>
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
                                        @if ($k->status !== 'tampil')<span class="label label-abu">Disembunyikan</span>@endif
                                        @if ($k->tanggal_komentar)<time>{{ $k->tanggal_komentar->diffForHumans() }}</time>@endif
                                    </div>
                                    <p>{{ $k->isi_komentar }}</p>
                                    @if ($k->email_pengunjung)<small class="teks-redup">{{ $k->email_pengunjung }}</small>@endif
                                    <div class="komentar-aksi">
                                        <form method="POST" action="{{ route('admin.komentar.toggle', $k->id_komentar) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit">{{ $k->status === 'tampil' ? 'Sembunyikan' : 'Tampilkan' }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.komentar.destroy', $k->id_komentar) }}" onsubmit="return confirm('Hapus komentar ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="aksi-merah">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </li>
                        @empty
                            <li class="komentar-kosong">Belum ada komentar untuk karya ini.</li>
                        @endforelse
                    </ul>
                </div>
            </section>

            <a href="{{ route('admin.proyek.index') }}" class="tautan-kembali"><span>←</span> Kembali ke Karya Siswa</a>
        </div>

        {{-- ===================== KANAN ===================== --}}
        <aside class="kolom-kanan">
            <section class="kartu-admin">
                <h2 class="kartu-judul">Performa Karya</h2>
                <div class="performa">
                    <div><span class="performa-ikon"><svg viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg></span><b>{{ $angka($proyek->jumlah_view) }}</b><small>Dilihat</small></div>
                    <div><span class="performa-ikon"><svg viewBox="0 0 24 24"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg></span><b>{{ $angka($komentar->count()) }}</b><small>Komentar</small></div>
                    <div><span class="performa-ikon"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="3"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 9"/></svg></span><b>{{ $angka($gambar->count()) }}</b><small>Gambar</small></div>
                </div>
            </section>

            <section class="kartu-admin">
                <h2 class="kartu-judul">Riwayat Waktu</h2>
                <dl class="riwayat">
                    <div><dt>Diunggah</dt><dd>{{ $proyek->tanggal_upload?->translatedFormat('d M Y, H:i') ?? '-' }}</dd></div>
                    <div><dt>Diubah</dt><dd>{{ $proyek->updated_at?->translatedFormat('d M Y, H:i') ?? '-' }}</dd></div>
                    <div><dt>Status</dt><dd><span class="status {{ $status[1] }}">{{ $status[0] }}</span></dd></div>
                    @if ($proyek->verifikator)
                        <div><dt>Diverifikasi oleh</dt><dd>{{ $proyek->verifikator->nama_lengkap }}</dd></div>
                    @endif
                </dl>
                @if ($proyek->catatan_verifikasi)
                    <p class="catatan-lama"><b>Catatan:</b> {{ $proyek->catatan_verifikasi }}</p>
                @endif
            </section>

            <section class="kartu-admin">
                <h2 class="kartu-judul">Moderasi Karya</h2>
                <form method="POST" action="{{ route('admin.proyek.verifikasi', $proyek->id_proyek) }}" class="form-moderasi">
                    @csrf
                    <label for="catatan_verifikasi">Catatan untuk siswa</label>
                    <textarea id="catatan_verifikasi" name="catatan_verifikasi" rows="3" maxlength="255" placeholder="Wajib diisi jika karya ditolak">{{ old('catatan_verifikasi') }}</textarea>
                    <button type="submit" name="status_proyek" value="disetujui" class="tombol-pink lebar" @disabled($proyek->status_proyek === 'disetujui')>
                        <svg viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg> Setujui Karya
                    </button>
                    <button type="submit" name="status_proyek" value="ditolak" class="tombol-garis lebar" @disabled($proyek->status_proyek === 'ditolak')>
                        <svg viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12"/></svg> Tolak Karya
                    </button>
                    @if ($proyek->status_proyek !== 'pending')
                        <button type="submit" name="status_proyek" value="pending" class="tombol-teks">Kembalikan ke Menunggu</button>
                    @endif
                </form>
                <form method="POST" action="{{ route('admin.proyek.destroy', $proyek->id_proyek) }}" class="form-hapus-karya"
                      onsubmit="return confirm('Hapus karya ini beserta semua gambarnya? Tindakan ini tidak bisa dibatalkan.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="tombol-teks aksi-merah">Hapus Karya</button>
                </form>
            </section>
        </aside>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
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
        }
        thumbs.forEach(function (t, i) { t.addEventListener('click', function () { tampilkan(i); }); });
        var a = document.getElementById('gambarSebelum'), b = document.getElementById('gambarSesudah');
        if (a) a.addEventListener('click', function () { tampilkan(posisi - 1); });
        if (b) b.addEventListener('click', function () { tampilkan(posisi + 1); });

        /* Tab */
        var tabs = document.querySelectorAll('.tab-daftar .tab');
        tabs.forEach(function (t) {
            t.addEventListener('click', function () {
                tabs.forEach(function (x) {
                    var aktif = x === t;
                    x.classList.toggle('aktif', aktif);
                    document.getElementById(x.getAttribute('aria-controls')).hidden = !aktif;
                });
                // Simpan tab di URL agar setelah sembunyikan/hapus komentar tetap di tab Komentar
                history.replaceState(null, '', t.id === 'tab-komentar' ? '?tab=komentar' : location.pathname);
            });
        });
    })();
</script>
@endpush