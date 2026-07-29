<?php

namespace App\Http\Controllers;

use App\Models\Discount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DiscountController extends Controller
{
    public function index()
    {
        $discounts = Discount::orderBy('created_at', 'desc')->get();
        return view('admin.discounts.index', compact('discounts'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'code' => 'required|string|max:50|unique:discounts,code',
                'description' => 'nullable|string|max:500',
                'percentage' => 'required|numeric|between:0.01,100',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'min_order_amount' => 'nullable|numeric|min:0',
                'max_uses' => 'nullable|integer|min:1',
            ]);

            $validated['code'] = strtoupper($validated['code']);
            $validated['used_count'] = 0;

            Discount::create($validated);

            return redirect('/dash#discount-section')->with('success', 'Discount created successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect('/dash#add-discount')->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error creating discount: ' . $e->getMessage());
            return redirect('/dash#discount-section')->with('error', 'Error creating discount.');
        }
    }

    public function edit($id)
    {
        $discount = Discount::findOrFail($id);
        return view('admin.discounts.edit', compact('discount'));
    }

    public function update(Request $request, $id)
    {
        try {
            $discount = Discount::findOrFail($id);

            $validated = $request->validate([
                'code' => 'required|string|max:50|unique:discounts,code,' . $id,
                'description' => 'nullable|string|max:500',
                'percentage' => 'required|numeric|between:0.01,100',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'min_order_amount' => 'nullable|numeric|min:0',
                'max_uses' => 'nullable|integer|min:1',
            ]);

            $validated['code'] = strtoupper($validated['code']);
            $discount->update($validated);

            return redirect('/dash#discount-section')->with('success', 'Discount updated successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect('/dash/edit-discount/' . $id)->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error updating discount: ' . $e->getMessage());
            return redirect('/dash#discount-section')->with('error', 'Error updating discount.');
        }
    }

    public function destroy($id)
    {
        try {
            $discount = Discount::findOrFail($id);
            $discount->delete();
            return redirect('/dash#discount-section')->with('success', 'Discount deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error deleting discount: ' . $e->getMessage());
            return redirect('/dash#discount-section')->with('error', 'Error deleting discount.');
        }
    }

    public function toggle($id)
    {
        try {
            $discount = Discount::findOrFail($id);
            $discount->is_active = !$discount->is_active;
            $discount->save();

            return response()->json([
                'success' => true,
                'is_active' => $discount->is_active,
                'status_label' => $discount->statusLabel(),
                'status_color' => $discount->statusColor(),
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => 'Error toggling status'], 500);
        }
    }

    public function validateCode(Request $request)
    {
        try {
            $request->validate([
                'code' => 'required|string',
            ]);

            $code = strtoupper(trim($request->code));

            $discount = Discount::where('code', $code)->first();

            if (!$discount) {
                return response()->json(['success' => false, 'message' => 'Invalid discount code.']);
            }

            if (!$discount->is_active) {
                return response()->json(['success' => false, 'message' => 'Invalid discount code.']);
            }

            if ($discount->isExpired()) {
                return response()->json(['success' => false, 'message' => 'Discount code has expired.']);
            }

            if ($discount->isUpcoming()) {
                return response()->json(['success' => false, 'message' => 'Discount code is not yet active.']);
            }

            if ($discount->max_uses !== null && $discount->used_count >= $discount->max_uses) {
                return response()->json(['success' => false, 'message' => 'Discount code usage limit reached.']);
            }

            return response()->json([
                'success' => true,
                'discount' => [
                    'id' => $discount->id,
                    'code' => $discount->code,
                    'percentage' => $discount->percentage,
                    'description' => $discount->description,
                    'min_order_amount' => $discount->min_order_amount,
                ],
                'message' => 'Discount code applied successfully.',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Please provide a discount code.'], 422);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error validating discount code.'], 500);
        }
    }
}
