<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MiniGame;
use Illuminate\Support\Facades\Auth;

class MiniGameController extends Controller
{
    /**
     * Tampilkan halaman Mini Game
     */
    public function index()
    {
        $userId = Auth::id();

        // Hitung jumlah spin hari ini
        $todaySpins = MiniGame::where('user_id', $userId)
            ->whereDate('created_at', now()->toDateString())
            ->count();

        // Total reward hari ini
        $todayTotal = MiniGame::where('user_id', $userId)
            ->whereDate('created_at', now()->toDateString())
            ->sum('reward');

        return view('mini.index', compact('todaySpins', 'todayTotal'));
    }

    /**
     * Proses spin roda / reward
     */
    public function reward(Request $request)
    {
        $userId = Auth::id();

        $todaySpins = MiniGame::where('user_id', $userId)
            ->whereDate('created_at', now()->toDateString())
            ->count();

        $todayTotal = MiniGame::where('user_id', $userId)
            ->whereDate('created_at', now()->toDateString())
            ->sum('reward');

        $maxDailyReward = 150; // maksimal perak per hari
        $maxDailySpins = 3;    // maksimal spin per hari

        if ($todaySpins >= $maxDailySpins) {
            return back()->with('error', 'Kamu sudah spin 3 kali hari ini!');
        }

        if ($todayTotal >= $maxDailyReward) {
            return back()->with('error', 'Total reward hari ini sudah mencapai 150 perak!');
        }

        // Definisi segmen yang sama seperti di front-end
        $segments = [20,30,15,50,70,25,35,40];

        // Filter segmen yang masih memungkinkan tanpa melewati batas harian
        $remaining = $maxDailyReward - $todayTotal;
        $available = array_values(array_filter($segments, function($v) use ($remaining) {
            return $v <= $remaining;
        }));

        if (empty($available)) {
            // Jika tidak ada segmen yang muat, set reward menjadi sisa (bisa 0)
            $reward = max(0, $remaining);
            $index = null;
        } else {
            // Pilih random dari segmen yang tersedia
            $reward = $available[array_rand($available)];
            // cari index pertama yang cocok (untuk konsistensi gunakan index dari segments)
            $index = array_search($reward, $segments);
            if ($index === false) {
                $index = 0;
            }
        }

        MiniGame::create([
            'user_id' => $userId,
            'reward'  => $reward,
            'meta'    => ['segment_index' => $index]
        ]);

        // Jika request AJAX / fetch, kembalikan JSON dengan index & reward
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'index' => $index,
                'reward' => $reward
            ]);
        }

        return back()->with('success', "Selamat! Kamu mendapatkan $reward perak.");
    }

    /**
     * Gunakan voucher jika total reward >= 1500
     */
    public function useVoucher()
    {
        $totalReward = MiniGame::where('user_id', Auth::id())->sum('reward');

        if ($totalReward >= 1500) {
            // Logika voucher bisa dikembangkan di sini
            // Contoh: Kurangi reward setelah voucher digunakan
            MiniGame::create([
                'user_id' => Auth::id(),
                'reward' => -1500 // kurangi reward yang dipakai voucher
            ]);

            return back()->with('success', 'Voucher berhasil digunakan untuk top-up ≥ 2000 IDR!');
        }

        return back()->with('error', 'Reward belum cukup untuk menggunakan voucher (≥ 1500 perak).');
    }
}
