<?php

return [
    /*
      |--------------------------------------------------------------------------
      | Third Party Services
      |--------------------------------------------------------------------------
      |
      | This file is for storing the credentials for third party services such
      | as Stripe, Mailgun, SparkPost and others. This file provides a sane
      | default location for this type of information, allowing packages
      | to have a conventional place to find your various credentials.
      |
     */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],
    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],
    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],
    'sparkpost' => [
        'secret' => env('SPARKPOST_SECRET'),
    ],
    'stripe' => [
        'model' => App\User::class,
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
        'webhook' => [
            'secret' => env('STRIPE_WEBHOOK_SECRET'),
            'tolerance' => env('STRIPE_WEBHOOK_TOLERANCE', 300),
        ],
    ],
    'facebook' => [
        'client_id' => env('FACEBOOK_CLIENT_ID'),
        'client_secret' => env('FACEBOOK_CLIENT_SECRET'),
        'redirect' => SITE_URL . env('FACEBOOK_CALLBACK_URL'),
    ],
    'google' => [
        'client_id' => env('GL_ID'),
        'client_secret' => env('GL_SECRET'),
        'redirect' => SITE_URL . env('GL_CALLBACK_URL'),
    ],
    'apple' => [
        'client_id' => env("APPLE_CLIENT_ID"),
        'client_secret' => env("APPLE_CLIENT_SECRET"),
        'redirect' => SITE_URL . env("APPLE_REDIRECT_URI"),
        'key_id' => env("APPLE_KEY_ID"),
        'team_id' => env("APPLE_TEAM_ID"),
        'auth_key' => env("APPLE_AUTH_KEY"),
        'client_secret_updated_at' => env("APPLE_CLIENT_SECRET_UPDATED_AT"),
        'refresh_token_interval_days' => env("APPLE_REFRESH_TOKEN_INTERVAL_DAYS"),
    ],
];
