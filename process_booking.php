<?php
require_once __DIR__ . '/includes/security.php';
require_login();
require_valid_post();
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/includes/booking_options.php';

$input = [
    'fullName'        => trim((string) ($_POST['fullName'] ?? '')),
    'email'           => trim((string) ($_POST['email'] ?? '')),
    'phone'           => trim((string) ($_POST['phone'] ?? '')),
    'destination'     => (string) ($_POST['destination'] ?? ''),
    'adults'          => (string) ($_POST['adults'] ?? ''),
    'children'        => (string) ($_POST['children'] ?? '0'),
    'travelDate'      => (string) ($_POST['travelDate'] ?? ''),
    'duration'        => (string) ($_POST['duration'] ?? ''),
    'specialRequests' => trim((string) ($_POST['specialRequests'] ?? '')),
];

$errors = [];

if ($input['fullName'] === '' || mb_strlen($input['fullName']) > 100) {
    $errors[] = 'Please enter your full name (up to 100 characters).';
}
if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if ($input['phone'] !== '' && !preg_match('/^\+?[0-9 ()-]{7,20}$/', $input['phone'])) {
    $errors[] = 'Phone number may contain digits, spaces, dashes and a leading +.';
}
if (!array_key_exists($input['destination'], booking_destination_options($conn))) {
    $errors[] = 'Please choose a destination from the list.';
}

$adults   = filter_var($input['adults'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 50]]);
$children = filter_var($input['children'] === '' ? '0' : $input['children'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 50]]);
$duration = filter_var($input['duration'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 90]]);

if ($adults === false) {
    $errors[] = 'Number of adults must be between 1 and 50.';
}
if ($children === false) {
    $errors[] = 'Number of children must be between 0 and 50.';
}
if ($duration === false) {
    $errors[] = 'Duration must be between 1 and 90 days.';
}

$date = DateTime::createFromFormat('!Y-m-d', $input['travelDate']);
if (!$date || $date->format('Y-m-d') !== $input['travelDate'] || $input['travelDate'] < date('Y-m-d')) {
    $errors[] = 'Please choose a travel date from today onwards.';
}
if (mb_strlen($input['specialRequests']) > 2000) {
    $errors[] = 'Special requests can be up to 2000 characters.';
}

if ($errors) {
    $_SESSION['booking_errors'] = $errors;
    $_SESSION['booking_old']    = $input;
    header('Location: booknow.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];
$phone  = $input['phone'] === '' ? null : $input['phone'];

$stmt = $conn->prepare(
    'INSERT INTO bookings (user_id, full_name, email, phone, destination, adults, children, travel_date, duration, special_requests)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
);
$stmt->bind_param(
    'issssiisis',
    $userId,
    $input['fullName'],
    $input['email'],
    $phone,
    $input['destination'],
    $adults,
    $children,
    $input['travelDate'],
    $duration,
    $input['specialRequests']
);
$stmt->execute();
$bookingId = $stmt->insert_id;
$stmt->close();

header('Location: view.php?id=' . $bookingId . '&submitted=1');
exit;
