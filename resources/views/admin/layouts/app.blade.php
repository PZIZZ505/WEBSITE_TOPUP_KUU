<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - TopUp Kuu</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .nav-link { transition: .2s; }
        .nav-link:hover {
            color: #c084fc;
            text-shadow: 0 0 8px rgba(192, 132, 252, 0.5);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-[#1a0b2e] via-[#2d1b4e] to-[#1a0b2e] text-white min-h-screen">

    {{-- ADMIN NAVBAR --}}
    <nav class="bg-[#1a0b2e]/80 backdrop-blur-md border-b border-purple-500/20 px-6 py-4 shadow-xl">
        <div class="max-w-7xl mx-auto flex items-center justify-between">

            <div class="flex items-center gap-8">
                <a href="{{ route('admin.dashboard') }}" class="text-2xl font-bold text-[#c084fc]" style="text-shadow: 0 0 20px rgba(192, 132, 252, 0.6);">
                    🛡️ ADMIN PANEL
                </a>

                <div class="hidden md:flex gap-6 text-lg">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard</a>
                    <a href="{{ route('admin.transactions') }}" class="nav-link">Transaksi</a>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <span class="text-gray-300 text-sm">Admin: {{ auth()->user()->name }}</span>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button class="bg-red-500/20 hover:bg-red-500/40 text-red-300 px-4 py-2 rounded-lg transition border border-red-500/30">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    {{-- CONTENT --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="mt-10 bg-[#1a0b2e]/80 backdrop-blur-md border-t border-purple-500/20 px-6 py-6">
        <div class="max-w-7xl mx-auto text-center text-gray-400 text-sm">
            © {{ date('Y') }} TopUp Kuu - Admin Panel. All Rights Reserved.
        </div>
    </footer>

</body>
</html>
