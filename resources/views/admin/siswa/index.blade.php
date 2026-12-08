
@extends('admin.layouts.app')

@section('title', 'Profil Siswa')
@section('judul', 'Profil Siswa')
@section('subjudul', 'Kelola dan pantau seluruh akun siswa yang terdaftar.')

@section('content')

<section class="halaman-siswa">

    {{-- STATISTIK --}}
    <div class="siswa-statistik">

        <div class="siswa-stat-card">
            <div>
                <span>Total Siswa</span>
                <h2>{{ number_format($totalSiswa) }}</h2>
                <small>Seluruh akun terdaftar</small>
            </div>
            <div class="siswa-stat-icon pink">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <div class="siswa-stat-card">
            <div>
                <span>Siswa Aktif</span>
                <h2>{{ number_format($siswaAktif) }}</h2>
                <small>Akun aktif</small>
            </div>
            <div class="siswa-stat-icon hijau">
                <i class="fa-solid fa-user-check"></i>
            </div>
        </div>

        <div class="siswa-stat-card">
            <div>
                <span>Siswa Nonaktif</span>
                <h2>{{ number_format($siswaNonaktif) }}</h2>
                <small>Akun tidak aktif</small>
            </div>
            <div class="siswa-stat-icon kuning">
                <i class="fa-solid fa-user-slash"></i>
            </div>
        </div>

    </div>

    {{-- DAFTAR SISWA --}}
    <div class="siswa-daftar">

        <div class="siswa-header">
            <div>
                <h2>Daftar Akun Siswa</h2>
                <p>Lihat, cari, dan kelola profil seluruh siswa.</p>
            </div>

            <a href="{{ route('admin.siswa.create') }}"
               class="siswa-tambah">
                <i class="fa-solid fa-plus"></i>
                Tambah Siswa
            </a>
        </div>

        {{-- PESAN SUKSES --}}
        @if(session('success'))
            <div class="siswa-alert">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- PENCARIAN DAN FILTER --}}
        <form action="{{ route('admin.siswa.index') }}"
              method="GET"
              class="siswa-toolbar">

            <div class="siswa-search">
                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari nama, NIS, atau email siswa..."
                >
            </div>

            <select name="status"
                    class="siswa-filter"
                    onchange="this.form.submit()">

                <option value="">Semua Status</option>

                <option value="aktif"
                    @selected(request('status') === 'aktif')>
                    Aktif
                </option>

                <option value="nonaktif"
                    @selected(request('status') === 'nonaktif')>
                    Nonaktif
                </option>

            </select>

            <button type="submit" class="siswa-cari-btn">
                Cari
            </button>

            @if(request()->filled('q') || request()->filled('status'))
                <a href="{{ route('admin.siswa.index') }}"
                   class="siswa-reset">
                    Reset
                </a>
            @endif

        </form>

        {{-- KARTU SISWA --}}
        @if($siswa->isEmpty())

            <div class="siswa-empty">
                <div class="siswa-empty-icon">
                    <i class="fa-solid fa-user-group"></i>
                </div>

                <h3>Belum Ada Data Siswa</h3>

                <p>
                    Tidak ditemukan siswa yang sesuai dengan pencarian.
                </p>
            </div>

        @else

            <div class="siswa-grid">

                @foreach($siswa as $item)

                    <a href="{{ route('admin.siswa.show', $item->id_siswa) }}"
                       class="siswa-card">

                        {{-- FOTO --}}
                        <div class="siswa-foto-wrapper">

                            @if($item->foto_url)
                                <img
                                    src="{{ $item->foto_url }}"
                                    alt="{{ $item->nama_lengkap }}"
                                    class="siswa-foto"
                                >
                            @else
                                <div class="siswa-foto siswa-foto-inisial">
                                    {{ $item->inisial }}
                                </div>
                            @endif

                        </div>

                        {{-- NAMA --}}
                        <h3>{{ $item->nama_lengkap }}</h3>

                        <p class="siswa-identitas">
                            {{ $item->nis }}
                            @if($item->kelas)
                                <span>•</span> {{ $item->kelas }}
                            @endif
                        </p>

                        <p class="siswa-jurusan">
                            {{ $item->jurusan ?: 'Belum diatur' }}
                        </p>

                        {{-- STATUS --}}
                        <div class="siswa-status-wrapper">

                            @if($item->status_akun === 'aktif')
                                <span class="siswa-badge aktif">
                                    <i></i> Aktif
                                </span>
                            @else
                                <span class="siswa-badge nonaktif">
                                    <i></i> Nonaktif
                                </span>
                            @endif

                        </div>

                        {{-- INFORMASI BAWAH --}}
                        <div class="siswa-card-footer">

                            <span>
                                <i class="fa-regular fa-folder-open"></i>
                                {{ $item->proyek_count }} Karya
                            </span>

                            <span>
                                <i class="fa-regular fa-calendar"></i>
                                {{ $item->angkatan ?: '-' }}
                            </span>

                        </div>

                    </a>

                @endforeach

            </div>

            {{-- PAGINATION --}}
            <div class="siswa-pagination-wrapper">

                <span>
                    Menampilkan
                    <strong>{{ $siswa->firstItem() ?? 0 }}</strong>
                    –
                    <strong>{{ $siswa->lastItem() ?? 0 }}</strong>
                    dari
                    <strong>{{ $siswa->total() }}</strong>
                    siswa
                </span>

                {{ $siswa->onEachSide(1)->links('pagination::simple-default') }}

            </div>

        @endif

    </div>

</section>

@endsection