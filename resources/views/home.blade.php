@extends('layouts.app')

@section('content')
<style>
    .fade-in {
        animation: fadeIn 0.9s ease-in-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(12px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .neon-title {
        color: #c084fc;
        text-shadow: 0 0 10px rgba(192, 132, 252, 0.6),
                     0 0 20px rgba(168, 85, 247, 0.4);
        letter-spacing: 2px;
        transition: 0.3s ease-in-out;
    }
    .neon-title:hover {
        text-shadow: 0 0 15px rgba(192, 132, 252, 0.8),
                     0 0 30px rgba(168, 85, 247, 0.5);
        transform: scale(1.01);
    }

    :root {
        --hero-height: clamp(280px, 42vh, 520px);
    }

    /* HERO / BANNER */
    .home-banner {
        width: auto;             /* use intrinsic image width */
        max-width: 100%;         /* scale down on small screens */
        height: auto;
        border-radius: 12px;
        object-fit: contain;
        display: block;
        box-shadow: 0 0 20px rgba(168, 85, 247, 0.4),
                    0 0 40px rgba(192, 132, 252, 0.2);
        border: 2px solid rgba(168, 85, 247, 0.3);
        transition: 0.3s;
        background-color: transparent;
    }
    .home-banner-container {
        display: block;
        width: fit-content;      /* size to content (the image) */
        margin: 0 auto;          /* center horizontally */
        border-radius: 15px;
        position: relative;
        box-shadow: 0 8px 30px rgba(0,0,0,0.45),
                    0 0 30px rgba(168,85,247,0.15);
        border: 2px solid rgba(168, 85, 247, 0.18);
        overflow: hidden;
        background-color: rgba(10,6,20,0.55);
    }
    .home-banner-container::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(18,6,37,0.18), rgba(6,2,18,0.45));
        pointer-events: none;
    }
    .home-banner:hover {
        transform: scale(1.01);
        box-shadow: 0 0 30px rgba(168, 85, 247, 0.6),
                    0 0 60px rgba(192, 132, 252, 0.3);
        border-color: rgba(168, 85, 247, 0.5);
    }

    /* CARD – ukuran sedang */
    .card-glow {
        transition: 0.35s ease;
        border-radius: 15px;
        max-width: 320px;     /* <<< perkecil lebar card */
        margin: 0 auto;       /* center di kolom */
        padding: 1rem;        /* padding sedang */
        box-sizing: border-box;
    }
    .card-glow:hover {
        transform: translateY(-5px);
        box-shadow: 0 0 20px rgba(168, 85, 247, 0.5),
                    0 0 40px rgba(192, 132, 252, 0.3);
        border-color: #a855f7;
    }

    /* Wrapper gambar di dalam card */
    .card-img-wrapper {
        width: 100%;
        max-width: 260px;          /* <<< gambar juga lebih kecil */
        margin: 0 auto 0.75rem auto;
        border-radius: 12px;
        overflow: hidden;
        background: linear-gradient(180deg,#0f0b14,#160922);
        box-shadow: inset 0 0 0 6px rgba(0,0,0,0.25),
                    0 8px 20px rgba(0,0,0,0.45);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .card-img-wrapper img.card-img {
        width: 100%;
        height: auto;
        object-fit: contain;
        display: block;
    }
</style>

<div class="min-h-screen py-10 px-4 fade-in">

    <!-- TITLE -->
    <h1 class="text-4xl font-extrabold mb-10 text-center neon-title uppercase tracking-wide">
        SELAMAT DATANG DI WEBSITE TOPUP KUU
    </h1>

    <!-- Banner Image -->
    <div class="mb-12 fade-in">
        <div class="home-banner-container">
            <img src="{{ asset('uploads/GAMBAR HOME1.jpg') }}" class="home-banner" alt="Banner">
        </div>
    </div>

    <!-- Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-6xl mx-auto mb-10 fade-in">
        <!-- Card 1 -->
        <div class="bg-[#1a0b2e]/60 backdrop-blur-md text-white border border-purple-500/30 text-center card-glow">
            <div class="card-img-wrapper">
                <img src="{{ asset('uploads/PROMO SPESIAL.jpg') }}" class="card-img" alt="Promo">
            </div>
            <h3 class="text-lg font-semibold mb-2 text-[#c084fc]">Promo Spesial</h3>
            <p class="text-sm text-gray-300">Diskon menarik setiap hari untuk semua game.</p>
        </div>

        <!-- Card 2 -->
        <div class="bg-[#1a0b2e]/60 backdrop-blur-md text-white border border-purple-500/30 text-center card-glow">
            <div class="card-img-wrapper">
                <img src="{{ asset('uploads/GAMBAR TOP UP INSTANDSjpg.jpg') }}" class="card-img" alt="Top Up">
            </div>
            <h3 class="text-lg font-semibold mb-2 text-[#c084fc]">Top Up Instant</h3>
            <p class="text-sm text-gray-300">Proses super cepat hanya hitungan detik.</p>
        </div>
    </div>

</div>
@endsection
