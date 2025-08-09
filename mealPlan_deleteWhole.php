<?php
session_start();
$servername = "localhost";
$username = "root"; // Change to your MySQL username
$password = ""; // Change to your MySQL password
$dbname = "recipe";

// Create connection
$con = new mysqli($servername, $username, $password, $dbname);

$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    $_SESSION['error'] = "User not logged in.";
    header("Location: mealPlan.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'delete_all') {
    $week_start = $_POST['week_start'] ?? null;
    
    if (!$week_start) {
        $_SESSION['error'] = "No week specified for deletion.";
        header("Location: mealPlan.php");
        exit();
    }

    // Step 1: Get the plan_id for this user and week
    $plan_query = $con->prepare("SELECT plan_id FROM meal_plans WHERE user_id = ? AND week_start_date = ?");
    $plan_query->bind_param("is", $user_id, $week_start);
    $plan_query->execute();
    $plan_result = $plan_query->get_result();
    $plan = $plan_result->fetch_assoc();

    if (!$plan) {
        $_SESSION['error'] = "No meal plan found for this week!";
    } else {
        $plan_id = $plan['plan_id'];
        
        // Step 2: Delete all recipes from meal_plan_recipes for this plan
        $delete_recipes = $con->prepare("DELETE FROM meal_plan_recipes WHERE plan_id = ?");
        $delete_recipes->bind_param("i", $plan_id);
        $delete_recipes->execute();
        
        // Step 3: Delete the meal plan itself
        $delete_plan = $con->prepare("DELETE FROM meal_plans WHERE plan_id = ?");
        $delete_plan->bind_param("i", $plan_id);
        $delete_plan->execute();

        $_SESSION['success'] = "Meal plan for the selected week has been removed.";
    }

    header("Location: mealPlan.php");
    exit();
}
?>