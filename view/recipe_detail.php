<?php
// Original requires [cite: 18]
require('../auth.php');
require('../DB.php');

// Start session if needed [cite: 18]
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if recipe_id is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = 'Invalid recipe ID.';
    // Decide where to redirect if ID is invalid - maybe based on 'from' param too?
    header('Location: Recipes.php'); // Default redirect
    exit();
}

$recipe_id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT); // [cite: 19]

// ## START: Determine Correct Back Link ##
$back_link = 'Recipes.php'; // Default back link for regular users
if (isset($_GET['from']) && $_GET['from'] === 'admin') {
    // Check if the 'from=admin' parameter exists in the URL
    // Also, double-check if the current user IS actually an admin for security
    if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) {
         $back_link = 'admin_recipes.php'; // Set back link to the admin page
    }
    // If 'from=admin' is set but user isn't logged in as admin,
    // $back_link remains 'Recipes.php' (or handle as an error/redirect)
}
// ## END: Determine Correct Back Link ##


// Query recipe main information
$query_recipe = "SELECT * FROM recipes WHERE recipe_id = ?";
$stmt_recipe = mysqli_prepare($con, $query_recipe);
mysqli_stmt_bind_param($stmt_recipe, 'i', $recipe_id);
mysqli_stmt_execute($stmt_recipe);
$result_recipe = mysqli_stmt_get_result($stmt_recipe);
$recipe = mysqli_fetch_assoc($result_recipe);
mysqli_stmt_close($stmt_recipe);

// Query ingredients information
$query_ingredients = "SELECT name, quantity, unit FROM ingredients WHERE recipe_id = ?";
$stmt_ingredients = mysqli_prepare($con, $query_ingredients);
mysqli_stmt_bind_param($stmt_ingredients, 'i', $recipe_id);
mysqli_stmt_execute($stmt_ingredients);
$result_ingredients = mysqli_stmt_get_result($stmt_ingredients);
$ingredients = mysqli_fetch_all($result_ingredients, MYSQLI_ASSOC);
mysqli_stmt_close($stmt_ingredients);

// Query steps information
$query_steps = "SELECT step_number, description FROM steps WHERE recipe_id = ? ORDER BY step_number ASC";
$stmt_steps = mysqli_prepare($con, $query_steps);
mysqli_stmt_bind_param($stmt_steps, 'i', $recipe_id);
mysqli_stmt_execute($stmt_steps);
$result_steps = mysqli_stmt_get_result($stmt_steps);
$steps = mysqli_fetch_all($result_steps, MYSQLI_ASSOC);
mysqli_stmt_close($stmt_steps);

// Check if recipe exists [cite: 25]
if (!$recipe) {
    $_SESSION['error'] = 'Recipe not found.';
    // Redirect back using the determined link
    header('Location: ' . $back_link); // Use the dynamic back_link here too
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($recipe['title']); ?> - Rimberio</title>
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="shortcut icon" href="../images/favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="../images/apple-touch-icon.png">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <link rel="stylesheet" href="../css/custom.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* Styles copied/adapted from*/
        .recipe-details-container { background-color: #f9f9f9; border-radius: 10px; padding: 30px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05); margin-top: 20px; }
        .form-section { margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #eee; }
        .form-section:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; } /* Remove border/padding for last section */
        .form-section-title { color: #d65106; margin-bottom: 20px; font-weight: 600; }
        .ingredients-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .ingredients-table th, .ingredients-table td { padding: 8px; text-align: left; border-bottom: 1px solid #eee; }
        .ingredients-table th { background-color: #f2f2f2; }
        .steps-list { padding-left: 20px; }
        .recipe-image { max-width: 100%; height: auto; margin-bottom: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.03); }
        .recipe-actions a, .recipe-actions button { margin-right: 10px; margin-bottom: 10px; /* Add bottom margin for wrapping */ display: inline-flex; align-items: center; gap: 5px; }
        .recipe-actions form { display: inline; } /* Keep form inline */
        .action-buttons-container { margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee; } /* Container for back/edit/delete */

    </style>
</head>
<body>
    <header class="top-navbar">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container">
                 <a class="navbar-brand" href="../index.php">
                    <img src="../images/logo.png" alt="Yamifood Logo" />
                 </a>
                 <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbars-rs-food" aria-controls="navbars-rs-food" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                 </button>
                 <div class="collapse navbar-collapse" id="navbars-rs-food">
                     <ul class="navbar-nav ml-auto">
                        <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
                        <li class="nav-item active"><a class="nav-link" href="Recipes.php">Recipes</a></li>
                        <li class="nav-item"><a class="nav-link" href="../mealPlan.php">Meal Plan</a></li>
                        <li class="nav-item"><a class="nav-link" href="../communitypage.php">Community</a></li>
                        <li class="nav-item"><a class="nav-link" href="../competition.php">Recipe Contest</a></li>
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
                                     <?php if(isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true): ?>
                                         <a class="dropdown-item" href="../admin.php"><i class="fas fa-tachometer-alt"></i> Admin Dashboard</a>
                                         <div class="dropdown-divider"></div>
                                     <?php endif; ?>
                                     <a class="dropdown-item" href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                                 <?php else: ?>
                                     <a class="dropdown-item" href="../login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                                     <a class="dropdown-item" href="../register.php"><i class="fas fa-user-plus"></i> Register</a>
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
                    <h1><?php echo htmlspecialchars($recipe['title']); ?></h1>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success alert-dismissible fade show mt-3" role="alert"><?php echo htmlspecialchars($_SESSION['message']); unset($_SESSION['message']); ?><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>
        <?php endif; ?>

        <div class="recipe-details-container">
            <div class="row">
                <div class="col-md-8">
                    <?php if (!empty($recipe['image_path'])): ?>
                        <img src="../<?php echo htmlspecialchars($recipe['image_path']); ?>" alt="<?php echo htmlspecialchars($recipe['title']); ?>" class="recipe-image">
                    <?php else: ?>
                        <img src="../images/no-image.png" alt="No Image Available" class="recipe-image">
                    <?php endif; ?>

                    <div class="form-section">
                        <h4 class="form-section-title"><i class="fa fa-info-circle"></i> Description</h4>
                        <p><?php echo nl2br(htmlspecialchars($recipe['description'])); ?></p>
                    </div>

                    <div class="form-section">
                        <h4 class="form-section-title"><i class="fa fa-shopping-basket"></i> Ingredients</h4>
                        <?php if (!empty($ingredients)): ?> 
                            <table class="ingredients-table"> 
                                <thead>
                                    <tr>
                                        <th>Name</th><th>Quantity</th><th>Unit</th> 
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($ingredients as $ingredient): ?> 
                                        <tr>
                                            <td><?php echo htmlspecialchars($ingredient['name']); ?></td> 
                                            <td><?php echo (isset($ingredient['quantity']) ? htmlspecialchars($ingredient['quantity']) : ''); ?></td>
                                            <td><?php echo htmlspecialchars($ingredient['unit']); ?></td> 
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p>No ingredients listed.</p> 
                        <?php endif; ?> 
                    </div>

                    <div class="form-section">
                        <h4 class="form-section-title"><i class="fa fa-list-ol"></i> Preparation Steps</h4>
                        <?php if (!empty($steps)): ?> 
                            <ol class="steps-list"> 
                                <?php foreach ($steps as $step): ?>
                                    <li><?php echo nl2br(htmlspecialchars($step['description'])); ?></li> 
                                <?php endforeach; ?> 
                            </ol>
                        <?php else: ?>
                            <p>No preparation steps listed.</p> 
                        <?php endif; ?> 
                    </div>

                    <?php if (!empty($recipe['notes'])): ?> 
                        <div class="form-section">
                            <h4 class="form-section-title"><i class="fa fa-bookmark"></i> Notes/Tips</h4> 
                            <p><?php echo nl2br(htmlspecialchars($recipe['notes'])); ?></p> 
                        </div>
                    <?php endif; ?> 
                </div>

                <div class="col-md-4">
                    <div class="form-section">
                        <h4 class="form-section-title"><i class="fa fa-info-circle"></i> Basic Information</h4>
                        <p><strong>Cuisine:</strong> <?php echo htmlspecialchars($recipe['cuisine_category']); ?></p>
                        <?php if (!empty($recipe['meal_type'])): ?> 
                            <p><strong>Meal Type:</strong> <?php echo htmlspecialchars($recipe['meal_type']); ?></p>
                        <?php endif; ?> 
                    </div>

                    <div class="form-section">
                        <h4 class="form-section-title"><i class="fa fa-clock"></i> Cooking Details</h4>
                        <?php if (!empty($recipe['prep_time'])): ?> 
                            <p><strong>Prep Time:</strong> <?php echo htmlspecialchars($recipe['prep_time']); ?> <?php echo htmlspecialchars($recipe['prep_time_unit']); ?></p>
                        <?php endif; ?> 
                        <?php if (!empty($recipe['cook_time'])): ?> 
                            <p><strong>Cook Time:</strong> <?php echo htmlspecialchars($recipe['cook_time']); ?> <?php echo htmlspecialchars($recipe['cook_time_unit']); ?></p>
                        <?php endif; ?> 
                        <?php if (!empty($recipe['servings'])): ?> 
                            <p><strong>Servings:</strong> <?php echo htmlspecialchars($recipe['servings']); ?></p>
                        <?php endif; ?>
                    </div>

                     <div class="form-section">
                         <h4 class="form-section-title"><i class="fa fa-info-circle"></i> Additional Information</h4>
                         <p><strong>Created By:</strong>
                            <?php
                                // Fetch creator name if not already available (optional, depends if you need it here)
                                // Example: $creator_name = getUserName($recipe['user_id'], $con);
                                echo 'User ID ' . htmlspecialchars($recipe['user_id']); // Display User ID for now
                            ?>
                         </p>
                         <p><strong>Created At:</strong> <?php echo date('M d, Y H:i', strtotime($recipe['created_at'])); ?></p> 
                         <p><strong>Last Updated:</strong> <?php echo date('M d, Y H:i', strtotime($recipe['updated_at'])); ?></p> 
                    </div>

                    <div class="action-buttons-container">
                         <h4 class="form-section-title"><i class="fa fa-cogs"></i> Actions</h4>
                         <div class="recipe-actions">
                             <a href="<?php echo $back_link; ?>" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Back to Recipes</a>

                             <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $recipe['user_id']): ?>
                                 <a href="edit_recipe.php?id=<?php echo $recipe['recipe_id']; ?>" class="btn btn-primary"><i class="fa fa-edit"></i> Edit</a>
                                 <form method="POST" action="../controller/delete_recipe.php" onsubmit="return confirm('Are you sure you want to delete this recipe?');">
                                     <input type="hidden" name="recipe_id" value="<?php echo $recipe['recipe_id']; ?>">
                                     <button type="submit" class="btn btn-danger"><i class="fa fa-trash"></i> Delete</button>
                                 </form>
                            <?php endif; ?> 
                         </div>
                     </div>

                </div> 
            </div> 
        </div> 
    </div> 

    <footer class="footer-area bg-f">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-10 text-center">
                     <h3>About Us</h3>
                     <p>Yamifood Restaurant is dedicated to providing delicious meals...</p>
                 </div>
            </div>
        </div>
    </footer>

    <script src="../js/jquery-3.2.1.min.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/custom.js"></script>

     <script>
         $(document).ready(function() {
            // Auto-dismiss alerts
             setTimeout(function() {
                 $(".alert").fadeOut("slow", function() { $(this).remove(); });
             }, 5000);
         });
     </script>

</body>
</html>