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
            'trainer_name' => 'nullable|string|max:255',
            'difficulty' => 'nullable|string|in:beginner,intermediate,advanced',
            'goal' => 'nullable|string|max:255',
            'equipment' => 'nullable|string|max:255',
            'video_file' => 'nullable|file|mimes:mp4,avi,mov,webm|max:' . (config('media.upload_max_bytes') / 1024),
            'thumbnail' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:10240',
            'is_free_preview' => 'nullable|boolean',
            'preview_duration_seconds' => 'nullable|integer|in:60,120,180,240,300',
            'comments_enabled' => 'nullable|boolean',
            'published_at' => 'nullable|date',
            'sort_order' => 'nullable|integer|min:0',
            'category_ids' => 'nullable|array',
            'category_ids.*' => 'exists:video_categories,id',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'exists:video_tags,id',
            'package_ids' => 'nullable|array',
            'package_ids.*' => 'exists:packages,id',
            'episode_number' => 'nullable|integer|min:1',
        ];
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
            'tag_ids.array' => 'برچسب‌ها باید آرایه باشند.',
            'tag_ids.*.exists' => 'یکی از برچسب‌های انتخابی وجود ندارد.',
            'package_ids.array' => 'پکیج‌ها باید آرایه باشند.',
            'package_ids.*.exists' => 'یکی از پکیج‌های انتخابی وجود ندارد.',
            'episode_number.integer' => 'شماره قسمت باید یک عدد صحیح باشد.',
            'episode_number.min' => 'شماره قسمت حداقل باید ۱ باشد.',
        ];
    }
}
