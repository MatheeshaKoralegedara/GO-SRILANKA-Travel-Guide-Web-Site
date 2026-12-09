<?php
/*
 * Settings from config.php (copy config.example.php to create it), read once per request.
 */

function app_config(): array
{
    static $config = null;
    if ($config === null) {
        $file = __DIR__ . '/../config.php';
        if (!is_file($file)) {
            http_response_code(500);
            exit('Missing config.php - copy config.example.php to config.php and set your database details.');
        }
        $config = require $file;

        // 'debug' => false (live site): never show PHP errors to visitors; they still go to the error log.
        if (($config['debug'] ?? null) === false) {
            ini_set('display_errors', '0');
            ini_set('log_errors', '1');
        }
    }
    return $config;
}

/** True on the public portfolio demo ('demo_mode' => true): shows "not a real business" notices. */
function is_demo(): bool
{
    return !empty(app_config()['demo_mode']);
}

/** The business contact details shown on the site and in emails. Empty values are hidden. */
function contact_info(): array
{
    return (app_config()['contact'] ?? []) + [
        'phone'   => '+94 77 400 0022',
        'email'   => 'info@gosrilanka.com',
        'address' => 'University of Kelaniya, Kelaniya, Sri Lanka',
        'hours'   => 'Mon – Fri, 9 AM – 5 PM',
    ];
}

/** "+94 77 400 0022" -> "+94774000022" for tel: links. */
function phone_href(string $phone): string
{
    return 'tel:' . preg_replace('/[^0-9+]/', '', $phone);
}

/**
 * Full address of a page on this site, e.g. site_url('destination.php?slug=kandy')
 * -> "http://localhost/GO-SRILANKA-Travel-Guide-Web-Site/destination.php?slug=kandy".
 * Uses 'site_url' from config.php when set (needed for links in emails sent from the command line),
 * otherwise works it out from the current request.
 */
function site_url(string $path = ''): string
{
    $base = rtrim((string) (app_config()['site_url'] ?? ''), '/');

    if ($base === '') {
        $https  = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $folder = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
        if (basename($folder) === 'admin') {
            $folder = dirname($folder);
        }
        $base = ($https ? 'https' : 'http') . '://' . $host . rtrim($folder, '/');
    }

    return $base . '/' . ltrim($path, '/');
}
