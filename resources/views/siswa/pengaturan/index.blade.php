@extends('siswa.layouts.panel')

@section('title', 'Pengaturan')

@section('page-heading', 'Pengaturan')
@section('page-description', 'Kelola keamanan akun dan notifikasi Anda.')

@section('page-styles')
    <link rel="stylesheet" href="{{ asset('css/pengaturan.css') }}">
@endsection

@section('content')

    <div class="settings-page">

        {{-- KEAMANAN AKUN --}}
        <section class="settings-card security-card">

            <div class="settings-card-heading">
                <div class="settings-icon security-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                </div>
                <div>
                    <h2>Keamanan Akun</h2>
                    <p>Perbarui password untuk menjaga keamanan akun Anda.</p>
                </div>
            </div>

            <form action="{{ route('siswa.pengaturan.password.update') }}" method="POST" class="settings-form">
                @csrf
                @method('PUT')

                <div class="password-fields-grid">

                    {{-- PASSWORD SAAT INI --}}
                    <div class="settings-field password-current-field">
                        <label for="password_lama">Password Saat Ini</label>

                        <div class="password-input-wrapper">
                            <input type="password" id="password_lama" name="password_lama"
                                placeholder="Masukkan password saat ini">

                            <button type="button" class="password-toggle-btn" data-target="password_lama"
                                aria-label="Tampilkan password">

                                <svg class="eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>

                                <svg class="eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 3l18 18" />
                                    <path d="M10.6 5.2A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a15 15 0 0 1-3.1 3.8" />
                                    <path d="M6.6 6.6C3.6 8.5 2 12 2 12s3.5 7 10 7c1.4 0 2.7-.3 3.8-.8" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- PASSWORD BARU --}}
                    <div class="settings-field">
                        <label for="password_baru">Password Baru</label>

                        <div class="password-input-wrapper">
                            <input type="password" id="password_baru" name="password_baru"
                                placeholder="Masukkan password baru">

                            <button type="button" class="password-toggle-btn" data-target="password_baru"
                                aria-label="Tampilkan password">

                                <svg class="eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>

                                <svg class="eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 3l18 18" />
                                    <path d="M10.6 5.2A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a15 15 0 0 1-3.1 3.8" />
                                    <path d="M6.6 6.6C3.6 8.5 2 12 2 12s3.5 7 10 7c1.4 0 2.7-.3 3.8-.8" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- KONFIRMASI PASSWORD BARU --}}
                    <div class="settings-field">
                        <label for="password_baru_confirmation">
                            Konfirmasi Password Baru
                        </label>

                        <div class="password-input-wrapper">
                            <input type="password" id="password_baru_confirmation" name="password_baru_confirmation"
                                placeholder="Ulangi password baru">

                            <button type="button" class="password-toggle-btn" data-target="password_baru_confirmation"
                                aria-label="Tampilkan password">

                                <svg class="eye-open" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>

                                <svg class="eye-closed" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 3l18 18" />
                                    <path d="M10.6 5.2A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a15 15 0 0 1-3.1 3.8" />
                                    <path d="M6.6 6.6C3.6 8.5 2 12 2 12s3.5 7 10 7c1.4 0 2.7-.3 3.8-.8" />
                                </svg>
                            </button>
                        </div>
                    </div>

                </div>

                <div class="settings-form-footer">
                    <button type="submit" class="settings-primary-btn">
                        Simpan Password
                    </button>
                </div>
            </form>

            <div class="security-tips">
                <div class="security-tips-heading">
                    <div class="security-tips-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                    </div>

                    <div class="security-tips-title">
                        <h3>Tips Keamanan Akun</h3>
                        <p>Beberapa langkah sederhana untuk menjaga akunmu tetap aman.</p>
                    </div>
                </div>

                <div class="security-tips-list">
                    <div class="security-tip-item">
                        <span class="security-tip-check">✓</span>
                        <span>Gunakan password minimal 8 karakter.</span>
                    </div>

                    <div class="security-tip-item">
                        <span class="security-tip-check">✓</span>
                        <span>Kombinasikan huruf, angka, dan simbol.</span>
                    </div>

                    <div class="security-tip-item">
                        <span class="security-tip-check">✓</span>
                        <span>Hindari password yang mudah ditebak.</span>
                    </div>

                    <div class="security-tip-item">
                        <span class="security-tip-check">✓</span>
                        <span>Jangan membagikan password kepada orang lain.</span>
                    </div>
                </div>
            </div>

        </section>


        {{-- PREFERENSI NOTIFIKASI --}}
        <section class="settings-card notification-settings-card">

            <div class="settings-card-heading">
                <div class="settings-icon notification-settings-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                        <path d="M10 21h4" />
                    </svg>
                </div>
                <div>
                    <h2>Preferensi Notifikasi</h2>
                    <p>Atur notifikasi yang ingin Anda terima.</p>
                </div>
            </div>

            <form action="{{ route('siswa.pengaturan.notifikasi.update') }}" method="POST"
                class="notification-settings-form">
                @csrf
                @method('PUT')

                @php
                    $notificationOptions = [
                        'komentar_karya' => [
                            'title' => 'Komentar pada Karya',
                            'description' => 'Notifikasi ketika seseorang mengomentari karya Anda.',
                        ],
                        'apresiasi_karya' => [
                            'title' => 'Apresiasi Karya',
                            'description' => 'Notifikasi ketika karya Anda mendapatkan favorit.',
                        ],
                        'status_publikasi' => [
                            'title' => 'Status Publikasi',
                            'description' => 'Notifikasi ketika status publikasi karya diperbarui.',
                        ],
                        'informasi_revisi' => [
                            'title' => 'Informasi Revisi Karya',
                            'description' => 'Notifikasi ketika karya memerlukan perbaikan.',
                        ],
                    ];
                @endphp

                @foreach ($notificationOptions as $key => $option)
                    <div class="notification-setting-item">

                        <div class="notification-setting-info">
                            <h3>{{ $option['title'] }}</h3>
                            <p>{{ $option['description'] }}</p>
                        </div>

                        <label class="settings-switch">
                            <input type="hidden" name="{{ $key }}" value="0">

                            <input type="checkbox" name="{{ $key }}" value="1" @checked(old($key, $preferensi->$key))>

                            <span class="switch-slider"></span>
                        </label>

                    </div>
                @endforeach

                <div class="settings-form-footer">
                    <button type="submit" class="settings-primary-btn">
                        Simpan Preferensi
                    </button>
                </div>

            </form>

        </section>


        {{-- HAPUS AKUN --}}
        <section class="settings-card delete-account-card">

            <div class="settings-card-heading">
                <div class="settings-icon delete-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M10.3 3.9 2.5 17.4A2 2 0 0 0 4.2 20h15.6a2 2 0 0 0 1.7-2.6L13.7 3.9a2 2 0 0 0-3.4 0z" />
                        <path d="M12 9v4" />
                        <path d="M12 17h.01" />
                    </svg>
                </div>
                <div>
                    <h2>Hapus Akun</h2>
                    <p>Ajukan penghapusan akun Projects Studio Anda.</p>
                </div>
            </div>

            <div class="delete-account-description">
                <p>
                    Penghapusan akun tidak dilakukan secara langsung.
                    Pengajuan Anda akan diperiksa oleh admin terlebih dahulu.
                    Selama menunggu keputusan, akun Anda tetap aktif.
                </p>
            </div>

            @if ($pengajuan)
                <div class="deletion-status">

                    <div class="deletion-status-heading">
                        <strong>Status Pengajuan Terakhir</strong>

                        <span class="status-badge status-{{ $pengajuan->status_pengajuan }}">
                            {{ ucfirst($pengajuan->status_pengajuan) }}
                        </span>
                    </div>

                    <p>
                        <strong>Tanggal pengajuan:</strong>
                        {{ $pengajuan->tanggal_pengajuan->format('d M Y, H:i') }}
                    </p>

                    <p>
                        <strong>Alasan:</strong>
                        {{ $pengajuan->alasan }}
                    </p>

                    @if ($pengajuan->catatan_admin)
                        <p>
                            <strong>Catatan admin:</strong>
                            {{ $pengajuan->catatan_admin }}
                        </p>
                    @endif

                    @if ($pengajuan->status_pengajuan === 'pending')
                        <p class="pending-information">
                            Pengajuan Anda sedang menunggu pemeriksaan admin.
                        </p>
                    @endif

                </div>
            @endif

            @if (!$pengajuan || $pengajuan->status_pengajuan !== 'pending')

                <form action="{{ route('siswa.pengaturan.hapus-akun') }}" method="POST" class="delete-account-form">
                    @csrf

                    <div class="settings-field">
                        <label for="alasan">
                            Alasan Penghapusan Akun
                        </label>

                        <textarea name="alasan" id="alasan" rows="4" maxlength="1000"
                            placeholder="Tuliskan alasan Anda mengajukan penghapusan akun..."
                            required>{{ old('alasan', $pengajuan?->alasan) }}</textarea>

                        <small class="field-hint">
                            Minimal 10 dan maksimal 1000 karakter.
                        </small>

                        @error('alasan')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="settings-danger-btn"
                        onclick="return confirm('Apakah Anda yakin ingin mengajukan penghapusan akun?')">
                        Ajukan Penghapusan Akun
                    </button>

                </form>

            @endif

        </section>

    </div>

    <script>
        document.querySelectorAll('.password-toggle-btn').forEach(button => {
            button.addEventListener('click', function () {
                const input = document.getElementById(this.dataset.target);

                if (!input) return;

                const isHidden = input.type === 'password';

                input.type = isHidden ? 'text' : 'password';

                this.classList.toggle('is-visible', isHidden);
                this.setAttribute(
                    'aria-label',
                    isHidden ? 'Sembunyikan password' : 'Tampilkan password'
                );
            });
        });
    </script>

@endsection