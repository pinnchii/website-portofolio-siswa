@extends('admin.layouts.app')
@php
    $edit = $kategori->exists;
    $adaWarna = \Illuminate\Support\Facades\Schema::hasColumn('tb_kategori', 'warna');
    $palet = ['#ec4899', '#8b5cf6', '#38bdf8', '#10b981', '#f59e0b'];
    $warnaDipilih = old('warna', $edit ? $kategori->warna_tema : $palet[0]);
    $kustom = ! in_array(strtolower($warnaDipilih), $palet, true);
    $g = fn ($f) => $errors->has($f) ? 'ada-galat' : '';
@endphp
@section('title', $edit ? 'Edit Kategori' : 'Tambah Kategori')
@section('judul', $edit ? 'Edit Kategori' : 'Tambah Kategori')
@section('subjudul', $edit ? 'Ubah informasi kategori agar sesuai dengan kebutuhan terbaru.' : 'Tambahkan kategori baru untuk mengelompokkan karya siswa dengan lebih terstruktur.')

@section('content')
<form class="kf-wrap muncul" method="POST" enctype="multipart/form-data"
      action="{{ $edit ? route('admin.kategori.update', $kategori->id_kategori) : route('admin.kategori.store') }}">
    @csrf
    @if ($edit) @method('PUT') @endif

    <section class="kartu-admin">
        <div class="kf-kepala">
            <span class="kf-ikon"><svg viewBox="0 0 24 24"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg></span>
            <div><h3>Informasi Kategori</h3><p>Isi nama dan deskripsi singkat kategori.</p></div>
        </div>
        <div class="form-susun">
            <div class="isian {{ $g('nama_kategori') }}">
                <label for="nama_kategori">Nama Kategori <span class="teks-pink">*</span></label>
                <input id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required maxlength="50" placeholder="Contoh: Web Development" data-hitung="#hNama">
                <span class="hitung" id="hNama">0/50</span>
                @error('nama_kategori')<p class="galat">{{ $message }}</p>@enderror
            </div>
            <div class="isian {{ $g('deskripsi') }}">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" maxlength="200" placeholder="Jelaskan kategori ini secara singkat..." data-hitung="#hDesk">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                <span class="hitung" id="hDesk">0/200</span>
                @error('deskripsi')<p class="galat">{{ $message }}</p>@enderror
            </div>
        </div>
    </section>

    <section class="kartu-admin">
        <div class="kf-kepala">
            <span class="kf-ikon"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="4"/><circle cx="9" cy="9" r="1.6"/><path d="M21 15l-5-5L5 21"/></svg></span>
            <div><h3>Gambar Kategori</h3><p>Gambar ini tampil pada kartu kategori. Format PNG, JPG, atau WebP, maksimal 2 MB.</p></div>
        </div>
        <div class="kf-unggah isian {{ $g('gambar') }}">
            <div class="kf-pratinjau" id="kfPratinjau">
                @if ($edit && $kategori->gambar_url)<img src="{{ $kategori->gambar_url }}" alt="Gambar kategori saat ini">@else<span>Belum ada gambar</span>@endif
            </div>
            <div class="pg-aksi-foto">
                <label class="tombol-kecil-pink" for="gambar"><svg viewBox="0 0 24 24"><path d="M12 16V4M7 9l5-5 5 5M4 20h16"/></svg>Pilih Gambar</label>
                <input id="gambar" type="file" name="gambar" accept="image/png,image/jpeg,image/webp">
                @if ($edit && $kategori->icon && $kategori->gambar_url)
                    <label class="cek"><input type="checkbox" name="hapus_gambar" value="1" id="hapusGambar"> Hapus gambar</label>
                @endif
                <p class="bantuan">Tips: gunakan gambar dengan latar transparan agar menyatu dengan warna tema.</p>
                @error('gambar')<p class="galat">{{ $message }}</p>@enderror
            </div>
        </div>
    </section>

    <section class="kartu-admin">
        <div class="kf-kepala">
            <span class="kf-ikon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><circle cx="8.5" cy="10" r="1.2"/><circle cx="12" cy="7.5" r="1.2"/><circle cx="15.5" cy="10" r="1.2"/></svg></span>
            <div><h3>Warna Tema</h3><p>Pilih warna yang mewakili kategori ini.</p></div>
        </div>
        <div class="kf-warna" id="kfWarna">
            @foreach ($palet as $w)
                <label class="swatch" style="--w: {{ $w }}"><input type="radio" name="warna" value="{{ $w }}" @checked(! $kustom && strtolower($warnaDipilih) === $w) aria-label="Warna {{ $w }}"><i></i></label>
            @endforeach
            <label class="swatch kustom @if ($kustom) aktif @endif" style="--w: {{ $warnaDipilih }}" title="Warna lain"><input type="color" id="warnaKustom" value="{{ $warnaDipilih }}" aria-label="Pilih warna lain"><i></i></label>
            <input type="hidden" name="warna" id="warnaKustomNilai" value="{{ $kustom ? $warnaDipilih : '' }}" @if (! $kustom) disabled @endif>
        </div>
        @error('warna')<p class="galat">{{ $message }}</p>@enderror
        @unless ($adaWarna)
            <p class="info-box" style="margin-top:14px">Kolom warna belum ada di database, jadi warna tema belum tersimpan. Jalankan <b>tambah-kolom-warna.sql</b> di phpMyAdmin sekali saja.</p>
        @endunless
    </section>

    <div class="kf-bar">
        <a class="tombol-garis" href="{{ route('admin.kategori.index') }}">Batal</a>
        <button type="submit" class="tombol-pink"><svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2zM17 21v-8H7v8M7 3v5h8"/></svg>{{ $edit ? 'Simpan Perubahan' : 'Simpan Kategori' }}</button>
    </div>

    <a class="link-kembali" href="{{ route('admin.kategori.index') }}"><svg viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>Kembali ke Kategori</a>
</form>
@endsection

@push('scripts')
<script>
(function () {
    /* Penghitung karakter */
    document.querySelectorAll('[data-hitung]').forEach(function (el) {
        var tujuan = document.querySelector(el.dataset.hitung);
        function ubah() { tujuan.textContent = el.value.length + '/' + el.maxLength; }
        el.addEventListener('input', ubah); ubah();
    });

    /* Pratinjau gambar yang dipilih */
    var file = document.getElementById('gambar'), box = document.getElementById('kfPratinjau'), hapus = document.getElementById('hapusGambar');
    file.addEventListener('change', function () {
        var f = file.files[0];
        if (!f) return;
        if (f.size > 2 * 1024 * 1024) { alert('Ukuran gambar maksimal 2 MB.'); file.value = ''; return; }
        var img = document.createElement('img'); img.alt = 'Pratinjau gambar baru'; img.src = URL.createObjectURL(f);
        box.innerHTML = ''; box.appendChild(img);
        if (hapus) hapus.checked = false;
    });

    /* Warna: radio palet atau pemilih warna bebas */
    var kustom = document.getElementById('warnaKustom'), kustomNilai = document.getElementById('warnaKustomNilai');
    var radios = document.querySelectorAll('#kfWarna input[type=radio]'), labelKustom = kustom.closest('.swatch');
    radios.forEach(function (r) {
        r.addEventListener('change', function () { kustomNilai.disabled = true; labelKustom.classList.remove('aktif'); });
    });
    kustom.addEventListener('input', function () {
        radios.forEach(function (r) { r.checked = false; });
        kustomNilai.disabled = false; kustomNilai.value = kustom.value;
        labelKustom.style.setProperty('--w', kustom.value); labelKustom.classList.add('aktif');
    });
})();
</script>
@endpush
