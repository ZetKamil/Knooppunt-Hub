<?php

declare(strict_types=1);

return [
    'BE' => [
        'label' => 'België (Vlaanderen)',
        'locale' => 'nl_BE',
        'currency' => 'EUR',
        'min_radius_km' => 15,
        'default_radius_km' => 20,
        'special_ad_category' => 'EMPLOYMENT',
        'forbidden_terms' => [
            'jong',
            'jonge',
            'dynamisch',
            'dynamische',
            'leeftijd',
            'schoolverlater',
            'man/vrouw',
            'm/v',
        ],
    ],
    'UK' => [
        'label' => 'United Kingdom',
        'locale' => 'en_GB',
        'currency' => 'GBP',
        'min_radius_km' => 25, // ~15 miles minimum for Meta Special Ad Category: Employment in UK
        'default_radius_km' => 30,
        'special_ad_category' => 'EMPLOYMENT',
        'forbidden_terms' => [
            'young',
            'energetic',
            'recent graduate',
            'digital native',
            'he/she',
            'salesman',
            'workman',
        ],
    ],
    'NL' => [
        'label' => 'Nederland',
        'locale' => 'nl_NL',
        'currency' => 'EUR',
        'min_radius_km' => 15,
        'default_radius_km' => 25,
        'special_ad_category' => 'EMPLOYMENT',
        'forbidden_terms' => [
            'jong',
            'jonge',
            'dynamisch',
            'dynamische',
            'leeftijd',
            'schoolverlater',
            'man/vrouw',
            'm/v',
        ],
    ],
];
