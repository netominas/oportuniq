<?php

return [
    'name' => 'OportunIQ',
    'tagline' => 'Vagas home office verificadas',
    'email' => env('PORTAL_EMAIL', 'contato@oportuniq.com'),

    'adsense' => [
        // Ex.: ca-pub-1234567890123456 (deixe vazio até a aprovação)
        'client' => env('ADSENSE_CLIENT'),
        'slots' => [
            'top' => env('ADSENSE_SLOT_TOP'),
            'in_article' => env('ADSENSE_SLOT_IN_ARTICLE'),
            'sidebar' => env('ADSENSE_SLOT_SIDEBAR'),
            'bottom' => env('ADSENSE_SLOT_BOTTOM'),
        ],
    ],

    // Redação automática (Claude API)
    'anthropic_key' => env('ANTHROPIC_API_KEY'),
    'auto_write' => (bool) env('AUTO_WRITE', false),
    'articles_per_hour' => (int) env('ARTICLES_PER_HOUR', 1),

    'gtm_id' => env('GTM_ID'),
    'ga4_id' => env('GA4_ID'),
    'google_site_verification' => env('GOOGLE_SITE_VERIFICATION'),
];
