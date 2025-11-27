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
                        // try explicit uploads/games then search uploads for matching filenames
                        function find_upload_img(array $keys) {
                            $dirs = [public_path('uploads/games'), public_path('uploads')];
                            $normalize = function($s){ $s=(string)$s; $s=mb_strtolower($s); $s=preg_replace('/\.[a-z0-9]{1,5}$/i','',$s); $s=preg_replace('/[^a-z0-9]+/u','',$s); return $s; };
                            foreach ($dirs as $dir) {
                                if (!is_dir($dir)) continue;
                                foreach (scandir($dir) as $f) {
                                    if (!is_file($dir.DIRECTORY_SEPARATOR.$f)) continue;
                                    $name = pathinfo($f, PATHINFO_FILENAME);
                                    $nn = $normalize($name);
                                    foreach ($keys as $k) {
                                        if (!$k) continue; $nk = $normalize($k);
                                        if ($nk === '') continue;
                                        if ($nn === $nk || strpos($nn,$nk)!==false || strpos($nk,$nn)!==false) return asset(str_replace(public_path(),'',$dir).'/'.$f);
                                    }
                                }
                            }
                            return null;
                        }

                        $imgGame = find_upload_img([$slug, $title, preg_replace('/[^a-z0-9]+/i','', $title)]);
                        if (! $imgGame) {
                            $imgGame = 'https://via.placeholder.com/120x80?text=' . urlencode($title);
                        }
                    @endphp
                    <img src="{{ $imgGame }}" onerror="this.src='https://via.placeholder.com/120x80?text=Game'" style="width:120px;height:80px;border-radius:8px;object-fit:cover">
                    <div>
                        <h1 class="text-2xl font-bold text-[#c084fc]">{{ $title }}</h1>
                        <p class="text-gray-300">Beli paket untuk {{ $title }}.</p>
                    </div>
                </div>

                {{-- 1. Masukkan Detail Akun --}}
                <div class="mt-6">
                    <div class="section-title">1. Masukkan Detail Akun</div>
                    <input id="email-input" name="email_local" type="email" class="w-full p-3 rounded bg-[#0F0F23]/60 border border-purple-500/20 text-white" placeholder="Masukkan email untuk dikirim notifikasi berhasil">
                </div>

                {{-- 2. Pilih Nominal --}}
                <div class="mt-6">
                    <div class="section-title">2. Pilih Nominal Top-Up</div>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                @foreach($packages as $p)
                                    <div class="amount-card" data-value="{{ $p }}">
                                        <div class="font-semibold">IDR {{ number_format($p,0,',','.') }}</div>
                                        <div class="text-sm text-gray-400">Paket {{ $title }}</div>
                                    </div>
                                @endforeach
                    </div>
                </div>

                {{-- 3. Pilih Metode Pembayaran --}}
                <div class="mt-6">
                    <div class="section-title">3. Pilih Metode Pembayaran</div>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        @php $channels = ['DANA','OVO','ShopeePay','QRIS','BCA','Mandiri']; @endphp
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
                <form id="purchase-form" action="{{ route('buy.game.process', $slug) }}" method="POST">
                @csrf
                <input type="hidden" name="email" id="form-email" value="">
                <input type="hidden" name="amount" id="form-amount" value="">
                <input type="hidden" name="payment_method" id="form-method" value="">

                <div class="panel">
                    <h3 class="section-title">Checkout</h3>
                    <div class="text-sm text-gray-300 mb-2">Item</div>
                    <div class="font-semibold text-white mb-4">{{ $title }}</div>

                    <div class="text-sm text-gray-300">Email</div>
                    <div id="display-player" class="text-white mb-3">-</div>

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
        const displayPlayer = document.getElementById('display-player');
        const formEmail = document.getElementById('form-email');
        const formAmount = document.getElementById('form-amount');
        const formMethod = document.getElementById('form-method');
        const buyNow = document.getElementById('buy-now');
        const playerInput = document.getElementById('email-input');

        let selectedAmount = 0; let selectedMethod = '';

        function updateUI(){
            displayTotal.textContent = selectedAmount ? 'IDR ' + new Intl.NumberFormat('id-ID').format(selectedAmount) : 'IDR 0';
            displayPlayer.textContent = playerInput.value || '-';
            formEmail.value = playerInput.value || '';
            formAmount.value = selectedAmount || '';
            formMethod.value = selectedMethod || '';
            // require amount, method and a (simple) valid email
            const emailVal = (playerInput.value || '').trim();
            const simpleEmailOK = /@/.test(emailVal) && emailVal.includes('.');
            buyNow.disabled = !(selectedAmount && selectedMethod && simpleEmailOK);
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

        playerInput.addEventListener('input', updateUI);
        updateUI();
    })();
</script>

@endsection
