<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id ?? $this->user()?->id;

        return [
            'name' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $userId,
            'phone' => 'required|string|size:11',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'نام الزامی است',
            'name.string' => 'نام باید متنی باشد',
            'name.max' => 'نام نمی‌تواند بیشتر از ۲۵۵ کاراکتر باشد',
            'lastname.required' => 'نام خانوادگی الزامی است',
            'lastname.string' => 'نام خانوادگی باید متنی باشد',
            'lastname.max' => 'نام خانوادگی نمی‌تواند بیشتر از ۲۵۵ کاراکتر باشد',
            'email.required' => 'ایمیل الزامی است',
            'email.email' => 'ایمیل معتبر نیست',
            'email.max' => 'ایمیل نمی‌تواند بیشتر از ۲۵۵ کاراکتر باشد',
            'email.unique' => 'این ایمیل قبلا ثبت شده است',
            'phone.required' => 'شماره تلفن الزامی است',
            'phone.size' => 'شماره تلفن باید ۱۱ رقم باشد',
        ];
    }
}
