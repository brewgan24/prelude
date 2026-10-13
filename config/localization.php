<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Supported Locales
    |--------------------------------------------------------------------------
    |
    | Locales the application can be switched to. The key is the locale code,
    | the value is the label shown in the language switcher.
    |
    */

    'supported' => [
        'en' => 'EN',
        'id' => 'ID',
    ],

    /*
    |--------------------------------------------------------------------------
    | Cookie
    |--------------------------------------------------------------------------
    |
    | Name and lifetime (in minutes) of the cookie that remembers the chosen
    | locale beyond the current session.
    |
    */

    'cookie' => 'locale',

    'cookie_lifetime' => 60 * 24 * 365,

];
