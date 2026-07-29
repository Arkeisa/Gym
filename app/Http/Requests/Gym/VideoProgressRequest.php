<?php

namespace App\Http\Requests\Gym;

use Illuminate\Foundation\Http\FormRequest;

class VideoProgressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'position' => 'required|numeric|min:0',
            'duration' => 'required|numeric|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'position.required' => 'موقعیت ویدیو الزامی است',
            'position.numeric' => 'موقعیت ویدیو باید عددی باشد',
            'position.min' => 'موقعیت ویدیو نمی‌تواند منفی باشد',
            'duration.required' => 'مدت زمان ویدیو الزامی است',
            'duration.numeric' => 'مدت زمان ویدیو باید عددی باشد',
            'duration.min' => 'مدت زمان ویدیو باید حداقل ۱ ثانیه باشد',
        ];
    }
}
