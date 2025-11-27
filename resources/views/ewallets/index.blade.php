@extends('layouts.app')
@section('title', 'Voucher Game')
@section('content')

<div class="py-10">

<style>
    .page-title {
        font-size: 32px;
        font-weight: 800;
        letter-spacing: 2px;
        color: #c084fc;
        margin-bottom: 20px;
        text-align: center;
        text-shadow: 0 0 15px rgba(192, 132, 252, 0.8), 0 0 30px rgba(168, 85, 247, 0.5);
    }

    .category-title {
        font-size: 28px;
        font-weight: 700;
        letter-spacing: 1px;
        color: #ec4899;
        margin: 40px 0 30px 0;
        text-align: center;
        text-shadow: 0 0 10px rgba(236, 72, 153, 0.6), 0 0 20px rgba(244, 114, 182, 0.4);
    }

    .game-container {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 40px;
        width: 100%;
        margin-bottom: 60px;
    }

    /* Card dark mode */
    .game-card {
        width: 220px;
        height: 280px;
        background: rgba(26, 11, 46, 0.6);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(168, 85, 247, 0.3);
        border-radius: 15px;
        box-shadow: 0 0 15px rgba(168, 85, 247, 0.2);
        text-align: center;
        padding: 20px;
        transition: 0.3s;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
    }

    .game-card:hover {
        transform: scale(1.07);
        box-shadow: 0 0 25px rgba(168, 85, 247, 0.6), 0 0 50px rgba(192, 132, 252, 0.3);
        border-color: #a855f7;
    }

    .game-card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        background: #1a1a1a;
        border-radius: 10px;
        border: 2px solid #2D2D44;
    }

    .game-name {
        margin-top: 12px;
        font-size: 18px;
        color: white;
        text-transform: uppercase;
        font-weight: 400;
    }

    a.game-link:hover .game-name {
        color: #c084fc;
        text-shadow: 0 0 10px rgba(192, 132, 252, 0.8);
    }
</style>

<div class="max-w-6xl mx-auto">

    <h1 class="page-title">🎫 VOUCHER GAME & 🎮 GAME</h1>

    {{-- topupPanel will be injected after the games list when user clicks a game (see bottom JS) --}}

    @php
        // Helper: try to find an image file under public/uploads or public/uploads/games
        // Matches by slug/title/code and common aliases; checks many extensions.
        function find_game_image(array $keys) {
            $dirs = [public_path('uploads/games'), public_path('uploads')];
            $allFiles = [];

            foreach ($dirs as $dir) {
                if (!is_dir($dir)) continue;
                $files = array_values(array_filter(scandir($dir), function($f) use ($dir) {
                    return is_file($dir . DIRECTORY_SEPARATOR . $f) && !in_array($f, ['.', '..']);
                }));
                foreach ($files as $f) {
                    $allFiles[] = ['dir' => $dir, 'file' => $f];
                }
            }

            $normalize = function($s) {
                $s = (string) $s;
                $s = mb_strtolower($s);
                $s = preg_replace('/\.[a-z0-9]{1,5}$/i', '', $s); // strip trailing ext if present
                $s = preg_replace('/[^a-z0-9]+/u', '', $s);
                return $s;
            };

            $normKeys = array_map($normalize, $keys);

            // alias substrings to help match common short names
            $aliasMap = [
                'ml' => ['mobilelegends','mobile','ml','mlbb'],
                'pubg' => ['pubg','pubgmobile','pubgm','pubg mobile'],
                'freefire' => ['freefire','ff','garena','free fire'],
                'honor' => ['honor','honorofthekings','honorofkings','honorofking'],
                'steam' => ['steam','steamwallet','steam wallet'],
                'google' => ['google','play','googleplay','playstore','google play','gplay'],
                'amazon' => ['amazon','amazonvoucher','amazon voucher','amzn']
            ];

            // Prefer exact/close matches first
            foreach ($allFiles as $entry) {
                $name = pathinfo($entry['file'], PATHINFO_FILENAME);
                $normName = $normalize($name);
                foreach ($normKeys as $k) {
                    if ($k === '') continue;
                    if ($normName === $k || strpos($normName, $k) !== false || strpos($k, $normName) !== false) {
                        return asset(str_replace(public_path(), '', $entry['dir']) . '/' . $entry['file']);
                    }
                }
            }

            // Alias-based matching
            foreach ($allFiles as $entry) {
                $name = pathinfo($entry['file'], PATHINFO_FILENAME);
                $normName = $normalize($name);
                foreach ($aliasMap as $alias => $variants) {
                    foreach ($variants as $a) {
                        $na = $normalize($a);
                        if ($na === '') continue;
                        if (strpos($normName, $na) !== false) {
                            // check if any key references this alias
                            foreach ($normKeys as $k) {
                                if ($k === '') continue;
                                if (strpos($k, $na) !== false || strpos($na, $k) !== false) {
                                    return asset(str_replace(public_path(), '', $entry['dir']) . '/' . $entry['file']);
                                }
                            }
                            // if no key contains alias, still return (good candidate)
                            return asset(str_replace(public_path(), '', $entry['dir']) . '/' . $entry['file']);
                        }
                    }
                }
            }

            // try common filenames for keys with extensions
            $exts = ['png','jpg','jpeg','webp','gif'];
            foreach ($dirs as $dir) {
                foreach ($keys as $k) {
                    if (!$k) continue;
                    $simple = preg_replace('/[^a-z0-9\-]+/i', '-', strtolower($k));
                    $simple = trim($simple, '-');
                    foreach ($exts as $e) {
                        $p = $dir . DIRECTORY_SEPARATOR . $simple . '.' . $e;
                        if (file_exists($p)) {
                            return asset(str_replace(public_path(), '', $dir) . '/' . basename($p));
                        }
                    }
                }
            }

            return null;
        }
    @endphp

    {{-- Top: Voucher Game (3 cards) --}}
    <h2 class="category-title">🎫 VOUCHER GAME</h2>
    <div class="game-container">
        @php
            $vouchers = [
                ['slug'=>'steam-wallet','title'=>'STEAM WALLET'],
                ['slug'=>'google-play','title'=>'GOOGLE PLAY'],
                ['slug'=>'amazon-voucher','title'=>'AMAZON VOUCHER'],
            ];
        @endphp
        @foreach($vouchers as $v)
            @php
                // For Amazon Voucher, always use GAMBAR AMZON.jpg from uploads
                if ($v['slug'] === 'amazon-voucher') {
                    $imgPath = public_path('uploads/GAMBAR AMZON.jpg');
                    $imgUrl = file_exists($imgPath) ? asset('uploads/GAMBAR AMZON.jpg') : 'https://via.placeholder.com/220x180?text=AMAZON';
                } else {
                    // try matching by slug/title and expanded alternates; search both uploads and uploads/games
                    $keys = [$v['slug'], $v['title'], str_replace('-', '', $v['slug']), str_replace('-', ' ', $v['title'])];
                    // add common short names
                    if ($v['slug'] === 'steam-wallet') {
                        $keys[] = 'steam'; $keys[] = 'steam wallet';
                    } elseif ($v['slug'] === 'google-play') {
                        $keys[] = 'googleplay'; $keys[] = 'google play'; $keys[] = 'playstore';
                    }

                    $imgUrl = find_game_image($keys);

                    // additional explicit fallback checks (uploads and uploads/games, various extensions)
                    if (! $imgUrl) {
                        $candidates = [];
                        $baseNames = [
                            $v['slug'],
                            str_replace('-', '_', $v['slug']),
                            str_replace('-', ' ', $v['slug']),
                            $v['title'],
                        ];
                        $exts = ['png','jpg','jpeg','webp','gif'];
                        foreach (['uploads/games','uploads'] as $d) {
                            foreach ($baseNames as $bn) {
                                $bnClean = preg_replace('/[^a-z0-9\-]+/i','-',trim(strtolower($bn)));
                                $bnClean = trim($bnClean, '-');
                                foreach ($exts as $e) {
                                    $candidates[] = $d . '/' . $bnClean . '.' . $e;
                                    $candidates[] = $d . '/' . $bnClean . '-placeholder.' . $e;
                                }
                            }
                        }
                        foreach ($candidates as $cand) {
                            if (file_exists(public_path($cand))) {
                                $imgUrl = asset($cand);
                                break;
                            }
                        }
                    }

                    if (! $imgUrl) {
                        $imgUrl = 'https://via.placeholder.com/220x180?text=' . urlencode($v['title']);
                    }
                }
            @endphp

            <a href="{{ route('voucher.show', $v['slug']) }}" style="text-decoration:none;">
                <div class="game-card">
                    <img src="{{ $imgUrl }}" alt="{{ $v['title'] }}" onerror="this.src='https://via.placeholder.com/220x180?text='+encodeURIComponent('{{ $v['title'] }}')">
                    <p class="game-name">{{ $v['title'] }}</p>
                </div>
            </a>
        @endforeach
    </div>

    {{-- Bottom: Games from DB (show images that exist in uploads/games) --}}
    <h2 class="category-title">🎮 GAME</h2>
    <div class="game-container">
        @php
            $dbGames = \App\Models\Game::where('category','!=','ewallet')->orWhereNull('category')->get();
        @endphp
        @foreach($dbGames as $g)
            @php
                // prefer explicit image field
                $imgUrl = null;
                if (!empty($g->image) && file_exists(public_path($g->image))) {
                    $imgUrl = asset($g->image);
                } elseif (!empty($g->image) && file_exists(public_path('uploads/games/' . basename($g->image)))) {
                    $imgUrl = asset('uploads/games/' . basename($g->image));
                }

                if (! $imgUrl) {
                    $imgUrl = find_game_image([$g->code ?? '', $g->title ?? '', (string)$g->id]);
                }

                if (! $imgUrl) {
                    $imgUrl = 'https://via.placeholder.com/220x180?text=' . urlencode($g->title ?? 'Game');
                }
            @endphp

            @php
                // Determine if this game should be purchased via the purchase page (static list)
                $purchaseMap = [
                    'minecraft' => 'minecraft',
                    'gta' => 'gta-v',
                    'gta v' => 'gta-v',
                    'gta5' => 'gta-v',
                    'black' => 'black-myth-wukong',
                    'wukong' => 'black-myth-wukong',
                    'battlefield' => 'battlefield-6'
                ];
                $buySlug = null;
                $hay = strtolower($g->title ?? $g->code ?? '');
                foreach ($purchaseMap as $k => $slug) {
                    if (strpos($hay, $k) !== false) { $buySlug = $slug; break; }
                }
            @endphp

            @if($buySlug)
                <a href="{{ route('buy.game.show', $buySlug) }}" style="text-decoration:none;">
                    <div class="game-card">
                        <img src="{{ $imgUrl }}" alt="{{ $g->title ?? 'Game' }}" onerror="this.src='https://via.placeholder.com/220x180?text='+encodeURIComponent('{{ $g->title ?? 'Game' }}')">
                        <p class="game-name">{{ $g->title ?? 'Game' }}</p>
                    </div>
                </a>
            @else
                <a href="{{ url('/topup/' . $g->id) }}" class="game-link" data-game-id="{{ $g->id }}" style="text-decoration:none;">
                    <div class="game-card">
                        <img src="{{ $imgUrl }}" alt="{{ $g->title ?? 'Game' }}" onerror="this.src='https://via.placeholder.com/220x180?text='+encodeURIComponent('{{ $g->title ?? 'Game' }}')">
                        <p class="game-name">{{ $g->title ?? 'Game' }}</p>
                    </div>
                </a>
            @endif
        @endforeach
    </div>

    {{-- Container where topup partial will be loaded (inserted here so it appears below games) --}}
    <div id="topupPanel" class="max-w-4xl mx-auto mb-8" style="display:none;"></div>

</div>

<script>
    // Intercept clicks only on topup links (those that point to /topup/) to load the topup form inline
    document.addEventListener('DOMContentLoaded', function(){
        const links = document.querySelectorAll('a.game-link');
        const panel = document.getElementById('topupPanel');

        links.forEach(a => {
            a.addEventListener('click', function(e){
                const href = this.getAttribute('href') || this.href || '';
                // only intercept links that are topup URLs
                if (! href.includes('/topup/')) return; // allow normal navigation for purchase links

                e.preventDefault();
                const gameId = this.dataset.gameId;
                if (! gameId) return window.location = this.href;

                fetch('/topup/' + encodeURIComponent(gameId) + '?partial=1', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(r => {
                        if (!r.ok) throw new Error('Failed to load');
                        return r.text();
                    })
                    .then(html => {
                        // insert panel after the game container so it appears below the games
                        const container = document.querySelector('.game-container');
                        if (container && panel && panel.parentNode !== container.parentNode) {
                            container.parentNode.insertBefore(panel, container.nextSibling);
                        }
                        panel.innerHTML = html;
                        panel.style.display = '';
                        panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        Array.from(panel.querySelectorAll('script')).forEach(s => {
                            const ns = document.createElement('script');
                            if (s.src) { ns.src = s.src; } else { ns.textContent = s.textContent; }
                            document.body.appendChild(ns);
                            ns.parentNode.removeChild(ns);
                        });
                    })
                    .catch(err => {
                        console.error(err);
                        window.location = this.href;
                    });
            });
        });
    });
</script>

@endsection
