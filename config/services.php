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

    'resend' => [
        'key' => env('RESEND_KEY'),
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

    'mikrotik' => [
        'host' => env('MIKROTIK_HOST', '192.168.88.1'),
        'port' => env('MIKROTIK_PORT', 443),
        'protocol' => env('MIKROTIK_PROTOCOL', 'https'),
        'username' => env('MIKROTIK_USERNAME', 'admin'),
        'password' => env('MIKROTIK_PASSWORD', ''),
        'verify_ssl' => (bool) env('MIKROTIK_VERIFY_SSL', false),
        // hotspot ip-binding type: 'bypassed' pour accès direct, 'regular' pour login, 'blocked' pour blocage
        'hotspot_binding_type' => env('MIKROTIK_HOTSPOT_BINDING_TYPE', 'bypassed'),
    ],

    'mobile_money' => [
        'orange' => [
            'api_key' => env('ORANGE_MONEY_API_KEY'),
            'merchant_id' => env('ORANGE_MONEY_MERCHANT_ID'),
        ],
        'mtn' => [
            'base_url' => env('MTN_MOMO_BASE_URL', 'https://proxy.momoapi.mtn.com'),
            'target_environment' => env('MTN_MOMO_ENV', 'sandbox'),
            'collection_primary_key' => env('MTN_MOMO_COLLECTION_PRIMARY_KEY'),
            'collection_secondary_key' => env('MTN_MOMO_COLLECTION_SECONDARY_KEY'),
            'api_user' => env('MTN_MOMO_API_USER'),
            'api_key' => env('MTN_MOMO_API_KEY'),
        ],
        'airtel_cg' => [
            'api_url' => env('AIRTEL_CG_API_URL', 'https://api.airtel.com/cg/mobile-money'),
            'api_key' => env('AIRTEL_CG_API_KEY'),
            'merchant_msisdn' => env('AIRTEL_CG_MERCHANT_MSISDN'),
            'callback_secret' => env('AIRTEL_CG_CALLBACK_SECRET'),
        ],
    ],

];
