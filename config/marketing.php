<?php

return [
    'locales' => ['ru' => 'RU', 'uz' => 'UZ', 'en' => 'EN'],
    // Copy remains Russian until the editorial and translation pass is complete.
    'content_locale' => 'ru',
    'translated_locales' => ['ru'],
    'indexable' => env('MARKETING_INDEXABLE', false),
    'contact_email' => env('MARKETING_CONTACT_EMAIL'),
    'contact_phone' => env('MARKETING_CONTACT_PHONE'),
    'legal' => [
        'name' => env('LEGAL_COMPANY_NAME'),
        'address' => env('LEGAL_COMPANY_ADDRESS'),
        'registration' => env('LEGAL_COMPANY_REGISTRATION'),
        'privacy_email' => env('LEGAL_PRIVACY_EMAIL'),
        'policy_version' => env('LEGAL_POLICY_VERSION', 'draft-2026-11'),
        'privacy_approved' => env('LEGAL_PRIVACY_APPROVED', false),
        'terms_approved' => env('LEGAL_TERMS_APPROVED', false),
    ],
    'leads' => [
        'recipient' => env('LEADS_NOTIFICATION_EMAIL'),
        'queue_connection' => env('LEADS_QUEUE_CONNECTION', 'database'),
    ],
    'analytics' => [
        'ga4_id' => env('GA4_ID'),
        'gtm_id' => env('GTM_ID'),
        'search_console' => env('GOOGLE_SITE_VERIFICATION'),
        'enabled' => env('ANALYTICS_ENABLED', false),
    ],
    'integrations' => [
        ['name' => 'Asterisk', 'type' => 'Телефония', 'status' => env('INTEGRATION_ASTERISK_STATUS', 'planned'), 'description' => 'Передача записей и сведений о звонках из телефонии для анализа.'],
        ['name' => 'Bitrix24', 'type' => 'CRM', 'status' => env('INTEGRATION_BITRIX24_STATUS', 'planned'), 'description' => 'Использование сведений из CRM при анализе звонка и возврат согласованных результатов в CRM.'],
        ['name' => 'REST API', 'type' => 'Программный импорт', 'status' => env('INTEGRATION_API_STATUS', 'in_development'), 'description' => 'Передача записей из вашей системы и проверка статуса обработки.'],
        ['name' => 'Аудиофайлы', 'type' => 'Ручная загрузка', 'status' => env('INTEGRATION_UPLOAD_STATUS', 'in_development'), 'description' => 'Загрузка согласованной выборки записей для пилота без прямого подключения к АТС.'],
    ],
];
