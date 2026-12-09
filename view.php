<?php
require_once __DIR__ . '/includes/security.php';
require_login();
require_once __DIR__ . '/db_connect.php';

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

$page = ['title' => 'Booking Details', 'active' => 'book'];
require __DIR__ . '/includes/layout/header.php';
?>
<main class="narrow-page">
    <?php if ($booking): ?>
        <?php if (isset($_GET['submitted'])): ?>
            <div class="notice notice--success" role="status">Booking request submitted successfully!</div>
        <?php endif; ?>
        <div class="card">
            <h2>Your Booking Details</h2>
            <p><strong>Booking reference:</strong> GSL-<?= e(str_pad((string) $booking['id'], 5, '0', STR_PAD_LEFT)) ?></p>
            <p><strong>Full Name:</strong> <?= e($booking['full_name']) ?></p>
            <p><strong>Email:</strong> <?= e($booking['email']) ?></p>
            <p><strong>Phone:</strong> <?= e($booking['phone'] ?? '—') ?></p>
            <p><strong>Destination:</strong> <?= e($booking['destination']) ?></p>
            <p><strong>Adults:</strong> <?= e($booking['adults']) ?></p>
            <p><strong>Children:</strong> <?= e($booking['children']) ?></p>
            <p><strong>Travel Date:</strong> <?= e($booking['travel_date']) ?></p>
            <p><strong>Duration:</strong> <?= e($booking['duration']) ?> days</p>
            <p><strong>Special Requests:</strong> <?= nl2br(e($booking['special_requests'] ?? '')) ?></p>
            <a class="text-link" href="start.php">← Back to Home</a>
        </div>
    <?php else: ?>
        <div class="notice notice--error">Booking not found.</div>
        <p style="text-align: center"><a class="text-link" href="booknow.php">Make a booking</a></p>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/includes/layout/footer.php'; ?>
