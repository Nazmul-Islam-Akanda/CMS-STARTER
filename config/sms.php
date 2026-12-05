<?php

return [
    'default' => env('SMS_DEFAULT', 'revesms'),

    'revesms' => [
        'url' => env('REVESMS_URL', 'https://smpp.revesms.com:7790/sendtext'),
        'api_key' => env('REVESMS_API_KEY'),
        'secret_key' => env('REVESMS_SECRET_KEY'),
        'sender_id' => env('REVESMS_SENDER_ID'),
    ],
];
