<?php
// logout.php

session_start();

// ✅ Clear authentication cookies
// setcookie('remember_me', '', time() - 3600, "/");
// setcookie('name', '', time() - 3600, "/");
// setcookie('password', '', time() - 3600, "/");

// ✅ Optional: Close DB connection
include("DB.php");
if (isset($con)) {
    $con->close();
}

// ✅ Unset session variables and destroy session
session_unset();
session_destroy();

// ✅ Redirect to login page with logout flag
header("Location: login.php?logout=1");
exit();
?>