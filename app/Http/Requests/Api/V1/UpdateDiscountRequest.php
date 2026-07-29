<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDiscountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $discountId = $this->route('discount')?->id ?? $this->route('id');

        return [
            'code' => 'required|string|max:50|unique:discounts,code,' . $discountId,
            'description' => 'nullable|string|max:500',
            'percentage' => 'required|numeric|between:0.01,100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_uses' => 'nullable|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'کد تخفیف الزامی است',
            'code.string' => 'کد تخفیف باید متنی باشد',
            'code.max' => 'کد تخفیف نمی‌تواند بیشتر از ۵۰ کاراکتر باشد',
            'code.unique' => 'این کد تخفیف قبلاً استفاده شده است',
            'description.string' => 'توضیحات باید متنی باشد',
            'description.max' => 'توضیحات نمی‌تواند بیشتر از ۵۰۰ کاراکتر باشد',
            'percentage.required' => 'درصد تخفیف الزامی است',
            'percentage.numeric' => 'درصد تخفیف باید عددی باشد',
            'percentage.between' => 'درصد تخفیف باید بین ۰.۰۱ و ۱۰۰ باشد',
            'start_date.required' => 'تاریخ شروع الزامی است',
            'start_date.date' => 'تاریخ شروع معتبر نیست',
            'end_date.required' => 'تاریخ پایان الزامی است',
            'end_date.date' => 'تاریخ پایان معتبر نیست',
            'end_date.after_or_equal' => 'تاریخ پایان باید بعد از تاریخ شروع باشد',
            'min_order_amount.numeric' => 'حداقل مبلغ سفارش باید عددی باشد',
            'min_order_amount.min' => 'حداقل مبلغ سفارش نمی‌تواند منفی باشد',
            'max_uses.integer' => 'حداکثر استفاده باید عدد صحیح باشد',
            'max_uses.min' => 'حداکثر استفاده باید حداقل ۱ باشد',
        ];
    }
}
