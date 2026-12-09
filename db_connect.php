<?php
/*
 * Single database connection for the whole site.
 * Usage: require_once __DIR__ . '/db_connect.php';  // gives you $conn (mysqli)
 */

$configFile = __DIR__ . '/config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    exit('Missing config.php - copy config.example.php to config.php and set your database details.');
}
$config = require $configFile;

date_default_timezone_set($config['timezone'] ?? 'Asia/Colombo');

// Throw exceptions on database errors instead of failing silently.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Never show raw database errors to visitors: log them and show a generic message.
set_exception_handler(function (Throwable $e) {
    error_log('[GO SRILANKA] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    if (!headers_sent()) {
        http_response_code(500);
    }
    echo 'Sorry, something went wrong on our side. Please try again later.';
    exit;
});

$conn = new mysqli(
    $config['db_host'],
    $config['db_user'],
    $config['db_password'],
    $config['db_name']
);
$conn->set_charset('utf8mb4');
