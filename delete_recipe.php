<?php
session_start();
include("DB.php");

// Ensure only admins can access
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    echo "<script>alert('Access denied. Admins only.'); window.location.href='login.php';</script>";
    exit();
}

// Ensure ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('Invalid recipe ID.'); window.location.href='manage_recipe.php';</script>";
    exit();
}

$recipe_id = (int)$_GET['id'];

// Get recipe title for log
$getTitleStmt = $con->prepare("SELECT recipe_title FROM recipe WHERE ID = ?");
$getTitleStmt->bind_param("i", $recipe_id);
$getTitleStmt->execute();
$titleResult = $getTitleStmt->get_result();
$recipeData = $titleResult->fetch_assoc();
$getTitleStmt->close();

if (!$recipeData) {
    echo "<script>alert('Recipe not found.'); window.location.href='manage_recipe.php';</script>";
    exit();
}

// Delete the recipe
$stmt = $con->prepare("DELETE FROM recipe WHERE ID = ?");
$stmt->bind_param("i", $recipe_id);

if ($stmt->execute()) {
    // Log the deletion as Admin (user_id = 0)
    $logStmt = $con->prepare("INSERT INTO logs (user_id, action, details) VALUES (?, 'Delete Recipe', ?)");
    $adminId = 0;
    $logDetail = "Admin deleted recipe: " . $recipeData['recipe_title'] . " (ID: $recipe_id)";
    $logStmt->bind_param("is", $adminId, $logDetail);
    $logStmt->execute();
    $logStmt->close();

    echo "<script>alert('Recipe deleted successfully.'); window.location.href='manage_recipe.php';</script>";
} else {
    echo "<script>alert('Failed to delete recipe.'); window.location.href='manage_recipe.php';</script>";
}
$stmt->close();
?>