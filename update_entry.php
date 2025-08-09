<?php
session_start();
include("DB.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$recipe_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$recipe = $ingredients = $steps = [];

if ($recipe_id) {
    $stmt = $con->prepare("SELECT * FROM recipes WHERE recipe_id = ?");
    $stmt->bind_param("i", $recipe_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $recipe = $result->fetch_assoc();

    $iStmt = $con->prepare("SELECT * FROM ingredients WHERE recipe_id = ?");
    $iStmt->bind_param("i", $recipe_id);
    $iStmt->execute();
    $ingredients = $iStmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $sStmt = $con->prepare("SELECT * FROM steps WHERE recipe_id = ? ORDER BY step_number ASC");
    $sStmt->bind_param("i", $recipe_id);
    $sStmt->execute();
    $steps = $sStmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Recipe</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
   
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@700&display=swap">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/responsive.css">
  <link rel="stylesheet" href="css/custom.css">
    <style>
        .form-section-title i {
            margin-right: 5px;
        }
        .add-more {
            cursor: pointer;
            color: #007bff;
        }
        .ingredient-input, .step-input {
            margin-bottom: 15px;
        }
        .image-preview img {
            border: 1px solid #ddd;
            padding: 5px;
            border-radius: 5px;
        }
        body {
      background-image: url('back.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      font-family: 'Roboto', sans-serif;
    }
    </style>

    
</head>
<body>
<div class="container mt-5">
    <h1 class="mb-4 text-center">Update Recipe Entry</h1>
    <form action="../serverside/update_entry_submission.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="recipe_id" value="<?= $recipe_id ?>">

        <div class="form-section">
            <h4 class="form-section-title"><i class="fa fa-info-circle"></i> Basic Information</h4>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="title">Recipe Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($recipe['title'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="cuisine_category">Cuisine Category</label>
                        <input type="text" class="form-control" id="cuisine_category" name="cuisine_category" value="<?= htmlspecialchars($recipe['cuisine_category'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="meal_type">Meal Type</label>
                        <input type="text" class="form-control" id="meal_type" name="meal_type" value="<?= htmlspecialchars($recipe['meal_type'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($recipe['description'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"><?= htmlspecialchars($recipe['notes'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="image">Recipe Image</label>
                        <input type="file" class="form-control" id="image" name="image">
                        <?php if (!empty($recipe['image_path'])): ?>
                            <div class="image-preview mt-2">
                                <img src="../<?= htmlspecialchars($recipe['image_path']) ?>" class="img-fluid" width="200">
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="prep_time">Prep Time</label>
                        <input type="number" class="form-control" id="prep_time" name="prep_time" value="<?= htmlspecialchars($recipe['prep_time'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="prep_time_unit">Prep Time Unit</label>
                        <select class="form-control" id="prep_time_unit" name="prep_time_unit">
                            <option value="seconds" <?= ($recipe['prep_time_unit'] ?? '') === 'seconds' ? 'selected' : '' ?>>Seconds</option>
                            <option value="minutes" <?= ($recipe['prep_time_unit'] ?? '') === 'minutes' ? 'selected' : '' ?>>Minutes</option>
                            <option value="hours" <?= ($recipe['prep_time_unit'] ?? '') === 'hours' ? 'selected' : '' ?>>Hours</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="cook_time">Cook Time</label>
                        <input type="number" class="form-control" id="cook_time" name="cook_time" value="<?= htmlspecialchars($recipe['cook_time'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label for="cook_time_unit">Cook Time Unit</label>
                        <select class="form-control" id="cook_time_unit" name="cook_time_unit">
                            <option value="seconds" <?= ($recipe['cook_time_unit'] ?? '') === 'seconds' ? 'selected' : '' ?>>Seconds</option>
                            <option value="minutes" <?= ($recipe['cook_time_unit'] ?? '') === 'minutes' ? 'selected' : '' ?>>Minutes</option>
                            <option value="hours" <?= ($recipe['cook_time_unit'] ?? '') === 'hours' ? 'selected' : '' ?>>Hours</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="servings">Servings</label>
                        <input type="number" class="form-control" id="servings" name="servings" value="<?= htmlspecialchars($recipe['servings'] ?? '') ?>">
                    </div>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h4 class="form-section-title"><i class="fa fa-shopping-basket"></i> Ingredients</h4>
            <div id="ingredients-container">
                <?php foreach ($ingredients as $i => $ingredient): ?>
                    <div class="ingredient-input">
                        <div class="form-row">
                            <div class="col">
                                <input type="text" class="form-control" name="ingredients[<?= $i ?>][name]" value="<?= htmlspecialchars($ingredient['name']) ?>" placeholder="Name" required>
                            </div>
                            <div class="col">
                                <input type="number" step="0.01" class="form-control" name="ingredients[<?= $i ?>][quantity]" value="<?= htmlspecialchars($ingredient['quantity']) ?>" placeholder="Qty">
                            </div>
                            <div class="col">
                                <input type="text" class="form-control" name="ingredients[<?= $i ?>][unit]" value="<?= htmlspecialchars($ingredient['unit']) ?>" placeholder="Unit">
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <p class="mt-2"><span class="add-more" onclick="addIngredient()"><i class="fa fa-plus"></i> Add Ingredient</span></p>
        </div>

        <div class="form-section">
            <h4 class="form-section-title"><i class="fa fa-list-ol"></i> Preparation Steps</h4>
            <div id="steps-container">
                <?php foreach ($steps as $i => $step): ?>
                    <div class="step-input">
                        <label>Step <?= $step['step_number'] ?>:</label>
                        <textarea class="form-control" name="steps[<?= $i ?>]" rows="2" required><?= htmlspecialchars($step['description']) ?></textarea>
                    </div>
                <?php endforeach; ?>
            </div>
            <p class="mt-2"><span class="add-more" onclick="addStep()"><i class="fa fa-plus"></i> Add Step</span></p>
        </div>

        <div class="form-group mt-4 text-center">
            <button type="submit" class="btn btn-success btn-lg">Update Recipe</button>
            <a href="myentry.php" class="btn btn-secondary btn-lg">Cancel</a>
        </div>
    </form>
</div>
<script>
    let ingredientIndex = <?= count($ingredients) ?>;
    let stepIndex = <?= count($steps) ?>;

    function addIngredient() {
        const container = document.getElementById('ingredients-container');
        const html = `
        <div class="ingredient-input">
            <div class="form-row">
                <div class="col">
                    <input type="text" class="form-control" name="ingredients[\${ingredientIndex}][name]" placeholder="Name" required>
                </div>
                <div class="col">
                    <input type="number" step="0.01" class="form-control" name="ingredients[\${ingredientIndex}][quantity]" placeholder="Qty">
                </div>
                <div class="col">
                    <input type="text" class="form-control" name="ingredients[\${ingredientIndex}][unit]" placeholder="Unit">
                </div>
            </div>
        </div>`;
        container.insertAdjacentHTML('beforeend', html);
        ingredientIndex++;
    }

    function addStep() {
        const container = document.getElementById('steps-container');
        const html = `
        <div class="step-input">
            <label>Step \${stepIndex + 1}:</label>
            <textarea class="form-control" name="steps[\${stepIndex}]" rows="2" required></textarea>
        </div>`;
        container.insertAdjacentHTML('beforeend', html);
        stepIndex++;
    }
</script>
</body>
</html>
