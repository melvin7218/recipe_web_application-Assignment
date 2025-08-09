<?php
session_start();
require('auth.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$servername = "127.0.0.1";
$username = "root"; // Change to your MySQL username
$password = ""; // Change to your MySQL password
$dbname = "recipe";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $source_week = $_POST['source_week'];
    $target_week = $_POST['target_week'];
    
    // Check if source and target are different
    if ($source_week == $target_week) {
        $_SESSION['error'] = "Cannot copy to the same week";
        header("Location: mealPlan.php?week=$target_week");
        exit;
    }
    
    // Get source meal plan
    $source_plan_query = $conn->prepare("SELECT plan_id FROM meal_plans WHERE user_id = ? AND week_start_date = ?");
    $source_plan_query->bind_param("is", $user_id, $source_week);
    $source_plan_query->execute();
    $source_plan_result = $source_plan_query->get_result();
    $source_plan = $source_plan_result->fetch_assoc();
    
    if (!$source_plan) {
        $_SESSION['error'] = "Source week not found";
        header("Location: mealPlan.php?week=$target_week");
        exit;
    }
    
    // Check if source week has complete meal plan (7 days × 3 meals = 21 meals)
    $meal_count_query = $conn->prepare("
        SELECT COUNT(*) as meal_count 
        FROM meal_plan_recipes 
        WHERE plan_id = ?
    ");
    $meal_count_query->bind_param("i", $source_plan['plan_id']);
    $meal_count_query->execute();
    $meal_count_result = $meal_count_query->get_result();
    $meal_count = $meal_count_result->fetch_assoc()['meal_count'];
    
    // Expected number of meals for a complete week (7 days × 3 meals)
    $expected_meals = 21;
    
    if ($meal_count < $expected_meals) {
        $_SESSION['error'] = "Cannot copy - the source week must have all meals planned (breakfast, lunch, and dinner for each day)";
        header("Location: mealPlan.php?week=$target_week");
        exit;
    }
    
    // Get or create target meal plan
    $target_plan_query = $conn->prepare("SELECT plan_id FROM meal_plans WHERE user_id = ? AND week_start_date = ?");
    $target_plan_query->bind_param("is", $user_id, $target_week);
    $target_plan_query->execute();
    $target_plan_result = $target_plan_query->get_result();
    $target_plan = $target_plan_result->fetch_assoc();
    
    if (!$target_plan) {
        $insert_plan = $conn->prepare("INSERT INTO meal_plans (user_id, week_start_date) VALUES (?, ?)");
        $insert_plan->bind_param("is", $user_id, $target_week);
        $insert_plan->execute();
        $target_plan_id = $conn->insert_id;
    } else {
        $target_plan_id = $target_plan['plan_id'];
    }
    
    // Delete existing meals in target plan
    $delete_query = $conn->prepare("DELETE FROM meal_plan_recipes WHERE plan_id = ?");
    $delete_query->bind_param("i", $target_plan_id);
    $delete_query->execute();
    
    // Copy meals from source to target
    $copy_query = $conn->prepare("
        INSERT INTO meal_plan_recipes (plan_id, recipe_id, day_of_week, meal_type)
        SELECT ?, recipe_id, day_of_week, meal_type
        FROM meal_plan_recipes
        WHERE plan_id = ?
    ");
    $copy_query->bind_param("ii", $target_plan_id, $source_plan['plan_id']);
    $copy_query->execute();
    
    $_SESSION['success'] = "Meal plan copied successfully!";
    header("Location: mealPlan.php?week=$target_week");
    exit;
}

header("Location: mealPlan.php");
exit;
?>