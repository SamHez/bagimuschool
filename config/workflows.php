<?php

return [
    'timezone' => 'Africa/Kampala',
    'cron_worker' => env('SCHOOL_CRON_WORKER', false),
    'turnstile' => [
        'enabled' => env('TURNSTILE_ENABLED', false),
        'site_key' => env('TURNSTILE_SITE_KEY'),
        'secret_key' => env('TURNSTILE_SECRET_KEY'),
        'hostname' => env('TURNSTILE_HOSTNAME'),
    ],
    'recipients' => [
        'admission' => env('SCHOOL_ADMISSIONS_MAIL'),
        'recruitment' => env('SCHOOL_RECRUITMENT_MAIL'),
        'enquiry' => env('SCHOOL_ENQUIRIES_MAIL'),
    ],
];
