{{--
    Kartu karya gaya landing (Figma).
    Pakai: @include('pengunjung.partials.kartu-karya', ['proyek' => $item, 'urutan' => $loop->index])
--}}
@php
    $namaKat = strtolower($proyek->kategori?->nama_kategori ?? '');
    $k = match (true) {
        str_contains($namaKat, 'mobile') || str_contains($namaKat, 'android') => 'mobile',
        str_contains($namaKat, 'game') => 'game',
        (bool) preg_match('/\bui\b|ui\/ux|desain|design/', $namaKat) => 'ui',
        default => 'web',
    };
    $siswa = $proyek->siswa;
    $peran = $siswa ? (collect([$siswa->kelas, $siswa->jurusan])->filter()->implode(' • ') ?: 'Siswa RPL') : '';
    $jeda = ['', 'reveal-2', 'reveal-3'][($urutan ?? 0) % 3];
@endphp
<article class="kartu-karya reveal {{ $jeda }}" data-kategori="{{ $k }}">
    <div class="karya-thumb thumb-{{ $k }}">
        <img class="karya-gambar" src="{{ $proyek->thumbnail_url }}" alt="" loading="lazy" onerror="this.remove()">
        <button type="button" class="btn-suka" aria-label="Sukai karya">
            <svg viewBox="0 0 24 24"><path d="M20.8 5.6a5.5 5.5 0 0 0-7.8 0L12 6.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 22l8.8-8.6a5.5 5.5 0 0 0 0-7.8z"/></svg>
        </button>
        @if ($proyek->kategori)
            <span class="badge-thumb {{ in_array($k, ['mobile', 'ui']) ? 'ungu' : '' }}">{{ $proyek->kategori->nama_kategori }}</span>
        @endif
    </div>
    <div class="karya-isi">
        <h3><a href="{{ route('proyek.show', $proyek) }}">{{ $proyek->judul_proyek }}</a></h3>
        <p class="deskripsi">{{ str($proyek->deskripsi)->limit(110) }}</p>
        @if ($proyek->relationLoaded('teknologi') && $proyek->teknologi->isNotEmpty())
            <div class="tags">
                @foreach ($proyek->teknologi->take(3) as $t)<span>{{ $t->nama_teknologi }}</span>@endforeach
                @if ($proyek->teknologi->count() > 3)<span>+{{ $proyek->teknologi->count() - 3 }}</span>@endif
            </div>
        @endif
        @if ($siswa)
            <a href="{{ route('profil.show', $siswa) }}" class="karya-penulis">
                <span class="avatar-kecil">
                    @if ($siswa->foto_url)<img src="{{ $siswa->foto_url }}" alt="">@else{{ $siswa->inisial }}@endif
                </span>
                <span class="penulis-teks"><b>{{ $siswa->nama_lengkap }}</b><span class="role">{{ $peran }}</span></span>
            </a>
        @endif
        <div class="karya-meta">
            <div class="stat">
                <span class="stat-lihat"><svg viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>{{ number_format((int) $proyek->jumlah_view, 0, ',', '.') }} Dilihat</span>
            </div>
            <a href="{{ route('proyek.show', $proyek) }}">Lihat Detail →</a>
        </div>
    </div>
</article>