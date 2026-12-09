<?php
require_once __DIR__ . '/includes/security.php';
require_valid_post();
require_once __DIR__ . '/db_connect.php';

function login_failed(string $message): void
{
    $_SESSION['login_error'] = $message;
    header('Location: start.php?login_failed=true');
    exit;
}

$usernameOrEmail = trim((string) ($_POST['username'] ?? ''));
$password        = (string) ($_POST['password'] ?? '');

if ($usernameOrEmail === '' || $password === '') {
    login_failed('Both username/email and password are required.');
}

$stmt = $conn->prepare('SELECT id, username, email, password FROM users WHERE username = ? OR email = ? LIMIT 1');
$stmt->bind_param('ss', $usernameOrEmail, $usernameOrEmail);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user || !password_verify($password, $user['password'])) {
    login_failed('Invalid username/email or password.');
}

// New session id after login, so an id set before login cannot be reused (session fixation).
session_regenerate_id(true);
unset($_SESSION['csrf_token']);

$_SESSION['user_id']  = (int) $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['email']    = $user['email'];

header('Location: destination.php');
exit;
