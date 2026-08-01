<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDiscountRequest;
use App\Http\Requests\UpdateDiscountRequest;
use App\Models\Discount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminDiscountController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index(Request $request)
    {
        $query = Discount::query()->withCount('usages');

        if ($search = trim($request->get('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        $discounts = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.discounts.index', compact('discounts'));
    }

    public function create()
    {
        return view('admin.discounts.create');
    }

    public function store(StoreDiscountRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;
        $data['used_count'] = 0;

        Discount::create($data);

        return redirect()->route('admin.discounts.index')
            ->with('success', 'کد تخفیف با موفقیت ایجاد شد.');
    }

    public function edit(Discount $discount)
    {
        return view('admin.discounts.edit', compact('discount'));
    }

    public function update(UpdateDiscountRequest $request, Discount $discount)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $discount->update($data);

        return redirect()->route('admin.discounts.index')
            ->with('success', 'کد تخفیف با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Discount $discount)
    {
        $discount->delete();

        Log::info('Discount deleted', ['discount_id' => $discount->id, 'code' => $discount->code]);

        return redirect()->route('admin.discounts.index')
            ->with('success', 'کد تخفیف با موفقیت حذف شد.');
    }

    public function toggleActive(Discount $discount)
    {
        $discount->update(['is_active' => !$discount->is_active]);

        return back()->with('success', 'وضعیت فعال کد تخفیف تغییر کرد.');
    }
}
