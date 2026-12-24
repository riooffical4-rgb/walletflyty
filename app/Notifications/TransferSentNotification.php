<?php
namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TransferSentNotification extends Notification
{
    use Queueable;
    public $transaction;
    public $receiverName;

    public function __construct($transaction, $receiverName) {
        $this->transaction = $transaction;
        $this->receiverName = $receiverName;
    }

    public function via(object $notifiable): array { return ['database']; }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Transfer Berhasil',
            'message' => "Transfer Rp " . number_format($this->transaction->amount) . " ke {$this->receiverName} berhasil.",
            'action_url' => route('wallet.transaction.show', $this->transaction->reference_code),
            'type' => 'transfer_sent'
        ];
    }
}