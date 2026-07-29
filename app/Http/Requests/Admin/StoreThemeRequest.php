<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreThemeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'primary_color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'secondary_color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'accent_color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'background_color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'text_color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'font_family' => 'required|string|max:100',
            'logo' => 'nullable|image|mimes:jpeg,png,svg|max:2048',
            'favicon' => 'nullable|image|mimes:ico,png|max:512',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'primary_color.required' => 'رنگ اصلی الزامی است',
            'primary_color.regex' => 'فرمت رنگ اصلی معتبر نیست',
            'secondary_color.required' => 'رنگ ثانویه الزامی است',
            'secondary_color.regex' => 'فرمت رنگ ثانویه معتبر نیست',
            'accent_color.required' => 'رنگ لهجه الزامی است',
            'accent_color.regex' => 'فرمت رنگ لهجه معتبر نیست',
            'background_color.required' => 'رنگ پس‌زمینه الزامی است',
            'background_color.regex' => 'فرمت رنگ پس‌زمینه معتبر نیست',
            'text_color.required' => 'رنگ متن الزامی است',
            'text_color.regex' => 'فرمت رنگ متن معتبر نیست',
            'font_family.required' => 'فونت خانواده الزامی است',
            'logo.image' => 'فایل انتخابی باید تصویر باشد',
            'logo.max' => 'حجم لوگو نمی‌تواند بیشتر از ۲ مگابایت باشد',
            'favicon.image' => 'فایل انتخابی باید تصویر باشد',
            'favicon.max' => 'حجم favicon نمی‌تواند بیشتر از ۵۱۲ کیلوبایت باشد',
            'hero_image.image' => 'فایل انتخابی باید تصویر باشد',
            'hero_image.max' => 'حجم تصویر hero نمی‌تواند بیشتر از ۵ مگابایت باشد',
        ];
    }
}
