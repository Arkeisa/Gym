<?php

namespace App\Http\Controllers;

use App\Contracts\PaymentGatewayInterface;
use App\Models\Discount;
use App\Models\Order;
use App\Models\Package;
use App\Models\Payment;
use App\Services\CartService;
use App\Services\DiscountLifecycleService;
use App\Services\PaymentService;
use App\Services\PaymentCompletionService;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GymCheckoutController extends Controller
{
    protected PaymentService $paymentService;
    protected SubscriptionService $subscriptionService;
    protected PaymentCompletionService $paymentCompletionService;
    protected CartService $cart;
    protected DiscountLifecycleService $discountLifecycle;

    protected array $gateways = [];

    public function __construct(
        PaymentService $paymentService,
        SubscriptionService $subscriptionService,
        PaymentCompletionService $paymentCompletionService,
        CartService $cart,
        DiscountLifecycleService $discountLifecycle
    ) {
        $this->paymentService = $paymentService;
        $this->subscriptionService = $subscriptionService;
        $this->paymentCompletionService = $paymentCompletionService;
        $this->cart = $cart;
        $this->discountLifecycle = $discountLifecycle;
    }

    public function addGateway(string $driver, PaymentGatewayInterface $gateway): void
    {
        $this->gateways[$driver] = $gateway;
    }

    protected function resolveGateway(?string $driver = null): ?PaymentGatewayInterface
    {
        $driver = $driver ?? config('payments.driver', 'fake');

        foreach ($this->gateways as $gateway) {
            if ($gateway->isDriver($driver)) {
                return $gateway;
            }
        }

        return null;
    }

    protected function initiateGatewayPayment(Payment $payment, ?string $driver = null): ?string
    {
        $gateway = $this->resolveGateway($driver);
        if (!$gateway || $payment->amount <= 0) {
            return null;
        }

        $response = $gateway->initiate($payment);

        if (!empty($response['transaction_id'])) {
            $payment->update([
                'provider_transaction_id' => $response['transaction_id'],
                'request_payload' => array_merge($payment->request_payload ?? [], ['gateway_response' => $response]),
            ]);
        }

        return $response['redirect_url'] ?? null;
    }

    public function show(Package $package)
    {
        $user = Auth::user();
        $existingSubscription = $user->activeSubscriptions()->where('package_id', $package->id)->first();

        return view('member.checkout.show', compact('package', 'existingSubscription'));
    }

    public function showCart()
    {
        $items = $this->cart->getItemsWithModels();
        $subtotal = $this->cart->getSubtotal();

        if (empty($items)) {
            return redirect()->route('member.cart.index')->with('error', 'سبد خرید شما خالی است.');
        }

        $totals = $this->cart->getDiscountedTotals();
        $appliedDiscount = $this->cart->getAppliedDiscount();

        return view('member.checkout.cart', compact('items', 'subtotal', 'totals', 'appliedDiscount'));
    }

    public function processCart(Request $request)
    {
        $user = Auth::user();
        $items = $this->cart->getItemsWithModels();

        if (empty($items)) {
            return redirect()->route('member.cart.index')
                ->with('error', 'سبد خرید شما خالی است.');
        }

        $subtotal = $this->cart->getSubtotal();
        $discountAmount = 0;
        $discount = null;

        $appliedDiscount = $this->cart->getAppliedDiscount();

        if ($appliedDiscount) {
            $discount = $appliedDiscount;
        } elseif ($request->filled('discount_code')) {
            $discount = Discount::where('code', strtoupper(trim($request->discount_code)))->first();
        }

        if ($discount && $discount->isValid()
            && !$discount->perUserLimitExceeded($user->id)
            && ($discount->min_order_amount === null || $subtotal >= (float) $discount->min_order_amount)) {
            $discountAmount = round($subtotal * ($discount->percentage / 100), 2);
        } else {
            $discount = null;
            $discountAmount = 0;
        }

        $finalTotal = max(0, $subtotal - $discountAmount);

        DB::beginTransaction();
        try {
            $existingPending = Order::where('user_id', $user->id)
                ->where('status', 'pending')
                ->where('final_total', $finalTotal)
                ->where('created_at', '>=', now()->subMinutes(30))
                ->latest()
                ->first();

            if ($existingPending) {
                $itemsInCart = $this->cart->getPackageIds();
                $itemsInOrder = $existingPending->items->pluck('package_id')->toArray();

                if (!array_diff($itemsInCart, $itemsInOrder) && !array_diff($itemsInOrder, $itemsInCart)) {
                    DB::commit();
                    if ($finalTotal <= 0) {
                        return $this->completeZeroTotal($existingPending, $user);
                    }
                    return redirect()->route('member.payment.test.show', ['order' => $existingPending->id]);
                }
            }

            $order = Order::create([
                'user_id' => $user->id,
                'name' => $user->name . ' ' . $user->lastname,
                'email' => $user->email,
                'phone' => $user->profile->phone ?? '',
                'address' => '',
                'status' => 'pending',
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'delivery_cost' => 0,
                'final_total' => $finalTotal,
                'discount_code' => $discount ? $discount->code : null,
                'discount_code_id' => $discount ? $discount->id : null,
                'discount_percentage' => $discount ? $discount->percentage : null,
            ]);

            foreach ($items as $item) {
                $package = $item['package'] ?? null;

                if (!$package || !$package->is_active) {
                    DB::rollback();
                    return redirect()->route('member.cart.index')
                        ->with('error', 'یکی از پکیج‌های سبد خرید فعال نیست.');
                }

                if ($user->hasAccessToPackage($package->id)) {
                    DB::rollback();
                    return redirect()->route('member.cart.index')
                        ->with('error', 'شما قبلاً به پکیج "' . $package->name . '" دسترسی دارید.');
                }

                $itemSubtotal = (float) $item['price'];
                $itemDiscount = 0;

                if ($discount && $discount->isValid()) {
                    $itemDiscount = round($itemSubtotal * ($discount->percentage / 100), 2);
                }

                $itemFinalTotal = max(0, $itemSubtotal - $itemDiscount);

                $order->items()->create([
                    'package_id' => $package->id,
                    'title' => $item['name'],
                    'quantity' => 1,
                    'price' => $itemFinalTotal,
                    'original_price' => $itemSubtotal,
                    'discount_percentage' => $discount ? $discount->percentage : null,
                    'image' => '',
                    'package_name' => $package->name,
                    'package_description' => $package->short_description ?? '',
                    'package_price' => $package->price,
                    'package_duration_days' => $package->duration_days,
                    'package_benefits' => $package->benefits ?? [],
                ]);
            }

            $payment = Payment::create([
                'order_id' => $order->id,
                'user_id' => $user->id,
                'provider' => 'test',
                'amount' => $finalTotal,
                'currency' => config('payments.currency', 'IRR'),
                'status' => 'pending',
                'request_payload' => [
                    'package_ids' => $this->cart->getPackageIds(),
                    'subtotal' => $subtotal,
                    'discount_amount' => $discountAmount,
                    'provider' => 'test',
                ],
            ]);

            // Set test payment expiry (shorter for testing)
            $payment->update(['expires_at' => now()->addMinutes(15)]);

            DB::commit();

            if ($finalTotal <= 0) {
                return $this->completeZeroTotal($order, $user);
            }

            return redirect()->route('member.payment.test.show', ['order' => $order->id])
                ->with('info', 'سفارش شما ثبت شد. لطفاً پرداخت را شبیه‌سازی کنید.');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Checkout processCart error: ' . $e->getMessage());
            return redirect()->route('member.cart.index')
                ->with('error', 'خطا در ایجاد سفارش. لطفاً دوباره تلاش کنید.');
        }
    }

    protected function completeZeroTotal(Order $order, $user)
    {
        try {
            $payment = $order->payments()->latest()->first();

            if (!$payment) {
                $payment = Payment::create([
                    'order_id' => $order->id,
                    'user_id' => $user->id,
                    'provider' => 'test',
                    'amount' => 0,
                    'currency' => config('payments.currency', 'IRR'),
                    'status' => 'pending',
                ]);
            }

            // Zero-total test payment expiry
            $payment->update(['expires_at' => now()->addMinutes(15)]);

            $reference = 'ZERO-' . Str::uuid();
            $result = $this->paymentCompletionService->complete($order, $user, $reference, 'test_zero');

            if ($result['success']) {
                return redirect()->route('member.payment.success')
                    ->with('success', 'پرداخت آزمایشی با موفقیت انجام شد. دسترسی دوره فعال شد.');
            }

            return redirect()->route('member.cart.index')
                ->with('error', 'خطا در تکمیل سفارش با مبلغ صفر.');
        } catch (\Exception $e) {
            Log::error('Zero total completion error: ' . $e->getMessage());
            return redirect()->route('member.cart.index')
                ->with('error', 'خطا در تکمیل سفارش.');
        }
    }

    public function processPackage(Package $package, Request $request)
    {
        if (!$package->is_active) {
            return redirect()->back()->with('error', 'این پکیج در حال حاضر فعال نیست.');
        }

        if (!$this->cart->hasItem($package->id)) {
            $this->cart->addItem($package);
        }

        return redirect()->route('member.checkout.show')
            ->with('success', 'پکیج به سبد خرید اضافه شد.');
    }

    public function showPayment()
    {
        $checkoutSummary = session()->pull('checkout_summary');

        if (!$checkoutSummary) {
            $items = $this->cart->getItemsWithModels();
            $subtotal = $this->cart->getSubtotal();
            $count = $this->cart->getCount();
        } else {
            $items = $checkoutSummary['items'];
            $subtotal = $checkoutSummary['subtotal'];
            $count = $checkoutSummary['count'];
        }

        return view('member.payment.show', compact('items', 'subtotal', 'count'));
    }

    public function showTestPayment(Order $order)
    {
        $user = Auth::user();

        if ($order->user_id !== $user->id) {
            abort(403);
        }

        $payment = $order->payments()->latest()->first();

        if (!$payment || $payment->status !== 'pending') {
            return redirect()->route('member.orders.show', $order)
                ->with('info', 'این سفارش قبلاً پردازش شده است.');
        }

        $order->load('items');

        return view('member.payment.test.show', compact('order', 'payment'));
    }

    public function testSuccess(Request $request, Order $order)
    {
        if ($request->isMethod('get')) {
            abort(405);
        }

        $user = Auth::user();

        if ($order->user_id !== $user->id) {
            abort(403);
        }

        $payment = $order->payments()->latest()->first();

        if (!$payment) {
            return redirect()->route('member.cart.index')
                ->with('error', 'هیچ پرداختی برای این سفارش یافت نشد.');
        }

        if ($payment->status === 'paid') {
            return redirect()->route('member.payment.success')
                ->with('success', 'پرداخت آزمایشی با موفقیت انجام شد. دسترسی دوره فعال شد.');
        }

        if ($payment->status !== 'pending') {
            return redirect()->route('payment.failure')
                ->with('error', 'پرداخت در وضعیت قابل پردازش نیست.');
        }

        try {
            $reference = 'TEST-' . (string) Str::uuid();
            $result = $this->paymentCompletionService->complete($order, $user, $reference, 'test');

            if ($result['success']) {
                return redirect()->route('member.payment.success')
                    ->with('success', 'پرداخت آزمایشی با موفقیت انجام شد. دسترسی دوره فعال شد.');
            }

            return redirect()->route('payment.failure')
                ->with('error', 'خطا در تکمیل پرداخت.');
        } catch (\Exception $e) {
            Log::error('Test payment success error: ' . $e->getMessage());
            return redirect()->route('payment.failure')
                ->with('error', 'خطا در تکمیل پرداخت: ' . $e->getMessage());
        }
    }

    public function testFail(Request $request, Order $order)
    {
        if ($request->isMethod('get')) {
            abort(405);
        }

        $user = Auth::user();

        if ($order->user_id !== $user->id) {
            abort(403);
        }

        try {
            $this->paymentCompletionService->fail($order, $user, 'کاربر پرداخت آزمایشی را ناموفق اعلام کرد.');

            return redirect()->route('payment.failure')
                ->with('error', 'پرداخت آزمایشی ناموفق بود.');
        } catch (\Exception $e) {
            Log::error('Test payment fail error: ' . $e->getMessage());
            return redirect()->route('payment.failure')
                ->with('error', 'خطا در ثبت وضعیت ناموفق.');
        }
    }

    public function testCancel(Request $request, Order $order)
    {
        if ($request->isMethod('get')) {
            abort(405);
        }

        $user = Auth::user();

        if ($order->user_id !== $user->id) {
            abort(403);
        }

        try {
            $this->paymentCompletionService->fail($order, $user, 'کاربر پرداخت آزمایشی را لغو کرد.');
        } catch (\Exception $e) {
            Log::error('Test payment cancel error: ' . $e->getMessage());
        }

        return redirect()->route('member.cart.index')
            ->with('info', 'پرداخت لغو شد.');
    }

    public function applyDiscount(Request $request)
    {
        try {
            $request->validate([
                'code' => 'required|string',
            ]);

            $code = strtoupper(trim($request->code));
            $discount = Discount::where('code', $code)->first();

            if (!$discount || !$discount->isValid()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid or expired discount code.',
                ]);
            }

            $packagePrice = $request->package_price ?? $this->cart->getSubtotal();

            if ($discount->min_order_amount !== null && $packagePrice < $discount->min_order_amount) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order amount does not meet the minimum for this discount.',
                ]);
            }

            return response()->json([
                'success' => true,
                'discount' => [
                    'id' => $discount->id,
                    'code' => $discount->code,
                    'percentage' => $discount->percentage,
                ],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Please enter a discount code.'], 422);
        } catch (\Exception $e) {
            Log::error('Error validating discount: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error validating discount code.'], 500);
        }
    }

    public function initiate(Request $request)
    {
        $user = Auth::user();
        $items = $this->cart->getItemsWithModels();

        if (empty($items)) {
            return redirect()->route('member.cart.index')->with('error', 'سبد خرید شما خالی است.');
        }

        $request->validate([
            'payment_method' => 'required|string',
            'discount_code' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $subtotal = $this->cart->getSubtotal();
            $discountAmount = 0;
            $discount = null;

            if ($request->filled('discount_code')) {
                $discount = Discount::where('code', strtoupper(trim($request->discount_code)))->first();

                if ($discount && $discount->isValid() && !$discount->perUserLimitExceeded($user->id)) {
                    $discountAmount = round($subtotal * ($discount->percentage / 100), 2);
                } else {
                    $discount = null;
                    $discountAmount = 0;
                }
            }

            $finalTotal = max(0, $subtotal - $discountAmount);

            $order = Order::create([
                'user_id' => $user->id,
                'name' => $user->name . ' ' . $user->lastname,
                'email' => $user->email,
                'phone' => $user->profile->phone ?? '',
                'address' => '',
                'status' => 'pending',
                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'delivery_cost' => 0,
                'final_total' => $finalTotal,
                'discount_code' => $discount ? $discount->code : null,
                'discount_code_id' => $discount ? $discount->id : null,
                'discount_percentage' => $discount ? $discount->percentage : null,
            ]);

            foreach ($items as $item) {
                $itemSubtotal = $item['price'];
                $itemDiscount = 0;

                if ($discount && $discount->isValid()) {
                    $itemDiscount = round($itemSubtotal * ($discount->percentage / 100), 2);
                }

                $itemFinalTotal = max(0, $itemSubtotal - $itemDiscount);

                $order->items()->create([
                    'title' => $item['name'],
                    'quantity' => 1,
                    'price' => $itemFinalTotal,
                    'original_price' => $itemSubtotal,
                    'discount_percentage' => $discount ? $discount->percentage : null,
                    'image' => '',
                    'package_id' => $item['package_id'],
                    'package_name' => $item['name'],
                    'package_description' => $item['short_description'],
                    'package_price' => $item['price'],
                    'package_duration_days' => $item['duration_days'],
                    'package_benefits' => $item['benefits'] ?? [],
                ]);
            }

            $payment = $this->paymentService->createPayment($order, $user, [
                'provider' => $request->payment_method,
                'currency' => config('payments.currency', 'IRR'),
            ]);

            // Set payment session expiry for discount reservation alignment
            $gatewayTtlMinutes = config('payments.gateway_session_ttl_minutes', 30);
            $payment->update(['expires_at' => now()->addMinutes($gatewayTtlMinutes)]);

            if ($order->discount_code_id && !$this->discountLifecycle->reserveForOrder($order)) {
                throw new \RuntimeException('سقف استفاده از این کد تخفیف تکمیل شده است.');
            }

            if ($finalTotal <= 0) {
                $this->paymentService->markPaid($payment);
                $this->paymentCompletionService->recordDiscountUsage($order);

                foreach ($items as $item) {
                    $package = $item['package'];
                    $this->subscriptionService->activate($user, $package, $order, $payment);
                }
            DB::commit();

                return redirect()->route('member.orders.show', $order)
                    ->with('success', 'اشتراک شما با موفقیت فعال شد.');
            }

            $redirectUrl = $this->initiateGatewayPayment($payment, $request->payment_method);

            if ($redirectUrl) {
                DB::commit();
                return redirect()->away($redirectUrl);
            }

            $this->paymentService->markPaid($payment);
            $this->paymentCompletionService->recordDiscountUsage($order);

            foreach ($items as $item) {
                $package = $item['package'];
                $this->subscriptionService->activate($user, $package, $order, $payment);
            }
            DB::commit();

            return redirect()->route('member.orders.show', $order)
                ->with('success', 'اشتراک شما با موفقیت فعال شد.');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Checkout initiate error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'خطا در ایجاد سفارش. لطفاً دوباره تلاش کنید.')->withInput();
        }
    }

    public function callback(Request $request)
    {
        $gateway = $this->resolveGateway($request->get('gateway', config('payments.driver')));

        if (!$gateway) {
            return redirect()->route('payment.failure')->with('error', 'درگاه پرداخت نامعتبر است.');
        }

        $verification = $gateway->verify($request);

        if (!$verification['success']) {
            return redirect()->route('payment.failure', ['message' => $verification['message'] ?? 'پرداخت ناموفق بود.']);
        }

        $transactionId = $verification['transaction_id'] ?? $request->get('transaction_id');
        $payment = Payment::where('provider_transaction_id', $transactionId)->first();

        if (!$payment) {
            $payment = Payment::find($request->get('payment_id'));
        }

        if (!$payment) {
            return redirect()->route('payment.failure')->with('error', 'سفارش یافت نشد.');
        }

        if ($payment->status === 'paid') {
            return redirect()->route('member.payment.success')
                ->with('success', 'پرداخت قبلاً انجام شده است.');
        }

        DB::beginTransaction();
        try {
            $this->paymentService->markPaid($payment, $verification);
            $this->paymentCompletionService->recordDiscountUsage($payment->order);

            $order = $payment->order;
            $items = $order->items;

            foreach ($items as $item) {
                if ($item->package_id) {
                    $package = Package::find($item->package_id);
                    if ($package) {
                        $this->subscriptionService->activate($payment->user, $package, $order, $payment);
                    }
                }
            }

            $this->cart->clear();

            DB::commit();

            return redirect()->route('member.payment.success')
                ->with('success', 'پرداخت با موفقیت انجام شد. اشتراک شما فعال شد.');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Payment callback error: ' . $e->getMessage());
            return redirect()->route('payment.failure')->with('error', 'خطا در تأیید پرداخت.');
        }
    }

    public function success()
    {
        $order = null;
        $user = Auth::user();

        if ($user) {
            $order = Order::where('user_id', $user->id)
                ->where('status', 'paid')
                ->latest()
                ->first();
        }

        return view('member.payment.success', [
            'order' => $order,
        ]);
    }

    public function failure(Request $request)
    {
        return view('payment.failure', [
            'message' => $request->get('message', 'پرداخت ناموفق بود. لطفاً دوباره تلاش کنید.'),
        ]);
    }
}
