@extends('layouts.app')
@section('content')

<style>
    .wrap{
        min-height:100vh; display:flex; justify-content:center; align-items:center;
        padding:30px 16px;
    }
    .checkout-card{
        width:430px;
        padding:25px;
        border-radius:16px;
        background: rgba(26, 11, 46, 0.6);
        backdrop-filter: blur(10px);
        border:1px solid rgba(168, 85, 247, 0.3);
        box-shadow:0 0 30px rgba(168, 85, 247, 0.3);
        position:relative;
        color:#ffffff;
    }
    .logo-game{
        width:95px; height:95px; border-radius:14px; object-fit:cover;
        margin:auto; display:block;
    }
    .game-title{
        text-align:center; font-weight:700; font-size:20px; margin-top:12px;
        color:#c084fc;
    }
    .back{
        position:absolute; top:14px; left:14px; width:36px; height:36px;
        display:flex; align-items:center; justify-content:center;
        border-radius:8px; background:rgba(168, 85, 247, 0.2);
        cursor:pointer; color:#c084fc;
        transition:.2s;
        border: 1px solid rgba(168, 85, 247, 0.3);
    }
    .back:hover{background:rgba(168, 85, 247, 0.4);}
    .total{text-align:center; margin:22px 0;}
    .total .label{color:#9ca3af; font-size:13px;}
    .total .amount{color:#f472b6; font-size:32px; font-weight:800; text-shadow: 0 0 20px rgba(244, 114, 182, 0.5);}
    .details{
        display:flex;
        justify-content:space-between;
        padding:16px 0;
        border-top:1px solid rgba(168, 85, 247, 0.2);
        color:#ffffff;
    }
    .price-badge{
        padding:8px 14px;
        background:rgba(168, 85, 247, 0.2);
        border: 1px solid rgba(168, 85, 247, 0.3);
        border-radius:8px;
        font-weight:700;
        font-size:13px;
        color:#c084fc;
    }
    .btn-confirm{
        width:100%; padding:14px;
        background: linear-gradient(to right, #ec4899, #f472b6);
        border:none;
        border-radius:10px;
        color:#fff;
        font-weight:700;
        font-size:15px;
        cursor:pointer;
        transition:0.2s;
        box-shadow: 0 0 20px rgba(236, 72, 153, 0.5);
    }
    .btn-confirm:hover{
        background: linear-gradient(to right, #f472b6, #ec4899);
        box-shadow: 0 0 30px rgba(236, 72, 153, 0.7);
    }
</style>

<div class="wrap">
    <div class="checkout-card">

        <!-- Back Button -->
        <button class="back" onclick="history.back()">
            <svg width="18" height="18" viewBox="0 0 24 24" stroke="currentColor" fill="none">
                <path d="M15 6 L9 12 L15 18" stroke-width="2.2" stroke-linecap="round"/>
            </svg>
        </button>

        <!-- Game Image -->
        @php
            $imgPath = null;
            if (!empty($tx->game->image)) {
                if (file_exists(public_path($tx->game->image))) {
                    $imgPath = asset($tx->game->image);
                } elseif (file_exists(public_path('uploads/games/' . $tx->game->image))) {
                    $imgPath = asset('uploads/games/' . $tx->game->image);
                }
            }
            if (! $imgPath) {
                $imgPath = asset('uploads/games/placeholder.svg');
            }
        @endphp

        <img src="{{ $imgPath }}" class="logo-game" alt="{{ $tx->game->title }}">

        <!-- Game Name -->
        <div class="game-title">{{ $tx->game->title }}</div>

        <!-- Total Payment -->
        <div class="total">
            <div class="label">Total Pembayaran</div>
            <div class="amount">IDR {{ number_format($tx->nominal, 0, ',', '.') }}</div>
        </div>

        @if(!empty($tx->meta['buyer_email']))
        <div class="details">
            <div>
                <div style="font-weight:700;">Email: {{ $tx->meta['buyer_email'] }}</div>
                <div style="font-size:12px; color:#6b7280;">Email Pembeli</div>
            </div>
        </div>
        @endif

        <!-- Nominal -->
        <div class="details">
            <div>
                <div style="font-weight:700;">{{ $tx->nominal }} {{ $tx->game->item_name ?? 'Item' }}</div>
                <div style="font-size:12px; color:#6b7280;">Nominal</div>
            </div>
            <div class="price-badge">Rp {{ number_format($tx->nominal, 0, ',', '.') }}</div>
        </div>

        <!-- Payment Method -->
        <div class="details">
            <div>
                <div style="font-weight:700;">{{ strtoupper($tx->metode) }}</div>
                <div style="font-size:12px; color:#6b7280;">Metode Pembayaran</div>
            </div>
        </div>

        <!-- Confirm Button -->
        <!-- After confirming, show the transaction detail / payment instructions -->
        <form action="{{ route('transactions.show', $tx) }}" method="GET">
            <button class="btn-confirm" type="submit">Konfirmasi & Bayar</button>
        </form>
        <p class="text-center text-gray-400 text-xs mt-3">Transaksi akan diproses setelah pembayaran dikonfirmasi</p>

    </div>
</div>

@endsection
