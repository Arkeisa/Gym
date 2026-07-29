<?php

namespace App\Http\Requests\Gym;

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
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'discount_code' => 'nullable|string|max:50',
            'payment_method' => 'required|in:online,wallet,card',
            'card_number' => 'required_if:payment_method,card|nullable|string|max:19',
            'card_holder' => 'required_if:payment_method,card|nullable|string|max:255',
            'card_expiry' => 'required_if:payment_method,card|nullable|string|max:5',
            'card_cvv' => 'required_if:payment_method,card|nullable|string|max:4',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'نام الزامی است',
            'name.string' => 'نام باید متنی باشد',
            'phone.required' => 'شماره تلفن الزامی است',
            'phone.string' => 'شماره تلفن باید متنی باشد',
            'payment_method.required' => 'روش پرداخت الزامی است',
            'payment_method.in' => 'روش پرداخت معتبر نیست',
            'card_number.required_if' => 'شماره کارت هنگام پرداخت با کارت الزامی است',
            'card_holder.required_if' => 'نام صاحب کارت هنگام پرداخت با کارت الزامی است',
            'card_expiry.required_if' => 'تاریخ انقضای کارت هنگام پرداخت با کارت الزامی است',
            'card_cvv.required_if' => 'کد CVV هنگام پرداخت با کارت الزامی است',
        ];
    }
}
