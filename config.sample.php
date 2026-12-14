<?php
// config.sample.php — copy this file to config.php and fill in YOUR values.
// config.php holds passwords, so it is listed in .gitignore and never goes to GitHub.

return [
    // MySQL database (your hosting panel shows these values)
    'db' => [
        'host' => 'localhost',
        'name' => 'lostfound',
        'user' => 'root',
        'pass' => '',
    ],

    // Full address of the site, used for links inside emails (no slash at the end)
    'app_url' => 'http://localhost:8000',

    // Email alerts through SMTP (PHPMailer). Leave 'enabled' => false to switch emails off.
    // Gmail: turn on 2-step verification, then create an "App password" and paste it below.
    'smtp' => [
        'enabled'   => false,
        'host'      => 'smtp.gmail.com',
        'port'      => 587,                       // 587 = STARTTLS, 465 = SSL
        'user'      => 'your.address@gmail.com',
        'pass'      => 'your-16-letter-app-password',
        'from'      => 'your.address@gmail.com',
        'from_name' => 'Smart Lost & Found',
    ],

    // Optional Google Maps JavaScript API key. Empty = a simple embedded Google map is used instead.
    'google_maps_key' => '',

    // Matching rule: same category + same building + lost vs found + dates at most this many days apart
    'match_days' => 7,

    // Categories shown in the forms. Add one here (e.g. 'Umbrella') and it appears everywhere.
    'categories' => ['Phone', 'Laptop', 'ID card', 'Keys', 'Bag', 'Wallet', 'Headphones', 'Clothing', 'Other'],

    // Buildings and their pickup points (example coordinates: change them to your campus)
    'buildings' => [
        'A' => ['name' => 'Building A – Main hall',  'lat' => 56.9531, 'lng' => 24.0812],
        'B' => ['name' => 'Building B – Library',    'lat' => 56.9524, 'lng' => 24.0797],
        'C' => ['name' => 'Building C – IT faculty', 'lat' => 56.9517, 'lng' => 24.0825],
        'D' => ['name' => 'Building D – Canteen',    'lat' => 56.9539, 'lng' => 24.0830],
        'E' => ['name' => 'Building E – Sports hall','lat' => 56.9510, 'lng' => 24.0805],
    ],
];
