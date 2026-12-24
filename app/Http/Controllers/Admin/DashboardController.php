<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TopUp;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'total_wallets' => Wallet::count(),
            'total_balance' => Wallet::sum('balance'),
            'total_transactions' => Transaction::count(),
            
            // Statistik Hari Ini
            'today_top_ups' => TopUp::whereDate('created_at', today())
                ->where('status', 'approved')->sum('amount'),
            'today_withdrawals' => Withdrawal::whereDate('created_at', today())
                ->where('status', 'approved')->sum('amount'),
            
            // Pending Actions (Badge Notifikasi Admin)
            'pending_top_ups' => TopUp::where('status', 'pending')->count(),
            'pending_withdrawals' => Withdrawal::where('status', 'pending')->count(),
        ];

        // Gabungkan aktivitas Top Up & Withdrawal terbaru
        $activities = collect();
        
        TopUp::with('user')->latest()->take(5)->get()->each(function ($t) use (&$activities) {
            $activities->push([
                'type' => 'top_up',
                'user_name' => $t->user->name,
                'amount' => $t->amount,
                'status' => $t->status,
                'created_at' => $t->created_at,
            ]);
        });

        Withdrawal::with('user')->latest()->take(5)->get()->each(function ($w) use (&$activities) {
            $activities->push([
                'type' => 'withdrawal',
                'user_name' => $w->user->name,
                'amount' => $w->amount,
                'status' => $w->status,
                'created_at' => $w->created_at,
            ]);
        });

        $recentActivities = $activities->sortByDesc('created_at')->take(8);

        return view('admin.dashboard', compact('stats', 'recentActivities'));
    }
}