@extends('layouts.app')
@section('content')

<div class="max-w-3xl mx-auto py-16 px-4">
    <div class="bg-[#1a0b2e]/60 p-8 rounded-xl border border-purple-500/30 shadow-lg shadow-purple-500/10 text-center">
        <div class="inline-block mb-6 p-4 rounded-full bg-gradient-to-r from-green-400 to-green-600 text-white" style="box-shadow:0 0 30px rgba(16,185,129,0.12)">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <h1 class="text-3xl font-bold text-[#c084fc] mb-2">Pembayaran Berhasil</h1>
        <p class="text-gray-300 mb-6">Terima kasih! Pembayaran Anda telah diterima dan transaksi sudah diproses.</p>

        <div class="bg-[#0F0F23]/60 p-6 rounded-lg border border-purple-500/20 text-left mb-6">
            <h3 class="text-lg font-semibold text-white mb-3">Ringkasan Transaksi</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-gray-300">
                <div>
                    <div class="text-sm">Order ID</div>
                    <div class="font-mono text-white">{{ $tx->order_id }}</div>
                </div>
                <div>
                    <div class="text-sm">Tanggal</div>
                    <div class="text-white">{{ $tx->created_at->format('d M Y, H:i') }}</div>
                </div>
                <div>
                    <div class="text-sm">Game</div>
                    <div class="text-white">{{ $tx->game->title ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-sm">Total</div>
                    <div class="text-white font-bold">IDR {{ number_format($tx->amount,0,',','.') }}</div>
                </div>
                <div>
                    <div class="text-sm">Metode</div>
                    <div class="text-white">{{ strtoupper($tx->payment_method ?? $tx->metode ?? '-') }}</div>
                </div>
                <div>
                    <div class="text-sm">Status</div>
                    <div class="text-white">{{ ucfirst($tx->status) }}</div>
                </div>
            </div>
        </div>

        <div class="flex justify-center gap-4">
            <a href="{{ route('transactions.index') }}" class="px-6 py-3 bg-gradient-to-r from-[#a855f7] to-[#c084fc] text-white rounded-md font-semibold">Lihat Semua Transaksi</a>
            <a href="{{ route('home') }}" class="px-6 py-3 bg-[#0F0F23]/60 border border-purple-500/20 text-white rounded-md font-semibold">Kembali ke Beranda</a>
        </div>
    </div>
</div>

@endsection
