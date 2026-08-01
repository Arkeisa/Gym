<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Video;
use App\Services\PaymentService;
use App\Services\VideoPurchaseAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GymVideoCheckoutController extends Controller
{
    protected PaymentService $paymentService;
    protected VideoPurchaseAccessService $purchaseAccess;

    public function __construct(
        PaymentService $paymentService,
        VideoPurchaseAccessService $purchaseAccess
    ) {
        $this->paymentService = $paymentService;
        $this->purchaseAccess = $purchaseAccess;
    }

    public function show(Video $video)
    {
        $user = Auth::user();

        if ($video->is_free) {
            return redirect()->route('videos.show', $video->slug)
                ->with('info', 'این ویدیو رایگان است.');
        }

        if ($video->is_package_only || $video->packages->isNotEmpty()) {
            $pkg = $video->packages->first();
            return redirect()->route($pkg ? 'packages.show' : 'packages.index', $pkg?->slug)
                ->with('info', 'این ویدیو بخشی از یک پکیج می‌باشد. لطفاً پکیج را تهیه کنید.');
        }

        if (!$video->price || $video->price <= 0) {
            return redirect()->route('videos.show', $video->slug)
                ->with('error', 'این ویدیو قابل خرید نیست.');
        }

        if ($video->publication_status !== Video::PUBLICATION_PUBLISHED) {
            return redirect()->route('videos.show', $video->slug)
                ->with('error', 'این ویدیو در دسترس نیست.');
        }

        if ($this->purchaseAccess->userOwnsVideo($user, $video)) {
            return redirect()->route('videos.show', $video->slug)
                ->with('info', 'شما قبلاً این ویدیو را خریداری کرده‌اید.');
        }

        if ($this->purchaseAccess->userHasPendingPurchase($user, $video)) {
            $existingOrder = Order::where('user_id', $user->id)
                ->where('status', 'pending')
                ->whereHas('items', fn($q) => $q->where('video_id', $video->id))
                ->latest()
                ->first();

            if ($existingOrder) {
                $payment = $existingOrder->payments()->latest()->first();
                if ($payment && $payment->status === 'pending') {
                    return redirect()->route('member.payment.test.show', ['order' => $existingOrder->id])
                        ->with('info', 'شما یک سفارش پرداخت نشده برای این ویدیو دارید.');
                }
            }
        }

        return view('member.checkout.video', compact('video'));
    }

    public function process(Request $request, Video $video)
    {
        $user = Auth::user();

        if ($video->is_free) {
            return redirect()->route('videos.show', $video->slug)
                ->with('error', 'این ویدیو رایگان است.');
        }

        if ($video->is_package_only || $video->packages->isNotEmpty()) {
            $pkg = $video->packages->first();
            return redirect()->route($pkg ? 'packages.show' : 'packages.index', $pkg?->slug)
                ->with('info', 'این ویدیو بخشی از یک پکیج می‌باشد.');
        }

        if (!$video->price || $video->price <= 0) {
            return redirect()->route('videos.show', $video->slug)
                ->with('error', 'قیمت ویدیو نامعتبر است.');
        }

        if ($video->publication_status !== Video::PUBLICATION_PUBLISHED) {
            return redirect()->route('videos.show', $video->slug)
                ->with('error', 'این ویدیو در دسترس نیست.');
        }

        if ($this->purchaseAccess->userOwnsVideo($user, $video)) {
            return redirect()->route('videos.show', $video->slug)
                ->with('info', 'شما قبلاً این ویدیو را خریداری کرده‌اید.');
        }

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id' => $user->id,
                'name' => $user->name . ' ' . $user->lastname,
                'email' => $user->email,
                'phone' => $user->profile->phone ?? '',
                'address' => '',
                'status' => 'pending',
                'subtotal' => $video->price,
                'discount_amount' => 0,
                'delivery_cost' => 0,
                'final_total' => $video->price,
            ]);

            $order->items()->create([
                'video_id' => $video->id,
                'title' => $video->title,
                'quantity' => 1,
                'price' => $video->price,
                'original_price' => $video->price,
                'image' => $video->thumbnail_path ?? '',
            ]);

            $payment = Payment::create([
                'order_id' => $order->id,
                'user_id' => $user->id,
                'provider' => 'test',
                'amount' => $video->price,
                'currency' => config('payments.currency', 'IRR'),
                'status' => 'pending',
                'request_payload' => [
                    'video_id' => $video->id,
                    'provider' => 'test',
                ],
            ]);

            // Video test payment expiry
            $payment->update(['expires_at' => now()->addMinutes(15)]);

            DB::commit();

            if ($video->price <= 0) {
                return $this->completeZeroTotal($order, $user);
            }

            return redirect()->route('member.payment.test.show', ['order' => $order->id])
                ->with('info', 'سفارش شما ثبت شد. لطفاً پرداخت را شبیه‌سازی کنید.');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Video checkout error: ' . $e->getMessage());
            return redirect()->route('videos.show', $video->slug)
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

            $this->paymentService->markPaid($payment);

            return redirect()->route('member.payment.success')
                ->with('success', 'ویدیو با موفقیت خریداری شد.');
        } catch (\Exception $e) {
            Log::error('Zero total video completion error: ' . $e->getMessage());
            return redirect()->route('member.cart.index')
                ->with('error', 'خطا در تکمیل سفارش.');
        }
    }
}
