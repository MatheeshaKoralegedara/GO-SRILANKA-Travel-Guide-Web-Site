<?php
require_once __DIR__ . '/includes/security.php';
require_login();
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/includes/booking_options.php';

// Show one booking, and only if it belongs to the logged-in user.
$bookingId = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$booking   = null;

if ($bookingId !== false) {
    $userId = (int) $_SESSION['user_id'];
    $stmt = $conn->prepare('SELECT * FROM bookings WHERE id = ? AND user_id = ? LIMIT 1');
    $stmt->bind_param('ii', $bookingId, $userId);
    $stmt->execute();
    $booking = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

if (!$booking) {
    http_response_code(404);
}

$flash = $_SESSION['trips_flash'] ?? null;   // after "Cancel request"
unset($_SESSION['trips_flash']);

$page = ['title' => $booking ? 'Your booking' : 'Booking not found', 'css' => ['confirmation'], 'active' => 'trips', 'noindex' => true];
require __DIR__ . '/includes/layout/header.php';

if ($booking) {
    $reference  = booking_reference($booking);
    $status     = $booking['status'] ?? 'pending';
    $extras     = extras_labels($booking['extras'] ?? null);
    $travellers = travellers_text($booking);
}
?>
<main id="main" tabindex="-1" class="narrow-page">
    <?php if (!$booking): ?>
        <h1>Booking not found</h1>
        <p class="lead">We couldn’t find that booking in your account.</p>
        <div class="actions"><a class="btn btn--primary" href="booknow.php">Book a trip</a></div>
    <?php else: ?>
        <?php if (isset($_GET['submitted']) && $status !== 'cancelled'): ?>
            <section class="confirmation" role="status">
                <span class="confirmation__icon" aria-hidden="true">
                    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                </span>
                <h1>Request sent</h1>
                <p>Your reference is <strong><?= e($reference) ?></strong>. Our team will confirm availability and price by email to <?= e($booking['email']) ?>.</p>
            </section>
        <?php else: ?>
            <p class="breadcrumb"><a href="my-trips.php">My trips</a> / <?= e($reference) ?></p>
            <h1 class="booking-title">Booking <?= e($reference) ?></h1>
        <?php endif; ?>

        <?php if ($flash): ?>
            <div class="notice notice--<?= $flash[0] === 'success' ? 'success' : 'error' ?>" role="<?= $flash[0] === 'success' ? 'status' : 'alert' ?>"><?= e($flash[1]) ?></div>
        <?php endif; ?>

        <section class="card booking-details" aria-labelledby="details-title">
            <div class="booking-details__head">
                <h2 id="details-title">Trip details</h2>
                <span class="status status--<?= e($status) ?>"><?= e(BOOKING_STATUS_LABELS[$status] ?? $status) ?></span>
            </div>
            <dl class="detail-list">
                <dt>Reference</dt><dd><?= e($reference) ?></dd>
                <dt>Destination</dt><dd><?= e($booking['destination'] === 'custom' ? 'Custom tour' : $booking['destination']) ?></dd>
                <dt>Dates</dt><dd><?= e(trip_dates($booking)) ?></dd>
                <dt>Length</dt><dd><?= e($booking['duration']) ?> days</dd>
                <dt>Travellers</dt><dd><?= e($travellers) ?></dd>
                <?php if (!empty($booking['accommodation'])): ?>
                    <dt>Stay</dt><dd><?= e(ACCOMMODATION_OPTIONS[$booking['accommodation']][0] ?? $booking['accommodation']) ?></dd>
                <?php endif; ?>
                <dt>Extras</dt><dd><?= e($extras ? implode(', ', $extras) : 'None') ?></dd>
                <dt>Lead traveller</dt><dd><?= e($booking['full_name']) ?></dd>
                <dt>Email</dt><dd><?= e($booking['email']) ?></dd>
                <dt>Phone</dt><dd><?= e($booking['phone'] ?? '—') ?></dd>
                <?php if (trim((string) $booking['special_requests']) !== ''): ?>
                    <dt>Special requests</dt><dd><?= nl2br(e($booking['special_requests'])) ?></dd>
                <?php endif; ?>
            </dl>
        </section>

        <div class="actions">
            <a class="btn btn--primary" href="my-trips.php">Go to my trips</a>
            <a class="btn btn--outline" href="destination.php">Explore more destinations</a>
            <?php if (booking_can_be_cancelled($booking)) { require __DIR__ . '/templates/partials/cancel-booking-form.php'; } ?>
        </div>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/layout/footer.php'; ?>
