@php
    // This partial contains only the form portion used for AJAX insertion in the ewallet page.
@endphp

<form method="POST" action="{{ route('topup.process', $game->id) }}" id="topupForm">
    @csrf

    <!-- Player ID or Email -->
    <div class="bg-[#1a0b2e]/60 backdrop-blur-md p-6 rounded-xl shadow-lg shadow-purple-500/10 mb-8 border border-purple-500/30">
        <h2 class="text-xl font-semibold mb-4 text-white">1. Masukkan Detail Akun</h2>

        @php
            $code = $game->code ?? '';
            $isEwallet = ($game->category ?? '') === 'ewallet' ? true : false;
        @endphp

        {{-- Buyer email (always required for notification) --}}
        <input type="email" name="email" id="buyer_email" placeholder="Masukkan email Anda untuk notifikasi" class="w-full border border-purple-500/30 bg-[#0F0F23]/80 text-white p-3 rounded-lg focus:border-[#a855f7] focus:outline-none focus:ring-2 focus:ring-purple-500/50 mb-3" required maxlength="150">

        @if($isEwallet)
            <input type="email" name="player_id" id="player_id" placeholder="Masukkan email untuk dikirim notifikasi berhasil" class="w-full border border-purple-500/30 bg-[#0F0F23]/80 text-white p-3 rounded-lg focus:border-[#a855f7] focus:outline-none focus:ring-2 focus:ring-purple-500/50" required maxlength="150">
        @else
            @if($code === 'GARENA_FREEFIRE')
                <input type="text" name="player_id" id="player_id" placeholder="Masukkan Player ID (6-12 angka)" class="w-full border border-purple-500/30 bg-[#0F0F23]/80 text-white p-3 rounded-lg focus:border-[#a855f7] focus:outline-none focus:ring-2 focus:ring-purple-500/50" required pattern="\d{6,12}" inputmode="numeric" minlength="6" maxlength="12" title="Masukkan 6 sampai 12 angka">
            @elseif($code === 'PUBG_MOBILE')
                <input type="text" name="player_id" id="player_id" placeholder="Masukkan Player ID (8-10 angka)" class="w-full border border-purple-500/30 bg-[#0F0F23]/80 text-white p-3 rounded-lg focus:border-[#a855f7] focus:outline-none focus:ring-2 focus:ring-purple-500/50" required pattern="\d{8,10}" inputmode="numeric" minlength="8" maxlength="10" title="Masukkan 8 sampai 10 angka">
            @elseif($code === 'MOBILE_LEGENDS')
                <input type="text" name="player_id" id="player_id" placeholder="Masukkan Player ID (8-10 angka)" class="w-full border border-purple-500/30 bg-[#0F0F23]/80 text-white p-3 rounded-lg focus:border-[#a855f7] focus:outline-none focus:ring-2 focus:ring-purple-500/50" required pattern="\d{8,10}" inputmode="numeric" minlength="8" maxlength="10" title="Masukkan 8 sampai 10 angka">
                <input type="text" name="server_id" id="server_id" placeholder="Server ID / Zone ID (4 angka)" class="w-full border border-purple-500/30 bg-[#0F0F23]/80 text-white p-3 rounded-lg mt-3 focus:border-[#a855f7] focus:outline-none focus:ring-2 focus:ring-purple-500/50" required pattern="\d{4}" inputmode="numeric" minlength="4" maxlength="4" title="Masukkan 4 angka">
            @elseif($code === 'HONOR_OF_KINGS')
                <input type="text" name="player_id" id="player_id" placeholder="Masukkan Player ID (6-12 angka)" class="w-full border border-purple-500/30 bg-[#0F0F23]/80 text-white p-3 rounded-lg focus:border-[#a855f7] focus:outline-none focus:ring-2 focus:ring-purple-500/50" required pattern="\d{6,12}" inputmode="numeric" minlength="6" maxlength="12" title="Masukkan 6 sampai 12 angka">
            @else
                <input type="text" name="player_id" id="player_id" placeholder="Masukkan Player ID (hanya angka)" class="w-full border border-purple-500/30 bg-[#0F0F23]/80 text-white p-3 rounded-lg focus:border-[#a855f7] focus:outline-none focus:ring-2 focus:ring-purple-500/50" required pattern="\d+" inputmode="numeric" title="Hanya angka">
            @endif
        @endif

    </div>

    <!-- PILIH NOMINAL -->
    <div class="bg-[#1a0b2e]/60 backdrop-blur-md p-6 rounded-xl shadow-lg shadow-purple-500/10 mb-8 border border-purple-500/30">
        <h2 class="text-xl font-semibold mb-4 text-white">2. Pilih Nominal Top-Up</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($game->denominations as $denomination)
            <div class="p-4 rounded-lg border border-purple-500/30 bg-[#0F0F23]/80 package-option cursor-pointer hover:bg-gradient-to-br hover:from-[#a855f7] hover:to-[#c084fc] hover:text-white hover:border-purple-500/50 hover:shadow-lg hover:shadow-purple-500/50 transition"
                data-price="{{ $denomination['price'] ?? $denomination['amount'] }}">
                <p class="font-semibold text-white">
                    {{ $denomination['id'] ?? $denomination['bonus'] }}
                </p>
                <p class="text-[#f472b6] font-bold">
                    IDR {{ number_format($denomination['price'] ?? $denomination['amount'], 0, ',', '.') }}
                </p>
            </div>
            @endforeach
        </div>
        <input type="hidden" name="amount" id="amountInput">
    </div>

    <!-- Payment -->
    <div class="bg-[#1a0b2e]/60 backdrop-blur-md p-6 rounded-xl shadow-lg shadow-purple-500/10 mb-8 border border-purple-500/30">
        <h2 class="text-xl font-semibold mb-4 text-white">3. Pilih Metode Pembayaran</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4" id="paymentOptions">
            @foreach(['Dana','OVO','ShopeePay','QRIS','BCA','Mandiri'] as $method)
            <div class="p-4 border border-purple-500/30 bg-[#0F0F23]/80 rounded-lg cursor-pointer payment-option hover:bg-gradient-to-br hover:from-[#a855f7] hover:to-[#c084fc] hover:border-purple-500/50 hover:shadow-lg hover:shadow-purple-500/50 text-white hover:text-white transition"
                data-method="{{ $method }}">
                {{ $method }}
            </div>
            @endforeach
        </div>
        <input type="hidden" name="payment_method" id="paymentInput">

        <div id="qrisPreview" class="mt-4 p-4 rounded-lg border border-dashed border-purple-500/30 bg-[#0F0F23]/60 text-center" style="display:none;">
            <p class="text-gray-300">QRIS image belum tersedia. Ikuti instruksi pembayaran setelah checkout.</p>
        </div>
    </div>

    <!-- Checkout Summary -->
    <div class="bg-[#1a0b2e]/60 backdrop-blur-md p-6 rounded-xl shadow-lg shadow-purple-500/20 border border-purple-500/30">
        <h2 class="text-xl font-semibold mb-4 text-[#c084fc]">Checkout</h2>
        <p class="text-gray-300 mb-2"><strong class="text-white">Paket:</strong> <span id="selectedPackage" class="text-[#f472b6]">Belum dipilih</span></p>
        <p class="text-gray-300 mb-2"><strong class="text-white">Total:</strong> IDR <span id="selectedPrice" class="text-[#f472b6]">0</span></p>
        <p class="text-gray-300 mb-4"><strong class="text-white">Metode:</strong> <span id="metodeText" class="text-[#f472b6]">Belum dipilih</span></p>
        <button type="submit"
            class="mt-4 w-full bg-gradient-to-r from-[#ec4899] to-[#f472b6] hover:from-[#f472b6] hover:to-[#ec4899] text-white py-3 rounded-lg font-bold transition shadow-lg shadow-pink-500/50 hover:shadow-pink-500/70">
            Beli Sekarang
        </button>
    </div>
</form>

<script>
(function(){
    const pkgs = document.querySelectorAll('.package-option');
    const pkgText = document.getElementById('selectedPackage');
    const pkgPrice = document.getElementById('selectedPrice');
    const amountInput = document.getElementById('amountInput');

    pkgs.forEach(p => {
        p.addEventListener('click', () => {
            pkgs.forEach(a => {
                a.classList.remove('from-[#a855f7]', 'to-[#c084fc]', 'shadow-lg', 'shadow-purple-500/50');
                a.style.background = '';
            });
            p.style.background = 'linear-gradient(to bottom right, #a855f7, #c084fc)';
            p.classList.add('shadow-lg', 'shadow-purple-500/50');
            pkgText.textContent = p.querySelector('p').textContent;
            pkgPrice.textContent = Number(p.dataset.price).toLocaleString();
            amountInput.value = p.dataset.price;
        });
    });

    const payBtn = document.querySelectorAll('.payment-option');
    const payInput = document.getElementById('paymentInput');
    const payText = document.getElementById('metodeText');
    const qrisPreview = document.getElementById('qrisPreview');

    payBtn.forEach(m => {
        m.addEventListener('click', () => {
            payBtn.forEach(a => { a.classList.remove('shadow-lg', 'shadow-purple-500/50'); a.style.background = ''; });
                m.style.background = 'linear-gradient(to bottom right, #a855f7, #c084fc)';
                m.classList.add('shadow-lg', 'shadow-purple-500/50');
                payInput.value = m.dataset.method;
                payText.textContent = m.dataset.method;

                if (qrisPreview) {
                    if ((m.dataset.method || '').toString().toUpperCase() === 'QRIS') {
                        qrisPreview.style.display = '';
                    } else {
                        qrisPreview.style.display = 'none';
                    }
                }
        });
    });

    const gameCode = "{{ $game->code }}";
    const topupForm = document.getElementById('topupForm');
    const playerInput = document.getElementById('player_id');
    const serverInput = document.getElementById('server_id');

    topupForm.addEventListener('submit', (e) => {
        if (amountInput.value === "" || payInput.value === "") {
            alert("Pilih paket dan metode pembayaran dulu!");
            e.preventDefault();
            return;
        }

            const playerVal = playerInput ? playerInput.value.trim() : '';
            const buyerEmailInput = document.getElementById('buyer_email');
            const buyerEmail = buyerEmailInput ? buyerEmailInput.value.trim() : '';
            // email required
            if (! buyerEmail || !/.+@.+\..+/.test(buyerEmail)) {
                alert('Masukkan email pembeli yang valid.');
                e.preventDefault();
                return;
            }
            // if this is an ewallet, playerInput is actually email
            const isEwallet = ("{{ $game->category ?? '' }}") === 'ewallet';
            if (isEwallet) {
                // playerVal is also expected to be an email here
                if (!playerVal || !/.+@.+\..+/.test(playerVal)) {
                    alert('Masukkan email player yang valid untuk notifikasi.');
                    e.preventDefault();
                    return;
                }
            } else {
                if (!playerVal || !/^\d+$/.test(playerVal)) {
                    alert('Player ID harus diisi dengan angka.');
                    e.preventDefault();
                    return;
                }
            }

            switch (gameCode) {
            case 'GARENA_FREEFIRE':
                if (!/^\d{6,12}$/.test(playerVal)) {
                    alert('Free Fire: Player ID harus 6-12 angka.');
                    e.preventDefault();
                }
                break;
            case 'PUBG_MOBILE':
                if (!/^\d{8,10}$/.test(playerVal)) {
                    alert('PUBG Mobile: Player ID harus 8-10 angka.');
                    e.preventDefault();
                }
                break;
            case 'MOBILE_LEGENDS':
                if (!/^\d{8,10}$/.test(playerVal)) {
                    alert('Mobile Legends: Player ID harus 8-10 angka.');
                    e.preventDefault();
                    return;
                }
                const srv = serverInput ? serverInput.value.trim() : '';
                if (!/^[0-9]{4}$/.test(srv)) {
                    alert('Mobile Legends: Server ID harus 4 angka.');
                    e.preventDefault();
                }
                break;
            case 'HONOR_OF_KINGS':
                if (!/^\d{6,12}$/.test(playerVal)) {
                    alert('Honor of Kings: Player ID harus 6-12 angka.');
                    e.preventDefault();
                }
                break;
            default:
                // default already checks numeric, nothing more
                break;
        }
    });
})();
</script>