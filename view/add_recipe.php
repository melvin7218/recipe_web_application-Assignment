<?php
require('../auth.php');

// Start session for message display
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add New Recipe - Rimberio</title>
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

        .ingredient-input,
        .step-input {
            margin-bottom: 15px;
            background-color: #fff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.03);
            position: relative;
            transition: all 0.3s ease;
        }

        .ingredient-input:hover,
        .step-input:hover {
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

            .ingredient-name,
            .ingredient-quantity,
            .ingredient-unit {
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
                    <h1>Add New Recipe</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <?php if (isset($_SESSION['error'])) : ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <?php echo $_SESSION['error'];
                unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['message'])) : ?>
            <div class="alert alert-success alert-dismissible fade show">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <?php echo $_SESSION['message'];
                unset($_SESSION['message']); ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="recipe-form-container">
                    <h3 class="mb-4 text-center">Add New Recipe</h3>

                    <form id="addRecipeForm" action="../controller/add_recipe.php" method="POST" enctype="multipart/form-data">
                        <div class="form-section">
                            <h4 class="form-section-title"><i class="fa fa-info-circle"></i> Basic Information</h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="title" class="required">Recipe Title</label>
                                        <input type="text" class="form-control" id="title" name="title" placeholder="Recipe Title" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="cuisine_category" class="required">Cuisine Category</label>
                                        <select class="form-control" id="cuisine_category" name="cuisine_category" required>
                                            <option value="">Select Category</option>
                                            <option value="Italian">Italian</option>
                                            <option value="Chinese">Chinese</option>
                                            <option value="Indian">Indian</option>
                                            <option value="Mexican">Mexican</option>
                                            <option value="Japanese">Japanese</option>
                                            <option value="French">French</option>
                                            <option value="Thai">Thai</option>
                                            <option value="Vietnamese">Vietnamese</option>
                                            <option value="American">American</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="meal_type">Meal Type</label>
                                        <select class="form-control" id="meal_type" name="meal_type">
                                            <option value="">Select Meal Type</option>
                                            <option value="Breakfast">Breakfast</option>
                                            <option value="Lunch">Lunch</option>
                                            <option value="Dinner">Dinner</option>
                                            <option value="Appetizer">Appetizer</option>
                                            <option value="Dessert">Dessert</option>
                                            <option value="Snack">Snack</option>
                                            <option value="Drink">Drink</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="image">Recipe Image (Optional)</label>
                                        <input type="file" class="form-control" id="image" name="image">
                                        <div class="image-preview mt-2">
                                            <p>No image selected</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="description">Description (Optional)</label>
                                        <textarea class="form-control" id="description" name="description" placeholder="Description" rows="3"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h4 class="form-section-title"><i class="fa fa-clock"></i> Cooking Details</h4>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="prep_time">Prep Time</label>
                                        <input type="number" class="form-control" id="prep_time" name="prep_time" placeholder="Prep Time">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="prep_time_unit">Prep Time Unit</label>
                                        <select class="form-control" id="prep_time_unit" name="prep_time_unit">
                                            <option value="minutes">Minutes</option>
                                            <option value="hours">Hours</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="cook_time">Cook Time</label>
                                        <input type="number" class="form-control" id="cook_time" name="cook_time" placeholder="Cook Time">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="cook_time_unit">Cook Time Unit</label>
                                        <select class="form-control" id="cook_time_unit" name="cook_time_unit">
                                            <option value="minutes">Minutes</option>
                                            <option value="hours">Hours</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="servings">Servings</label>
                                        <input type="number" class="form-control" id="servings" name="servings" placeholder="Servings">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h4 class="form-section-title"><i class="fa fa-shopping-basket"></i> Ingredients <span class="text-danger">*</span></h4>
                            <div id="ingredients-container">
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
                                    <span class="remove-input"><i class="fa fa-times"></i></span>
                                </div>
                            </div>
                            <p class="mt-3"><span id="add-ingredient" class="add-more"><i class="fa fa-plus"></i> Add Ingredient</span></p>
                        </div>

                        <div class="form-section">
                            <h4 class="form-section-title"><i class="fa fa-list-ol"></i> Preparation Steps <span class="text-danger">*</span></h4>
                            <div id="steps-container">
                                <div class="step-input">
                                    <span class="step-number">1</span>
                                    <textarea class="form-control" name="steps[0]" rows="2" placeholder="Describe step 1" required></textarea>
                                    <span class="remove-input"><i class="fa fa-times"></i></span>
                                </div>
                            </div>
                            <p class="mt-3"><span id="add-step" class="add-more"><i class="fa fa-plus"></i> Add Step</span></p>
                        </div>

                        <div class="form-section">
                            <h4 class="form-section-title"><i class="fa fa-bookmark"></i> Notes/Tips</h4>
                            <div class="form-group">
                                <textarea class="form-control" id="notes" name="notes" placeholder="Additional notes, tips, or serving suggestions" rows="3"></textarea>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Save Recipe</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer-area bg-f">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-10 text-center">
                    <h3>About Us</h3>
                    <p>Yamifood Restaurant is dedicated to providing delicious meals and sharing amazing recipes with food enthusiasts around the world.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="../js/jquery-3.2.1.min.js"></script>
    <script src="../js/popper.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            let ingredientCounter = 1;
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

            let stepCounter = 1;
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
                        `);
                    }
                    reader.readAsDataURL(file);
                } else {
                     $('.image-preview').html(`
                            <p>No image selected</p>
                        `);
                }
            });
        });
    </script>
</body>

</html>