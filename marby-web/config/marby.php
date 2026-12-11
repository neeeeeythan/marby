<?php

return [
    // Used only by AdminUserSeeder. Leave ADMIN_PASSWORD empty to get a random one printed on seed.
    'admin' => [
        'name' => env('ADMIN_NAME', 'Marby Admin'),
        'email' => env('ADMIN_EMAIL', 'admin@marby.test'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    // Admin panel address (https://site/{admin_path}). A less obvious path cuts down on bots trying to log in.
    'admin_path' => trim(env('ADMIN_PATH', 'admin'), '/'),

    // Set ADMIN_REQUIRE_2FA=true to force every admin to set up an authenticator app on their next login.
    'require_two_factor' => (bool) env('ADMIN_REQUIRE_2FA', false),

    // Dates are stored in UTC and shown in this timezone (emails, admin).
    'timezone' => env('DISPLAY_TIMEZONE', 'Asia/Manila'),

    // Products per slide in the category modal.
    'products_per_slide' => 6,
];
