@extends('admin.layouts.app')
@section('title', 'Kategori')
@section('judul', 'Kategori')
@section('subjudul', 'Kelola dan lihat semua karya siswa berdasarkan kategori.')

@php
    // Gaya kartu: pakai kode ikon kategori, kalau kosong tebak dari nama
    $gayaKategori = function ($k) {
        $n = strtolower(($k->icon ?? '') . ' ' . $k->nama_kategori);
        return match (true) {
            str_contains($n, 'mobile') || str_contains($n, 'android') => 'mobile',
            str_contains($n, 'game') => 'game',
            (bool) preg_match('/\bui\b|ui\/ux|desain|design/', $n) => 'ui',
            str_contains($n, 'web') => 'web',
            default => 'lain',
        };
    };
    $ikon = [
        'web'    => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
        'mobile' => '<rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>',
        'game'   => '<rect x="2" y="6" width="20" height="12" rx="4"/><path d="M6 12h4M8 10v4"/><circle cx="16" cy="11" r=".8"/><circle cx="18" cy="13" r=".8"/>',
        'ui'     => '<path d="M12 3a9 9 0 1 0 0 18c1 0 1.5-.8 1.5-1.6 0-.5-.2-.9-.5-1.2-.3-.3-.5-.7-.5-1.2 0-.9.7-1.6 1.6-1.6H16a5 5 0 0 0 5-5c0-4.1-4-7.4-9-7.4z"/><circle cx="7.5" cy="11" r="1"/><circle cx="10" cy="7" r="1"/><circle cx="15" cy="7" r="1"/>',
        'lain'   => '<path d="M3 7l9-4 9 4-9 4-9-4z"/><path d="M3 12l9 4 9-4M3 17l9 4 9-4"/>',
    ];
    // Buka lagi popup form jika validasi gagal
    $bukaForm = $errors->hasAny(['nama_kategori', 'deskripsi', 'icon']);
    $idEditLama = old('_id_edit');
@endphp

@section('content')
    {{-- ===================== BANNER ===================== --}}
    <section class="banner-kategori">
        <div class="banner-teks">
            <h2>Jelajahi Karya<br>Berdasarkan Kategori</h2>
            <p>Temukan berbagai karya dari teman-teman kreatif sesuai dengan minatmu!</p>
            <label class="cari-banner">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
                <span class="sr-only">Cari kategori</span>
                <input type="search" id="cariKategori" placeholder="Cari kategori...">
            </label>
        </div>
        <div class="banner-hiasan" aria-hidden="true">
            <span class="hiasan-kotak k1"><svg viewBox="0 0 24 24">{!! $ikon['web'] !!}</svg></span>
            <span class="hiasan-kotak k2"><svg viewBox="0 0 24 24">{!! $ikon['game'] !!}</svg></span>
            <span class="hiasan-kotak k3"><svg viewBox="0 0 24 24">{!! $ikon['mobile'] !!}</svg></span>
            <span class="hiasan-kotak k4"><svg viewBox="0 0 24 24">{!! $ikon['ui'] !!}</svg></span>
        </div>
    </section>

    {{-- ===================== DAFTAR KATEGORI ===================== --}}
    <section class="kartu-admin">
        <div class="kepala-bagian">
            <div>
                <h2>Pilih Kategori</h2>
                <p>Jelajahi karya berdasarkan kategori dan temukan yang paling kamu suka.</p>
            </div>
            <button type="button" class="tombol-pink" id="tombolTambah">
                <svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                Tambah Kategori
            </button>
        </div>

        @if ($items->isEmpty())
            <div class="kosong">Belum ada kategori. Klik <b>Tambah Kategori</b> untuk membuat yang pertama.</div>
        @else
            <div class="bento-kategori" id="daftarKategori">
                @foreach ($items as $k)
                    @php $gaya = $gayaKategori($k); @endphp
                    <article class="kat-admin kat-{{ $gaya }}" data-nama="{{ strtolower($k->nama_kategori) }}">
                        <div class="kat-admin-kepala">
                            <div>
                                <h3>{{ $k->nama_kategori }}</h3>
                                <span class="kat-jumlah">{{ number_format($k->proyek_count, 0, ',', '.') }} Karya</span>
                            </div>
                            <details class="menu-titik">
                                <summary aria-label="Menu {{ $k->nama_kategori }}">
                                    <svg viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.6"/><circle cx="12" cy="12" r="1.6"/><circle cx="12" cy="19" r="1.6"/></svg>
                                </summary>
                                <div class="menu-titik-isi">
                                    <button type="button" class="aksi-edit"
                                            data-id="{{ $k->id_kategori }}"
                                            data-nama="{{ $k->nama_kategori }}"
                                            data-deskripsi="{{ $k->deskripsi }}"
                                            data-icon="{{ $k->icon }}"
                                            data-url="{{ route('admin.kategori.update', $k->id_kategori) }}">
                                        <svg viewBox="0 0 24 24"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg> Edit Kategori
                                    </button>
                                    <button type="button" class="aksi-hapus"
                                            data-nama="{{ $k->nama_kategori }}"
                                            data-jumlah="{{ $k->proyek_count }}"
                                            data-url="{{ route('admin.kategori.destroy', $k->id_kategori) }}">
                                        <svg viewBox="0 0 24 24"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14"/></svg> Hapus Kategori
                                    </button>
                                </div>
                            </details>
                        </div>
                        <p class="kat-deskripsi">{{ $k->deskripsi ?: 'Belum ada deskripsi untuk kategori ini.' }}</p>
                        <a href="{{ route('admin.kategori.show', $k->id_kategori) }}" class="tombol-kat">Lihat Karya →</a>
                        <span class="kat-ilustrasi" aria-hidden="true"><svg viewBox="0 0 24 24">{!! $ikon[$gaya] !!}</svg></span>
                    </article>
                @endforeach
            </div>
            <p class="kosong" id="kategoriTidakAda" hidden>Kategori tidak ditemukan.</p>
        @endif
    </section>

    {{-- ===================== POPUP TAMBAH / EDIT ===================== --}}
    <dialog class="popup" id="popupForm" aria-labelledby="judulForm">
        <form method="POST" id="formKategori"
              action="{{ $idEditLama ? route('admin.kategori.update', $idEditLama) : route('admin.kategori.store') }}">
            @csrf
            <input type="hidden" name="_method" id="metodeForm" value="PUT" @disabled(! $idEditLama)>
            <input type="hidden" name="_id_edit" id="idEdit" value="{{ $idEditLama }}">

            <div class="popup-kepala">
                <h3 id="judulForm">{{ $idEditLama ? 'Edit Kategori' : 'Tambah Kategori' }}</h3>
                <button type="button" class="popup-tutup" data-tutup aria-label="Tutup">×</button>
            </div>

            <div class="isian">
                <label for="nama_kategori">Nama kategori</label>
                <input id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}" required maxlength="50" placeholder="Contoh: Web Development">
            </div>
            <div class="isian">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="500" placeholder="Jelaskan singkat jenis karya di kategori ini">{{ old('deskripsi') }}</textarea>
            </div>
            <div class="isian">
                <label for="icon">Jenis tampilan kartu</label>
                <select id="icon" name="icon">
                    <option value="">Otomatis dari nama</option>
                    @foreach (['web' => 'Web (biru)', 'mobile' => 'Mobile (ungu)', 'game' => 'Game (pink)', 'ui' => 'UI/UX (kuning)'] as $kode => $label)
                        <option value="{{ $kode }}" @selected(old('icon') === $kode)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="popup-aksi">
                <button type="button" class="tombol-garis" data-tutup>Batal</button>
                <button type="submit" class="tombol-pink" id="tombolSimpan">{{ $idEditLama ? 'Simpan Perubahan' : 'Tambah Kategori' }}</button>
            </div>
        </form>
    </dialog>

    {{-- ===================== POPUP HAPUS ===================== --}}
    <dialog class="popup popup-kecil" id="popupHapus" aria-labelledby="judulHapus">
        <form method="POST" id="formHapus">
            @csrf
            @method('DELETE')
            <button type="button" class="popup-tutup pojok" data-tutup aria-label="Tutup">×</button>
            <span class="popup-ikon-hapus">
                <svg viewBox="0 0 24 24"><path d="M3 6h18M8 6V4h8v2M6 6l1 14h10l1-14M10 11v5M14 11v5"/></svg>
            </span>
            <h3 id="judulHapus">Hapus Kategori?</h3>
            <p>Kategori <b id="namaHapus"></b> akan dihapus secara permanen dan tidak dapat dikembalikan.</p>
            <div class="peringatan" id="peringatanHapus" hidden>
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16v.01"/></svg>
                <span>Kategori ini masih memiliki <b id="jumlahHapus"></b> karya. Pindahkan karyanya dulu sebelum menghapus.</span>
            </div>
            <div class="popup-aksi">
                <button type="button" class="tombol-garis" data-tutup>Batal</button>
                <button type="submit" class="tombol-merah" id="tombolHapus">Hapus Kategori</button>
            </div>
        </form>
    </dialog>
@endsection

@push('scripts')
<script>
    (function () {
        var popupForm = document.getElementById('popupForm');
        var popupHapus = document.getElementById('popupHapus');
        var form = document.getElementById('formKategori');
        var urlTambah = @json(route('admin.kategori.store'));

        function buka(d) { if (d.showModal) d.showModal(); else d.setAttribute('open', ''); }
        function tutup(d) { if (d.close) d.close(); else d.removeAttribute('open'); }
        document.querySelectorAll('[data-tutup]').forEach(function (b) {
            b.addEventListener('click', function () { tutup(b.closest('dialog')); });
        });
        [popupForm, popupHapus].forEach(function (d) {
            d.addEventListener('click', function (e) { if (e.target === d) tutup(d); });
        });
        function tutupMenu() {
            document.querySelectorAll('.menu-titik[open]').forEach(function (m) { m.removeAttribute('open'); });
        }
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.menu-titik')) tutupMenu();
        });

        // Tambah kategori
        document.getElementById('tombolTambah').addEventListener('click', function () {
            form.reset();
            form.action = urlTambah;
            document.getElementById('metodeForm').disabled = true;
            document.getElementById('idEdit').value = '';
            ['nama_kategori', 'deskripsi'].forEach(function (id) { document.getElementById(id).value = ''; });
            document.getElementById('icon').value = '';
            document.getElementById('judulForm').textContent = 'Tambah Kategori';
            document.getElementById('tombolSimpan').textContent = 'Tambah Kategori';
            buka(popupForm);
        });

        // Edit kategori
        document.querySelectorAll('.aksi-edit').forEach(function (b) {
            b.addEventListener('click', function () {
                tutupMenu();
                form.action = b.dataset.url;
                document.getElementById('metodeForm').disabled = false;
                document.getElementById('idEdit').value = b.dataset.id;
                document.getElementById('nama_kategori').value = b.dataset.nama;
                document.getElementById('deskripsi').value = b.dataset.deskripsi || '';
                document.getElementById('icon').value = b.dataset.icon || '';
                document.getElementById('judulForm').textContent = 'Edit Kategori';
                document.getElementById('tombolSimpan').textContent = 'Simpan Perubahan';
                buka(popupForm);
            });
        });

        // Hapus kategori
        document.querySelectorAll('.aksi-hapus').forEach(function (b) {
            b.addEventListener('click', function () {
                tutupMenu();
                var jumlah = parseInt(b.dataset.jumlah, 10) || 0;
                document.getElementById('formHapus').action = b.dataset.url;
                document.getElementById('namaHapus').textContent = '"' + b.dataset.nama + '"';
                document.getElementById('jumlahHapus').textContent = jumlah;
                document.getElementById('peringatanHapus').hidden = jumlah === 0;
                document.getElementById('tombolHapus').disabled = jumlah > 0;
                buka(popupHapus);
            });
        });

        // Cari kategori
        var cari = document.getElementById('cariKategori');
        var kosong = document.getElementById('kategoriTidakAda');
        cari.addEventListener('input', function () {
            var kata = cari.value.trim().toLowerCase();
            var ada = 0;
            document.querySelectorAll('#daftarKategori .kat-admin').forEach(function (k) {
                var cocok = k.dataset.nama.indexOf(kata) !== -1;
                k.hidden = !cocok;
                if (cocok) ada++;
            });
            var daftar = document.getElementById('daftarKategori');
            if (daftar) daftar.classList.toggle('mode-cari', kata !== '');
            if (kosong) kosong.hidden = ada > 0;
        });

        // Validasi gagal: buka lagi popup form
        @if ($bukaForm)
            buka(popupForm);
        @elseif ($edit)
            // Dari tombol "Edit" di halaman detail kategori (?edit=id)
            var tombolEdit = document.querySelector('.aksi-edit[data-id="{{ $edit->id_kategori }}"]');
            if (tombolEdit) tombolEdit.click();
        @endif
    })();
</script>
@endpush
