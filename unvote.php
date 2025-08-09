<?php
session_start();
include("DB.php"); // This file creates your MySQLi connection stored in $con

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "You must be logged in to unvote.";
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$recipe_id = isset($_POST['recipe_id']) ? $_POST['recipe_id'] : null;

// Validate recipe_id
if ($recipe_id === null || !is_numeric($recipe_id)) {
    $_SESSION['error_message'] = "Invalid recipe ID.";
    header("Location: competition.php");
    exit();
}

// Check if the user has voted for this recipe
$sql = "SELECT * FROM votes WHERE user_id = ? AND recipe_id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("ii", $user_id, $recipe_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['error_message'] = "You haven't voted for this recipe.";
    header("Location: competition.php");
    exit();
}

// Delete the vote
$sql = "DELETE FROM votes WHERE user_id = ? AND recipe_id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("ii", $user_id, $recipe_id);
if ($stmt->execute()) {
    // Log the unvote action
    $logStmt = $con->prepare("INSERT INTO logs (user_id, action, details) VALUES (?, 'Unvote', ?)");
    $logDetail = "User unvoted for recipe ID: $recipe_id";
    $logStmt->bind_param("is", $user_id, $logDetail);
    $logStmt->execute();
    $logStmt->close();

    $_SESSION['success_message'] = "Your vote has been removed!";
} else {
    $_SESSION['error_message'] = "Error removing vote. Please try again.";
}

header("Location: competition.php");
exit();
?>
