<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => 'required|string|in:preparing,delivering,canceled,delivered',
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'وضعیت سفارش الزامی است',
            'status.string' => 'وضعیت سفارش باید متنی باشد',
            'status.in' => 'وضعیت انتخابی معتبر نیست',
        ];
    }
}
