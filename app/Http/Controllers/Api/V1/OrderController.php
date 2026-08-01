<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Discount;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use App\Services\DiscountLifecycleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    protected DiscountLifecycleService $discountLifecycle;

    public function __construct(DiscountLifecycleService $discountLifecycle)
    {
        $this->discountLifecycle = $discountLifecycle;
    }
    public function index(Request $request)
    {
        $orders = Order::with('items')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $orders,
        ]);
    }

    public function show(Request $request, $id)
    {
        $order = Order::with('items')->where('id', $id)->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found.',
            ], 404);
        }

        if ($order->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $order,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'address' => 'required|string|min:10',
            'discount_code' => 'nullable|string',
        ]);

        $user = $request->user();
        $cartItems = Cart::where('userid', $user->id)->with('food')->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Cart is empty.',
            ], 422);
        }

        $discount = null;
        $discountAmount = 0;

        if (!empty($validated['discount_code'])) {
            $discount = Discount::where('code', $validated['discount_code'])->first();

            if (!$discount) {
                return response()->json([
                    'success' => false,
                    'message' => 'Discount code not found.',
                ], 404);
            }

            if (!$discount->is_active) {
                return response()->json([
                    'success' => false,
                    'message' => 'This discount code is inactive.',
                ], 422);
            }

            $now = now();

            if ($discount->start_date && $now->lt($discount->start_date)) {
                return response()->json([
                    'success' => false,
                    'message' => 'This discount code is not yet active.',
                ], 422);
            }

            if ($discount->end_date && $now->gt($discount->end_date)) {
                return response()->json([
                    'success' => false,
                    'message' => 'This discount code has expired.',
                ], 422);
            }

            if ($discount->max_uses && $discount->used_count >= $discount->max_uses) {
                return response()->json([
                    'success' => false,
                    'message' => 'This discount code has reached its usage limit.',
                ], 422);
            }
        }

        DB::beginTransaction();

        try {
            $subtotal = 0;
            $orderItemsData = [];

            foreach ($cartItems as $item) {
                $currentPrice = $item->food ? (float) $item->food->price : (float) $item->price;
                $lineTotal = $currentPrice * $item->quantity;
                $discountPercentage = 0;
                $lineDiscount = 0;
                $originalPrice = $currentPrice;

                if ($discount) {
                    $discountPercentage = $discount->percentage;
                    $lineDiscount = ($lineTotal * $discount->percentage) / 100;
                    $discountAmount += $lineDiscount;
                }

                $subtotal += $lineTotal;

                $orderItemsData[] = [
                    'title' => $item->title,
                    'quantity' => $item->quantity,
                    'price' => $currentPrice - ($discount ? ($currentPrice * $discount->percentage / 100) : 0),
                    'original_price' => $originalPrice,
                    'discount_percentage' => $discountPercentage,
                    'image' => $item->image,
                ];
            }

            $deliveryCost = 0;
            $finalTotal = $subtotal - $discountAmount + $deliveryCost;

            if ($discount && $discount->min_order_amount && $subtotal < $discount->min_order_amount) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => "Minimum order amount for this discount is {$discount->min_order_amount}.",
                ], 422);
            }

            $order = Order::create([
                'user_id' => $user->id,
                'name' => $user->name . ' ' . $user->lastname,
                'email' => $user->email,
                'phone' => $user->profile->phone ?? null,
                'address' => $validated['address'],
                'status' => 'pending',
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'delivery_cost' => $deliveryCost,
                'final_total' => $finalTotal,
                'discount_code' => $validated['discount_code'] ?? null,
                'discount_code_id' => $discount ? $discount->id : null,
                'discount_percentage' => $discount ? $discount->percentage : null,
            ]);

            foreach ($orderItemsData as $itemData) {
                $itemData['order_id'] = $order->id;
                OrderItem::create($itemData);
            }

            if ($discount && !$this->discountLifecycle->reserveForOrder($order)) {
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'This discount code has reached its usage limit.',
                ], 422);
            }

            Cart::where('userid', $user->id)->delete();

            DB::commit();

            $admins = User::whereHas('roles', fn($q) => $q->where('slug', 'admin'))->get();
            foreach ($admins as $admin) {
                $admin->notify(new NewOrderNotification($order));
            }

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully.',
                'data' => $order->load('items'),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to place order.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function cancel(Request $request, $id)
    {
        $order = Order::where('id', $id)->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found.',
            ], 404);
        }

        if ($order->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.',
            ], 403);
        }

        $allowedStatuses = ['pending', 'preparing'];
        if (!in_array($order->status, $allowedStatuses)) {
            return response()->json([
                'success' => false,
                'message' => 'This order cannot be canceled.',
            ], 422);
        }

        $createdAt = \Carbon\Carbon::parse($order->created_at);
        if ($createdAt->diffInMinutes(now()) > 5) {
            return response()->json([
                'success' => false,
                'message' => 'The 5-minute cancellation window has expired.',
            ], 422);
        }

        $order->update(['status' => 'canceled']);

        $this->discountLifecycle->release($order);

        return response()->json([
            'success' => true,
            'message' => 'Order canceled successfully.',
            'data' => $order->fresh()->load('items'),
        ]);
    }
}
