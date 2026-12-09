<?php
require_once __DIR__ . '/includes/security.php';
require_login();
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/includes/booking_options.php';

$destinationOptions = booking_destination_options($conn);

// Errors and previous input come back from process_booking.php when validation fails.
$errors = $_SESSION['booking_errors'] ?? [];
$old    = $_SESSION['booking_old'] ?? [];
unset($_SESSION['booking_errors'], $_SESSION['booking_old']);

// Pre-fill the email for logged-in users and the destination from "Explore <city>" links.
$old += [
    'fullName'        => '',
    'email'           => $_SESSION['email'] ?? '',
    'phone'           => '',
    'destination'     => is_string($_GET['destination'] ?? null) ? $_GET['destination'] : '',
    'adults'          => '1',
    'children'        => '0',
    'travelDate'      => '',
    'duration'        => '',
    'specialRequests' => '',
];
$today = date('Y-m-d');

$page = [
    'title'  => 'Book Your Tour',
    'css'    => ['booking'],
    'js'     => ['booking'],
    'active' => 'book',
];
require __DIR__ . '/includes/layout/header.php';
?>
<section class="page-hero" style="--hero-image: url('assets/img/booking-hero.webp')">
    <div class="page-hero__content">
        <h1>Book Your Dream Tour</h1>
        <p>Fill out the form below to start planning your unforgettable journey to Sri Lanka.</p>
    </div>
</section>

<main class="booking-content-section">
    <div class="container">
        <div class="booking-form-wrapper">
            <h2>Your Booking Details</h2>
            <p class="description">Please provide us with the necessary information, and our team will get back to you shortly to finalize your tour.</p>

            <?php if ($errors): ?>
                <div class="form-errors" role="alert">
                    <p><strong>Please fix the following:</strong></p>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form class="booking-form" id="bookingForm" action="process_booking.php" method="POST">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" name="fullName" placeholder="Your Full Name" maxlength="100" autocomplete="name" value="<?= e($old['fullName']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="your.email@example.com" autocomplete="email" value="<?= e($old['email']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="e.g., +94 77 123 4567" maxlength="20" autocomplete="tel" value="<?= e($old['phone']) ?>">
                </div>
                <div class="form-group">
                    <label for="destination">Preferred Destination/Tour</label>
                    <select id="destination" name="destination" required>
                        <option value="">Select a Destination/Tour</option>
                        <?php foreach ($destinationOptions as $value => $label): ?>
                            <option value="<?= e($value) ?>"<?= $old['destination'] === (string) $value ? ' selected' : '' ?>><?= e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="adults">Number of Adults</label>
                    <input type="number" id="adults" name="adults" min="1" max="50" value="<?= e($old['adults']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="children">Number of Children (0-12 years)</label>
                    <input type="number" id="children" name="children" min="0" max="50" value="<?= e($old['children']) ?>">
                </div>
                <div class="form-group">
                    <label for="travelDate">Preferred Travel Date</label>
                    <input type="date" id="travelDate" name="travelDate" min="<?= e($today) ?>" value="<?= e($old['travelDate']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="duration">Duration (in days)</label>
                    <input type="number" id="duration" name="duration" min="1" max="90" placeholder="e.g., 7" value="<?= e($old['duration']) ?>" required>
                </div>
                <div class="form-group full-width">
                    <label for="specialRequests">Special Requests / Comments</label>
                    <textarea id="specialRequests" name="specialRequests" rows="5" maxlength="2000" placeholder="Any specific interests, dietary needs, or accessibility requirements?"><?= e($old['specialRequests']) ?></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn--success btn--large">Submit Booking Request</button>
                </div>
            </form>
        </div>
    </div>
</main>
<?php require __DIR__ . '/includes/layout/footer.php'; ?>
