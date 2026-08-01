<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVideoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('price')) {
            $this->merge([
                'price' => normalizePrice($this->input('price')),
            ]);
        }
    }

    public function rules(): array
    {
        $video = $this->route('video');

        return [
            'title' => 'required|string|max:255',
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('videos', 'slug')->ignore($video->id),
            ],
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',

            'difficulty' => 'nullable|string|in:beginner,intermediate,advanced',
            'goal' => 'nullable|string|max:255',
            'equipment' => 'nullable|string|max:255',
            'video_file' => 'nullable|file|mimes:mp4,avi,mov,webm|max:' . (config('media.upload_max_bytes') / 1024),
            'thumbnail' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:10240',
            'comments_enabled' => 'nullable|boolean',
            'is_free' => 'nullable|boolean',
            'is_package_only' => 'nullable|boolean',
            'price' => 'nullable|numeric|min:0|max:9999999999.99',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:video_categories,id',
            'package_id' => [
                'nullable',
                'integer',
                Rule::exists('packages', 'id')
                    ->where('is_active', 1)
                    ->whereNull('deleted_at'),
            ],
            'episode_number' => 'nullable|integer|min:1',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->has('package_ids')) {
                $validator->errors()->add('package_ids', 'فرمت پکیج نامعتبر است.');
            }

            $video = $this->route('video');
            $isFree = $this->has('is_free') ? $this->boolean('is_free') : ($this->has('is_package_only') ? false : (bool) $video->is_free);
            $isPackageOnly = $this->has('is_package_only') ? $this->boolean('is_package_only') : ($this->has('is_free') ? false : (bool) $video->is_package_only);
            $packageId = $this->input('package_id');

            if ($isFree && $isPackageOnly) {
                $validator->errors()->add('is_package_only', 'یک ویدیو نمی‌تواند همزمان رایگان و فقط-پکیجی باشد.');
                return;
            }

            if ($isFree) {
                if (!empty($packageId)) {
                    $validator->errors()->add('package_id', 'ویدیوی رایگان نمی‌تواند به پکیج متصل باشد.');
                }
                return;
            }

            if ($isPackageOnly) {
                if (empty($packageId) && !$video->packages()->exists()) {
                    $validator->errors()->add('package_id', 'برای ویدیوی فقط-پکیجی باید یک پکیج انتخاب کنید.');
                }
                return;
            }

            if (!empty($packageId)) {
                $validator->errors()->add('package_id', 'ویدیوی قابل خرید جداگانه نمی‌تواند به پکیج متصل باشد.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'title.required' => 'عنوان ویدیو الزامی است.',
            'title.string' => 'عنوان ویدیو باید متنی باشد.',
            'title.max' => 'عنوان ویدیو نمی‌تواند بیشتر از ۲۵۵ کاراکتر باشد.',
            'video_file.file' => 'فایل ویدیو معتبر نیست.',
            'video_file.mimes' => 'فرمت فایل ویدیو معتبر نیست.',
            'video_file.max' => 'حجم فایل ویدیو نمی‌تواند بیشتر از ۱ گیگابایت باشد.',
            'thumbnail.file' => 'کاور معتبر نیست.',
            'thumbnail.mimes' => 'فرمت کاور معتبر نیست.',
            'thumbnail.max' => 'حجم کاور نمی‌تواند بیشتر از ۱۰ مگابایت باشد.',
            'category_ids.array' => 'دسته‌بندی‌ها باید آرایه باشند.',
            'category_ids.*.exists' => 'یکی از دسته‌بندی‌های انتخابی وجود ندارد.',
            'package_id.integer' => 'پکیج انتخابی نامعتبر است.',
            'package_id.exists' => 'پکیج انتخابی وجود ندارد یا فعال نیست.',
            'episode_number.integer' => 'شماره قسمت باید یک عدد صحیح باشد.',
            'episode_number.min' => 'شماره قسمت حداقل باید ۱ باشد.',
        ];
    }
}
