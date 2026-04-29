<?php
/**
 * Admin Authentication — The Laser Room Stratford
 * Include at the top of every admin page.
 */

require_once __DIR__ . '/../booking/config.php';

session_name(ADMIN_SESSION_NAME);
session_set_cookie_params([
    'lifetime' => ADMIN_SESSION_LIFETIME,
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();

// Regenerate session ID periodically to reduce fixation risk
if (!isset($_SESSION['created'])) {
    $_SESSION['created'] = time();
} elseif (time() - $_SESSION['created'] > 1800) {
    session_regenerate_id(true);
    $_SESSION['created'] = time();
}

/**
 * Redirect to login page if not authenticated.
 */
function require_admin(): void {
    if (empty($_SESSION['admin_logged_in'])) {
        header('Location: /manage/index.php');
        exit;
    }
}

/**
 * Return a shared PDO instance for admin use.
 */
function get_admin_db(): PDO {
    return get_db();
}

/**
 * Return (and lazily create) the CSRF token for this session.
 */
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Constant-time comparison of a submitted token against the session token.
 */
function verify_csrf(string $token): bool {
    return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
