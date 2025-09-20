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

    'mytextng' => [
        'key' => env('TEXT_NG_API_KEY'),
        'sender' => env('TEXT_NG_SENDER_NAME', 'Shanono'),
        'route' => env('TEXTNG_ROUTE', '3'),
        'bypass_code' => env('TEXTNG_BYPASS_CODE'),
        'base_url'    => env('TEXTNG_BASE_URL', 'https://api.textng.xyz'),
    ],

    'textng' => [
        'api_key'     => env('TEXT_NG_API_KEY', '2d27732e81bf160f6d0ff245e02ba177111'),
        'bypass_code' => env('TEXT_NG_BYPASS_CODE'),
        'base_url'    => env('TEXT_NG_BASE_URL', 'https://api.textng.xyz'),
        'sender'      => env('TEXT_NG_SENDER_NAME', 'Shanono'),
    ],

    'smile_identity' => [
        'partner_id' => env('SMILE_PARTNER_ID'),
        'api_key' => env('SMILE_API_KEY'),
        'sid_server' => env('SMILE_ENV', '1') === '1' ? 'sandbox' : 'production',
        'callback' => env('SMILE_ID_CALLBACK', 'https://api.smileidentity.com/callback'),
    ],

    'twilio' => [
        'sid' => env('TWILIO_SID'),
        'token' => env('TWILIO_AUTH_TOKEN'),
        'whatsapp_from' => env('TWILIO_WHATSAPP_FROM'),
    ],

    'shanono' => [
        'public' => env('SHANONO_PUBLIC_KEY'),
        'secret'     => env('SHANONO_SECRET_KEY'),
        'encryption' => env('SHANONO_ENCRYPTION'),
        'base_url' => env('SHANONO_BASE_URL', 'https://shanono-bank.vercel.app/'),
    ],

    // 'openrouteservice' => [
    //     'key' => env('ORS_API_KEY'),
    // ],

    'google_maps' => [
        'key' => env('GOOGLE_MAPS_KEY'),
    ],

    'logistics' => [
        'bank_client_id' => env('LOOPFREIGHT_BANK_CLIENT_ID'),
        'bank_customer_id'  => env('LOOPFREIGHT_BANK_CUSTOMER_ID'),
        'logistics_admins' => explode(',', env('LOOPFREIGHT_ADMIN_EMAILS', '')),
    ],

    'paystack' => [
        'secret' => env('PAYSTACK_SECRET'),
    ],



];
