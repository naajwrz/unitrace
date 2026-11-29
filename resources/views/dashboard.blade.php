<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#092219">
    <title>Dashboard - UniTrace</title>
    <link rel="icon" type="image/png" href="{{ asset('images/unitrace-logo.png') }}">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="auth-page">
    <main class="auth-shell">
        <section class="dashboard-card" aria-labelledby="dashboard-title">
            <a class="brand" href="{{ route('dashboard') }}">
                <img class="brand-logo" src="{{ asset('images/unitrace-logo.png') }}" alt="UniTrace">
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
