<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TopUp;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class PurchaseController extends Controller
{
    // Static list: minecraft, gta-v, black-myth-wukong, battlefield-6
    public function show(Request $r, $slug)
    {
        $available = ['minecraft','gta-v','black-myth-wukong','battlefield-6'];
        if (!in_array($slug, $available)) abort(404);

        $titles = [
            'minecraft' => 'Minecraft',
            'gta-v' => 'GTA V',
            'black-myth-wukong' => 'Black Myth: Wukong',
            'battlefield-6' => 'Battlefield 6'
        ];

        // Provide real package prices per game (example realistic values)
        $packages = [];
        if ($slug === 'black-myth-wukong') {
            $packages = [1048400, 1223300]; // as in screenshot approx
        } elseif ($slug === 'gta-v') {
            $packages = [299000, 599000, 1299000];
        } elseif ($slug === 'minecraft') {
            $packages = [79900, 149900];
        } elseif ($slug === 'battlefield-6') {
            $packages = [999000, 1499000];
        }

        return view('purchase.show', ['slug' => $slug, 'title' => $titles[$slug] ?? ucfirst($slug), 'packages' => $packages]);
    }

    public function process(Request $r, $slug)
    {
        $r->validate([
            'email' => 'required|email|max:150',
            'amount' => 'required|numeric|min:1'
        ]);

        $user = Auth::user();
        $orderId = 'TP' . time() . Str::upper(Str::random(6));

        // Ensure a Game exists for this static purchase; create minimal record if missing
        $gameCode = Str::upper(str_replace(['-',' '],'_',$slug));
        $game = \App\Models\Game::where('code', $gameCode)->first();
        if (! $game) {
            $game = \App\Models\Game::create([
                'code' => $gameCode,
                'title' => ucfirst(str_replace('-', ' ', $slug)),
                'category' => 'game',
                'description' => ucfirst(str_replace('-', ' ', $slug)),
                'image' => 'uploads/games/placeholder.svg',
                'denominations' => []
            ]);
        }

        $tx = TopUp::create([
            'order_id' => $orderId,
            'user_id' => $user ? $user->id : null,
            'game_id' => $game->id,
            'player_id' => $r->email ?? '-',
            'amount' => $r->amount,
            'nominal' => $r->amount,
            'metode' => 'purchase:'.$slug,
            'payment_method' => $r->payment_method ?? 'not-set',
            'currency' => 'IDR',
            'status' => 'pending',
            'meta' => array_merge(['game_slug' => $slug], $r->only(['email']))
        ]);

        return redirect()->route('checkout.show', ['topup' => $tx->id]);
    }
}
