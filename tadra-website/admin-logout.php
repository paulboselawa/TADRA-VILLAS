<?php

// Destroy admin session and redirect to home page

session_start();

// Remove all session variables
$_SESSION = [];

// Unset session variables and destroy session data
session_unset();
session_destroy();

// Destroy session cookie if present (safe checks)
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'] ?? '/',
        $params['domain'] ?? '',
        !empty($params['secure']),
        !empty($params['httponly'])
    );
}

// Prevent caching of the logout response
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Redirect back to site home (adjust to index.html if that is your homepage)
header('Location: index.html');
exit;