<?php
/**
 * Admin Session Authentication (admin/auth.php)
 * Restricts access to admin dashboard files to logged-in users only.
 */

if (session_status() === PHP_SESSION_NONE) {
    // Enable secure session cookie settings
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    
    session_start();
}

/**
 * Checks if the admin is logged in. If not, redirects to the login page.
 */
function check_auth() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header("Location: index.php");
        exit;
    }
}
?>
