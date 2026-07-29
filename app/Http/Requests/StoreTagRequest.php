<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:video_tags,slug',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'نام برچسب الزامی است.',
            'name.string' => 'نام برچسب باید متنی باشد.',
            'name.max' => 'نام برچسب نمی‌تواند بیشتر از ۲۵۵ کاراکتر باشد.',
            'slug.string' => 'نامک باید متنی باشد.',
            'slug.max' => 'نامک نمی‌تواند بیشتر از ۲۵۵ کاراکتر باشد.',
            'slug.unique' => 'این قبلاً استفاده شده است.',
        ];
    }
}
