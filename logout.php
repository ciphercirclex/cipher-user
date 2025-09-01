<?php
// logout.php
session_start();

// Enable error logging
error_log("[logout.php] Logout initiated for session ID: " . session_id() . ", user_id: " . ($_SESSION['user_id'] ?? 'Not set') . ", subaccount_id: " . ($_SESSION['subaccount_id'] ?? 'Not set'));

// Clear all session variables
$_SESSION = [];

// If a session cookie exists, delete it by setting an expired cookie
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
error_log("[logout.php] Session destroyed");

// Set a success message for display on the login page
$_SESSION['message'] = 'You have been logged out successfully.';

// Redirect to login page
header('Location: login.php');
exit;
?>