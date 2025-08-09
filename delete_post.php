<?php
session_start();
include("DB.php");

// Ensure only admins can access
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    echo "<script>alert('Access denied. Admins only.'); window.location.href='login.php';</script>";
    exit();
}

// Ensure post ID is provided and valid
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('Invalid post ID.'); window.location.href='manage_community.php';</script>";
    exit();
}

$post_id = (int)$_GET['id'];

// Get post title for logging
$getTitleStmt = $con->prepare("SELECT post_title FROM post WHERE ID = ?");
$getTitleStmt->bind_param("i", $post_id);
$getTitleStmt->execute();
$titleResult = $getTitleStmt->get_result();
$postData = $titleResult->fetch_assoc();
$getTitleStmt->close();

if (!$postData) {
    echo "<script>alert('Post not found.'); window.location.href='manage_community.php';</script>";
    exit();
}

// Step 1: Delete comments related to the post
$deleteCommentsStmt = $con->prepare("DELETE FROM comment WHERE post_id = ?");
$deleteCommentsStmt->bind_param("i", $post_id);
$deleteCommentsStmt->execute();
$deleteCommentsStmt->close();

//Step 2:Delete report related to the post
$deleteReportStmt = $con->prepare("DELETE FROM report WHERE post_id = ?");
$deleteReportStmt->bind_param("i", $post_id);
$deleteReportStmt->execute();
$deleteReportStmt->close();


// Step 2: Delete the post
$stmt = $con->prepare("DELETE FROM post WHERE ID = ?");
$stmt->bind_param("i", $post_id);

if ($stmt->execute()) {
    // Step 3: Log the deletion as Admin (user_id = 0)
    $logStmt = $con->prepare("INSERT INTO logs (user_id, action, details) VALUES (?, 'Delete Post', ?)");
    $adminId = 0;
    $logDetail = "Admin deleted post: " . $postData['post_title'] . " (ID: $post_id)";
    $logStmt->bind_param("is", $adminId, $logDetail);
    $logStmt->execute();
    $logStmt->close();

    echo "<script>alert('Post and its comments deleted successfully.'); window.location.href='manage_community.php';</script>";
} else {
    echo "<script>alert('Failed to delete post.'); window.location.href='manage_community.php';</script>";
}
$stmt->close();
?>
