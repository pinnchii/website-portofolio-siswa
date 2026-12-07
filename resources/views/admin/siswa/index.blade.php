@extends('admin.layouts.app')
@section('title', 'Akun siswa')
@section('judul', 'Profil Siswa')
@section('subjudul', 'Tambah, ubah, dan nonaktifkan akun siswa RPL.')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/form-panel.css') }}">
@endpush

@section('content')
<section class="kartu-admin">
    <div class="baris-filter">
        <form class="saring" method="GET" action="{{ route('admin.siswa.index') }}" role="search">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, NIS, atau email" aria-label="Cari siswa">
            <select name="status" aria-label="Status akun" onchange="this.form.submit()">
                <option value="">Semua status</option>
                <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
            </select>
            <button class="tombol-garis" type="submit">Terapkan</button>
        </form>
        <a class="tombol-pink" href="{{ route('admin.siswa.create') }}">+ Tambah siswa</a>
    </div>

    @if ($siswa->isEmpty())
        <div class="kosong">Tidak ada siswa yang cocok.</div>
    @else
        <div class="tabel-bungkus">
            <table class="tabel-admin">
                <thead><tr><th>Siswa</th><th>NIS</th><th>Kelas</th><th>Karya</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @foreach ($siswa as $s)
                    <tr>
                        <td>
                            <div class="sel-profil">
                                <span class="fp-avatar">@if ($s->foto_url)<img src="{{ $s->foto_url }}" alt="">@else{{ $s->inisial }}@endif</span>
                                <div><b>{{ $s->nama_lengkap }}</b><small>{{ $s->email }}</small></div>
                            </div>
                        </td>
                        <td>{{ $s->nis }}</td>
                        <td>{{ $s->kelas }}</td>
                        <td>{{ $s->proyek_count }}</td>
                        <td><span class="status {{ $s->status_akun === 'aktif' ? 'status-hijau' : 'status-merah' }}">{{ ucfirst($s->status_akun) }}</span></td>
                        <td>
                            <div class="baris-aksi">
                                <a class="tombol-kecil" href="{{ route('admin.siswa.edit', $s->id_siswa) }}">Edit</a>
                                <form method="POST" action="{{ route('admin.siswa.destroy', $s->id_siswa) }}"
                                      onsubmit="return confirm(@js('Hapus '.$s->nama_lengkap.'? '.$s->proyek_count.' karya miliknya juga akan terhapus.'))">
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
            <span>Menampilkan {{ $siswa->firstItem() }}&ndash;{{ $siswa->lastItem() }} dari {{ $siswa->total() }} siswa</span>
            @include('admin.partials.paginasi', ['data' => $siswa])
        </div>
    @endif
</section>
@endsection
