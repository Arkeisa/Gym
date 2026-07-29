<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Discount;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    public function index(Request $request)
    {
        $discounts = Discount::latest()
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $discounts,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:discounts',
            'description' => 'nullable|string',
            'percentage' => 'required|numeric|min:1|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_active' => 'sometimes|boolean',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_uses' => 'nullable|integer|min:1',
        ]);

        if (!isset($validated['is_active'])) {
            $validated['is_active'] = true;
        }

        $validated['used_count'] = 0;

        $discount = Discount::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Discount created successfully.',
            'data' => $discount,
        ], 201);
    }

    public function show($id)
    {
        $discount = Discount::find($id);

        if (!$discount) {
            return response()->json([
                'success' => false,
                'message' => 'Discount not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $discount,
        ]);
    }

    public function update(Request $request, $id)
    {
        $discount = Discount::find($id);

        if (!$discount) {
            return response()->json([
                'success' => false,
                'message' => 'Discount not found.',
            ], 404);
        }

        $validated = $request->validate([
            'code' => 'sometimes|required|string|unique:discounts,code,' . $id,
            'description' => 'sometimes|nullable|string',
            'percentage' => 'sometimes|required|numeric|min:1|max:100',
            'start_date' => 'sometimes|required|date',
            'end_date' => 'sometimes|required|date|after_or_equal:start_date',
            'is_active' => 'sometimes|boolean',
            'min_order_amount' => 'sometimes|nullable|numeric|min:0',
            'max_uses' => 'sometimes|nullable|integer|min:1',
        ]);

        $discount->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Discount updated successfully.',
            'data' => $discount->fresh(),
        ]);
    }

    public function destroy($id)
    {
        $discount = Discount::find($id);

        if (!$discount) {
            return response()->json([
                'success' => false,
                'message' => 'Discount not found.',
            ], 404);
        }

        $discount->delete();

        return response()->json([
            'success' => true,
            'message' => 'Discount deleted successfully.',
        ]);
    }

    public function toggleActive($id)
    {
        $discount = Discount::find($id);

        if (!$discount) {
            return response()->json([
                'success' => false,
                'message' => 'Discount not found.',
            ], 404);
        }

        $discount->update([
            'is_active' => !$discount->is_active,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Discount status toggled successfully.',
            'data' => $discount->fresh(),
        ]);
    }
}
