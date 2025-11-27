@extends('layouts.app')
@section('content')

<div class="max-w-4xl mx-auto py-10 px-4">

    <div class="mb-6">
        <h2 class="text-3xl font-bold text-[#c084fc] mb-2">Riwayat Transaksi</h2>
        <p class="text-gray-300">Lihat semua transaksi top up Anda</p>
    </div>

    <div class="space-y-4">
    @forelse($txs as $tx)
        @php
            $img = $tx->game->image ?? '';
            if ($img && file_exists(public_path($img))) {
                $imgUrl = asset($img);
            } elseif ($img && file_exists(public_path('uploads/games/'.basename($img)))) {
                $imgUrl = asset('uploads/games/'.basename($img));
            } else {
                $imgUrl = asset('uploads/games/placeholder.svg');
            }
        @endphp

        <div class="block bg-[#1a0b2e]/60 backdrop-blur-md border border-purple-500/30 rounded-xl p-5 shadow-lg shadow-purple-500/10 hover:shadow-purple-500/20 transition">
            <div class="flex items-start gap-4">
                <img src="{{ $imgUrl }}" alt="{{ $tx->game->title ?? '-' }}" class="w-20 h-20 rounded-lg object-cover border border-purple-500/20">
                <div class="flex-1">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <h3 class="font-bold text-lg text-white mb-1">{{ $tx->game->title ?? '-' }}</h3>
                            <p class="font-mono text-sm text-gray-400">{{ $tx->order_id }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            @if($tx->status=='success') bg-green-500/20 text-green-300
                            @elseif($tx->status=='pending') bg-yellow-500/20 text-yellow-300
                            @else bg-red-500/20 text-red-300 @endif">
                            {{ ucfirst($tx->status) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm text-gray-300">
                        <div>
                            <div><strong>Player ID:</strong> {{ $tx->player_id }}</div>
                            @if(!empty($tx->meta['server_id']))
                                <div><strong>Server ID:</strong> {{ $tx->meta['server_id'] }}</div>
                            @endif
                            <div><strong>Metode:</strong> {{ $tx->payment_method ?? $tx->metode ?? '-' }}</div>
                        </div>
                        <div class="text-right">
                            <div class="text-2xl font-bold text-[#f472b6]">IDR {{ number_format($tx->amount,0,",",'.') }}</div>
                            <div class="text-xs text-gray-400">{{ $tx->created_at->format('d M Y, H:i') }}</div>
                        </div>
                    </div>
                </div>

                <div class="ml-4 flex items-center">
                    <a href="{{ route('transactions.show', $tx->id) }}" class="px-4 py-2 bg-gradient-to-r from-[#a855f7] to-[#c084fc] text-white rounded-md shadow hover:shadow-lg text-sm font-semibold">Lihat</a>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-[#1a0b2e]/60 backdrop-blur-md border border-purple-500/30 rounded-xl p-10 text-center">
            <p class="text-gray-400 mb-4">Belum ada transaksi</p>
            <a href="{{ route('games.index') }}" class="inline-block bg-gradient-to-r from-[#a855f7] to-[#c084fc] text-white px-6 py-2 rounded-lg font-semibold shadow-lg shadow-purple-500/50 hover:shadow-purple-500/70 transition">
                Mulai Top Up
            </a>
        </div>
    @endforelse
    </div>

    <div class="mt-6">
        {{ $txs->links() }}
    </div>
</div>

@endsection
