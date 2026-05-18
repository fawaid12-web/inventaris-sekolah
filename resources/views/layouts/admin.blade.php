<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiBarang RPL - SMK Arrohmaniyah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .sidebar { background: linear-gradient(180deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); }
        .nav-link:hover { background: rgba(0, 255, 136, 0.1); border-left: 3px solid #00ff88; }
        .nav-link.active { background: rgba(0, 255, 136, 0.15); border-left: 3px solid #00ff88; }
        .brand-text { background: linear-gradient(90deg, #00ff88, #00b4d8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .card-stat { background: linear-gradient(135deg, #1a1a2e, #16213e); border: 1px solid rgba(0,255,136,0.2); }
        .card-stat:hover { border-color: rgba(0,255,136,0.6); transform: translateY(-2px); transition: all 0.3s; }
    </style>
</head>
<body class="bg-gray-900 font-sans">

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="sidebar w-64 text-white flex flex-col fixed h-full shadow-2xl">
            <!-- Brand -->
            <div class="p-5 border-b border-gray-700">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('logo.png') }}" alt="Logo" class="w-12 h-12 object-contain">
                    <div>
                        <p class="brand-text font-bold text-lg leading-tight">SiBarang RPL</p>
                        <p class="text-gray-400 text-xs">SMK Arrohmaniyah</p>
                    </div>
                </div>
            </div>

            <!-- Nav -->
            <nav class="flex-1 p-4 space-y-1">
                <p class="text-gray-500 text-xs uppercase tracking-wider mb-3 px-3">Menu Utama</p>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:text-white transition">
                    <span>🏠</span> Dashboard
                </a>
                <a href="{{ route('admin.kategori.index') }}" class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:text-white transition">
                    <span>🏷️</span> Kategori
                </a>
                <a href="{{ route('admin.barang.index') }}" class="nav-link {{ request()->routeIs('admin.barang.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:text-white transition">
                    <span>📦</span> Barang
                </a>
                <a href="{{ route('admin.peminjaman.index') }}" class="nav-link {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:text-white transition">
                    <span>📋</span> Peminjaman
                </a>
                <a href="{{ route('admin.user.index') }}" class="nav-link {{ request()->routeIs('admin.user.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:text-white transition">
                    <span>👥</span> User
                </a>
            </nav>

            <!-- User Info -->
            <div class="p-4 border-t border-gray-700">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center text-white text-sm font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-white text-sm font-medium">{{ auth()->user()->name }}</p>
                        <p class="text-green-400 text-xs">Administrator</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 rounded-lg text-gray-400 hover:text-red-400 hover:bg-red-900/20 transition text-sm">
                        🚪 Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-64 min-h-screen bg-gray-900">
            <!-- Top Bar -->
            <div class="bg-gray-800 border-b border-gray-700 px-8 py-4 flex justify-between items-center">
                <div>
                    <p class="text-white font-medium">Panel Admin</p>
                    <p class="text-gray-400 text-xs">Sistem Inventaris & Peminjaman Barang</p>
                </div>
                <div class="text-gray-400 text-sm">
                    📅 {{ now()->format('d F Y') }}
                </div>
            </div>

            <div class="p-8">
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-900/50 border border-green-500 text-green-300 rounded-lg">
                        ✅ {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 p-4 bg-red-900/50 border border-red-500 text-red-300 rounded-lg">
                        ❌ {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

</body>
</html>