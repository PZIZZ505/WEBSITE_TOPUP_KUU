<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - TopUp Kuu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-[#1a0b2e] via-[#2d1b4e] to-[#1a0b2e] min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md px-4">
        <div class="bg-[#1a0b2e]/80 backdrop-blur-md border border-purple-500/30 rounded-2xl shadow-2xl shadow-purple-500/20 p-8">

            <!-- Logo/Title -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-[#c084fc] mb-2" style="text-shadow: 0 0 20px rgba(192, 132, 252, 0.6);">
                    ADMIN PANEL
                </h1>
                <p class="text-gray-400">TopUp Kuu Admin Dashboard</p>
            </div>

            <!-- Error Messages -->
            @if($errors->any())
            <div class="bg-red-500/20 border border-red-500/50 text-red-300 px-4 py-3 rounded-lg mb-6">
                <ul class="text-sm">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Login Form -->
            <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-6">
                @csrf

                <!-- Email -->
                <div>
                    <label class="block text-white font-semibold mb-2">Email Admin</label>
                    <input type="email" name="email" required
                        class="w-full px-4 py-3 bg-[#0F0F23]/80 border border-purple-500/30 rounded-lg text-white focus:border-[#a855f7] focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition"
                        placeholder="admin@topupkuu.com"
                        value="{{ old('email') }}">
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-white font-semibold mb-2">Password</label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-3 bg-[#0F0F23]/80 border border-purple-500/30 rounded-lg text-white focus:border-[#a855f7] focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition"
                        placeholder="••••••••">
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="w-full bg-gradient-to-r from-[#a855f7] to-[#c084fc] hover:from-[#c084fc] hover:to-[#a855f7] text-white font-bold py-3 rounded-lg shadow-lg shadow-purple-500/50 hover:shadow-purple-500/70 transition">
                    🔐 Login sebagai Admin
                </button>
            </form>

            <!-- Back to Customer -->
            <div class="mt-6 text-center">
                <a href="{{ route('home') }}" class="text-gray-400 hover:text-[#c084fc] text-sm transition">
                    ← Kembali ke Halaman Utama
                </a>
            </div>

        </div>

        <!-- Info -->
        <p class="text-center text-gray-500 text-xs mt-6">
            Halaman ini khusus untuk administrator. Tidak memiliki akses? <a href="{{ route('home') }}" class="text-[#c084fc] hover:underline">Kembali ke Home</a>
        </p>
    </div>

</body>
</html>
