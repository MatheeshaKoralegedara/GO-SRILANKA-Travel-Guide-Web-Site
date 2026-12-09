<?php
/*
 * Reading destinations from the database.
 * Requires $conn from db_connect.php.
 */

/** All published destinations, in display order (for the Destinations page and booking form). */
function get_published_destinations(mysqli $conn): array
{
    $result = $conn->query(
        'SELECT id, slug, name, title, province, tags, tagline, image, card_summary, card_highlights,
                best_time, best_months, nearby, tour_name, latitude, longitude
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

const MONTH_NAMES = [
    1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April', 5 => 'May', 6 => 'June',
    7 => 'July', 8 => 'August', 9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December',
];

/** A destination's interests, e.g. ['Heritage', 'Hill country']. */
function destination_tags(array $destination): array
{
    return array_values(array_filter(array_map('trim', explode(',', (string) ($destination['tags'] ?? ''))), 'strlen'));
}

/** Month numbers (1–12) that are a good time to visit. */
function destination_months(array $destination): array
{
    $months = array_map('intval', explode(',', (string) ($destination['best_months'] ?? '')));
    return array_values(array_filter($months, fn ($m) => $m >= 1 && $m <= 12));
}

/** Every interest used by at least one destination, in a stable order. */
function all_interests(array $destinations): array
{
    $tags = [];
    foreach ($destinations as $destination) {
        foreach (destination_tags($destination) as $tag) {
            $tags[$tag] = true;
        }
    }
    $tags = array_keys($tags);
    sort($tags);
    return $tags;
}

/** Month number from user input, or null. */
function parse_month($value): ?int
{
    $month = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 12]]);
    return $month === false ? null : $month;
}

/*
 * Map pins: the island map (assets/img/sri-lanka-map.svg) is drawn in a 235 x 405 box where
 * x = (longitude - 79.6) * 100 and y = (9.9 - latitude) * 100. These return a pin's position in %.
 */
const MAP_WIDTH  = 235;
const MAP_HEIGHT = 405;

function map_pin_position(array $destination): ?array
{
    if ($destination['latitude'] === null || $destination['longitude'] === null) {
        return null;
    }
    $x = ((float) $destination['longitude'] - 79.6) * 100;
    $y = (9.9 - (float) $destination['latitude']) * 100;
    return [
        'left' => round($x / MAP_WIDTH * 100, 2),
        'top'  => round($y / MAP_HEIGHT * 100, 2),
    ];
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
