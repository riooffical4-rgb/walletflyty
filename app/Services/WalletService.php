<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WalletService
{
    public function createWallet(User $user): Wallet
    {
        return Wallet::create([
            'user_id' => $user->id,
            'wallet_number' => $this->generateWalletNumber(),
            'balance' => 0,
            'status' => 'active',
        ]);
    }

    public function recordTransaction(
        Wallet $wallet, 
        string $type, 
        float $amount, 
        string $description = '', 
        ?int $relatedTransactionId = null,
        array $metadata = []
    ): Transaction {
        
        return DB::transaction(function () use ($wallet, $type, $amount, $description, $relatedTransactionId, $metadata) {
            
            $lockedWallet = Wallet::where('id', $wallet->id)->lockForUpdate()->first();

            if (!$lockedWallet || $lockedWallet->status !== 'active') {
                throw new \Exception('Wallet tidak aktif atau tidak ditemukan.');
            }

            $isDebit = in_array($type, ['top_up', 'transfer_in']);
            $changeAmount = $isDebit ? $amount : -$amount;

            if (($lockedWallet->balance + $changeAmount) < 0) {
                throw new \InvalidArgumentException('Saldo tidak mencukupi untuk transaksi ini.');
            }

            $balanceBefore = $lockedWallet->balance;
            $balanceAfter = $balanceBefore + $changeAmount;

            $transaction = Transaction::create([
                'reference_code' => $this->generateReferenceCode(),
                'type' => $type,
                'amount' => abs($amount),
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'status' => 'success',
                'description' => $description,
                'wallet_id' => $lockedWallet->id,
                'related_transaction_id' => $relatedTransactionId,
                'metadata' => $metadata,
            ]);

            $lockedWallet->update(['balance' => $balanceAfter]);

            return $transaction;
        });
    }

    public function toggleStatus(Wallet $wallet): Wallet
    {
        $newStatus = $wallet->status === 'active' ? 'inactive' : 'active';
        $wallet->update(['status' => $newStatus]);
        return $wallet->fresh();
    }

    private function generateWalletNumber(): string
    {
        do {
            $number = 'WF-' . strtoupper(Str::random(8));
        } while (Wallet::where('wallet_number', $number)->exists());
        return $number;
    }

    private function generateReferenceCode(): string
    {
        do {
            $code = 'TRX-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Transaction::where('reference_code', $code)->exists());
        
        return $code;
    }
}