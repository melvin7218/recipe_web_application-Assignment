<?php
// Start session FIRST to access session variables
if (session_status() === PHP_SESSION_NONE) {
    session_start(); // [cite: 99]
}

// Admin Authentication Check (using the same logic as admin.php)
// This check MUST come after session_start()
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    $_SESSION['error'] = 'Access denied. Admins only.';
    header('Location: ../login.php'); // Redirect to login if not admin
    exit();
}

// Require DB connection AFTER authentication check
require('../DB.php'); // Include your database connection

// Fetch ALL recipes query remains the same [cite: 100, 102]
$query_recipes = "SELECT r.recipe_id, r.user_id, r.title, r.image_path, r.description, r.created_at, u.name as username
                    FROM recipes r
                    LEFT JOIN user u ON r.user_id = u.ID
                    ORDER BY r.created_at DESC";

$result_recipes = mysqli_query($con, $query_recipes);

if (!$result_recipes) {
    $_SESSION['error'] = "Error fetching recipes: " . mysqli_error($con);
    $recipes = [];
} else {
    $recipes = mysqli_fetch_all($result_recipes, MYSQLI_ASSOC); // [cite: 104]
}

$total_recipes = count($recipes); // [cite: 105]
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin: Manage Recipes - Rimberio</title>
    <meta name="keywords" content="">
    <meta name="description" content="Administrator page for managing user recipes.">
    <meta name="author" content="">
    <link rel="shortcut icon" href="../images/favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="../images/apple-touch-icon.png">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <link rel="stylesheet" href="../css/custom.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* Styles remain the same as your provided code */
        .recipe-card { margin-bottom: 30px; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1); transition: transform 0.3s ease, box-shadow 0.3s ease; background-color: #fff; }
        .recipe-card:hover { transform: translateY(-5px); box-shadow: 0 8px 16px rgba(0,0,0,0.2); }
        .recipe-image-container { position: relative; width: 100%; height: 220px; overflow: hidden; }
        .recipe-image { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
        .recipe-card:hover .recipe-image { transform: scale(1.05); }
        .recipe-details { padding: 20px; position: relative; }
        .recipe-title { font-size: 18px; font-weight: 600; margin-bottom: 10px; color: #333; border-bottom: 2px solid #d65106; padding-bottom: 8px; display: inline-block; }
        .recipe-meta { color: #666; font-size: 14px; margin-bottom: 15px; }
        .recipe-actions { display: flex; justify-content: space-between; align-items: center; margin-top: 15px; flex-wrap: wrap; gap: 5px;}
        .recipe-actions a, .recipe-actions button { padding: 8px 15px; border-radius: 4px; text-decoration: none; font-size: 14px; font-weight: 500; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 5px;}
        .view-btn { background-color: #d65106; color: white; border: none; }
        .view-btn:hover { background-color: #e67e22; color: white; }
        .delete-btn { background-color: #e74c3c; color: white; border: none; }
        .delete-btn:hover { background-color: #c0392b; }
        .recipe-author { position: absolute; top: -15px; right: 20px; background-color: #5bc0de; color: white; padding: 5px 15px; border-radius: 20px; font-size: 12px; }
        .recipe-count { background-color: #f8f9fa; border-radius: 8px; padding: 15px; margin-bottom: 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .recipe-count i { color: #d65106; margin-right: 10px; }
        .empty-state { padding: 50px 20px; text-align: center; background-color: #f8f9fa; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .empty-state i { font-size: 60px; color: #d65106; margin-bottom: 20px; }
        .filter-options { margin-bottom: 20px; display: flex; align-items: center; flex-wrap: wrap; gap: 15px; }
        .search-box { position: relative; flex-grow: 1; }
        .search-box input { padding: 10px 15px 10px 40px; border-radius: 25px; border: 1px solid #ddd; width: 100%; }
        .search-box i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #d65106; }
        .sort-by { min-width: 150px; }
        .alert { animation: fadeInOut 5s ease-in-out forwards; }
        @keyframes fadeInOut { 0% { opacity: 0; transform: translateY(-20px); } 10% { opacity: 1; transform: translateY(0); } 90% { opacity: 1; transform: translateY(0); } 100% { opacity: 0; transform: translateY(-20px); } }
        @media (max-width: 767px) { .recipe-image-container { height: 180px; } .filter-options { flex-direction: column; align-items: stretch; } .search-box { margin-right: 0; margin-bottom: 15px;} .recipe-actions { justify-content: flex-start;} }

        /* Simple Nav Styling */
        .admin-navbar { background-color: #f8f9fa; padding: 10px 0; margin-bottom: 20px; border-bottom: 1px solid #eee; }
        .admin-navbar .navbar-nav .nav-link { font-weight: 500; color: #333; }
        .admin-navbar .navbar-nav .nav-link:hover { color: #d65106; }
        .admin-navbar .navbar-brand { font-weight: bold; color: #d65106 !important; } /* Ensure brand color */

    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light admin-navbar">
        <div class="container">
            <a class="navbar-brand" href="../admin.php">Admin Dashboard</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNavbar">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="all-page-title page-breadcrumb">
        <div class="container text-center">
            <div class="row">
                <div class="col-lg-12">
                    <h1>Manage All Recipes</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle mr-2"></i> <?php echo htmlspecialchars($_SESSION['message']); unset($_SESSION['message']); ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle mr-2"></i> <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
        <?php endif; ?>
    </div>

    <div class="menu-box">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="heading-title text-center">
                        <h2>Recipe Administration</h2>
                        <p>View, search, and delete user-submitted recipes.</p>
                    </div>
                </div>
            </div>

            <div class="row mb-4 align-items-center">
                 <div class="col-md-4">
                     <div class="recipe-count">
                        <i class="fas fa-book-open"></i> Total Recipes: <?php echo $total_recipes; ?>
                    </div>
                 </div>
                 <div class="col-md-8">
                    <div class="filter-options">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchRecipe" placeholder="Search recipes by title or creator..." class="form-control">
                        </div>
                        <select class="form-control sort-by" id="sortRecipes">
                            <option value="newest">Newest First</option>
                            <option value="oldest">Oldest First</option>
                            <option value="az">Title: A-Z</option>
                            <option value="za">Title: Z-A</option>
                        </select>
                    </div>
                 </div>
            </div>


            <div class="row" id="recipeContainer">
                <?php if (!empty($recipes)): ?>
                    <?php foreach ($recipes as $recipe): ?>
                        <div class="col-lg-4 col-md-6 recipe-item"
                             data-recipe-id="<?php echo $recipe['recipe_id']; ?>"
                             data-title="<?php echo htmlspecialchars(strtolower($recipe['title'])); ?>"
                             data-creator="<?php echo htmlspecialchars(strtolower($recipe['username'] ?? 'Unknown')); ?>"
                             data-created_at="<?php echo $recipe['created_at']; ?>">
                            <div class="recipe-card">
                                <div class="recipe-image-container">
                                    <?php if (!empty($recipe['image_path'])): ?>
                                        <img src="../<?php echo htmlspecialchars($recipe['image_path']); ?>" class="recipe-image" alt="<?php echo htmlspecialchars($recipe['title']); ?>">
                                    <?php else: ?>
                                        <img src="../images/no-image.png" class="recipe-image" alt="No Image Available">
                                    <?php endif; ?>
                                </div>
                                <div class="recipe-details">
                                    <span class="recipe-author">
                                         <i class="fas fa-user"></i> By: <?php echo htmlspecialchars($recipe['username'] ?? 'Unknown User'); ?>
                                    </span>
                                    <h3 class="recipe-title"><?php echo htmlspecialchars($recipe['title']); ?></h3>
                                    <div class="recipe-meta">
                                         <i class="far fa-calendar-alt"></i> Added: <?php echo date('M d, Y', strtotime($recipe['created_at'])); ?>
                                    </div>

                                    <div class="recipe-actions">
                                    <a href="recipe_detail.php?id=<?php echo $recipe['recipe_id']; ?>&from=admin" class="btn view-btn">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                        <form method="POST" action="../controller/admin_delete_recipe.php" style="display: inline;" onsubmit="return confirm('ADMIN ACTION: Are you sure you want to permanently delete recipe ID <?php echo $recipe['recipe_id']; ?>? This cannot be undone.');">
                                            <input type="hidden" name="recipe_id" value="<?php echo $recipe['recipe_id']; ?>">
                                            <button type="submit" class="btn delete-btn">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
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
                            <p>There are currently no recipes submitted by users.</p>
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
                    <h3>Admin Panel</h3>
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
            // Search and Sort JS remains the same
            $("#searchRecipe").on("keyup", function() {
                var value = $(this).val().toLowerCase().trim();
                $("#recipeContainer .recipe-item").filter(function() {
                    var title = $(this).data('title');
                    var creator = $(this).data('creator');
                    $(this).toggle(title.indexOf(value) > -1 || creator.indexOf(value) > -1)
                });
            });

            $("#sortRecipes").on("change", function() {
                var value = $(this).val();
                var $container = $("#recipeContainer");
                var $items = $container.children(".recipe-item").get();

                $items.sort(function(a, b) {
                    var aTitle = $(a).data('title');
                    var bTitle = $(b).data('title');
                    var aDate = new Date($(a).data('created_at'));
                    var bDate = new Date($(b).data('created_at'));

                    switch (value) {
                        case "az": return aTitle.localeCompare(bTitle);
                        case "za": return bTitle.localeCompare(aTitle);
                        case "newest": return bDate - aDate;
                        case "oldest": return aDate - bDate;
                        default: return 0;
                    }
                });
                $.each($items, function(i, item) {
                    $container.append(item);
                });
            });

            setTimeout(function() {
                $(".alert").fadeOut("slow", function() { $(this).remove(); });
            }, 5000);
        });
    </script>
</body>
</html>