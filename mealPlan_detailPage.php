<?php
session_start();
// require('auth.php');
$servername = "localhost";
$username = "root"; // Change to your MySQL username
$password = ""; // Change to your MySQL password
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

$user_id = $_SESSION['user_id'];

// Get the week to edit
if (!isset($_GET['week'])) {
    header("Location: mealPlan.php");
    exit;
}

$week_start = $_GET['week'];
$week_end = date('Y-m-d', strtotime('sunday this week', strtotime($week_start)));

// Get or create meal plan
$plan_query = $conn->prepare("SELECT * FROM meal_plans WHERE user_id = ? AND week_start_date = ?");
$plan_query->bind_param("is", $user_id, $week_start);
$plan_query->execute();
$plan_result = $plan_query->get_result();
$plan = $plan_result->fetch_assoc();

if (!$plan) {
    // Create a new meal plan if none exists for this week
    $insert_plan = $conn->prepare("INSERT INTO meal_plans (user_id, week_start_date) VALUES (?, ?)");
    $insert_plan->bind_param("is", $user_id, $week_start);
    $insert_plan->execute();
    $plan_id = $conn->insert_id;
} else {
    $plan_id = $plan['plan_id'];
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Delete existing meals for this plan
    $delete_query = $conn->prepare("DELETE FROM meal_plan_recipes WHERE plan_id = ?");
    $delete_query->bind_param("i", $plan_id);
    $delete_query->execute();
    
    // Insert new meals
    $insert_query = $conn->prepare("INSERT INTO meal_plan_recipes (plan_id, day_of_week, recipe_id, meal_type) VALUES (?, ?, ?, ?)");
    
    foreach ($_POST['meals'] as $day => $meals) {
        foreach ($meals as $meal_type => $recipe_id) {
            if (!empty($recipe_id)) {
                $insert_query->bind_param("iiis", $plan_id, $day, $recipe_id, $meal_type);
                $insert_query->execute();
            }
        }
    }
    
    header("Location: mealPlan.php?week=$week_start");
    exit;
}

// Get current meal plan recipes
$recipes_query = $conn->prepare("
    SELECT * FROM meal_plan_recipes 
    WHERE plan_id = ?
    ORDER BY day_of_week, meal_type
");
$recipes_query->bind_param("i", $plan_id);
$recipes_query->execute();
$recipes_result = $recipes_query->get_result();
$current_meals = array_fill(0, 7, ['breakfast' => null, 'lunch' => null, 'dinner' => null]);

while ($row = $recipes_result->fetch_assoc()) {
    $current_meals[$row['day_of_week']][$row['meal_type']] = $row['recipe_id'];
}

// Get all available recipes
$available_recipes = $conn->query("SELECT recipe_id, title FROM recipes ORDER BY title");
?>
<!DOCTYPE html>
<html lang="en"><head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Rimberio - Your Culinary Hub</title>
    <meta name="keywords" content="recipes, meal plan, cooking community, recipe contest">
    <meta name="description" content="Discover, plan, share, and compete with delicious recipes at Rimberio.">
    <meta name="author" content="">

    <link rel="shortcut icon" href="images/favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="images/apple-touch-icon.png">

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/custom.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            
            background-color: #f5f5f5;
        }
        
        .meal_container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #333;
        }
        .week-header {
            text-align: center;
            margin: 20px 0;
            font-size: 1.2em;
        }
        .meal-plan-edit {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 15px;
            margin-top: 20px;
        }
        .day-edit {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 10px;
        }
        .day-header {
            font-weight: bold;
            text-align: center;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 1px solid #eee;
        }
        .meal-edit {
            margin-bottom: 15px;
        }
        .meal-type {
            font-size: 0.9em;
            color: #666;
            margin-bottom: 5px;
        }
        select {
            width: 100%;
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .form-actions {
            display: flex;
            justify-content: center;
            margin-top: 30px;
            gap: 15px;
        }
        button {
            padding: 10px 20px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button.cancel {
            background: #f44336;
        }
        button:hover {
            opacity: 0.9;
        }
    </style>
    </head>

<body>
    <header class="top-navbar">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    <img src="images/logo.png" alt="Rimberio Logo" />
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbars-rs-food"
                    aria-controls="navbars-rs-food" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbars-rs-food">
                    <ul class="navbar-nav ml-auto">
                    <li class="nav-item active"><a class="nav-link" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="view/Recipes.php">Recipes</a></li>
                        <li class="nav-item"><a class="nav-link" href="mealPlan.php">Meal Plan</a></li>
                        <li class="nav-item"><a class="nav-link" href="communitypage.php">Community</a></li>
                        <li class="nav-item"><a class="nav-link" href="competition.php">Recipe Contest</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="dropdown-a" data-toggle="dropdown">
                                <?php if(isset($_SESSION['user_id'])): ?>
                                <i class="fas fa-user-circle"></i> Account
                                <?php else: ?>
                                <i class="fas fa-sign-in-alt"></i> Login/Register
                                <?php endif; ?>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="dropdown-a">
                                <?php if(isset($_SESSION['user_id'])): ?>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                                <a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt"></i>
                                    Logout</a>
                                <?php else: ?>
                                <a class="dropdown-item" href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                                <a class="dropdown-item" href="register.php"><i class="fas fa-user-plus"></i>
                                    Register</a>
                                <?php endif; ?>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <div class="all-page-title page-breadcrumb">
        <div class="container text-center">
            <div class="row">
                <div class="col-lg-12">
                    <h1>Edit Meal</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="meal_container">
        <h1>Edit Meal Plan</h1>
        
        <div class="week-header">
            Week of <?= date('M j, Y', strtotime($week_start)) ?> to <?= date('M j, Y', strtotime($week_end)) ?>
        </div>
        
        <form method="post">
            <div class="meal-plan-edit">
                <?php 
                $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                for ($i = 0; $i < 7; $i++): 
                    $current_date = date('Y-m-d', strtotime($week_start . " +$i days"));
                ?>
                    <div class="day-edit">
                        <div class="day-header"><?= $days[$i] ?><br><?= date('M j', strtotime($current_date)) ?></div>
                        
                        <div class="meal-edit">
                            <div class="meal-type">Breakfast</div>
                            <select name="meals[<?= $i ?>][breakfast]">
                                <option value="">-- Select Recipe --</option>
                                <?php while ($recipe = $available_recipes->fetch_assoc()): ?>
                                    <option value="<?= $recipe['recipe_id'] ?>" 
                                        <?= ($current_meals[$i]['breakfast'] == $recipe['recipe_id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($recipe['title']) ?>
                                    </option>
                                <?php endwhile; ?>
                                <?php $available_recipes->data_seek(0); // Reset pointer ?>
                            </select>
                        </div>
                        
                        <div class="meal-edit">
                            <div class="meal-type">Lunch</div>
                            <select name="meals[<?= $i ?>][lunch]">
                                <option value="">-- Select Recipe --</option>
                                <?php while ($recipe = $available_recipes->fetch_assoc()): ?>
                                    <option value="<?= $recipe['recipe_id'] ?>" 
                                        <?= ($current_meals[$i]['lunch'] == $recipe['recipe_id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($recipe['title']) ?>
                                    </option>
                                <?php endwhile; ?>
                                <?php $available_recipes->data_seek(0); // Reset pointer ?>
                            </select>
                        </div>
                        
                        <div class="meal-edit">
                            <div class="meal-type">Dinner</div>
                            <select name="meals[<?= $i ?>][dinner]">
                                <option value="">-- Select Recipe --</option>
                                <?php while ($recipe = $available_recipes->fetch_assoc()): ?>
                                    <option value="<?= $recipe['recipe_id'] ?>" 
                                        <?= ($current_meals[$i]['dinner'] == $recipe['recipe_id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($recipe['title']) ?>
                                    </option>
                                <?php endwhile; ?>
                                <?php $available_recipes->data_seek(0); // Reset pointer ?>
                            </select>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
            
            <div class="form-actions">
                <button type="submit">Save Changes</button>
                <a href="mealPlan.php?week=<?= $week_start ?>"><button type="button" class="cancel">Cancel</button></a>
            </div>
        </form>
        </div>
    </div>

    <footer class="footer-area bg-f">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-10 text-center">
                    <h3>About Us</h3>
                    <p>Rimberio Culinary Hub is dedicated to providing delicious meals and sharing amazing recipes with food enthusiasts around the world.</p>
                </div>
            </div>
        </div>
    </footer>

    <a href="#" id="back-to-top" title="Back to top" style="display: none;">&uarr;</a>

    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.superslides.min.js"></script>
    <script src="js/images-loded.min.js"></script>
    <script src="js/isotope.min.js"></script>
    <script src="js/baguetteBox.min.js"></script>
    <script src="js/form-validator.min.js"></script>
    <script src="js/contact-form-script.js"></script>
    <script src="js/custom.js"></script>
</body>

</html>