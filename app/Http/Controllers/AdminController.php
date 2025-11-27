<?php

namespace App\Http\Controllers;

use App\Models\TopUp;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Check admin access
        if (!auth()->check() || !auth()->user()->is_admin) {
            return redirect()->route('admin.login');
        }

        $stats = [
            'total' => TopUp::count(),
            'pending' => TopUp::where('status', 'pending')->count(),
            'success' => TopUp::where('status', 'success')->count(),
            'revenue' => TopUp::where('status', 'success')->sum('amount'),
        ];

        $recentTransactions = TopUp::with('game', 'user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentTransactions'));
    }

    public function transactions()
    {
        // Check admin access
        if (!auth()->check() || !auth()->user()->is_admin) {
            return redirect()->route('admin.login');
        }

        $transactions = TopUp::with('game', 'user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.transactions', compact('transactions'));
    }

    public function updateStatus(Request $request, TopUp $topup)
    {
        // Check admin access
        if (!auth()->check() || !auth()->user()->is_admin) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'status' => 'required|in:pending,success,failed'
        ]);

        $topup->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Status transaksi berhasil diupdate!');
    }
}
