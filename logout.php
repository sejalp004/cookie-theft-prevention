<?php
// Secure session settings
ini_set('session.cookie_httponly', 1); 
ini_set('session.cookie_secure', 0);    // set to 1 if HTTPS
ini_set('session.use_only_cookies', 1);

session_start();

// Unset all session variables
session_unset();

// Destroy the session
session_destroy();

// Clear the session cookie securely
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], 
        $params["domain"], 
        $params["secure"], 
        $params["httponly"]
    );
}

// Redirect to login page
header("Location: login.php");
exit();
?>

