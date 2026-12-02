@extends('admin.layouts.panel')
@section('title', 'Kategori')

@section('content')
<div class="page-head"><h1>Kategori karya</h1></div>

<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(min(100%,320px),1fr));align-items:start">
    <form class="card" method="POST" action="{{ $edit ? route('admin.kategori.update', $edit->id_kategori) : route('admin.kategori.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif
        <h3>{{ $edit ? 'Edit kategori' : 'Tambah kategori' }}</h3>
        <div class="field"><label for="nama_kategori">Nama kategori</label><input class="input" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori', $edit?->nama_kategori) }}" required maxlength="50"></div>
        <div class="field"><label for="deskripsi">Deskripsi</label><textarea class="textarea" id="deskripsi" name="deskripsi" style="min-height:90px" maxlength="500">{{ old('deskripsi', $edit?->deskripsi) }}</textarea></div>
        <div class="field"><label for="icon">Kode ikon</label><input class="input" id="icon" name="icon" value="{{ old('icon', $edit?->icon) }}" maxlength="100" placeholder="web, mobile, game"></div>
        <div class="flex">
            <button class="btn btn-primary" type="submit">{{ $edit ? 'Simpan' : 'Tambah' }}</button>
            @if ($edit)<a class="btn btn-outline" href="{{ route('admin.kategori.index') }}">Batal</a>@endif
        </div>
    </form>

    <div class="table-wrap">
        <table class="table" style="min-width:0">
            <thead><tr><th>Kategori</th><th>Karya</th><th>Aksi</th></tr></thead>
            <tbody>
            @foreach ($items as $k)
                <tr>
                    <td><strong>{{ $k->nama_kategori }}</strong><br><span class="muted small">{{ str($k->deskripsi)->limit(60) }}</span></td>
                    <td>{{ $k->proyek_count }}</td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-outline btn-sm" href="{{ route('admin.kategori.index', ['edit' => $k->id_kategori]) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.kategori.destroy', $k->id_kategori) }}" data-confirm="Hapus kategori {{ $k->nama_kategori }}?">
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
</div>
@endsection
