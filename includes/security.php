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

/** Start a signed-in session for a user row (id, username, email). */
function log_user_in(array $user): void
{
    // New session id at login, so an id set before login cannot be reused (session fixation).
    session_regenerate_id(true);
    unset($_SESSION['csrf_token']);

    $_SESSION['user_id']  = (int) $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email']    = $user['email'];
}

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Only allow returning to one of this site's own pages after login, e.g. "booknow.php?destination=Kandy".
 * Anything else (other sites, "//evil.com", paths with folders) falls back to $default.
 */
function safe_return_path(?string $path, string $default = 'destination.php'): string
{
    if (is_string($path) && preg_match('/^[A-Za-z0-9_-]+\.php(\?[^\s#]*)?$/', $path)
        && !in_array(strtok($path, '?'), ['login.php', 'logout.php', 'process_login.php', 'register.php'], true)) {
        return $path;
    }
    return $default;
}

/** The page being viewed now (file + query string), for coming back after login. */
function current_page(): string
{
    $page = basename($_SERVER['SCRIPT_NAME'] ?? 'start.php');
    $query = $_SERVER['QUERY_STRING'] ?? '';
    return $page . ($query !== '' ? '?' . $query : '');
}

/** Link to the sign-in page that returns to $next (default: the current page) afterwards. */
function login_url(?string $next = null, string $tab = 'login'): string
{
    $next = safe_return_path($next ?? current_page(), 'start.php');
    $query = ['next' => $next];
    if ($tab === 'register') {
        $query['tab'] = 'register';
    }
    return 'login.php?' . http_build_query($query);
}

/** Send guests to the sign-in page; they come back to this page after logging in. */
function require_login(?string $next = null): void
{
    if (!is_logged_in()) {
        header('Location: ' . login_url($next));
        exit;
    }
}
