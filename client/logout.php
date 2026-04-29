<?php
/**
 * logout.php — Sign out and redirect.
 */

require_once __DIR__ . '/auth.php';
start_client_session();
logout_client();

$next = trim($_GET['next'] ?? '');
// Only allow redirecting to same-site paths
$redirect = ($next && preg_match('#^/#', $next)) ? $next : '/';
header('Location: ' . $redirect);
exit;
