<?php

namespace App\Http\Requests;

use App\Models\Package;
use App\Models\Video;
use Illuminate\Foundation\Http\FormRequest;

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
            'resource_type' => 'required|in:package,video',
            'resource_ids' => 'required|array|min:1',
            'resource_ids.*' => 'integer|min:1',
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
            $type = $data['resource_type'] ?? null;
            $ids = $data['resource_ids'] ?? [];
            $isLifetime = !empty($data['is_lifetime']);

            if (!in_array($type, ['package', 'video'], true) || !is_array($ids) || empty($ids)) {
                return;
            }

            $ids = array_values(array_unique(array_map('intval', $ids)));

            if ($type === 'package') {
                $found = Package::whereIn('id', $ids)
                    ->where('is_active', true)
                    ->pluck('id')
                    ->map(fn ($id) => (int) $id)
                    ->all();
            } else {
                $found = Video::whereIn('id', $ids)
                    ->where('is_free', false)
                    ->where('is_package_only', false)
                    ->pluck('id')
                    ->map(fn ($id) => (int) $id)
                    ->all();
            }

            if (array_diff($ids, $found)) {
                $validator->errors()->add(
                    'resource_ids',
                    $type === 'package'
                        ? 'یکی از پکیج‌های انتخاب‌شده موجود یا فعال نیست.'
                        : 'یکی از ویدیوهای انتخاب‌شده برای فروش تکی معتبر نیست.'
                );
            }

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
            'resource_type.required' => 'نوع دسترسی الزامی است.',
            'resource_type.in' => 'نوع دسترسی نامعتبر است.',
            'resource_ids.required' => 'حداقل یک مورد باید انتخاب شود.',
            'resource_ids.array' => 'لیست موارد انتخاب‌شده نامعتبر است.',
            'resource_ids.min' => 'حداقل یک مورد باید انتخاب شود.',
            'resource_ids.*.integer' => 'شناسه انتخاب‌شده نامعتبر است.',
            'resource_ids.*.min' => 'شناسه انتخاب‌شده نامعتبر است.',
            'starts_at.date' => 'تاریخ شروع معتبر نیست.',
            'ends_at.date' => 'تاریخ پایان معتبر نیست.',
            'ends_at.after' => 'تاریخ پایان باید بعد از تاریخ شروع باشد.',
            'reason.string' => 'دلیل باید متنی باشد.',
            'reason.max' => 'دلیل نمی‌تواند بیشتر از ۵۰۰ کاراکتر باشد.',
        ];
    }
}
