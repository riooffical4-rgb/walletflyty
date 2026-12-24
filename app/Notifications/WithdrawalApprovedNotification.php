<?php
namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class WithdrawalApprovedNotification extends Notification
{
    use Queueable;
    public $withdrawal;

    public function __construct($withdrawal) { $this->withdrawal = $withdrawal; }

    public function via(object $notifiable): array { return ['database']; }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Penarikan Disetujui',
            'message' => "Penarikan Rp " . number_format($this->withdrawal->amount) . " telah disetujui dan sedang diproses.",
            'action_url' => route('wallet.transaction.show', $this->withdrawal->transaction->reference_code ?? ''),
            'type' => 'withdrawal_approved'
        ];
    }
}