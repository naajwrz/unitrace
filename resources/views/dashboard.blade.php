<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#092219">
    <title>Dashboard - UniTrace</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="auth-page">
    <main class="auth-shell">
        <section class="dashboard-card" aria-labelledby="dashboard-title">
            <a class="brand" href="{{ route('dashboard') }}" aria-label="UniTrace">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none">
                        <path d="M8 5h16a3 3 0 0 1 3 3v16a3 3 0 0 1-3 3H8a3 3 0 0 1-3-3V8a3 3 0 0 1 3-3Z" fill="currentColor" opacity=".22"/>
                        <path d="M10 10h12v3H10zm0 6h7v3h-7zm9.5 0 3.5 3.5-3.5 3.5-3.5-3.5z" fill="currentColor"/>
                    </svg>
                </span>
                <span class="brand-name">UniTrace</span>
            </a>
            <p class="brand-caption">Sistem Pelacakan Layanan Administrasi Akademik</p>

            <div class="dashboard-message">
                <span class="success-mark" aria-hidden="true">✓</span>
                <h1 id="dashboard-title">Berhasil masuk</h1>
                <p>Selamat datang, <strong>{{ auth()->user()->name }}</strong>.</p>
                <p class="dashboard-email">{{ auth()->user()->email }}</p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="submit-button" type="submit">Keluar</button>
            </form>
        </section>
    </main>
</body>
</html>
