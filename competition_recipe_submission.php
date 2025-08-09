<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require('auth.php');
require('DB.php'); // Database connection

// Start session for message display
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check database connection
if (mysqli_connect_errno()) {
    die("Database connection failed: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Receive and clean recipe main information
    $user_id = $_SESSION['user_id'];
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
// 🔍 Check for duplicate title by the same user
$checkDup = $con->prepare("SELECT recipe_id FROM recipes WHERE user_id = ? AND title = ?");
$checkDup->bind_param("is", $user_id, $title);
$checkDup->execute();
$dupResult = $checkDup->get_result();

if ($dupResult->num_rows > 0) {
    $_SESSION['error'] = "You already have a recipe titled '$title'. Please choose a different title.";
    header('Location: recipeform.php');
    exit();
}
$checkDup->close();
    // Validate required fields
    if (empty($title) || empty($cuisine_category) || !isset($_POST['ingredients']) || empty($_POST['ingredients'][0]['name']) || !isset($_POST['steps']) || empty($_POST['steps'][0])) {
        $_SESSION['error'] = 'Please fill in all required fields (Recipe title, cuisine category, at least one ingredient, and one step).';
        header('Location: recipeform.php');
        exit();
    }

    // Handle image upload
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        // Check file type
        $allowed_types = ['image/jpg', 'image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($_FILES['image']['type'], $allowed_types)) {
            $_SESSION['error'] = 'Only JPG, JPEG, PNG, or GIF image files are allowed.';
            header('Location: recipeform.php');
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
        } else {
            $_SESSION['error'] = 'Image upload failed.';
            header('Location: recipeform.php');
            exit();
        }
    }

    // Start database transaction
    mysqli_begin_transaction($con);
    $recipe_id = null;

    try {
        // Insert recipe data into the 'recipes' table
        $query_insert_recipe = "INSERT INTO recipes (user_id, title, description, cuisine_category, meal_type, prep_time, prep_time_unit, cook_time, cook_time_unit, servings, image_path, notes) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt_insert_recipe = mysqli_prepare($con, $query_insert_recipe);
        
        if (!$stmt_insert_recipe) {
            echo "Prepare failed: (" . mysqli_errno($con) . ") " . mysqli_error($con);
            mysqli_rollback($con);
            exit();
        }
        
        mysqli_stmt_bind_param($stmt_insert_recipe, 'issssissiiss', 
            $user_id, $title, $description, $cuisine_category, $meal_type, 
            $prep_time, $prep_time_unit, $cook_time, $cook_time_unit, 
            $servings, $image_path, $notes);
            
        mysqli_stmt_execute($stmt_insert_recipe);
        
        if (mysqli_stmt_error($stmt_insert_recipe)) {
            echo "Execute failed: (" . mysqli_stmt_errno($stmt_insert_recipe) . ") " . mysqli_stmt_error($stmt_insert_recipe);
            mysqli_rollback($con);
            exit();
        }

        if (mysqli_stmt_affected_rows($stmt_insert_recipe) > 0) {
            $recipe_id = mysqli_insert_id($con); // Get the new recipe ID

            // Insert ingredient information
            if (isset($_POST['ingredients'])) {
                $query_insert_ingredient = "INSERT INTO ingredients (recipe_id, name, quantity, unit) VALUES (?, ?, ?, ?)";
                $stmt_insert_ingredient = mysqli_prepare($con, $query_insert_ingredient);
                if (!$stmt_insert_ingredient) {
                    echo "Prepare ingredient statement failed: (" . mysqli_errno($con) . ") " . mysqli_error($con);
                    mysqli_rollback($con);
                    exit();
                }
                
                foreach ($_POST['ingredients'] as $ingredient) {
                    $ingredient_name = filter_var($ingredient['name'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
                    $ingredient_quantity = filter_var($ingredient['quantity'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                    $ingredient_unit = filter_var($ingredient['unit'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
                    if (!empty($ingredient_name)) {
                        mysqli_stmt_bind_param($stmt_insert_ingredient, 'isds', $recipe_id, $ingredient_name, $ingredient_quantity, $ingredient_unit);
                        mysqli_stmt_execute($stmt_insert_ingredient);
                        
                        if (mysqli_stmt_error($stmt_insert_ingredient)) {
                            echo "Execute ingredient insert failed: (" . mysqli_stmt_errno($stmt_insert_ingredient) . ") " . mysqli_stmt_error($stmt_insert_ingredient);
                            mysqli_rollback($con);
                            exit();
                        }
                    }
                }
                mysqli_stmt_close($stmt_insert_ingredient);
            }

            // Insert step information
            if (isset($_POST['steps'])) {
                $query_insert_step = "INSERT INTO steps (recipe_id, step_number, description) VALUES (?, ?, ?)";
                $stmt_insert_step = mysqli_prepare($con, $query_insert_step);
                if (!$stmt_insert_step) {
                    echo "Prepare step statement failed: (" . mysqli_errno($con) . ") " . mysqli_error($con);
                    mysqli_rollback($con);
                    exit();
                }
                
                $step_number = 1;
                foreach ($_POST['steps'] as $step) {
                    $step_description = filter_var($step, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
                    if (!empty($step_description)) {
                        mysqli_stmt_bind_param($stmt_insert_step, 'iis', $recipe_id, $step_number, $step_description);
                        mysqli_stmt_execute($stmt_insert_step);
                        
                        if (mysqli_stmt_error($stmt_insert_step)) {
                            echo "Execute step insert failed: (" . mysqli_stmt_errno($stmt_insert_step) . ") " . mysqli_stmt_error($stmt_insert_step);
                            mysqli_rollback($con);
                            exit();
                        }
                        
                        $step_number++;
                    }
                }
                mysqli_stmt_close($stmt_insert_step);
            }

            // Insert into competition_participants table
            $competitionStmt = $con->prepare("INSERT INTO contest_participants (user_id, recipe_id, submission_date) VALUES (?, ?, NOW())");
            $competitionStmt->bind_param("ii", $user_id, $recipe_id);
            $competitionStmt->execute();

            // Commit transaction
            mysqli_commit($con);
            $_SESSION['message'] = 'Recipe successfully saved and submitted for the competition!';
            header('Location: recipeform.php');
            exit();
        } else {
            // Rollback transaction
            mysqli_rollback($con);
            $_SESSION['error'] = 'An error occurred while saving the recipe.';
            header('Location: recipeform.php');
            exit();
        }

        mysqli_stmt_close($stmt_insert_recipe);

    } catch (Exception $e) {
        // Rollback transaction
        mysqli_rollback($con);
        $_SESSION['error'] = 'An exception error occurred while saving the recipe: ' . $e->getMessage();
        header('Location: recipeform.php');
        exit();
    }
} else {
    // If not a POST request, redirect back to the competition page
    header('Location: competition.php');
    exit();
}
?>
