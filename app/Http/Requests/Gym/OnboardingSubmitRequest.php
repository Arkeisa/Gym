<?php

namespace App\Http\Requests\Gym;

use Illuminate\Foundation\Http\FormRequest;

class OnboardingSubmitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'form_id' => 'required|exists:forms,id',
            'version_id' => 'required|exists:form_versions,id',
            'answers' => 'required|array|min:1',
            'answers.*.field_id' => 'required|exists:form_fields,id',
            'answers.*.value' => 'required|string|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'form_id.required' => 'شناسه فرم الزامی است',
            'form_id.exists' => 'فرم مورد نظر یافت نشد',
            'version_id.required' => 'شناسه نسخه فرم الزامی است',
            'version_id.exists' => 'نسخه فرم مورد نظر یافت نشد',
            'answers.required' => 'پاسخ‌ها الزامی است',
            'answers.array' => 'پاسخ‌ها باید آرایه باشد',
            'answers.min' => 'حداقل یک پاسخ الزامی است',
            'answers.*.field_id.required' => 'شناسه فیلد پاسخ الزامی است',
            'answers.*.field_id.exists' => 'فیلد مورد نظر یافت نشد',
            'answers.*.value.required' => 'مقدار پاسخ الزامی است',
            'answers.*.value.string' => 'مقدار پاسخ باید متنی باشد',
        ];
    }
}
