<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Proxies de confianza
    |--------------------------------------------------------------------------
    |
    | Define las IPs o subredes CIDR de los proxies inversos de confianza
    | situados delante de la aplicación (compatible con php artisan config:cache).
    |
    */

    'proxies' => env('TRUSTED_PROXIES'),

];
