<?php
// edit_recipe.php
session_start();
include("DB.php");

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    echo "<script>alert('Access denied. Admins only.'); window.location.href='login.php';</script>";
    exit();
}

if (!isset($_GET['id'])) {
    die("Recipe ID is required.");
}

$recipe_id = (int)$_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['recipe_title'];
    $food = $_POST['food_name'];

    // Clean and preserve steps as one per line
    $step_lines = explode("\n", trim($_POST['steps']));
    $cleaned_steps = array_map('trim', $step_lines);
    $steps = implode("\n", array_filter($cleaned_steps));

    // Clean and preserve ingredients as one per line
    $ingredient_lines = explode("\n", trim($_POST['ingredients']));
    $cleaned_ingredients = array_map('trim', $ingredient_lines);
    $ingredients = implode("\n", array_filter($cleaned_ingredients));

    $stmt = $con->prepare("UPDATE recipe SET recipe_title=?, food_name=?, steps=?, ingredients=? WHERE ID=?");
    $stmt->bind_param("ssssi", $title, $food, $steps, $ingredients, $recipe_id);

    if ($stmt->execute()) {
        // Log the update as Admin (user_id = 0)
        $logStmt = $con->prepare("INSERT INTO logs (user_id, action, details) VALUES (?, 'Edit Recipe', ?)");
        $adminId = 0;
        $logDetail = "Admin edited recipe: $title (ID: $recipe_id)";
        $logStmt->bind_param("is", $adminId, $logDetail);
        $logStmt->execute();
        $logStmt->close();

        echo "<script>alert('Recipe updated successfully.'); window.location.href='manage_recipe.php';</script>";
    } else {
        echo "<script>alert('Failed to update recipe.');</script>";
    }
    $stmt->close();
    exit();
}

$stmt = $con->prepare("SELECT * FROM recipe WHERE ID = ?");
$stmt->bind_param("i", $recipe_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Recipe not found.");
}

$recipe = $result->fetch_assoc();
$stmt->close();

$ingredient_lines = implode("\n", array_map('trim', preg_split("/,\s*/", trim($recipe['ingredients']))));
$step_lines = trim($recipe['steps']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Recipe</title>
    <style>
        body { font-family: Arial; background: #f9f9f9; padding: 20px; }
        form { background: white; padding: 20px; border-radius: 10px; max-width: 600px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; }
        button, .back-btn { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; text-align: center; display: inline-block; }
        button:hover, .back-btn:hover { background: #0056b3; }
        .back-container { text-align: center; margin-top: 20px; }
    </style>
</head>
<body>
<h2 style="text-align:center">Edit Recipe</h2>
<form method="POST">
    <label>Recipe Title:</label>
    <input type="text" name="recipe_title" value="<?= htmlspecialchars($recipe['recipe_title']) ?>" required>

    <label>Food Name:</label>
    <input type="text" name="food_name" value="<?= htmlspecialchars($recipe['food_name']) ?>" required>

    <label>Steps (one per line):</label>
    <textarea name="steps" required><?= htmlspecialchars($step_lines) ?></textarea>

    <label>Ingredients (one per line):</label>
    <textarea name="ingredients" required><?= htmlspecialchars($ingredient_lines) ?></textarea>

    <button type="submit">Update Recipe</button>
</form>

<div class="back-container">
    <a href="manage_recipe.php" class="back-btn">&larr; Back to Dashboard</a>
</div>
</body>
</html>