<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $category = $this->route('category');

        return [
            'name' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('video_categories', 'slug')->ignore($category->id),
            ],
            'parent_id' => 'nullable|exists:video_categories,id',
            'description' => 'nullable|string|max:1000',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'نام دسته‌بندی الزامی است.',
            'name.string' => 'نام دسته‌بندی باید متنی باشد.',
            'name.max' => 'نام دسته‌بندی نمی‌تواند بیشتر از ۲۵۵ کاراکتر باشد.',
            'slug.string' => 'نامک باید متنی باشد.',
            'slug.max' => 'نامک نمی‌تواند بیشتر از ۲۵۵ کاراکتر باشد.',
            'slug.unique' => 'این نامک قبلاً استفاده شده است.',
            'parent_id.exists' => 'دسته‌بندی والد انتخابی وجود ندارد.',
            'description.string' => 'توضیحات باید متنی باشد.',
            'description.max' => 'توضیحات نمی‌تواند بیشتر از ۱۰۰۰ کاراکتر باشد.',
            'sort_order.integer' => 'ترتیب باید عددی باشد.',
            'sort_order.min' => 'ترتیب نمی‌تواند منفی باشد.',
            'is_active.boolean' => 'وضعیت فعال باید true یا false باشد.',
        ];
    }
}
