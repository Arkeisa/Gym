<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Discount;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    public function validateCode(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
            'subtotal' => 'required|numeric|min:0',
        ]);

        $discount = Discount::where('code', $request->code)->first();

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

        if ($discount->min_order_amount && $request->subtotal < $discount->min_order_amount) {
            return response()->json([
                'success' => false,
                'message' => "Minimum order amount is {$discount->min_order_amount}.",
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Discount code is valid.',
            'data' => [
                'code' => $discount->code,
                'percentage' => $discount->percentage,
                'description' => $discount->description,
            ],
        ]);
    }
}
