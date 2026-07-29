<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'ایمیل الزامی است',
            'email.email' => 'ایمیل معتبر نیست',
            'password.required' => 'رمز عبور الزامی است',
            'password.string' => 'رمز عبور باید متنی باشد',
            'password.min' => 'رمز عبور باید حداقل ۶ کاراکتر باشد',
        ];
    }
}
