<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#092219">
    <title>Masuk - UniTrace</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="auth-page">
    <main class="auth-shell">
        <svg class="auth-landscape" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <g fill="none" stroke="currentColor" stroke-width="1.2">
                <path d="M0 690 310 570l310 120v210H0zM115 900V730m95 170V700m100 200V660M40 744h535" />
                <path d="M390 690v-55h70v55m-53-37h36v37m-16-37v37M58 900v-70h62v70m-46-50h30m-30 20h30" />
                <path d="M920 720h390v180H920zM950 755h48v48h-48zm80 0h48v48h-48zm80 0h48v48h-48zm80 0h48v48h-48zM950 830h48v48h-48zm80 0h48v48h-48zm80 0h48v48h-48zm80 0h48v48h-48z" />
                <path d="m1050 570 95-42 95 42-95 43zM1082 585v49c38 26 88 26 126 0v-49m-63 28v44" />
                <path d="m165 115 102-18 25 155-101 18zM190 145l65-12m-61 36 66-12m-60 36 42-8m-38 50 30-5" />
                <path d="m1080 110 112 18-21 151-112-18zM1105 150l68 11m-73 16 68 11m-74 17 42 7m-46 18 42 7" />
                <circle cx="305" cy="420" r="37" />
                <path d="M305 397v24l17 11m695-32 15-15 15 15m-15-15v40m-23 390h36m-18-18v36" />
            </g>
            <g fill="none" stroke="currentColor" stroke-width="1">
                <path d="m192 217 18-3 3 19-18 3z" />
                <circle cx="1145" cy="240" r="18" />
                <path d="m1137 240 6 6 12-14" />
            </g>
        </svg>

        <section class="auth-content" aria-labelledby="login-title">
            <a class="brand" href="{{ route('login') }}" aria-label="UniTrace">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none">
                        <path d="M8 5h16a3 3 0 0 1 3 3v16a3 3 0 0 1-3 3H8a3 3 0 0 1-3-3V8a3 3 0 0 1 3-3Z" fill="currentColor" opacity=".22"/>
                        <path d="M10 10h12v3H10zm0 6h7v3h-7zm9.5 0 3.5 3.5-3.5 3.5-3.5-3.5z" fill="currentColor"/>
                    </svg>
                </span>
                <span class="brand-name">UniTrace</span>
            </a>
            <p class="brand-caption">Sistem Pelacakan Layanan Administrasi Akademik</p>

            <div class="login-card">
                <header class="card-heading">
                    <h1 id="login-title">Masuk ke akun Anda</h1>
                    <p>Gunakan email dan kata sandi akun akademik Anda.</p>
                </header>

                @if ($errors->any())
                    <div class="form-alert" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="login-form">
                    @csrf

                    <div class="form-field">
                        <label for="email">Email <span aria-hidden="true">*</span></label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            placeholder="nama@kampus.ac.id"
                            autocomplete="username"
                            inputmode="email"
                            required
                            autofocus
                            aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                            aria-describedby="{{ $errors->has('email') ? 'email-error' : '' }}"
                        >
                        @error('email')
                            <span class="field-error" id="email-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-field">
                        <label for="password">Kata sandi <span aria-hidden="true">*</span></label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            placeholder="Masukkan kata sandi"
                            autocomplete="current-password"
                            required
                            aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                            aria-describedby="{{ $errors->has('password') ? 'password-error' : '' }}"
                        >
                        @error('password')
                            <span class="field-error" id="password-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-options">
                        <label class="remember-option" for="remember">
                            <input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))>
                            <span>Ingat saya</span>
                        </label>
                        <span class="help-text">Lupa kata sandi? Hubungi administrator.</span>
                    </div>

                    <button class="submit-button" type="submit">Masuk</button>
                </form>

                <p class="account-note">Belum memiliki akun? Hubungi administrator kampus.</p>
            </div>

            <footer class="auth-footer">
                <span class="footer-dot" aria-hidden="true"></span>
                <span>UniTrace · Sistem Informasi Akademik</span>
            </footer>
        </section>
    </main>
</body>
</html>
