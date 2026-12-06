<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Projects Studio</title>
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

        <section class="auth-visual">
            <a href="{{ url('/') }}" class="brand">
                <img src="{{ asset('img/logo.png') }}" alt="Logo Projects Studio">
                <span>Projects Studio</span>
            </a>
            <div class="visual-main">
                <h2>Selamat datang kembali!</h2>
                <p>Masuk ke akun Anda untuk melanjutkan ke Projects Studio.</p>
            </div>
            <img src="{{ asset('img/gambar_loginregister.png') }}" alt="Ilustrasi Projects Studio" class="auth-illustration">
            <div class="visual-caption">
                <p>Tempat terbaik untuk melihat<br>karya-karya hebat siswa</p>
                <div class="dots" aria-hidden="true"><span class="active"></span><span></span><span></span></div>
            </div>
        </section>

        <section class="auth-form-panel">
            <div class="auth-form-inner">
                <header class="auth-heading">
                    <h1>Login ke Akun Anda</h1>
                    <p>Masukkan email dan password untuk melanjutkan.</p>
                </header>

                <div class="login-tabs">
                    <button type="button" class="login-tab active">Email</button>
                    <button type="button" class="login-tab" disabled title="Login saat ini menggunakan email">Nama Lengkap</button>
                </div>

                <form method="POST" action="{{ route('siswa.login.proses') }}">
                    @csrf
                    <div class="auth-field">
                        <label for="email">Email</label>
                        <div class="input-with-icon">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email Anda" autocomplete="username" required autofocus>
                        </div>
                    </div>

                    <div class="auth-field">
                        <label for="password">Kata Sandi</label>
                        <div class="input-with-icon">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l2.5 2.5"/></svg>
                            <input id="password" type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                            <button type="button" class="toggle-password" data-target="password" aria-label="Tampilkan kata sandi">
                                <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10.6 5.1A10.5 10.5 0 0 1 12 5c6.5 0 10 7 10 7a17 17 0 0 1-2.2 3.2M6.6 6.6C3.7 8.4 2 12 2 12s3.5 7 10 7a9.7 9.7 0 0 0 5.4-1.6"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/><path d="m2 2 20 20"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="check">
                            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                            Ingat Saya
                        </label>
                        <a href="#" class="forgot-link" onclick="return false;">Lupa kata sandi?</a>
                    </div>

                    <button type="submit" class="auth-button">Masuk</button>
                </form>

                <div class="or-divider">Atau masuk dengan</div>

                <div class="social-login">
                    <button type="button" class="social-button" disabled>
                        <svg viewBox="0 0 48 48"><path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.4-.4-3.5z"/><path fill="#FF3D00" d="m6.3 14.7 6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3a12 12 0 0 1-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.4-.4-3.5z"/></svg>
                        Google
                    </button>
                    <button type="button" class="social-button" disabled>
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="11" fill="#1877F2"/><path fill="#fff" d="M13.4 19v-6h2l.3-2.4h-2.3V9.1c0-.7.2-1.2 1.2-1.2h1.2V5.8c-.2 0-1-.1-1.8-.1-1.8 0-3 1.1-3 3.1v1.8H9v2.4h2v6h2.4z"/></svg>
                        Facebook
                    </button>
                </div>

                <div class="auth-switch">
                    Belum punya akun? <a href="{{ route('siswa.register') }}">Daftar</a>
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
