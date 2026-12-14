<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewOrderPlaced extends Notification
{
    use Queueable;

    public function __construct(private Order $order)
    {
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'customer_name' => $this->order->full_name,
            'total' => (float) $this->order->total,
            'payment_method' => $this->order->paymentMethod?->name ?? $this->order->payment_method,
        ];
    }
}
