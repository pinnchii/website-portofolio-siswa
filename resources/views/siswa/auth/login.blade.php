<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Siswa · {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <style>
        .auth{min-height:100vh;display:grid;place-items:center;padding:1.5rem;background:linear-gradient(160deg,var(--primary-soft),var(--bg) 60%)}
        .auth-card{width:min(430px,100%);box-shadow:var(--shadow);padding:2rem}
        .auth-card h1{font-size:1.6rem}
    </style>
</head>
<body>
<main class="auth">
    <div class="card auth-card">
        <a href="{{ url('/') }}" class="small">&larr; Kembali ke beranda</a>
        <h1 class="mt-2">Masuk sebagai siswa</h1>
        <p class="muted">Gunakan email sekolah untuk mengunggah dan mengelola karyamu.</p>
        @include('partials.flash')
        <form method="POST" action="{{ route('siswa.login.proses') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input class="input" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            </div>
            <div class="field">
                <label for="password">Kata sandi</label>
                <input class="input" id="password" type="password" name="password" required autocomplete="current-password">
            </div>
            <button class="btn btn-primary btn-block" type="submit">Masuk</button>
        </form>
    </div>
</main>
</body>
</html>
