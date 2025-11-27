<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\TopUp;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class TopUpController extends Controller
{
    // Tampilkan halaman TopUp
    public function show(\Illuminate\Http\Request $request, Game $game)
    {
        // If requested via AJAX or `partial=1` query, return only the form partial
        if ($request->ajax() || $request->query('partial')) {
            return view('topup._partial', compact('game'));
        }

        return view('topup.show', compact('game'));
    }

    // Proses TopUp
    public function process(Request $r, Game $game)
    {
        // Validasi input
        $r->validate([
            'player_id'      => 'required|string|max:150',
            'email'          => 'required|email|max:150',
            'amount'         => 'required|numeric|min:1',
            'payment_method' => 'required|string',
        ]);

        $user = Auth::user();
        $orderId = 'TP' . time() . Str::upper(Str::random(6));

        // Pastikan amount yang dipilih memang ada di daftar denominasi game
        $amount = (float) $r->input('amount');
        $valid = false;
        $foundDenom = null;
        foreach ($game->denominations as $den) {
            $price = isset($den['price']) ? (float)$den['price'] : (isset($den['amount']) ? (float)$den['amount'] : null);
            if ($price === $amount) {
                $valid = true;
                $foundDenom = $den;
                break;
            }
        }

        if (! $valid) {
            return back()->with('error', 'Nominal yang dipilih tidak valid. Silakan pilih paket yang tersedia.');
        }

        // Simpan server_id atau meta lain jika ada
        $meta = [];
        if ($r->filled('server_id')) {
            $meta['server_id'] = $r->input('server_id');
        }
        // store buyer email for notifications
        $meta['buyer_email'] = $r->input('email');

        // Simpan data TopUp ke database
        $tx = TopUp::create([
            'order_id'       => $orderId,
            'user_id'        => $user->id,
            'game_id'        => $game->id,
            'player_id'      => $r->player_id,
            'amount'         => $amount,            // untuk transaksi (jumlah dibayar)
            'nominal'        => $amount,            // untuk checkout display
            'metode'         => $r->payment_method,    // untuk checkout display
            'payment_method' => $r->payment_method,    // simpan metode pembayaran
            'currency'       => 'IDR',
            'status'         => 'pending',
            'meta'           => $meta,
        ]);

        // Redirect ke halaman checkout dengan parameter topup
        return redirect()->route('checkout.show', ['topup' => $tx->id]);
    }
}
