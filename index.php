<?php
require('auth.php');
?>
<!DOCTYPE html>
<html lang="en"><head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Rimberio - Your Culinary Hub</title>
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

    </head>

<body>
    <header class="top-navbar">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    <img src="images/logo.png" alt="Rimberio Logo" />
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbars-rs-food"
                    aria-controls="navbars-rs-food" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbars-rs-food">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item active"><a class="nav-link" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="view/Recipes.php">Recipes</a></li>
                        <li class="nav-item"><a class="nav-link" href="mealPlan.php">Meal Plan</a></li>
                        <li class="nav-item"><a class="nav-link" href="communitypage.php">Community</a></li>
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
                                <a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt"></i>
                                    Logout</a>
                                <?php else: ?>
                                <a class="dropdown-item" href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
                                <a class="dropdown-item" href="register.php"><i class="fas fa-user-plus"></i>
                                    Register</a>
                                <?php endif; ?>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <div id="slides" class="cover-slides">
        <ul class="slides-container">
            <li class="text-center">
                <img src="images/slider-01.jpg" alt="Welcome to Rimberio">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <h1 class="m-b-20"><strong>Welcome To <br> Rimberio Culinary Hub</strong></h1>
                            <p class="m-b-40">Explore, plan, share, and compete, all within Rimberio!<br>
                                Experience a whole new level of culinary delight.</p>
                            <a class="btn btn-lg btn-circle btn-outline-new-white" href="#features">Learn More</a>
                        </div>
                    </div>
                </div>
            </li>
            <li class="text-center">
                <img src="images/slider-02.jpg" alt="Share Your Culinary Creations">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <h1 class="m-b-20"><strong>Share Your <br> Unique Flavors</strong></h1>
                            <p class="m-b-40">Share your creative recipes with the world,<br>
                                and get appreciated by fellow food enthusiasts.</p>
                            <a class="btn btn-lg btn-circle btn-outline-new-white" href="view/Recipes.php">Share Recipes</a>
                        </div>
                    </div>
                </div>
            </li>
            <li class="text-center">
                <img src="images/slider-03.jpg" alt="Plan Your Perfect Meals">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <h1 class="m-b-20"><strong>Easily Plan <br> Your Every Meal</strong></h1>
                            <p class="m-b-40">Use our meal planning tool to<br>
                                organize your diet effectively.</p>
                            <a class="btn btn-lg btn-circle btn-outline-new-white" href="#">Start Planning</a>
                        </div>
                    </div>
                </div>
            </li>
        </ul>

        <div class="slides-navigation">
            <a href="#" class="next"><i class="fa fa-angle-right" aria-hidden="true"></i></a>
            <a href="#" class="prev"><i class="fa fa-angle-left" aria-hidden="true"></i></a>
        </div>
    </div>
    <div id="features" class="about-section-box">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h1>Main Features</h1>
                    <p class="lead">Explore the powerful features of Rimberio to elevate your cooking experience!</p>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-lg-3 col-md-6 col-sm-12 mb-4 d-flex">
                    <div class="inner-column text-center d-flex flex-column justify-content-between w-100">
                        <div>
                            <i class="fas fa-utensils fa-3x mb-3"></i>
                            <h3>Recipe Management</h3>
                            <p>Easily create, store, and manage all your recipes. Add ingredients, steps, and categorize by cuisine for easy searching and editing.</p>
                        </div>
                        <a href="view/Recipes.php" class="btn btn-sm btn-outline-secondary mt-3">View Recipes</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12 mb-4 d-flex">
                    <div class="inner-column text-center d-flex flex-column justify-content-between w-100">
                        <div>
                            <i class="fas fa-calendar-alt fa-3x mb-3"></i>
                            <h3>Meal Planning</h3>
                            <p>Plan your daily or weekly meals effortlessly by selecting recipes or adding custom entries. You can modify and save your plans for future use.</p>
                        </div>
                        <a href="#" class="btn btn-sm btn-outline-secondary mt-3">Start Planning</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12 mb-4 d-flex">
                    <div class="inner-column text-center d-flex flex-column justify-content-between w-100">
                        <div>
                            <i class="fas fa-comments fa-3x mb-3"></i>
                            <h3>Community Engagement</h3>
                            <p>Interact and connect with other food lovers! Share your cooking tips, provide feedback on recipes, and rate your favorite submissions.</p>
                        </div>
                        <a href="#" class="btn btn-sm btn-outline-secondary mt-3">Join Community</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12 mb-4 d-flex">
                    <div class="inner-column text-center d-flex flex-column justify-content-between w-100">
                        <div>
                            <i class="fas fa-trophy fa-3x mb-3"></i>
                            <h3>Recipe Contest</h3>
                            <p>Participate in fun recipe contests and showcase your culinary talent! Submit your unique recipes, admire others' creations, and vote for your favorites.</p>
                        </div>
                        <a href="competition.php" class="btn btn-sm btn-outline-secondary mt-3">Enter Contest</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
</body>

</html>