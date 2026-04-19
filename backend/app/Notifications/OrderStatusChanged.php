<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class OrderStatusChanged extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Order $order,
        private readonly string $previousStatus
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'            => 'order_status_changed',
            'order_id'        => $this->order->id,
            'old_status'      => $this->previousStatus,
            'new_status'      => $this->order->status->value,
            'admin_response'  => $this->order->admin_response,
            'preferred_date'  => optional($this->order->preferred_delivery_date)?->toDateString(),
        ];
    }
}
