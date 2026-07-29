<?php

if (!function_exists('persianNumber')) {
    function persianNumber(int $number): string
    {
        $persianDigits = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        return str_replace(range(0, 9), $persianDigits, (string) $number);
    }
}
