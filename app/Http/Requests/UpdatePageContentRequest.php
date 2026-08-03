<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePageContentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => 'sometimes|string|max:255',
            'slug' => 'sometimes|string|max:255|alpha_dash|unique:page_contents,slug,' . $this->route('page'),
            'content' => 'sometimes|nullable|string',
            'meta_description' => 'sometimes|nullable|string|max:500',
            'is_published' => 'sometimes|boolean',
            'page_type' => 'sometimes|nullable|string|max:100',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'عنوان صفحه الزامی است.',
            'title.max' => 'عنوان صفحه نمی‌تواند بیشتر از ۲۵۵ کاراکتر باشد.',
            'slug.unique' => 'این نامک قبلاً استفاده شده است.',
            'slug.alpha_dash' => 'نامک فقط شامل حروف، اعداد، خط تیره و زیرخط باشد.',
            'meta_description.max' => 'توضیحات متا نمی‌تواند بیشتر از ۵۰۰ کاراکتر باشد.',
        ];
    }
}
