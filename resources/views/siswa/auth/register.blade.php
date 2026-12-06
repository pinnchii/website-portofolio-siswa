
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - Projects Studio</title>

    <link rel="icon" href="{{ asset('img/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Nunito:wght@400;600;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v=7">
</head>

<body class="auth-page">

@include('siswa.partials.toast')

<main class="auth-wrapper">
    <div class="auth-frame">

        <!-- PANEL KIRI -->
        <section class="auth-visual">

            <a href="{{ url('/') }}" class="brand">
                <img src="{{ asset('img/logo.png') }}" alt="Logo Projects Studio">
                <span>Projects Studio</span>
            </a>

            <div class="visual-main">
                <h2>Bangun Karyamu,<br>Tunjukkan Kreativitasmu.</h2>
                <p>
                    Bergabung dengan Projects Studio dan bagikan
                    karya terbaikmu bersama komunitas siswa.
                </p>
            </div>

            <img
                src="{{ asset('img/gambar_loginregister.png') }}"
                alt="Ilustrasi Projects Studio"
                class="auth-illustration"
            >

            <div class="visual-caption">
                <p>Tempat terbaik untuk melihat<br>karya-karya hebat siswa</p>

                <div class="dots" aria-hidden="true">
                    <span class="active"></span>
                    <span></span>
                    <span></span>
                </div>
            </div>

        </section>

        <!-- PANEL KANAN -->
        <section class="auth-form-panel">

            <div class="auth-form-inner">

                <header class="auth-heading">
                    <h1>Buat akun Anda!</h1>
                    <p>Isi data di bawah ini untuk membuat akun Anda.</p>
                </header>

                <form method="POST" action="{{ route('siswa.register.proses') }}">
                    @csrf

                    <!-- NIS -->
                    <div class="auth-field">
                        <label for="nis">Nomor Induk Siswa (NIS)</label>

                        <div class="input-with-icon">
                            <svg class="input-icon"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="16" rx="2"/>
                                <path d="M7 8h10M7 12h10M7 16h5"/>
                            </svg>

                            <input
                                id="nis"
                                type="text"
                                name="nis"
                                value="{{ old('nis') }}"
                                placeholder="Masukkan NIS Anda"
                                autocomplete="off"
                                maxlength="20"
                                required
                            >
                        </div>

                        @error('nis')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- NAMA LENGKAP -->
                    <div class="auth-field">
                        <label for="nama_lengkap">Nama Lengkap</label>

                        <div class="input-with-icon">
                            <svg class="input-icon"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M4 21a8 8 0 0 1 16 0"/>
                            </svg>

                            <input
                                id="nama_lengkap"
                                type="text"
                                name="nama_lengkap"
                                value="{{ old('nama_lengkap') }}"
                                placeholder="Masukkan nama lengkap"
                                autocomplete="name"
                                maxlength="100"
                                required
                            >
                        </div>

                        @error('nama_lengkap')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- EMAIL -->
                    <div class="auth-field">
                        <label for="email">Email</label>

                        <div class="input-with-icon">
                            <svg class="input-icon"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="3" y="5" width="18" height="14" rx="2"/>
                                <path d="m3 7 9 6 9-6"/>
                            </svg>

                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Masukkan email Anda"
                                autocomplete="email"
                                maxlength="100"
                                required
                            >
                        </div>

                        @error('email')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- PASSWORD -->
                    <div class="auth-field">
                        <label for="password">Kata Sandi</label>

                        <div class="input-with-icon">
                            <svg class="input-icon"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 8v4l2.5 2.5"/>
                            </svg>

                            <input
                                id="password"
                                type="password"
                                name="password"
                                placeholder="Masukkan kata sandi"
                                autocomplete="new-password"
                                minlength="8"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                data-target="password"
                                aria-label="Tampilkan kata sandi">

                                <svg class="icon-eye"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>

                                <svg class="icon-eye-off"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8">
                                    <path d="M10.6 5.1A10.5 10.5 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-2.2 3.2M6.6 6.6C3.7 8.4 2 12 2 12s3.5 7 10 7a9.7 9.7 0 0 0 5.4-1.6"/>
                                    <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>
                                    <path d="m2 2 20 20"/>
                                </svg>
                            </button>
                        </div>

                        @error('password')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- KONFIRMASI PASSWORD -->
                    <div class="auth-field">
                        <label for="password_confirmation">
                            Konfirmasi Kata Sandi
                        </label>

                        <div class="input-with-icon">
                            <svg class="input-icon"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 8v4l2.5 2.5"/>
                            </svg>

                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                placeholder="Ulangi kata sandi"
                                autocomplete="new-password"
                                minlength="8"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                data-target="password_confirmation"
                                aria-label="Tampilkan kata sandi">

                                <svg class="icon-eye"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>

                                <svg class="icon-eye-off"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8">
                                    <path d="M10.6 5.1A10.5 10.5 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-2.2 3.2M6.6 6.6C3.7 8.4 2 12 2 12s3.5 7 10 7a9.7 9.7 0 0 0 5.4-1.6"/>
                                    <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>
                                    <path d="m2 2 20 20"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- PERSETUJUAN -->
                    <div class="form-options">
                        <label class="check">
                            <input
                                type="checkbox"
                                name="setuju"
                                value="1"
                                required
                                {{ old('setuju') ? 'checked' : '' }}
                            >

                            Saya menyetujui Syarat &amp; Ketentuan
                            dan Kebijakan Privasi
                        </label>
                    </div>

                    <!-- TOMBOL DAFTAR -->
                    <button type="submit" class="auth-button">
                        Daftar Sekarang
                    </button>

                </form>

                <div class="or-divider">Atau daftar dengan</div>

                <div class="social-login">
                    <button type="button" class="social-button" disabled>
                        Google
                    </button>

                    <button type="button" class="social-button" disabled>
                        Facebook
                    </button>
                </div>

                <div class="auth-switch">
                    Sudah punya akun?
                    <a href="{{ route('siswa.login') }}">Masuk</a>
                </div>

            </div>
        </section>

    </div>
</main>

<script>
    document.querySelectorAll('.toggle-password').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.target);
            var show = input.type === 'password';

            input.type = show ? 'text' : 'password';
            btn.classList.toggle('is-visible', show);
        });
    });
</script>

</body>
</html>
