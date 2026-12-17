<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f6f1">
    <title>Dashboard — Catatan Amplop Salll</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <main class="dashboard-page">
        <nav class="topbar dashboard-topbar">
            <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark">H</span><span>hari<span class="brand-light">bahagia</span></span></a>
            <div class="nav-actions"><span class="admin-greeting">Halo, {{ auth()->user()->name }}</span><form action="{{ route('logout') }}" method="POST">@csrf<button class="admin-link logout-button" type="submit">Keluar <span aria-hidden="true">↗</span></button></form></div>
        </nav>

        <section class="dashboard-content">
            <div class="dashboard-heading">
                <div><span class="eyebrow"><span class="eyebrow-dot"></span> DASHBOARD ADMIN</span><h1>Rekap amplop</h1><p>Semua catatan kebaikan terkumpul di satu tempat.</p></div>
                <div class="dashboard-actions">
                    <a class="button button-secondary" href="{{ route('envelopes.export', $filters) }}">↓ Export Excel</a>
                    <a class="button button-secondary" href="{{ route('home') }}">＋ Catat amplop</a>
                </div>
            </div>

            <div class="stats-grid">
                <article class="stat-card total-card"><span class="stat-label">TOTAL AMPLOP</span><span class="stat-value">Rp {{ number_format($total, 0, ',', '.') }}</span><span class="stat-caption">Jumlah keseluruhan amplop tercatat</span><span class="stat-decoration" aria-hidden="true">✳</span></article>
                <article class="stat-card"><span class="stat-label">JUMLAH TAMU</span><span class="stat-value">{{ number_format($guestCount, 0, ',', '.') }} <small>tamu</small></span><span class="stat-caption">Catatan amplop yang diterima</span><span class="stat-decoration stat-decoration-soft" aria-hidden="true">♡</span></article>
            </div>

            <section class="records-card">
                <div class="records-heading"><div><h2>Catatan tamu</h2><p>Entri terbaru ditampilkan lebih dahulu.</p></div><span class="record-count">{{ number_format($guestCount, 0, ',', '.') }} catatan</span></div>
                <form class="dashboard-filters" action="{{ route('dashboard') }}" method="GET">
                    <div class="filter-field filter-search">
                        <label for="search">Nama tamu</label>
                        <input id="search" name="search" type="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari nama tamu">
                    </div>
                    <div class="filter-field">
                        <label for="category">Kategori</label>
                        <select id="category" name="category">
                            <option value="">Semua kategori</option>
                            @foreach (\App\Models\Envelope::CATEGORIES as $value => $label)
                                <option value="{{ $value }}" @selected(($filters['category'] ?? '') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="filter-field">
                        <label for="from">Dari tanggal</label>
                        <input id="from" name="from" type="date" value="{{ $filters['from'] ?? '' }}">
                    </div>
                    <div class="filter-field">
                        <label for="to">Sampai tanggal</label>
                        <input id="to" name="to" type="date" value="{{ $filters['to'] ?? '' }}">
                    </div>
                    <div class="filter-actions">
                        <button class="button button-secondary" type="submit">Terapkan</button>
                        <a class="filter-reset" href="{{ route('dashboard') }}">Reset</a>
                    </div>
                </form>
                @if ($envelopes->isEmpty())
                    <div class="empty-state"><span aria-hidden="true">♡</span><h3>{{ $guestCount === 0 && count($filters) > 0 ? 'Tidak ada catatan yang cocok' : 'Belum ada catatan' }}</h3><p>{{ $guestCount === 0 && count($filters) > 0 ? 'Coba ubah atau reset filter yang dipilih.' : 'Catatan amplop yang dikirim tamu akan muncul di sini.' }}</p>@if ($guestCount === 0 && count($filters) === 0)<a href="{{ route('home') }}">Buka formulir input →</a>@endif</div>
                @else
                    <div class="table-wrap">
                        <table>
                            <thead><tr><th>NO.</th><th>NAMA TAMU</th><th>KATEGORI</th><th>JUMLAH</th><th>WAKTU DICATAT</th></tr></thead>
                            <tbody>
                                @foreach ($envelopes as $index => $envelope)
                                    <tr><td class="row-number">{{ str_pad((string) ($envelopes->firstItem() + $index), 2, '0', STR_PAD_LEFT) }}</td><td class="guest-cell"><span class="guest-avatar">{{ mb_strtoupper(mb_substr($envelope->guest_name, 0, 1)) }}</span>{{ $envelope->guest_name }}</td><td>{{ \App\Models\Envelope::CATEGORIES[$envelope->guest_category] ?? 'Belum dikategorikan' }}</td><td class="amount-cell">{{ $envelope->is_gift ? 'Kado' : 'Rp '.number_format($envelope->amount, 0, ',', '.') }}</td><td class="date-cell">{{ $envelope->created_at->format('d M Y, H:i') }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if ($envelopes->hasPages())
                        <div class="pagination">{{ $envelopes->links() }}</div>
                    @endif
                @endif
            </section>
            <p class="dashboard-footnote">Data ini hanya dapat dilihat setelah admin masuk.</p>
        </section>
    </main>
</body>
</html>
