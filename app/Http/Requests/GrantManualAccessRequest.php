<?php

namespace App\Http\Requests;

use App\Models\Video;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Validator;

class GrantManualAccessRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'package_id' => 'nullable|exists:packages,id',
            'video_id' => 'nullable|exists:videos,id',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after:starts_at',
            'is_lifetime' => 'nullable|boolean',
            'reason' => 'nullable|string|max:500',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $data = $this->all();

            $hasPackage = !empty($data['package_id']);
            $hasVideo = !empty($data['video_id']);
            $hasTarget = $hasPackage || $hasVideo;

            if (!$hasTarget) {
                $validator->errors()->add('package_id', 'یکی از پکیج یا ویدیو باید انتخاب شود.');
                return;
            }

            if ($hasPackage && $hasVideo) {
                $validator->errors()->add('package_id', 'فقط یکی از پکیج یا ویدیو باید انتخاب شود.');
                return;
            }

            if ($hasVideo) {
                $video = Video::find($data['video_id']);
                if ($video && ($video->is_free || $video->is_package_only)) {
                    $validator->errors()->add('video_id', 'دسترسی مستقیم فقط به ویدیوهای فروش تکی قابل اعطاست.');
                    return;
                }
            }

            $isLifetime = !empty($data['is_lifetime']);

            if (!$isLifetime && empty($data['starts_at'])) {
                $validator->errors()->add('starts_at', 'تاریخ شروع الزامی است.');
            }

            if (!$isLifetime && empty($data['ends_at'])) {
                $validator->errors()->add('ends_at', 'تاریخ پایان الزامی است.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'شناسه کاربر الزامی است.',
            'user_id.exists' => 'کاربر انتخابی وجود ندارد.',
            'package_id.exists' => 'پکیج انتخابی وجود ندارد.',
            'video_id.exists' => 'ویدیوی انتخابی وجود ندارد.',
            'starts_at.date' => 'تاریخ شروع معتبر نیست.',
            'ends_at.date' => 'تاریخ پایان معتبر نیست.',
            'ends_at.after' => 'تاریخ پایان باید بعد از تاریخ شروع باشد.',
            'reason.string' => 'دلیل باید متنی باشد.',
            'reason.max' => 'دلیل نمی‌تواند بیشتر از ۵۰۰ کاراکتر باشد.',
        ];
    }
}
