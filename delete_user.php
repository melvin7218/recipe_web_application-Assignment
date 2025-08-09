<?php
session_start();
include("DB.php");

// Only allow access if logged in and is admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    echo "<script>alert('Access denied. Admins only.'); window.location.href='login.php';</script>";
    exit();
}

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('Invalid user ID.'); window.location.href='manage_users.php';</script>";
    exit();
}

$userId = intval($_GET['id']);

// Prevent admin from deleting their own account
if ($_SESSION['user_id'] == $userId) {
    echo "<script>alert('You cannot delete your own admin account.'); window.location.href='manage_users.php';</script>";
    exit();
}

// Fetch user for log details
$getUser = $con->prepare("SELECT name FROM user WHERE ID = ?");
$getUser->bind_param("i", $userId);
$getUser->execute();
$getResult = $getUser->get_result();
$userRow = $getResult->fetch_assoc();
$getUser->close();

// Delete user
$stmt = $con->prepare("DELETE FROM user WHERE ID = ?");
$stmt->bind_param("i", $userId);
if ($stmt->execute()) {
    // Log the deletion
    $logStmt = $con->prepare("INSERT INTO logs (user_id, action, details) VALUES (?, 'Delete User', ?)");
    $logDetail = "Admin deleted user: " . $userRow['name'] . " (ID: $userId)";
    $adminId = 0;
    $logStmt->bind_param("is", $adminId, $logDetail);
    $logStmt->execute();
    $logStmt->close();

    echo "<script>alert('User deleted successfully.'); window.location.href='manage_users.php';</script>";
} else {
    echo "<script>alert('Error deleting user.'); window.location.href='manage_users.php';</script>";
}
$stmt->close();
?>
