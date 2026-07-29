<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'details' => 'required|string|max:1000',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string|in:نوشیدنی‌ها,میوه,سبزیجات,لبنیات,نان و غلات,آبمیوه,روغن,ادویه,یخچالی,نوشیدنی سرد,قهوه,یخ',
            'img' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'عنوان محصول الزامی است',
            'title.string' => 'عنوان محصول باید متنی باشد',
            'title.max' => 'عنوان محصول نمی‌تواند بیشتر از ۲۵۵ کاراکتر باشد',
            'details.required' => 'توضیحات محصول الزامی است',
            'details.string' => 'توضیحات محصول باید متنی باشد',
            'details.max' => 'توضیحات محصول نمی‌تواند بیشتر از ۱۰۰۰ کاراکتر باشد',
            'price.required' => 'قیمت محصول الزامی است',
            'price.numeric' => 'قیمت محصول باید عددی باشد',
            'price.min' => 'قیمت محصول نمی‌تواند منفی باشد',
            'category.required' => 'دسته‌بندی محصول الزامی است',
            'category.string' => 'دسته‌بندی محصول باید متنی باشد',
            'category.in' => 'دسته‌بندی انتخابی معتبر نیست',
            'img.required' => 'تصویر محصول الزامی است',
            'img.image' => 'فایل ارسالی باید تصویر باشد',
            'img.mimes' => 'فرمت تصویر مجاز نیست. فرمت‌های مجاز: jpeg, png, jpg, gif',
            'img.max' => 'حجم تصویر نمی‌تواند بیشتر از ۲ مگابایت باشد',
        ];
    }
}
