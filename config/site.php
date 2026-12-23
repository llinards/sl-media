<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Company Details
    |--------------------------------------------------------------------------
    */

    'name' => 'S&L Media SIA',
    'registration_number' => '40203531461',
    'address' => 'Enerģētikas iela 2-5, Mālpils, Siguldas novads, Latvija, LV-2152',
    'postal_address' => [
        'streetAddress' => 'Enerģētikas iela 2-5',
        'addressLocality' => 'Mālpils',
        'addressRegion' => 'Siguldas novads',
        'postalCode' => 'LV-2152',
        'addressCountry' => 'LV',
    ],
    'email' => 'linards@slmedia.lv',
    'phone' => '+371 28 324 128',

    /*
    |--------------------------------------------------------------------------
    | About Page
    |--------------------------------------------------------------------------
    |
    | The page and every link to it stay hidden until its text is ready.
    |
    */

    'about_published' => false,

    /*
    |--------------------------------------------------------------------------
    | Service Pages
    |--------------------------------------------------------------------------
    |
    | Every service has a page with its own address in routes/web.php and its
    | texts in lang/{lv,en}/services.php. The projects are shown as proof.
    |
    */

    'services' => [
        'shopify' => ['projects' => ['skin-profile', 'hike-your-mind']],
        'booking' => ['projects' => ['vingrosanas-studija', 'siguldas-skati']],
    ],

    /*
    |--------------------------------------------------------------------------
    | Starting Prices
    |--------------------------------------------------------------------------
    |
    | In whole euros. They are shown on the price page and the service pages.
    |
    */

    'prices' => [
        'website' => 1000,
        'shopify' => 2000,
        'booking' => 3500,
    ],

];
