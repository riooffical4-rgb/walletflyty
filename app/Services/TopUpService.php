<?php

namespace App\Services;

use App\Models\TopUp;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TopUpService
{
    protected WalletService $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    /**
     * PROSES TOP UP INSTAN
     * Saldo bertambah seketika tanpa verifikasi admin & tanpa upload bukti.
     */
    public function processInstantTopUp(User $user, float $amount): void
    {
        // Validasi wallet aktif
        if (!$user->wallet || $user->wallet->status !== 'active') {
            throw new \Exception('Wallet Anda tidak aktif. Hubungi administrator.');
        }

        DB::transaction(function () use ($user, $amount) {
            
            // 1. Catat ke Ledger (Ini yang menambah saldo secara aman)
            $transaction = $this->walletService->recordTransaction(
                wallet: $user->wallet,
                type: 'top_up',
                amount: $amount,
                description: "Top up instan via sistem",
                metadata: ['method' => 'instant', 'source' => 'web']
            );

            // 2. Buat Arsip Top Up (Status langsung approved untuk riwayat)
            TopUp::create([
                'user_id'        => $user->id,
                'wallet_id'      => $user->wallet->id,
                'transaction_id' => $transaction->id, // Link ke ledger
                'amount'         => $amount,
                'status'         => 'approved',
                'approved_by'    => null, // Null berarti sistem otomatis
                'approved_at'    => now(),
            ]);
        });
    }

    /**
     * Method submit lama (dengan upload bukti) - SUDAH TIDAK DIGUNAKAN
     * Bisa dihapus atau dibiarkan sebagai cadangan jika ingin mengembalikan fitur manual nanti.
     */
    /* 
    public function submit(User $user, float $amount, string $proofPath): TopUp
    {
        return DB::transaction(function () use ($user, $amount, $proofPath) {
            if (!$user->wallet || $user->wallet->status !== 'active') {
                Storage::disk('public')->delete($proofPath);
                throw new \Exception('Wallet tidak aktif.');
            }

            return TopUp::create([
                'user_id' => $user->id,
                'wallet_id' => $user->wallet->id,
                'amount' => $amount,
                'payment_proof' => $proofPath,
                'status' => 'pending',
            ]);
        });
    }
    */
}