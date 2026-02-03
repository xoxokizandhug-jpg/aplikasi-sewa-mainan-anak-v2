<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class ReturnProcessedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $transactionId,
        public int $toyId,
        public string $toyName,
        public float $penaltyAmount = 0.0
    ) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): DatabaseMessage
    {
        return new DatabaseMessage([
            'type' => 'return_processed',
            'transaction_id' => $this->transactionId,
            'toy_id' => $this->toyId,
            'toy_name' => $this->toyName,
            'penalty_amount' => $this->penaltyAmount,
            'message' => $this->penaltyAmount > 0
                ? "Pengembalian {$this->toyName} diproses. Denda: Rp " . number_format($this->penaltyAmount, 0, ',', '.')
                : "Pengembalian {$this->toyName} diproses. Tidak ada denda."
        ]);
    }
}
