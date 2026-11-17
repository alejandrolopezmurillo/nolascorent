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

    'kapso' => [
        'api_key' => env('KAPSO_API_KEY'),
        'phone_number_id' => env('KAPSO_PHONE_NUMBER_ID'),
        'assistant_number' => env('KAPSO_ASSISTANT_NUMBER', '12036602538'),
        'base_url' => env('KAPSO_BASE_URL', 'https://api.kapso.ai/meta/whatsapp/v24.0'),
        'webhook_secret' => env('KAPSO_WEBHOOK_SECRET'),
        'default_country_code' => env('KAPSO_DEFAULT_COUNTRY_CODE', '1'),
        'template_language' => env('KAPSO_TEMPLATE_LANGUAGE', 'es'),
        'template_languages' => [
            'es' => env('KAPSO_TEMPLATE_LANGUAGE_ES', 'es'),
            'en' => env('KAPSO_TEMPLATE_LANGUAGE_EN', 'en_US'),
        ],
        /*
         * Automatic receipts only go out for charges due on or after this date, so loading
         * past months does not send old invoices. Manual "Send receipt" always works.
         */
        'receipts_automatic_from' => env('RECEIPTS_AUTOMATIC_FROM', '2026-12-01'),

        /*
         * When true, the owner's company name is sent as the last variable of every template
         * (rent_due {{5}}, past_due {{6}}, payment_received {{5}}). Turn on once the templates include it.
         */
        'template_company' => (bool) env('KAPSO_TEMPLATE_COMPANY', false),

        /*
         * Templates whose header is a document (the receipt PDF). Only the Spanish one by default,
         * so the tenant receives the PDF once even though both languages are sent.
         */
        'template_documents' => [
            'payment_received' => [
                'es' => (bool) env('KAPSO_TEMPLATE_PAYMENT_RECEIVED_ES_PDF', true),
                'en' => (bool) env('KAPSO_TEMPLATE_PAYMENT_RECEIVED_EN_PDF', false),
            ],
        ],
        'templates' => [
            'rent_due' => [
                'es' => env('KAPSO_TEMPLATE_RENT_DUE_ES', 'renta_vence_es'),
                'en' => env('KAPSO_TEMPLATE_RENT_DUE_EN', 'renta_vence_en'),
            ],
            'past_due' => [
                'es' => env('KAPSO_TEMPLATE_PAST_DUE_ES', 'renta_vencida_es'),
                'en' => env('KAPSO_TEMPLATE_PAST_DUE_EN', 'renta_vencida_en'),
            ],
            'payment_received' => [
                'es' => env('KAPSO_TEMPLATE_PAYMENT_RECEIVED_ES', 'pago_recibido_es'),
                'en' => env('KAPSO_TEMPLATE_PAYMENT_RECEIVED_EN', 'pago_recibido_en'),
            ],
        ],
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
