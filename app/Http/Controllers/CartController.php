<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;

class CartController extends Controller
{
    public function updateCart(Request $request, $id)
    {
        try {
            $quantity = intval($request->input('quantity', 1));
            $cartItem = Cart::where('id', $id)
                            ->where('userid', Auth::id())
                            ->first();

            if (! $cartItem) {
                if ($request->expectsJson() || $request->is('api/*')) {
                    return response()->json(['success' => false, 'message' => 'آیتم سبد خرید یافت نشد'], 404);
                }
                return redirect()->back()->with('error', 'آیتم سبد خرید یافت نشد');
            }

            if ($quantity <= 0) {
                $cartItem->delete();
            } else {
                $cartItem->quantity = $quantity;
                $cartItem->save();
            }

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['success' => true]);
            }
            return redirect()->route('cart')->with('success', 'تعداد سبد خرید بروزرسانی شد');
        } catch (\Exception $e) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'خطا در بروزرسانی سبد خرید');
        }
    }
}
