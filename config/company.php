<?php

/*
| Logo and favicon live in one place so the files can be swapped later
| without hunting through templates.
|
|   logo          public/front-theme/assets/img/logo.png
|   logo_on_dark  public/front-theme/assets/img/logo.png
|   favicon       public/front-theme/assets/img/favicon.png
|
| The public phone number is COMPANY_PHONE in .env. Change it there only.
*/

$phoneRaw = trim((string) env('COMPANY_PHONE', '07459932036'));
$phoneDigits = preg_replace('/\D+/', '', $phoneRaw) ?? '';
$phoneDisplay = preg_match('/^0\d{10}$/', $phoneDigits)
    ? substr($phoneDigits, 0, 5).' '.substr($phoneDigits, 5)
    : $phoneRaw;
$phoneLink = str_starts_with($phoneDigits, '0')
    ? '44'.substr($phoneDigits, 1)
    : $phoneDigits;

return [
    'name' => 'Fix My Wheelz',
    'short_name' => 'Fix My Wheelz',
    'tagline' => 'Mobile tyre fitting that comes to the vehicle',
    'description' => 'Fix My Wheelz is a mobile tyre fitting service. We come to the vehicle for replacements, puncture repairs and roadside tyre help, day or night.',
    'url' => rtrim((string) env('COMPANY_URL', env('APP_URL', 'http://localhost')), '/'),
    'email' => env('COMPANY_EMAIL', 'Khairulbashar3245@gmail.com'),
    'quote_email' => env('QUOTE_TO_EMAIL', env('COMPANY_EMAIL', 'Khairulbashar3245@gmail.com')),
    'phone' => $phoneDisplay,
    'phone_link' => $phoneLink,
    'whatsapp' => env('COMPANY_WHATSAPP', env('COMPANY_PHONE', '07459932036')),
    'address' => 'United Kingdom: mobile service, we come to you',
    'availability' => 'Open 24 hours · 7 days a week',
    'founded' => null,
    'google_business' => env('COMPANY_GOOGLE_URL'),
    'logo' => 'front-theme/assets/img/logo.png',
    'logo_on_dark' => 'front-theme/assets/img/logo.png',
    'favicon' => 'front-theme/assets/img/favicon.png',
    'social' => array_filter([
        'facebook' => env('COMPANY_FACEBOOK'),
        'instagram' => env('COMPANY_INSTAGRAM'),
        'google' => env('COMPANY_GOOGLE_URL'),
    ]),
    'stats' => [
        ['value' => '24/7', 'suffix' => '', 'label' => 'Callout desk', 'static' => true],
        ['value' => '30-60', 'suffix' => 'm', 'label' => 'Typical arrival', 'static' => true],
        ['value' => 'All', 'suffix' => '', 'label' => 'Cars, vans & EVs', 'static' => true],
    ],
    'why_us' => [
        'The phone is answered at any hour, including nights and bank holidays',
        'Quality brands supplied, including Goodyear, plus budget options',
        'Correct torque, trolley jacks and impact tools on every job',
        'Clear pricing quoted before we set off',
    ],
];
