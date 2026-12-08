{{-- Kartu karya (daftar Karya Siswa & detail kategori). Variabel: $p (Proyek dengan siswa & kategori) --}}
@php
    $statusKarya = [
        'disetujui' => ['Publikasi', 'st-hijau'],
        'pending'   => ['Review', 'st-kuning'],
        'ditolak'   => ['Ditolak', 'st-merah'],
    ][$p->status_proyek] ?? ['Review', 'st-kuning'];
    $warnaKarya = $p->kategori->warna_tema ?? '#ec4899';
    $adaGambar = ! str_contains($p->thumbnail_url, 'placeholder');
    $namaSiswa = $p->siswa->nama_lengkap ?? 'Siswa';
@endphp
<a class="kk-card" href="{{ route('admin.proyek.show', $p->id_proyek) }}" style="--kc: {{ $warnaKarya }}" aria-label="Buka detail karya {{ $p->judul_proyek }}">
    <span class="kk-thumb">
        <span class="kk-kat">{{ mb_strtoupper($p->kategori->nama_kategori ?? 'Karya') }}</span>
        @if ($adaGambar)
            <img src="{{ $p->thumbnail_url }}" alt="" loading="lazy">
        @else
            <span class="kk-fallback"><b>{{ \Illuminate\Support\Str::limit($p->judul_proyek, 28) }}</b><small>{{ $p->kategori->nama_kategori ?? '' }}</small></span>
        @endif
    </span>
    <span class="kk-isi">
        <b class="kk-judul">{{ $p->judul_proyek }}</b>
        <span class="kk-sub">{{ \Illuminate\Support\Str::limit(strip_tags($p->deskripsi), 56) }}</span>
        <span class="kk-pemilik">
            <i class="kk-avatar">{{ $p->siswa?->inisial ?? 'S' }}</i>
            <span><b>{{ $namaSiswa }}</b><small>{{ $p->siswa->kelas ?? '' }}</small></span>
        </span>
        <span class="kk-kaki">
            <time>{{ $p->tanggal_upload?->translatedFormat('d M Y') }}</time>
            <span class="pill-status {{ $statusKarya[1] }}"><i></i>{{ $statusKarya[0] }}</span>
        </span>
    </span>
</a>
