<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Food;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use App\Services\DiscountLifecycleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    protected DiscountLifecycleService $discountLifecycle;

    public function __construct(DiscountLifecycleService $discountLifecycle)
    {
        $this->discountLifecycle = $discountLifecycle;
    }
    public function add_cart(Request $request, $id)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'لطفا وارد شوید'], 401);
        }

        try {
            $userId = Auth::id();
            $item = Food::find($id);

            if (!$item) {
                return response()->json(['error' => 'محصول مورد نظر یافت نشد'], 404);
            }

            $cartItem = Cart::where('userid', $userId)
                           ->where('title', $item->title)
                           ->first();

            if ($cartItem) {
                $cartItem->quantity += 1;
                $cartItem->price = $item->price;
                $cartItem->save();
            } else {
                Cart::create([
                    'userid' => $userId,
                    'title' => $item->title,
                    'details' => $item->details ?? '',
                    'price' => $item->price,
                    'image' => $item->image,
                    'quantity' => 1
                ]);
            }

            return response()->json(['success' => true, 'message' => 'محصول به سبد خرید اضافه شد']);
        } catch (\Exception $e) {
            Log::error('Error adding to cart: ' . $e->getMessage());
            return response()->json(['error' => 'خطا در افزودن به سبد خرید'], 500);
        }
    }

    public function my_cart()
    {
        $user_id = Auth::id();
        $data = Cart::where('userid', '=', $user_id)->get();

        return response()->json([
            'success' => true,
            'items' => $data
        ]);
    }

    public function remove_cart($id)
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'error' => 'لطفا وارد شوید'], 401);
            }

            $userId = Auth::id();

            $cartItem = Cart::where('id', $id)
                           ->where('userid', $userId)
                           ->first();

            if ($cartItem) {
                if ($cartItem->quantity > 1) {
                    $cartItem->quantity -= 1;
                    $cartItem->save();
                } else {
                    $cartItem->delete();
                }

                return response()->json([
                    'success' => true,
                    'quantity' => $cartItem->quantity ?? 0
                ]);
            }

            return response()->json(['success' => false, 'error' => 'آیتم در سبد خرید یافت نشد']);
        } catch (\Exception $e) {
            Log::error('Error removing from cart: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'خطا در حذف از سبد خرید',
            ]);
        }
    }

    public function confirm_order(Request $request)
    {
        try {
            $request->validate([
                'address' => 'required|string|min:10'
            ], [
                'address.required' => 'لطفا آدرس خود را وارد کنید',
                'address.min' => 'آدرس باید حداقل ۱۰ کاراکتر باشد'
            ]);

            $user = Auth::user();
            $cartItems = Cart::where('userid', '=', Auth::id())->get();

            if ($cartItems->isEmpty()) {
                return redirect()->back()->with('error', 'سبد خرید شما خالی است');
            }

            $discount = null;
            $discountPercentage = 0;
            $discountCode = $request->input('discount_code');

            if ($discountCode) {
                $discount = \App\Models\Discount::where('code', strtoupper(trim($discountCode)))->first();

                if (!$discount) {
                    return redirect()->back()->with('error', 'کد تخفیف معتبر نیست')->withInput();
                }

                if (!$discount->isValid()) {
                    $errorMsg = 'کد تخفیف معتبر نیست';
                    if ($discount->isExpired()) {
                        $errorMsg = 'کد تخفیف منقضی شده است';
                    } elseif ($discount->isUpcoming()) {
                        $errorMsg = 'زمان استفاده از این کد تخفیف هنوز شروع نشده است';
                    } elseif (!$discount->is_active) {
                        $errorMsg = 'کد تخفیف معتبر نیست';
                    }
                    return redirect()->back()->with('error', $errorMsg)->withInput();
                }

                if ($discount->max_uses !== null && $discount->used_count >= $discount->max_uses) {
                    return redirect()->back()->with('error', 'سقف استفاده از این کد تخفیف تکمیل شده است')->withInput();
                }

                $subtotal = $cartItems->sum(function ($item) {
                    return $item->price * $item->quantity;
                });

                if ($discount->min_order_amount !== null && $subtotal < $discount->min_order_amount) {
                    return redirect()->back()->with('error', 'مبلغ سفارش برای استفاده از این کد کافی نیست')->withInput();
                }

                $discountPercentage = $discount->percentage;
            }

            DB::beginTransaction();
            try {
                $subtotal = 0;
                $finalTotal = 0;

                $orderItems = [];
                foreach ($cartItems as $item) {
                    $origPrice = $item->price;
                    $lineTotal = $origPrice * $item->quantity;

                    if ($discountPercentage > 0) {
                        $lineTotal = $origPrice * $item->quantity * (1 - $discountPercentage / 100);
                    }

                    $subtotal += $origPrice * $item->quantity;
                    $finalTotal += $lineTotal;

                    $orderItems[] = [
                        'title' => $item->title,
                        'quantity' => $item->quantity,
                        'price' => round($lineTotal / $item->quantity),
                        'original_price' => $item->price,
                        'discount_percentage' => $discountPercentage > 0 ? $discountPercentage : null,
                        'image' => str_starts_with($item->image, 'food_img/')
                            ? $item->image
                            : 'food_img/' . $item->image,
                    ];
                }

                $discountAmount = $subtotal - $finalTotal;

                $order = Order::create([
                    'user_id' => $user->id,
                    'name' => $user->name . ' ' . $user->lastname,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'address' => $request->address,
                    'status' => 'pending',
                    'subtotal' => $subtotal,
                    'discount_amount' => $discountAmount,
                    'delivery_cost' => 0,
                    'final_total' => round($finalTotal),
                    'discount_code' => $discountCode ? strtoupper(trim($discountCode)) : null,
                    'discount_code_id' => $discount ? $discount->id : null,
                    'discount_percentage' => $discount ? $discount->percentage : null,
                ]);

                foreach ($orderItems as $oi) {
                    $order->items()->create($oi);
                }

                if ($discount && !$this->discountLifecycle->reserveForOrder($order)) {
                    throw new \Exception('سقف استفاده از این کد تخفیف تکمیل شده است');
                }

                Cart::where('userid', Auth::id())->delete();
                DB::commit();

                $admins = User::whereHas('roles', function($q) { $q->whereIn('slug', ['super-admin', 'admin']); })->get();
                foreach ($admins as $admin) {
                    $admin->notify(new NewOrderNotification($order));
                }

                $msg = 'سفارش شما با موفقیت ثبت شد.';
                if ($discountPercentage > 0) {
                    $msg .= ' تخفیف ' . $discountPercentage . '% اعمال شد.';
                }
                $msg .= ' می‌توانید وضعیت سفارش خود را در بخش سفارش‌های من مشاهده کنید.';

                return redirect('/dash')->with('success', $msg)->with('new_order_id', $order->id);
            } catch (\Exception $e) {
                DB::rollback();
                Log::error('Error in transaction: ' . $e->getMessage());
                throw $e;
            }
        } catch (\Exception $e) {
            Log::error('Error creating order: ' . $e->getMessage());
            return redirect()->back()->with('error', 'خطا در ثبت سفارش. لطفاً دوباره تلاش کنید.');
        }
    }

    public function getCartItems()
    {
        try {
            if (!Auth::check()) {
                return response()->json(['success' => false, 'error' => 'لطفا وارد شوید'], 401);
            }

            $userId = Auth::id();
            $cartItems = Cart::where('userid', $userId)->get();
            $foodItems = Food::all()->keyBy('title');

            $mappedItems = $cartItems->map(function ($cartItem) use ($foodItems) {
                if (isset($foodItems[$cartItem->title])) {
                    $cartItem->food_id = $foodItems[$cartItem->title]->id;
                    return $cartItem;
                }
                return null;
            })->filter()->values();

            return response()->json([
                'success' => true,
                'items' => $mappedItems
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching cart items: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'خطا در دریافت اطلاعات سبد خرید',
            ], 500);
        }
    }
}
