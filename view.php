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
$justSubmitted = isset($_GET['submitted']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 40px;
            text-align: center;
        }

        .message {
            padding: 20px;
            background-color: #d4edda;
            color: #155724;
            border: 2px solid #c3e6cb;
            border-radius: 10px;
            font-size: 18px;
            margin: 0 auto 30px;
            max-width: 600px;
        }

        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }

        .details-container {
            background-color: #ffffff;
            max-width: 600px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            text-align: left;
        }

        .details-container h2 {
            margin-bottom: 20px;
            color: #2a2c3a;
        }

        .details-container p {
            margin: 8px 0;
            font-size: 16px;
            color: #333;
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            font-weight: bold;
            color: #007bff;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<?php if ($booking): ?>
    <?php if ($justSubmitted): ?>
        <div class="message">Booking request submitted successfully!</div>
    <?php endif; ?>
    <div class="details-container">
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
        <a class="back-link" href="start.php">← Back to Home</a>
    </div>
<?php else: ?>
    <div class="message error">Booking not found.</div>
    <a class="back-link" href="booknow.php">Make a booking</a>
<?php endif; ?>

</body>
</html>
