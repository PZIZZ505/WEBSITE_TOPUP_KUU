@extends('layouts.app')

@section('title', 'Daftar Game')

@section('content')

<div class="py-10">

<style>
    .page-title {
        font-size: 40px;
        font-weight: 900;
        letter-spacing: 2px;
        color: #c084fc;
        margin-bottom: 50px;
        text-align: center;
        text-shadow: 0 0 20px rgba(192, 132, 252, 0.9), 0 0 40px rgba(168, 85, 247, 0.6);
    }

    .game-container {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 32px;
        max-width: 1000px;
        width: 100%;
        margin: 0 auto;
        justify-items: center;
    }

    /* Card dark mode */
    .game-card {
        width: 240px;
        height: 310px;
        background: rgba(26, 11, 46, 0.7);
        backdrop-filter: blur(10px);
        border: 1.5px solid rgba(168, 85, 247, 0.3);
        border-radius: 18px;
        box-shadow: 0 8px 25px rgba(168, 85, 247, 0.2);
        text-align: center;
        padding: 20px;
        transition: 0.3s ease;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        cursor: pointer;
    }

    .game-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(168, 85, 247, 0.4);
        border-color: #a855f7;
    }

    .game-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        background: #1a1a1a;
        border-radius: 12px;
        border: 2px solid rgba(45, 45, 68, 0.5);
    }

    .game-name {
        margin-top: 16px;
        font-size: 16px;
        color: white;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.5px;
        line-height: 1.5;
        word-wrap: break-word;
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .game-container { grid-template-columns: repeat(3, 1fr); gap: 28px; }
    }
    @media (max-width: 768px) {
        .game-container { grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .game-card { width: auto; }
    }
    @media (max-width: 480px) {
        .game-container { grid-template-columns: repeat(1, 1fr); }
    }

    a.game-link:hover .game-name {
        color: #c084fc;
    }
</style>

<h1 class="page-title"> DAFTAR GAME</h1>

<div class="game-container">
    @foreach ($games as $game)
        @if(isset($game->category) && $game->category === 'ewallet')
            @continue
        @endif

        @php
            $placeholder = 'https://via.placeholder.com/240x200?text=' . urlencode($game->name ?? $game->title);
            $imgPath = $placeholder;

            $tryFiles = [];
            if (!empty($game->image)) {
                $tryFiles[] = $game->image;
                $tryFiles[] = 'uploads/games/' . basename($game->image);
            }

            $titleSlug = strtolower(preg_replace('/[^a-z0-9]+/i','-', trim($game->title ?? $game->name ?? '')));
            $codeSlug = strtolower(str_replace(['_'], ['-'], $game->code ?? ''));
            $variants = [$titleSlug, $codeSlug, $game->id ?? null];
            $exts = ['png','jpg','jpeg','webp'];

            foreach ($variants as $v) {
                if (! $v) continue;
                foreach ($exts as $e) {
                    $tryFiles[] = 'uploads/games/' . $v . '.' . $e;
                    $tryFiles[] = 'uploads/games/' . $v . '-placeholder.' . $e;
                }
            }

            foreach ($tryFiles as $f) {
                if (empty($f)) continue;
                $candidate = $f;
                if (! str_contains($candidate, 'uploads/games')) {
                    $candidate = 'uploads/games/' . ltrim($candidate, '/');
                }
                if (file_exists(public_path($candidate))) {
                    $imgPath = asset($candidate);
                    break;
                }
            }
        @endphp

        <a href="{{ url('/topup/' . $game->id) }}" class="game-link" style="text-decoration:none;">
            <div class="game-card">
                <img src="{{ $imgPath }}" alt="{{ $game->name ?? $game->title }}" onerror="this.src='{{ $placeholder }}'">
                <p class="game-name">{{ $game->name ?? $game->title }}</p>
            </div>
        </a>
    @endforeach
</div>

@if(method_exists($games, 'links'))
    <div class="mt-12 flex justify-center">
        {{ $games->links() }}
    </div>
@endif

</div>

@endsection
