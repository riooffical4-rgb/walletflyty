<?php
namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TopUpApprovedNotification extends Notification
{
    use Queueable;
    public $topUp;

    public function __construct($topUp) { $this->topUp = $topUp; }

    public function via(object $notifiable): array { return ['database']; }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Top Up Disetujui',
            'message' => "Top up Rp " . number_format($this->topUp->amount) . " telah disetujui dan saldo Anda bertambah.",
            'action_url' => route('wallet.transaction.show', $this->topUp->transaction->reference_code ?? ''),
            'type' => 'top_up_approved'
        ];
    }
}