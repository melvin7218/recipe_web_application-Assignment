<?php
session_start();
include("DB.php"); // Ensure this file creates your MySQLi connection stored in $con

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "You must be logged in to vote.";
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

// Check if user has already voted for any recipe
$sql = "SELECT * FROM votes WHERE user_id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $_SESSION['error_message'] = "You have already voted!";
    header("Location: competition.php");
    exit();
}

// Record the vote if user hasn't voted yet
$sql = "INSERT INTO votes (user_id, recipe_id, vote_time) VALUES (?, ?, NOW())";
$stmt = $con->prepare($sql);
$stmt->bind_param("ii", $user_id, $recipe_id);

if ($stmt->execute()) {
    // Log the vote action
    $logStmt = $con->prepare("INSERT INTO logs (user_id, action, details) VALUES (?, 'Vote', ?)");
    $logDetail = "User voted for recipe ID: $recipe_id";
    $logStmt->bind_param("is", $user_id, $logDetail);
    $logStmt->execute();
    $logStmt->close();

    // Set success message and redirect
    $_SESSION['success_message'] = "Your vote has been recorded!";
} else {
    // If there was an issue with recording the vote
    $_SESSION['error_message'] = "Error recording vote. Please try again.";
}

// Redirect back to the competition page
header("Location: competition.php");
exit();
?>