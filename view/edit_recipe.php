<?php
require('../auth.php');
require('../DB.php');

// Start session for message display
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if recipe_id is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error'] = 'Invalid recipe ID.';
    header('Location: Recipes.php');
    exit();
}

$recipe_id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

// Query recipe main information
$query_recipe = "SELECT * FROM recipes WHERE recipe_id = ?";
$stmt_recipe = mysqli_prepare($con, $query_recipe);
mysqli_stmt_bind_param($stmt_recipe, 'i', $recipe_id);
mysqli_stmt_execute($stmt_recipe);
$result_recipe = mysqli_stmt_get_result($stmt_recipe);
$recipe = mysqli_fetch_assoc($result_recipe);
mysqli_stmt_close($stmt_recipe);

// Query ingredients information
$query_ingredients = "SELECT ingredient_id, name, quantity, unit FROM ingredients WHERE recipe_id = ?";
$stmt_ingredients = mysqli_prepare($con, $query_ingredients);
mysqli_stmt_bind_param($stmt_ingredients, 'i', $recipe_id);
mysqli_stmt_execute($stmt_ingredients);
$result_ingredients = mysqli_stmt_get_result($stmt_ingredients);
$ingredients = mysqli_fetch_all($result_ingredients, MYSQLI_ASSOC);
mysqli_stmt_close($stmt_ingredients);

// Query steps information
$query_steps = "SELECT step_id, step_number, description FROM steps WHERE recipe_id = ? ORDER BY step_number ASC";
$stmt_steps = mysqli_prepare($con, $query_steps);
mysqli_stmt_bind_param($stmt_steps, 'i', $recipe_id);
mysqli_stmt_execute($stmt_steps);
$result_steps = mysqli_stmt_get_result($stmt_steps);
$steps = mysqli_fetch_all($result_steps, MYSQLI_ASSOC);
mysqli_stmt_close($stmt_steps);

if (!$recipe) {
    $_SESSION['error'] = 'Recipe not found.';
    header('Location: Recipes.php');
    exit();
}

// Check if the user is the owner of the recipe
// Fixed: Added isset check for user_id in session and changed comparison to make it more robust
if (!isset($_SESSION['user_id']) || $recipe['user_id'] != $_SESSION['user_id']) {
    $_SESSION['error'] = 'You do not have permission to edit this recipe.';
    header('Location: Recipes.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Recipe - <?php echo htmlspecialchars($recipe['title']); ?> - Rimberio</title>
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
        /* Improved styling for recipe form */
        .recipe-form-container {
            background-color: #f9f9f9;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .form-section {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        
        .form-section-title {
            color: #d65106;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .ingredient-input, .step-input {
            margin-bottom: 15px;
            background-color: #fff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.03);
            position: relative;
            transition: all 0.3s ease;
        }
        
        .ingredient-input:hover, .step-input:hover {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }
        
        .ingredient-inputs-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }
        
        .ingredient-name {
            flex: 3;
        }
        
        .ingredient-quantity {
            flex: 1;
        }
        
        .ingredient-unit {
            flex: 1;
        }
        
        .step-number {
            position: absolute;
            top: -10px;
            left: -10px;
            background-color: #d65106;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        
        .add-more {
            cursor: pointer;
            color: #d65106;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            padding: 8px 15px;
            border-radius: 5px;
            background-color: #fff;
            border: 1px dashed #d65106;
            transition: all 0.3s ease;
        }
        
        .add-more:hover {
            background-color: #d65106;
            color: #fff;
        }
        
        .add-more i {
            margin-right: 5px;
        }
        
        .remove-input {
            cursor: pointer;
            color: #ff6b6b;
            background-color: #fff;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            top: 10px;
            right: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .remove-input:hover {
            background-color: #ff6b6b;
            color: white;
        }
        
        .form-control:focus {
            border-color: #d65106;
            box-shadow: 0 0 0 0.2rem rgba(214, 81, 6, 0.25);
        }
        
        .btn-primary {
            background-color: #d65106;
            border-color: #d65106;
            padding: 10px 30px;
            font-weight: 600;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: #b54505;
            border-color: #b54505;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(214, 81, 6, 0.3);
        }
        
        .image-preview {
            border: 2px dashed #ddd;
            padding: 10px;
            text-align: center;
            margin-top: 10px;
            border-radius: 5px;
        }
        
        .image-preview img {
            max-width: 150px;
            border-radius: 5px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }
        
        label.required::after {
            content: "*";
            color: #d65106;
            margin-left: 4px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .ingredient-inputs-row {
                flex-direction: column;
                gap: 5px;
            }
            
            .ingredient-name, .ingredient-quantity, .ingredient-unit {
                flex: 1;
                width: 100%;
            }
            
            .recipe-form-container {
                padding: 15px;
            }
        }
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
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="../login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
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
                    <h1>Edit Recipe</h1>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Messages display section -->
    <div class="container mt-4">
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_SESSION['message'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="recipe-form-container">
                    <h3 class="mb-4 text-center">Editing: <?php echo htmlspecialchars($recipe['title']); ?></h3>
                    
                    <form id="editRecipeForm" action="../controller/edit_recipe.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="recipe_id" value="<?php echo $recipe['recipe_id']; ?>">
                        
                        <!-- Basic Information Section -->
                        <div class="form-section">
                            <h4 class="form-section-title"><i class="fa fa-info-circle"></i> Basic Information</h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="title" class="required">Recipe Title</label>
                                        <input type="text" class="form-control" id="title" name="title" placeholder="Recipe Title" value="<?php echo htmlspecialchars($recipe['title']); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="cuisine_category" class="required">Cuisine Category</label>
                                        <select class="form-control" id="cuisine_category" name="cuisine_category" required>
                                            <option value="">Select Category</option>
                                            <option value="Italian" <?php if ($recipe['cuisine_category'] == 'Italian') echo 'selected'; ?>>Italian</option>
                                            <option value="Chinese" <?php if ($recipe['cuisine_category'] == 'Chinese') echo 'selected'; ?>>Chinese</option>
                                            <option value="Indian" <?php if ($recipe['cuisine_category'] == 'Indian') echo 'selected'; ?>>Indian</option>
                                            <option value="Mexican" <?php if ($recipe['cuisine_category'] == 'Mexican') echo 'selected'; ?>>Mexican</option>
                                            <option value="Japanese" <?php if ($recipe['cuisine_category'] == 'Japanese') echo 'selected'; ?>>Japanese</option>
                                            <option value="French" <?php if ($recipe['cuisine_category'] == 'French') echo 'selected'; ?>>French</option>
                                            <option value="Thai" <?php if ($recipe['cuisine_category'] == 'Thai') echo 'selected'; ?>>Thai</option>
                                            <option value="Vietnamese" <?php if ($recipe['cuisine_category'] == 'Vietnamese') echo 'selected'; ?>>Vietnamese</option>
                                            <option value="American" <?php if ($recipe['cuisine_category'] == 'American') echo 'selected'; ?>>American</option>
                                            <option value="Other" <?php if ($recipe['cuisine_category'] == 'Other') echo 'selected'; ?>>Other</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="meal_type">Meal Type</label>
                                        <select class="form-control" id="meal_type" name="meal_type">
                                            <option value="">Select Meal Type</option>
                                            <option value="Breakfast" <?php if ($recipe['meal_type'] == 'Breakfast') echo 'selected'; ?>>Breakfast</option>
                                            <option value="Lunch" <?php if ($recipe['meal_type'] == 'Lunch') echo 'selected'; ?>>Lunch</option>
                                            <option value="Dinner" <?php if ($recipe['meal_type'] == 'Dinner') echo 'selected'; ?>>Dinner</option>
                                            <option value="Appetizer" <?php if ($recipe['meal_type'] == 'Appetizer') echo 'selected'; ?>>Appetizer</option>
                                            <option value="Dessert" <?php if ($recipe['meal_type'] == 'Dessert') echo 'selected'; ?>>Dessert</option>
                                            <option value="Snack" <?php if ($recipe['meal_type'] == 'Snack') echo 'selected'; ?>>Snack</option>
                                            <option value="Drink" <?php if ($recipe['meal_type'] == 'Drink') echo 'selected'; ?>>Drink</option>
                                            <option value="Other" <?php if ($recipe['meal_type'] == 'Other') echo 'selected'; ?>>Other</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="image">Recipe Image</label>
                                        <input type="file" class="form-control" id="image" name="image">
                                        <?php if (!empty($recipe['image_path'])): ?>
                                            <div class="image-preview mt-2">
                                                <p class="mb-2">Current Image:</p>
                                                <img src="../<?php echo htmlspecialchars($recipe['image_path']); ?>" alt="Current Recipe Image">
                                                <input type="hidden" name="old_image" value="<?php echo htmlspecialchars($recipe['image_path']); ?>">
                                            </div>
                                        <?php else: ?>
                                            <div class="image-preview mt-2">
                                                <p>No image currently set</p>
                                                <input type="hidden" name="old_image" value="">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="description">Description</label>
                                        <textarea class="form-control" id="description" name="description" placeholder="Brief description of your recipe" rows="3"><?php echo htmlspecialchars($recipe['description']); ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Cooking Details Section -->
                        <div class="form-section">
                            <h4 class="form-section-title"><i class="fa fa-clock"></i> Cooking Details</h4>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="prep_time">Prep Time</label>
                                        <input type="number" class="form-control" id="prep_time" name="prep_time" placeholder="Prep Time" value="<?php echo htmlspecialchars($recipe['prep_time']); ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="prep_time_unit">Prep Time Unit</label>
                                        <select class="form-control" id="prep_time_unit" name="prep_time_unit">
                                            <option value="minutes" <?php if ($recipe['prep_time_unit'] == 'minutes') echo 'selected'; ?>>Minutes</option>
                                            <option value="hours" <?php if ($recipe['prep_time_unit'] == 'hours') echo 'selected'; ?>>Hours</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="cook_time">Cook Time</label>
                                        <input type="number" class="form-control" id="cook_time" name="cook_time" placeholder="Cook Time" value="<?php echo htmlspecialchars($recipe['cook_time']); ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="cook_time_unit">Cook Time Unit</label>
                                        <select class="form-control" id="cook_time_unit" name="cook_time_unit">
                                            <option value="minutes" <?php if ($recipe['cook_time_unit'] == 'minutes') echo 'selected'; ?>>Minutes</option>
                                            <option value="hours" <?php if ($recipe['cook_time_unit'] == 'hours') echo 'selected'; ?>>Hours</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="servings">Servings</label>
                                        <input type="number" class="form-control" id="servings" name="servings" placeholder="Number of servings" value="<?php echo htmlspecialchars($recipe['servings']); ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Ingredients Section -->
                        <div class="form-section">
                            <h4 class="form-section-title"><i class="fa fa-shopping-basket"></i> Ingredients <span class="text-danger">*</span></h4>
                            <div id="ingredients-container">
                                <?php if (!empty($ingredients)): ?>
                                    <?php foreach ($ingredients as $index => $ingredient): ?>
                                        <div class="ingredient-input">
                                            <input type="hidden" name="ingredients[<?php echo $index; ?>][id]" value="<?php echo $ingredient['ingredient_id']; ?>">
                                            <div class="ingredient-inputs-row">
                                                <div class="ingredient-name">
                                                    <input type="text" class="form-control" name="ingredients[<?php echo $index; ?>][name]" placeholder="Ingredient Name" value="<?php echo htmlspecialchars($ingredient['name']); ?>" required>
                                                </div>
                                                <div class="ingredient-quantity">
                                                    <input type="number" step="0.01" class="form-control" name="ingredients[<?php echo $index; ?>][quantity]" placeholder="Qty" value="<?php echo htmlspecialchars($ingredient['quantity']); ?>">
                                                </div>
                                                <div class="ingredient-unit">
                                                    <input type="text" class="form-control" name="ingredients[<?php echo $index; ?>][unit]" placeholder="Unit" value="<?php echo htmlspecialchars($ingredient['unit']); ?>">
                                                </div>
                                            </div>
                                            <span class="remove-input"><i class="fa fa-times"></i></span>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="ingredient-input">
                                        <div class="ingredient-inputs-row">
                                            <div class="ingredient-name">
                                                <input type="text" class="form-control" name="ingredients[0][name]" placeholder="Ingredient Name" required>
                                            </div>
                                            <div class="ingredient-quantity">
                                                <input type="number" step="0.01" class="form-control" name="ingredients[0][quantity]" placeholder="Qty">
                                            </div>
                                            <div class="ingredient-unit">
                                                <input type="text" class="form-control" name="ingredients[0][unit]" placeholder="Unit">
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <p class="mt-3"><span id="add-ingredient" class="add-more"><i class="fa fa-plus"></i> Add Ingredient</span></p>
                        </div>
                        
                        <!-- Steps Section -->
                        <div class="form-section">
                            <h4 class="form-section-title"><i class="fa fa-list-ol"></i> Preparation Steps <span class="text-danger">*</span></h4>
                            <div id="steps-container">
                                <?php if (!empty($steps)): ?>
                                    <?php foreach ($steps as $index => $step): ?>
                                        <div class="step-input">
                                            <span class="step-number"><?php echo $step['step_number']; ?></span>
                                            <input type="hidden" name="steps_ids[<?php echo $index; ?>]" value="<?php echo $step['step_id']; ?>">
                                            <textarea class="form-control" name="steps[<?php echo $index; ?>]" rows="2" placeholder="Step <?php echo $step['step_number']; ?>" required><?php echo htmlspecialchars($step['description']); ?></textarea>
                                            <span class="remove-input"><i class="fa fa-times"></i></span>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="step-input">
                                        <span class="step-number">1</span>
                                        <textarea class="form-control" name="steps[0]" rows="2" placeholder="Describe step 1" required></textarea>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <p class="mt-3"><span id="add-step" class="add-more"><i class="fa fa-plus"></i> Add Step</span></p>
                        </div>
                        
                        <!-- Notes Section -->
                        <div class="form-section">
                            <h4 class="form-section-title"><i class="fa fa-bookmark"></i> Notes/Tips</h4>
                            <div class="form-group">
                                <textarea class="form-control" id="notes" name="notes" placeholder="Additional notes, tips, or serving suggestions" rows="3"><?php echo htmlspecialchars($recipe['notes']); ?></textarea>
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Update Recipe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer and scripts section remain mostly the same -->
    <script src="../js/jquery-3.2.1.min.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <!-- Other script imports here -->
    <script>
        $(document).ready(function() {
            let ingredientCounter = <?php echo !empty($ingredients) ? count($ingredients) : 1; ?>;
            $("#add-ingredient").click(function() {
                $("#ingredients-container").append(`
                    <div class="ingredient-input">
                        <div class="ingredient-inputs-row">
                            <div class="ingredient-name">
                                <input type="text" class="form-control" name="ingredients[${ingredientCounter}][name]" placeholder="Ingredient Name" required>
                            </div>
                            <div class="ingredient-quantity">
                                <input type="number" step="0.01" class="form-control" name="ingredients[${ingredientCounter}][quantity]" placeholder="Qty">
                            </div>
                            <div class="ingredient-unit">
                                <input type="text" class="form-control" name="ingredients[${ingredientCounter}][unit]" placeholder="Unit">
                            </div>
                        </div>
                        <span class="remove-input"><i class="fa fa-times"></i></span>
                    </div>
                `);
                ingredientCounter++;
            });

            let stepCounter = <?php echo !empty($steps) ? count($steps) : 1; ?>;
            $("#add-step").click(function() {
                const nextStepNum = stepCounter + 1;
                $("#steps-container").append(`
                    <div class="step-input">
                        <span class="step-number">${nextStepNum}</span>
                        <textarea class="form-control" name="steps[${stepCounter}]" rows="2" placeholder="Describe step ${nextStepNum}" required></textarea>
                        <span class="remove-input"><i class="fa fa-times"></i></span>
                    </div>
                `);
                stepCounter++;
                
                // Update step numbers after removal
                updateStepNumbers();
            });

            $(document).on('click', '.remove-input', function() {
                $(this).parent('div').remove();
                
                // Update step numbers after removal
                updateStepNumbers();
            });
            
            // Function to update step numbers
            function updateStepNumbers() {
                $('#steps-container .step-input').each(function(index) {
                    $(this).find('.step-number').text(index + 1);
                });
            }
            
            // Preview image when selected
            $("#image").change(function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('.image-preview').html(`
                            <p class="mb-2">New Image Preview:</p>
                            <img src="${e.target.result}" alt="Recipe Image Preview" style="max-width: 150px; border-radius: 5px; box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);">
                            <input type="hidden" name="old_image" value="<?php echo htmlspecialchars($recipe['image_path']); ?>">
                        `);
                    }
                    reader.readAsDataURL(file);
                }
            });
        });
    </script>
</body>
</html>