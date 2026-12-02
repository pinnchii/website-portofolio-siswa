@extends('admin.layouts.panel')
@section('title', 'Komentar')

@section('content')
<div class="page-head"><h1>Komentar</h1></div>

<div class="chips mb-2">
    <a class="chip @if (! request('status')) active @endif" href="{{ route('admin.komentar.index') }}">Semua</a>
    <a class="chip @if (request('status') === 'tampil') active @endif" href="{{ route('admin.komentar.index', ['status' => 'tampil']) }}">Tampil</a>
    <a class="chip @if (request('status') === 'disembunyikan') active @endif" href="{{ route('admin.komentar.index', ['status' => 'disembunyikan']) }}">Disembunyikan</a>
</div>

@if ($komentar->isEmpty())
    <div class="empty">Tidak ada komentar.</div>
@else
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Komentar</th><th>Pada karya</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @foreach ($komentar as $k)
            <tr>
                <td style="max-width:380px">
                    <strong>{{ $k->penulis }}</strong> @if ($k->id_siswa)<span class="badge">Siswa</span>@endif
                    <span class="muted small">{{ $k->email_pengunjung }}</span>
                    <div>{{ $k->isi_komentar }}</div>
                    <span class="muted small">{{ $k->tanggal_komentar->translatedFormat('d M Y H:i') }}</span>
                </td>
                <td><a href="{{ route('admin.proyek.show', $k->id_proyek) }}">{{ $k->proyek->judul_proyek }}</a></td>
                <td><span class="badge badge-{{ $k->status }}">{{ ucfirst($k->status) }}</span></td>
                <td>
                    <div class="actions">
                        <form method="POST" action="{{ route('admin.komentar.toggle', $k->id_komentar) }}">@csrf @method('PATCH')
                            <button class="btn btn-outline btn-sm" type="submit">{{ $k->status === 'tampil' ? 'Sembunyikan' : 'Tampilkan' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.komentar.destroy', $k->id_komentar) }}" data-confirm="Hapus komentar ini secara permanen?">@csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
{{ $komentar->links() }}
@endif
@endsection
