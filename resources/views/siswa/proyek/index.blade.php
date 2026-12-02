@extends('siswa.layouts.panel')
@section('title', 'Karya saya')

@section('content')
<div class="page-head">
    <h1>Karya saya</h1>
    <a class="btn btn-primary" href="{{ route('siswa.proyek.create') }}">Tambah karya</a>
</div>

@if ($proyek->isEmpty())
    <div class="empty">Belum ada karya. <a href="{{ route('siswa.proyek.create') }}">Unggah karya pertamamu</a>.</div>
@else
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Karya</th><th>Kategori</th><th>Status</th><th>Dilihat</th><th>Komentar</th><th>Aksi</th></tr></thead>
            <tbody>
            @foreach ($proyek as $p)
                <tr>
                    <td>
                        <div class="flex" style="flex-wrap:nowrap">
                            <img class="thumb-sm" src="{{ $p->thumbnail_url }}" alt="">
                            <div><strong>{{ $p->judul_proyek }}</strong><br><span class="muted small">{{ $p->teknologi->pluck('nama_teknologi')->join(', ') ?: 'Teknologi belum diisi' }}</span></div>
                        </div>
                    </td>
                    <td>{{ $p->kategori->nama_kategori }}</td>
                    <td>
                        <span class="badge badge-{{ $p->status_proyek }}">{{ ucfirst($p->status_proyek) }}</span>
                        @if ($p->status_proyek === 'ditolak' && $p->catatan_verifikasi)<div class="small muted mt-1">{{ $p->catatan_verifikasi }}</div>@endif
                    </td>
                    <td>{{ number_format($p->jumlah_view, 0, ',', '.') }}</td>
                    <td>{{ $p->komentar_count }}</td>
                    <td>
                        <div class="actions">
                            @if ($p->status_proyek === 'disetujui')<a class="btn btn-outline btn-sm" href="{{ url('/karya/'.$p->id_proyek) }}" target="_blank" rel="noopener">Lihat</a>@endif
                            <a class="btn btn-outline btn-sm" href="{{ route('siswa.proyek.edit', $p->id_proyek) }}">Edit</a>
                            <form method="POST" action="{{ route('siswa.proyek.destroy', $p->id_proyek) }}" data-confirm="Hapus karya &quot;{{ $p->judul_proyek }}&quot;? Tindakan ini tidak bisa dibatalkan.">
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
