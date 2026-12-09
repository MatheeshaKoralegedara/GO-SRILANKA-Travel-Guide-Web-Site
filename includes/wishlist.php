<?php
/*
 * Wishlist: destinations a signed-in user saved with the heart button.
 * Requires $conn from db_connect.php.
 */

/** Slugs the current user saved ([] for guests). */
function wishlist_slugs(mysqli $conn): array
{
    if (!is_logged_in()) {
        return [];
    }
    $userId = (int) $_SESSION['user_id'];
    $stmt = $conn->prepare('SELECT destination_slug FROM wishlist WHERE user_id = ?');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $slugs = array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'destination_slug');
    $stmt->close();
    return $slugs;
}

/** Save the destination, or remove it if already saved. Returns true when it is saved afterwards. */
function wishlist_toggle(mysqli $conn, int $userId, string $slug): bool
{
    $stmt = $conn->prepare('DELETE FROM wishlist WHERE user_id = ? AND destination_slug = ?');
    $stmt->bind_param('is', $userId, $slug);
    $stmt->execute();
    $removed = $stmt->affected_rows > 0;
    $stmt->close();

    if ($removed) {
        return false;
    }

    $stmt = $conn->prepare('INSERT IGNORE INTO wishlist (user_id, destination_slug) VALUES (?, ?)');
    $stmt->bind_param('is', $userId, $slug);
    $stmt->execute();
    $stmt->close();
    return true;
}
