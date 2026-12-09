<?php
/*
 * Reading destinations from the database.
 * Requires $conn from db_connect.php.
 */

/** All published destinations, in display order (for the Destinations page and booking form). */
function get_published_destinations(mysqli $conn): array
{
    $result = $conn->query(
        'SELECT id, slug, name, title, province, image, card_summary, card_highlights, best_time, nearby, tour_name
         FROM destinations
         WHERE is_published = 1
         ORDER BY sort_order, name'
    );
    return $result->fetch_all(MYSQLI_ASSOC);
}

/** One published destination with its facts, seasons and activities, or null if the slug is unknown. */
function find_destination_by_slug(mysqli $conn, string $slug): ?array
{
    $stmt = $conn->prepare('SELECT * FROM destinations WHERE slug = ? AND is_published = 1 LIMIT 1');
    $stmt->bind_param('s', $slug);
    $stmt->execute();
    $destination = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$destination) {
        return null;
    }

    $id = (int) $destination['id'];
    $destination['facts']      = fetch_destination_rows($conn, 'SELECT value, label FROM destination_facts WHERE destination_id = ? ORDER BY sort_order', $id);
    $destination['seasons']    = fetch_destination_rows($conn, 'SELECT name, period, description FROM destination_seasons WHERE destination_id = ? ORDER BY sort_order', $id);
    $destination['activities'] = fetch_destination_rows($conn, 'SELECT title, description, image, image_alt FROM destination_activities WHERE destination_id = ? ORDER BY sort_order', $id);

    return $destination;
}

function fetch_destination_rows(mysqli $conn, string $sql, int $destinationId): array
{
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $destinationId);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows;
}

/** Split text stored "one item per line" into a list. */
function text_lines(?string $text): array
{
    return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text)), 'strlen'));
}

/** Split text stored as "paragraphs separated by a blank line" into a list. */
function text_paragraphs(?string $text): array
{
    return array_values(array_filter(array_map('trim', preg_split('/\R\s*\R/', (string) $text)), 'strlen'));
}
