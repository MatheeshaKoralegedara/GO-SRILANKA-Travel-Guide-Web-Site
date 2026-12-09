<?php
require_once __DIR__ . '/includes/security.php';
require_login('booknow.php');
require_valid_post();
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/includes/booking_options.php';

$input = [
    'destination'     => (string) ($_POST['destination'] ?? ''),
    'travelDate'      => (string) ($_POST['travelDate'] ?? ''),
    'duration'        => (string) ($_POST['duration'] ?? ''),
    'fullName'        => single_line($_POST['fullName'] ?? ''),
    'email'           => trim((string) ($_POST['email'] ?? '')),
    'phone'           => trim((string) ($_POST['phone'] ?? '')),
    'adults'          => (string) ($_POST['adults'] ?? ''),
    'children'        => (string) ($_POST['children'] ?? '0'),
    'accommodation'   => (string) ($_POST['accommodation'] ?? ''),
    'extras'          => array_values(array_filter((array) ($_POST['extras'] ?? []), 'is_string')),
    'specialRequests' => trim((string) ($_POST['specialRequests'] ?? '')),
    'terms'           => isset($_POST['terms']),
];

// Errors are keyed by field, so the wizard can reopen the step that needs fixing.
$errors = [];

// Step 1 – trip
if (!array_key_exists($input['destination'], booking_destination_options($conn))) {
    $errors['destination'] = 'Please choose a destination.';
}
$date = DateTime::createFromFormat('!Y-m-d', $input['travelDate']);
if (!$date || $date->format('Y-m-d') !== $input['travelDate'] || $input['travelDate'] < date('Y-m-d')) {
    $errors['travelDate'] = 'Please choose a start date from today onwards.';
}
$duration = filter_var($input['duration'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 90]]);
if ($duration === false) {
    $errors['duration'] = 'Trip length must be between 1 and 90 days.';
}

// Step 2 – travellers
if ($input['fullName'] === '' || mb_strlen($input['fullName']) > 100) {
    $errors['fullName'] = 'Please enter your full name (up to 100 characters).';
}
if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}
if ($input['phone'] !== '' && !preg_match('/^\+?[0-9 ()-]{7,20}$/', $input['phone'])) {
    $errors['phone'] = 'Phone number may contain digits, spaces, dashes and a leading +.';
}
$adults   = filter_var($input['adults'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 50]]);
$children = filter_var($input['children'] === '' ? '0' : $input['children'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 50]]);
if ($adults === false) {
    $errors['adults'] = 'Number of adults must be between 1 and 50.';
}
if ($children === false) {
    $errors['children'] = 'Number of children must be between 0 and 50.';
}

// Step 3 – stay & extras
if (!array_key_exists($input['accommodation'], ACCOMMODATION_OPTIONS)) {
    $errors['accommodation'] = 'Please choose where you’d like to stay.';
}
$input['extras'] = array_values(array_intersect(array_keys(EXTRA_OPTIONS), $input['extras']));
if (mb_strlen($input['specialRequests']) > 2000) {
    $errors['specialRequests'] = 'Special requests can be up to 2000 characters.';
}

// Step 4 – review
if (!$input['terms']) {
    $errors['terms'] = 'Please accept the booking terms to send your request.';
}

if ($errors) {
    $_SESSION['booking_errors'] = $errors;
    $_SESSION['booking_old']    = $input;
    header('Location: booknow.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$phone  = $input['phone'] === '' ? null : $input['phone'];
$extras = $input['extras'] ? implode(',', $input['extras']) : null;

$stmt = $conn->prepare(
    'INSERT INTO bookings (user_id, full_name, email, phone, destination, adults, children, travel_date, duration,
                           accommodation, extras, special_requests)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
);
$stmt->bind_param(
    'issssiisisss',
    $userId,
    $input['fullName'],
    $input['email'],
    $phone,
    $input['destination'],
    $adults,
    $children,
    $input['travelDate'],
    $duration,
    $input['accommodation'],
    $extras,
    $input['specialRequests']
);
$stmt->execute();
$bookingId = $stmt->insert_id;
$stmt->close();

// Confirmation to the traveller, and a heads-up to staff (their reply goes to the traveller).
require_once __DIR__ . '/includes/emails.php';
$booking = fetch_booking($conn, $bookingId);
send_mail($booking['email'], booking_received_email($booking));
send_mail(mail_config()['staff_email'], staff_new_booking_email($booking), $booking['email']);

header('Location: view.php?id=' . $bookingId . '&submitted=1');
exit;
