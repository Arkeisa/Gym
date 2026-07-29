<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\SubscriptionResource;
use App\Models\Order;
use App\Models\Package;
use App\Models\Payment;
use App\Services\PackageAccessService;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GymCheckoutController extends Controller
{
    protected SubscriptionService $subscriptionService;

    public function __construct(SubscriptionService $subscriptionService)
    {
        $this->subscriptionService = $subscriptionService;
    }

    public function process(Request $request, Package $package)
    {
        $user = $request->user();

        $request->validate([
            'payment_method' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id' => $user->id,
                'name' => $user->name . ' ' . $user->lastname,
                'email' => $user->email,
                'phone' => $user->phone,
                'status' => 'pending',
                'subtotal' => $package->price,
                'discount_amount' => 0,
                'delivery_cost' => 0,
                'final_total' => $package->price,
            ]);

            $order->items()->create([
                'title' => $package->name,
                'quantity' => 1,
                'price' => $package->price,
                'original_price' => $package->price,
                'package_id' => $package->id,
            ]);

            $payment = Payment::create([
                'tenant_id' => $package->tenant_id,
                'order_id' => $order->id,
                'user_id' => $user->id,
                'provider' => $request->payment_method,
                'amount' => $package->price,
                'currency' => $package->currency ?? 'USD',
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            $subscription = $this->subscriptionService->activate($user, $package, $order, $payment);

            DB::commit();

            return new SubscriptionResource($subscription->fresh()->load('package'));
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('API Checkout error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred during checkout. Please try again.',
            ], 500);
        }
    }
}
