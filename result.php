<?php
session_start();
include("auth.php");
include("DB.php");  // Ensure this file creates your MySQLi connection stored in $con
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recipe Vote Results</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@700&display=swap">
  <!-- DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="css/result.css">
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
    .header {
      padding: 20px;
      margin-bottom: 20px;
      color: #2f2f2f;
      position: relative;
    }
    .header h1 {
      margin: 0;
      text-align: center;
      letter-spacing: 2px;
    }
    .back-button {
      position: absolute;
      top: 20px;
      left: 20px;
      z-index: 1000;
    }
    
    .circular-back-btn {
      background-color: rgba(0, 123, 255, 0.9); /* Soft blue */
      border: none;
      border-radius: 50%;
      width: 45px;
      height: 45px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
      transition: background-color 0.3s ease, transform 0.2s ease;
    }
    
    .circular-back-btn i {
      color: white;
      font-size: 18px;
    }
    
    .circular-back-btn:hover {
      background-color: rgba(0, 123, 255, 1);
      transform: scale(1.1);
    }
    .container {
      margin-top: 20px;
    }
    .table {
      background: ghostwhite;
      border-radius: 6px;
      padding: 20px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
 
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
          <h1>Recipe Vote Result</h1>
        </div>
        <div class="back-button">
    <a href="competition.php" class="btn btn-primary circular-back-btn">
      <i class="fas fa-arrow-left"></i>
    </a>
  </div>
      </div>
    </div>
  </div>
  <div class="container">
    <div class="table-responsive">
      <table id="resultsTable" class="table table-striped">
        <thead>
          <tr>
            <th>Recipe ID</th>
            <th>Recipe Title</th>
            <th>Author</th>
            <th>Votes</th>
          </tr>
        </thead>
        <tbody>
          <?php
          // Query to get recipes and their vote count, filtering by contest participants
          $sql = "
            SELECT r.recipe_id, r.title, u.name AS author_name, COUNT(v.vote_id) AS vote_count
            FROM recipes r
            LEFT JOIN votes v ON r.recipe_id = v.recipe_id
            INNER JOIN user u ON r.user_id = u.ID
            INNER JOIN contest_participants cp ON r.recipe_id = cp.recipe_id  -- Only recipes in the contest
            GROUP BY r.recipe_id
            ORDER BY vote_count DESC";
          
          $result = $con->query($sql);
          
          if ($result && $result->num_rows > 0) {
              while ($row = $result->fetch_assoc()) {
                  $id = $row['recipe_id'];
                  $recipeTitle = $row['title'];  // Recipe title
                  $submittedBy = $row['author_name'];  // User name who voted
                  $voteCount = $row['vote_count'];  // Get vote count from the COUNT() function
                  echo "<tr>
                          <td>" . htmlspecialchars($id) . "</td>
                          <td>" . htmlspecialchars($recipeTitle) . "</td>
                          <td>" . htmlspecialchars($submittedBy) . "</td>
                          <td>" . htmlspecialchars($voteCount) . "</td>
                        </tr>";
              }
          } else {
              echo "<tr><td colspan='4' class='text-center'>No recipe entries found in the contest</td></tr>";
          }
          ?>
        </tbody>
      </table>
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
 

  <!-- Include jQuery, DataTables, Popper, and Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
  <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
  <script>
    $(document).ready(function(){
      // Initialize DataTables with ordering on the Votes column (index 3)
      $('#resultsTable').DataTable({
        "order": [[3, "desc"]],
        "columnDefs": [
          { "orderable": false, "targets": [0, 1, 2] }
        ]
      });
      
      // Auto-dismiss alerts after 5 seconds
      setTimeout(function(){
          $(".alert").fadeTo(500, 0).slideUp(500, function(){
              $(this).remove();
          });
      }, 5000);
    });
  </script>
</body>
</html>