<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StorePageContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:page_contents,slug',
            'content' => 'required|string',
            'is_published' => 'nullable|boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'page_type' => 'nullable|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'عنوان صفحه الزامی است',
            'slug.required' => 'slug صفحه الزامی است',
            'slug.unique' => 'این slug قبلاً استفاده شده است',
            'content.required' => 'محتوای صفحه الزامی است',
            'meta_title.max' => 'عنوان متا نمی‌تواند بیشتر از ۲۵۵ کاراکتر باشد',
            'meta_description.max' => 'توضیحات متا نمی‌تواند بیشتر از ۵۰۰ کاراکتر باشد',
            'page_type.max' => 'نوع صفحه نمی‌تواند بیشتر از ۱۰۰ کاراکتر باشد',
        ];
    }
}
