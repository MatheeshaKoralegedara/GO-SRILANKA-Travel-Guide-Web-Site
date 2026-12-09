<?php
/*
 * Post or update the signed-in traveller's review of a destination (one review per destination).
 */

require_once __DIR__ . '/includes/security.php';
require_login('destination.php');
require_valid_post();
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/includes/reviews.php';

$userId  = (int) $_SESSION['user_id'];
$slug    = is_string($_POST['slug'] ?? null) ? $_POST['slug'] : '';
$rating  = filter_var($_POST['rating'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
$comment = trim((string) ($_POST['comment'] ?? ''));

$stmt = $conn->prepare('SELECT name FROM destinations WHERE slug = ? AND is_published = 1 LIMIT 1');
$stmt->bind_param('s', $slug);
$stmt->execute();
$destinationName = $stmt->get_result()->fetch_column();
$stmt->close();

if ($destinationName === false || $destinationName === null) {
    header('Location: destination.php');
    exit;
}

$back = 'destination.php?slug=' . rawurlencode($slug) . '#reviews';

if (!user_can_review($conn, $userId, $destinationName)) {
    http_response_code(403);
    exit('Only travellers with a confirmed trip to ' . e($destinationName) . ' can review it.');
}

$errors = [];
if ($rating === false) {
    $errors[] = 'Please choose a rating from 1 to 5 stars.';
}
$length = mb_strlen($comment);
if ($length < REVIEW_MIN_LENGTH || $length > REVIEW_MAX_LENGTH) {
    $errors[] = 'Please write ' . REVIEW_MIN_LENGTH . ' to ' . REVIEW_MAX_LENGTH . ' characters about your trip.';
}

if ($errors) {
    $_SESSION['review_flash'] = ['errors' => $errors, 'old' => ['rating' => $rating ?: '', 'comment' => $comment]];
    header('Location: ' . $back);
    exit;
}

// One review per traveller and destination: posting again updates it.
$stmt = $conn->prepare(
    'INSERT INTO reviews (user_id, destination_slug, rating, comment) VALUES (?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE rating = VALUES(rating), comment = VALUES(comment)'
);
$stmt->bind_param('isis', $userId, $slug, $rating, $comment);
$stmt->execute();
$updated = $stmt->affected_rows !== 1;   // MySQL reports 1 for a new row, 2 for a change, 0 for no change
$stmt->close();

$_SESSION['review_flash'] = ['success' => $updated ? 'Your review was updated.' : 'Thanks! Your review is posted.'];
header('Location: ' . $back);
exit;
