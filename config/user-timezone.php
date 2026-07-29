<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Timezone
    |--------------------------------------------------------------------------
    |
    | This timezone will be used as the fallback when no user timezone is set
    | on the authenticated user or in the client session/cookie.
    |
    */
    'default' => env('APP_TIMEZONE', 'Asia/Kolkata'),

    /*
    |--------------------------------------------------------------------------
    | Cookie Name
    |--------------------------------------------------------------------------
    |
    | The HTTP cookie name used by client-side JS to store the browser timezone.
    |
    */
    'cookie_name' => 'user_timezone',
];
