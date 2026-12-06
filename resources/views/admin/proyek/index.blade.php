@extends('admin.layouts.app')
@section('title', 'Karya Siswa')
@section('judul', 'Karya Siswa')
@section('subjudul', 'Periksa, setujui, atau tolak karya yang diunggah siswa.')

@php
    $status = [
        'disetujui' => ['Disetujui', 'status-hijau'],
        'pending'   => ['Menunggu', 'status-kuning'],
        'ditolak'   => ['Ditolak', 'status-merah'],
    ];
    $aktif = request('status', '');
    $cari = request('q');
@endphp

@section('content')
    <section class="kartu-admin">
        <div class="baris-filter">
            <nav class="pil-filter" aria-label="Filter status">
                <a href="{{ route('admin.proyek.index', array_filter(['q' => $cari])) }}" @class(['aktif' => $aktif === ''])>Semua ({{ $jumlah->sum() }})</a>
                @foreach ($status as $kode => $info)
                    <a href="{{ route('admin.proyek.index', array_filter(['status' => $kode, 'q' => $cari])) }}" @class(['aktif' => $aktif === $kode])>{{ $info[0] }} ({{ $jumlah[$kode] ?? 0 }})</a>
                @endforeach
            </nav>
            <form class="form-cari" method="GET" action="{{ route('admin.proyek.index') }}" role="search">
                @if ($aktif !== '')<input type="hidden" name="status" value="{{ $aktif }}">@endif
                <input type="search" name="q" value="{{ $cari }}" placeholder="Cari judul atau nama siswa" aria-label="Cari karya">
                <button type="submit" class="tombol-pink">Cari</button>
            </form>
        </div>

        @if ($proyek->isEmpty())
            <div class="kosong">Tidak ada karya pada filter ini.</div>
        @else
            <div class="tabel-bungkus">
                <table class="tabel-admin">
                    <thead><tr><th>Karya</th><th>Siswa</th><th>Kategori</th><th>Status</th><th>Diunggah</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @foreach ($proyek as $p)
                        @php $st = $status[$p->status_proyek] ?? [ucfirst($p->status_proyek), 'status-kuning']; @endphp
                        <tr>
                            <td><div class="sel-karya"><img src="{{ $p->thumbnail_url }}" alt="" loading="lazy"><b>{{ $p->judul_proyek }}</b></div></td>
                            <td>{{ $p->siswa->nama_lengkap ?? '-' }}</td>
                            <td>{{ $p->kategori->nama_kategori ?? '-' }}</td>
                            <td><span class="status {{ $st[1] }}">{{ $st[0] }}</span></td>
                            <td>{{ $p->tanggal_upload?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td>
                                <div class="sel-aksi">
                                    <a class="tombol-kecil" href="{{ route('admin.proyek.show', $p->id_proyek) }}">Periksa</a>
                                    <form method="POST" action="{{ route('admin.proyek.destroy', $p->id_proyek) }}" onsubmit="return confirm('Hapus karya ini beserta semua gambarnya?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="tombol-kecil merah">Hapus</button>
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