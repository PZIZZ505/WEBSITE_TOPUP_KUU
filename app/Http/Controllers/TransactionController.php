<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TopUp;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller 
{
    // Tampilkan daftar transaksi user
    public function index()
    {
        $txs = TopUp::where('user_id', Auth::id())->latest()->paginate(10);
        return view('transactions.index', compact('txs'));
    }

    // Tampilkan detail transaksi tertentu
    public function show(TopUp $tx)
    {
        // Pastikan user hanya bisa melihat transaksi miliknya
        if ($tx->user_id !== Auth::id()) {
            abort(403, 'Anda tidak diizinkan melihat transaksi ini.');
        }

        return view('transactions.show', compact('tx'));
    }

    // Tampilkan halaman sukses pembayaran
    public function success(TopUp $tx)
    {
        // Pastikan user hanya bisa melihat transaksi miliknya
        if ($tx->user_id !== Auth::id()) {
            abort(403, 'Anda tidak diizinkan melihat halaman ini.');
        }

        // Hanya tampilkan halaman ketika status sudah success
        if ($tx->status !== 'success') {
            return redirect()->route('transactions.show', $tx)
                ->with('error', 'Pembayaran belum selesai.');
        }

        return view('transactions.success', compact('tx'));
    }
}
    