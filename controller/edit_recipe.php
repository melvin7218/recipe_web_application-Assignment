<?php
require('../auth.php');
require('../DB.php');

// Start session for message display
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Receive and sanitize recipe main information
    $recipe_id = filter_input(INPUT_POST, 'recipe_id', FILTER_SANITIZE_NUMBER_INT);
    $title = filter_input(INPUT_POST, 'title', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $cuisine_category = filter_input(INPUT_POST, 'cuisine_category', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $meal_type = filter_input(INPUT_POST, 'meal_type', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $prep_time = filter_input(INPUT_POST, 'prep_time', FILTER_SANITIZE_NUMBER_INT);
    $prep_time_unit = filter_input(INPUT_POST, 'prep_time_unit', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $cook_time = filter_input(INPUT_POST, 'cook_time', FILTER_SANITIZE_NUMBER_INT);
    $cook_time_unit = filter_input(INPUT_POST, 'cook_time_unit', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $servings = filter_input(INPUT_POST, 'servings', FILTER_SANITIZE_NUMBER_INT);
    $notes = filter_input(INPUT_POST, 'notes', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $old_image = filter_input(INPUT_POST, 'old_image', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

    // Validate required fields
    if (empty($title) || empty($cuisine_category) || !isset($_POST['ingredients']) || empty($_POST['ingredients'][0]['name']) || !isset($_POST['steps']) || empty($_POST['steps'][0])) {
        $_SESSION['error'] = 'Please fill in all required fields (recipe title, cuisine category, at least one ingredient and one step).';
        header('Location: ../view/edit_recipe.php?id=' . $recipe_id);
        exit();
    }

    // Check if the user is the owner of the recipe before proceeding
    $query_check_owner = "SELECT user_id FROM recipes WHERE recipe_id = ?";
    $stmt_check_owner = mysqli_prepare($con, $query_check_owner);
    mysqli_stmt_bind_param($stmt_check_owner, 'i', $recipe_id);
    mysqli_stmt_execute($stmt_check_owner);
    $result_check_owner = mysqli_stmt_get_result($stmt_check_owner);
    $recipe_owner = mysqli_fetch_assoc($result_check_owner);
    mysqli_stmt_close($stmt_check_owner);

    // Check if user is logged in and is the owner of the recipe
    if (!isset($_SESSION['user_id']) || !$recipe_owner || $recipe_owner['user_id'] != $_SESSION['user_id']) {
        $_SESSION['error'] = 'You do not have permission to edit this recipe.';
        header('Location: ../view/Recipes.php');
        exit();
    }

    $image_path = $old_image;
    // Process image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpg', 'image/jpeg', 'image/png', 'image/gif'];
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        $file_type = mime_content_type($_FILES['image']['tmp_name']);
        $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (!in_array($file_type, $allowed_types) || !in_array($file_ext, $allowed_extensions)) {
            $_SESSION['error'] = 'Only JPEG, PNG, or GIF image files are allowed.';
            header('Location: ../view/edit_recipe.php?id=' . $recipe_id);
            exit();
        }
    
        $uploadDir = '../images/recipes/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
    
        $filename = uniqid() . '_' . basename($_FILES['image']['name']);
        $destination = $uploadDir . $filename;
    
        if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
            $image_path = 'images/recipes/' . $filename;
            // Delete old image
            if (!empty($old_image) && file_exists('../' . $old_image)) {
                unlink('../' . $old_image);
            }
        } else {
            $_SESSION['error'] = 'Image upload failed.';
            header('Location: ../view/edit_recipe.php?id=' . $recipe_id);
            exit();
        }
    }
    

    // Start database transaction
    mysqli_begin_transaction($con);
    try {
        // Update recipe main information - removed the AND user_id = ?
        // condition since we already verified ownership
        $query_update_recipe = "UPDATE recipes SET title = ?, description = ?, cuisine_category = ?, meal_type = ?, prep_time = ?, prep_time_unit = ?, cook_time = ?, cook_time_unit = ?, servings = ?, image_path = ?, notes = ?, updated_at = NOW() WHERE recipe_id = ?";
        $stmt_update_recipe = mysqli_prepare($con, $query_update_recipe);
        mysqli_stmt_bind_param($stmt_update_recipe, 'ssssisisissi', $title, $description, $cuisine_category, $meal_type, $prep_time, $prep_time_unit, $cook_time, $cook_time_unit, $servings, $image_path, $notes, $recipe_id);
        mysqli_stmt_execute($stmt_update_recipe);
        // Don't check affected rows here since it might be 0 if no changes were made
        // Instead, proceed with the rest of the update since we've already verified ownership

        // Delete existing ingredients
        $query_delete_ingredients = "DELETE FROM ingredients WHERE recipe_id = ?";
        $stmt_delete_ingredients = mysqli_prepare($con, $query_delete_ingredients);
        mysqli_stmt_bind_param($stmt_delete_ingredients, 'i', $recipe_id);
        mysqli_stmt_execute($stmt_delete_ingredients);
        mysqli_stmt_close($stmt_delete_ingredients);

        // Insert new ingredients information
        if (isset($_POST['ingredients'])) {
            $query_insert_ingredient = "INSERT INTO ingredients (recipe_id, name, quantity, unit) VALUES (?, ?, ?, ?)";
            $stmt_insert_ingredient = mysqli_prepare($con, $query_insert_ingredient);
            foreach ($_POST['ingredients'] as $ingredient) {
                $ingredient_name = filter_var($ingredient['name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
                $ingredient_quantity = filter_var($ingredient['quantity'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                $ingredient_unit = filter_var($ingredient['unit'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
                if (!empty($ingredient_name)) {
                    mysqli_stmt_bind_param($stmt_insert_ingredient, 'isds', $recipe_id, $ingredient_name, $ingredient_quantity, $ingredient_unit);
                    mysqli_stmt_execute($stmt_insert_ingredient);
                }
            }
            mysqli_stmt_close($stmt_insert_ingredient);
        }

        // Delete existing steps
        $query_delete_steps = "DELETE FROM steps WHERE recipe_id = ?";
        $stmt_delete_steps = mysqli_prepare($con, $query_delete_steps);
        mysqli_stmt_bind_param($stmt_delete_steps, 'i', $recipe_id);
        mysqli_stmt_execute($stmt_delete_steps);
        mysqli_stmt_close($stmt_delete_steps);

        // Insert new step information
        if (isset($_POST['steps'])) {
            $query_insert_step = "INSERT INTO steps (recipe_id, step_number, description) VALUES (?, ?, ?)";
            $stmt_insert_step = mysqli_prepare($con, $query_insert_step);
            $step_number = 1;
            foreach ($_POST['steps'] as $step) {
                $step_description = filter_var($step, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
                if (!empty($step_description)) {
                    mysqli_stmt_bind_param($stmt_insert_step, 'iis', $recipe_id, $step_number, $step_description);
                    mysqli_stmt_execute($stmt_insert_step);
                    $step_number++;
                }
            }
            mysqli_stmt_close($stmt_insert_step);
        }

        // Close the update recipe statement
        mysqli_stmt_close($stmt_update_recipe);
        // Commit transaction
        mysqli_commit($con);
        $_SESSION['message'] = 'Recipe has been successfully updated!';
        header('Location: ../view/recipe_detail.php?id=' . $recipe_id);
        exit();

    } catch (Exception $e) {
        // Rollback transaction
        mysqli_rollback($con);
        $_SESSION['error'] = 'An error occurred while updating the recipe: ' . $e->getMessage();
        header('Location: ../view/edit_recipe.php?id=' . $recipe_id);
        exit();
    }
} else {
    // If not a POST request, redirect back to edit recipe page
    $_SESSION['error'] = 'Invalid request method.';
    header('Location: ../view/Recipes.php');
    exit();
}
?>