@extends('layouts.app')
@section('content')

<style>
    .arrow-indicator {
        position: absolute;
        top: -20px;
        left: 50%;
        transform: translateX(-50%);
        width: 0;
        height: 0;
        border-left: 20px solid transparent;
        border-right: 20px solid transparent;
        border-top: 40px solid #f472b6;
        filter: drop-shadow(0 4px 6px rgba(244, 114, 182, 0.5));
        z-index: 20;
    }
    .arrow-indicator::after {
        content: '';
        position: absolute;
        top: -40px;
        left: -15px;
        width: 30px;
        height: 30px;
        background: #f472b6;
        border-radius: 50%;
        box-shadow: 0 0 15px rgba(244, 114, 182, 0.8);
    }
</style>

<div class="flex items-center justify-center min-h-screen py-10">
    <div class="w-full max-w-md bg-[#1a0b2e]/60 backdrop-blur-md border border-purple-500/30 p-8 rounded-3xl shadow-2xl shadow-purple-500/20 text-center">

        <h2 class="text-3xl font-bold mb-4 text-[#c084fc]">🎡 Spin Roda Mini Game</h2>

        <p class="text-gray-300 mb-1">
            Hari ini kamu sudah bermain:
            <span class="font-semibold text-[#f472b6]" id="todaySpins">{{ $todaySpins }}</span> / 3 kali
        </p>
        <p class="text-gray-300 mb-4">
            Total reward hari ini:
            <span class="font-semibold text-[#c084fc]" id="todayTotal">{{ $todayTotal }}</span> perak
        </p>

        <div id="rewardDisplay" class="text-xl font-bold text-white bg-gradient-to-r from-[#a855f7] to-[#c084fc] p-3 rounded-lg mb-3 shadow-lg shadow-purple-500/50 hidden"></div>

        <!-- Canvas Roda dengan Panah -->
        <div class="relative w-64 h-64 mx-auto my-8">
            <div class="arrow-indicator"></div>
            <canvas id="wheelCanvas" width="256" height="256" class="rounded-full shadow-2xl shadow-purple-500/40"></canvas>
            <!-- Titik tengah -->
            <div class="absolute top-1/2 left-1/2 w-8 h-8 bg-white rounded-full transform -translate-x-1/2 -translate-y-1/2 shadow-lg z-10 flex items-center justify-center">
                <div class="w-4 h-4 bg-[#f472b6] rounded-full"></div>
            </div>
        </div>

        <button id="spinBtn"
            class="mt-4 w-full bg-gradient-to-r from-[#a855f7] to-[#c084fc] text-white font-bold py-3 rounded-xl shadow-lg shadow-purple-500/50 hover:shadow-purple-500/70 active:scale-95 transition disabled:opacity-50 disabled:cursor-not-allowed"
            @if($todaySpins>=3 || $todayTotal>=150) disabled @endif>
            🎯 Putar Roda
        </button>

        <form method="POST" action="{{ route('mini.useVoucher') }}">
            @csrf
            <button type="submit"
                class="mt-4 w-full bg-gradient-to-r from-[#ec4899] to-[#f472b6] text-white font-bold py-3 rounded-xl shadow-lg shadow-pink-500/50 hover:shadow-pink-500/70 active:scale-95 transition disabled:opacity-50 disabled:cursor-not-allowed"
                @if($todayTotal < 1500) disabled @endif>
                🎁 Gunakan Voucher 1500
            </button>
        </form>

    </div>
</div>

<script>
const canvas = document.getElementById('wheelCanvas');
const ctx = canvas.getContext('2d');
const spinBtn = document.getElementById('spinBtn');
const rewardDisplay = document.getElementById('rewardDisplay');

const segments = [
    {color:'#ec4899', value:20},
    {color:'#f59e0b', value:30},
    {color:'#10b981', value:15},
    {color:'#3b82f6', value:50},
    {color:'#a855f7', value:70},
    {color:'#f472b6', value:25},
    {color:'#fbbf24', value:35},
    {color:'#14b8a6', value:40},
];
const numSegments = segments.length;
const anglePerSegment = 2 * Math.PI / numSegments;

let rotation = 0;
let winningSegment = -1;

// Fungsi draw roda
function drawWheel() {
    const radius = canvas.width / 2;
    ctx.clearRect(0,0,canvas.width,canvas.height);

    for(let i=0; i<numSegments; i++){
        const startAngle = i * anglePerSegment + rotation;
        const endAngle = startAngle + anglePerSegment;

        // Warna segmen dengan gradient
        const gradient = ctx.createRadialGradient(radius, radius, 0, radius, radius, radius);
        gradient.addColorStop(0, segments[i].color);
        gradient.addColorStop(1, shadeColor(segments[i].color, -20));

        ctx.beginPath();
        ctx.moveTo(radius, radius);
        ctx.arc(radius, radius, radius, startAngle, endAngle);
        ctx.closePath();

        // Jika segmen menang, beri garis tepi lebih tebal dengan glow
        if(i === winningSegment){
            ctx.lineWidth = 8;
            ctx.strokeStyle = "#ffffff";
            ctx.shadowColor = "#ffffff";
            ctx.shadowBlur = 20;
        } else {
            ctx.lineWidth = 3;
            ctx.strokeStyle = "rgba(255, 255, 255, 0.8)";
            ctx.shadowBlur = 0;
        }

        ctx.fillStyle = gradient;
        ctx.fill();
        ctx.stroke();
        ctx.shadowBlur = 0;

        // Tulis nilai dengan shadow
        ctx.save();
        ctx.translate(radius, radius);
        ctx.rotate(startAngle + anglePerSegment/2);
        ctx.textAlign = "right";
        ctx.fillStyle = "#fff";
        ctx.font = "bold 16px sans-serif";
        ctx.shadowColor = "rgba(0, 0, 0, 0.5)";
        ctx.shadowBlur = 4;
        ctx.fillText(segments[i].value, radius - 25, 5);
        ctx.restore();
    }
}

// Fungsi untuk membuat warna lebih gelap
function shadeColor(color, percent) {
    const num = parseInt(color.slice(1), 16);
    const amt = Math.round(2.55 * percent);
    const R = (num >> 16) + amt;
    const G = (num >> 8 & 0x00FF) + amt;
    const B = (num & 0x0000FF) + amt;
    return "#" + (0x1000000 + (R<255?R<1?0:R:255)*0x10000 +
           (G<255?G<1?0:G:255)*0x100 + (B<255?B<1?0:B:255))
           .toString(16).slice(1);
}

// Animasi spin
spinBtn.addEventListener('click', async function() {
    spinBtn.disabled = true;
    rewardDisplay.classList.add('hidden');

    // Request ke server terlebih dahulu untuk mendapatkan index segmen yang dipilih
    try {
        const resp = await fetch("{{ route('mini.reward') }}", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Content-Type": "application/json",
                "Accept": "application/json"
            },
            body: JSON.stringify({})
        });

        if (!resp.ok) {
            const text = await resp.text();
            alert('Terjadi kesalahan: ' + text);
            spinBtn.disabled = false;
            return;
        }

        const data = await resp.json();
        // jika index null berarti reward disesuaikan dengan sisa, pilih index terakhir sebagai fallback
        winningSegment = (data.index === null || data.index === undefined) ? 0 : parseInt(data.index, 10);
        const rewardValue = data.reward;

        // Hitungan rotasi agar panah mengarah ke tengah segmen yang diinginkan
        const spins = 8;
        // Kalkulasi target: spins full + segmen yang dituju, minus half because arrow at top
        const targetRotation = spins * 2 * Math.PI + (winningSegment * anglePerSegment) + anglePerSegment/2;
        const duration = 5000;
        const startRotation = rotation % (2 * Math.PI);
        const startTime = performance.now();

        function animate(time){
            const elapsed = time - startTime;
            const progress = Math.min(elapsed/duration, 1);
            const ease = 1 - Math.pow(1 - progress, 4);
            rotation = startRotation + (targetRotation - startRotation)*ease;
            drawWheel();
            if(progress < 1){
                requestAnimationFrame(animate);
            } else {
                // Tampilkan reward dengan animasi
                setTimeout(() => {
                    rewardDisplay.innerHTML = `🎉 Selamat! Kamu mendapat <strong>${rewardValue}</strong> perak!`;
                    rewardDisplay.classList.remove('hidden');
                    rewardDisplay.style.animation = 'bounce 0.5s ease';
                }, 200);

                // Refresh setelah beberapa detik untuk update spins/total
                setTimeout(() => location.reload(), 1800);
            }
        }

        requestAnimationFrame(animate);

    } catch (err) {
        alert('Terjadi kesalahan jaringan saat memutar roda. Coba lagi.');
        spinBtn.disabled = false;
        console.error(err);
    }
});

drawWheel();
</script>

@endsection
