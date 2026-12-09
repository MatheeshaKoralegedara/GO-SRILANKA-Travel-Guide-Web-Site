<?php
require_once __DIR__ . '/includes/security.php';
require_valid_post();
require_once __DIR__ . '/db_connect.php';

$username        = trim((string) ($_POST['reg_username'] ?? ''));
$email           = trim((string) ($_POST['reg_email'] ?? ''));
$password        = (string) ($_POST['reg_password'] ?? '');
$confirmPassword = (string) ($_POST['reg_confirm_password'] ?? '');
$next            = safe_return_path($_POST['next'] ?? null);

function registration_failed(string $message, string $username, string $email, string $next): void
{
    $_SESSION['auth_flash'] = ['error' => $message, 'old' => ['reg_username' => $username, 'reg_email' => $email]];
    header('Location: ' . login_url($next, 'register'));
    exit;
}

if ($username === '' || $email === '' || $password === '' || $confirmPassword === '') {
    registration_failed('All fields are required.', $username, $email, $next);
}
if (!preg_match('/^[A-Za-z0-9_.-]{3,30}$/', $username)) {
    registration_failed('Username must be 3–30 characters: letters, numbers, dot, dash or underscore.', $username, $email, $next);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
    registration_failed('Please enter a valid email address.', $username, $email, $next);
}
if (strlen($password) < 8) {
    registration_failed('Password must be at least 8 characters long.', $username, $email, $next);
}
if ($password !== $confirmPassword) {
    registration_failed('Passwords do not match.', $username, $email, $next);
}

$check = $conn->prepare('SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1');
$check->bind_param('ss', $username, $email);
$check->execute();
$check->store_result();
$taken = $check->num_rows > 0;
$check->close();

if ($taken) {
    registration_failed('That username or email is already registered. Try signing in instead.', $username, $email, $next);
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$insert = $conn->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
$insert->bind_param('sss', $username, $email, $hashedPassword);
$insert->execute();
$userId = $insert->insert_id;
$insert->close();

// Signed in straight away, then back to the page they were on.
log_user_in(['id' => $userId, 'username' => $username, 'email' => $email, 'role' => 'user']);

header('Location: ' . $next);
exit;
