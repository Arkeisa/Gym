<?php

if (!function_exists('persianNumber')) {
    function persianNumber(int|string $number): string
    {
        $persianDigits = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        return str_replace(range(0, 9), $persianDigits, (string) $number);
    }
}

if (!function_exists('normalizePrice')) {
    function normalizePrice(string|null $value): string|null
    {
        if ($value === null || $value === '') {
            return null;
        }

        $persian = ['۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9'];
        $arabic  = ['٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9'];

        $value = strtr($value, $persian);
        $value = strtr($value, $arabic);
        $value = str_replace([',', '٬', ' ', "\t", "\n", "\r"], '', $value);

        return $value;
    }
}

if (!function_exists('formatToman')) {
    function formatToman(int|float|string|null $amount, bool $persian = true): string
    {
        if ($amount === null || $amount === '') {
            $amount = 0;
        }

        $amount = (int) ((float) $amount);

        $formatted = number_format($amount);

        if ($persian) {
            $persianDigits = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
            $formatted = str_replace(range(0, 9), $persianDigits, $formatted);
            $formatted = str_replace(',', '٬', $formatted);
        }

        return $formatted . ' تومان';
    }
}

if (!function_exists('formatTomanPlain')) {
    function formatTomanPlain(int|float|string|null $amount, bool $persian = true): string
    {
        if ($amount === null || $amount === '') {
            $amount = 0;
        }

        $amount = (int) ((float) $amount);
        $formatted = number_format($amount);

        if ($persian) {
            $persianDigits = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
            $formatted = str_replace(range(0, 9), $persianDigits, $formatted);
            $formatted = str_replace(',', '٬', $formatted);
        }

        return $formatted;
    }
}
