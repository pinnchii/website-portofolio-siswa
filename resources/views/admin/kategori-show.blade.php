@extends('admin.layouts.app')
@section('title', 'Detail Kategori')
@section('judul', 'Detail Kategori')
@section('subjudul', 'Lihat dan kelola semua karya dalam kategori ini.')

@php
    $opsiStatus = ['' => 'Semua Status', 'disetujui' => 'Publikasi', 'pending' => 'Review', 'ditolak' => 'Ditolak'];
    $tabUrut = ['terbaru' => 'Terbaru', 'terbaik' => 'Terbaik', 'populer' => 'Terpopuler'];
    $statIkon = [
        ['Karya', $statistik['karya'], '<path d="M4 4h16v12H4z"/><path d="M8 20h8M12 16v4"/>'],
        ['Siswa', $statistik['siswa'], '<circle cx="9" cy="8" r="4"/><path d="M2 21v-1a6 6 0 0 1 12 0v1M16 3a4 4 0 0 1 0 8M22 21v-1a6 6 0 0 0-4-5.6"/>'],
        ['Dilihat', $statistik['dilihat'], '<path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/>'],
    ];
@endphp

@section('content')
    <section class="kd-banner muncul" style="--kc: {{ $kategori->warna_tema }}">
        <div class="kd-gambar">
            @if ($kategori->gambar_url)
                <img src="{{ $kategori->gambar_url }}" alt="Gambar kategori {{ $kategori->nama_kategori }}">
            @else
                <span class="kt-huruf-besar" aria-hidden="true">{{ mb_strtoupper(mb_substr($kategori->nama_kategori, 0, 1)) }}</span>
            @endif
        </div>
        <div class="kd-teks">
            <h2>{{ $kategori->nama_kategori }}</h2>
            <p>{{ $kategori->deskripsi ?: 'Kumpulan karya siswa pada kategori ' . $kategori->nama_kategori . '.' }}</p>
            <div class="kd-statistik">
                @foreach ($statIkon as $s)
                    <div><svg viewBox="0 0 24 24" aria-hidden="true">{!! $s[2] !!}</svg><span><b>{{ number_format($s[1], 0, ',', '.') }}</b><small>{{ $s[0] }}</small></span></div>
                @endforeach
            </div>
            <div class="kd-aksi">
                <a class="tombol-pink" href="{{ route('admin.kategori.edit', $kategori->id_kategori) }}"><svg viewBox="0 0 24 24"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>Edit Kategori</a>
                <button type="button" class="tombol-garis merah" data-hapus-kategori data-id="{{ $kategori->id_kategori }}" data-nama="{{ $kategori->nama_kategori }}" data-jumlah="{{ $kategori->proyek_count }}"><svg viewBox="0 0 24 24"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg>Hapus</button>
            </div>
        </div>
    </section>

    <section class="kartu-admin muncul" style="--d:1">
        <div class="kt-panel-kepala">
            <div>
                <h2>Karya Siswa per Kategori</h2>
                <p>Lihat, periksa, dan kelola karya pada kategori {{ $kategori->nama_kategori }}.</p>
            </div>
            <form method="GET" action="{{ route('admin.kategori.show', $kategori->id_kategori) }}" class="kk-filter">
                <input type="hidden" name="urut" value="{{ $urut }}">
                @include('admin.partials.pilih', ['nama' => 'status', 'opsi' => $opsiStatus, 'nilai' => request('status', ''), 'judul' => 'Filter status'])
            </form>
        </div>

        <div class="kd-tab" role="tablist" aria-label="Urutan karya" style="margin-bottom:18px">
            @foreach ($tabUrut as $kode => $label)
                <a role="tab" href="{{ route('admin.kategori.show', array_filter(['id' => $kategori->id_kategori, 'urut' => $kode, 'status' => request('status')])) }}" @class(['aktif' => $urut === $kode]) @if ($urut === $kode) aria-selected="true" @endif>{{ $label }}</a>
            @endforeach
        </div>

        @if ($proyek->isEmpty())
            <div class="kk-kosong"><b>Belum ada karya pada filter ini.</b></div>
        @else
            <div class="kk-grid">
                @foreach ($proyek as $p)
                    @include('admin.partials.kartu-karya', ['p' => $p])
                @endforeach
            </div>
            <div class="baris-halaman">
                <span>Menampilkan {{ $proyek->count() }} dari {{ $proyek->total() }} karya</span>
                @if ($proyek->hasPages())
                    @include('admin.partials.paginasi', ['data' => $proyek])
                @endif
            </div>
        @endif
    </section>

    <a class="link-kembali" href="{{ route('admin.kategori.index') }}"><svg viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>Kembali ke Kategori</a>

    @include('admin.partials.modal-hapus-kategori')
@endsection
