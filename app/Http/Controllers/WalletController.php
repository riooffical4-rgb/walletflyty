<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Wallet;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    protected WalletService $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    /**
     * Tampilkan detail wallet & ringkasan transaksi user yang login
     */
    public function show(Request $request)
    {
        $user = Auth::user();
        $wallet = $user->wallet;

        // Jika wallet belum ada (edge case), buat otomatis
        if (!$wallet) {
            $wallet = $this->walletService->createWallet($user);
        }

        // Ringkasan statistik untuk dashboard wallet
        $stats = [
            'total_in' => Transaction::where('wallet_id', $wallet->id)
                ->whereIn('type', ['top_up', 'transfer_in'])
                ->where('status', 'success')
                ->sum('amount'),
            
            'total_out' => Transaction::where('wallet_id', $wallet->id)
                ->whereIn('type', ['transfer_out', 'withdraw'])
                ->where('status', 'success')
                ->sum('amount'),
            
            'total_transactions' => Transaction::where('wallet_id', $wallet->id)->count(),
        ];

        // 5 Transaksi terakhir
        $recentTransactions = $wallet->transactions()
            ->latest()
            ->take(10)
            ->get();

        return view('user.wallet.show', compact('wallet', 'stats', 'recentTransactions'));
    }

    /**
     * Admin: Toggle status wallet (Active <-> Inactive)
     */
    public function toggleStatus(Request $request, Wallet $wallet)
    {
        // Validasi dasar via policy atau middleware admin sudah dilakukan di route
        $updatedWallet = $this->walletService->toggleStatus($wallet);

        return back()->with('success', "Status wallet berhasil diubah menjadi {$updatedWallet->status}.");
    }

    /**
     * Admin: Lihat semua wallet (opsional, untuk halaman admin)
     */
    public function index(Request $request)
    {
        $query = Wallet::with(['user', 'transactions']);

        // Filter berdasarkan status jika ada parameter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by wallet number or user name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$search}%"))
                  ->orWhere('wallet_number', 'like', "%{$search}%");
        }

        $wallets = $query->latest()->paginate(15);

        return view('admin.wallets.index', compact('wallets'));
    }
}