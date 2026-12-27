<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Admin Domain
    |--------------------------------------------------------------------------
    |
    | The (sub)domain the admin backend is served on. Set ADMIN_DOMAIN in your
    | production .env to "admin.reneruts.be". Locally, "admin.localhost" works
    | in most browsers without any hosts-file changes.
    |
    */

    'admin_domain' => env('ADMIN_DOMAIN', 'admin.localhost'),

];
