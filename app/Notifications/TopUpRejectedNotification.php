<?php
namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TopUpRejectedNotification extends Notification
{
    use Queueable;
    public $topUp;

    public function __construct($topUp) { $this->topUp = $topUp; }

    public function via(object $notifiable): array { return ['database']; }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Top Up Ditolak',
            'message' => "Top up Rp " . number_format($this->topUp->amount) . " ditolak. Alasan: {$this->topUp->rejection_reason}",
            'action_url' => route('wallet.history', ['status' => 'rejected']),
            'type' => 'top_up_rejected'
        ];
    }
}