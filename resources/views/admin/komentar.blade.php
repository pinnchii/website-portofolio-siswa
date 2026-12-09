
@extends('admin.layouts.app')

@section('title', 'Komentar')
@section('judul', 'Komentar')
@section('subjudul', 'Kelola dan pantau semua komentar pada karya siswa.')

@php
    $status = [
        'pending' => ['Menunggu Persetujuan', 'status-kuning'],
        'tampil' => ['Dipublikasikan', 'status-hijau'],
        'ditolak' => ['Ditolak', 'status-merah'],
    ];

    $aktif = request('status', '');
@endphp

@section('content')

<div class="halaman-komentar">

    {{-- STATISTIK --}}
    <section class="komentar-statistik">

        <div class="komentar-stat-card">
            <div class="komentar-stat-info">
                <span>Total Komentar</span>
                <strong>{{ number_format($statistik['total']) }}</strong>
                <small>Seluruh komentar masuk</small>
            </div>

            <div class="komentar-stat-icon pink">
                <svg viewBox="0 0 24 24">
                    <path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 9.5 9.5 0 0 1-4-.9L3 21l1.7-4.5a8.4 8.4 0 1 1 16.3-5Z"/>
                </svg>
            </div>
        </div>

        <div class="komentar-stat-card">
            <div class="komentar-stat-info">
                <span>Dipublikasikan</span>
                <strong>{{ number_format($statistik['tampil']) }}</strong>
                <small>Komentar yang terlihat</small>
            </div>

            <div class="komentar-stat-icon hijau">
                <svg viewBox="0 0 24 24">
                    <path d="m5 12 4 4L19 6"/>
                    <circle cx="12" cy="12" r="10"/>
                </svg>
            </div>
        </div>

        <div class="komentar-stat-card">
            <div class="komentar-stat-info">
                <span>Ditolak</span>
                <strong>{{ number_format($statistik['disembunyikan']) }}</strong>
                <small>Komentar tidak dipublikasikan</small>
            </div>

            <div class="komentar-stat-icon kuning">
                <svg viewBox="0 0 24 24">
                    <path d="M3 3l18 18"/>
                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                    <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c5 0 8.5 5 9 7-.3 1-1.2 2.3-2.5 3.5"/>
                    <path d="M6.2 6.2C3.9 7.8 2.4 10.3 3 12c.5 2 4 7 9 7 1.2 0 2.3-.3 3.3-.8"/>
                </svg>
            </div>
        </div>

        <div class="komentar-stat-card">
            <div class="komentar-stat-info">
                <span>Komentar Hari Ini</span>
                <strong>{{ number_format($statistik['hari_ini']) }}</strong>
                <small>Komentar masuk hari ini</small>
            </div>

            <div class="komentar-stat-icon ungu">
                <svg viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="17" rx="3"/>
                    <path d="M16 2v4M8 2v4M3 10h18"/>
                    <path d="m9 15 2 2 4-4"/>
                </svg>
            </div>
        </div>

    </section>

    {{-- DAFTAR KOMENTAR --}}
    <section class="kartu-admin komentar-daftar">

        {{-- HEADER DAFTAR --}}
        <div class="komentar-daftar-header">

            <div>
                <h2>Daftar Komentar</h2>
                <p>Lihat, periksa, dan kelola komentar pada karya siswa.</p>
            </div>

            <form
                action="{{ route('admin.komentar.index') }}"
                method="GET"
                class="komentar-pencarian"
            >
                @if(request('status'))
                    <input
                        type="hidden"
                        name="status"
                        value="{{ request('status') }}"
                    >
                @endif

                <svg viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m16 16 4 4"/>
                </svg>

                <input
                    type="search"
                    name="q"
                    placeholder="Cari komentar..."
                    value="{{ request('q') }}"
                >
            </form>

        </div>

        {{-- NOTIFIKASI --}}
        @if(session('success'))
            <div class="komentar-alert sukses">
                <span>✓</span>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="komentar-alert gagal">
                <span>!</span>
                {{ session('error') }}
            </div>
        @endif

        {{-- FILTER --}}
        <div class="komentar-filter">

            <a
                href="{{ route('admin.komentar.index', ['q' => request('q')]) }}"
                class="{{ $aktif === '' ? 'aktif' : '' }}"
            >
                Semua
            </a>

            <a
                href="{{ route('admin.komentar.index', [
                    'status' => 'pending',
                    'q' => request('q')
                ]) }}"
                class="{{ $aktif === 'pending' ? 'aktif' : '' }}"
            >
                <span class="filter-dot kuning"></span>
                Menunggu Persetujuan
            </a>

            <a
                href="{{ route('admin.komentar.index', [
                    'status' => 'tampil',
                    'q' => request('q')
                ]) }}"
                class="{{ $aktif === 'tampil' ? 'aktif' : '' }}"
            >
                <span class="filter-dot hijau"></span>
                Dipublikasikan
            </a>

            <a
                href="{{ route('admin.komentar.index', [
                    'status' => 'ditolak',
                    'q' => request('q')
                ]) }}"
                class="{{ $aktif === 'ditolak' ? 'aktif' : '' }}"
            >
                <span class="filter-dot kuning"></span>
                Ditolak
            </a>

        </div>

        {{-- TABEL --}}
        @if($komentar->isEmpty())

            <div class="komentar-kosong">
                <div class="komentar-kosong-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M21 11.5a8.4 8.4 0 0 1-9 8.4 9.5 9.5 0 0 1-4-.9L3 21l1.7-4.5a8.4 8.4 0 1 1 16.3-5Z"/>
                    </svg>
                </div>

                <h3>Belum Ada Komentar</h3>

                <p>
                    Tidak ditemukan komentar pada pencarian atau filter ini.
                </p>
            </div>

        @else

            <div class="tabel-bungkus komentar-tabel-bungkus">

                <table class="tabel-admin komentar-tabel">

                    <thead>
                        <tr>
                            <th>Pengirim & Komentar</th>
                            <th>Karya</th>
                            <th>Status</th>
                            <th class="kolom-aksi">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($komentar as $k)

                            @php
                                $st = $status[$k->status]
                                    ?? [ucfirst($k->status), 'status-kuning'];

                                $inisial = mb_strtoupper(
                                    mb_substr(trim($k->penulis ?: 'P'), 0, 1)
                                );
                            @endphp

                            <tr>

                                {{-- PENGIRIM --}}
                                <td class="komentar-pengirim">

                                    <div class="komentar-pengirim-wrap">

                                        <div class="komentar-avatar">
                                            {{ $inisial }}
                                        </div>

                                        <div class="komentar-pengirim-info">

                                            <div class="komentar-nama">
                                                <strong>{{ $k->penulis }}</strong>

                                                <span class="komentar-tipe">
                                                    {{ $k->id_siswa ? 'Siswa' : 'Pengunjung' }}
                                                </span>
                                            </div>

                                            @if($k->email_pengunjung)
                                                <small>
                                                    {{ $k->email_pengunjung }}
                                                </small>
                                            @endif

                                            <p>
                                                {{ \Illuminate\Support\Str::limit($k->isi_komentar, 100) }}
                                            </p>

                                            <time>
                                                {{ $k->tanggal_komentar?->translatedFormat('d M Y · H:i') }}
                                            </time>

                                        </div>

                                    </div>

                                </td>

                                {{-- KARYA --}}
                                <td class="komentar-karya">

                                    @if($k->proyek)

                                        <a href="{{ route('admin.proyek.show', $k->id_proyek) }}">

                                            <span class="komentar-karya-icon">
                                                <svg viewBox="0 0 24 24">
                                                    <rect x="3" y="3" width="18" height="18" rx="3"/>
                                                    <path d="M3 9h18M9 21V9"/>
                                                </svg>
                                            </span>

                                            <span>
                                                <strong>
                                                    {{ $k->proyek->judul_proyek }}
                                                </strong>

                                                <small>
                                                    Lihat karya siswa
                                                </small>
                                            </span>

                                        </a>

                                    @else

                                        <span class="teks-redup">Karya tidak tersedia</span>

                                    @endif

                                </td>

                                {{-- STATUS --}}
                                <td>
                                    <span class="komentar-status {{ $k->status }}">
                                        <i></i>
                                        {{ $st[0] }}
                                    </span>
                                </td>

                                {{-- MENU AKSI --}}
                                <td class="kolom-aksi">

                                    <details class="komentar-menu">

                                        <summary aria-label="Menu tindakan komentar">
                                            <svg viewBox="0 0 24 24">
                                                <circle cx="5" cy="12" r="1.5"/>
                                                <circle cx="12" cy="12" r="1.5"/>
                                                <circle cx="19" cy="12" r="1.5"/>
                                            </svg>
                                        </summary>

                                        <div class="komentar-menu-isi">

                                            <a href="{{ route('admin.komentar.show', $k->id_komentar) }}">
                                                <svg viewBox="0 0 24 24">
                                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                                                    <circle cx="12" cy="12" r="3"/>
                                                </svg>
                                                Lihat Detail
                                            </a>

                                            <form
                                                method="POST"
                                                action="{{ route('admin.komentar.toggle', $k->id_komentar) }}"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit">
                                                    @if($k->status === 'tampil')
                                                        <svg viewBox="0 0 24 24">
                                                            <path d="M3 3l18 18"/>
                                                            <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                                                            <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c5 0 8.5 5 9 7-.3 1-1.2 2.3-2.5 3.5"/>
                                                            <path d="M6.2 6.2C3.9 7.8 2.4 10.3 3 12c.5 2 4 7 9 7 1.2 0 2.3-.3 3.3-.8"/>
                                                        </svg>
                                                        Tolak Komentar
                                                    @elseif($k->status === 'pending')
                                                        <svg viewBox="0 0 24 24">
                                                            <path d="m5 12 4 4L19 6"/>
                                                            <circle cx="12" cy="12" r="10"/>
                                                        </svg>
                                                        Publikasikan
                                                    @else
                                                        <svg viewBox="0 0 24 24">
                                                            <path d="m5 12 4 4L19 6"/>
                                                            <circle cx="12" cy="12" r="10"/>
                                                        </svg>
                                                        Publikasikan Kembali
                                                    @endif
                                                </button>
                                            </form>

                                            <form
                                                method="POST"
                                                action="{{ route('admin.komentar.destroy', $k->id_komentar) }}"
                                                onsubmit="return confirm('Apakah kamu yakin ingin menghapus komentar ini secara permanen?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="hapus">
                                                    <svg viewBox="0 0 24 24">
                                                        <path d="M3 6h18"/>
                                                        <path d="M8 6V4h8v2"/>
                                                        <path d="m19 6-1 14H6L5 6"/>
                                                        <path d="M10 11v5M14 11v5"/>
                                                    </svg>
                                                    Hapus Komentar
                                                </button>
                                            </form>

                                        </div>

                                    </details>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="baris-halaman komentar-pagination">

                <span>
                    Menampilkan

                    <strong>
                        {{ $komentar->firstItem() ?? 0 }}–{{ $komentar->lastItem() ?? 0 }}
                    </strong>

                    dari

                    <strong>{{ $komentar->total() }}</strong>

                    komentar
                </span>

                @include('admin.partials.paginasi', [
                    'data' => $komentar
                ])

            </div>

        @endif

    </section>

</div>

@endsection
