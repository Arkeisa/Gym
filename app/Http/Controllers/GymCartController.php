<?php

namespace App\Http\Controllers;

use App\Models\Discount;
use App\Models\Package;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GymCartController extends Controller
{
    protected CartService $cart;

    public function __construct(CartService $cart)
    {
        $this->cart = $cart;
    }

    public function index()
    {
        $items = $this->cart->getItemsWithModels();
        $subtotal = $this->cart->getSubtotal();
        $totals = $this->cart->getDiscountedTotals();
        $appliedDiscount = $this->cart->getAppliedDiscount();
        return view('member.cart.index', compact('items', 'subtotal', 'totals', 'appliedDiscount'));
    }

    public function applyDiscount(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50',
        ]);

        $code = strtoupper(trim($request->input('code')));
        $discount = Discount::where('code', $code)->first();

        if (!$discount || !$discount->isValid()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'کد تخفیف نامعتبر یا منقضی شده است.',
                ], 422);
            }
            return redirect()->route('member.cart.index')
                ->with('error', 'کد تخفیف نامعتبر یا منقضی شده است.');
        }

        $subtotal = $this->cart->getSubtotal();

        if ($discount->min_order_amount !== null && $subtotal < (float) $discount->min_order_amount) {
            $message = 'حداقل مبلغ سفارش برای استفاده از این کد تخفیف، ' . formatToman($discount->min_order_amount) . ' است.';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message], 422);
            }
            return redirect()->route('member.cart.index')->with('error', $message);
        }

        if ($discount->perUserLimitExceeded((int) $request->user()->id)) {
            $message = 'سقف استفاده از این کد تخفیف برای شما تکمیل شده است.';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $message], 422);
            }
            return redirect()->route('member.cart.index')->with('error', $message);
        }

        $this->cart->applyDiscount($discount);
        $totals = $this->cart->getDiscountedTotals();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'کد تخفیف با موفقیت اعمال شد.',
                'discount' => [
                    'id' => $discount->id,
                    'code' => $discount->code,
                    'percentage' => (float) $discount->percentage,
                ],
                'totals' => $totals,
            ]);
        }

        return redirect()->route('member.cart.index')
            ->with('success', 'کد تخفیف با موفقیت اعمال شد.');
    }

    public function removeDiscount(Request $request)
    {
        $this->cart->removeDiscount();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'کد تخفیف حذف شد.',
            ]);
        }

        return redirect()->route('member.cart.index')
            ->with('success', 'کد تخفیف حذف شد.');
    }

    public function add(Package $package, Request $request)
    {
        if (!$package->is_active) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'این پکیج در حال حاضر فعال نیست.',
                ], 422);
            }
            return redirect()->back()->with('error', 'این پکیج در حال حاضر فعال نیست.');
        }

        $this->cart->addItem($package);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'پکیج به سبد خرید اضافه شد.',
                'count' => $this->cart->getCount(),
                'subtotal' => $this->cart->getSubtotal(),
            ]);
        }

        return redirect()->route('member.cart.index')
            ->with('success', 'پکیج به سبد خرید اضافه شد.');
    }

    public function remove(Package $package, Request $request)
    {
        if (!$this->cart->hasItem($package->id)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'این پکیج در سبد خرید یافت نشد.',
                ], 404);
            }
            return redirect()->route('member.cart.index')
                ->with('error', 'این پکیج در سبد خرید یافت نشد.');
        }

        $this->cart->removeItem($package->id);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'پکیج از سبد خرید حذف شد.',
                'count' => $this->cart->getCount(),
                'subtotal' => $this->cart->getSubtotal(),
            ]);
        }

        return redirect()->route('member.cart.index')
            ->with('success', 'پکیج از سبد خرید حذف شد.');
    }

    public function clear(Request $request)
    {
        $this->cart->clear();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'سبد خرید خالی شد.',
                'count' => 0,
            ]);
        }

        return redirect()->route('member.cart.index')
            ->with('success', 'سبد خرید خالی شد.');
    }

    public function count(): JsonResponse
    {
        return response()->json([
            'count' => $this->cart->getCount(),
        ]);
    }
}
