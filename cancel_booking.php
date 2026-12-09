<?php
/*
 * A traveller cancels one of their own booking requests (only while it is still pending).
 */

require_once __DIR__ . '/includes/security.php';
require_login('my-trips.php');
require_valid_post();
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/includes/booking_options.php';

$bookingId = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$return    = safe_return_path($_POST['return'] ?? null, 'my-trips.php');
$userId    = (int) $_SESSION['user_id'];
$booking   = null;

if ($bookingId !== false) {
    $stmt = $conn->prepare('SELECT id, status, travel_date FROM bookings WHERE id = ? AND user_id = ? LIMIT 1');
    $stmt->bind_param('ii', $bookingId, $userId);
    $stmt->execute();
    $booking = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

if ($booking && booking_can_be_cancelled($booking)) {
    $stmt = $conn->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ? AND user_id = ?");
    $stmt->bind_param('ii', $bookingId, $userId);
    $stmt->execute();
    $stmt->close();
    $_SESSION['trips_flash'] = ['success', 'Booking ' . booking_reference($booking) . ' is cancelled.'];

    // Confirmation to the traveller and a note to staff.
    require_once __DIR__ . '/includes/emails.php';
    $booking = fetch_booking($conn, $bookingId);
    send_mail($booking['email'], booking_status_email($booking));
    send_mail(mail_config()['staff_email'], staff_booking_cancelled_email($booking), $booking['email']);
} else {
    $_SESSION['trips_flash'] = ['error', 'That booking can’t be cancelled online. Please contact us and we’ll help.'];
}

header('Location: ' . $return);
exit;
