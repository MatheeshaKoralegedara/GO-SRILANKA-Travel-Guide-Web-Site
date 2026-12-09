<?php
/*
 * My trips: the signed-in traveller's bookings (upcoming and past) and saved destinations.
 */

require_once __DIR__ . '/includes/security.php';
require_login();
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/includes/booking_options.php';
require_once __DIR__ . '/includes/wishlist.php';
require_once __DIR__ . '/includes/reviews.php';

$userId = (int) $_SESSION['user_id'];

// Bookings, with the destination's page and photo when it is one of ours.
$stmt = $conn->prepare(
    'SELECT b.*, d.slug, d.image
     FROM bookings b LEFT JOIN destinations d ON d.name = b.destination AND d.is_published = 1
     WHERE b.user_id = ?
     ORDER BY b.travel_date, b.id'
);
$stmt->bind_param('i', $userId);
$stmt->execute();
$bookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$today    = date('Y-m-d');
$upcoming = array_values(array_filter($bookings, fn ($b) => $b['travel_date'] >= $today && $b['status'] !== 'cancelled'));
$past     = array_reverse(array_values(array_filter($bookings, fn ($b) => $b['travel_date'] < $today || $b['status'] === 'cancelled')));

// Which destinations this traveller has reviewed already.
$stmt = $conn->prepare('SELECT destination_slug FROM reviews WHERE user_id = ?');
$stmt->bind_param('i', $userId);
$stmt->execute();
$reviewedSlugs = array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'destination_slug');
$stmt->close();

// Saved destinations
$savedSlugs = wishlist_slugs($conn);
$ratings    = rating_summaries($conn);
$saved      = array_values(array_filter(get_published_destinations($conn), fn ($d) => in_array($d['slug'], $savedSlugs, true)));

$flash = $_SESSION['trips_flash'] ?? null;
unset($_SESSION['trips_flash']);

$page = ['title' => 'My trips', 'noindex' => true, 'css' => ['cards', 'trips'], 'active' => 'trips'];
require __DIR__ . '/includes/layout/header.php';

/** One booking as a row. */
$renderTrip = function (array $booking) use ($today, $reviewedSlugs): void {
    $status    = $booking['status'];
    $isCustom  = $booking['destination'] === 'custom';
    $canReview = $booking['slug'] && $status === 'confirmed' && $booking['travel_date'] <= $today;
    ?>
    <li class="trip<?= $status === 'cancelled' ? ' is-cancelled' : '' ?>">
        <div class="trip__media">
            <?php if ($booking['image']): ?>
                <img src="assets/img/<?= e($booking['image']) ?>" alt="" loading="lazy" width="640" height="480">
            <?php endif; ?>
        </div>
        <div class="trip__body">
            <p class="trip__meta">
                <span><?= e(booking_reference($booking)) ?></span>
                <span class="status status--<?= e($status) ?>"><?= e(BOOKING_STATUS_LABELS[$status] ?? $status) ?></span>
            </p>
            <h3 class="trip__title"><?= e($isCustom ? 'Custom tour' : $booking['destination']) ?></h3>
            <p class="trip__details">
                <?= e(trip_dates($booking)) ?> · <?= e(travellers_text($booking)) ?>
                <?php if (!empty($booking['accommodation'])): ?> · <?= e(ACCOMMODATION_OPTIONS[$booking['accommodation']][0] ?? $booking['accommodation']) ?><?php endif; ?>
            </p>
        </div>
        <div class="trip__actions">
            <a class="btn btn--outline" href="view.php?id=<?= (int) $booking['id'] ?>">View details</a>
            <?php if ($canReview): ?>
                <a class="btn btn--accent" href="destination.php?slug=<?= e(rawurlencode($booking['slug'])) ?>#reviews">
                    <?= in_array($booking['slug'], $reviewedSlugs, true) ? 'Edit your review' : 'Write a review' ?>
                </a>
            <?php endif; ?>
            <?php if (booking_can_be_cancelled($booking)) { require __DIR__ . '/templates/partials/cancel-booking-form.php'; } ?>
        </div>
    </li>
    <?php
};
?>
<main id="main" tabindex="-1">
    <header class="page-header container">
        <p class="breadcrumb"><a href="start.php">Home</a> / My trips</p>
        <h1>My trips</h1>
        <p class="lead">Your booking requests, their status, and the places you’ve saved.</p>
    </header>

    <div class="container trips">
        <?php if ($flash): ?>
            <div class="notice notice--<?= $flash[0] === 'success' ? 'success' : 'error' ?>" role="<?= $flash[0] === 'success' ? 'status' : 'alert' ?>"><?= e($flash[1]) ?></div>
        <?php endif; ?>

        <section aria-labelledby="upcoming-title">
            <div class="trips__head">
                <h2 id="upcoming-title">Upcoming</h2>
                <a class="btn btn--primary" href="booknow.php">Plan a new trip</a>
            </div>
            <?php if ($upcoming): ?>
                <ul class="trip-list">
                    <?php foreach ($upcoming as $booking) { $renderTrip($booking); } ?>
                </ul>
            <?php else: ?>
                <div class="empty-state">
                    <p>No upcoming trips yet.</p>
                    <p><a href="destination.php">Find a destination</a> or <a href="booknow.php">send us a trip request</a>.</p>
                </div>
            <?php endif; ?>
        </section>

        <?php if ($past): ?>
            <section aria-labelledby="past-title">
                <h2 id="past-title">Past and cancelled</h2>
                <ul class="trip-list">
                    <?php foreach ($past as $booking) { $renderTrip($booking); } ?>
                </ul>
            </section>
        <?php endif; ?>

        <section aria-labelledby="saved-title">
            <h2 id="saved-title">Saved destinations</h2>
            <?php if ($saved): ?>
                <div class="dest-grid">
                    <?php
                    $month = null;
                    $headingLevel = 3;
                    foreach ($saved as $destination) {
                        require __DIR__ . '/templates/partials/destination-card.php';
                    }
                    ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <p>Tap the heart on any destination to save it here.</p>
                    <p><a href="destination.php">Browse destinations</a></p>
                </div>
            <?php endif; ?>
        </section>
    </div>
</main>
<?php require __DIR__ . '/includes/layout/footer.php'; ?>
