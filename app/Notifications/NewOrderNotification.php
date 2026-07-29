<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class NewOrderNotification extends Notification
{
    use Queueable;

    protected Order $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        $customerName = $this->order->name ?: 'ناشناس';

        return [
            'order_id' => $this->order->id,
            'order_number' => $this->order->id,
            'customer_name' => $customerName,
            'title' => 'سفارش جدید ثبت شد',
            'message' => 'سفارش شماره ' . persianNumber($this->order->id) . ' توسط ' . $customerName . ' ثبت شده و در انتظار بررسی است.',
            'status' => $this->order->status,
            'total' => $this->order->final_total,
            'items_count' => $this->order->items_count,
        ];
    }

    public function toArray($notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
