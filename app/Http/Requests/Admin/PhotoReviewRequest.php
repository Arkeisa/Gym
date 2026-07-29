<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PhotoReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'review_status' => 'required|in:accepted,rejected',
            'review_note' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'review_status.required' => 'وضعیت بررسی الزامی است',
            'review_status.in' => 'وضعیت بررسی معتبر نیست',
            'review_note.string' => 'یادداشت بررسی باید متنی باشد',
            'review_note.max' => 'یادداشت بررسی نمی‌تواند بیشتر از ۵۰۰ کاراکتر باشد',
        ];
    }
}
