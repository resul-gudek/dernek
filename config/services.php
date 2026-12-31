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

    // Davetiye kayıtlarının yazıldığı Google Form: id, .../forms/d/e/{id}/viewform adresindeki değerdir;
    // alanlar formdaki soruların "entry.123456" biçimindeki adlarıdır.
    'mekkeninfethi_form' => [
        'id' => env('MEKKENINFETHI_FORM_ID'),
        'name_field' => env('MEKKENINFETHI_FORM_NAME_FIELD'),
        'phone_field' => env('MEKKENINFETHI_FORM_PHONE_FIELD'),
        'age_field' => env('MEKKENINFETHI_FORM_AGE_FIELD'),
        'number_field' => env('MEKKENINFETHI_FORM_NUMBER_FIELD'),
        'national_field' => env('MEKKENINFETHI_FORM_NATIONAL_FIELD'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
