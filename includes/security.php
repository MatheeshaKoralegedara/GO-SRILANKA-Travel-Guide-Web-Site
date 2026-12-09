<?php
/*
 * Session, CSRF and login helpers. Include at the top of every PHP page:
 *     require_once __DIR__ . '/includes/security.php';
 */

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,                       // JavaScript cannot read the session cookie
        'samesite' => 'Lax',                      // cookie is not sent on cross-site form posts
        'secure'   => !empty($_SERVER['HTTPS']),  // HTTPS-only when the site runs on HTTPS
    ]);
    session_start();
}

/** Escape a value for safe output in HTML. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** The current session's CSRF token (created on first use). */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Hidden input to put inside every POST form. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** True when the submitted form carries this session's CSRF token. */
function csrf_is_valid(): bool
{
    $sent = $_POST['csrf_token'] ?? '';
    return is_string($sent)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $sent);
}

/** Stop the request unless it is a POST with a valid CSRF token. */
function require_valid_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: start.php');
        exit;
    }
    if (!csrf_is_valid()) {
        http_response_code(400);
        exit('Your session has expired. Please go back, refresh the page and try again.');
    }
}

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

/** Send guests to the login popup on the home page. */
function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: start.php?login_required=true');
        exit;
    }
}
