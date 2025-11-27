<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TopUp;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\Game;

class VoucherController extends Controller
{
    // Show voucher purchase page for slug (steam-wallet, google-play, amazon)
    public function show(Request $r, $slug)
    {
        $available = ['steam-wallet','google-play','amazon-voucher'];
        if (!in_array($slug, $available)) abort(404);

        $data = [
            'slug' => $slug,
            'title' => match($slug) {
                'steam-wallet' => 'Steam Wallet',
                'google-play' => 'Google Play',
                'amazon-voucher' => 'Amazon Voucher',
                default => ucfirst($slug)
            }
        ];

        return view('voucher.show', $data);
    }

    // Process voucher purchase -> create TopUp and redirect to checkout
    public function process(Request $r, $slug)
    {
        $r->validate([
            'email_or_user' => 'required|string|max:100',
            'amount' => 'required|numeric|min:1000'
        ]);

        $user = Auth::user();
        $orderId = 'TP' . time() . Str::upper(Str::random(6));

        // Ensure a related Game exists for this voucher type (to satisfy non-null foreign key)
        $gameCode = match($slug) {
            'steam-wallet' => 'STEAM_WALLET',
            'google-play' => 'GOOGLE_PLAY',
            'amazon-voucher' => 'AMAZON_VOUCHER',
            default => Str::upper(str_replace(['-',' '],'_',$slug))
        };

        $game = Game::where('code', $gameCode)->first();
        if (! $game) {
            // determine a title for the placeholder
            $title = match($slug) {
                'steam-wallet' => 'Steam Wallet',
                'google-play' => 'Google Play',
                'amazon-voucher' => 'Amazon Voucher',
                default => ucfirst(str_replace('-', ' ', $slug))
            };
            // create a minimal placeholder game entry
            $game = Game::create([
                'code' => $gameCode,
                'title' => $title,
                'category' => 'ewallet',
                'description' => $title,
                'image' => 'uploads/games/placeholder.svg',
                'denominations' => []
            ]);
        }

        $tx = TopUp::create([
            'order_id' => $orderId,
            'user_id' => $user ? $user->id : null,
            'game_id' => $game->id,
            'player_id' => $r->email_or_user,
            'amount' => $r->amount,
            'nominal' => $r->amount,
            'metode' => $slug,
            'payment_method' => $r->payment_method ?? 'not-set',
            'currency' => 'IDR',
            'status' => 'pending',
            'meta' => array_merge(['voucher_type' => $slug], $r->only(['email_or_user']))
        ]);

        return redirect()->route('checkout.show', ['topup' => $tx->id]);
    }
}
