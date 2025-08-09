<?php
require('../auth.php');
require('../DB.php');

// Start session for message display
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Modify the query to match your actual database schema
$query_recipes = "SELECT r.recipe_id, r.user_id, r.title, r.image_path, r.description, u.name as username
                    FROM recipes r
                    LEFT JOIN user u ON r.user_id = u.ID";

// Check if user is logged in to filter recipes
if (isset($_SESSION['user_id'])) {
    $user_id = mysqli_real_escape_string($con, $_SESSION['user_id']);
    $query_recipes .= " WHERE r.user_id = '$user_id'";
} else {
    // If no user is logged in, you might want to display a message or no recipes at all.
    // For this example, we will fetch an empty set of recipes.
    $query_recipes .= " WHERE 1 = 0"; // This will return no rows
}

$result_recipes = mysqli_query($con, $query_recipes);
$recipes = mysqli_fetch_all($result_recipes, MYSQLI_ASSOC);

// Count total recipes
$total_recipes = count($recipes);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recipes - Rimberio</title>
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
        /* Custom styles for recipe cards */
        .recipe-card {
            margin-bottom: 30px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background-color: #fff;
        }

        .recipe-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }

        .recipe-image-container {
            position: relative;
            width: 100%;
            height: 220px;
            overflow: hidden;
        }

        .recipe-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .recipe-card:hover .recipe-image {
            transform: scale(1.05);
        }

        .recipe-details {
            padding: 20px;
            position: relative;
        }

        .recipe-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
            border-bottom: 2px solid #d65106;
            padding-bottom: 8px;
            display: inline-block;
        }

        .recipe-meta {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .recipe-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
        }

        .recipe-actions a, .recipe-actions button {
            padding: 8px 15px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .view-btn {
            background-color: #d65106;
            color: white;
            border: none;
        }

        .view-btn:hover {
            background-color: #e67e22;
            color: white;
        }

        .edit-btn {
            background-color: #3498db;
            color: white;
            border: none;
        }

        .edit-btn:hover {
            background-color: #2980b9;
        }

        .delete-btn {
            background-color: #e74c3c;
            color: white;
            border: none;
        }

        .delete-btn:hover {
            background-color: #c0392b;
        }

        .recipe-author {
            position: absolute;
            top: -15px;
            right: 20px;
            background-color: #d65106;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
        }

        .recipe-count {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .recipe-count i {
            color: #d65106;
            margin-right: 10px;
        }

        .add-recipe-btn {
            background-color: #d65106;
            color: white;
            border-radius: 50px;
            padding: 12px 25px;
            font-weight: 600;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 8px rgba(214, 81, 6, 0.3);
            transition: all 0.3s ease;
        }

        .add-recipe-btn:hover {
            background-color: #e67e22;
            box-shadow: 0 6px 12px rgba(214, 81, 6, 0.4);
            transform: translateY(-2px);
            color: white;
        }

        .add-recipe-btn i {
            margin-right: 8px;
        }

        .empty-state {
            padding: 50px 20px;
            text-align: center;
            background-color: #f8f9fa;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .empty-state i {
            font-size: 60px;
            color: #d65106;
            margin-bottom: 20px;
        }

        .filter-options {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-box {
            position: relative;
            flex-grow: 1;
            margin-right: 15px;
        }

        .search-box input {
            padding: 10px 15px 10px 40px;
            border-radius: 25px;
            border: 1px solid #ddd;
            width: 100%;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #d65106;
        }

        .sort-by {
            min-width: 150px;
        }

        /* Alert animations */
        .alert {
            animation: fadeInOut 5s ease-in-out;
        }

        @keyframes fadeInOut {
            0% { opacity: 0; transform: translateY(-20px); }
            10% { opacity: 1; transform: translateY(0); }
            90% { opacity: 1; transform: translateY(0); }
            100% { opacity: 0; display: none; }
        }

        @media (max-width: 767px) {
            .recipe-image-container {
                height: 180px;
            }

            .filter-options {
                flex-direction: column;
                align-items: stretch;
            }

            .search-box {
                margin-right: 0;
                margin-bottom: 15px;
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
                    <h1>Our Delicious Recipes</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle mr-2"></i> <?php echo htmlspecialchars($_SESSION['message']); unset($_SESSION['message']); ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle mr-2"></i> <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>
    </div>

    <div class="menu-box">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="heading-title text-center">
                        <h2>Recipe Collection</h2>
                        <p>Discover and manage a variety of delicious recipes</p>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="recipe-count">
                        <i class="fas fa-book-open"></i> Showing <?php echo $total_recipes; ?> recipe<?php echo $total_recipes != 1 ? 's' : ''; ?>
                    </div>
                </div>
                <div class="col-md-6 text-right">
                    <a href="add_recipe.php" class="add-recipe-btn">
                        <i class="fas fa-plus"></i> Add New Recipe
                    </a>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-12">
                    <div class="filter-options">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchRecipe" placeholder="Search recipes..." class="form-control">
                        </div>
                        <br>
                        <br>
                        <br>
                        <select class="form-control sort-by" id="sortRecipes">
                            <option value="newest">Newest First</option>
                            <option value="oldest">Oldest First</option>
                            <option value="az">A-Z</option>
                            <option value="za">Z-A</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row" id="recipeContainer">
                <?php if (!empty($recipes)): ?>
                    <?php foreach ($recipes as $recipe): ?>
                        <div class="col-lg-4 col-md-6 recipe-item" data-recipe-id="<?php echo $recipe['recipe_id']; ?>">
                            <div class="recipe-card">
                                <div class="recipe-image-container">
                                    <?php if (!empty($recipe['image_path'])): ?>
                                        <img src="../<?php echo htmlspecialchars($recipe['image_path']); ?>" class="recipe-image" alt="<?php echo htmlspecialchars($recipe['title']); ?>">
                                    <?php else: ?>
                                        <img src="../images/no-image.png" class="recipe-image" alt="No Image Available">
                                    <?php endif; ?>
                                </div>
                                <div class="recipe-details">
                                    <?php if (isset($recipe['username'])): ?>
                                        <span class="recipe-author">
                                            <i class="fas fa-user-chef"></i> By <?php echo htmlspecialchars($recipe['username']); ?>
                                        </span>
                                    <?php endif; ?>
                                    <h3 class="recipe-title"><?php echo htmlspecialchars($recipe['title']); ?></h3>
                                    <div class="recipe-meta">
                                        <i class="far fa-clock"></i> Added: <?php echo date('M d, Y'); ?> </div>

                                    <div class="recipe-actions">
                                        <a href="recipe_detail.php?id=<?php echo $recipe['recipe_id']; ?>" class="btn view-btn">
                                            <i class="fas fa-eye"></i> View
                                        </a>

                                        <?php if (isset($_SESSION['user_id']) && $recipe['user_id'] == $_SESSION['user_id']): ?>
                                            <div>
                                                <a href="edit_recipe.php?id=<?php echo $recipe['recipe_id']; ?>" class="btn edit-btn">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <form method="POST" action="../controller/delete_recipe.php" style="display: inline;">
                                                    <input type="hidden" name="recipe_id" value="<?php echo $recipe['recipe_id']; ?>">
                                                    <button type="submit" class="btn delete-btn" onclick="return confirm('Are you sure you want to delete this recipe?');">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="fas fa-utensils"></i>
                            <h3>No Recipes Found</h3>
                            <p>There are no recipes available yet. Why not be the first to add one?</p>
                            <a href="add_recipe.php" class="btn add-recipe-btn mt-3 custom-add-button">
                                <span class="plus-icon">+</span>
                                <span class="button-text">Add Your First Recipe</span>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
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
    <script src="../js/jquery.superslides.min.js"></script>
    <script src="../js/images-loded.min.js"></script>
    <script src="../js/isotope.min.js"></script>
    <script src="../js/baguetteBox.min.js"></script>
    <script src="../js/form-validator.min.js"></script>
    <script src="../js/contact-form-script.js"></script>
    <script src="../js/custom.js"></script>

    <script>
        $(document).ready(function() {
            // Client-side search functionality
            $("#searchRecipe").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                $("#recipeContainer .recipe-card").filter(function() {
                    $(this).parent().toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });

            // Sort functionality
            $("#sortRecipes").on("change", function() {
                var value = $(this).val();
                var $container = $("#recipeContainer");
                var $items = $container.children().get(); // Gets the .col-lg-4 elements

                $items.sort(function(a, b) {
                    var aText = $(a).find(".recipe-title").text().toLowerCase();
                    var bText = $(b).find(".recipe-title").text().toLowerCase();

                    // Get recipe IDs (convert to integers for numerical comparison)
                    var aId = parseInt($(a).data('recipe-id'), 10);
                    var bId = parseInt($(b).data('recipe-id'), 10);

                    switch (value) {
                        case "az":
                            return aText.localeCompare(bText);
                        case "za":
                            return bText.localeCompare(aText);
                        case "newest":
                            // Higher ID means newer
                            return bId - aId;
                        case "oldest":
                            // Lower ID means older
                            return aId - bId;
                        default:
                            return 0; // Should not happen
                        }
                    });

                    // Re-append sorted items to the container
                    $.each($items, function(i, item) {
                        $container.append(item);
                });
            });

            // Auto-dismiss alerts after 5 seconds
            setTimeout(function() {
                $(".alert").fadeOut("slow");
            }, 5000);
        });
    </script>
</body>
</html>