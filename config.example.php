<?php
/*
 * Copy this file to config.php and fill in your own values.
 * config.php is listed in .gitignore, so your real credentials are never committed.
 */
return [
    'db_host'     => 'localhost',
    'db_user'     => 'root',
    'db_password' => '',
    'db_name'     => 'gsl_database',
    'timezone'    => 'Asia/Colombo',

    // Public address of the site, without a trailing slash. Used for links in emails and
    // social-media previews. Leave empty to work it out from each request (fine on XAMPP).
    'site_url'    => '',

    // Emails (booking confirmations, contact form replies).
    'mail' => [
        // 'log'  = don't send; save each email as a file in storage/mail/ (for development)
        // 'smtp' = send through the SMTP server below (needs `composer install` for PHPMailer)
        'driver'      => 'log',
        'from_email'  => 'no-reply@gosrilanka.com',
        'from_name'   => 'GO SRILANKA',
        'staff_email' => 'info@gosrilanka.com',   // gets new bookings and contact messages

        'smtp' => [
            'host'       => 'smtp.gmail.com',
            'port'       => 587,
            'encryption' => 'tls',               // 'tls' (port 587) or 'ssl' (port 465)
            'username'   => '',
            'password'   => '',                  // for Gmail, use an App Password, not your normal password
        ],
    ],
];
