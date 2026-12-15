<?php

return [
    'app_slug' => env('ANYAM_APP_SLUG', 'docs'),
    'environment' => env('ANYAM_ENV', env('APP_ENV', 'dev')),
    'control_plane_url' => env('ANYAM_CONTROL_PLANE_URL', 'http://anyam.localhost'),
    'client_id' => env('ANYAM_CLIENT_ID', ''),
    'signing_secret' => env('ANYAM_SIGNING_SECRET', ''),
    'timers' => [
        'daily-heartbeat' => 'app:heartbeat',
    ],
];
