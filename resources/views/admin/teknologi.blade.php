@extends('admin.layouts.panel')
@section('title', 'Teknologi')

@section('content')
<div class="page-head"><h1>Teknologi</h1></div>

<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(min(100%,320px),1fr));align-items:start">
    <form class="card" method="POST" action="{{ $edit ? route('admin.teknologi.update', $edit->id_teknologi) : route('admin.teknologi.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif
        <h3>{{ $edit ? 'Edit teknologi' : 'Tambah teknologi' }}</h3>
        <div class="field"><label for="nama_teknologi">Nama teknologi</label><input class="input" id="nama_teknologi" name="nama_teknologi" value="{{ old('nama_teknologi', $edit?->nama_teknologi) }}" required maxlength="50"></div>
        <div class="field"><label for="icon">Kode ikon</label><input class="input" id="icon" name="icon" value="{{ old('icon', $edit?->icon) }}" maxlength="100" placeholder="laravel, react"></div>
        <div class="flex">
            <button class="btn btn-primary" type="submit">{{ $edit ? 'Simpan' : 'Tambah' }}</button>
            @if ($edit)<a class="btn btn-outline" href="{{ route('admin.teknologi.index') }}">Batal</a>@endif
        </div>
    </form>

    <div class="table-wrap">
        <table class="table" style="min-width:0">
            <thead><tr><th>Teknologi</th><th>Dipakai</th><th>Aksi</th></tr></thead>
            <tbody>
            @foreach ($items as $t)
                <tr>
                    <td><strong>{{ $t->nama_teknologi }}</strong></td>
                    <td>{{ $t->proyek_count }} karya</td>
                    <td>
                        <div class="actions">
                            <a class="btn btn-outline btn-sm" href="{{ route('admin.teknologi.index', ['edit' => $t->id_teknologi]) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.teknologi.destroy', $t->id_teknologi) }}" data-confirm="Hapus {{ $t->nama_teknologi }}? Teknologi ini juga dilepas dari {{ $t->proyek_count }} karya.">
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
