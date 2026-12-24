<?php
namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TransferReceivedNotification extends Notification
{
    use Queueable;
    public $transaction;
    public $senderName;

    public function __construct($transaction, $senderName) {
        $this->transaction = $transaction;
        $this->senderName = $senderName;
    }

    public function via(object $notifiable): array { return ['database']; }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Transfer Masuk',
            'message' => "Anda menerima Rp " . number_format($this->transaction->amount) . " dari {$this->senderName}.",
            'action_url' => route('wallet.transaction.show', $this->transaction->reference_code),
            'type' => 'transfer_received'
        ];
    }
}