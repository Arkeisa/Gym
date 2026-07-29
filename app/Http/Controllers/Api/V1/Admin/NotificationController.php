<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function unreadCount(Request $request)
    {
        $count = $request->user()
            ->unreadNotifications()
            ->where('type', 'App\\Notifications\\NewOrderNotification')
            ->count();

        return response()->json([
            'success' => true,
            'data' => ['count' => $count],
        ]);
    }

    public function unseenOrderIds(Request $request)
    {
        $orderIds = $request->user()
            ->unreadNotifications()
            ->where('type', 'App\\Notifications\\NewOrderNotification')
            ->get()
            ->map(function ($notification) {
                return $notification->data['order_id'] ?? null;
            })
            ->filter()
            ->values()
            ->toArray();

        return response()->json([
            'success' => true,
            'data' => ['order_ids' => $orderIds],
        ]);
    }

    public function markReviewed(Request $request, $orderId)
    {
        $order = Order::find($orderId);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found.',
            ], 404);
        }

        $notification = $request->user()
            ->notifications()
            ->where('type', 'App\\Notifications\\NewOrderNotification')
            ->where('data->order_id', $orderId)
            ->first();

        if ($notification && !$notification->read_at) {
            $notification->markAsRead();
        }

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as reviewed.',
        ]);
    }
}
