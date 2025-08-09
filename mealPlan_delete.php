<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "recipe";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $plan_id = $_POST['plan_id'];
    $day_of_week = $_POST['day_of_week'];
    $meal_type = $_POST['meal_type'];
    $recipe_id = $_POST['recipe_id'];
    
    // Delete the specific meal from the database
    $stmt = $conn->prepare("DELETE FROM meal_plan_recipes 
                           WHERE plan_id = ? 
                           AND day_of_week = ? 
                           AND meal_type = ? 
                           AND recipe_id = ?");
    $stmt->bind_param("iisi", $plan_id, $day_of_week, $meal_type, $recipe_id);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = "Meal deleted successfully";
    } else {
        $_SESSION['error'] = "Error deleting meal: " . $conn->error;
    }
    
    // Redirect back to the meal plan page
    header("Location: mealPlan.php");
    exit;
} else {
    header("Location: mealPlan.php");
    exit;
}
?>