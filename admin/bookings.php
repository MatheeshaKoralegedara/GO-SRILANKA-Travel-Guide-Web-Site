<?php
require_once __DIR__ . '/../includes/admin.php';

$filters = ['all' => 'All'] + BOOKING_STATUS_LABELS;
$status  = array_key_exists($_GET['status'] ?? '', $filters) ? $_GET['status'] : 'all';

// Change a booking's status
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    admin_require_post();
    $id        = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $newStatus = $_POST['new_status'] ?? '';

    $booking = $id !== false ? fetch_booking($conn, $id) : null;

    if ($booking && array_key_exists($newStatus, BOOKING_STATUS_LABELS)) {
        $stmt = $conn->prepare('UPDATE bookings SET status = ? WHERE id = ?');
        $stmt->bind_param('si', $newStatus, $id);
        $stmt->execute();
        $stmt->close();

        $message = booking_reference($booking) . ' is now “' . BOOKING_STATUS_LABELS[$newStatus] . '”.';

        // Tell the traveller when their trip is confirmed or cancelled (not for "back to pending").
        if ($newStatus !== $booking['status'] && in_array($newStatus, ['confirmed', 'cancelled'], true)) {
            require_once __DIR__ . '/../includes/emails.php';
            $booking['status'] = $newStatus;
            $message .= send_mail($booking['email'], booking_status_email($booking))
                ? ' An email was sent to ' . $booking['email'] . '.'
                : ' The email to the traveller could not be sent (see the PHP error log).';
        }
        admin_flash($message);
    } else {
        admin_flash('That change could not be saved.', 'error');
    }
    admin_redirect('bookings.php?status=' . rawurlencode($status) . ($id ? '#booking-' . $id : ''));
}

// Pending first (oldest request first), then the rest by trip date.
$sql = "SELECT b.*, u.username
        FROM bookings b LEFT JOIN users u ON u.id = b.user_id"
     . ($status === 'all' ? '' : ' WHERE b.status = ?')
     . " ORDER BY b.status = 'pending' DESC,
                  CASE WHEN b.status = 'pending' THEN b.created_at END,
                  b.travel_date DESC
         LIMIT 300";
$stmt = $conn->prepare($sql);
if ($status !== 'all') {
    $stmt->bind_param('s', $status);
}
$stmt->execute();
$bookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$counts = ['all' => 0];
foreach ($conn->query('SELECT status, COUNT(*) AS total FROM bookings GROUP BY status') as $row) {
    $counts[$row['status']] = (int) $row['total'];
    $counts['all'] += (int) $row['total'];
}

$page = ['title' => 'Bookings', 'section' => 'bookings'];
require __DIR__ . '/../includes/layout/admin-header.php';
?>
<nav class="admin-tabs" aria-label="Filter by status">
    <?php foreach ($filters as $key => $label): ?>
        <a href="bookings.php?status=<?= e($key) ?>"<?= $status === $key ? ' aria-current="page"' : '' ?>>
            <?= e($key === 'pending' ? 'Pending' : $label) ?> <span><?= $counts[$key] ?? 0 ?></span>
        </a>
    <?php endforeach; ?>
</nav>

<?php if ($bookings): ?>
    <ul class="admin-bookings">
        <?php foreach ($bookings as $booking): ?>
            <?php $extras = extras_labels($booking['extras']); ?>
            <li class="admin-booking" id="booking-<?= (int) $booking['id'] ?>">
                <div class="admin-booking__main">
                    <p class="admin-booking__meta">
                        <strong><?= e(booking_reference($booking)) ?></strong>
                        <span class="status status--<?= e($booking['status']) ?>"><?= e(BOOKING_STATUS_LABELS[$booking['status']]) ?></span>
                        <span>Received <?= e(date('j M Y, H:i', strtotime($booking['created_at']))) ?></span>
                    </p>
                    <h2><?= e($booking['destination'] === 'custom' ? 'Custom tour' : $booking['destination']) ?> · <?= e(trip_dates($booking)) ?></h2>
                    <dl class="admin-booking__details">
                        <div><dt>Travellers</dt><dd><?= e(travellers_text($booking)) ?></dd></div>
                        <div><dt>Stay</dt><dd><?= e(ACCOMMODATION_OPTIONS[$booking['accommodation']][0] ?? '—') ?></dd></div>
                        <div><dt>Extras</dt><dd><?= e($extras ? implode(', ', $extras) : 'None') ?></dd></div>
                        <div>
                            <dt>Lead traveller</dt>
                            <dd>
                                <?= e($booking['full_name']) ?><?= $booking['username'] ? ' (' . e($booking['username']) . ')' : '' ?><br>
                                <a href="mailto:<?= e($booking['email']) ?>?subject=<?= e(rawurlencode('Your trip ' . booking_reference($booking))) ?>"><?= e($booking['email']) ?></a>
                                <?php if ($booking['phone']): ?> · <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $booking['phone'])) ?>"><?= e($booking['phone']) ?></a><?php endif; ?>
                            </dd>
                        </div>
                    </dl>
                    <?php if (trim((string) $booking['special_requests']) !== ''): ?>
                        <p class="admin-booking__requests"><strong>Special requests:</strong> <?= nl2br(e($booking['special_requests'])) ?></p>
                    <?php endif; ?>
                </div>

                <form class="admin-booking__actions" method="POST" action="bookings.php?status=<?= e($status) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $booking['id'] ?>">
                    <?php if ($booking['status'] !== 'confirmed'): ?>
                        <button type="submit" name="new_status" value="confirmed" class="btn btn--primary">Confirm</button>
                    <?php endif; ?>
                    <?php if ($booking['status'] !== 'cancelled'): ?>
                        <button type="submit" name="new_status" value="cancelled" class="btn btn--danger-outline">Cancel</button>
                    <?php endif; ?>
                    <?php if ($booking['status'] !== 'pending'): ?>
                        <button type="submit" name="new_status" value="pending" class="btn btn--outline">Back to pending</button>
                    <?php endif; ?>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p class="admin-empty">No bookings here.</p>
<?php endif; ?>
<?php require __DIR__ . '/../includes/layout/admin-footer.php'; ?>
