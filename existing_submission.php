<?php
session_start();
include("DB.php");  // Include the database connection

// Start session for message display
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check database connection
if (mysqli_connect_errno()) {
    die("Database connection failed: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if recipe_id is provided from the modal
    if (isset($_POST['recipe_id']) && !empty($_POST['recipe_id'])) {
        // Get the recipe_id from the POST request
        $recipe_id = $_POST['recipe_id'];
        $user_id = $_SESSION['user_id']; // Current user ID

        // Check if the recipe exists and belongs to the current user
        $query = "SELECT recipe_id FROM recipes WHERE recipe_id = ? AND user_id = ?";
        $stmt = $con->prepare($query);
        $stmt->bind_param("ii", $recipe_id, $user_id);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            // The recipe exists for the logged-in user, now submit it for the competition
            $insertQuery = "INSERT INTO contest_participants (user_id, recipe_id, submission_date) 
                            VALUES (?, ?, NOW())";
            $insertStmt = $con->prepare($insertQuery);
            $insertStmt->bind_param("ii", $user_id, $recipe_id);

            if ($insertStmt->execute()) {
                $_SESSION['message'] = "Recipe successfully submitted for the competition!";
            } else {
                $_SESSION['error'] = "Failed to submit the recipe for the competition.";
            }
        } else {
            $_SESSION['error'] = "Invalid recipe selection or the recipe does not belong to you.";
        }
        // Redirect to recipeform.php after submission
        header('Location: recipeform.php');
        exit();
    } else {
        $_SESSION['error'] = "Please select a valid recipe to submit.";
        // Redirect to recipeform.php after error
        header('Location: recipeform.php');
        exit();
    }
}
?>
