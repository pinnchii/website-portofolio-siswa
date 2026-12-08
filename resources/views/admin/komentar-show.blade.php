@extends('admin.layouts.app')

@section('title', 'Detail Komentar')
@section('judul', 'Detail Komentar')
@section('subjudul', 'Informasi lengkap komentar pengunjung dan siswa.')

@section('content')

<section class="kartu-admin">

    <div class="baris-filter">
        <a href="{{ route('admin.komentar.index') }}" class="tombol-kecil">
            ← Kembali ke Komentar
        </a>
    </div>

    <div class="detail-komentar">

        <div class="detail-komentar-header">
            <div>
                <h3>Informasi Komentar</h3>
                <p class="teks-redup">
                    Detail komentar yang dikirimkan melalui galeri karya.
                </p>
            </div>

            @if ($komentar->status === 'tampil')
                <span class="status status-hijau">Tampil</span>
            @else
                <span class="status status-kuning">
                    {{ ucfirst($komentar->status) }}
                </span>
            @endif
        </div>

        <div class="detail-komentar-grid">

            <div class="detail-komentar-item">
                <small>Nama Penulis</small>
                <strong>{{ $komentar->penulis }}</strong>
            </div>

            <div class="detail-komentar-item">
                <small>Jenis Pengguna</small>
                <strong>
                    {{ $komentar->id_siswa ? 'Siswa' : 'Pengunjung' }}
                </strong>
            </div>

            <div class="detail-komentar-item">
                <small>Email Pengunjung</small>
                <strong>{{ $komentar->email_pengunjung ?: '-' }}</strong>
            </div>

            <div class="detail-komentar-item">
                <small>Tanggal Komentar</small>
                <strong>
                    {{ $komentar->tanggal_komentar?->translatedFormat('d M Y H:i') ?? '-' }}
                </strong>
            </div>

            <div class="detail-komentar-item">
                <small>Karya Terkait</small>
                <strong>
                    {{ $komentar->proyek?->judul_proyek ?? '-' }}
                </strong>
            </div>

        </div>

        <div class="detail-komentar-isi">
            <h3>Isi Komentar</h3>
            <p>{{ $komentar->isi_komentar }}</p>
        </div>

        <div class="sel-aksi">

            <form method="POST"
                  action="{{ route('admin.komentar.toggle', $komentar->id_komentar) }}">
                @csrf
                @method('PATCH')

                <button type="submit" class="tombol-kecil">
                    {{ $komentar->status === 'tampil'
                        ? 'Sembunyikan Komentar'
                        : 'Tampilkan Komentar' }}
                </button>
            </form>

            <form method="POST"
                  action="{{ route('admin.komentar.destroy', $komentar->id_komentar) }}"
                  onsubmit="return confirm('Yakin ingin menghapus komentar ini secara permanen?')">
                @csrf
                @method('DELETE')

                <button type="submit" class="tombol-kecil merah">
                    Hapus Komentar
                </button>
            </form>

        </div>

    </div>

</section>

@endsection
