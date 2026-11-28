<?php

return [
    'timezone' => 'Africa/Kampala',
    'cron_worker' => env('SCHOOL_CRON_WORKER', false),
    'recipients' => [
        'admission' => env('SCHOOL_ADMISSIONS_MAIL'),
        'recruitment' => env('SCHOOL_RECRUITMENT_MAIL'),
        'enquiry' => env('SCHOOL_ENQUIRIES_MAIL'),
    ],
];
