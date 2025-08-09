<?php
session_start();
include("DB.php");

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "You must be logged in to view your entry.";
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? '';

// Handle deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];
    $check = $con->prepare("SELECT * FROM contest_participants WHERE user_id = ? AND recipe_id = ?");
    $check->bind_param("ii", $user_id, $delete_id);
    $check->execute();
    $checkResult = $check->get_result();

    if ($checkResult->num_rows > 0) {
        $delete = $con->prepare("DELETE FROM contest_participants WHERE recipe_id = ? AND user_id = ?");
        $delete->bind_param("ii", $delete_id, $user_id);
        $delete->execute();
        $_SESSION['success_message'] = "Entry deleted successfully.";
        header("Location: myentry.php");
        exit();
    } else {
        $_SESSION['error_message'] = "Invalid delete request.";
    }
}

// Pagination setup
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Total count for pagination
$countQuery = "SELECT COUNT(*) AS total FROM contest_participants WHERE user_id = ?";
$countStmt = $con->prepare($countQuery);
$countStmt->bind_param("i", $user_id);
$countStmt->execute();
$countResult = $countStmt->get_result();
$totalRows = $countResult->fetch_assoc()['total'] ?? 0;
$countStmt->close();
$totalPages = ceil($totalRows / $limit);

// Fetch paginated results
$sql = "
SELECT r.recipe_id, r.title, r.user_id, r.image_path,
  r.cuisine_category, r.meal_type, r.prep_time, r.prep_time_unit,
  r.cook_time, r.cook_time_unit, cp.submission_date,
  u.name AS submitted_by,
  (SELECT COUNT(*) FROM votes v WHERE v.recipe_id = r.recipe_id) AS vote_count
FROM recipes r
INNER JOIN contest_participants cp ON r.recipe_id = cp.recipe_id
LEFT JOIN user u ON r.user_id = u.ID
WHERE cp.user_id = ?
ORDER BY cp.submission_date DESC
LIMIT ? OFFSET ?";

$stmt = $con->prepare($sql);
$stmt->bind_param("iii", $user_id, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

?>
<!DOCTYPE html>
<html>
<head>
    <title>My Entry</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@700&display=swap">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/responsive.css">
  <link rel="stylesheet" href="css/custom.css">
    <style>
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
<div class="page-container d-flex flex-column min-vh-100">
<div class="content-wrap flex-grow-1">
<div class="container mt-4">
    <!-- Back Button -->
    <div class="mb-3">
        <a href="competition.php" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Back to Competition
        </a>
    </div>

    <h2 class="mb-4">My Participated Recipes (<?= htmlspecialchars($username) ?>)</h2>

    <?php if (isset($_SESSION['success_message'])): ?>
    <div class="alert alert-success">
        <?= $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['error_message'])): ?>
    <div class="alert alert-danger">
        <?= $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
    </div>
<?php endif; ?>
    <?php if ($result->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>Recipe Title</th>
                        <th>Submitted Date</th>
                        <th>Votes</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row['title']) ?></td>
        <td><?= $row['submission_date'] ?></td>
        <td><?= $row['vote_count'] ?></td>
        <td>
           <!-- View Button -->
<button type="button" class="btn btn-info btn-sm mr-2" data-toggle="modal" data-target="#detailModal<?= $row['recipe_id'] ?>">
  <i class="fas fa-eye"></i> View
</button>

            <!-- Update Button -->
            <a href="update_entry.php?id=<?= $row['recipe_id'] ?>" class="btn btn-warning btn-sm mr-2">
                <i class="fas fa-edit"></i> Update
            </a>

            <!-- Delete Button -->
            <form method="post" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this entry?');">
                <input type="hidden" name="delete_id" value="<?= $row['recipe_id'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </form>
        </td>
    </tr>

   <!-- ✅ Modal for this row -->
<?php

   $imagePath = $row['image_path'] ?? 'images/default.png';
$ID = $row['recipe_id'];
$recipeTitle = $row['title'];
$submittedBy = $row['submitted_by'] ?? $username;
$cuisineCategory = $row['cuisine_category'] ?? 'N/A';
$mealType = $row['meal_type'] ?? 'N/A';
$prepTime = $row['prep_time'] ?? 'N/A';
$prepTimeUnit = $row['prep_time_unit'] ?? '';
$cookTime = $row['cook_time'] ?? 'N/A';
$cookTimeUnit = $row['cook_time_unit'] ?? '';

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


// generate modal
?>
<?php
// Open the modal
echo '
<div class="modal fade" id="detailModal' . $ID . '" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel' . $ID . '" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title" id="detailModalLabel' . $ID . '">' . htmlspecialchars($recipeTitle) . '</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="text-center mb-3">
          <img src="' . htmlspecialchars($imagePath) . '" alt="Recipe Image" class="img-fluid" style="max-height:250px;">
        </div>
        <p><strong>Submitted By:</strong> ' . htmlspecialchars($submittedBy) . '</p>
        <p><strong>Cuisine Category:</strong> ' . htmlspecialchars($cuisineCategory) . '</p>
        <p><strong>Meal Type:</strong> ' . htmlspecialchars($mealType) . '</p>
        <p><strong>Preparation Time:</strong> ' . htmlspecialchars($prepTime) . ' ' . htmlspecialchars($prepTimeUnit) . '</p>
        <p><strong>Cooking Time:</strong> ' . htmlspecialchars($cookTime) . ' ' . htmlspecialchars($cookTimeUnit) . '</p>

        <hr><h6>Ingredients:</h6>' . $ingredientsHTML . '

        <h6>Preparation Steps:</h6>' . $stepsHTML . '

        <hr><h6>Comments:</h6>' . $commentsHTML . '

       
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>';
?>
<?php endwhile; ?>
                </tbody>
            </table>
             <!-- Pagination Links -->
    <nav>
      <ul class="pagination justify-content-center">
        <?php if ($page > 1): ?>
          <li class="page-item">
            <a class="page-link" href="myentry.php?page=<?php echo $page - 1; ?>&q=<?php echo urlencode($searchQuery); ?>">Previous</a>
          </li>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
            <a class="page-link" href="myentry.php?page=<?php echo $i; ?>&q=<?php echo urlencode($searchQuery); ?>"><?php echo $i; ?></a>
          </li>
        <?php endfor; ?>

        <?php if ($page < $totalPages): ?>
          <li class="page-item">
            <a class="page-link" href="myentry.php?page=<?php echo $page + 1; ?>&q=<?php echo urlencode($searchQuery); ?>">Next</a>
          </li>
        <?php endif; ?>
      </ul>
    </nav>
        </div>
    <?php else: ?>
        <div class="alert alert-info">You haven't participated in any recipe contests yet.</div>
    <?php endif; ?>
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
<script>
    // Hide message after 3 seconds
    setTimeout(() => {
        const msg = document.getElementById("message");
        if (msg) {
            msg.style.transition = "opacity 0.5s ease";
            msg.style.opacity = "0";
            setTimeout(() => msg.style.display = "none", 500); // remove from layout
        }
    }, 3000);
    
</script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
