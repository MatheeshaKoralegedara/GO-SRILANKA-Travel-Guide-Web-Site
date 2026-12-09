<?php
require_once __DIR__ . '/includes/security.php';
require_valid_post();
require_once __DIR__ . '/db_connect.php';

$usernameOrEmail = trim((string) ($_POST['username'] ?? ''));
$password        = (string) ($_POST['password'] ?? '');
$next            = safe_return_path($_POST['next'] ?? null);

function login_failed(string $message, string $username, string $next): void
{
    $_SESSION['auth_flash'] = ['error' => $message, 'old' => ['username' => $username]];
    header('Location: ' . login_url($next));
    exit;
}

if ($usernameOrEmail === '' || $password === '') {
    login_failed('Please enter your username (or email) and password.', $usernameOrEmail, $next);
}

$stmt = $conn->prepare('SELECT id, username, email, password, role FROM users WHERE username = ? OR email = ? LIMIT 1');
$stmt->bind_param('ss', $usernameOrEmail, $usernameOrEmail);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user || !password_verify($password, $user['password'])) {
    login_failed('That username/email and password don’t match. Please try again.', $usernameOrEmail, $next);
}

log_user_in($user);

header('Location: ' . $next);
exit;
