<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminNotificationController extends Controller
{
    public function unreadCount()
    {
        $count = Auth::user()
            ->unreadNotifications()
            ->where('type', \App\Notifications\NewOrderNotification::class)
            ->count();

        return response()->json([
            'success' => true,
            'count' => $count,
        ]);
    }

    public function unseenOrderIds()
    {
        $ids = Auth::user()
            ->unreadNotifications()
            ->where('type', \App\Notifications\NewOrderNotification::class)
            ->get()
            ->pluck('data.order_id')
            ->filter()
            ->values()
            ->all();

        return response()->json([
            'success' => true,
            'order_ids' => $ids,
        ]);
    }

    public function markOrderReviewed(Request $request, string $orderId)
    {
        $order = Order::find($orderId);
        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'سفارش یافت نشد',
            ], 404);
        }

        $notifications = Auth::user()
            ->unreadNotifications()
            ->where('type', \App\Notifications\NewOrderNotification::class)
            ->get();

        foreach ($notifications as $notification) {
            $data = is_array($notification->data) ? $notification->data : json_decode($notification->data, true);
            if (isset($data['order_id']) && (string) $data['order_id'] === (string) $orderId) {
                $notification->markAsRead();
                break;
            }
        }

        $newCount = Auth::user()
            ->unreadNotifications()
            ->where('type', \App\Notifications\NewOrderNotification::class)
            ->count();

        return response()->json([
            'success' => true,
            'count' => $newCount,
        ]);
    }
}
