<?php
session_start();
include("DB.php");

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "Unauthorized.";
    header("Location: myentry.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$recipe_id = $_POST['recipe_id'] ?? 0;

// Validate ownership
$check = $con->prepare("SELECT user_id FROM recipes WHERE recipe_id = ?");
$check->bind_param("i", $recipe_id);
$check->execute();
$owner = $check->get_result()->fetch_assoc();

if (!$owner || $owner['user_id'] != $user_id) {
    $_SESSION['error_message'] = "You do not have permission to update this recipe.";
    header("Location: ../client/myentry.php");
    exit();
}
// Check for duplicate title (excluding current recipe)
$checkTitle = $con->prepare("SELECT recipe_id FROM recipes WHERE title = ? AND recipe_id != ?");
$checkTitle->bind_param("si", $title, $recipe_id);
$checkTitle->execute();
$checkResult = $checkTitle->get_result();

if ($checkResult->num_rows > 0) {
    $_SESSION['error_message'] = "A recipe with this title already exists. Please choose another title.";
    header("Location: ../client/update_entry.php?id=$recipe_id");
    exit();
}
// Collect main recipe data
$title = $_POST['title'];
$description = $_POST['description'];
$cuisine_category = $_POST['cuisine_category'];
$meal_type = $_POST['meal_type'];
$prep_time = $_POST['prep_time'];
$prep_time_unit = $_POST['prep_time_unit'];
$cook_time = $_POST['cook_time'];
$cook_time_unit = $_POST['cook_time_unit'];
$servings = $_POST['servings'];
$notes = $_POST['notes'];

// Handle image upload
$image_path = null;
// Handle image upload
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);

    // Generate a unique name (e.g., recipe_1700000000.jpeg)
    $uniqueName = uniqid() . '.' . $ext;

    // Save path in DB format: images/recipes/filename.jpg
    $image_path = "images/recipes/" . $uniqueName;

    // Full path for moving the uploaded file
    $destination = __DIR__ . "/images/recipes/" . $uniqueName;

    // Make sure the folder exists
    if (!is_dir(__DIR__ . "/images/recipes")) {
        mkdir(__DIR__ . "/images/recipes", 0755, true);
    }

    // Move file
    move_uploaded_file($_FILES['image']['tmp_name'], $destination);

} else {
    // Keep existing image
    $imgRes = $con->prepare("SELECT image_path FROM recipes WHERE recipe_id = ?");
    $imgRes->bind_param("i", $recipe_id);
    $imgRes->execute();
    $imgPath = $imgRes->get_result()->fetch_assoc();
    $image_path = $imgPath['image_path'];
}

// Update recipe table
$sql = "UPDATE recipes SET 
    title=?, 
    description=?, 
    cuisine_category=?, 
    meal_type=?, 
    prep_time=?, 
    prep_time_unit=?, 
    cook_time=?, 
    cook_time_unit=?, 
    servings=?, 
    image_path=?, 
    notes=? 
WHERE recipe_id=?";

$update = $con->prepare($sql);
if (!$update) {
    die("SQL Prepare failed: " . $con->error);
}

$update->bind_param(
    "ssssississsi", 
    $title, $description, $cuisine_category, $meal_type, 
    $prep_time, $prep_time_unit, $cook_time, $cook_time_unit, 
    $servings, $image_path, $notes, $recipe_id
);

$update->execute();

// Delete existing ingredients and steps
$deleteIngredients = $con->prepare("DELETE FROM ingredients WHERE recipe_id = ?");
if (!$deleteIngredients) {
    die("Prepare failed (ingredients): " . $con->error);
}
$deleteIngredients->bind_param("i", $recipe_id);
$deleteIngredients->execute();
$deleteSteps = $con->prepare("DELETE FROM steps WHERE recipe_id = ?");
if (!$deleteSteps) {
    die("Prepare failed (steps): " . $con->error);
}
$deleteSteps->bind_param("i", $recipe_id);
$deleteSteps->execute();

// Insert new ingredients
if (!empty($_POST['ingredients'])) {
    $ingInsert = $con->prepare("INSERT INTO ingredients (recipe_id, name, quantity, unit) VALUES (?, ?, ?, ?)");
    foreach ($_POST['ingredients'] as $ingredient) {
        $name = $ingredient['name'];
        $quantity = $ingredient['quantity'];
        $unit = $ingredient['unit'];
        $ingInsert->bind_param("isds", $recipe_id, $name, $quantity, $unit);
        $ingInsert->execute();
    }
}

// Insert new steps
if (!empty($_POST['steps'])) {
    $stepInsert = $con->prepare("INSERT INTO steps (recipe_id, step_number, description) VALUES (?, ?, ?)");
    foreach ($_POST['steps'] as $i => $desc) {
        $step_number = $i + 1;
        $stepInsert->bind_param("iis", $recipe_id, $step_number, $desc);
        $stepInsert->execute();
    }
}

$_SESSION['success_message'] = "Recipe updated successfully.";
header("Location: myentry.php");
exit();
?>