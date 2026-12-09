<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f6f1">
    <title>Catatan Amplop — {{ config('app.name', 'Hari Bahagia') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <main class="public-page">
        <nav class="topbar">
            {{-- <a class="brand" href="{{ route('home') }}"><span class="brand-mark">H</span><span>hari<span class="brand-light">bahagia</span></span></a> --}}
            <a class="admin-link" href="{{ route('login') }}">Admin <span aria-hidden="true">↗</span></a>
        </nav>

        <section class="hero">
            {{-- <div class="hero-copy">
                <span class="eyebrow"><span class="eyebrow-dot"></span> HARI ISTIMEWA KITA</span>
                <h1>Setiap kebaikan,<br><em>tercatat dengan cinta.</em></h1>
                <p>Terima kasih sudah menjadi bagian dari hari bahagia kami. Silakan titipkan nama dan jumlah amplopmu di sini.</p>
                <div class="hero-note"><span class="note-icon">♡</span><span>Data amplop hanya dapat dilihat oleh keluarga.</span></div>
            </div> --}}

            <div class="form-card">
                <div class="card-heading">
                    <span class="card-icon" aria-hidden="true">✳</span>
                    <div><span class="card-kicker">BUKU TAMU DIGITAL</span><h2>Catat amplop Aji Carol</h2></div>
                </div>

                @if (session('success'))
                    <div class="alert-success" role="status"><span>✓</span> {{ session('success') }}</div>
                @endif

                <form action="{{ route('envelopes.store') }}" method="POST">
                    @csrf
                    <label for="guest_name">Nama tamu</label>
                    <input id="guest_name" name="guest_name" type="text" value="{{ old('guest_name') }}" placeholder="Nama lengkap" maxlength="120" autocomplete="name" required>
                    @error('guest_name')<p class="field-error">{{ $message }}</p>@enderror

                    <label for="amount">Jumlah uang</label>
                    <div class="amount-field"><span>Rp</span><input id="amount" name="amount" type="number" value="{{ old('amount') }}" placeholder="Contoh: 500000" min="1" max="1000000000" step="1" inputmode="numeric" required></div>
                    @error('amount')<p class="field-error">{{ $message }}</p>@enderror
                    <p class="field-hint">Masukkan jumlah dalam rupiah, tanpa titik atau koma.</p>

                    <button class="button button-primary submit-button" type="submit">Simpan catatan <span aria-hidden="true">→</span></button>
                </form>
                {{-- <p class="privacy-note"><span aria-hidden="true">♧</span> Catatanmu tersimpan secara pribadi dan aman.</p> --}}
            </div>
        </section>

        {{-- <footer class="public-footer"><span>Dengan cinta, terima kasih banyak.</span><span>♥ &nbsp; Hari yang tak terlupakan</span></footer> --}}
    </main>
</body>
</html>
