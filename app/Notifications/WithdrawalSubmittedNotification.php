<?php
namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class WithdrawalSubmittedNotification extends Notification
{
    use Queueable;
    public $withdrawal;

    public function __construct($withdrawal) { $this->withdrawal = $withdrawal; }

    public function via(object $notifiable): array { return ['database']; }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Permintaan Penarikan Baru',
            'message' => "{$this->withdrawal->user->name} menarik Rp " . number_format($this->withdrawal->amount) . " ke {$this->withdrawal->bankAccount->bank_name}.",
            'action_url' => route('admin.withdrawals.index'),
            'type' => 'withdrawal_submitted'
        ];
    }
}