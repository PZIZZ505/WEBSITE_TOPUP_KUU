@extends('admin.layouts.app')

@section('title', 'Kelola Transaksi')

@section('content')

<div class="max-w-7xl mx-auto py-10 px-4">

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-[#c084fc] mb-2">Admin - Kelola Transaksi</h1>
        <p class="text-gray-300">Kelola dan update status transaksi pelanggan</p>
    </div>

    @if(session('success'))
    <div class="bg-green-500/20 border border-green-500/50 text-green-300 px-4 py-3 rounded-lg mb-6">
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-[#1a0b2e]/60 backdrop-blur-md border border-purple-500/30 rounded-xl shadow-lg shadow-purple-500/20 overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-[#2d1b4e]/80">
                    <tr class="text-left text-[#c084fc]">
                        <th class="px-6 py-4 font-semibold">Order ID</th>
                        <th class="px-6 py-4 font-semibold">User</th>
                        <th class="px-6 py-4 font-semibold">Game</th>
                        <th class="px-6 py-4 font-semibold">Player ID</th>
                        <th class="px-6 py-4 font-semibold">Amount</th>
                        <th class="px-6 py-4 font-semibold">Metode</th>
                        <th class="px-6 py-4 font-semibold">Status</th>
                        <th class="px-6 py-4 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-white">
                    @forelse($transactions as $tx)
                    <tr class="border-t border-purple-500/20 hover:bg-purple-500/10 transition">
                        <td class="px-6 py-4">
                            <span class="font-mono text-sm text-[#f472b6]">{{ $tx->order_id }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm">
                                <div class="font-semibold">{{ $tx->user->name }}</div>
                                <div class="text-gray-400 text-xs">{{ $tx->user->email }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-semibold">{{ $tx->game->title }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-mono text-sm">{{ $tx->player_id }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-semibold text-[#c084fc]">IDR {{ number_format($tx->amount, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm">{{ strtoupper($tx->payment_method) }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                @if($tx->status == 'success') bg-green-500/20 text-green-300
                                @elseif($tx->status == 'pending') bg-yellow-500/20 text-yellow-300
                                @else bg-red-500/20 text-red-300 @endif">
                                {{ ucfirst($tx->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($tx->status == 'pending')
                            <form action="{{ route('admin.transactions.update', $tx) }}" method="POST" class="inline-block">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="success">
                                <button type="submit" class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-3 py-1 rounded-lg text-sm font-semibold transition shadow-lg shadow-green-500/30">
                                    ✓ Selesai
                                </button>
                            </form>
                            <form action="{{ route('admin.transactions.update', $tx) }}" method="POST" class="inline-block ml-2">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="failed">
                                <button type="submit" class="bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-3 py-1 rounded-lg text-sm font-semibold transition shadow-lg shadow-red-500/30">
                                    ✗ Gagal
                                </button>
                            </form>
                            @else
                            <span class="text-gray-500 text-sm">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-8 text-center text-gray-400">
                            Belum ada transaksi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-purple-500/20">
            {{ $transactions->links() }}
        </div>

    </div>

</div>

@endsection
