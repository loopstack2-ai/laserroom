<?php
/**
 * Client Authentication — The Laser Room Stratford
 * Include at the top of every client-facing PHP page.
 */

require_once __DIR__ . '/../booking/config.php';

define('CLIENT_SESSION_NAME',     'tlr_client_sess');
define('CLIENT_SESSION_LIFETIME', 604800); // 7 days

/**
 * Start (or resume) the client session.
 * Safe to call multiple times — checks session_status() first.
 */
function start_client_session(): void {
    if (session_status() !== PHP_SESSION_NONE) return;

    session_name(CLIENT_SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => CLIENT_SESSION_LIFETIME,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();

    // Regenerate session ID hourly to reduce fixation risk
    if (!isset($_SESSION['client_created'])) {
        $_SESSION['client_created'] = time();
    } elseif (time() - $_SESSION['client_created'] > 3600) {
        session_regenerate_id(true);
        $_SESSION['client_created'] = time();
    }
}

/**
 * Return true if a client is currently signed in.
 */
function client_logged_in(): bool {
    start_client_session();
    return !empty($_SESSION['client_id']);
}

/**
 * Return the current client's data array, or null if not signed in.
 */
function get_client(): ?array {
    if (!client_logged_in()) return null;
    return [
        'id'         => $_SESSION['client_id'],
        'first_name' => $_SESSION['client_first_name'] ?? '',
        'last_name'  => $_SESSION['client_last_name']  ?? '',
        'email'      => $_SESSION['client_email']      ?? '',
        'phone'      => $_SESSION['client_phone']      ?? '',
    ];
}

/**
 * Write client data into the session (call after verifying credentials).
 */
function login_client(array $row): void {
    start_client_session();
    session_regenerate_id(true);
    $_SESSION['client_created']    = time();
    $_SESSION['client_id']         = (int) $row['id'];
    $_SESSION['client_first_name'] = $row['first_name'];
    $_SESSION['client_last_name']  = $row['last_name'];
    $_SESSION['client_email']      = $row['email'];
    $_SESSION['client_phone']      = $row['phone'];
}

/**
 * Destroy the client session.
 */
function logout_client(): void {
    start_client_session();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/**
 * Redirect to login page if not signed in.
 * Optionally passes a ?next= URL for post-login redirect.
 */
function require_client_login(string $next = ''): void {
    if (!client_logged_in()) {
        $url = '/client/login.php';
        if ($next) $url .= '?next=' . urlencode($next);
        header('Location: ' . $url);
        exit;
    }
}

/**
 * Return (and lazily create) a CSRF token for the client session.
 */
function client_csrf_token(): string {
    start_client_session();
    if (empty($_SESSION['client_csrf'])) {
        $_SESSION['client_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['client_csrf'];
}

/**
 * Constant-time comparison of a submitted CSRF token.
 */
function verify_client_csrf(string $token): bool {
    start_client_session();
    return !empty($_SESSION['client_csrf']) && hash_equals($_SESSION['client_csrf'], $token);
}
