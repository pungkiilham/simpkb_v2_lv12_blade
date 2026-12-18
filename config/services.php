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
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'dishub' => [
        'mode' => env('DISHUB_API_MODE', 'mock'), // 'mock' or 'live'
        'environment' => env('DISHUB_API_ENV', 'dev'), // 'dev' or 'production'
        'url' => env('DISHUB_API_URL', 'https://api-gateway.hubdat.dephub.go.id'),
        'url_dev' => env('DISHUB_API_URL_DEV', 'https://api-gateway.hubdat.dephub.go.id/dev'),
        'email' => env('DISHUB_API_EMAIL'),
        'password' => env('DISHUB_API_PASSWORD'),
        'timeout' => env('DISHUB_API_TIMEOUT', 30),
    ],

    // P0 fix 15-12-2026: Kemenhub middle API (rekom) — was hardcoded in RekomController
    'kemenhub' => [
        'url' => env('KEMENHUB_MIDDLE_URL', 'https://ujiberkala-middle.kemenhub.go.id/api/v1/global'),
        'token' => env('KEMENHUB_API_TOKEN'),
        'timeout' => env('KEMENHUB_API_TIMEOUT', 30),
    ],

];
