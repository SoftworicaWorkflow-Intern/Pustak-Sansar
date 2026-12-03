<?php

return [
    'name_ne' => 'पुस्तक संसार',
    'name_en' => 'Pustak Sansar',
    'tagline' => 'Nepali Books • Better Tomorrows',
    'tagline_ne' => 'नेपाली पुस्तक • उज्यालो भोलि',

    'default_locale' => 'ne',
    'supported_locales' => ['ne', 'en'],

    'free_shipping_threshold' => (float) env('FREE_SHIPPING_THRESHOLD', 1500),

    'payments' => [
        'sandbox_simulate' => env('PAYMENT_SANDBOX_SIMULATE', true),
        'esewa' => [
            'merchant_code' => env('ESEWA_MERCHANT_CODE', 'EPAYTEST'),
            'secret_key' => env('ESEWA_SECRET_KEY', '8gBm/:&EnhH.1/q'),
            'base_url' => env('ESEWA_BASE_URL', 'https://rc-epay.esewa.com.np'),
            'status_url' => env('ESEWA_STATUS_URL', 'https://rc.esewa.com.np/api/epay/transaction/status/'),
        ],
        'khalti' => [
            'secret_key' => env('KHALTI_SECRET_KEY', 'live_secret_key_68791341fdd94846a146f0457ff7b455'),
            'public_key' => env('KHALTI_PUBLIC_KEY', 'live_public_key_547542c9b11f48b29b4f903c4e2a0000'),
            'base_url' => env('KHALTI_BASE_URL', 'https://a.khalti.com/api/v2'),
        ],
        'bank' => [
            'bank_name' => env('BANK_NAME', 'Nepal Investment Mega Bank Ltd.'),
            'account_name' => env('BANK_ACCOUNT_NAME', 'Pustak Sansar Publication Pvt. Ltd.'),
            'account_number' => env('BANK_ACCOUNT_NUMBER', '01201020304050'),
            'branch' => env('BANK_BRANCH', 'Bagbazar, Kathmandu'),
            'fonepay_id' => env('FONEPAY_MERCHANT_ID', 'PUSTAK-SANSAR-QR'),
        ],
    ],
];
