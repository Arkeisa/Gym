<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class OrderConfirmedNotification extends Notification
{
    use Queueable;

    protected Order $order;
    protected string $oldStatus;

    private const STATUS_MESSAGES = [
        'preparing' => [
            'title' => 'سفارش شما در حال آماده‌سازی است',
            'message' => 'سفارش شماره {order_id} در حال آماده‌سازی است. به زودی ارسال خواهد شد.',
        ],
        'delivering' => [
            'title' => 'سفارش شما ارسال شد',
            'message' => 'سفارش شماره {order_id} ارسال شده و در راه شماست.',
        ],
        'canceled' => [
            'title' => 'سفارش شما لغو شد',
            'message' => 'سفارش شماره {order_id} از سمت فروشگاه لغو شده است.',
        ],
        'delivered' => [
            'title' => 'سفارش شما تحویل داده شد',
            'message' => 'سفارش شماره {order_id} با موفقیت تحویل داده شده است.',
        ],
    ];

    public function __construct(Order $order, string $oldStatus = 'pending')
    {
        $this->order = $order;
        $this->oldStatus = $oldStatus;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        $template = self::STATUS_MESSAGES[$this->order->status] ?? [
            'title' => 'وضعیت سفارش تغییر کرد',
            'message' => 'وضعیت سفارش شماره {order_id} تغییر کرده است.',
        ];

        $orderIdFormatted = persianNumber($this->order->id);

        return [
            'order_id' => $this->order->id,
            'order_number' => $this->order->id,
            'old_status' => $this->oldStatus,
            'new_status' => $this->order->status,
            'title' => $template['title'],
            'message' => str_replace('{order_id}', $orderIdFormatted, $template['message']),
            'status' => $this->order->status,
        ];
    }

    public function toArray($notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
