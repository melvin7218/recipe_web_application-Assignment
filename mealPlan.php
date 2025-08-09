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

// require('auth.php');

// Check if user is logged in
// if (!isset($_SESSION['user_id'])) {
//     header("Location: login.php");
//     exit;
// }

$user_id = $_SESSION['user_id'];

// Handle week selection
$selected_week = isset($_GET['week']) ? $_GET['week'] : date('Y-m-d');
$week_start = date('Y-m-d', strtotime('monday this week', strtotime($selected_week)));
$week_end = date('Y-m-d', strtotime('sunday this week', strtotime($selected_week)));

// Get all weeks that have meal plans for this user
$weeks_query = $conn->prepare("SELECT DISTINCT week_start_date FROM meal_plans WHERE user_id = ? ORDER BY week_start_date DESC");
$weeks_query->bind_param("i", $user_id);
$weeks_query->execute();
$weeks_result = $weeks_query->get_result();

// Get current week's meal plan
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

// Get recipes for this meal plan
$recipes_query = $conn->prepare("
    SELECT mpr.*, r.title, r.image_path 
    FROM meal_plan_recipes mpr
    JOIN recipes r ON mpr.recipe_id = r.recipe_id
    WHERE mpr.plan_id = ?
    ORDER BY mpr.day_of_week, mpr.meal_type
");
$recipes_query->bind_param("i", $plan_id);
$recipes_query->execute();
$recipes_result = $recipes_query->get_result();
$meal_plan = array_fill(0, 7, ['breakfast' => null, 'lunch' => null, 'dinner' => null]);

while ($row = $recipes_result->fetch_assoc()) {
    $meal_plan[$row['day_of_week']][$row['meal_type']] = $row;
}

// Get all available recipes for dropdown
$available_recipes = $conn->query("SELECT recipe_id, title FROM recipes ORDER BY title");
?>
<!DOCTYPE html>
<html lang="en">
<head>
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
            padding: 0;
            background-color: #f5f5f5;
        }
   
        .meal-plan-container {
            max-width: 1200px;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        
        h1 {
            text-align: center;
            color: #333;
        }
        
        .week-selector {
            display: flex;
            justify-content: center;
            margin: 20px 0;
        }
        
        .week-nav {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .week-dropdown {
            margin-left: 20px;
        }
        
        .meal-plan {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 15px;
            margin-top: 20px;
        }
        
        .day {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 10px;
            min-height: 200px;
        }
        
        .day-header {
            font-weight: bold;
            text-align: center;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 1px solid #eee;
        }
        
        .meal {
            margin-bottom: 15px;
        }
        
        .meal-type {
            font-size: 0.9em;
            color: #666;
        }
        
        .recipe-title {
            font-size: 0.9em;
            margin: 5px 0;
        }
        
        .recipe-image {
            width: 100%;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
        }
        
        .edit-btn {
            display: block;
            text-align: center;
            margin-top: 20px;
        }
        
        button, select {
            padding: 8px 12px;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        
        button:hover {
            background: #45a049;
        }
        
        .empty-meal {
            color: #999;
            font-style: italic;
            font-size: 0.8em;
        }
        
        .footer {
            width: 100%;
        }
        
        .delete-btn {
            background: none;
            border: none;
            color: #f44336;
            cursor: pointer;
            padding: 0 5px;
            font-size: 0.9em;
        }

        .delete-btn:hover {
            color: #d32f2f;
        }

        .recipe-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .copy-week-form {
            margin: 20px 0;
            text-align: center;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 5px;
            border: 1px solid #eee;
        }

        .copy-week-form select {
            margin-right: 10px;
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }

        .copy-week-form button {
            padding: 8px 15px;
            background: #2196F3;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .copy-week-form button:hover {
            background: #0b7dda;
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
            max-width: 1200px;
            margin: 0 auto 20px;
        }

        .alert-success {
            color: #3c763d;
            background-color: #dff0d8;
            border-color: #d6e9c6;
        }

        .alert-danger {
            color: #a94442;
            background-color: #f2dede;
            border-color: #ebccd1;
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
                                <a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                                <?php else: ?>
                                <a class="dropdown-item" href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                                <a class="dropdown-item" href="register.php"><i class="fas fa-user-plus"></i> Register</a>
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
                    <h1>Meal Plan</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="main-container">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        
        <div class="meal-plan-container">
            <h1>Meal Plan</h1>
            
            <div class="week-selector">
                <div class="week-nav">
                    <a href="?week=<?= date('Y-m-d', strtotime($week_start . ' -1 week')) ?>">
                        <button>&lt; Previous Week</button>
                    </a>
                    <h2><?= date('M j', strtotime($week_start)) ?> - <?= date('M j, Y', strtotime($week_end)) ?></h2>
                    <a href="?week=<?= date('Y-m-d', strtotime($week_start . ' +1 week')) ?>">
                        <button>Next Week &gt;</button>
                    </a>
                    
                    <div class="week-dropdown">
                        <form method="get">
                            <select name="week" onchange="this.form.submit()"> 
                                <option value="">Select a week</option>
                                <?php while ($week = $weeks_result->fetch_assoc()): ?>
                                    <option value="<?= $week['week_start_date'] ?>" <?= $week['week_start_date'] == $week_start ? 'selected' : '' ?>>
                                        Week of <?= date('M j, Y', strtotime($week['week_start_date'])) ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="copy-week-form">
                <form method="post" action="mealPlan_copy.php">
                    <input type="hidden" name="target_week" value="<?= $week_start ?>">
                    <select name="source_week" required>
                        <option value="">Select a week to copy from</option>
                        <?php 
                        // Reset the weeks result pointer to loop through again
                        $weeks_result->data_seek(0);
                        while ($week = $weeks_result->fetch_assoc()): 
                            if ($week['week_start_date'] != $week_start): ?>
                                <option value="<?= $week['week_start_date'] ?>">
                                    Week of <?= date('M j, Y', strtotime($week['week_start_date'])) ?>
                                </option>
                            <?php endif; 
                        endwhile; ?>
                    </select>
                    <button type="submit">Copy Meal Plan</button>
                </form>
            </div>

            <form method="post" action="mealPlan_deleteWhole.php" onsubmit="return confirmDeleteAll();">
    <input type="hidden" name="action" value="delete_all">
    <input type="hidden" name="week_start" value="<?= $week_start ?>">
    <button type="submit" class="btn btn-danger">Remove This Week's Meal Plan</button>
</form>

            
            <div class="meal-plan">
                <?php 
                $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
                for ($i = 0; $i < 7; $i++): 
                    $current_date = date('Y-m-d', strtotime($week_start . " +$i days"));
                ?>
                    <div class="day">
                        <div class="day-header"><?= $days[$i] ?><br><?= date('M j', strtotime($current_date)) ?></div>
                        
                        <div class="meal">
                            <div class="meal-type">Breakfast</div>
                            <?php if (!empty($meal_plan[$i]['breakfast'])): ?>
                                <div class="recipe-title">
                                    <?= $meal_plan[$i]['breakfast']['title'] ?>
                                    <form method="post" action="mealPlan_delete.php" style="display: inline;">
                                        <input type="hidden" name="plan_id" value="<?= $plan_id ?>">
                                        <input type="hidden" name="day_of_week" value="<?= $i ?>">
                                        <input type="hidden" name="meal_type" value="breakfast">
                                        <input type="hidden" name="recipe_id" value="<?= $meal_plan[$i]['breakfast']['recipe_id'] ?>">
                                        <button type="submit" class="delete-btn" title="Delete this meal">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                                <?php if (!empty($meal_plan[$i]['breakfast']['image_path'])): ?>
                                    <img src="<?= $meal_plan[$i]['breakfast']['image_path'] ?>" alt="<?= $meal_plan[$i]['breakfast']['title'] ?>" class="recipe-image">
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="empty-meal">No meal planned</div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="meal">
                            <div class="meal-type">Lunch</div>
                            <?php if (!empty($meal_plan[$i]['lunch'])): ?>
                                <div class="recipe-title">
                                    <?= $meal_plan[$i]['lunch']['title'] ?>
                                    <form method="post" action="mealPlan_delete.php" style="display: inline;">
                                        <input type="hidden" name="plan_id" value="<?= $plan_id ?>">
                                        <input type="hidden" name="day_of_week" value="<?= $i ?>">
                                        <input type="hidden" name="meal_type" value="lunch">
                                        <input type="hidden" name="recipe_id" value="<?= $meal_plan[$i]['lunch']['recipe_id'] ?>">
                                        <button type="submit" class="delete-btn" title="Delete this meal">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                                <?php if (!empty($meal_plan[$i]['lunch']['image_path'])): ?>
                                    <img src="<?= $meal_plan[$i]['lunch']['image_path'] ?>" alt="<?= $meal_plan[$i]['lunch']['title'] ?>" class="recipe-image">
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="empty-meal">No meal planned</div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="meal">
                            <div class="meal-type">Dinner</div>
                            <?php if (!empty($meal_plan[$i]['dinner'])): ?>
                                <div class="recipe-title">
                                    <?= $meal_plan[$i]['dinner']['title'] ?>
                                    <form method="post" action="mealPlan_delete.php" style="display: inline;">
                                        <input type="hidden" name="plan_id" value="<?= $plan_id ?>">
                                        <input type="hidden" name="day_of_week" value="<?= $i ?>">
                                        <input type="hidden" name="meal_type" value="dinner">
                                        <input type="hidden" name="recipe_id" value="<?= $meal_plan[$i]['dinner']['recipe_id'] ?>">
                                        <button type="submit" class="delete-btn" title="Delete this meal">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                                <?php if (!empty($meal_plan[$i]['dinner']['image_path'])): ?>
                                    <img src="<?= $meal_plan[$i]['dinner']['image_path'] ?>" alt="<?= $meal_plan[$i]['dinner']['title'] ?>" class="recipe-image">
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="empty-meal">No meal planned</div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
            
            <div class="edit-btn">
                <a href="mealPlan_detailPage.php?week=<?= $week_start ?>">
                    <button>Edit Meal Plan</button>
                </a>
            </div>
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
    <script>
        function confirmDeleteAll() {
        return confirm("Are you sure you want to delete all recipes from your meal plan?");
    }
</script>
</body>
</html>