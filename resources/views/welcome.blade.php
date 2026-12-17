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
                    <div><span class="card-kicker">BUKU TAMU DIGITAL</span><h2>Catat amplop GUA And Bini</h2></div>
                </div>

                @if (session('success'))
                    <div class="alert-success" role="status"><span>✓</span> {{ session('success') }}</div>
                @endif

                <form action="{{ route('envelopes.store') }}" method="POST">
                    @csrf
                    <label for="guest_name">Nama tamu</label>
                    <input id="guest_name" name="guest_name" type="text" value="{{ old('guest_name') }}" placeholder="Nama lengkap" maxlength="120" autocomplete="name" required>
                    @error('guest_name')<p class="field-error">{{ $message }}</p>@enderror

                    <label for="guest_category">Kategori tamu</label>
                    <select id="guest_category" name="guest_category" class="category-select" required>
                        <option value="" disabled @selected(old('guest_category') === null)>Pilih kategori</option>
                        @foreach (\App\Models\Envelope::CATEGORIES as $value => $label)
                            <option value="{{ $value }}" @selected(old('guest_category') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('guest_category')<p class="field-error">{{ $message }}</p>@enderror

                    <fieldset class="gift-fieldset">
                        <legend>Jenis pemberian</legend>
                        <label class="gift-option">
                            <input type="radio" name="is_gift" value="0" @checked(! old('is_gift'))>
                            <span>Amplop / Uang</span>
                        </label>
                        <label class="gift-option">
                            <input type="radio" name="is_gift" value="1" @checked(old('is_gift') == 1)>
                            <span>Kado</span>
                        </label>
                    </fieldset>

                    <div id="amount-section">
                        <label for="amount">Jumlah uang</label>
                        <div class="amount-field"><span>Rp</span><input id="amount" name="amount" type="text" value="{{ old('amount') }}" placeholder="Contoh: 500.000" inputmode="numeric" pattern="[0-9.]*" autocomplete="off" aria-describedby="amount-hint"></div>
                        @error('amount')<p class="field-error">{{ $message }}</p>@enderror
                        <p id="amount-hint" class="field-hint">Titik pemisah ribuan akan ditambahkan otomatis.</p>
                    </div>

                    <button class="button button-primary submit-button" type="submit">Simpan catatan <span aria-hidden="true">→</span></button>
                </form>
                {{-- <p class="privacy-note"><span aria-hidden="true">♧</span> Catatanmu tersimpan secara pribadi dan aman.</p> --}}
            </div>
        </section>

        {{-- <footer class="public-footer"><span>Dengan cinta, terima kasih banyak.</span><span>♥ &nbsp; Hari yang tak terlupakan</span></footer> --}}
    </main>
    <script>
        const amountInput = document.getElementById('amount');
        const amountSection = document.getElementById('amount-section');
        const giftOptions = document.querySelectorAll('input[name="is_gift"]');

        amountInput?.addEventListener('input', () => {
            const cursorPosition = amountInput.selectionStart ?? amountInput.value.length;
            const digitsBeforeCursor = amountInput.value.slice(0, cursorPosition).replace(/\D/g, '').length;
            const digits = amountInput.value.replace(/\D/g, '');
            const formatted = digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

            amountInput.value = formatted;

            let nextCursorPosition = 0;
            let digitsSeen = 0;

            while (nextCursorPosition < formatted.length && digitsSeen < digitsBeforeCursor) {
                if (/\d/.test(formatted[nextCursorPosition])) {
                    digitsSeen++;
                }

                nextCursorPosition++;
            }

            amountInput.setSelectionRange(nextCursorPosition, nextCursorPosition);
        });

        amountInput?.dispatchEvent(new Event('input'));

        function toggleAmountField() {
            const isGift = document.querySelector('input[name="is_gift"]:checked')?.value === '1';
            amountSection.hidden = isGift;
            amountInput.required = !isGift;
            if (isGift) amountInput.value = '';
        }

        giftOptions.forEach((option) => option.addEventListener('change', toggleAmountField));
        toggleAmountField();
    </script>
</body>
</html>
