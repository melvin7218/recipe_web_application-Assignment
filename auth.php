<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Set session timeout duration (in seconds)
$timeout_duration = 60;  // Adjust to your desired duration

// If the user is not logged in, redirect to login page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Check if the session has expired based on the last activity timestamp
if (isset($_SESSION['last_timestamp']) && (time() - $_SESSION['last_timestamp']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header("Location: login.php?session_expired=1");
    exit();
} else {
    // Refresh session: regenerate session ID and update timestamp
    session_regenerate_id(true);
    $_SESSION['last_timestamp'] = time();
}
?>