<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GrantManualAccessRequest extends FormRequest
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
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after:starts_at',
            'reason' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'شناسه کاربر الزامی است.',
            'user_id.exists' => 'کاربر انتخابی وجود ندارد.',
            'package_id.required' => 'شناسه پکیج الزامی است.',
            'package_id.exists' => 'پکیج انتخابی وجود ندارد.',
            'starts_at.required' => 'تاریخ شروع الزامی است.',
            'starts_at.date' => 'تاریخ شروع معتبر نیست.',
            'ends_at.required' => 'تاریخ پایان الزامی است.',
            'ends_at.date' => 'تاریخ پایان معتبر نیست.',
            'ends_at.after' => 'تاریخ پایان باید بعد از تاریخ شروع باشد.',
            'reason.string' => 'دلیل باید متنی باشد.',
            'reason.max' => 'دلیل نمی‌تواند بیشتر از ۵۰۰ کاراکتر باشد.',
        ];
    }
}
