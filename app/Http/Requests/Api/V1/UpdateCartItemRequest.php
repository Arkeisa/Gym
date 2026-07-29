<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCartItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'quantity' => 'required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'quantity.required' => 'تعداد الزامی است',
            'quantity.integer' => 'تعداد باید عدد صحیح باشد',
            'quantity.min' => 'تعداد باید حداقل ۱ باشد',
        ];
    }
}
