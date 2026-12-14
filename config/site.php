<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Brand Identity (TEMPORARY - easy to change)
    |--------------------------------------------------------------------------
    | Name/tagline are intentionally centralized. Do not hardcode across views.
    | Change via .env (APP_NAME / APP_TAGLINE) or this config.
    */
    'name' => env('APP_NAME', 'LANTANG.COM'),
    'tagline' => env('APP_TAGLINE', 'Jernih Bersuara'),
    'description' => env('APP_DESCRIPTION', 'Portal berita digital Lantang.com - Jernih Bersuara.'),

    /*
    | Public contact / social placeholders (non-secret). Replace when final.
    */
    'contact_email' => env('SITE_CONTACT_EMAIL', 'redaksi@lantang.com'),
    'contact_address' => env('SITE_CONTACT_ADDRESS', 'Indonesia'),
];
