<?php
session_start();
include("auth.php");
include("DB.php");

// Handle post submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['title'], $_POST['content'])) {
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username']; // assuming it's stored in session
    $title = $con->real_escape_string($_POST['title']);
    $content = $con->real_escape_string($_POST['content']);

    // Handle image upload
    $imageName = "";
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    if (!empty($_FILES['image']['name'])) {
        $uploadDir = 'images/post/';
        $imageName = basename($_FILES['image']['name']);
        $imageExt = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];

        // Validate extension
        if (!in_array($imageExt, $allowedExts)) {
            echo "<script>alert('Invalid image format. Allowed: JPG, JPEG, PNG, GIF.'); window.history.back();</script>";
            exit();
        }

        // Validate size (max 2MB)
        if ($_FILES['image']['size'] > 2 * 1024 * 1024) {
            echo "<script>alert('Image too large. Max size is 2MB.'); window.history.back();</script>";
            exit();
        }

        // Validate real image
        if (!getimagesize($_FILES['image']['tmp_name'])) {
            echo "<script>alert('Uploaded file is not a valid image.'); window.history.back();</script>";
            exit();
        }

        // Passed validation: upload image
        $uniqueName = uniqid('post_', true) . '.' . $imageExt;
        $targetPath = $uploadDir . $uniqueName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $imageName = $uniqueName;
        } else {
            echo "<script>alert('Failed to upload image. Please try again.'); window.history.back();</script>";
            exit();
        }
    }
}


    $sql = "INSERT INTO post (user_id, username, post_title, post_content, images, created_at)
            VALUES ('$user_id', '$username', '$title', '$content', '$imageName', NOW())";

    if ($con->query($sql) === TRUE) {
        header("Location: communitypage.php"); // Redirect after successful post
        exit();
    } else {
        echo "Error: " . $con->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Community Page</title>
  <meta name="keywords" content="recipes, meal plan, cooking community, recipe contest">
  <meta name="description" content="Discover, plan, share, and compete with delicious recipes at Rimberio.">
  <meta name="author" content="">
  <link rel="shortcut icon" href="images/favicon.ico" type="image/x-icon">
  <link rel="apple-touch-icon" href="images/apple-touch-icon.png">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/responsive.css">
  <link rel="stylesheet" href="css/custom.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">  
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@700&display=swap">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="communitypage.css">

  

 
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
                        <li class="nav-item active"><a class="nav-link" href="communitypage.php">Community</a></li>
                        <li class="nav-item"><a class="nav-link" href="competition.php">Recipe Contest</a></li>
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
        <a href="make_post.php" title="Making Post Post" class="make-post-btn"><i class="fas fa-edit"></i></a>

            <div class="row">
                <div class="col-lg-12">
                    <h1>Post Your Daily</h1>
                </div>
            </div>
            <div class="profile-button">
              <a href="mypage.php" title="View My Profile"><i class="fa fa-user-circle"></i></a>
            </div>
        </div>
    </div>

  <!-- Include jQuery, Popper, and Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
<body>
<div class="container mt-5">
    <h2>Make a New Post</h2>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="title">Post Title:</label>
            <input type="text" name="title" id="title" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="content">Post Content:</label>
            <textarea name="content" id="content" class="form-control" rows="5" required></textarea>
        </div>

        <div class="form-group">
            <label for="image">Post Image (optional):</label>
            <input type="file" name="image" id="image" accept="image/*" class="form-control-file">
        </div>

        <button type="submit" class="btn btn-success">Submit Post</button>
        <a href="communitypage.php" class="btn btn-secondary">Back</a>
    </form>
</div>

<script src="js/bootstrap.min.js"></script>
</body>
<footer class="footer-area bg-f">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-10 text-center">
                    <h3>About Us</h3>
                    <p>Rimberio Culinary Hub is dedicated to providing delicious meals and sharing amazing recipes with food enthusiasts around the world.</p>
                </div>
            </div>
        </div>
    </footer>

    

    <a href="#" id="back-to-top" title="Back to top" style="display: none;">&uarr;</a>

    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.superslides.min.js"></script>
    <script src="js/images-loded.min.js"></script>
    <script src="js/isotope.min.js"></script>
    <script src="js/baguetteBox.min.js"></script>
    <script src="js/form-validator.min.js"></script>
    <script src="js/contact-form-script.js"></script>
    <script src="js/custom.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

  
</html>
