@extends('siswa.layouts.panel')

@php
    $edit = $proyek->exists;

    $teknologiTerpilih = collect(
        old('teknologi', $dipilih ?? [])
    )->map(fn($id) => (string) $id)->all();
@endphp

@section('title', $edit ? 'Edit Karya' : 'Tambah Karya')

@section('page-styles')
    <link rel="stylesheet" href="{{ asset('css/form-proyek.css') }}">
@endsection

@section('content')
@section('page-heading', $edit ? 'Edit Karya' : 'Buat Karya')

@section('page-description')
    {{ $edit
        ? 'Perbarui informasi dan detail karya yang sudah kamu buat.'
        : 'Lengkapi informasi karya yang ingin kamu publikasikan.' }}
@endsection

    <div class="form-proyek-page">

        <div class="form-page-actions">
            <a href="{{ route('siswa.proyek.index') }}" class="form-back-button">
                ΓåÉ Kembali ke Karya Saya
            </a>
        </div>

        <form class="card form-card" method="POST" enctype="multipart/form-data"
            action="{{ $edit ? route('siswa.proyek.update', $proyek->id_proyek) : route('siswa.proyek.store') }}">
            @csrf
            @if ($edit) @method('PUT') @endif

            @if ($edit && $proyek->status_proyek !== 'pending')
                <div class="alert alert-error">Setelah disimpan, karya ini akan diperiksa ulang oleh admin dan sementara tidak
                    tampil di website.</div>
            @endif

            <div class="field">
                <label for="judul_proyek">Judul karya</label>
                <input class="input" id="judul_proyek" name="judul_proyek"
                    value="{{ old('judul_proyek', $proyek->judul_proyek) }}" required maxlength="150">
            </div>

            <div class="field">
                <label for="id_kategori">Kategori</label>
                <select class="select" id="id_kategori" name="id_kategori" required>
                    <option value="">Pilih kategori</option>
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id_kategori }}" @selected(old('id_kategori', $proyek->id_kategori) == $k->id_kategori)>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="deskripsi">Deskripsi</label>
                <textarea class="textarea" id="deskripsi" name="deskripsi" required
                    maxlength="5000">{{ old('deskripsi', $proyek->deskripsi) }}</textarea>
                <p class="help">Jelaskan fungsi karya, masalah yang diselesaikan, dan fitur utamanya.</p>
            </div>

            <div class="field">
                <label for="link_demo">Tautan Demo (opsional)</label>
                <input class="input" type="url" id="link_demo" name="link_demo"
                    value="{{ old('link_demo', $proyek->link_demo) }}"
                    placeholder="https://contoh-demo.com">
            </div>

            <div class="field">
                <label for="link_source_code">Tautan Kode Sumber (opsional)</label>
                <input class="input" type="url" id="link_source_code" name="link_source_code"
                    value="{{ old('link_source_code', $proyek->link_source_code) }}"
                    placeholder="https://github.com/username/proyek">
            </div>

            @php
                $teknologiTerpilih = collect(old('teknologi', $dipilih ?? []))
                    ->map(fn($id) => (string) $id)
                    ->all();
            @endphp

            <div class="field">
                <label>Teknologi yang Digunakan</label>
                <p class="help">Pilih teknologi yang digunakan untuk membuat karya.</p>

                <div class="technology-picker" id="technologyPicker">
                    <div class="technology-tags" id="technologyTags">
                        @foreach ($teknologi as $t)
                            @if (in_array((string) $t->id_teknologi, $teknologiTerpilih))
                                <span class="technology-tag" data-id="{{ $t->id_teknologi }}">
                                    {{ $t->nama_teknologi }}

                                    <button type="button" class="technology-remove" aria-label="Hapus {{ $t->nama_teknologi }}">
                                        &times;
                                    </button>

                                    <input type="hidden" name="teknologi[]" value="{{ $t->id_teknologi }}">
                                </span>
                            @endif
                        @endforeach

                        <input type="text" class="technology-input" id="technologyInput" placeholder="Pilih teknologi..."
                            autocomplete="off">
                    </div>

                    <div class="technology-dropdown" id="technologyDropdown" hidden>
                        @foreach ($teknologi as $t)
                            <button type="button" class="technology-option" data-id="{{ $t->id_teknologi }}"
                                data-name="{{ $t->nama_teknologi }}">
                                {{ $t->nama_teknologi }}
                            </button>
                        @endforeach

                        <div class="technology-empty" hidden>
                            Teknologi tidak ditemukan.
                        </div>
                    </div>
                </div>

                @error('teknologi')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

                @error('teknologi.*')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="field">
                <label for="thumbnail">Gambar sampul {{ $edit ? '(kosongkan jika tidak diganti)' : '' }}</label>
                <input class="input" id="thumbnail" type="file" name="thumbnail" accept="image/png,image/jpeg,image/webp"
                    data-preview="#prev-thumb" @required(!$edit)>
                <p class="help">JPG, PNG, atau WebP. Maksimal 2 MB. Disarankan rasio 16:10.</p>
                <img id="prev-thumb" class="preview" src="{{ $edit ? $proyek->thumbnail_url : '' }}" alt="Pratinjau sampul"
                    @if (!$edit) hidden @endif>
            </div>

            <div class="field">
                <label for="galeri">Gambar galeri tambahan</label>
                <input class="input" id="galeri" type="file" name="galeri[]" accept="image/png,image/jpeg,image/webp"
                    multiple>
                <p class="help">Maksimal 6 gambar sekali unggah, masing-masing 2 MB.</p>
                @if ($edit && $proyek->galeri->isNotEmpty())
                    <div class="checks mt-1">
                        @foreach ($proyek->galeri as $g)
                            <label class="check"><img class="thumb-sm" src="{{ $g->url }}" alt=""><input type="checkbox"
                                    name="hapus_galeri[]" value="{{ $g->id_galeri }}"> Hapus</label>
                        @endforeach
                    </div>
                @endif
            </div>

            <button class="btn btn-primary" type="submit">{{ $edit ? 'Simpan perubahan' : 'Unggah karya' }}</button>
        </form>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const picker = document.getElementById('technologyPicker');

            if (!picker) return;

            const input = picker.querySelector('#technologyInput');
            const dropdown = picker.querySelector('#technologyDropdown');
            const tags = picker.querySelector('#technologyTags');
            const options = [...picker.querySelectorAll('.technology-option')];
            const empty = picker.querySelector('.technology-empty');

            function selectedIds() {
                return [...tags.querySelectorAll('input[name="teknologi[]"]')]
                    .map(input => input.value);
            }

            function updateOptions() {
                const selected = selectedIds();
                const keyword = input.value.toLowerCase().trim();
                let visible = 0;

                options.forEach(option => {
                    const isSelected = selected.includes(option.dataset.id);
                    const matches = option.dataset.name.toLowerCase().includes(keyword);

                    option.hidden = isSelected || !matches;

                    if (!option.hidden) visible++;
                });

                empty.hidden = visible > 0;
            }

            function addTechnology(id, name) {
                if (selectedIds().includes(id)) return;

                const tag = document.createElement('span');
                tag.className = 'technology-tag';
                tag.dataset.id = id;

                const label = document.createTextNode(name + ' ');
                tag.appendChild(label);

                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'technology-remove';
                remove.setAttribute('aria-label', 'Hapus ' + name);
                remove.innerHTML = '&times;';

                tag.appendChild(remove);

                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'teknologi[]';
                hidden.value = id;

                tag.appendChild(hidden);
                tags.insertBefore(tag, input);

                input.value = '';
                updateOptions();
                input.focus();
            }

            input.addEventListener('focus', function () {
                dropdown.hidden = false;
                updateOptions();
            });

            input.addEventListener('input', function () {
                dropdown.hidden = false;
                updateOptions();
            });

            options.forEach(option => {
                option.addEventListener('click', function () {
                    addTechnology(this.dataset.id, this.dataset.name);
                });
            });

            tags.addEventListener('click', function (event) {
                const remove = event.target.closest('.technology-remove');

                if (!remove) return;

                remove.closest('.technology-tag').remove();
                updateOptions();
                input.focus();
            });

            document.addEventListener('click', function (event) {
                if (!picker.contains(event.target)) {
                    dropdown.hidden = true;
                }
            });

            updateOptions();
        });
    </script>


@endsection
