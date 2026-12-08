@extends('admin.layouts.app')
@section('title', 'Karya Siswa')
@section('judul', 'Karya Siswa')
@section('subjudul', 'Kelola dan lihat semua karya yang telah dibuat oleh siswa.')

@php
    $total = (int) $jumlah->sum();
    $statAktif = request('status', '');
    $kartuStat = [
        ['Total Karya',     $total,                     '',          '<path d="M4 4h16v12H4z"/><path d="M8 20h8M12 16v4"/>'],
        ['Perlu DiReview',  (int) ($jumlah['pending'] ?? 0),   'pending',   '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>'],
        ['Dipublikasi',     (int) ($jumlah['disetujui'] ?? 0), 'disetujui', '<path d="M20 6L9 17l-5-5"/>'],
        ['Ditolak',         (int) ($jumlah['ditolak'] ?? 0),   'ditolak',   '<circle cx="12" cy="12" r="9"/><path d="M15 9l-6 6M9 9l6 6"/>'],
    ];
    $opsiKategori = ['' => 'Semua Kategori'] + $kategori->pluck('nama_kategori', 'id_kategori')->all();
    $opsiStatus = ['' => 'Semua Status', 'disetujui' => 'Publikasi', 'pending' => 'Review', 'ditolak' => 'Ditolak'];
    $opsiUrut = ['terbaru' => 'Terbaru', 'terlama' => 'Terlama', 'populer' => 'Terpopuler'];
    $adaFilter = request()->hasAny(['q', 'kategori', 'status', 'urut']) && array_filter(request()->only(['q', 'kategori', 'status', 'urut']));
@endphp

@section('content')
    <form class="kk-filter muncul" method="GET" action="{{ route('admin.proyek.index') }}" role="search" style="--d:0">
        <label class="kk-cari">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari karya..." aria-label="Cari karya atau nama siswa">
        </label>
        @include('admin.partials.pilih', ['nama' => 'kategori', 'opsi' => $opsiKategori, 'nilai' => request('kategori', ''), 'judul' => 'Filter kategori'])
        @include('admin.partials.pilih', ['nama' => 'status', 'opsi' => $opsiStatus, 'nilai' => $statAktif, 'judul' => 'Filter status'])
        @include('admin.partials.pilih', ['nama' => 'urut', 'opsi' => $opsiUrut, 'nilai' => request('urut', 'terbaru'), 'judul' => 'Urutkan'])
        <button type="submit" class="sr-only">Terapkan</button>
        @if ($adaFilter)<a class="kk-reset" href="{{ route('admin.proyek.index') }}">Reset</a>@endif
    </form>

    <section class="statbar muncul" style="--d:1" aria-label="Ringkasan karya">
        @foreach ($kartuStat as $s)
            <a class="statbar-sel stat-link @if ($statAktif === $s[2] && ($s[2] !== '' || $statAktif === '')) aktif @endif"
               href="{{ route('admin.proyek.index', array_filter(['status' => $s[2]] + request()->only(['q', 'kategori', 'urut']))) }}">
                <div><strong>{{ number_format($s[1], 0, ',', '.') }}</strong><span>{{ $s[0] }}</span></div>
                <i class="statbar-ikon"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $s[3] !!}</svg></i>
            </a>
        @endforeach
    </section>

    <section class="kartu-admin muncul" style="--d:2">
        @if ($proyek->isEmpty())
            <div class="kk-kosong">
                <b>Tidak ada karya yang cocok.</b><br>Coba ubah kata kunci atau filter, atau <a href="{{ route('admin.proyek.index') }}" class="teks-pink">tampilkan semua karya</a>.
            </div>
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
@endsection
