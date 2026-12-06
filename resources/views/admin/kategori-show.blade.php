@extends('admin.layouts.app')
@section('title', $kategori->nama_kategori)
@section('judul', 'Detail Kategori')
@section('subjudul', 'Kelola dan lihat semua karya siswa berdasarkan kategori.')

@php
    $n = strtolower(($kategori->icon ?? '') . ' ' . $kategori->nama_kategori);
    $gaya = match (true) {
        str_contains($n, 'mobile') || str_contains($n, 'android') => 'mobile',
        str_contains($n, 'game') => 'game',
        (bool) preg_match('/\bui\b|ui\/ux|desain|design/', $n) => 'ui',
        str_contains($n, 'web') => 'web',
        default => 'lain',
    };
    $angka = fn ($x) => number_format((int) $x, 0, ',', '.');
    $status = [
        'disetujui' => ['Disetujui', 'status-hijau'],
        'pending'   => ['Menunggu', 'status-kuning'],
        'ditolak'   => ['Ditolak', 'status-merah'],
    ];
    $filterAktif = request('status', '');
    $urut = request('urut') === 'populer' ? 'populer' : 'terbaru';
@endphp

@section('content')
    {{-- ===================== BANNER KATEGORI ===================== --}}
    <section class="banner-detail kat-{{ $gaya }}">
        <div class="banner-detail-ilustrasi" aria-hidden="true">
            <div class="layar-tiruan">
                <span class="titik-tiga"><i></i><i></i><i></i></span>
                <span class="kode">&lt;/&gt;</span>
            </div>
        </div>
        <div class="banner-detail-teks">
            <h2>{{ $kategori->nama_kategori }}</h2>
            <p>{{ $kategori->deskripsi ?: 'Belum ada deskripsi untuk kategori ini.' }}</p>
            <div class="statistik-mini">
                <div><span class="ikon-mini"><svg viewBox="0 0 24 24"><path d="M4 4h16v12H4z"/><path d="M8 20h8M12 16v4"/></svg></span><b>{{ $angka($statistik['karya']) }}</b><small>Karya</small></div>
                <div><span class="ikon-mini"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="4"/><path d="M2 21v-1a6 6 0 0 1 12 0v1M16 3a4 4 0 0 1 0 8M22 21v-1a6 6 0 0 0-4-5.6"/></svg></span><b>{{ $angka($statistik['siswa']) }}</b><small>Siswa</small></div>
                <div><span class="ikon-mini"><svg viewBox="0 0 24 24"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg></span><b>{{ $angka($statistik['dilihat']) }}</b><small>Dilihat</small></div>
            </div>
        </div>
        <a href="{{ route('admin.kategori.index', ['edit' => $kategori->id_kategori]) }}" class="tombol-putih banner-edit">
            <svg viewBox="0 0 24 24"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg> Edit
        </a>
    </section>

    {{-- ===================== KARYA PER KATEGORI ===================== --}}
    <section class="kartu-admin">
        <div class="kepala-bagian">
            <div>
                <h2>Karya Siswa per Kategori</h2>
                <p>Lihat, periksa, dan kelola karya siswa pada kategori ini.</p>
            </div>
        </div>

        <div class="baris-filter">
            <nav class="pil-filter" aria-label="Filter status">
                <a href="{{ route('admin.kategori.show', [$kategori->id_kategori, 'urut' => $urut]) }}" @class(['aktif' => $filterAktif === ''])>Semua</a>
                @foreach ($status as $kode => $info)
                    <a href="{{ route('admin.kategori.show', [$kategori->id_kategori, 'status' => $kode, 'urut' => $urut]) }}" @class(['aktif' => $filterAktif === $kode])>{{ $info[0] }}</a>
                @endforeach
            </nav>
            <nav class="pil-urut" aria-label="Urutkan">
                <a href="{{ route('admin.kategori.show', array_filter([$kategori->id_kategori, 'status' => $filterAktif, 'urut' => 'terbaru'])) }}" @class(['aktif' => $urut === 'terbaru'])>
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg> Terbaru
                </a>
                <a href="{{ route('admin.kategori.show', array_filter([$kategori->id_kategori, 'status' => $filterAktif, 'urut' => 'populer'])) }}" @class(['aktif' => $urut === 'populer'])>
                    <svg viewBox="0 0 24 24"><path d="M3 17l6-6 4 4 8-8M14 7h7v7"/></svg> Terpopuler
                </a>
            </nav>
        </div>

        @if ($proyek->isEmpty())
            <div class="kosong">Belum ada karya di kategori ini{{ $filterAktif ? ' dengan status tersebut' : '' }}.</div>
        @else
            <div class="grid-karya-admin">
                @foreach ($proyek as $p)
                    @php $infoStatus = $status[$p->status_proyek] ?? [ucfirst($p->status_proyek), 'status-kuning']; @endphp
                    <a href="{{ route('admin.proyek.show', $p->id_proyek) }}" class="karya-admin">
                        <div class="karya-admin-thumb kat-{{ $gaya }}">
                            <img src="{{ $p->thumbnail_url }}" alt="" loading="lazy" onerror="this.remove()">
                            <span class="tag-thumb">{{ $kategori->nama_kategori }}</span>
                        </div>
                        <div class="karya-admin-isi">
                            <h3>{{ $p->judul_proyek }}</h3>
                            <p>{{ str($p->deskripsi)->limit(48) }}</p>
                            @if ($p->siswa)
                                <div class="karya-admin-siswa">
                                    <span class="avatar-kecil">
                                        @if ($p->siswa->foto_url)<img src="{{ $p->siswa->foto_url }}" alt="">@else{{ $p->siswa->inisial }}@endif
                                    </span>
                                    <span><b>{{ $p->siswa->nama_lengkap }}</b><small>{{ $p->siswa->kelas }}</small></span>
                                </div>
                            @endif
                            <div class="karya-admin-bawah">
                                <span>{{ $p->tanggal_upload?->translatedFormat('d M Y') }}</span>
                                <span class="status {{ $infoStatus[1] }}">{{ $infoStatus[0] }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="baris-halaman">
                <span>Menampilkan {{ $proyek->firstItem() }}–{{ $proyek->lastItem() }} dari {{ $proyek->total() }} karya</span>
                @include('admin.partials.paginasi', ['data' => $proyek])
            </div>
        @endif
    </section>

    <a href="{{ route('admin.kategori.index') }}" class="tautan-kembali"><span>←</span> Kembali ke Kategori</a>
@endsection