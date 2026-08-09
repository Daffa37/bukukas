<?php

return [
    'mail' => [
        'domain' => env('MAIL_DOMAIN'),
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
    ],

    'supabase' => [
        'url' => env('SUPABASE_URL'),
        'anon_key' => env('SUPABASE_ANON_KEY'),
        'service_key' => env('SUPABASE_SERVICE_KEY'),
        'storage_bucket' => env('SUPABASE_STORAGE_BUCKET', 'bukukas-exports'),
    ],
];
