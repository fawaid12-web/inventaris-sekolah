<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiBarang RPL - Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; }

        body {
            background: linear-gradient(135deg, #0d1117 0%, #1a1a2e 50%, #0f3460 100%);
            min-height: 100vh;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 1rem;
        }

        .login-card {
            background: rgba(22, 27, 34, 0.95);
            border: 1px solid rgba(0, 255, 136, 0.2);
            backdrop-filter: blur(10px);
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 0 30px rgba(0,255,136,0.15);
        }

        .logo-wrap {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .logo-wrap img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            display: block;
            margin: 0 auto 0.75rem;
        }

        .brand-text {
            background: linear-gradient(90deg, #00ff88, #00b4d8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 1.5rem;
            font-weight: 700;
            display: block;
        }

        .school-name {
            color: #9ca3af;
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }

        .school-sub {
            color: #4b5563;
            font-size: 0.75rem;
            margin-top: 0.2rem;
        }

        .divider {
            border: none;
            border-top: 1px solid #30363d;
            margin: 1.25rem 0;
        }

        label {
            color: #8b949e;
            font-size: 13px;
            margin-bottom: 4px;
            display: block;
        }

        .input-field {
            background: #0d1117;
            border: 1px solid #30363d;
            color: #c9d1d9;
            width: 100%;
            padding: 10px 14px;
            border-radius: 8px;
            outline: none;
            transition: border-color 0.3s;
            font-size: 14px;
        }

        .input-field:focus {
            border-color: #00ff88;
            box-shadow: 0 0 0 3px rgba(0,255,136,0.1);
        }

        .input-field.pr-12 {
            padding-right: 3rem;
        }

        .relative { position: relative; }

        .toggle-pw {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #6b7280;
            font-size: 16px;
            padding: 4px;
            line-height: 1;
        }

        .toggle-pw:hover { color: #00ff88; }

        .mb-4 { margin-bottom: 1rem; }
        .mb-6 { margin-bottom: 1.5rem; }
        .mt-1 { margin-top: 0.25rem; }
        .mt-4 { margin-top: 1rem; }

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            color: #9ca3af;
            font-size: 0.875rem;
        }

        .forgot-link {
            font-size: 0.75rem;
            color: #00ff88;
            text-decoration: none;
        }

        .forgot-link:hover { text-decoration: underline; }

        .btn-login {
            background: linear-gradient(90deg, #00ff88, #00b4d8);
            color: #0d1117;
            font-weight: 700;
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: opacity 0.3s;
            font-size: 15px;
            letter-spacing: 0.05em;
        }

        .btn-login:hover { opacity: 0.9; }

        .register-text {
            text-align: center;
            color: #6b7280;
            font-size: 0.875rem;
            margin-top: 1rem;
        }

        .register-link {
            color: #00ff88;
            text-decoration: none;
        }

        .register-link:hover { text-decoration: underline; }

        .footer-text {
            text-align: center;
            color: #4b5563;
            font-size: 0.75rem;
            margin-top: 1rem;
        }

        .text-red { color: #f87171; font-size: 0.75rem; margin-top: 0.25rem; }

        /* ===== RESPONSIVE MOBILE ===== */
        @media (max-width: 480px) {
            body {
                align-items: flex-start;
                padding-top: 1rem;
            }

            .login-wrapper {
                padding: 0.75rem;
                max-width: 100%;
            }

            .login-card {
                padding: 1.5rem 1.25rem;
                border-radius: 0.75rem;
            }

            .logo-wrap img {
                width: 64px;
                height: 64px;
            }

            .brand-text {
                font-size: 1.25rem;
            }

            .school-name {
                font-size: 0.78rem;
            }

            .btn-login {
                padding: 11px;
                font-size: 14px;
            }

            .input-field {
                font-size: 16px; /* Mencegah zoom otomatis di iOS */
            }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <!-- Card -->
        <div class="login-card">

            <!-- Logo & Nama Sekolah -->
            <div class="logo-wrap">
                <img src="{{ asset('logo.png') }}" alt="Logo SMK Arrohmaniyah">
                <span class="brand-text">SiBarang RPL</span>
                <p class="school-name">SMK Arrohmaniyah Pamotan-Rembang</p>
                <p class="school-sub">Sistem Inventaris & Peminjaman Barang</p>
            </div>

            <hr class="divider">

            <!-- Form Login -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-4">
                    <label>📧 Alamat E-mail</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="input-field" required autofocus placeholder="email@sekolah.com">
                    @error('email')
                        <p class="text-red">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label>🔒 Kata Sandi</label>
                    <div class="relative">
                        <input type="password" name="password" id="password"
                            class="input-field pr-12" required placeholder="••••••••">
                        <button type="button" onclick="togglePassword()" class="toggle-pw">
                            <span id="eye-icon">👁️</span>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-red">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="remember-row">
                    <label class="remember-label">
                        <input type="checkbox" name="remember">
                        <span>Ingat saya</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">Lupa kata sandi?</a>
                    @endif
                </div>

                <!-- Tombol Login -->
                <button type="submit" class="btn-login">MASUK</button>

                <!-- Register Link -->
                <p class="register-text">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="register-link">Daftar di sini</a>
                </p>
            </form>

        </div>

        <!-- Footer -->
        <p class="footer-text">© 2026 SMK Arrohmaniyah · Jurusan RPL</p>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eye-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = '🙈';
            } else {
                input.type = 'password';
                icon.textContent = '👁️';
            }
        }
    </script>

</body>
</html>