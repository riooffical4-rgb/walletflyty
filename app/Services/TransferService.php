<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TransferService
{
    protected WalletService $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    public function transfer(User $sender, string $destination, float $amount, string $note = ''): array
    {
        return DB::transaction(function () use ($sender, $destination, $amount, $note) {
            
            if (!$sender->wallet || $sender->wallet->status !== 'active') {
                throw new \InvalidArgumentException('Wallet pengirim tidak aktif.');
            }

            $receiver = User::where('email', $destination)
                ->orWhereHas('wallet', fn($q) => $q->where('wallet_number', $destination))
                ->first();

            if (!$receiver) throw new \InvalidArgumentException('Penerima tidak ditemukan.');
            if ($receiver->id === $sender->id) throw new \InvalidArgumentException('Tidak dapat transfer ke akun sendiri.');
            if (!$receiver->wallet || $receiver->wallet->status !== 'active') {
                throw new \InvalidArgumentException('Wallet penerima tidak aktif.');
            }
            if ($sender->wallet->balance < $amount) {
                throw new \InvalidArgumentException('Saldo tidak mencukupi.');
            }

            $outgoingTx = $this->walletService->recordTransaction(
                wallet: $sender->wallet,
                type: 'transfer_out',
                amount: $amount,
                description: "Transfer ke {$receiver->name}" . ($note ? ": {$note}" : "")
            );

            $incomingTx = $this->walletService->recordTransaction(
                wallet: $receiver->wallet,
                type: 'transfer_in',
                amount: $amount,
                description: "Transfer dari {$sender->name}" . ($note ? ": {$note}" : ""),
                relatedTransactionId: $outgoingTx->id
            );

            $outgoingTx->update(['related_transaction_id' => $incomingTx->id]);

            return [
                'outgoing' => $outgoingTx,
                'incoming' => $incomingTx,
                'receiver_name' => $receiver->name,
                'receiver_user' => $receiver,
            ];
        });
    }
}