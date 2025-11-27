@extends('layouts.app')
@section('title', 'Jual Item')
@section('content')

<div class="py-10 max-w-5xl mx-auto">
    <h1 class="text-4xl font-bold neon-title text-center mb-6">Jual Item Game</h1>
    <p class="text-center text-gray-300 mb-8">Jual item game kamu dengan mudah — buat listing singkat dan tunggu pembeli.</p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Example sell card: user can be redirected to a listing form (not implemented) --}}
        <div class="bg-[#1a0b2e]/60 p-4 rounded-lg border border-purple-500/20 hover:shadow-lg hover:shadow-purple-500/30 transition">
            <div class="flex flex-col items-center">
                <div class="w-32 h-32 bg-gradient-to-br from-[#2d1b4e] to-[#1a0b2e] rounded-md mb-3 flex items-center justify-center text-2xl">🎮</div>
                <div class="text-lg font-semibold">Jual Item</div>
                <div class="text-sm text-gray-300">Buat listing untuk menjual item (contoh: skin, akun, atau barang dalam game).</div>
                <a href="#" class="mt-3 px-4 py-2 bg-gradient-to-r from-[#a855f7] to-[#c084fc] text-white rounded">Buat Listing</a>
            </div>
        </div>

        <div class="bg-[#1a0b2e]/60 p-4 rounded-lg border border-purple-500/20 hover:shadow-lg hover:shadow-purple-500/30 transition">
            <div class="flex flex-col items-center">
                <div class="w-32 h-32 bg-gradient-to-br from-[#2d1b4e] to-[#1a0b2e] rounded-md mb-3 flex items-center justify-center text-2xl">🛒</div>
                <div class="text-lg font-semibold">Pasang Harga</div>
                <div class="text-sm text-gray-300">Tentukan harga dan deskripsi singkat untuk item yang ingin dijual.</div>
                <a href="#" class="mt-3 px-4 py-2 bg-gradient-to-r from-[#ec4899] to-[#f472b6] text-white rounded">Pasang Sekarang</a>
            </div>
        </div>

        <div class="bg-[#1a0b2e]/60 p-4 rounded-lg border border-purple-500/20 hover:shadow-lg hover:shadow-purple-500/30 transition">
            <div class="flex flex-col items-center">
                <div class="w-32 h-32 bg-gradient-to-br from-[#2d1b4e] to-[#1a0b2e] rounded-md mb-3 flex items-center justify-center text-2xl">📦</div>
                <div class="text-lg font-semibold">Kelola Listing</div>
                <div class="text-sm text-gray-300">Kelola listing yang sudah dibuat, edit, atau hapus ketika terjual.</div>
                <a href="#" class="mt-3 px-4 py-2 bg-gradient-to-r from-[#f59e0b] to-[#fbbf24] text-white rounded">Kelola</a>
            </div>
        </div>
    </div>

</div>

@endsection
