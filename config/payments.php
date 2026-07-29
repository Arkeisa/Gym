<?php

return [
    'driver' => env('PAYMENT_GATEWAY_DRIVER', 'fake'),

    'test_mode' => env('PAYMENT_TEST_MODE', false),

    'currency' => env('PAYMENT_CURRENCY', 'IRR'),

    'success_url' => env('PAYMENT_SUCCESS_URL', '/'),
];
