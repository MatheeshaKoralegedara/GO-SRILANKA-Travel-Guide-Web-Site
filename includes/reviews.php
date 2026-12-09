<?php
/*
 * Reviews: travellers rate a destination (1–5 stars) after a confirmed trip there.
 * Requires $conn from db_connect.php.
 */

const REVIEW_MIN_LENGTH = 10;
const REVIEW_MAX_LENGTH = 1000;

/** A destination's reviews, newest first, with the reviewer's username. */
function destination_reviews(mysqli $conn, string $slug): array
{
    $stmt = $conn->prepare(
        'SELECT r.id, r.user_id, r.rating, r.comment, r.created_at, u.username
         FROM reviews r JOIN users u ON u.id = r.user_id
         WHERE r.destination_slug = ?
         ORDER BY r.created_at DESC, r.id DESC'
    );
    $stmt->bind_param('s', $slug);
    $stmt->execute();
    $reviews = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $reviews;
}

/** Average rating and number of reviews for every destination: slug => ['average' => 4.5, 'count' => 2]. */
function rating_summaries(mysqli $conn): array
{
    $summaries = [];
    $result = $conn->query('SELECT destination_slug, AVG(rating) AS average, COUNT(*) AS total FROM reviews GROUP BY destination_slug');
    foreach ($result as $row) {
        $summaries[$row['destination_slug']] = ['average' => round((float) $row['average'], 1), 'count' => (int) $row['total']];
    }
    return $summaries;
}

/**
 * Can this user review the destination? Only travellers with a confirmed booking there
 * whose trip has started, so reviews come from people who went.
 */
function user_can_review(mysqli $conn, int $userId, string $destinationName): bool
{
    $stmt = $conn->prepare(
        "SELECT 1 FROM bookings
         WHERE user_id = ? AND destination = ? AND status = 'confirmed' AND travel_date <= CURDATE()
         LIMIT 1"
    );
    $stmt->bind_param('is', $userId, $destinationName);
    $stmt->execute();
    $found = (bool) $stmt->get_result()->fetch_row();
    $stmt->close();
    return $found;
}

/** Five stars, filled up to $rating, with the rating as text for screen readers. */
function stars_html(float $rating): string
{
    $html = '<span class="stars" role="img" aria-label="' . e(rtrim(rtrim(number_format($rating, 1), '0'), '.')) . ' out of 5 stars">';
    for ($i = 1; $i <= 5; $i++) {
        $html .= '<span class="stars__star' . ($rating >= $i - 0.25 ? ' is-on' : '') . '" aria-hidden="true">★</span>';
    }
    return $html . '</span>';
}
