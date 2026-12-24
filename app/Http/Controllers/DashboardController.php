<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\WalletService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $wallet = $user->wallet;

        // Defensive: Buat wallet otomatis jika hilang
        if (!$wallet) {
            app(WalletService::class)->createWallet($user);
            $wallet = $user->fresh()->wallet;
        }

        // Statistik Ringkas
        $stats = [
            'balance' => $wallet->balance,
            'total_in' => Transaction::where('wallet_id', $wallet->id)
                ->whereIn('type', ['top_up', 'transfer_in'])
                ->where('status', 'success')
                ->sum('amount'),
            'total_out' => Transaction::where('wallet_id', $wallet->id)
                ->whereIn('type', ['transfer_out', 'withdraw'])
                ->where('status', 'success')
                ->sum('amount'),
            'unread_notifications' => $user->unreadNotifications()->count(),
        ];

        // 5 Transaksi Terakhir
        $recentTransactions = $wallet->transactions()
            ->latest()
            ->take(5)
            ->get();

        // View diarahkan ke user.dashboard (Landing Page)
        return view('user.dashboard', compact('stats', 'recentTransactions'));
    }
}