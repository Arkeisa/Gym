<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ManualAccessRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'package_id' => 'required|exists:packages,id',
            'duration_days' => 'required|integer|min:1|max:3650',
            'reason' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'شناسه کاربر الزامی است',
            'user_id.exists' => 'کاربر مورد نظر یافت نشد',
            'package_id.required' => 'شناسه پکیج الزامی است',
            'package_id.exists' => 'پکیج مورد نظر یافت نشد',
            'duration_days.required' => 'مدت زمان دسترسی الزامی است',
            'duration_days.integer' => 'مدت زمان باید عدد صحیح باشد',
            'duration_days.min' => 'مدت زمان باید حداقل ۱ روز باشد',
            'duration_days.max' => 'مدت زمان نمی‌تواند بیشتر از ۳۶۵۰ روز باشد',
            'reason.string' => 'دلیل باید متنی باشد',
            'reason.max' => 'دلیل نمی‌تواند بیشتر از ۵۰۰ کاراکتر باشد',
        ];
    }
}
