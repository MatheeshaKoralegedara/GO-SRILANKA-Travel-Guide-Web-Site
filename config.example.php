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

    // true = show PHP error messages on the page (handy on XAMPP). Use false on a live site:
    // errors are then only written to the error log, never shown to visitors.
    'debug'       => true,

    // true = public portfolio demo: shows "not a real travel agency" notices on every page
    // and leaves out the business details for search engines.
    'demo_mode'   => false,
    'project_url' => 'https://github.com/MatheeshaKoralegedara/GO-SRILANKA-Travel-Guide-Web-Site',

    // Contact details shown in the footer, on the contact page and in emails. Empty = hidden.
    'contact' => [
        'phone'   => '+94 77 400 0022',
        'email'   => 'info@gosrilanka.com',
        'address' => 'University of Kelaniya, Kelaniya, Sri Lanka',
        'hours'   => 'Mon – Fri, 9 AM – 5 PM',
    ],

    // Emails (booking confirmations, contact form replies).
    'mail' => [
        // 'log'  = don't send; save each email as a file in storage/mail/ (for development)
        // 'smtp' = send through the SMTP server below (needs `composer install` for PHPMailer)
        // 'off'  = no emails at all (public demo)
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
