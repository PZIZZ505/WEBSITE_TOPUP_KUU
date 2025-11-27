@php
/*
  Partial: Payment Methods
  Displays a responsive grid of payment method options styled to match the provided design.
*/
@endphp

<section class="max-w-6xl mx-auto my-8 px-4">
    <div class="rounded-xl p-6 bg-gradient-to-br from-[#281232] to-[#1a0b2a] border border-[#3b1840] shadow-lg">
        <h3 class="text-white text-2xl font-bold mb-6">3. Pilih Metode Pembayaran</h3>

        <style>
            .pm-card { box-shadow: inset 0 0 0 1px rgba(255,255,255,0.02); }
            .pm-card:focus { outline: none; }
            .pm-card.selected { border-color: #a855f7; transform: translateY(-6px); box-shadow: 0 8px 30px rgba(168,85,247,0.18), 0 0 30px rgba(168,85,247,0.08); }
            .pm-icon { width: 44px; height: 44px; flex: 0 0 44px; }
            .sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0; }
        </style>

        <form id="payment-method-form" class="">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- Dana -->
                <input class="pm-radio sr-only" type="radio" name="payment_method" id="pm-dana" value="dana">
                <label for="pm-dana" class="pm-card w-full bg-[#0f0b15] text-white rounded-lg py-4 px-5 border border-[#3b1f45] shadow-sm flex items-center gap-4 cursor-pointer">
                    <div class="pm-icon flex items-center justify-center rounded-md bg-gradient-to-br from-[#4f46e5] to-[#7c3aed] text-white font-bold">D</div>
                    <div class="flex-1 text-lg font-semibold">Dana</div>
                </label>

                <!-- OVO -->
                <input class="pm-radio sr-only" type="radio" name="payment_method" id="pm-ovo" value="ovo">
                <label for="pm-ovo" class="pm-card w-full bg-[#0f0b15] text-white rounded-lg py-4 px-5 border border-[#3b1f45] shadow-sm flex items-center gap-4 cursor-pointer">
                    <div class="pm-icon flex items-center justify-center rounded-md bg-gradient-to-br from-[#ef4444] to-[#fb7185] text-white font-bold">O</div>
                    <div class="flex-1 text-lg font-semibold">OVO</div>
                </label>

                <!-- ShopeePay -->
                <input class="pm-radio sr-only" type="radio" name="payment_method" id="pm-shopee" value="shopeepay">
                <label for="pm-shopee" class="pm-card w-full bg-[#0f0b15] text-white rounded-lg py-4 px-5 border border-[#3b1f45] shadow-sm flex items-center gap-4 cursor-pointer">
                    <div class="pm-icon flex items-center justify-center rounded-md bg-gradient-to-br from-[#ff7a00] to-[#ff4d4f] text-white font-bold">S</div>
                    <div class="flex-1 text-lg font-semibold">ShopeePay</div>
                </label>

                <!-- QRIS -->
                <input class="pm-radio sr-only" type="radio" name="payment_method" id="pm-qris" value="qris">
                <label for="pm-qris" class="pm-card w-full bg-[#0f0b15] text-white rounded-lg py-4 px-5 border border-[#3b1f45] shadow-sm flex items-center gap-4 cursor-pointer">
                    <div class="pm-icon flex items-center justify-center rounded-md bg-gray-700 text-white font-bold">QR</div>
                    <div class="flex-1 text-lg font-semibold">QRIS</div>
                </label>

                <!-- BCA -->
                <input class="pm-radio sr-only" type="radio" name="payment_method" id="pm-bca" value="bca">
                <label for="pm-bca" class="pm-card w-full bg-[#0f0b15] text-white rounded-lg py-4 px-5 border border-[#3b1f45] shadow-sm flex items-center gap-4 cursor-pointer">
                    <div class="pm-icon flex items-center justify-center rounded-md bg-blue-700 text-white font-bold">B</div>
                    <div class="flex-1 text-lg font-semibold">BCA</div>
                </label>

                <!-- Mandiri -->
                <input class="pm-radio sr-only" type="radio" name="payment_method" id="pm-mandiri" value="mandiri">
                <label for="pm-mandiri" class="pm-card w-full bg-[#0f0b15] text-white rounded-lg py-4 px-5 border border-[#3b1f45] shadow-sm flex items-center gap-4 cursor-pointer">
                    <div class="pm-icon flex items-center justify-center rounded-md bg-yellow-600 text-white font-bold">M</div>
                    <div class="flex-1 text-lg font-semibold">Mandiri</div>
                </label>

            </div>
        </form>

        <script>
            (function(){
                const radios = document.querySelectorAll('.pm-radio');
                const labels = Array.from(document.querySelectorAll('.pm-card'));

                function clearSelected(){
                    labels.forEach(l => l.classList.remove('selected'));
                }

                radios.forEach(radio => {
                    const lbl = document.querySelector('label[for="'+radio.id+'"]');
                    // initialize if checked
                    if(radio.checked){ lbl.classList.add('selected'); }

                    radio.addEventListener('change', () => {
                        if(radio.checked){
                            clearSelected();
                            lbl.classList.add('selected');
                        }
                    });
                });

                // allow clicking label area to toggle selection (handled by HTML), but add keyboard support
                labels.forEach(lbl => {
                    lbl.addEventListener('keydown', (e) => {
                        if(e.key === 'Enter' || e.key === ' '){
                            e.preventDefault();
                            const forId = lbl.getAttribute('for');
                            const r = document.getElementById(forId);
                            if(r){ r.checked = true; r.dispatchEvent(new Event('change')); }
                        }
                    });
                    // make label focusable for keyboard
                    lbl.setAttribute('tabindex', '0');
                });
            })();
        </script>
    </div>
</section>
