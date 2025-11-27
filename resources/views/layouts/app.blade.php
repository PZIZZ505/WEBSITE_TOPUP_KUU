<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TopUp')</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
        /* PURPLE GAMING THEME */
        .neon-title {
            color: #c084fc;
            text-shadow: 0 0 10px rgba(192,132,252,.6), 0 0 20px rgba(168,85,247,.4);
            font-weight: 800;
            letter-spacing: 2px;
            transition: .3s;
        }
        .neon-title:hover {
            text-shadow: 0 0 15px rgba(192,132,252,.8), 0 0 30px rgba(168,85,247,.5);
        }

        .nav-link { transition: .2s; }
        .nav-link:hover {
            color: #c084fc;
            text-shadow: 0 0 8px rgba(192,132,252,.5);
        }

        /* Mobile Menu Animation */
        #mobileMenu {
            display: none;
            opacity: 0;
            transform: translateY(-8px);
            transition: all .25s ease-in-out;
        }
        #mobileMenu.mobile-active {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-[#1a0b2e] via-[#2d1b4e] to-[#1a0b2e] text-white min-h-screen flex flex-col">

    {{-- NAVBAR --}}
    <nav class="bg-[#1a0b2e]/80 backdrop-blur-md border-b border-purple-500/20 px-6 py-4 shadow-xl flex items-center justify-between">

        <a href="{{ route('home') }}" class="text-2xl neon-title">
            TOPUP KUU
        </a>

        <!-- Desktop Navbar -->
        <div class="hidden md:flex gap-8 items-center text-lg px-6">
            <a href="{{ route('home') }}" class="nav-link">Home</a>
            <a href="{{ route('games.index') }}" class="nav-link">Games</a>

            @php
                use App\Models\Game;
                $ewallets = Game::where('category', 'ewallet')->get();
            @endphp

            {{-- Simple link that navigates to voucher/game listing (dropdown removed) --}}
            <a href="{{ route('ewallet.index') }}" class="nav-link px-3 py-1">Voucher Game dan Game</a>

            <a href="{{ route('mini.index') }}" class="nav-link">Mini Game</a>

            @auth
                <a href="{{ route('transactions.index') }}" class="nav-link">Transaksi</a>
                <span class="text-gray-300">Hi, {{ auth()->user()->name }}</span>

                <form action="{{ route('logout') }}" method="POST">@csrf
                    <button class="nav-link">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="nav-link">Login</a>
                <a href="{{ route('register') }}"
                    class="bg-gradient-to-r from-[#ec4899] to-[#f472b6] hover:from-[#f472b6] hover:to-[#ec4899] text-white px-4 py-2 rounded-lg font-semibold shadow-lg shadow-pink-500/50 transition">
                    Register
                </a>
            @endauth
        </div>

        <!-- Mobile Button -->
        <button onclick="toggleMenu()" class="md:hidden text-3xl text-white px-4 py-2 bg-transparent rounded">
            ☰
        </button>
    </nav>

    <!-- MOBILE MENU -->
    <div id="mobileMenu" class="md:hidden w-full bg-[#1a0b2e]/95 backdrop-blur-md border-b border-purple-500/20 p-6 text-lg space-y-4">
        <a href="{{ route('home') }}" class="block nav-link" onclick="closeMenu()">Home</a>
        <a href="{{ route('games.index') }}" class="block nav-link" onclick="closeMenu()">Games</a>
        <a href="{{ route('ewallet.index') }}" class="block nav-link" onclick="closeMenu()">Voucher Game dan Game</a>
        <a href="{{ route('mini.index') }}" class="block nav-link" onclick="closeMenu()">Mini Game</a>

        @auth
            <a href="{{ route('transactions.index') }}" class="block nav-link" onclick="closeMenu()">Transaksi</a>
            <span class="block text-gray-300">Hi, {{ auth()->user()->name }}</span>

            <form action="{{ route('logout') }}" method="POST">@csrf
                <button class="nav-link w-full text-left">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="block nav-link" onclick="closeMenu()">Login</a>

            <a href="{{ route('register') }}"
                class="bg-gradient-to-r from-[#ec4899] to-[#f472b6] hover:from-[#f472b6] hover:to-[#ec4899] text-white px-4 py-2 rounded-lg font-semibold shadow-lg shadow-pink-500/50 transition block"
                onclick="closeMenu()">
                Register
            </a>
        @endauth
    </div>

    {{-- CONTENT --}}
    <main class="flex-1 p-6">
        @yield('content')
    </main>

    {{-- FOOTER BARU (SAMA SEPERTI GAMBAR) --}}
    <footer class="w-full flex-shrink-0 mt-10">

        <div class="w-full bg-gradient-to-t from-[#0a0533] via-[#10144a] to-[#4b1b77] rounded-t-3xl pt-10 pb-6 px-6">

            <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10 text-sm text-gray-300">

                <!-- Kolom 1 -->
                <div>
                    <h2 class="text-xl font-bold text-white flex items-center gap-2">
                        <span class="neon-title">TOPUP KUU</span>
                    </h2>
                    <p class="mt-3 leading-relaxed text-gray-300 text-sm">
                        Top-Up Game Favorit Kamu Di TopUp Kuu Agar Main Game Semakin Seru.
                        Pengiriman Cepat Dan Berbagai Metode Pembayaran Yang Lengkap.
                    </p>
                </div>

                <!-- Kolom 2 -->
                <div>
                    <h3 class="text-white font-semibold mb-3">PETA SITUS</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="hover:text-[#c084fc]">Beranda</a></li>
                        <li><a href="{{ route('games.index') }}" class="hover:text-[#c084fc]">Semua Game</a></li>
                        <li><a href="{{ route('ewallet.index') }}" class="hover:text-[#c084fc]">Voucher Game</a></li>
                    </ul>
                </div>

                <!-- Kolom 3 -->
                <div>
                    <h3 class="text-white font-semibold mb-3">Ikuti Kami</h3>
                    <ul class="space-y-2 mb-5">
                        <li><a href="#" class="hover:text-[#c084fc]">Instagram</a></li>
                        <li><a href="#" class="hover:text-[#c084fc]">Facebook</a></li>
                        <li><a href="#" class="hover:text-[#c084fc]">TikTok</a></li>
                    </ul>

                    <h3 class="text-white font-semibold mb-3">Bantuan Pelanggan</h3>
                    <a href="#" class="hover:text-[#c084fc]">Customer Service</a>
                </div>

            </div>

            <div class="text-center text-xs text-gray-400 mt-10">
                © 2025 TOPUP KUU • All Rights Reserved
            </div>

        </div>

    </footer>

    <script>
        function toggleMenu() {
            document.getElementById("mobileMenu").classList.toggle("mobile-active");
        }
        function closeMenu() {
            document.getElementById("mobileMenu").classList.remove("mobile-active");
        }
    </script>

</body>
</html>
