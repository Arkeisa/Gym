<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $package = $this->route('package');

        return [
            'name' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('packages', 'slug')->ignore($package->id),
            ],
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'nullable|integer|min:1',
            'trial_days' => 'nullable|integer|min:0',
            'level' => 'nullable|integer|min:1',
            'featured' => 'nullable|boolean',
            'homepage_order' => [
                'nullable',
                'integer',
                'min:1',
                'max:6',
                Rule::unique('packages', 'homepage_order')
                    ->ignore($package->id)
                    ->whereNull('deleted_at'),
            ],
            'is_active' => 'nullable|boolean',
            'benefits' => 'nullable|array',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'integer|exists:video_categories,id',
            'thumbnail' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:10240',
            'banner' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'نام پکیج الزامی است.',
            'name.string' => 'نام پکیج باید متنی باشد.',
            'name.max' => 'نام پکیج نمی‌تواند بیشتر از ۲۵۵ کاراکتر باشد.',
            'slug.string' => 'نامک باید متنی باشد.',
            'slug.max' => 'نامک نمی‌تواند بیشتر از ۲۵۵ کاراکتر باشد.',
            'slug.unique' => 'این نامک قبلاً استفاده شده است.',
            'short_description.string' => 'توضیحات کوتاه باید متنی باشد.',
            'short_description.max' => 'توضیحات کوتاه نمی‌تواند بیشتر از ۵۰۰ کاراکتر باشد.',
            'description.string' => 'توضیحات باید متنی باشد.',
            'price.required' => 'قیمت الزامی است.',
            'price.numeric' => 'قیمت باید عددی باشد.',
            'price.min' => 'قیمت نمی‌تواند منفی باشد.',
            'duration_days.integer' => 'مدت روز باید عددی باشد.',
            'duration_days.min' => 'مدت روز نمی‌تواند کمتر از ۱ باشد.',
            'trial_days.integer' => 'روزهای آزمایشی باید عددی باشد.',
            'trial_days.min' => 'روزهای آزمایشی نمی‌تواند منفی باشد.',
            'level.integer' => 'سطح باید عددی باشد.',
            'level.min' => 'سطح نمی‌تواند کمتر از ۱ باشد.',
            'featured.boolean' => 'ویژه باید true یا false باشد.',
            'homepage_order.integer' => 'جایگاه صفحه اصلی باید عددی باشد.',
            'homepage_order.min' => 'جایگاه صفحه اصلی باید بین ۱ تا ۶ باشد.',
            'homepage_order.max' => 'جایگاه صفحه اصلی باید بین ۱ تا ۶ باشد.',
            'homepage_order.unique' => 'این جایگاه قبلاً توسط یک پکیج ویژه دیگر استفاده شده است.',
            'is_active.boolean' => 'وضعیت فعال باید true یا false باشد.',
            'benefits.array' => 'مزایا باید آرایه باشند.',
            'category_ids.array' => 'دسته‌بندی‌ها باید آرایه باشند.',
            'category_ids.*.integer' => 'دسته‌بندی نامعتبر است.',
            'category_ids.*.exists' => 'دسته‌بندی انتخاب شده وجود ندارد.',
            'thumbnail.file' => 'تصویر بندانگشتی معتبر نیست.',
            'thumbnail.mimes' => 'فرمت تصویر بندانگشتی معتبر نیست.',
            'thumbnail.max' => 'حجم کاور نمی‌تواند بیشتر از ۱۰ مگابایت باشد.',
            'banner.file' => 'بنر معتبر نیست.',
            'banner.mimes' => 'فرمت بنر معتبر نیست.',
            'banner.max' => 'حجم بنر نمی‌تواند بیشتر از ۱۰ مگابایت باشد.',
        ];
    }
}
