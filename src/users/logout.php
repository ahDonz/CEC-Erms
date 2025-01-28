<?php 

session_start();
session_unset();  // Remove all session variables
session_destroy();  // Destroy the session

// Remove the session cookie if it exists
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');  // Expire the cookie
}

header("Location: router.php?page=login");  // Redirect to logout page (or login page)
exit();   // Ensure no further code is executed
