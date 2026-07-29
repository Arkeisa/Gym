<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'address' => 'required|string|min:10',
            'discount_code' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'address.required' => 'لطفا آدرس خود را وارد کنید',
            'address.string' => 'آدرس باید متنی باشد',
            'address.min' => 'آدرس باید حداقل ۱۰ کاراکتر باشد',
            'discount_code.string' => 'کد تخفیف باید متنی باشد',
        ];
    }
}
