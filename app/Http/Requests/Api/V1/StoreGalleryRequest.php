<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreGalleryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $validSlugs = ['drinks','fruits','vegetables','dairy','bakery','juice','oils','spices','frozen','cold-drinks','coffee','ice'];

        return [
            'img' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'details' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'gradient' => 'nullable|string|in:from-amber-500 to-orange-500,from-red-500 to-pink-500,from-blue-500 to-cyan-500,from-green-500 to-emerald-500,from-purple-500 to-pink-500,from-indigo-500 to-blue-500',
            'category_slug' => 'nullable|string|in:' . implode(',', $validSlugs),
        ];
    }

    public function messages(): array
    {
        return [
            'img.required' => 'تصویر الزامی است',
            'img.image' => 'فایل ارسالی باید تصویر باشد',
            'img.mimes' => 'فرمت تصویر مجاز نیست. فرمت‌های مجاز: jpeg, png, jpg, gif',
            'img.max' => 'حجم تصویر نمی‌تواند بیشتر از ۲ مگابایت باشد',
            'details.required' => 'توضیحات الزامی است',
            'details.string' => 'توضیحات باید متنی باشد',
            'details.max' => 'توضیحات نمی‌تواند بیشتر از ۲۵۵ کاراکتر باشد',
            'title.string' => 'عنوان باید متنی باشد',
            'title.max' => 'عنوان نمی‌تواند بیشتر از ۲۵۵ کاراکتر باشد',
            'subtitle.string' => 'زیرعنوان باید متنی باشد',
            'subtitle.max' => 'زیرعنوان نمی‌تواند بیشتر از ۲۵۵ کاراکتر باشد',
            'gradient.string' => 'گرادیان باید متنی باشد',
            'gradient.in' => 'گرادیان انتخابی معتبر نیست',
            'category_slug.string' => 'slug دسته‌بندی باید متنی باشد',
            'category_slug.in' => 'slug دسته‌بندی انتخابی معتبر نیست',
        ];
    }
}
