<?php

namespace App\Http\Requests;

use App\Models\Discount;
use Illuminate\Foundation\Http\FormRequest;

class UpdateDiscountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation(): void
    {
        if ($this->has('code')) {
            $this->merge([
                'code' => strtoupper(trim($this->input('code'))),
            ]);
        }

        if ($this->has('min_order_amount')) {
            $this->merge([
                'min_order_amount' => normalizePrice($this->input('min_order_amount')),
            ]);
        }
    }

    public function rules(): array
    {
        $discountId = $this->route('discount');
        if ($discountId instanceof Discount) {
            $discountId = $discountId->id;
        }

        return [
            'code' => 'required|string|max:50|unique:discounts,code,' . $discountId,
            'description' => 'nullable|string|max:500',
            'percentage' => 'required|numeric|between:0.01,100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_active' => 'nullable|boolean',
            'min_order_amount' => 'nullable|numeric|min:0|max:99999999.99',
            'max_uses' => 'nullable|integer|min:1',
            'per_user_limit' => 'nullable|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'کد تخفیف الزامی است.',
            'code.string' => 'کد تخفیف باید متنی باشد.',
            'code.max' => 'کد تخفیف نمی‌تواند بیشتر از ۵۰ کاراکتر باشد.',
            'code.unique' => 'این کد تخفیف قبلاً ثبت شده است.',
            'description.string' => 'توضیحات باید متنی باشد.',
            'description.max' => 'توضیحات نمی‌تواند بیشتر از ۵۰۰ کاراکتر باشد.',
            'percentage.required' => 'درصد تخفیف الزامی است.',
            'percentage.numeric' => 'درصد تخفیف باید عددی باشد.',
            'percentage.between' => 'درصد تخفیف باید بین ۰.۰۱ تا ۱۰۰ باشد.',
            'start_date.required' => 'تاریخ شروع الزامی است.',
            'start_date.date' => 'تاریخ شروع معتبر نیست.',
            'end_date.required' => 'تاریخ پایان الزامی است.',
            'end_date.date' => 'تاریخ پایان معتبر نیست.',
            'end_date.after_or_equal' => 'تاریخ پایان باید بعد از تاریخ شروع باشد.',
            'min_order_amount.numeric' => 'حداقل مبلغ سفارش باید عددی باشد.',
            'min_order_amount.min' => 'حداقل مبلغ سفارش نمی‌تواند منفی باشد.',
            'min_order_amount.max' => 'حداقل مبلغ سفارش بیش از حد مجاز است.',
            'max_uses.integer' => 'سقف استفاده باید عددی باشد.',
            'max_uses.min' => 'سقف استفاده باید حداقل ۱ باشد.',
            'per_user_limit.integer' => 'سقف استفاده برای هر کاربر باید عددی باشد.',
            'per_user_limit.min' => 'سقف استفاده برای هر کاربر باید حداقل ۱ باشد.',
            'is_active.boolean' => 'وضعیت فعال باید true یا false باشد.',
        ];
    }
}
