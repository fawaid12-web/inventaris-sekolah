<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiBarang RPL - SMK Arrohmaniyah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; }

        body {
            background: linear-gradient(135deg, #0d1117 0%, #1a1a2e 50%, #0f3460 100%);
            min-height: 100vh;
            margin: 0;
            font-family: sans-serif;
        }

        /* ── NAVBAR ── */
        .navbar {
            background: linear-gradient(90deg, #1a1a2e 0%, #0f3460 100%);
            padding: 12px 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.4);
        }

        .navbar-inner {
            max-width: 1152px;
            margin: 0 auto;
        }

        .navbar-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-wrap img {
            width: 36px;
            height: 36px;
            object-fit: contain;
        }

        .brand-text {
            background: linear-gradient(90deg, #00ff88, #00b4d8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
            font-size: 1rem;
            line-height: 1.2;
        }

        .brand-sub {
            color: #6b7280;
            font-size: 0.7rem;
        }

        /* Hamburger */
        .hamburger {
            background: none;
            border: none;
            color: #9ca3af;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 4px 8px;
            display: none;
        }

        .hamburger:hover { color: #00ff88; }

        /* Desktop nav */
        .nav-desktop {
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }

        .nav-desktop a {
            color: #9ca3af;
            text-decoration: none;
            font-size: 0.875rem;
            transition: color 0.2s;
        }

        .nav-desktop a:hover { color: #00ff88; }

        .nav-user {
            display: flex;
            align-items: center;
            gap: 8px;
            border-left: 1px solid #374151;
            padding-left: 1rem;
        }

        .avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #00ff88;
            color: #0d1117;
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nav-username {
            color: #9ca3af;
            font-size: 0.875rem;
        }

        .btn-logout {
            background: none;
            border: none;
            color: #6b7280;
            font-size: 0.875rem;
            cursor: pointer;
            transition: color 0.2s;
        }

        .btn-logout:hover { color: #f87171; }

        /* Mobile menu */
        .nav-mobile {
            display: none;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #374151;
        }

        .nav-mobile a {
            display: block;
            padding: 10px 12px;
            color: #9ca3af;
            text-decoration: none;
            font-size: 0.875rem;
            border-radius: 8px;
            transition: background 0.2s, color 0.2s;
        }

        .nav-mobile a:hover {
            background: #1f2937;
            color: #00ff88;
        }

        .nav-mobile-user {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 12px;
        }

        .nav-mobile-user span {
            color: #9ca3af;
            font-size: 0.875rem;
        }

        .btn-logout-mobile {
            background: none;
            border: none;
            color: #f87171;
            font-size: 0.875rem;
            cursor: pointer;
        }

        /* ── CONTENT ── */
        .content-area {
            max-width: 1152px;
            margin: 0 auto;
            padding: 1.5rem 1rem;
        }

        .alert-success {
            margin-bottom: 1rem;
            padding: 12px 16px;
            background: rgba(20, 83, 45, 0.5);
            border: 1px solid #16a34a;
            color: #4ade80;
            border-radius: 8px;
            font-size: 0.875rem;
        }

        .alert-error {
            margin-bottom: 1rem;
            padding: 12px 16px;
            background: rgba(69, 10, 10, 0.5);
            border: 1px solid #dc2626;
            color: #f87171;
            border-radius: 8px;
            font-size: 0.875rem;
        }

        /* ── RESPONSIVE ── */
        @media (max-width: 768px) {
            .hamburger { display: block; }
            .nav-desktop { display: none; }
            .nav-mobile.open { display: block; }

            .content-area {
                padding: 1rem 0.75rem;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="navbar-inner">
            <!-- Top bar -->
            <div class="navbar-top">
                <div class="brand-wrap">
                    <img src="{{ asset('logo.png') }}" alt="Logo">
                    <div>
                        <p class="brand-text">SiBarang RPL</p>
                        <p class="brand-sub">SMK Arrohmaniyah Pamotan-Rembang</p>
                    </div>
                </div>

                <!-- Hamburger (mobile) -->
                <button class="hamburger" onclick="toggleMenu()" id="hamburger-btn">☰</button>

                <!-- Menu desktop -->
                <div class="nav-desktop">
                    <a href="{{ route('dashboard') }}">🏠 Dashboard</a>
                    <a href="{{ route('user.katalog') }}">📦 Katalog</a>
                    <a href="{{ route('peminjaman.index') }}">📋 Peminjaman</a>
                    <div class="nav-user">
                        <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                        <span class="nav-username">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-logout">Logout</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Menu mobile -->
            <div class="nav-mobile" id="mobile-menu">
                <a href="{{ route('dashboard') }}">🏠 Dashboard</a>
                <a href="{{ route('user.katalog') }}">📦 Katalog Barang</a>
                <a href="{{ route('peminjaman.index') }}">📋 Peminjaman Saya</a>
                <div class="nav-mobile-user">
                    <span>{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-logout-mobile">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="content-area">
        @if(session('success'))
            <div class="alert-success">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert-error">❌ {{ session('error') }}</div>
        @endif

        @yield('content')
    </div>

    <script>
        function toggleMenu() {
            const menu = document.getElementById('mobile-menu');
            const btn = document.getElementById('hamburger-btn');
            menu.classList.toggle('open');
            btn.textContent = menu.classList.contains('open') ? '✕' : '☰';
        }
    </script>

</body>
</html>