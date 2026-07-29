<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted' => ':attribute باید پذیرفته شود.',
    'active_url' => ':attribute یک URL معتبر نیست.',
    'after' => ':attribute باید بعد از تاریخ :date باشد.',
    'after_or_equal' => ':attribute باید بعد از یا برابر با تاریخ :date باشد.',
    'alpha' => ':attribute فقط باید شامل حروف باشد.',
    'alpha_dash' => ':attribute فقط باید شامل حروف، اعداد، خط تیره و زیرخط باشد.',
    'alpha_num' => ':attribute فقط باید شامل حروف و اعداد باشد.',
    'array' => ':attribute باید یک آرایه باشد.',
    'before' => ':attribute باید قبل از تاریخ :date باشد.',
    'before_or_equal' => ':attribute باید قبل از یا برابر با تاریخ :date باشد.',
    'between' => [
        'array' => ':attribute باید بین :min و :max آیتم باشد.',
        'file' => ':attribute باید بین :min و :max کیلوبایت باشد.',
        'numeric' => ':attribute باید بین :min و :max باشد.',
        'string' => ':attribute باید بین :min و :max کاراکتر باشد.',
    ],
    'boolean' => ':attribute باید true یا false باشد.',
    'confirmed' => ':attribute با تأیید آن مطابقت ندارد.',
    'contains' => ':attribute شامل مقادیر مورد نیاز نیست.',
    'date' => ':attribute یک تاریخ معتبر نیست.',
    'date_format' => ':attribute با فرمت :format مطابقت ندارد.',
    'different' => ':attribute و :other باید متفاوت باشند.',
    'digits' => ':attribute باید :digits رقم باشد.',
    'digits_between' => ':attribute باید بین :min و :max رقم باشد.',
    'distinct' => ':attribute شامل مقادیر تکراری است.',
    'email' => ':attribute باید یک آدرس ایمیل معتبر باشد.',
    'ends_with' => ':attribute باید با یکی از مقادیر :values پایان یابد.',
    'exists' => ':attribute انتخاب شده نامعتبر است.',
    'file' => ':attribute باید یک فایل باشد.',
    'filled' => ':attribute الزامی است.',
    'image' => ':attribute باید یک تصویر باشد.',
    'in' => ':attribute انتخاب شده نامعتبر است.',
    'in_array' => ':attribute در :other موجود نیست.',
    'integer' => ':attribute باید یک عدد صحیح باشد.',
    'ip' => ':attribute باید یک آدرس IP معتبر باشد.',
    'json' => ':attribute باید یک رشته JSON معتبر باشد.',
    'max' => [
        'array' => ':attribute نباید بیشتر از :max آیتم داشته باشد.',
        'file' => ':attribute نباید بیشتر از :max کیلوبایت باشد.',
        'numeric' => ':attribute نباید بیشتر از :max باشد.',
        'string' => ':attribute نباید بیشتر از :max کاراکتر باشد.',
    ],
    'mimes' => ':attribute باید فرمت فایل :values باشد.',
    'mimetypes' => ':attribute باید فرمت فایل :values باشد.',
    'min' => [
        'array' => ':attribute حداقل باید :min آیتم داشته باشد.',
        'file' => ':attribute حداقل باید :min کیلوبایت باشد.',
        'numeric' => ':attribute حداقل باید :min باشد.',
        'string' => ':attribute حداقل باید :min کاراکتر باشد.',
    ],
    'not_in' => ':attribute انتخاب شده نامعتبر است.',
    'nullable' => ':attribute می‌تواند خالی باشد.',
    'numeric' => ':attribute باید یک عدد باشد.',
    'present' => ':attribute باید وجود داشته باشد.',
    'regex' => 'فرمت :attribute نامعتبر است.',
    'required' => ':attribute الزامی است.',
    'required_if' => ':attribute هنگامی که :other برابر با :value است الزامی است.',
    'required_unless' => ':attribute هنگامی که :other شامل :values نیست الزامی است.',
    'required_with' => ':attribute هنگامی که :values وجود دارد الزامی است.',
    'required_with_all' => ':attribute هنگامی که :values وجود دارد الزامی است.',
    'required_without' => ':attribute هنگامی که :values وجود ندارد الزامی است.',
    'required_without_all' => ':attribute هنگامی که هیچ‌کدام از :values وجود ندارد الزامی است.',
    'same' => ':attribute و :other باید مطابقت داشته باشند.',
    'size' => [
        'array' => ':attribute باید :size آیتم داشته باشد.',
        'file' => ':attribute باید :size کیلوبایت باشد.',
        'numeric' => ':attribute باید :size باشد.',
        'string' => ':attribute باید :size کاراکتر باشد.',
    ],
    'starts_with' => ':attribute باید با یکی از مقادیر :values شروع شود.',
    'string' => ':attribute باید یک رشته باشد.',
    'timezone' => ':attribute باید یک منطقه زمانی معتبر باشد.',
    'unique' => ':attribute قبلاً استفاده شده است.',
    'url' => 'فرمت :attribute نامعتبر است.',
    'uuid' => ':attribute باید یک UUID معتبر باشد.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps our messages to become cleaner.
    |
    */

    'attributes' => [],

];
