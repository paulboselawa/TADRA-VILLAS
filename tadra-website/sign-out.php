<?php
session_start();

// Unset all session variables
$_SESSION = [];

// If you want to kill the session entirely, delete the session cookie too
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Destroy the session
session_destroy();

// Clear any custom cookies (like is_admin, if you’re using it)
if (isset($_COOKIE['is_admin'])) {
    setcookie("is_admin", "", time() - 3600, "/");
}

// Redirect to home
header("Location: index.php");
exit;
