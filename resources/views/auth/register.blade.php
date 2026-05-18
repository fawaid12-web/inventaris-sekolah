<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiBarang RPL - Daftar</title>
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

        .register-wrapper {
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
            margin-bottom: 1.25rem;
        }

        .logo-wrap img {
            width: 72px;
            height: 72px;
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

        .btn-register {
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

        .btn-register:hover { opacity: 0.9; }

        .login-text {
            text-align: center;
            color: #6b7280;
            font-size: 0.875rem;
            margin-top: 1rem;
        }

        .login-link {
            color: #00ff88;
            text-decoration: none;
        }

        .login-link:hover { text-decoration: underline; }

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

            .register-wrapper {
                padding: 0.75rem;
                max-width: 100%;
            }

            .login-card {
                padding: 1.5rem 1.25rem;
                border-radius: 0.75rem;
            }

            .logo-wrap img {
                width: 60px;
                height: 60px;
            }

            .brand-text {
                font-size: 1.25rem;
            }

            .school-name {
                font-size: 0.78rem;
            }

            .btn-register {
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

    <div class="register-wrapper">
        <div class="login-card">

            <!-- Logo & Nama Sekolah -->
            <div class="logo-wrap">
                <img src="{{ asset('logo.png') }}" alt="Logo SMK Arrohmaniyah">
                <span class="brand-text">SiBarang RPL</span>
                <p class="school-name">SMK Arrohmaniyah Pamotan-Rembang</p>
                <p class="school-sub">Daftar Akun Baru</p>
            </div>

            <hr class="divider">

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Nama -->
                <div class="mb-4">
                    <label>👤 Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="input-field" required placeholder="Nama lengkap kamu">
                    @error('name')
                        <p class="text-red">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label>📧 Alamat E-mail</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="input-field" required placeholder="email@sekolah.com">
                    @error('email')
                        <p class="text-red">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label>🔒 Kata Sandi</label>
                    <div class="relative">
                        <input type="password" name="password" id="password"
                            class="input-field pr-12" required placeholder="Min. 8 karakter">
                        <button type="button" onclick="togglePassword('password', 'eye1')" class="toggle-pw">
                            <span id="eye1">👁️</span>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-red">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div class="mb-6">
                    <label>🔒 Konfirmasi Kata Sandi</label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="password2"
                            class="input-field pr-12" required placeholder="Ulangi kata sandi">
                        <button type="button" onclick="togglePassword('password2', 'eye2')" class="toggle-pw">
                            <span id="eye2">👁️</span>
                        </button>
                    </div>
                </div>

                <!-- Tombol Daftar -->
                <button type="submit" class="btn-register">DAFTAR SEKARANG</button>

                <p class="login-text">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="login-link">Masuk di sini</a>
                </p>
            </form>

        </div>

        <p class="footer-text">© 2026 SMK Arrohmaniyah · Jurusan RPL</p>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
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