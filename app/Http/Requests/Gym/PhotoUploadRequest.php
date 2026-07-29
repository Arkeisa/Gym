<?php

namespace App\Http\Requests\Gym;

use Illuminate\Foundation\Http\FormRequest;

class PhotoUploadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'notes' => 'nullable|string|max:500',
            'weight' => 'nullable|numeric|min:0|max:500',
            'body_fat' => 'nullable|numeric|min:0|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'image.required' => 'تصویر الزامی است',
            'image.image' => 'فایل انتخابی باید تصویر باشد',
            'image.mimes' => 'فرمت تصویر معتبر نیست',
            'image.max' => 'حجم تصویر نمی‌تواند بیشتر از ۵ مگابایت باشد',
            'notes.string' => 'یادداشت باید متنی باشد',
            'weight.numeric' => 'وزن باید عددی باشد',
            'weight.min' => 'وزن نمی‌تواند منفی باشد',
            'weight.max' => 'وزن نمی‌تواند بیشتر از ۵۰۰ باشد',
            'body_fat.numeric' => 'درصد چربی باید عددی باشد',
            'body_fat.min' => 'درصد چربی نمی‌تواند منفی باشد',
            'body_fat.max' => 'درصد چربی نمی‌تواند بیشتر از ۱۰۰ باشد',
        ];
    }
}
