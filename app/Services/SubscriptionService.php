<?php
namespace App\Services;

use App\Models\Subscription;
use App\Models\Package;
use App\Models\User;
use App\Models\Order;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SubscriptionService
{
    public function activate(User $user, Package $package, ?Order $order = null, ?Payment $payment = null, string $source = 'payment'): Subscription
    {
        return DB::transaction(function () use ($user, $package, $order, $payment, $source) {
            $startsAt = Carbon::now();
            $endsAt = $package->duration_days ? $startsAt->copy()->addDays($package->duration_days) : null;

            $this->expireOverlapping($user->id, $package->id);

            return Subscription::create([
                'user_id' => $user->id,
                'package_id' => $package->id,
                'order_id' => $order?->id,
                'payment_id' => $payment?->id,
                'source' => $source,
                'status' => 'active',
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
            ]);
        });
    }

    public function renew(Subscription $subscription): Subscription
    {
        $package = $subscription->package;
        $subscription->update([
            'status' => 'active',
            'starts_at' => Carbon::now(),
            'ends_at' => $package->duration_days ? Carbon::now()->addDays($package->duration_days) : null,
            'canceled_at' => null,
            'expired_at' => null,
        ]);
        return $subscription->fresh();
    }

    public function pause(Subscription $subscription): Subscription
    {
        $subscription->update(['status' => 'paused', 'paused_at' => Carbon::now()]);
        return $subscription->fresh();
    }

    public function resume(Subscription $subscription): Subscription
    {
        $remaining = $subscription->ends_at ? $subscription->ends_at->diffInSeconds(Carbon::now()) : null;
        $subscription->update([
            'status' => 'active',
            'resumed_at' => Carbon::now(),
            'ends_at' => $remaining > 0 ? Carbon::now()->addSeconds($remaining) : $subscription->ends_at,
        ]);
        return $subscription->fresh();
    }

    public function cancel(Subscription $subscription): Subscription
    {
        $subscription->update(['status' => 'canceled', 'canceled_at' => Carbon::now()]);
        return $subscription->fresh();
    }

    public function expire(Subscription $subscription): Subscription
    {
        $subscription->update(['status' => 'expired', 'expired_at' => Carbon::now()]);
        return $subscription->fresh();
    }

    protected function expireOverlapping(int $userId, int $packageId): void
    {
        Subscription::where('user_id', $userId)
            ->where('package_id', $packageId)
            ->where('status', 'active')
            ->update(['status' => 'expired', 'expired_at' => Carbon::now()]);
    }
}