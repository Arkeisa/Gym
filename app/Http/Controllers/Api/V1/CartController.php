<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Food;
use App\Http\Resources\CartResource;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cartItems = Cart::where('userid', $request->user()->id)
            ->with('food')
            ->get();

        return CartResource::collection($cartItems)->additional([
            'success' => true,
        ]);
    }

    public function add(Request $request, $foodId)
    {
        $user = $request->user();

        $food = Food::find($foodId);

        if (!$food) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found.',
            ], 404);
        }

        $existingItem = Cart::where('userid', $user->id)
            ->where('food_id', $food->id)
            ->first();

        if ($existingItem) {
            $existingItem->increment('quantity');

            return response()->json([
                'success' => true,
                'message' => 'Cart item quantity updated.',
                'data' => new CartResource($existingItem->fresh()->load('food')),
            ]);
        }

        $cartItem = Cart::create([
            'userid' => $user->id,
            'food_id' => $food->id,
            'title' => $food->title,
            'details' => $food->details,
            'price' => $food->price,
            'image' => $food->image,
            'quantity' => 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Item added to cart.',
            'data' => new CartResource($cartItem->load('food')),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $user = $request->user();

        $cartItem = Cart::where('id', $id)->where('userid', $user->id)->first();

        if (!$cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'Cart item not found.',
            ], 404);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem->update([
            'quantity' => $request->quantity,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Cart item updated.',
            'data' => new CartResource($cartItem->fresh()->load('food')),
        ]);
    }

    public function remove(Request $request, $id)
    {
        $user = $request->user();

        $cartItem = Cart::where('id', $id)->where('userid', $user->id)->first();

        if (!$cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'Cart item not found.',
            ], 404);
        }

        if ($cartItem->quantity > 1) {
            $cartItem->decrement('quantity');

            return response()->json([
                'success' => true,
                'message' => 'Cart item quantity decreased.',
                'data' => new CartResource($cartItem->fresh()->load('food')),
            ]);
        }

        $cartItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart.',
        ]);
    }

    public function clear(Request $request)
    {
        Cart::where('userid', $request->user()->id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Cart cleared successfully.',
        ]);
    }
}
