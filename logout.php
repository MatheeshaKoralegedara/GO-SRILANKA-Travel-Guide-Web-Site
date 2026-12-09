<?php
require_once __DIR__ . '/includes/security.php';

$_SESSION = [];

// Remove the session cookie from the browser too.
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}

session_destroy();

header('Location: start.php');
exit;
