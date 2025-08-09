<?php
require('../auth.php');
require('../DB.php');
// Start session for message display
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Receive and clean recipe_id
    $recipe_id = filter_input(INPUT_POST, 'recipe_id', FILTER_SANITIZE_NUMBER_INT);
    if (empty($recipe_id)) {
        $_SESSION['error'] = 'Invalid recipe ID.';
        header('Location: ../view/Recipes.php');
        exit();
    }
    // Query the recipe to be deleted to verify user permissions and get image path
    $query_check_ownership = "SELECT user_id, image_path FROM recipes WHERE recipe_id = ?";
    $stmt_check_ownership = mysqli_prepare($con, $query_check_ownership);
    mysqli_stmt_bind_param($stmt_check_ownership, 'i', $recipe_id);
    mysqli_stmt_execute($stmt_check_ownership);
    $result_check_ownership = mysqli_stmt_get_result($stmt_check_ownership);
    $recipe = mysqli_fetch_assoc($result_check_ownership);
    mysqli_stmt_close($stmt_check_ownership);
    
    // Fix: Check if recipe exists and if current user is the owner
    if (!$recipe) {
        $_SESSION['error'] = 'Recipe not found.';
        header('Location: ../view/Recipes.php');
        exit();
    }
    
    if ($recipe['user_id'] != $_SESSION['user_id']) {
        $_SESSION['error'] = 'You do not have permission to delete this recipe.';
        header('Location: ../view/Recipes.php');
        exit();
    }
    
    // Start a database transaction (although not strictly necessary in this simple example, it's a good practice for more complex delete operations)
    mysqli_begin_transaction($con);
    try {
        // Delete the associated image file if it exists
        if (!empty($recipe['image_path']) && file_exists('../' . $recipe['image_path'])) {
            unlink('../' . $recipe['image_path']);
        }
        
        // Delete recipe
        $query_delete_recipe = "DELETE FROM recipes WHERE recipe_id = ? AND user_id = ?";
        $stmt_delete_recipe = mysqli_prepare($con, $query_delete_recipe);
        mysqli_stmt_bind_param($stmt_delete_recipe, 'ii', $recipe_id, $_SESSION['user_id']);
        mysqli_stmt_execute($stmt_delete_recipe);
        if (mysqli_stmt_affected_rows($stmt_delete_recipe) > 0) {
            mysqli_commit($con);
            $_SESSION['message'] = 'Recipe successfully deleted!';
        } else {
            // Rollback transaction
            mysqli_rollback($con);
            $_SESSION['error'] = 'An error occurred while deleting the recipe. You may not have permission to delete this recipe.';
        }
        mysqli_stmt_close($stmt_delete_recipe);
    } catch (Exception $e) {
        // Rollback transaction
        mysqli_rollback($con);
        $_SESSION['error'] = 'Exception error while deleting recipe: ' . $e->getMessage();
    }
    header('Location: ../view/Recipes.php');
    exit();
} else {
    // If not a POST request, redirect to the recipe listing page
    header('Location: ../view/Recipes.php');
    exit();
}
?>