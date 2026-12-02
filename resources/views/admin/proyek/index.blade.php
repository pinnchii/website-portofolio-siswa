@extends('admin.layouts.panel')
@section('title', 'Karya')

@section('content')
<div class="page-head"><h1>Karya siswa</h1></div>

<div class="chips mb-2">
    <a class="chip @if (! request('status')) active @endif" href="{{ route('admin.proyek.index') }}">Semua ({{ $jumlah->sum() }})</a>
    @foreach (['pending' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'] as $kode => $nama)
        <a class="chip @if (request('status') === $kode) active @endif" href="{{ route('admin.proyek.index', ['status' => $kode]) }}">{{ $nama }} ({{ $jumlah[$kode] ?? 0 }})</a>
    @endforeach
</div>

<form class="filters" method="GET" action="{{ route('admin.proyek.index') }}">
    @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
    <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul atau nama siswa" aria-label="Cari karya">
    <button class="btn btn-outline" type="submit">Cari</button>
</form>

@if ($proyek->isEmpty())
    <div class="empty">Tidak ada karya pada filter ini.</div>
@else
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Karya</th><th>Siswa</th><th>Kategori</th><th>Status</th><th>Diunggah</th><th>Aksi</th></tr></thead>
        <tbody>
        @foreach ($proyek as $p)
            <tr>
                <td><div class="flex" style="flex-wrap:nowrap"><img class="thumb-sm" src="{{ $p->thumbnail_url }}" alt=""><strong>{{ $p->judul_proyek }}</strong></div></td>
                <td>{{ $p->siswa->nama_lengkap }}</td>
                <td>{{ $p->kategori->nama_kategori }}</td>
                <td><span class="badge badge-{{ $p->status_proyek }}">{{ ucfirst($p->status_proyek) }}</span></td>
                <td class="small">{{ $p->tanggal_upload->translatedFormat('d M Y') }}</td>
                <td>
                    <div class="actions">
                        <a class="btn btn-outline btn-sm" href="{{ route('admin.proyek.show', $p->id_proyek) }}">Periksa</a>
                        <form method="POST" action="{{ route('admin.proyek.destroy', $p->id_proyek) }}" data-confirm="Hapus karya &quot;{{ $p->judul_proyek }}&quot; secara permanen?">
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
{{ $proyek->links() }}
@endif
@endsection
