<?php
require_once __DIR__ . '/includes/security.php';
require_valid_post();
require_once __DIR__ . '/db_connect.php';

function registration_failed(string $message): void
{
    $_SESSION['registration_error'] = $message;
    header('Location: start.php?register_failed=true');
    exit;
}

$username        = trim((string) ($_POST['reg_username'] ?? ''));
$email           = trim((string) ($_POST['reg_email'] ?? ''));
$password        = (string) ($_POST['reg_password'] ?? '');
$confirmPassword = (string) ($_POST['reg_confirm_password'] ?? '');

if ($username === '' || $email === '' || $password === '' || $confirmPassword === '') {
    registration_failed('All fields are required.');
}
if (!preg_match('/^[A-Za-z0-9_.-]{3,30}$/', $username)) {
    registration_failed('Username must be 3–30 characters: letters, numbers, dot, dash or underscore.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
    registration_failed('Invalid email format.');
}
if ($password !== $confirmPassword) {
    registration_failed('Passwords do not match.');
}
if (strlen($password) < 8) {
    registration_failed('Password must be at least 8 characters long.');
}

$check = $conn->prepare('SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1');
$check->bind_param('ss', $username, $email);
$check->execute();
$check->store_result();
$taken = $check->num_rows > 0;
$check->close();

if ($taken) {
    registration_failed('Username or email already taken.');
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$insert = $conn->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
$insert->bind_param('sss', $username, $email, $hashedPassword);
$insert->execute();
$insert->close();

$_SESSION['registration_success'] = 'Registration successful! Please log in.';
header('Location: start.php?registration_success=true');
exit;
