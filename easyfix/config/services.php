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

    'telegram' => [
        'bot_token' => env('TELEGRAM_BOT_TOKEN'),
        'chat_id' => env('TELEGRAM_CHAT_ID'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'brevo' => [
        // Brevo API key (starts with xkeysib-). When set, login codes are sent through Brevo's web API.
        'api_key' => env('BREVO_API_KEY'),
        // With the key set, all of the site's emails go through Brevo. Set MAIL_VIA_BREVO=false to keep the old mailer for everything except login codes.
        'use_for_all_mail' => (bool) env('MAIL_VIA_BREVO', true),
    ],

    'otp_email' => [
        // Mailer for login codes. Empty = Brevo when BREVO_SMTP_KEY is set, otherwise the default mailer.
        'mailer' => env('OTP_EMAIL_MAILER'),
        // Must be a sender that is verified in Brevo.
        'from_address' => env('OTP_EMAIL_FROM_ADDRESS', 'hi@easyfix.mv'),
        'from_name' => env('OTP_EMAIL_FROM_NAME', 'EasyFix'),
        // Brevo's free plan allows 300 emails a day; stay under it.
        'daily_cap' => (int) env('OTP_EMAIL_DAILY_CAP', 250),
    ],

    'adsense' => [
        'enabled' => (bool) env('ADSENSE_ENABLED', false),
    ],

    'dhiraagu_sms' => [
        'base_url' => env('DHIRAAGU_SMS_BASE_URL', 'https://messaging.dhiraagu.com.mv/v1/api'),
        'authorization_key' => env('DHIRAAGU_SMS_AUTH_KEY'),
        'source' => env('DHIRAAGU_SMS_SOURCE', 'EasyFix'),
        'dry_run' => (bool) env('DHIRAAGU_SMS_DRY_RUN', false),
        'otp_daily_cap' => (int) env('DHIRAAGU_SMS_OTP_DAILY_CAP', 500),
        'chunk_size' => (int) env('DHIRAAGU_SMS_CHUNK_SIZE', 200),
        'timeout' => (int) env('DHIRAAGU_SMS_TIMEOUT', 20),
    ],

];
