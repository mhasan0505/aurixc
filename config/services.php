<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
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

    'shurjopay' => [
        'environment' => env('SHURJOPAY_ENVIRONMENT', 'sandbox'),
        'server_url' => env('SHURJOPAY_SERVER_URL', 'https://sandbox.shurjopayment.com/api'),
        'username' => env('SHURJOPAY_USERNAME', 'sp_sandbox'),
        'password' => env('SHURJOPAY_PASSWORD', 'pyyk97hu&6u6'),
        'prefix' => env('SHURJOPAY_PREFIX', 'SP'),
    ],

];
