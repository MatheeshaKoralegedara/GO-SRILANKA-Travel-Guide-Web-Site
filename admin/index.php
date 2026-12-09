<?php
require_once __DIR__ . '/../includes/admin.php';

$count = fn (string $sql): int => (int) $conn->query($sql)->fetch_column();

$stats = [
    ['Pending requests', $count("SELECT COUNT(*) FROM bookings WHERE status = 'pending'"), 'bookings.php?status=pending'],
    ['Upcoming confirmed trips', $count("SELECT COUNT(*) FROM bookings WHERE status = 'confirmed' AND travel_date >= CURDATE()"), 'bookings.php?status=confirmed'],
    ['Messages (last 30 days)', $count('SELECT COUNT(*) FROM contacts WHERE created_at >= NOW() - INTERVAL 30 DAY'), 'messages.php'],
    ['Reviews', $count('SELECT COUNT(*) FROM reviews'), 'reviews.php'],
    ['Registered travellers', $count('SELECT COUNT(*) FROM users'), null],
];

$pending = $conn->query(
    "SELECT id, full_name, destination, travel_date, duration, adults, children, created_at
     FROM bookings WHERE status = 'pending'
     ORDER BY created_at LIMIT 5"
)->fetch_all(MYSQLI_ASSOC);

$page = ['title' => 'Overview', 'section' => 'overview'];
require __DIR__ . '/../includes/layout/admin-header.php';
?>
<ul class="admin-stats">
    <?php foreach ($stats as [$label, $value, $href]): ?>
        <li class="admin-stat">
            <span class="admin-stat__value"><?= $value ?></span>
            <?php if ($href): ?>
                <a href="<?= e($href) ?>"><?= e($label) ?></a>
            <?php else: ?>
                <span><?= e($label) ?></span>
            <?php endif; ?>
        </li>
    <?php endforeach; ?>
</ul>

<section class="admin-panel" aria-labelledby="pending-title">
    <div class="admin-panel__head">
        <h2 id="pending-title">Oldest requests waiting for an answer</h2>
        <a href="bookings.php?status=pending">All pending</a>
    </div>
    <?php if ($pending): ?>
        <table class="admin-table">
            <thead>
                <tr><th scope="col">Reference</th><th scope="col">Traveller</th><th scope="col">Trip</th><th scope="col">Received</th></tr>
            </thead>
            <tbody>
                <?php foreach ($pending as $booking): ?>
                    <tr>
                        <td><a href="bookings.php?status=pending#booking-<?= (int) $booking['id'] ?>"><?= e(booking_reference($booking)) ?></a></td>
                        <td><?= e($booking['full_name']) ?></td>
                        <td><?= e($booking['destination'] === 'custom' ? 'Custom tour' : $booking['destination']) ?> · <?= e(trip_dates($booking)) ?> · <?= e(travellers_text($booking)) ?></td>
                        <td><?= e(date('j M Y, H:i', strtotime($booking['created_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="admin-empty">Nothing waiting — every request has an answer.</p>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/layout/admin-footer.php'; ?>
