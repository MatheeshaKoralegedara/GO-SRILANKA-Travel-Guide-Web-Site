<?php
/*
 * Session, CSRF and login helpers. Include at the top of every PHP page:
 *     require_once __DIR__ . '/includes/security.php';
 */

require_once __DIR__ . '/config.php';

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

/** Text that must stay on one line (names, subjects): line breaks and other control characters become spaces. */
function single_line($value): string
{
    return trim(preg_replace('/[\x00-\x1F\x7F]+/u', ' ', (string) $value) ?? '');
}

/** URL of a local asset with a version number, so browsers reload it after it changes. */
function asset(string $path): string
{
    $file = __DIR__ . '/../' . $path;
    return $path . (is_file($file) ? '?v=' . filemtime($file) : '');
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

/** Start a signed-in session for a user row (id, username, email, role). */
function log_user_in(array $user): void
{
    // New session id at login, so an id set before login cannot be reused (session fixation).
    session_regenerate_id(true);
    unset($_SESSION['csrf_token']);

    $_SESSION['user_id']  = (int) $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email']    = $user['email'];
    $_SESSION['role']     = $user['role'] ?? 'user';
}

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

/** True when the signed-in user was an admin at login. Only for showing links: require_admin() checks the database. */
function is_admin(): bool
{
    return is_logged_in() && ($_SESSION['role'] ?? '') === 'admin';
}

/** Stop unless the signed-in user is an admin right now (checked in the database, so a removed admin is locked out at once). */
function require_admin(mysqli $conn): void
{
    require_login();

    $userId = (int) $_SESSION['user_id'];
    $stmt = $conn->prepare('SELECT role FROM users WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $role = $stmt->get_result()->fetch_column();
    $stmt->close();

    $_SESSION['role'] = $role ?: 'user';
    if ($role !== 'admin') {
        http_response_code(403);
        exit('This page is only for GO SRILANKA staff.');
    }
}

/**
 * Only allow returning to one of this site's own pages after login, e.g. "booknow.php?destination=Kandy"
 * or "admin/bookings.php". Anything else (other sites, "//evil.com", other folders) falls back to $default.
 */
function safe_return_path(?string $path, string $default = 'destination.php'): string
{
    if (is_string($path) && preg_match('/^(admin\/)?[A-Za-z0-9_-]+\.php(\?[^\s#]*)?$/', $path)
        && !in_array(strtok($path, '?'), ['login.php', 'logout.php', 'process_login.php', 'register.php'], true)) {
        return $path;
    }
    return $default;
}

/** The page being viewed now (path from the site root + query string), for coming back after login. */
function current_page(): string
{
    $script = $_SERVER['SCRIPT_NAME'] ?? 'start.php';
    $page   = basename($script);
    if (basename(dirname($script)) === 'admin') {
        $page = 'admin/' . $page;
    }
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

/** "../" on pages inside admin/, "" elsewhere: put it before links to the site's main pages. */
function root_prefix(): string
{
    return basename(dirname($_SERVER['SCRIPT_NAME'] ?? '')) === 'admin' ? '../' : '';
}

/** Send guests to the sign-in page; they come back to this page after logging in. */
function require_login(?string $next = null): void
{
    if (!is_logged_in()) {
        header('Location: ' . root_prefix() . login_url($next));
        exit;
    }
}
