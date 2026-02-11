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
        'base_url' => env('DEXCHANGE_BASE_URL', 'https://api.dexchange.sn'),
        // Option: URL complète si l'endpoint varie selon l'environnement (prod/sandbox)
        // Exemple: https://api.dexchange.sn/api/v1/transaction/init
        'init_url' => env('DEXCHANGE_INIT_URL'),
        // Exemple: /api/v1/transaction/init
        'init_path' => env('DEXCHANGE_INIT_PATH', '/api/v1/transaction/init'),
        'token' => env('DEXCHANGE_TOKEN'),
        'webhook_secret' => env('DEXCHANGE_WEBHOOK_SECRET'),
    ],

];
