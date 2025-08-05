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

     /*
    |--------------------------------------------------------------------------
    | Kkiapay Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration pour l'intégration du service de paiement Kkiapay.
    | Vous devez obtenir vos clés API depuis votre tableau de bord Kkiapay.
    |
    */
    "kkiapay" => [
        "public_key" => env("KKIAPAY_PUBLIC_KEY"),
        "private_key" => env("KKIAPAY_PRIVATE_KEY"),
        "secret" => env("KKIAPAY_SECRET"),
        "sandbox" => env("KKIAPAY_SANDBOX", true),
        "webhook_secret" => env("KKIAPAY_WEBHOOK_SECRET"),
        
        // Montants de paiement
        "inscription_amount" => env("KKIAPAY_INSCRIPTION_AMOUNT", 50000), // en FCFA
        "currency" => env("KKIAPAY_CURRENCY", "XOF"),
        
        // URLs de callback
        "callback_url" => env("APP_URL") . "/payment/callback",
        "webhook_url" => env("APP_URL") . "/payment/webhook",
        "success_url" => env("APP_URL") . "/dashboard",
        "cancel_url" => env("APP_URL") . "/dashboard",
        
        // Configuration du widget
        "theme_color" => env("KKIAPAY_THEME_COLOR", "#2563eb"),
        "position" => env("KKIAPAY_POSITION", "center"),
        
        // Délais et limites
        "payment_timeout" => env("KKIAPAY_PAYMENT_TIMEOUT", 300), // 5 minutes
        "refund_deadline_days" => env("KKIAPAY_REFUND_DEADLINE_DAYS", 30),
        
        // Options de notification
        "send_email_notifications" => env("KKIAPAY_EMAIL_NOTIFICATIONS", true),
        "send_sms_notifications" => env("KKIAPAY_SMS_NOTIFICATIONS", false),
    ],

    // ... autres services ...
];
