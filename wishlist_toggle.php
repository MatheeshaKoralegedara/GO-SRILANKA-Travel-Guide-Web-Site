<?php
/*
 * Heart button: save a destination to the wishlist, or remove it.
 * Answers with JSON {"saved": true|false} when asked by main.js, otherwise goes back to the page.
 */

require_once __DIR__ . '/includes/security.php';

$wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');

if (!is_logged_in()) {
    if ($wantsJson) {
        http_response_code(401);
        header('Content-Type: application/json');
        exit(json_encode(['error' => 'Please sign in to save destinations.']));
    }
    require_login('my-trips.php');
}

require_valid_post();
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/includes/wishlist.php';

$slug   = is_string($_POST['slug'] ?? null) ? $_POST['slug'] : '';
$return = safe_return_path($_POST['return'] ?? null, 'my-trips.php');

// Only published destinations can be saved.
$stmt = $conn->prepare('SELECT 1 FROM destinations WHERE slug = ? AND is_published = 1 LIMIT 1');
$stmt->bind_param('s', $slug);
$stmt->execute();
$exists = (bool) $stmt->get_result()->fetch_row();
$stmt->close();

if (!$exists) {
    http_response_code(404);
    if ($wantsJson) {
        header('Content-Type: application/json');
        exit(json_encode(['error' => 'That destination no longer exists.']));
    }
    exit('That destination no longer exists.');
}

$saved = wishlist_toggle($conn, (int) $_SESSION['user_id'], $slug);

if ($wantsJson) {
    header('Content-Type: application/json');
    exit(json_encode(['saved' => $saved]));
}

header('Location: ' . $return);
exit;
