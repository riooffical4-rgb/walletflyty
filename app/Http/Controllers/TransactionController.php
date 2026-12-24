<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    /**
     * Tampilkan riwayat transaksi dengan filter
     */
    public function index(Request $request)
    {
        // Mulai query dari wallet user yang login
        $query = Auth::user()->wallet->transactions()
            ->with(['relatedTransaction', 'topUp', 'withdrawal']); // Eager load relasi terkait

        // Filter Jenis Transaksi
        if ($request->filled('type')) {
            $validTypes = ['top_up', 'transfer_in', 'transfer_out', 'withdraw'];
            if (in_array($request->type, $validTypes)) {
                $query->where('type', $request->type);
            }
        }

        // Filter Status
        if ($request->filled('status')) {
            $validStatuses = ['pending', 'success', 'failed', 'rejected'];
            if (in_array($request->status, $validStatuses)) {
                $query->where('status', $request->status);
            }
        }

        // Filter Rentang Tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Urutkan terbaru & paginate
        $transactions = $query->latest()->paginate(20)->withQueryString(); 
        // withQueryString() agar filter tetap ada saat pindah halaman pagination

        return view('user.transactions.index', compact('transactions'));
    }

    /**
     * Tampilkan detail satu transaksi berdasarkan reference_code
     */
    public function show(string $referenceCode)
    {
        // Pastikan transaksi ini MILIK wallet user yang login (Security!)
        $transaction = Transaction::where('reference_code', $referenceCode)
            ->whereHas('wallet.user', fn($q) => $q->where('id', Auth::id()))
            ->with(['relatedTransaction', 'topUp', 'withdrawal'])
            ->firstOrFail();

        return view('user.transactions.show', compact('transaction'));
    }
}