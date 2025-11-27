@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<div class="max-w-7xl mx-auto py-10 px-4">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-[#c084fc] mb-2">Dashboard Admin</h1>
        <p class="text-gray-300">Selamat datang di panel admin TopUp Kuu</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

        <!-- Total Transaksi -->
        <div class="bg-[#1a0b2e]/60 backdrop-blur-md border border-purple-500/30 rounded-xl p-6 shadow-lg shadow-purple-500/10">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-gray-400 text-sm">Total Transaksi</h3>
                <span class="text-2xl">📊</span>
            </div>
            <p class="text-3xl font-bold text-white">{{ $stats['total'] }}</p>
        </div>

        <!-- Pending -->
        <div class="bg-[#1a0b2e]/60 backdrop-blur-md border border-yellow-500/30 rounded-xl p-6 shadow-lg shadow-yellow-500/10">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-gray-400 text-sm">Pending</h3>
                <span class="text-2xl">⏳</span>
            </div>
            <p class="text-3xl font-bold text-yellow-300">{{ $stats['pending'] }}</p>
        </div>

        <!-- Success -->
        <div class="bg-[#1a0b2e]/60 backdrop-blur-md border border-green-500/30 rounded-xl p-6 shadow-lg shadow-green-500/10">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-gray-400 text-sm">Berhasil</h3>
                <span class="text-2xl">✅</span>
            </div>
            <p class="text-3xl font-bold text-green-300">{{ $stats['success'] }}</p>
        </div>

        <!-- Total Revenue -->
        <div class="bg-[#1a0b2e]/60 backdrop-blur-md border border-pink-500/30 rounded-xl p-6 shadow-lg shadow-pink-500/10">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-gray-400 text-sm">Total Revenue</h3>
                <span class="text-2xl">💰</span>
            </div>
            <p class="text-2xl font-bold text-[#f472b6]">IDR {{ number_format($stats['revenue'], 0, ',', '.') }}</p>
        </div>

    </div>

    <!-- Recent Transactions -->
    <div class="bg-[#1a0b2e]/60 backdrop-blur-md border border-purple-500/30 rounded-xl shadow-lg shadow-purple-500/20 p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-white">Transaksi Terbaru</h2>
            <a href="{{ route('admin.transactions') }}" class="text-[#c084fc] hover:underline text-sm">
                Lihat Semua →
            </a>
        </div>

        <div class="space-y-3">
            @foreach($recentTransactions as $tx)
            <div class="bg-[#0F0F23]/50 border border-purple-500/20 rounded-lg p-4 flex items-center justify-between">
                <div class="flex-1">
                    <p class="font-semibold text-white">{{ $tx->game->title }}</p>
                    <p class="text-sm text-gray-400">{{ $tx->user->name }} • {{ $tx->order_id }}</p>
                </div>
                <div class="text-right">
                    <p class="font-bold text-[#f472b6]">IDR {{ number_format($tx->amount, 0, ',', '.') }}</p>
                    <span class="text-xs px-2 py-1 rounded-full
                        @if($tx->status == 'success') bg-green-500/20 text-green-300
                        @elseif($tx->status == 'pending') bg-yellow-500/20 text-yellow-300
                        @else bg-red-500/20 text-red-300 @endif">
                        {{ ucfirst($tx->status) }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>

@endsection
