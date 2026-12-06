@extends('admin.layouts.app')
@section('title', 'Komentar')
@section('judul', 'Komentar')
@section('subjudul', 'Tampilkan, sembunyikan, atau hapus komentar pengunjung dan siswa.')

@php
    $status = [
        'tampil'  => ['Tampil', 'status-hijau'],
        'pending' => ['Menunggu', 'status-kuning'],
        'ditolak' => ['Ditolak', 'status-merah'],
    ];
    $aktif = request('status', '');
@endphp

@section('content')
    <section class="kartu-admin">
        <div class="baris-filter">
            <nav class="pil-filter" aria-label="Filter status">
                <a href="{{ route('admin.komentar.index') }}" @class(['aktif' => $aktif === ''])>Semua</a>
                @foreach ($status as $kode => $info)
                    <a href="{{ route('admin.komentar.index', ['status' => $kode]) }}" @class(['aktif' => $aktif === $kode])>{{ $info[0] }}</a>
                @endforeach
            </nav>
        </div>

        @if ($komentar->isEmpty())
            <div class="kosong">Tidak ada komentar pada filter ini.</div>
        @else
            <div class="tabel-bungkus">
                <table class="tabel-admin">
                    <thead><tr><th>Komentar</th><th>Pada karya</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @foreach ($komentar as $k)
                        @php $st = $status[$k->status] ?? [ucfirst($k->status), 'status-kuning']; @endphp
                        <tr>
                            <td class="isi-teks">
                                <div class="nama-baris">
                                    <b>{{ $k->penulis }}</b>
                                    @if ($k->id_siswa)<span class="label label-siswa">Siswa</span>@else<span class="label label-tamu">Pengunjung</span>@endif
                                </div>
                                @if ($k->email_pengunjung)<small class="teks-redup">{{ $k->email_pengunjung }}</small>@endif
                                <p>{{ $k->isi_komentar }}</p>
                                <small class="teks-redup">{{ $k->tanggal_komentar?->translatedFormat('d M Y H:i') }}</small>
                            </td>
                            <td>@if ($k->proyek)<a class="tautan-karya" href="{{ route('admin.proyek.show', $k->id_proyek) }}">{{ $k->proyek->judul_proyek }}</a>@else - @endif</td>
                            <td><span class="status {{ $st[1] }}">{{ $st[0] }}</span></td>
                            <td>
                                <div class="sel-aksi">
                                    <form method="POST" action="{{ route('admin.komentar.toggle', $k->id_komentar) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="tombol-kecil">{{ $k->status === 'tampil' ? 'Sembunyikan' : 'Tampilkan' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.komentar.destroy', $k->id_komentar) }}" onsubmit="return confirm('Hapus komentar ini secara permanen?')">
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
                <span>Menampilkan {{ $komentar->firstItem() }}&ndash;{{ $komentar->lastItem() }} dari {{ $komentar->total() }} komentar</span>
                @include('admin.partials.paginasi', ['data' => $komentar])
            </div>
        @endif
    </section>
@endsection