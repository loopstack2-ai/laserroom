<?php
/**
 * Logout — The Laser Room Stratford Admin
 */

require_once __DIR__ . '/auth.php';

// Wipe session data and destroy the session
$_SESSION = [];

// Delete the session cookie
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();

header('Location: /manage/index.php');
exit;
