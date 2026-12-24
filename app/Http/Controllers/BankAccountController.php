<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BankAccountController extends Controller
{
    public function index()
    {
        $accounts = Auth::user()->bankAccounts()->latest()->get();
        return view('user.wallet.bank-accounts.index', compact('accounts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'max:50'],
            'account_holder' => ['required', 'string', 'max:255'],
        ]);

        // Rekening pertama otomatis jadi primary
        $isPrimary = Auth::user()->bankAccounts()->count() === 0;
        
        Auth::user()->bankAccounts()->create([
            ...$validated,
            'is_primary' => $isPrimary,
        ]);

        return back()->with('success', 'Rekening bank berhasil ditambahkan.');
    }

    public function setPrimary(BankAccount $bankAccount)
    {
        // Security: Pastikan milik user sendiri
        if ($bankAccount->user_id !== Auth::id()) abort(403);

        // Reset semua primary
        Auth::user()->bankAccounts()->update(['is_primary' => false]);
        
        // Set yang ini jadi true
        $bankAccount->update(['is_primary' => true]);

        return back()->with('success', 'Rekening utama berhasil diperbarui.');
    }

    public function destroy(BankAccount $bankAccount)
    {
        if ($bankAccount->user_id !== Auth::id()) abort(403);
        
        $bankAccount->delete();
        
        return back()->with('success', 'Rekening bank dihapus.');
    }
}