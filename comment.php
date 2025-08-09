<?php
session_start();
include("auth.php");  // Ensure you have authentication logic
include("DB.php"); // This file creates your MySQLi connection stored in $con

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Ensure recipe_id and comment are present
    if (!isset($_POST['recipe_id'], $_POST['comment']) || empty(trim($_POST['comment']))) {
        $_SESSION['error_message'] = "Please provide a comment.";
        header("Location: competition.php");
        exit();
    }

    // Basic sanitization of the comment
    $recipe_id = intval($_POST['recipe_id']);
    $comment = trim($_POST['comment']);
    $comment = htmlspecialchars($comment, ENT_QUOTES, 'UTF-8');

    // Ensure the user is logged in
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
        $_SESSION['error_message'] = "You must be logged in to comment.";
        header("Location: login.php");
        exit();
    }

    // Retrieve user details from the session
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];

    // Check if the recipe exists in the 'recipes' table
    $checkRecipeStmt = $con->prepare("SELECT COUNT(*) FROM recipes WHERE recipe_id = ?");
    $checkRecipeStmt->bind_param("i", $recipe_id);
    $checkRecipeStmt->execute();
    $checkRecipeResult = $checkRecipeStmt->get_result();
    $recipeExists = $checkRecipeResult->fetch_row()[0];

    // If the recipe does not exist, show an error message
    if ($recipeExists == 0) {
        $_SESSION['error_message'] = "Invalid Recipe ID.";
        header("Location: competition.php");
        exit();
    }

    // Insert the comment into the 'comments' table
    $stmt = $con->prepare("INSERT INTO comments (recipe_id, username, user_id, comment, created_at) 
                           VALUES (?, ?, ?, ?, NOW())");

    if ($stmt) {
        // Bind parameters: (int, string, int, string)
        $stmt->bind_param("isis", $recipe_id, $username, $user_id, $comment);

        // Execute the query
        if ($stmt->execute()) {
            // Log the comment submission
            $logStmt = $con->prepare("INSERT INTO logs (user_id, action, details) VALUES (?, 'Comment Submission', ?)");
            $logDetail = "Commented on recipe ID: $recipe_id";
            $logStmt->bind_param("is", $user_id, $logDetail);
            $logStmt->execute();
            $logStmt->close();

            // Set success message and redirect
            $_SESSION['success_message'] = "Comment submitted successfully.";
        } else {
            // If there is an issue executing the query
            $_SESSION['error_message'] = "Error submitting comment: " . $stmt->error;
        }
        $stmt->close();
    } else {
        // If there was an issue preparing the statement
        $_SESSION['error_message'] = "Error preparing statement: " . $con->error;
    }

    // Redirect to the competition page
    header("Location: competition.php");
    exit();
} else {
    // If not a POST request, redirect back to competition page
    header("Location: competition.php");
    exit();
}
?>
