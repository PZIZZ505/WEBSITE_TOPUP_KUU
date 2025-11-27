@extends('layouts.app')
@section('content')

<style>
    .product-wrap{display:flex; gap:24px; align-items:flex-start}
    .main-col{flex:1}
    .side-col{width:360px}
    .panel{background:rgba(26,11,46,0.6); border:1px solid rgba(168,85,247,0.18); border-radius:12px; padding:18px}
    .section-title{font-weight:700; color:#c084fc; margin-bottom:12px}
    .amount-card{background:#0F0F23; border-radius:8px; padding:14px; cursor:pointer; border:1px solid rgba(255,255,255,0.03)}
    .amount-card.selected{border-color:#a855f7; box-shadow:0 8px 30px rgba(168,85,247,0.08); transform:translateY(-4px)}
    .channel-card{background:#0F0F23; border-radius:8px; padding:12px; cursor:pointer; border:1px solid rgba(255,255,255,0.03); display:flex; align-items:center; gap:10px}
    .channel-card.selected{border-color:#a855f7}
    .checkout-btn{width:100%; padding:12px; background:linear-gradient(to right,#ec4899,#f472b6); border-radius:8px; color:white; font-weight:700}
</style>

<div class="max-w-6xl mx-auto py-8 px-4">
    <div class="product-wrap">
        <div class="main-col">
            <div class="panel">
                <div style="display:flex; gap:14px; align-items:center;">
                    @php
                        $possibleA = 'uploads/games/' . $slug . '.png';
                        $possibleB = 'uploads/games/' . $slug . '-placeholder.png';
                        if (file_exists(public_path($possibleA))) {
                            $imgUrl = asset($possibleA);
                        } elseif (file_exists(public_path($possibleB))) {
                            $imgUrl = asset($possibleB);
                        } else {
                            $imgUrl = 'https://via.placeholder.com/120x80?text=' . urlencode($title);
                        }
                    @endphp
                    <img src="{{ $imgUrl }}" onerror="this.src='https://via.placeholder.com/120x80?text=Voucher'" style="width:120px;height:80px;border-radius:8px;object-fit:cover">
                    <div>
                        <h1 class="text-2xl font-bold text-[#c084fc]">{{ $title }} Voucher</h1>
                        <p class="text-gray-300">Beli voucher {{ $title }} cepat dan aman.</p>
                    </div>
                </div>

                {{-- 1. Pilih Jumlah --}}
                <div class="mt-6">
                    <div class="section-title">1. Pilih Jumlah</div>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @php
                            $defaults = [10000,25000,50000,100000,250000,500000];
                        @endphp
                        @foreach($defaults as $d)
                            <div class="amount-card" data-value="{{ $d }}">
                                <div class="font-semibold">IDR {{ number_format($d,0,',','.') }}</div>
                                <div class="text-sm text-gray-400">Voucher {{ $title }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- 2. Pilih Saluran Pembayaran --}}
                <div class="mt-6">
                    <div class="section-title">2. Pilih Saluran Pembayaran</div>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        @php
                            $channels = ['DANA','OVO','ShopeePay','QRIS','BCA','Mandiri'];
                        @endphp
                        @foreach($channels as $ch)
                            <div class="channel-card" data-method="{{ strtolower($ch) }}">
                                <div style="width:36px;height:36px;border-radius:8px;background:#1f1f2a;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700">{{ strtoupper(substr($ch,0,2)) }}</div>
                                <div class="text-white">{{ $ch }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="side-col">
            <form id="voucher-form" action="{{ route('voucher.process', $slug) }}" method="POST">
                @csrf
                <input type="hidden" name="amount" id="form-amount" value="">
                <input type="hidden" name="payment_method" id="form-method" value="">

                <div class="panel">
                    <h3 class="section-title">Checkout</h3>
                    <div class="text-sm text-gray-300 mb-2">Item</div>
                    <div class="font-semibold text-white mb-4">{{ $title }} Voucher</div>

                    <div class="text-sm text-gray-300">Alamat Email / Akun (Wajib)</div>
                    <input name="email_or_user" id="form-email" required class="w-full p-3 rounded bg-[#0F0F23]/60 border border-purple-500/20 text-white mb-3" placeholder="email@contoh.com">

                    <div class="text-sm text-gray-300">Total</div>
                    <div id="display-total" class="text-2xl font-bold text-[#f472b6] mb-4">IDR 0</div>

                    <button id="buy-now" type="submit" class="checkout-btn" disabled>Beli Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function(){
        const amountCards = document.querySelectorAll('.amount-card');
        const channelCards = document.querySelectorAll('.channel-card');
        const displayTotal = document.getElementById('display-total');
        const formAmount = document.getElementById('form-amount');
        const formMethod = document.getElementById('form-method');
        const buyNow = document.getElementById('buy-now');

        let selectedAmount = 0; let selectedMethod = '';

        function updateUI(){
            displayTotal.textContent = selectedAmount ? 'IDR ' + new Intl.NumberFormat('id-ID').format(selectedAmount) : 'IDR 0';
            formAmount.value = selectedAmount || '';
            formMethod.value = selectedMethod || '';
            buyNow.disabled = !(selectedAmount && selectedMethod && document.getElementById('form-email').value);
        }

        amountCards.forEach(c => {
            c.addEventListener('click', () => {
                amountCards.forEach(x=>x.classList.remove('selected'));
                c.classList.add('selected');
                selectedAmount = parseInt(c.getAttribute('data-value'));
                updateUI();
            });
        });

        channelCards.forEach(ch => {
            ch.addEventListener('click', () => {
                channelCards.forEach(x=>x.classList.remove('selected'));
                ch.classList.add('selected');
                selectedMethod = ch.getAttribute('data-method');
                updateUI();
            });
        });

        document.getElementById('form-email').addEventListener('input', updateUI);
        updateUI();
    })();
</script>

@endsection
