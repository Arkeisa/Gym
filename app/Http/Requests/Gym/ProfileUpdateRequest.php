<?php

namespace App\Http\Requests\Gym;

use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|max:255',
            'phone' => 'sometimes|string|max:20',
            'bio' => 'sometimes|string|max:1000',
            'avatar' => 'sometimes|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.string' => 'نام باید متنی باشد',
            'email.email' => 'ایمیل معتبر نیست',
            'phone.string' => 'شماره تلفن باید متنی باشد',
            'bio.string' => 'بیوگرافی باید متنی باشد',
            'bio.max' => 'بیوگرافی نمی‌تواند بیشتر از ۱۰۰۰ کاراکتر باشد',
            'avatar.image' => 'فایل انتخابی باید تصویر باشد',
            'avatar.mimes' => 'فرمت تصویر معتبر نیست',
            'avatar.max' => 'حجم تصویر نمی‌تواند بیشتر از ۲ مگابایت باشد',
        ];
    }
}
