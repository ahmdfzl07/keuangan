<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f6f1">
    <title>Login Admin — Catatan Amplop</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <main class="login-page">
        <a class="brand login-brand" href="{{ route('home') }}"><span class="brand-mark">H</span><span>hari<span class="brand-light">bahagia</span></span></a>
        <section class="login-card">
            <span class="card-icon" aria-hidden="true">✳</span>
            <span class="card-kicker">AREA KELUARGA</span>
            <h1>Selamat datang</h1>
            <p class="login-description">Masuk untuk melihat rekap amplop dan catatan tamu.</p>
            @if ($errors->any())
                <div class="alert-error" role="alert">Email atau kata sandi tidak sesuai. Silakan coba lagi.</div>
            @endif
            <form action="{{ route('login.store') }}" method="POST">
                @csrf
                <label for="email">Email admin</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="username" required autofocus>
                <label for="password">Kata sandi</label>
                <input id="password" name="password" type="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                <button class="button button-primary submit-button" type="submit">Masuk ke dashboard <span aria-hidden="true">→</span></button>
            </form>
            <a class="back-link" href="{{ route('home') }}">← Kembali ke halaman catat amplop</a>
        </section>
        <p class="login-footnote">Halaman pribadi untuk keluarga dan admin.</p>
    </main>
</body>
</html>
