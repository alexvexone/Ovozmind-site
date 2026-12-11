<?php

return [
    'locales' => ['ru' => 'RU', 'uz' => 'UZ', 'en' => 'EN'],
    'translated_locales' => ['ru', 'uz', 'en'],
    'og_locales' => ['ru' => 'ru_RU', 'uz' => 'uz_UZ', 'en' => 'en_US'],
    'indexable' => env('MARKETING_INDEXABLE', true),
    'contact_email' => env('MARKETING_CONTACT_EMAIL', 'hello@ovozmind.ai'),
    'contact_telegram' => env('MARKETING_CONTACT_TELEGRAM', 'ovozmindsupport'),
    'contact_phone' => env('MARKETING_CONTACT_PHONE', '+998 99 123 45 67'),
    'social_links' => [
        'LinkedIn' => env('MARKETING_LINKEDIN_URL', 'https://www.linkedin.com/'),
        'Instagram' => env('MARKETING_INSTAGRAM_URL', 'https://www.instagram.com/'),
        'Telegram' => env('MARKETING_TELEGRAM_URL', 'https://telegram.org/'),
    ],
    'crm_form_url' => env('CRM_FORM_URL'),
    'og_font_path' => env('OG_FONT_PATH', resource_path('fonts/dejavu/DejaVuSans.ttf')),
    'pages' => [
        'landing' => [
            'title' => 'Контроль качества звонков контакт-центра — Ovozmind AI',
            'description' => 'Оценка звонков по стандартам вашей компании, аналитика причин обращений и отчеты по операторам. Распознавание русской и узбекской речи.',
            'og_title' => 'Контроль качества звонков',
        ],
        'privacy' => [
            'title' => 'Политика конфиденциальности — Ovozmind AI',
            'description' => 'Как обрабатываются данные из формы заявки Ovozmind AI.',
            'og_title' => 'Политика конфиденциальности',
        ],
        'terms' => [
            'title' => 'Условия использования — Ovozmind AI',
            'description' => 'Условия использования информационного сайта Ovozmind AI.',
            'og_title' => 'Условия использования',
        ],
    ],
    'legal' => [
        'name' => env('LEGAL_COMPANY_NAME'),
        'address' => env('LEGAL_COMPANY_ADDRESS'),
        'registration' => env('LEGAL_COMPANY_REGISTRATION'),
        'privacy_email' => env('LEGAL_PRIVACY_EMAIL'),
        'policy_version' => env('LEGAL_POLICY_VERSION', 'draft-2026-11'),
        'privacy_approved' => env('LEGAL_PRIVACY_APPROVED', false),
        'terms_approved' => env('LEGAL_TERMS_APPROVED', false),
    ],
    'analytics' => [
        'ga4_id' => env('GA4_ID'),
        'gtm_id' => env('GTM_ID'),
        'search_console' => env('GOOGLE_SITE_VERIFICATION'),
        'enabled' => env('ANALYTICS_ENABLED', false),
    ],
    'integrations' => [
        ['name' => 'Asterisk', 'type' => 'Телефония', 'description' => 'Передача записей и сведений о звонках из телефонии для анализа.'],
        ['name' => 'Bitrix24', 'type' => 'CRM', 'description' => 'Использование сведений из CRM при анализе звонка и возврат согласованных результатов в CRM.'],
        ['name' => 'REST API', 'type' => 'Программный импорт', 'description' => 'Передача записей из вашей системы и проверка статуса обработки.'],
        ['name' => 'Аудиофайлы', 'type' => 'Ручная загрузка', 'description' => 'Загрузка согласованной выборки записей для пилота без прямого подключения к АТС.'],
    ],
];
