@extends('admin.layouts.panel')
@section('title', 'Akun siswa')

@section('content')
<div class="page-head">
    <h1>Akun siswa</h1>
    <a class="btn btn-primary" href="{{ route('admin.siswa.create') }}">Tambah siswa</a>
</div>

<form class="filters" method="GET" action="{{ route('admin.siswa.index') }}">
    <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, NIS, atau email" aria-label="Cari siswa">
    <select class="select" name="status" aria-label="Status akun">
        <option value="">Semua status</option>
        <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
        <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
    </select>
    <button class="btn btn-outline" type="submit">Terapkan</button>
</form>

@if ($siswa->isEmpty())
    <div class="empty">Tidak ada siswa yang cocok.</div>
@else
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Siswa</th><th>NIS</th><th>Kelas</th><th>Karya</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @foreach ($siswa as $s)
            <tr>
                <td>
                    <div class="flex" style="flex-wrap:nowrap">
                        <span class="avatar">@if ($s->foto_url)<img src="{{ $s->foto_url }}" alt="">@else{{ $s->inisial }}@endif</span>
                        <div><strong>{{ $s->nama_lengkap }}</strong><br><span class="muted small">{{ $s->email }}</span></div>
                    </div>
                </td>
                <td>{{ $s->nis }}</td>
                <td>{{ $s->kelas }}</td>
                <td>{{ $s->proyek_count }}</td>
                <td><span class="badge badge-{{ $s->status_akun }}">{{ ucfirst($s->status_akun) }}</span></td>
                <td>
                    <div class="actions">
                        <a class="btn btn-outline btn-sm" href="{{ route('admin.siswa.edit', $s->id_siswa) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.siswa.destroy', $s->id_siswa) }}" data-confirm="Hapus {{ $s->nama_lengkap }}? {{ $s->proyek_count }} karya miliknya juga akan terhapus.">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
{{ $siswa->links() }}
@endif
@endsection
