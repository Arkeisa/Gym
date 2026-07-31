<?php
namespace App\Services;

use App\Models\User;
use App\Models\Video;
use App\Models\OrderItem;

class VideoPurchaseAccessService
{
    public function userOwnsVideo(?User $user, Video $video): bool
    {
        if ($user === null) return false;

        return OrderItem::where('video_id', $video->id)
            ->whereHas('order', function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->where('status', 'paid');
            })
            ->whereHas('order.payments', function ($q) {
                $q->where('status', 'paid');
            })
            ->whereDoesntHave('order.payments', function ($q) {
                $q->whereIn('status', ['failed', 'refunded']);
            })
            ->exists();
    }

    public function userHasPendingPurchase(User $user, Video $video): bool
    {
        return OrderItem::where('video_id', $video->id)
            ->whereHas('order', function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->whereIn('status', ['pending']);
            })
            ->exists();
    }
}
