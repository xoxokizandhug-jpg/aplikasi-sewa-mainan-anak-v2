<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class StockOutNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $toyId,
        public string $toyName
    ) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): DatabaseMessage
    {
        return new DatabaseMessage([
            'type' => 'stock_out',
            'toy_id' => $this->toyId,
            'toy_name' => $this->toyName,
            'message' => "Stok habis untuk mainan: {$this->toyName}",
        ]);
    }
}
