<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['wallet.user', 'relatedTransaction']);

        // Filter Tipe Transaksi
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

        // Filter Tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $transactions = $query->latest()->paginate(20)->withQueryString();
        return view('admin.transactions.index', compact('transactions'));
    }
}