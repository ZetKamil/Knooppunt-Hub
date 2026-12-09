<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Knooppunt Hub Legal & Contact Identity
    |--------------------------------------------------------------------------
    |
    | Used on the public agency landing page, legal footer, and GDPR pages.
    | Update these values in .env before submitting to Meta Business
    | Verification and App Review.
    |
    */

    'brand_name' => env('KNOOPPUNT_BRAND_NAME', 'Knooppunt Hub'),
    'legal_name' => env('KNOOPPUNT_LEGAL_NAME', 'Knooppunt Hub'),
    'legal_form' => env('KNOOPPUNT_LEGAL_FORM', 'Eenmanszaak / BV (in oprichting)'),
    'street_address' => env('KNOOPPUNT_STREET_ADDRESS', 'Roeselare, West-Vlaanderen (adres volgt voor Meta-verificatie)'),
    'kbo_number' => env('KNOOPPUNT_KBO_NUMBER', 'KBO-nummer in aanvraag'),
    'vat_number' => env('KNOOPPUNT_VAT_NUMBER', 'BTW-nummer in aanvraag'),
    'rpr_city' => env('KNOOPPUNT_RPR_CITY', 'Gent, afdeling Kortrijk'),
    'city' => env('KNOOPPUNT_CITY', 'Roeselare, West-Vlaanderen'),
    'founder_name' => env('KNOOPPUNT_FOUNDER_NAME', 'Kamil Ziemkiewicz'),
    'contact_email' => env('KNOOPPUNT_CONTACT_EMAIL', 'info@knooppunthub.be'),
    'privacy_email' => env('KNOOPPUNT_PRIVACY_EMAIL', 'privacy@knooppunthub.be'),
    'contact_phone' => env('KNOOPPUNT_CONTACT_PHONE', '+32 470 00 00 00'),
];
