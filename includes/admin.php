<?php
/*
 * Admin area setup. Every page in admin/ starts with:
 *     require_once __DIR__ . '/../includes/admin.php';
 * It signs the visitor in (or stops them) and gives the page $conn.
 *
 * Make someone an admin in phpMyAdmin or the MySQL console:
 *     UPDATE users SET role = 'admin' WHERE username = 'your-username';
 */

require_once __DIR__ . '/security.php';
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/booking_options.php';

require_admin($conn);

/** Sidebar links: key => [file in admin/, label]. */
const ADMIN_SECTIONS = [
    'overview'     => ['index.php', 'Overview'],
    'bookings'     => ['bookings.php', 'Bookings'],
    'messages'     => ['messages.php', 'Messages'],
    'reviews'      => ['reviews.php', 'Reviews'],
    'destinations' => ['destinations.php', 'Destinations'],
];

/** Stop unless this is a POST with a valid CSRF token. */
function admin_require_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_is_valid()) {
        http_response_code(400);
        exit('Your session has expired. Please go back, refresh the page and try again.');
    }
}

/** Show a one-time message on the next admin page. */
function admin_flash(string $message, string $type = 'success'): void
{
    $_SESSION['admin_flash'] = [$type, $message];
}

/** Go to another admin page (path relative to admin/, e.g. "bookings.php?status=pending"). */
function admin_redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}
