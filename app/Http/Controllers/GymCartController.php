<?php

namespace App\Http\Controllers;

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
        return view('member.cart.index', compact('items', 'subtotal'));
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
