<?php
namespace App\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TopUpSubmittedNotification extends Notification
{
    use Queueable;
    public $topUp;

    public function __construct($topUp) { $this->topUp = $topUp; }

    public function via(object $notifiable): array { return ['database']; }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Pengajuan Top Up Baru',
            'message' => "{$this->topUp->user->name} mengajukan top up sebesar Rp " . number_format($this->topUp->amount),
            'action_url' => route('admin.top-ups.index'),
            'type' => 'top_up_submitted'
        ];
    }
}