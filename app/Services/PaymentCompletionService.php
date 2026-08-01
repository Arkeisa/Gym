<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Package;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentCompletionService
{
    protected PaymentService $paymentService;
    protected SubscriptionService $subscriptionService;
    protected CartService $cartService;
    protected DiscountLifecycleService $discountLifecycle;

    public function __construct(
        PaymentService $paymentService,
        SubscriptionService $subscriptionService,
        CartService $cartService,
        DiscountLifecycleService $discountLifecycle
    ) {
        $this->paymentService = $paymentService;
        $this->subscriptionService = $subscriptionService;
        $this->cartService = $cartService;
        $this->discountLifecycle = $discountLifecycle;
    }

    public function complete(Order $order, User $user, string $transactionReference, string $provider = 'test'): array
    {
        return DB::transaction(function () use ($order, $user, $transactionReference, $provider) {
            $payment = $order->payments()->latest()->first();

            if (!$payment) {
                throw new \RuntimeException('هیچ پرداختی برای این سفارش یافت نشد.');
            }

            $payment = Payment::lockForUpdate()->find($payment->id);
            $order = Order::lockForUpdate()->find($order->id);

            if ($payment->status === 'paid') {
                return [
                    'success' => true,
                    'already_completed' => true,
                    'order' => $order,
                    'payment' => $payment,
                ];
            }

            if ($order->user_id !== $user->id) {
                throw new \RuntimeException('سفارش متعلق به این کاربر نیست.');
            }

            if ($payment->user_id !== $user->id) {
                throw new \RuntimeException('پرداخت متعلق به این کاربر نیست.');
            }

            if ($payment->status !== 'pending') {
                throw new \RuntimeException('پرداخت در وضعیت قابل پردازش نیست.');
            }

            if ($order->status !== 'pending') {
                throw new \RuntimeException('سفارش در وضعیت قابل پردازش نیست.');
            }

            if ($order->discount_code_id && !$this->discountLifecycle->reserveForOrder($order)) {
                throw new \RuntimeException('سقف استفاده از این کد تخفیف تکمیل شده است.');
            }

            $payment->update([
                'status' => 'paid',
                'provider_transaction_id' => $transactionReference,
                'response_payload' => array_merge($payment->response_payload ?? [], [
                    'completed_at' => now()->toIso8601String(),
                    'driver' => $provider,
                ]),
                'paid_at' => now(),
            ]);

            $order->update(['status' => 'paid']);

            $this->recordDiscountUsage($order);

            $purchasedPackageIds = [];
            $purchasedVideoIds = [];
            $orderItems = $order->items;

            foreach ($orderItems as $item) {
                if ($item->package_id) {
                    $package = Package::find($item->package_id);
                    if (!$package) {
                        continue;
                    }

                    $this->subscriptionService->activate($user, $package, $order, $payment);

                    $purchasedPackageIds[] = $package->id;
                }

                if ($item->video_id) {
                    $purchasedVideoIds[] = $item->video_id;
                }
            }

            foreach ($purchasedPackageIds as $packageId) {
                if ($this->cartService->hasItem($packageId)) {
                    $this->cartService->removeItem($packageId);
                }
            }

            return [
                'success' => true,
                'already_completed' => false,
                'order' => $order->fresh(),
                'payment' => $payment->fresh(),
            ];
        });
    }

    public function recordDiscountUsage(Order $order): void
    {
        $this->discountLifecycle->consume($order);
    }

    public function fail(Order $order, User $user, ?string $message = null): void
    {
        DB::transaction(function () use ($order, $user, $message) {
            $payment = $order->payments()->latest()->first();

            if (!$payment) {
                return;
            }

            $payment = Payment::lockForUpdate()->find($payment->id);

            if ($payment->user_id !== $user->id) {
                throw new \RuntimeException('پرداخت متعلق به این کاربر نیست.');
            }

            if ($payment->status !== 'pending') {
                return;
            }

            $this->paymentService->markFailed($payment, $message, 'test_fail');

            $this->discountLifecycle->release($order);
        });
    }
}
