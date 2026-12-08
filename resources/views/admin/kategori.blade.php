@extends('admin.layouts.app')
@section('title', 'Kategori')
@section('judul', 'Kategori')
@section('subjudul', 'Kelola semua kategori karya yang dibuat siswa.')

@section('content')
    {{-- ---------- Banner + pencarian ---------- --}}
    <section class="kt-banner muncul">
        <div>
            <h2>Jelajahi Karya<br>Berdasarkan Kategori</h2>
            <p>Temukan beragam karya dari berbagai kategori kreatif sesuai dengan minatmu!</p>
            <form class="kt-cari" method="GET" action="{{ route('admin.kategori.index') }}" role="search">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
                <input type="search" name="q" value="{{ $kata }}" placeholder="Cari kategori..." aria-label="Cari kategori">
                <button type="submit" class="sr-only">Cari</button>
            </form>
        </div>
        <div class="kt-banner-gambar">
            <svg class="kt-art" viewBox="0 0 400 220" aria-hidden="true">
                <rect x="90" y="50" width="150" height="104" rx="18" fill="#fff" opacity=".85"/><rect x="108" y="68" width="70" height="10" rx="5" fill="#f9a8d4"/><rect x="108" y="88" width="110" height="8" rx="4" fill="#fbcfe8"/><rect x="108" y="104" width="90" height="8" rx="4" fill="#fbcfe8"/>
                <rect x="210" y="96" width="120" height="88" rx="18" fill="#fff" opacity=".7"/><circle cx="244" cy="130" r="14" fill="#c4b5fd"/><rect x="266" y="122" width="50" height="8" rx="4" fill="#ddd6fe"/><rect x="266" y="138" width="36" height="8" rx="4" fill="#ddd6fe"/>
                <circle cx="70" cy="60" r="8" fill="#f472b6" opacity=".6"/><circle cx="350" cy="50" r="6" fill="#fbbf24" opacity=".7"/><circle cx="330" cy="190" r="10" fill="#38bdf8" opacity=".5"/>
            </svg>
            {{-- Taruh gambar banner Anda di public/img/kategori-banner.png (otomatis tampil) --}}
            <img src="{{ asset('img/kategori-banner.png') }}" alt="" onerror="this.remove()">
        </div>
    </section>

    {{-- ---------- Pilih kategori ---------- --}}
    <section class="kartu-admin muncul" style="--d:1">
        <div class="kt-panel-kepala">
            <div>
                <h2>Pilih Kategori</h2>
                <p>{{ $kata !== '' ? 'Hasil pencarian untuk “' . $kata . '”.' : 'Jelajahi karya siswa berdasarkan kategori yang tersedia.' }}</p>
            </div>
            <a href="{{ route('admin.kategori.create') }}" class="tombol-pink"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>Tambah Kategori</a>
        </div>

        @if ($items->isEmpty())
            <div class="kosong">
                @if ($kata !== '') Tidak ada kategori yang cocok. <a href="{{ route('admin.kategori.index') }}" class="teks-pink">Tampilkan semua</a>.
                @else Belum ada kategori. <a href="{{ route('admin.kategori.create') }}" class="teks-pink">Tambah kategori pertama</a>.@endif
            </div>
        @else
            <div class="kt-bento">
                @foreach ($items as $k)
                    <article class="kt-card" style="--kc: {{ $k->warna_tema }}">
                        <div class="kt-bg" aria-hidden="true">
                            @if ($k->gambar_url)
                                <img src="{{ $k->gambar_url }}" alt="" loading="lazy">
                            @else
                                <span class="kt-huruf">{{ mb_strtoupper(mb_substr($k->nama_kategori, 0, 1)) }}</span>
                            @endif
                        </div>

                        <div class="kt-top">
                            <span class="kt-badge">{{ $k->proyek_count }} Karya</span>
                            <div class="kt-menu-wrap">
                                <button type="button" class="kt-titik" aria-haspopup="true" aria-expanded="false" aria-label="Menu kategori {{ $k->nama_kategori }}">
                                    <svg viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.6"/><circle cx="12" cy="12" r="1.6"/><circle cx="12" cy="19" r="1.6"/></svg>
                                </button>
                                <div class="kt-menu" role="menu" hidden>
                                    <a role="menuitem" href="{{ route('admin.kategori.edit', $k->id_kategori) }}"><svg viewBox="0 0 24 24"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>Edit Kategori</a>
                                    <button type="button" role="menuitem" class="bahaya" data-hapus-kategori data-id="{{ $k->id_kategori }}" data-nama="{{ $k->nama_kategori }}" data-jumlah="{{ $k->proyek_count }}"><svg viewBox="0 0 24 24"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg>Hapus Kategori</button>
                                </div>
                            </div>
                        </div>

                        <h3>{{ $k->nama_kategori }}</h3>
                        <p>{{ $k->deskripsi ?: 'Jelajahi karya siswa pada kategori ' . $k->nama_kategori . '.' }}</p>
                        <a class="kt-lihat" href="{{ route('admin.kategori.show', $k->id_kategori) }}">Lihat Karya <span aria-hidden="true">→</span></a>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    @include('admin.partials.modal-hapus-kategori')
@endsection

@push('scripts')
<script>
(function () {
    var tombol = Array.prototype.slice.call(document.querySelectorAll('.kt-titik'));
    function tutupSemua(kecuali) {
        tombol.forEach(function (t) {
            if (t === kecuali) return;
            t.setAttribute('aria-expanded', 'false');
            t.nextElementSibling.hidden = true;
        });
    }
    tombol.forEach(function (t) {
        t.addEventListener('click', function (e) {
            e.stopPropagation();
            tutupSemua(t);
            var buka = t.getAttribute('aria-expanded') !== 'true';
            t.setAttribute('aria-expanded', buka ? 'true' : 'false');
            t.nextElementSibling.hidden = !buka;
        });
    });
    document.addEventListener('click', function () { tutupSemua(null); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutupSemua(null); });
    // Menu ditutup saat salah satu item dipilih (modal hapus)
    document.querySelectorAll('.kt-menu [data-hapus-kategori]').forEach(function (b) { b.addEventListener('click', function () { tutupSemua(null); }); });
})();
</script>
@endpush
