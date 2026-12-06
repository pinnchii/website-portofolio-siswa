@extends('admin.layouts.app')
@section('title', 'Testimoni')
@section('judul', 'Testimoni')
@section('subjudul', 'Kelola ulasan yang tampil di beranda website.')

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
                <a href="{{ route('admin.testimoni.index') }}" @class(['aktif' => $aktif === ''])>Semua</a>
                @foreach ($status as $kode => $info)
                    <a href="{{ route('admin.testimoni.index', ['status' => $kode]) }}" @class(['aktif' => $aktif === $kode])>{{ $info[0] }}</a>
                @endforeach
            </nav>
        </div>

        @if ($testimoni->isEmpty())
            <div class="kosong">Tidak ada testimoni pada filter ini.</div>
        @else
            <div class="tabel-bungkus">
                <table class="tabel-admin">
                    <thead><tr><th>Testimoni</th><th>Rating</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @foreach ($testimoni as $t)
                        @php $st = $status[$t->status] ?? [ucfirst($t->status), 'status-kuning']; $r = (int) $t->rating; @endphp
                        <tr>
                            <td class="isi-teks">
                                <div class="nama-baris">
                                    <b>{{ $t->nama }}</b>
                                    @if ($t->id_siswa)<span class="label label-siswa">Siswa</span>@else<span class="label label-tamu">Pengunjung</span>@endif
                                </div>
                                <p>{{ $t->isi_testimoni }}</p>
                                <small class="teks-redup">{{ $t->tanggal?->translatedFormat('d M Y H:i') }}</small>
                            </td>
                            <td><span class="bintang-admin" aria-label="Rating {{ $r }} dari 5">{{ str_repeat('★', $r) }}{{ str_repeat('☆', max(0, 5 - $r)) }}</span></td>
                            <td><span class="status {{ $st[1] }}">{{ $st[0] }}</span></td>
                            <td>
                                <div class="sel-aksi">
                                    <form method="POST" action="{{ route('admin.testimoni.toggle', $t->id_testimoni) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="tombol-kecil">{{ $t->status === 'tampil' ? 'Sembunyikan' : 'Tampilkan' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.testimoni.destroy', $t->id_testimoni) }}" onsubmit="return confirm('Hapus testimoni ini secara permanen?')">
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
                <span>Menampilkan {{ $testimoni->firstItem() }}&ndash;{{ $testimoni->lastItem() }} dari {{ $testimoni->total() }} testimoni</span>
                @include('admin.partials.paginasi', ['data' => $testimoni])
            </div>
        @endif
    </section>
@endsection