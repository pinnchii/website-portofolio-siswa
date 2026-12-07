@extends('siswa.layouts.panel')
@section('title', 'Karya saya')
@section('judul', 'Karya Saya')
@section('subjudul', 'Kelola semua karya yang sudah kamu unggah.')

@php
    $status = [
        'disetujui' => ['Disetujui', 'status-hijau'],
        'pending'   => ['Menunggu', 'status-kuning'],
        'ditolak'   => ['Ditolak', 'status-merah'],
    ];
@endphp

@section('content')
<section class="kartu-admin">
    <div class="baris-filter">
        <p class="bantuan" style="margin:0">{{ $proyek->total() }} karya · karya baru tampil di website setelah disetujui admin.</p>
        <a class="tombol-pink" href="{{ route('siswa.proyek.create') }}">+ Tambah karya</a>
    </div>

    @if ($proyek->isEmpty())
        <div class="kosong">Belum ada karya. <a href="{{ route('siswa.proyek.create') }}" style="color:var(--pink-tua);font-weight:700">Unggah karya pertamamu</a>.</div>
    @else
        <div class="tabel-bungkus">
            <table class="tabel-admin">
                <thead><tr><th>Karya</th><th>Kategori</th><th>Status</th><th>Dilihat</th><th>Komentar</th><th>Aksi</th></tr></thead>
                <tbody>
                @foreach ($proyek as $p)
                    @php $st = $status[$p->status_proyek] ?? [ucfirst($p->status_proyek), 'status-kuning']; @endphp
                    <tr>
                        <td>
                            <div class="sel-profil">
                                <img class="thumb-mini" src="{{ $p->thumbnail_url }}" alt="">
                                <div>
                                    <b>{{ $p->judul_proyek }}</b>
                                    <small>{{ $p->teknologi->pluck('nama_teknologi')->join(', ') ?: 'Teknologi belum diisi' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $p->kategori->nama_kategori ?? '-' }}</td>
                        <td>
                            <span class="status {{ $st[1] }}">{{ $st[0] }}</span>
                            @if ($p->status_proyek === 'ditolak' && $p->catatan_verifikasi)
                                <div class="bantuan" style="margin-top:6px;max-width:220px">Catatan admin: {{ $p->catatan_verifikasi }}</div>
                            @endif
                        </td>
                        <td>{{ number_format($p->jumlah_view, 0, ',', '.') }}</td>
                        <td>{{ $p->komentar_count }}</td>
                        <td>
                            <div class="baris-aksi">
                                @if ($p->status_proyek === 'disetujui')
                                    <a class="tombol-kecil" href="{{ route('proyek.show', $p->id_proyek) }}" target="_blank" rel="noopener">Lihat</a>
                                @endif
                                <a class="tombol-kecil" href="{{ route('siswa.proyek.edit', $p->id_proyek) }}">Edit</a>
                                <form method="POST" action="{{ route('siswa.proyek.destroy', $p->id_proyek) }}"
                                      onsubmit="return confirm(@js('Hapus karya "'.$p->judul_proyek.'"? Tindakan ini tidak bisa dibatalkan.'))">
                                    @csrf @method('DELETE')
                                    <button class="tombol-kecil merah" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="baris-halaman">
            <span>Menampilkan {{ $proyek->firstItem() }}&ndash;{{ $proyek->lastItem() }} dari {{ $proyek->total() }} karya</span>
            @include('admin.partials.paginasi', ['data' => $proyek])
        </div>
    @endif
</section>
@endsection
