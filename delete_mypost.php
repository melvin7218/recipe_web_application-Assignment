<?php
session_start();
include("DB.php");

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please log in first.'); window.location.href='login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['post_id'])) {
    die("Post ID is required.");
}

$post_id = (int)$_GET['post_id'];

// Fetch post title for logs
$getTitleStmt = $con->prepare("SELECT id, post_title FROM post WHERE id = ?");
$getTitleStmt->bind_param("i", $post_id);
$getTitleStmt->execute();
$titleResult = $getTitleStmt->get_result();
$postData = $titleResult->fetch_assoc();
$getTitleStmt->close();

if (!$postData) {
    echo "<script>alert('Post not found.'); window.location.href='mypage.php';</script>";
    exit();
}

// Begin transaction (optional but safer)
$con->begin_transaction();

try {
    // Delete related comments
    $deleteCommentsStmt = $con->prepare("DELETE FROM comment WHERE post_id = ?");
    $deleteCommentsStmt->bind_param("i", $post_id);
    $deleteCommentsStmt->execute();
    $deleteCommentsStmt->close();

    // Delete related reports
    $deleteReportStmt = $con->prepare("DELETE FROM report WHERE post_id = ?");
    $deleteReportStmt->bind_param("i", $post_id);
    $deleteReportStmt->execute();
    $deleteReportStmt->close();

    // Delete the post itself
    $deletePostStmt = $con->prepare("DELETE FROM post WHERE id = ?");
    $deletePostStmt->bind_param("i", $post_id);
    $deletePostStmt->execute();
    $deletePostStmt->close();

    // Log the action
    $logStmt = $con->prepare("INSERT INTO logs (user_id, action, details) VALUES (?, 'Delete Post', ?)");
    $logDetail = "User deleted post: " . $postData['post_title'] . " (ID: $post_id)";
    $logStmt->bind_param("is", $user_id, $logDetail);
    $logStmt->execute();
    $logStmt->close();

    // Commit if all is successful
    $con->commit();

    echo "<script>alert('Post and its comments deleted successfully.'); window.location.href='mypage.php';</script>";

} catch (Exception $e) {
    $con->rollback();
    error_log("Failed to delete post ID $post_id: " . $e->getMessage());
    echo "<script>alert('An error occurred. Please try again.'); window.location.href='mypage.php';</script>";
}
?>
