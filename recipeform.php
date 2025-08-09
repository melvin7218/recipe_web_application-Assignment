<?php
session_start();
include("DB.php");  // Include the database connection
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
// Fetch existing recipes for the logged-in user
$user_id = $_SESSION['user_id'];
$query = "SELECT recipe_id, title FROM recipes WHERE user_id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$recipes_result = $stmt->get_result();
$recipes = [];
while ($row = $recipes_result->fetch_assoc()) {
    $recipes[] = $row;
}
$stmt->close();

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['competition']) && $_POST['competition'] == 1) {

    // Get recipe data from the form
    $title = $_POST['title'];
    $cuisineCategory = $_POST['cuisine_category'];
    $mealType = $_POST['meal_type'];
    $imagePath = ""; // Default to empty for now

    // Check if image is uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $allowed = ['image/jpeg', 'image/png', 'image/jpg'];
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileType = mime_content_type($fileTmpPath);
        if (in_array($fileType, $allowed)) {
            $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $newFileName = uniqid('img_', true) . '.' . $extension;
            $uploadDir = 'recipe_image/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $destPath = $uploadDir . $newFileName;
            move_uploaded_file($fileTmpPath, $destPath);
            $imagePath = $destPath;
        }
    }
// Prevent same user from submitting the same title again
$checkDup = $con->prepare("SELECT recipe_id FROM recipes WHERE user_id = ? AND title = ?");
$checkDup->bind_param("is", $_SESSION['user_id'], $title);
$checkDup->execute();
$resultDup = $checkDup->get_result();

if ($resultDup->num_rows > 0) {
    $_SESSION['error'] = "You already have a recipe with the title '$title'. Please choose a different title.";
    header("Location: recipeform.php");
    exit();
}
    // Insert recipe data into the database
    $stmt = $con->prepare("INSERT INTO recipes (title, user_id, image_path, cuisine_category, meal_type) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $title, $_SESSION['user_id'], $imagePath, $cuisineCategory, $mealType);

    if ($stmt->execute()) {
        $recipe_id = $stmt->insert_id;

        // Insert ingredients
        $ingredients = $_POST['ingredients'];
        foreach ($ingredients as $ingredient) {
            $ingredientName = $ingredient['name'];
            $ingredientQuantity = $ingredient['quantity'];
            $ingredientUnit = $ingredient['unit'];
            $ingredientStmt = $con->prepare("INSERT INTO ingredients (recipe_id, name, quantity, unit) VALUES (?, ?, ?, ?)");
            $ingredientStmt->bind_param("isss", $recipe_id, $ingredientName, $ingredientQuantity, $ingredientUnit);
            $ingredientStmt->execute();
        }

        // Insert steps
        $steps = $_POST['steps'];
        foreach ($steps as $index => $step) {
            $stepDescription = $step;
            $stepStmt = $con->prepare("INSERT INTO steps (recipe_id, step_number, description) VALUES (?, ?, ?)");
            $stepStmt->bind_param("iis", $recipe_id, $index + 1, $stepDescription);
            $stepStmt->execute();
        }

        // Insert into competition_participants table
        $competitionStmt = $con->prepare("INSERT INTO contest_participants (user_id, recipe_id, submission_date) VALUES (?, ?, NOW())");
        $competitionStmt->bind_param("ii", $_SESSION['user_id'], $recipe_id);
        $competitionStmt->execute();

        $_SESSION['message'] = "Recipe successfully submitted for the competition.";
    } else {
        $_SESSION['error'] = "Failed to submit the recipe. Please try again.";
    }

    header("Location: recipeform.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Submit Recipe for Competition</title>
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="shortcut icon" href="/images/favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="/images/apple-touch-icon.png">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/custom.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* Styling for recipe form */
        body {
      background-image: url('back.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      font-family: 'Roboto', sans-serif;
    }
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
        .recipe-form-container {
            background-color: #f9f9f9;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        /* "Use Current Recipe" Button */
        .use-current-recipe-button {
            position: fixed;    /* Change from absolute to fixed */
            top: 20px;          /* 20px from the top of the page */
            right: 20px;        /* 20px from the right side of the page */
            z-index: 1000;      /* Ensure it's above other elements */
        }

        .use-current-recipe-button .btn {
            font-size: 14px;
            padding: 8px 15px;
        }
    </style>
</head>

<body>
    <div class="container mt-4">
        <!-- Back button -->
        <div class="mb-3 d-flex justify-content-between">
            <a href="competition.php" class="btn btn-primary">
                <i class="fa fa-arrow-left"></i> Back
            </a>
            <button class="btn btn-info" data-toggle="modal" data-target="#useRecipeModal">Use Current Recipe</button>
        </div>
        <!-- Success/Error message display -->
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
     <!-- Modal for selecting a recipe -->
<div class="modal fade" id="useRecipeModal" tabindex="-1" role="dialog" aria-labelledby="useRecipeModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="useRecipeModalLabel">Select Your Recipe</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="existing_submission.php" method="POST">
                    <div class="form-group">
                        <label for="recipe_id">Choose Recipe</label>
                        <select name="recipe_id" class="form-control" id="recipe_id" required>
                            <option value="">Select a Recipe</option>
                            <?php 
                            // Fetch recipes for the logged-in user
                            $stmt = $con->prepare("SELECT recipe_id, title FROM recipes WHERE user_id = ?");
                            $stmt->bind_param("i", $_SESSION['user_id']);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            while ($recipe = $result->fetch_assoc()): ?>
                                <option value="<?= $recipe['recipe_id']; ?>"><?= htmlspecialchars($recipe['title']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit for Competition</button>
                </form>
            </div>
        </div>
    </div>
</div>
        <!-- Recipe Submission Form -->
        <div class="recipe-form-container">
            <h3 class="mb-4 text-center">Submit Recipe for Competition</h3>

            <form id="addRecipeForm" action="../serverside/competition_recipe_submission.php" method="POST" enctype="multipart/form-data">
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
                        <div class="col-md-12">
                            <input type="hidden" name="competition" value="1"> <!-- Hidden field to flag the recipe for competition -->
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
                    <button type="submit" class="btn btn-primary btn-lg">Submit for Competition</button>
                </div>
            </form>
        </div>
    </div>
<!-- Success/Error message display -->
<?php if (isset($_SESSION['message'])) : ?>
    <div id="inline-message" class="alert alert-success alert-dismissible fade show">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])) : ?>
    <div id="inline-error" class="alert alert-danger alert-dismissible fade show">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>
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

    <script src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    <script>
       
    let ingredientCounter = 1;
    let stepCounter = 1;
    // Check if there is any message or error set in the session
$(document).ready(function() {
    // Fade out success or error message after 3 seconds
    setTimeout(function() {
        // Check if the messages exist before trying to fade them out
        if ($('#inline-message').length) {
            $('#inline-message').fadeOut('slow'); // message container for success
        }
        if ($('#inline-error').length) {
            $('#inline-error').fadeOut('slow'); // message container for error
        }
    }, 3000); // 3000 milliseconds = 3 seconds

    // Handle Add Ingredient button click
    $("#add-ingredient").click(function() {
        const ingredientRow = `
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
        `;
        $("#ingredients-container").append(ingredientRow);
        ingredientCounter++; // Increment counter for the next ingredient
    });

    // Handle Add Step button click
    $("#add-step").click(function() {
        const nextStepNum = stepCounter + 1;
        const stepRow = `
            <div class="step-input">
                <span class="step-number">${nextStepNum}</span>
                <textarea class="form-control" name="steps[${stepCounter}]" rows="2" placeholder="Describe step ${nextStepNum}" required></textarea>
                <span class="remove-input"><i class="fa fa-times"></i></span>
            </div>
        `;
        $("#steps-container").append(stepRow);
        stepCounter++; // Increment counter for the next step
        updateStepNumbers(); // Re-number the steps
    });

    // Handle Remove Ingredient or Step
    $(document).on('click', '.remove-input', function() {
        $(this).parent('div').remove(); // Remove the parent div of the clicked remove button
        updateStepNumbers(); // Re-number the steps after removal
    });

    // Function to update step numbers after removing a step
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
            };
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