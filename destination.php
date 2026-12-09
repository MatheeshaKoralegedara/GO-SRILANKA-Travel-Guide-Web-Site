<?php
/*
 * Destinations
 *   destination.php                              -> all destinations (filters: ?q=&interest=&month=)
 *   destination.php?slug=kandy                   -> one destination's page
 */

require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/includes/destinations.php';
require_once __DIR__ . '/includes/wishlist.php';
require_once __DIR__ . '/includes/reviews.php';

$slug       = is_string($_GET['slug'] ?? null) ? trim($_GET['slug']) : '';
$month      = parse_month($_GET['month'] ?? null);
$savedSlugs = wishlist_slugs($conn);
$ratings    = rating_summaries($conn);

if ($slug === '') {
    $allDestinations = get_published_destinations($conn);
    $interests       = all_interests($allDestinations);

    $filters = [
        'q'        => is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '',
        'interest' => in_array($_GET['interest'] ?? '', $interests, true) ? $_GET['interest'] : '',
        'month'    => $month,
    ];

    $matches = function (array $d) use ($filters): bool {
        if ($filters['interest'] !== '' && !in_array($filters['interest'], destination_tags($d), true)) {
            return false;
        }
        if ($filters['q'] !== '') {
            $haystack = mb_strtolower($d['name'] . ' ' . $d['province'] . ' ' . $d['card_summary'] . ' ' . $d['card_highlights'] . ' ' . $d['tags']);
            if (!str_contains($haystack, mb_strtolower($filters['q']))) {
                return false;
            }
        }
        return true;
    };

    $destinations = array_values(array_filter($allDestinations, $matches));
    if ($month !== null) {
        usort($destinations, fn ($a, $b) =>
            (int) in_array($month, destination_months($b), true) <=> (int) in_array($month, destination_months($a), true));
    }

    require __DIR__ . '/templates/destination-list.php';
    exit;
}

$destination = find_destination_by_slug($conn, $slug);

if (!$destination) {
    http_response_code(404);
    $page = ['title' => 'Destination not found', 'active' => 'destinations', 'noindex' => true];
    require __DIR__ . '/includes/layout/header.php';
    ?>
    <main id="main" tabindex="-1" class="narrow-page">
        <h1>We couldn’t find that destination</h1>
        <p class="lead">It may have been renamed or removed.</p>
        <div class="actions"><a class="btn btn--primary" href="destination.php">See all destinations</a></div>
    </main>
    <?php
    require __DIR__ . '/includes/layout/footer.php';
    exit;
}

require __DIR__ . '/templates/destination-detail.php';
