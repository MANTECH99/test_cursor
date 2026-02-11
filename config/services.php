<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'dexchange' => [
        // Compat: certains projets utilisent API_URL/API_KEY (recommandé)
        'api_url' => env('DEXCHANGE_API_URL'),
        'api_key' => env('DEXCHANGE_API_KEY'),

        // Alternative: construction via base_url + init_path (si tu préfères)
        'base_url' => env('DEXCHANGE_BASE_URL', 'https://api-m.dexchange.sn'),
        'init_url' => env('DEXCHANGE_INIT_URL'),
        'init_path' => env('DEXCHANGE_INIT_PATH', '/api/v1/transaction/init'),

        // Compat: certains projets nomment ça TOKEN (Bearer)
        'token' => env('DEXCHANGE_TOKEN'),

        // Service codes par provider
        'service_codes' => [
            'wave' => env('DEXCHANGE_SERVICE_CODE_WAVE', 'WAVE_SN_CASHOUT'),
            'orange_money' => env('DEXCHANGE_SERVICE_CODE_ORANGE', 'OM_SN_CASHOUT'),
        ],

        'timeout' => (int) env('DEXCHANGE_TIMEOUT', 60),
        'webhook_secret' => env('DEXCHANGE_WEBHOOK_SECRET'),
    ],

];
