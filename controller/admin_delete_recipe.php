<?php
// Start session FIRST to access session variables
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only allow access if logged in as admin
// This check MUST come after session_start()
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    // Don't echo JavaScript here, it might not execute reliably before header redirect.
    // Set an error message and redirect.
    $_SESSION['error'] = 'Access denied. Admins only.';
    // Redirect to login page or admin dashboard if appropriate
    header('Location: ../login.php'); // Redirect to login if not admin
    exit();
}

// Require DB connection AFTER authentication check
require('../DB.php'); // Database connection

// Check if it's a POST request [cite: 2]
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get and sanitize recipe_id [cite: 2]
    $recipe_id = filter_input(INPUT_POST, 'recipe_id', FILTER_SANITIZE_NUMBER_INT);

    // Validate recipe_id [cite: 3]
    if (empty($recipe_id)) {
        $_SESSION['error'] = 'Invalid recipe ID provided.';
        header('Location: ../view/admin_recipes.php'); // Redirect back to admin page
        exit();
    }

    // Get image path BEFORE deleting the recipe record [cite: 4]
    $query_get_image = "SELECT image_path FROM recipes WHERE recipe_id = ?";
    $stmt_get_image = mysqli_prepare($con, $query_get_image);
    mysqli_stmt_bind_param($stmt_get_image, 'i', $recipe_id);
    mysqli_stmt_execute($stmt_get_image);
    $result_get_image = mysqli_stmt_get_result($stmt_get_image);
    $recipe_data = mysqli_fetch_assoc($result_get_image);
    mysqli_stmt_close($stmt_get_image);

    // If recipe doesn't exist, stop hereadapted
    if (!$recipe_data) {
         $_SESSION['error'] = 'Recipe not found.';
         header('Location: ../view/admin_recipes.php');
         exit();
    }

    $image_path_to_delete = $recipe_data['image_path'];

    // Use a transaction for safety [cite: 8] adapted
    mysqli_begin_transaction($con);

    try {
        // Delete the recipe (Removed user_id check)adapted
        $query_delete_recipe = "DELETE FROM recipes WHERE recipe_id = ?";
        $stmt_delete_recipe = mysqli_prepare($con, $query_delete_recipe);
        mysqli_stmt_bind_param($stmt_delete_recipe, 'i', $recipe_id); // Only bind recipe_id
        mysqli_stmt_execute($stmt_delete_recipe);

        // Check if deletion was successful
        if (mysqli_stmt_affected_rows($stmt_delete_recipe) > 0) {
            // If deletion successful, try to delete the image file [cite: 9]
            if (!empty($image_path_to_delete) && file_exists('../' . $image_path_to_delete)) {
                // Add error suppression for unlink in case of permission issues, but log them ideally
                @unlink('../' . $image_path_to_delete);
            }
            mysqli_commit($con); // Commit transaction [cite: 11]
            $_SESSION['message'] = 'Recipe successfully deleted by admin!'; // Updated message [cite: 12]
        } else {
            // If no rows affected, maybe the recipe was already deleted or ID was wrong
            mysqli_rollback($con); // Rollback [cite: 12]
            $_SESSION['error'] = 'Could not delete recipe. It might have already been removed or the ID is incorrect.'; // More specific error [cite: 13] adapted
        }
        mysqli_stmt_close($stmt_delete_recipe); // [cite: 14]

    } catch (mysqli_sql_exception $e) { // Catch specific DB exceptions
        mysqli_rollback($con); // Rollback on exception [cite: 15] adapted
        error_log("Admin recipe delete DB error: " . $e->getMessage()); // Log detailed error
        $_SESSION['error'] = 'A database error occurred while deleting the recipe.'; // User-friendly error
    } catch (Exception $e) { // Catch other general exceptions
         mysqli_rollback($con); // Rollback on exception
         error_log("Admin recipe delete general error: " . $e->getMessage());
         $_SESSION['error'] = 'An unexpected error occurred while deleting the recipe.'; // [cite: 15] adapted
    }

    // Redirect back to the admin recipes page
    header('Location: ../view/admin_recipes.php');
    exit();

} else {
    // If not a POST request, redirect away
     $_SESSION['error'] = 'Invalid request method.';
    header('Location: ../view/admin_recipes.php');
    exit();
}
?>