@extends('gym.layouts.admin')

@section('title', 'ویرایش کد تخفیف')

@section('header', 'ویرایش کد تخفیف')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-white">ویرایش: <span class="font-mono" dir="ltr">{{ $discount->code }}</span></h1>
            <p class="text-sm text-gray-400 mt-1">ویرایش اطلاعات کد تخفیف</p>
        </div>
        <a href="{{ route('admin.discounts.index') }}" class="inline-flex items-center gap-2 rounded-lg bg-gray-700 px-4 py-2.5 text-sm font-semibold text-gray-300 hover:bg-gray-600 transition">
            <svg class="h-4 w-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            بازگشت
        </a>
    </div>

    <div class="rounded-xl bg-gray-800 border border-gray-700">
        <form method="POST" action="{{ route('admin.discounts.update', $discount) }}" x-data="discountForm()">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3 p-6">
                <div class="lg:col-span-2 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">کد تخفیف <span class="text-red-500">*</span></label>
                        <input type="text" name="code" value="{{ old('code', $discount->code) }}" required class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500" dir="ltr" style="text-transform: uppercase">
                        @error('code')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">توضیحات</label>
                        <textarea name="description" rows="3" class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500">{{ old('description', $discount->description) }}</textarea>
                        @error('description')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">درصد تخفیف <span class="text-red-500">*</span></label>
                        <input type="number" name="percentage" value="{{ old('percentage', $discount->percentage) }}" required step="0.01" min="0.01" max="100" class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500" dir="ltr">
                        @error('percentage')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">تاریخ شروع <span class="text-red-500">*</span></label>
                            <input type="date" name="start_date" value="{{ old('start_date', $discount->start_date?->format('Y-m-d')) }}" required class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500" dir="ltr">
                            @error('start_date')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">تاریخ پایان <span class="text-red-500">*</span></label>
                            <input type="date" name="end_date" value="{{ old('end_date', $discount->end_date?->format('Y-m-d')) }}" required class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500" dir="ltr">
                            @error('end_date')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="min_order_amount_display" class="block text-sm font-medium text-gray-400 mb-1">حداقل مبلغ سفارش (تومان)</label>
                            <input type="hidden" name="min_order_amount" :value="minOrderValue">
                            <input type="text" name="min_order_amount_display" id="min_order_amount_display" x-model="minOrderDisplay" @input="onMinOrderInput" inputmode="numeric" placeholder="0"
                                class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500" dir="ltr">
                            <p class="mt-1 text-xs text-gray-500">خالی = بدون حداقل مبلغ</p>
                            @error('min_order_amount')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">سقف استفاده</label>
                            <input type="number" name="max_uses" value="{{ old('max_uses', $discount->max_uses) }}" min="1" class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500" dir="ltr">
                            @error('max_uses')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-1">سقف استفاده برای هر کاربر</label>
                            <input type="number" name="per_user_limit" value="{{ old('per_user_limit', $discount->per_user_limit) }}" min="1" class="w-full rounded-lg bg-gray-900 border border-gray-600 px-3 py-2 text-sm text-white focus:border-red-500 focus:ring-1 focus:ring-red-500" dir="ltr">
                            <p class="mt-1 text-xs text-gray-500">خالی = نامحدود</p>
                            @error('per_user_limit')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $discount->is_active) ? 'checked' : '' }} class="w-4 h-4 text-red-600 focus:ring-red-500 border-gray-600 rounded bg-gray-900">
                        <span class="text-sm font-medium text-gray-300">فعال</span>
                    </label>
                </div>
                <div>
                    <div class="rounded-xl bg-gray-800 border border-gray-700 p-6 sticky top-20">
                        <div class="flex flex-col gap-3">
                            <button type="submit" class="w-full rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-500 transition">
                                بروزرسانی کد تخفیف
                            </button>
                            <a href="{{ route('admin.discounts.index') }}" class="w-full rounded-lg bg-gray-700 px-4 py-2.5 text-sm font-semibold text-gray-300 hover:bg-gray-600 transition text-center">
                                انصراف
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function discountForm() {
    return {
        minOrderDisplay: '{{ old('min_order_amount', $discount->min_order_amount) ? formatTomanPlain(old('min_order_amount', $discount->min_order_amount)) : '' }}',
        minOrderValue: '{{ old('min_order_amount', $discount->min_order_amount) }}',
        onMinOrderInput(event) {
            let val = event.target.value;
            const persianMap = {'۰':'0','۱':'1','۲':'2','۳':'3','۴':'4','۵':'5','۶':'6','۷':'7','۸':'8','۹':'9'};
            const arabicMap  = {'٠':'0','١':'1','٢':'2','٣':'3','٤':'4','٥':'5','٦':'6','٧':'7','٨':'8','٩':'9'};
            val = val.replace(/[۰-۹]/g, d => persianMap[d]);
            val = val.replace(/[٠-٩]/g, d => arabicMap[d]);
            val = val.replace(/[^0-9]/g, '');
            this.minOrderValue = val;
            this.minOrderDisplay = val.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }
    }
}
</script>
@endsection
