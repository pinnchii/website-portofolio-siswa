@extends('admin.layouts.app')
@section('title', 'Detail Karya Siswa')
@section('judul', 'Detail Karya Siswa')
@section('subjudul', 'Periksa karya, atur moderasi, dan kelola komentar.')

@php
    $statusKarya = [
        'disetujui' => ['Dipublikasikan', 'st-hijau'],
        'pending'   => ['Menunggu review', 'st-kuning'],
        'ditolak'   => ['Ditolak', 'st-merah'],
    ][$proyek->status_proyek] ?? ['Menunggu review', 'st-kuning'];
    $warna = $proyek->kategori->warna_tema ?? '#ec4899';
    $namaSiswa = $proyek->siswa->nama_lengkap ?? 'Siswa';
    $inisialAdmin = auth('admin')->user()?->inisial ?? 'AD';
    $jumlahKomentar = $komentar->count();
    $bukaKomentar = $errors->has('isi_komentar') || str_contains((string) session('success'), 'omentar');
    $tgl = fn ($t) => $t?->translatedFormat('d M Y, H:i') ?? '-';
@endphp

@section('content')
    {{-- ---------- Info siswa ---------- --}}
    <div class="dk-info muncul">
        <div class="dk-siswa">
            <i class="kk-avatar besar">{{ $proyek->siswa?->inisial ?? 'S' }}</i>
            <div>
                <small>INFORMASI SISWA</small>
                <b>{{ $namaSiswa }} · <span class="teks-pink">{{ $proyek->siswa->kelas ?? '-' }}</span></b>
            </div>
        </div>
        <span class="dk-tgl">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 10h18"/></svg>
            Diajukan: <b>{{ $proyek->tanggal_upload?->translatedFormat('d M Y') }}</b>
        </span>
    </div>

    <div class="dk-grid">
        {{-- ---------- Galeri gambar ---------- --}}
        <section class="kartu-admin muncul" style="--d:1" id="dkGaleri">
            @if ($gambar->isEmpty())
                <div class="dk-utama"><span class="kosong">Karya ini belum punya gambar.</span></div>
            @else
                <div class="dk-utama">
                    <img id="dkUtama" src="{{ $gambar[0]['url'] }}" alt="Gambar karya {{ $proyek->judul_proyek }}">
                    <span class="dk-hitung" id="dkHitung">1 / {{ $gambar->count() }}</span>
                </div>
                <p class="dk-ket" id="dkKet">{{ $gambar[0]['ket'] }}</p>
                <div class="dk-thumbs">
                    <button type="button" class="dk-nav" id="dkPrev" aria-label="Gambar sebelumnya"><svg viewBox="0 0 24 24"><path d="M15 18l-6-6 6-6"/></svg></button>
                    <div class="dk-thumb-list">
                        @foreach ($gambar as $i => $g)
                            <button type="button" class="dk-thumb @if ($i === 0) aktif @endif" data-i="{{ $i }}" data-url="{{ $g['url'] }}" data-ket="{{ $g['ket'] }}" aria-label="Gambar {{ $i + 1 }}">
                                <img src="{{ $g['url'] }}" alt="" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                    <button type="button" class="dk-nav" id="dkNext" aria-label="Gambar berikutnya"><svg viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg></button>
                </div>
            @endif
        </section>

        {{-- ---------- Kolom kanan ---------- --}}
        <div class="dk-kolom">
            <section class="kartu-admin muncul" style="--d:2">
                <h3 class="dk-judul-kartu">Performa Karya</h3>
                <div class="dk-mini">
                    <div><svg viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg><b>{{ number_format($proyek->jumlah_view, 0, ',', '.') }}</b><small>Dilihat</small></div>
                    <div><svg viewBox="0 0 24 24"><path d="M8 6l-6 6 6 6M16 6l6 6-6 6"/></svg><b>{{ $proyek->teknologi->count() }}</b><small>Teknologi</small></div>
                    <div><svg viewBox="0 0 24 24"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg><b>{{ $jumlahKomentar }}</b><small>Komentar</small></div>
                </div>
            </section>

            <section class="kartu-admin muncul" style="--d:3">
                <h3 class="dk-judul-kartu">Riwayat Waktu</h3>
                <ul class="dk-riwayat">
                    <li><span><svg viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-3-6.7L21 8M21 3v5h-5"/></svg>Terakhir diperbarui</span><b>{{ $tgl($proyek->updated_at ?? $proyek->tanggal_upload) }}</b></li>
                    <li><span><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>Diajukan</span><b>{{ $tgl($proyek->tanggal_upload) }}</b></li>
                    <li><span><svg viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg>Status Review</span><b><span class="pill-status {{ $statusKarya[1] }}"><i></i>{{ $statusKarya[0] }}</span></b></li>
                    @if ($proyek->verifikator)
                        <li><span><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>Ditinjau oleh</span><b>{{ $proyek->verifikator->nama_lengkap }}</b></li>
                    @endif
                </ul>
                @if ($proyek->catatan_verifikasi)
                    <p class="dk-catatan"><b>Catatan review:</b> {{ $proyek->catatan_verifikasi }}</p>
                @endif
            </section>

            <section class="kartu-admin muncul" style="--d:4">
                <h3 class="dk-judul-kartu">Moderasi Karya</h3>
                <div class="dk-moderasi">
                    @if ($proyek->status_proyek !== 'disetujui')
                        <form method="POST" action="{{ route('admin.proyek.verifikasi', $proyek->id_proyek) }}">
                            @csrf <input type="hidden" name="status_proyek" value="disetujui">
                            <button type="submit" class="tombol-pink penuh-lebar"><svg viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg>Setujui Karya</button>
                        </form>
                    @endif
                    @if ($proyek->status_proyek !== 'ditolak')
                        <button type="button" class="tombol-garis merah penuh-lebar" data-modal-buka="#modalTolak"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M15 9l-6 6M9 9l6 6"/></svg>Tolak Karya</button>
                    @endif
                    @if ($proyek->status_proyek !== 'pending')
                        <form method="POST" action="{{ route('admin.proyek.verifikasi', $proyek->id_proyek) }}">
                            @csrf <input type="hidden" name="status_proyek" value="pending">
                            <button type="submit" class="tombol-garis penuh-lebar">Kembalikan ke Review</button>
                        </form>
                    @endif
                    <button type="button" class="tautan-bahaya" data-modal-buka="#modalHapus">Hapus Karya</button>
                </div>
            </section>
        </div>
    </div>

    {{-- ---------- Deskripsi & Komentar ---------- --}}
    <section class="kartu-admin muncul" style="--d:5" id="komentar">
        <div class="dk-tab" role="tablist">
            <button type="button" role="tab" data-tab="deskripsi" class="@unless ($bukaKomentar) aktif @endunless">Deskripsi</button>
            <button type="button" role="tab" data-tab="komentar" class="@if ($bukaKomentar) aktif @endif">Komentar ({{ $jumlahKomentar }})</button>
        </div>

        <div class="dk-panel" id="panel-deskripsi" @if ($bukaKomentar) hidden @endif>
            <div class="dk-desk">
                <div>
                    <span class="chip-pink">{{ $proyek->judul_proyek }}</span>
                    <h3>Tentang Karya</h3>
                    <p>{{ $proyek->deskripsi }}</p>
                    @if ($proyek->link_demo || $proyek->link_source_code)
                        <div class="dk-link">
                            @if ($proyek->link_demo)<a class="tombol-garis" href="{{ $proyek->link_demo }}" target="_blank" rel="noopener noreferrer">Buka Demo</a>@endif
                            @if ($proyek->link_source_code)<a class="tombol-garis" href="{{ $proyek->link_source_code }}" target="_blank" rel="noopener noreferrer">Kode Sumber</a>@endif
                        </div>
                    @endif
                </div>
                <div class="dk-samping">
                    <div>
                        <h4>Teknologi yang Digunakan</h4>
                        <div class="chip-daftar">
                            @forelse ($proyek->teknologi as $t)<span class="chip-pink">{{ $t->nama_teknologi }}</span>@empty<span class="bantuan">Belum diisi.</span>@endforelse
                        </div>
                    </div>
                    <div>
                        <h4>Kategori Karya</h4>
                        <div class="chip-daftar"><a class="chip-pink chip-biru" href="{{ $proyek->kategori ? route('admin.kategori.show', $proyek->id_kategori) : '#' }}">{{ $proyek->kategori->nama_kategori ?? '-' }}</a></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dk-panel" id="panel-komentar" @unless ($bukaKomentar) hidden @endunless>
            <form class="dk-kform" method="POST" action="{{ route('admin.proyek.komentar', $proyek->id_proyek) }}">
                @csrf
                <div class="dk-kform-baris">
                    <i class="kk-avatar besar">{{ $inisialAdmin }}</i>
                    <textarea name="isi_komentar" required minlength="3" maxlength="1000" placeholder="Tulis balasan atau catatan pengulas...">{{ old('isi_komentar') }}</textarea>
                </div>
                <div class="dk-kform-kaki">
                    <span>Menampilkan <b id="kTampil">{{ min(5, $jumlahKomentar) }}</b> dari {{ $jumlahKomentar }} komentar terbaru</span>
                    <button type="submit" class="tombol-pink">Kirim Komentar</button>
                </div>
            </form>

            @if ($komentar->isEmpty())
                <p class="kosong">Belum ada komentar pada karya ini.</p>
            @else
                <ul class="dk-klist" id="kList">
                    @foreach ($komentar as $k)
                        @php $penulisKarya = $k->id_siswa && $k->id_siswa === $proyek->id_siswa; @endphp
                        <li class="dk-k @if ($k->status !== 'tampil') tersembunyi @endif" @if ($loop->index >= 5) hidden @endif>
                            <i class="kk-avatar besar">{{ strtoupper(mb_substr($k->penulis, 0, 1) . mb_substr(strstr($k->penulis, ' ') ?: '', 1, 1)) }}</i>
                            <div class="dk-k-isi">
                                <div class="dk-k-kepala">
                                    <b>{{ $k->penulis }}</b>
                                    @if ($k->dari_admin)<span class="lencana">Admin</span>
                                    @elseif ($penulisKarya)<span class="lencana">Penulis</span>
                                    @elseif ($k->id_siswa)<span class="lencana biru">Siswa{{ $k->siswa?->kelas ? ' · ' . $k->siswa->kelas : '' }}</span>
                                    @else<span class="lencana kuning">Pengunjung</span>@endif
                                    @if ($k->status !== 'tampil')<span class="lencana kuning">Disembunyikan</span>@endif
                                    <small>{{ $k->tanggal_komentar?->diffForHumans() }}</small>
                                </div>
                                <p>{{ $k->isi_komentar }}</p>
                                <div class="dk-k-aksi">
                                    <form method="POST" action="{{ route('admin.komentar.toggle', $k->id_komentar) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="tombol-kecil">{{ $k->status === 'tampil' ? 'Sembunyikan' : 'Tampilkan' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.komentar.destroy', $k->id_komentar) }}" onsubmit="return confirm('Hapus komentar ini secara permanen?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="tombol-kecil merah">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
                @if ($jumlahKomentar > 5)
                    <button type="button" class="tombol-garis dk-lagi" id="kLagi">Muat komentar lainnya</button>
                @endif
            @endif
        </div>
    </section>

    <a class="link-kembali" href="{{ route('admin.proyek.index') }}"><svg viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>Kembali ke Karya Siswa</a>

    {{-- ---------- Modal: Tolak karya ---------- --}}
    <div class="modal-latar" id="modalTolak" hidden>
        <form class="modal" method="POST" action="{{ route('admin.proyek.verifikasi', $proyek->id_proyek) }}" role="dialog" aria-modal="true" aria-labelledby="tolakJudul">
            @csrf <input type="hidden" name="status_proyek" value="ditolak">
            <div class="modal-kepala">
                <span class="modal-ikon merah"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M15 9l-6 6M9 9l6 6"/></svg></span>
                <div><h3 id="tolakJudul">Tolak Karya</h3><p>Tulis alasan agar siswa tahu apa yang perlu diperbaiki.</p></div>
                <button type="button" class="modal-tutup" data-tutup aria-label="Tutup">&times;</button>
            </div>
            <div class="modal-badan">
                <div class="isian penuh">
                    <label for="catatanTolak">Catatan untuk siswa</label>
                    <textarea id="catatanTolak" name="catatan_verifikasi" required maxlength="255" placeholder="Contoh: Deskripsi karya belum jelas, mohon lengkapi fitur utamanya.">{{ old('status_proyek') === 'ditolak' ? old('catatan_verifikasi') : '' }}</textarea>
                </div>
            </div>
            <div class="modal-kaki">
                <button type="button" class="tombol-garis" data-tutup>Batal</button>
                <button type="submit" class="tombol-pink merah">Tolak Karya</button>
            </div>
        </form>
    </div>

    {{-- ---------- Modal: Hapus karya ---------- --}}
    <div class="modal-latar" id="modalHapus" hidden>
        <form class="modal modal-kecil" method="POST" action="{{ route('admin.proyek.destroy', $proyek->id_proyek) }}" role="alertdialog" aria-modal="true" aria-labelledby="hapusJudul">
            @csrf @method('DELETE')
            <div class="modal-badan satu">
                <span class="modal-ikon merah"><svg viewBox="0 0 24 24"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg></span>
                <h3 id="hapusJudul">Hapus karya ini?</h3>
                <p>“<b>{{ $proyek->judul_proyek }}</b>” beserta gambar dan {{ $jumlahKomentar }} komentarnya akan dihapus permanen.</p>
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
    var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

    /* Tab Deskripsi / Komentar */
    var tabs = $$('.dk-tab button');
    function pilihTab(nama) {
        tabs.forEach(function (b) { b.classList.toggle('aktif', b.dataset.tab === nama); });
        $$('.dk-panel').forEach(function (p) { p.hidden = p.id !== 'panel-' + nama; });
    }
    tabs.forEach(function (b) { b.addEventListener('click', function () { pilihTab(b.dataset.tab); }); });
    if (location.hash === '#komentar') pilihTab('komentar');

    /* Penampil gambar */
    var thumbs = $$('.dk-thumb');
    if (thumbs.length) {
        var idx = 0, utama = document.getElementById('dkUtama'), hitung = document.getElementById('dkHitung'), ket = document.getElementById('dkKet');
        function tampil(i) {
            idx = (i + thumbs.length) % thumbs.length;
            utama.src = thumbs[idx].dataset.url; ket.textContent = thumbs[idx].dataset.ket;
            hitung.textContent = (idx + 1) + ' / ' + thumbs.length;
            thumbs.forEach(function (t, n) { t.classList.toggle('aktif', n === idx); });
            thumbs[idx].scrollIntoView({ block: 'nearest', inline: 'center', behavior: 'smooth' });
        }
        thumbs.forEach(function (t, n) { t.addEventListener('click', function () { tampil(n); }); });
        document.getElementById('dkPrev').addEventListener('click', function () { tampil(idx - 1); });
        document.getElementById('dkNext').addEventListener('click', function () { tampil(idx + 1); });
    }

    /* Muat komentar lainnya */
    var lagi = document.getElementById('kLagi');
    if (lagi) lagi.addEventListener('click', function () {
        var sembunyi = $$('#kList .dk-k[hidden]').slice(0, 5);
        sembunyi.forEach(function (li) { li.hidden = false; });
        document.getElementById('kTampil').textContent = $$('#kList .dk-k:not([hidden])').length;
        if (!$$('#kList .dk-k[hidden]').length) lagi.remove();
    });

    /* Buka kembali modal tolak bila validasi gagal */
    @if ($errors->has('catatan_verifikasi'))
        if (window.bukaModalAdmin) window.bukaModalAdmin(document.getElementById('modalTolak'));
    @endif
})();
</script>
@endpush
