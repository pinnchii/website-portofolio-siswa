@extends('siswa.layouts.panel')

@section('title', 'Edit Profil Saya')

@section('page-heading', 'Edit Profil Saya')
@section('page-description', 'Perbarui informasi profil dan data diri kamu.')

@section('page-styles')
    <link rel="stylesheet" href="{{ asset('css/edit-profil.css') }}">
@endsection

@section('content')
    <div class="edit-profile-page">

        <form action="{{ route('siswa.profil.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="edit-profile-grid">

                {{-- CARD FOTO PROFIL --}}
                <section class="edit-avatar-card">
                    <div class="edit-avatar-preview">
                        @if($saya->foto_profil)
                            <img src="{{ $saya->foto_url }}" alt="Foto profil {{ $saya->nama_lengkap }}" id="profilePreview">
                        @else
                            <span id="profileInitials">{{ $saya->inisial }}</span>
                            <img src="" alt="Pratinjau foto profil" id="profilePreview" hidden>
                        @endif

                        <label for="foto_profil" class="avatar-camera-btn" title="Pilih foto profil">
                            <svg class="camera-icon" xmlns="http://www.w3.org/2000/svg" width="17" height="17"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path
                                    d="M14 4h-4l-2 3H5a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2-3Z" />
                                <circle cx="12" cy="13" r="3" />
                            </svg>
                        </label>
                    </div>

                    <h3>Foto Profil</h3>
                    <p class="avatar-description">
                        Gunakan foto terbaik untuk mengenali profilmu.
                    </p>

                    <label for="foto_profil" class="change-photo-btn">
                        <i class="fa-solid fa-image"></i>
                        Pilih Foto
                    </label>

                    <input type="file" name="foto_profil" id="foto_profil" accept=".jpg,.jpeg,.png,.webp" hidden>

                    <span class="photo-format-info">
                        JPG, PNG, atau WEBP. Maksimal 2 MB.
                    </span>

                    @error('foto_profil')
                        <small class="edit-error">{{ $message }}</small>
                    @enderror
                </section>

                {{-- CARD INFORMASI PROFIL --}}
                <section class="edit-form-card">
                    <div class="edit-card-heading">
                        <div>
                            <h3>Informasi Pribadi</h3>
                            <p>Pastikan informasi yang kamu masukkan sudah benar.</p>
                        </div>
                        <i class="fa-regular fa-user"></i>
                    </div>

                    <div class="edit-form-fields">

                        <div class="edit-field">
                            <label for="nama_lengkap">Nama Lengkap</label>
                            <input type="text" id="nama_lengkap" name="nama_lengkap"
                                value="{{ old('nama_lengkap', $saya->nama_lengkap) }}" placeholder="Masukkan nama lengkap"
                                maxlength="100" required>
                            @error('nama_lengkap')
                                <small class="edit-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="edit-field-row">
                            <div class="edit-field">
                                <label for="nis">NIS</label>
                                <input type="text" id="nis" value="{{ $saya->nis }}" readonly>
                                <small class="edit-field-note">
                                    NIS tidak dapat diubah.
                                </small>
                            </div>

                            <div class="edit-field">
                                <label for="email">Email</label>
                                <input type="email" id="email" value="{{ $saya->email }}" readonly>
                                <small class="edit-field-note">
                                    Email tidak dapat diubah.
                                </small>
                            </div>
                        </div>

                        <div class="edit-field-row">
                            <div class="edit-field">
                                <label for="kelas">Kelas</label>
                                <input type="text" id="kelas" name="kelas" value="{{ old('kelas', $saya->kelas) }}"
                                    placeholder="Contoh: XII RPL" maxlength="20" required>
                                @error('kelas')
                                    <small class="edit-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="edit-field">
                                <label for="no_hp">Nomor HP</label>
                                <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp', $saya->no_hp) }}"
                                    placeholder="Masukkan nomor HP" maxlength="15">
                                @error('no_hp')
                                    <small class="edit-error">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="edit-field">
                            <div class="edit-label-row">
                                <label for="bio">Bio</label>
                                <span id="bioCounter">0/200</span>
                            </div>

                            <textarea id="bio" name="bio" rows="4" maxlength="200"
                                placeholder="Ceritakan sedikit tentang dirimu...">{{ old('bio', $saya->bio) }}</textarea>

                            @error('bio')
                                <small class="edit-error">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                </section>
            </div>

            {{-- TOMBOL AKSI --}}
            <div class="edit-profile-actions">
                <a href="{{ route('siswa.profil') }}" class="edit-cancel-btn">
                    Batal
                </a>

                <button type="submit" class="edit-save-btn">
                    <i class="fa-solid fa-check"></i>
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const photoInput = document.getElementById('foto_profil');
            const preview = document.getElementById('profilePreview');
            const initials = document.getElementById('profileInitials');
            const bio = document.getElementById('bio');
            const bioCounter = document.getElementById('bioCounter');

            if (photoInput) {
                photoInput.addEventListener('change', function () {
                    const file = this.files[0];

                    if (!file) return;

                    if (file.size > 2 * 1024 * 1024) {
                        alert('Ukuran foto maksimal 2 MB.');
                        this.value = '';
                        return;
                    }

                    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                        alert('Format foto harus JPG, PNG, atau WEBP.');
                        this.value = '';
                        return;
                    }

                    preview.src = URL.createObjectURL(file);
                    preview.hidden = false;

                    if (initials) {
                        initials.hidden = true;
                    }
                });
            }

            function updateBioCounter() {
                bioCounter.textContent = `${bio.value.length}/200`;
            }

            if (bio) {
                updateBioCounter();
                bio.addEventListener('input', updateBioCounter);
            }
        });
    </script>
@endsection