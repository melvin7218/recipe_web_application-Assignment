<?php
session_start();
// include("auth.php");
include("DB.php"); // This file creates your MySQLi connection stored in $con
include("auth.php");
// Pagination settings
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Get search query if provided
$searchQuery = "";
$searchSql = "";
$params = [];
$paramTypes = "";
// If search query is provided, process it
if (isset($_GET['q']) && trim($_GET['q']) != "") {
    $searchQuery = trim($_GET['q']);
    // Searching by recipe title, step_number (steps table), or user name (users table)
    $searchSql = " 
        WHERE r.title LIKE ? 
        OR s.step_number LIKE ? 
        OR u.name LIKE ? 
        OR r.recipe_id LIKE ? 
    ";

    // Ensure the search query works for both strings and numbers
    $likeQuery = "%" . $searchQuery . "%";
    $params = [$likeQuery, $likeQuery, $likeQuery, $searchQuery];
    $paramTypes = "ssss";  // Four string parameters for LIKE comparison and one for the recipe_id
}

// Count total recipes (with search filter if applicable)
if ($searchSql != "") {
    $sqlCount = "
        SELECT COUNT(DISTINCT r.recipe_id) as total 
        FROM recipes r
        LEFT JOIN steps s ON r.recipe_id = s.recipe_id
        LEFT JOIN user u ON r.user_id = u.ID
        INNER JOIN contest_participants cp ON r.recipe_id = cp.recipe_id
        " . $searchSql;
    $stmtCount = $con->prepare($sqlCount);
    $stmtCount->bind_param($paramTypes, ...$params);
    $stmtCount->execute();
    $resultCount = $stmtCount->get_result();
    $totalRow = $resultCount->fetch_assoc();
    $total = $totalRow['total'];
} else {
    $sqlCount = "
        SELECT COUNT(DISTINCT r.recipe_id) as total
        FROM recipes r
        INNER JOIN contest_participants cp ON r.recipe_id = cp.recipe_id
    ";
    $resultCount = $con->query($sqlCount);
    $totalRow = $resultCount->fetch_assoc();
    $total = $totalRow['total'];
}
$totalPages = ceil($total / $limit);

// Retrieve recipes for the current page
if ($searchSql != "") {
    $sql = "
    SELECT r.recipe_id, r.title, r.user_id, 
      r.cuisine_category, r.meal_type, r.prep_time, r.prep_time_unit, r.cook_time, r.cook_time_unit, r.image_path,
      COUNT(s.step_number) AS steps_count, 
      u.name AS submitted_by
    FROM recipes r
    LEFT JOIN steps s ON r.recipe_id = s.recipe_id
    LEFT JOIN user u ON r.user_id = u.ID
    INNER JOIN contest_participants cp ON r.recipe_id = cp.recipe_id
    " . $searchSql . " 
    GROUP BY r.recipe_id, r.title, r.user_id, u.name
    ORDER BY r.recipe_id LIMIT ? OFFSET ?";

    $stmt = $con->prepare($sql);
    $fullParamTypes = $paramTypes . "ii";
    $bindValues = array_merge($params, [$limit, $offset]);
    $stmt->bind_param($fullParamTypes, ...$bindValues);
    $stmt->execute();
    $result = $stmt->get_result();
    $recipes = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
} else {
    $sql = "
    SELECT r.recipe_id, r.title, r.user_id, 
      r.cuisine_category, r.meal_type, r.prep_time, r.prep_time_unit, r.cook_time, r.cook_time_unit, r.image_path,
      COUNT(s.step_number) AS steps_count, 
      u.name AS submitted_by
    FROM recipes r
    LEFT JOIN steps s ON r.recipe_id = s.recipe_id
    LEFT JOIN user u ON r.user_id = u.ID
    INNER JOIN contest_participants cp ON r.recipe_id = cp.recipe_id
    GROUP BY r.recipe_id, r.title, r.user_id, u.name
    ORDER BY r.recipe_id LIMIT $limit OFFSET $offset";

    $result = $con->query($sql);
    $recipes = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

// Determine if the current user has already voted
$user_vote_recipe_id = null;
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $sql_vote = "SELECT recipe_id FROM votes WHERE user_id = ?";
    $stmt_vote = $con->prepare($sql_vote);
    $stmt_vote->bind_param("i", $user_id);
    $stmt_vote->execute();
    $result_vote = $stmt_vote->get_result();
    if ($result_vote && $result_vote->num_rows > 0) {
        $row_vote = $result_vote->fetch_assoc();
        $user_vote_recipe_id = $row_vote['recipe_id'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recipe Competition Entries</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@700&display=swap">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="competition.css">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/responsive.css">
  <link rel="stylesheet" href="css/custom.css">
 
      <!-- Site Icons -->
    <link rel="shortcut icon" href="images/favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="images/apple-touch-icon.png">
    <style>




    </style>
</head>

<body>
<header class="top-navbar">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    <img src="images/logo.png" alt="Yamifood Logo" />
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbars-rs-food" aria-controls="navbars-rs-food" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbars-rs-food">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="view/Recipes.php">Recipes</a></li>
                        <li class="nav-item"><a class="nav-link" href="mealPlan.php">Meal Plan</a></li>
                        <li class="nav-item "><a class="nav-link" href="communitypage.php">Community</a></li>
                        <li class="nav-item active"><a class="nav-link" href="competition.php">Recipe Contest</a></li>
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
    <br>
    <br>
    <br>
    <br>
    <br>
    <div class="all-page-title page-breadcrumb">
        <div class="container text-center">
       
        

            <div class="row">
                <div class="col-lg-12">
                    <h1>Recipe Competition Entries</h1>
                </div>
            </div>
           
        </div>
    </div>
  <div class="container">
    <!-- Row for Search Form and Action Buttons -->
    <div class="row">
      <div class="col-md-5">
        <form class="form-inline" method="get" action="competition.php">
          <div class="form-group">
            <input type="text" name="q" class="form-control" placeholder="Search recipes" value="<?php echo htmlspecialchars($searchQuery); ?>">
          </div>
          <button type="submit" class="btn btn-primary ml-2"><i class="fas fa-search"></i> Search</button>
          <?php if ($searchQuery != ""): ?>
            <a href="competition.php" class="btn btn-secondary ml-2">Clear</a>
          <?php endif; ?>
        </form>
      </div>
      
      <div class="col-md-7 text-right">
      <a href="result.php" class="btn btn-primary btn-sm mr-2">
  <i class="fas fa-chart-bar"></i> View Vote Results
</a>
<a href="recipeform.php" class="btn btn-success btn-sm mr-2">
  <i class="fas fa-pen"></i> Participate
</a>
<a href="myentry.php" class="btn btn-info btn-sm">
  <i class="fa fa-user-circle"></i> View My Entry
</a>
    
  </div>
</div>

    <!-- Inline Notifications using Bootstrap alerts -->
    <?php
    if (isset($_SESSION['success_message'])) {
      echo '<div class="alert alert-success alert-dismissible fade show" role="alert">'
        . htmlspecialchars($_SESSION['success_message'])
        . '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>';
      unset($_SESSION['success_message']);
    }
    if (isset($_SESSION['error_message'])) {
      echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">'
        . htmlspecialchars($_SESSION['error_message'])
        . '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>';
      unset($_SESSION['error_message']);
    }
    ?>

    <!-- Table of Recipes -->
    <table class="table table-striped">
      <thead>
        <tr>
        <th>Recipe ID</th>
          <th>Recipe Title</th>
          <th>Submitted By</th>
          <th>Steps</th>
          <th>Detail</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php
        if (!empty($recipes)) {
          foreach ($recipes as $row) {
            
            $id = $row['recipe_id'];
            $recipeTitle = $row['title'];
            $submittedBy = $row['submitted_by'];

            // Count the number of steps (one step per row in the 'steps' table)
            $stepQuery = "SELECT COUNT(*) as step_count FROM steps WHERE recipe_id = ?";
            $stepStmt = $con->prepare($stepQuery);
            $stepStmt->bind_param("i", $id);
            $stepStmt->execute();
            $stepResult = $stepStmt->get_result();
            $stepRow = $stepResult->fetch_assoc();
            $stepsCount = $stepRow['step_count'];

            echo "<tr>
                    <td>" . htmlspecialchars($id) . "</td>
                    <td>" . htmlspecialchars($recipeTitle) . "</td>
                    <td>" . htmlspecialchars($submittedBy) . "</td>
                    <td>" . htmlspecialchars($stepsCount) . " </td>";

            // Detail column: Modal trigger button
            echo "<td>
                    <button type='button' class='btn btn-info btn-sm' data-toggle='modal' data-target='#detailModal$id'>View Details</button>
                  </td>";

            // Action column: Vote/Unvote and Comment buttons
            echo "<td>";
            if ((int)$user_vote_recipe_id === (int)$id) {
              echo "<form method='post' action='unvote.php' style='margin:0; display:inline-block;'>
                      <input type='hidden' name='recipe_id' value='" . htmlspecialchars($id) . "'>
                      <button type='submit' class='btn btn-sm btn-danger'>Unvote</button>
                    </form> ";
            } else {
              if ($user_vote_recipe_id !== null) {
                echo "<button class='btn btn-sm btn-secondary' disabled>Vote</button> ";
              } else {
                echo "<form method='post' action='vote.php' style='margin:0; display:inline-block;'>
                        <input type='hidden' name='recipe_id' value='" . htmlspecialchars($id) . "'>
                        <button type='submit' class='btn btn-sm btn-success'>Vote</button>
                      </form> ";
              }
            }
          }
        } else {
          echo "<tr><td colspan='6' class='text-center'>No recipe entries found</td></tr>";
        }
        ?>
      </tbody>
    </table>

    <!-- Pagination Links -->
    <nav>
      <ul class="pagination justify-content-center">
        <?php if ($page > 1): ?>
          <li class="page-item">
            <a class="page-link" href="competition.php?page=<?php echo $page - 1; ?>&q=<?php echo urlencode($searchQuery); ?>">Previous</a>
          </li>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
            <a class="page-link" href="competition.php?page=<?php echo $i; ?>&q=<?php echo urlencode($searchQuery); ?>"><?php echo $i; ?></a>
          </li>
        <?php endfor; ?>

        <?php if ($page < $totalPages): ?>
          <li class="page-item">
            <a class="page-link" href="competition.php?page=<?php echo $page + 1; ?>&q=<?php echo urlencode($searchQuery); ?>">Next</a>
          </li>
        <?php endif; ?>
      </ul>
    </nav>
    
    <br>
    <br>
    <!-- Recipe Details Modal (for each recipe) -->
    <?php
    if (!empty($recipes)) {
      foreach ($recipes as $row) {
        $imagePath = isset($row['image_path']) ? $row['image_path'] : 'N/A'; // Get the image path
        $ID = $row['recipe_id'];
        $recipeTitle = $row['title'];
        $submittedBy = $row['submitted_by'];
        // Fetching optional fields with fallbacks for missing values
        $cuisineCategory = isset($row['cuisine_category']) ? $row['cuisine_category'] : 'N/A';
        $mealType = isset($row['meal_type']) ? $row['meal_type'] : 'N/A';
        $prepTime = isset($row['prep_time']) ? $row['prep_time'] : 'N/A';
        $prepTimeUnit = isset($row['prep_time_unit']) ? $row['prep_time_unit'] : 'N/A';
        $cookTime = isset($row['cook_time']) ? $row['cook_time'] : 'N/A';
        $cookTimeUnit = isset($row['cook_time_unit']) ? $row['cook_time_unit'] : 'N/A';

        // Get ingredients for this recipe (name, quantity, unit)
        $ingredientQuery = "SELECT name, quantity, unit FROM ingredients WHERE recipe_id = ?";
        $ingredientStmt = $con->prepare($ingredientQuery);
        $ingredientStmt->bind_param("i", $ID);
        $ingredientStmt->execute();
        $ingredientResult = $ingredientStmt->get_result();
        $ingredientsHTML = "<ul>";
        while ($ingredientRow = $ingredientResult->fetch_assoc()) {
            $name = htmlspecialchars($ingredientRow['name']);
            $quantity = htmlspecialchars($ingredientRow['quantity']);
            $unit = htmlspecialchars($ingredientRow['unit']);
            $ingredientsHTML .= "<li>$name - $quantity $unit</li>";
        }
        $ingredientsHTML .= "</ul>";

        // Get preparation steps from the `steps` table
        $stepsQuery = "SELECT description FROM steps WHERE recipe_id = ? ORDER BY step_number";
        $stepsStmt = $con->prepare($stepsQuery);
        $stepsStmt->bind_param("i", $ID);
        $stepsStmt->execute();
        $stepsResult = $stepsStmt->get_result();
        $stepsHTML = "<ol>";
        while ($stepRow = $stepsResult->fetch_assoc()) {
            $stepsHTML .= "<li>" . htmlspecialchars($stepRow['description']) . "</li>";
        }
        $stepsHTML .= "</ol>";

        // Get comments for this recipe
        $commentQuery = "SELECT c.comment, c.created_at, u.Name as username 
                        FROM comments c 
                        LEFT JOIN user u ON c.user_id = u.ID 
                        WHERE c.recipe_id = ? 
                        ORDER BY c.created_at DESC";
        $commentStmt = $con->prepare($commentQuery);
        $commentStmt->bind_param("i", $ID);
        $commentStmt->execute();
        $commentResult = $commentStmt->get_result();
        $commentsHTML = "";
        if ($commentResult->num_rows > 0) {
            $commentsHTML .= "<ul class='list-group'>";
            while ($commentRow = $commentResult->fetch_assoc()) {
                $username = htmlspecialchars($commentRow['username']);
                $comment = htmlspecialchars($commentRow['comment']);
                $created_at = htmlspecialchars($commentRow['created_at']);
                $commentsHTML .= "<li class='list-group-item'>
                                    <strong>$username</strong> <small class='text-muted'>$created_at</small><br>
                                    $comment
                                  </li>";
            }
            $commentsHTML .= "</ul>";
        } else {
            $commentsHTML = "<p>No comments yet.</p>";
        }

        // Display the modal for each recipe
        echo "
<div class='modal fade' id='detailModal$ID' tabindex='-1' role='dialog' aria-labelledby='detailModalLabel$ID' aria-hidden='true'>
  <div class='modal-dialog modal-lg' role='document'>
    <div class='modal-content'>
      <div class='modal-header'>
        <h5 class='modal-title' id='detailModalLabel$ID'>" . htmlspecialchars($recipeTitle) . "</h5>
        <button type='button' class='close' data-dismiss='modal' aria-label='Close'>
          <span aria-hidden='true'>&times;</span>
        </button>
      </div>
      <div class='modal-body'>
      <p><br><img src='" . htmlspecialchars($imagePath) . "' alt='Recipe Image' class='img-fluid' style='max-width:100%;'></p>
        <p><strong>Submitted By:</strong> " . htmlspecialchars($submittedBy) . "</p>
        <p><strong>Cuisine Category:</strong> " . htmlspecialchars($cuisineCategory) . "</p>
        <p><strong>Meal Type:</strong> " . htmlspecialchars($mealType) . "</p>
        <p><strong>Preparation Time:</strong> $prepTime $prepTimeUnit</p>
        <p><strong>Cooking Time:</strong> $cookTime $cookTimeUnit</p>
        
        <p><strong>Ingredients:</strong><br>" . $ingredientsHTML . "</p>
        <p><strong>Preparation Steps:</strong><br>" . $stepsHTML . "</p>
        <hr>
        <p><strong>Comments:</strong></p>
        $commentsHTML
        <hr>
        <h5>Leave a Comment</h5>
        <form method='post' action='comment.php'>
          <div class='form-group'>
            <textarea class='form-control' name='comment' rows='3' required></textarea>
          </div>
          <input type='hidden' name='recipe_id' value='" . htmlspecialchars($ID) . "'>
          <button type='submit' class='btn btn-primary'>Submit Comment</button>
        </form>
      </div>
      <div class='modal-footer'>
        <button type='button' class='btn btn-secondary' data-dismiss='modal'>Close</button>
      </div>
    </div>
  </div>
</div>
";
    }
}
?>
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
  <!-- Include jQuery, Popper, and Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>


  <script>
    $(document).ready(function () {
      setTimeout(function () {
        $(".alert").fadeTo(500, 0).slideUp(500, function () {
          $(this).remove();
        });
      }, 3000);
      
      // Log modal events for debugging
      $(document).on('shown.bs.modal', '.modal', function () {
        console.log("Modal shown: " + $(this).attr('id'));
      });
      $(document).on('hidden.bs.modal', '.modal', function () {
        console.log("Modal hidden: " + $(this).attr('id'));
      });
    });
  </script>
</body>
</html>