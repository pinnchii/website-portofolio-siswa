@extends('admin.layouts.panel')
@section('title', 'Testimoni')

@section('content')
<div class="page-head"><h1>Testimoni</h1></div>

<div class="chips mb-2">
    <a class="chip @if (! request('status')) active @endif" href="{{ route('admin.testimoni.index') }}">Semua</a>
    <a class="chip @if (request('status') === 'tampil') active @endif" href="{{ route('admin.testimoni.index', ['status' => 'tampil']) }}">Tampil</a>
    <a class="chip @if (request('status') === 'disembunyikan') active @endif" href="{{ route('admin.testimoni.index', ['status' => 'disembunyikan']) }}">Disembunyikan</a>
</div>

@if ($testimoni->isEmpty())
    <div class="empty">Tidak ada testimoni.</div>
@else
<div class="table-wrap">
    <table class="table">
        <thead><tr><th>Testimoni</th><th>Rating</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @foreach ($testimoni as $t)
            <tr>
                <td style="max-width:420px">
                    <strong>{{ $t->nama }}</strong> @if ($t->id_siswa)<span class="badge">Siswa</span>@endif
                    <div>{{ $t->isi_testimoni }}</div>
                    <span class="muted small">{{ $t->tanggal->translatedFormat('d M Y H:i') }}</span>
                </td>
                <td class="stars" aria-label="Rating {{ $t->rating }} dari 5">{{ str_repeat('★', $t->rating) }}{{ str_repeat('☆', 5 - $t->rating) }}</td>
                <td><span class="badge badge-{{ $t->status }}">{{ ucfirst($t->status) }}</span></td>
                <td>
                    <div class="actions">
                        <form method="POST" action="{{ route('admin.testimoni.toggle', $t->id_testimoni) }}">@csrf @method('PATCH')
                            <button class="btn btn-outline btn-sm" type="submit">{{ $t->status === 'tampil' ? 'Sembunyikan' : 'Tampilkan' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.testimoni.destroy', $t->id_testimoni) }}" data-confirm="Hapus testimoni ini secara permanen?">@csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
{{ $testimoni->links() }}
@endif
@endsection
