<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wallet;
use App\Services\WalletService;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    protected WalletService $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    public function index(Request $request)
    {
        $query = Wallet::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('wallet_number', 'like', "%{$request->search}%")
                  ->orWhereHas('user', fn($q) => $q->where('name', 'like', "%{$request->search}%"));
        }

        $wallets = $query->latest()->paginate(15)->withQueryString();
        return view('admin.wallets.index', compact('wallets'));
    }

    public function toggleStatus(Wallet $wallet)
    {
        $updated = $this->walletService->toggleStatus($wallet);
        
        return back()->with('success', 
            "Status wallet {$updated->wallet_number} diubah menjadi {$updated->status}."
        );
    }
}