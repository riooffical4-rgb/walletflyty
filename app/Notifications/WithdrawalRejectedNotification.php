<?php
namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class WithdrawalRejectedNotification extends Notification
{
    use Queueable;
    public $withdrawal;

    public function __construct($withdrawal) { $this->withdrawal = $withdrawal; }

    public function via(object $notifiable): array { return ['database']; }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Penarikan Ditolak',
            'message' => "Penarikan Rp " . number_format($this->withdrawal->amount) . " ditolak. Alasan: {$this->withdrawal->rejection_reason}",
            'action_url' => route('wallet.history', ['status' => 'rejected']),
            'type' => 'withdrawal_rejected'
        ];
    }
}