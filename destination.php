<?php
/*
 * Destinations
 *   destination.php             -> list of all destinations (members only, as before)
 *   destination.php?slug=kandy  -> one destination's page (public)
 */

require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/includes/destinations.php';

$slug = $_GET['slug'] ?? null;

if ($slug === null) {
    require_login();
    $destinations = get_published_destinations($conn);
    require __DIR__ . '/templates/destination-list.php';
    exit;
}

$destination = is_string($slug) ? find_destination_by_slug($conn, $slug) : null;

if (!$destination) {
    http_response_code(404);
    $page = ['title' => 'Destination not found', 'active' => 'destinations'];
    require __DIR__ . '/includes/layout/header.php';
    ?>
    <main class="narrow-page">
        <div class="notice notice--error">Sorry, we couldn't find that destination.</div>
        <p style="text-align: center"><a class="text-link" href="destination.php">See all destinations</a></p>
    </main>
    <?php
    require __DIR__ . '/includes/layout/footer.php';
    exit;
}

require __DIR__ . '/templates/destination-detail.php';
