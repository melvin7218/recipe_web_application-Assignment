<?php
session_start();
include("auth.php");
include("DB.php"); // This file creates your MySQLi connection stored in $con

$posts = [];
$sql = "SELECT * FROM post ORDER BY created_at DESC";
$result = $con->query($sql);


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'], $_POST['post_id'])) {
  $user_id = $_SESSION['user_id'];
  $username = $_SESSION['username'];
  $comment = $con->real_escape_string($_POST['comment']);
  $post_id = (int)$_POST['post_id'];
  $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;

  // Check if user already commented on this post
  $check_sql = "SELECT id FROM comment WHERE post_id = $post_id AND user_id = $user_id";
  $check_result = $con->query($check_sql);

  if ($check_result->num_rows > 0) {
      // Update existing comment
      $update_sql = "UPDATE comment 
                     SET comment = '$comment', rating = $rating 
                     WHERE post_id = $post_id AND user_id = $user_id";
      $con->query($update_sql);
  } else {
      // Insert new comment
      $insert_sql = "INSERT INTO comment (post_id, user_id, username, comment, liked, rating)
                     VALUES ($post_id, $user_id, '$username', '$comment', 0, $rating)";
      $con->query($insert_sql);
  }

  // Optional redirect
  header("Location: ".$_SERVER['PHP_SELF']);
  exit();
}


if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
      $post_id = $row['id'];

      // Get comments for this post
      $comment_query = "SELECT username, comment, created_at FROM comment WHERE post_id = $post_id";

      $comment_result = $con->query($comment_query);

      $comments = [];
        if ($comment_result->num_rows > 0) {
            while ($comment = $comment_result->fetch_assoc()) {
                $comments[] = [
                    'username' => $comment['username'],
                    'comment' => $comment['comment'],
                    'created_at' => $comment['created_at']
                ];
            }
        }

    



      // Get likes and average rating
      $like_query = "SELECT 
                          SUM(liked) AS liked, 
                          AVG(rating) AS avg_rating,
                          MAX(CASE WHEN user_id = {$_SESSION['user_id']} THEN liked ELSE 0 END) AS user_liked
                      FROM comment 
                      WHERE post_id = $post_id";

      $like_result = $con->query($like_query);
      $liked = 0;
      $rating = 0;
      $userLiked = false;

      if (isset($_SESSION['user_id'])) {
        $uid = $_SESSION['user_id'];
        
        // Check if $row contains the correct post ID key
        $pid = isset($row['post_id']) ? $row['post_id'] : (isset($row['id']) ? $row['id'] : null);
    
        if ($pid !== null) {
            $checkLike = $con->query("SELECT liked FROM comment WHERE post_id = $pid AND user_id = $uid");
            if ($checkLike->num_rows > 0) {
                $likedData = $checkLike->fetch_assoc();
                $userLiked = $likedData['liked'] == 1;
            }
        }
    }
      

    if ($like_row = $like_result->fetch_assoc()) {
      $liked = $like_row['liked'];
      $rating = round($like_row['avg_rating'], 1);
      $userLiked = $like_row['user_liked'];  // This is fine
  }
  
  $posts[] = [
      'id' => $row['id'],
      'username' => $row['username'],
      'user_id' => $row['user_id'],
      'post_date' => $row['created_at'],
      'title' => $row['post_title'],
      'content' => $row['post_content'],
      'image' => $row['images'],
      'liked' => $liked,
      'rating' => $rating,
      'userLiked' => $userLiked, // ✅ ADD THIS
      'comments' => $comments
  ];
  };
}


function time_elapsed($datetime) {
    $time_ago = strtotime($datetime);
    $current_time = time();
    $time_difference = $current_time - $time_ago;
    $seconds = $time_difference;
    $minutes      = round($seconds / 60);           // value 60 is seconds
    $hours        = round($seconds / 3600);         // value 3600 is 60 minutes * 60 sec
    $days         = round($seconds / 86400);        // value 86400 is 24 hours * 60 minutes * 60 sec
    $weeks        = round($seconds / 604800);       // value 604800 is 7 days * 24 hours * 60 minutes * 60 sec
    $months       = round($seconds / 2629440);      // value 2629440 is (365.25 days * 24 hours * 60 minutes * 60 sec) / 12 months
    $years        = round($seconds / 31553280);     // value 31553280 is (365.25 days * 24 hours * 60 minutes * 60 sec)

    if ($seconds <= 60) {
        return "Just Now";
    } else if ($minutes <= 60) {
        return "$minutes minutes ago";
    } else if ($hours <= 24) {
        return "$hours hours ago";
    } else if ($days <= 7) {
        return "$days days ago";
    } else if ($weeks <= 4.3) { // 4.3 == 30/7
        return "$weeks weeks ago";
    } else if ($months <= 12) {
        return "$months months ago";
    } else {
        return "$years years ago";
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
                    <h1>Community Page</h1>
                </div>
            </div>
            <div class="profile-button">
              <a href="mypage.php" title="View My Profile"><i class="fa fa-user-circle"></i></a>
            </div>
            <div class="follow-button">
              <a href="follow_page.php" title="View Follow User post"><i class="fas fa-heart"></i></a>
            </div>
        </div>
    </div>

  <!-- Include jQuery, Popper, and Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>

  <?php foreach ($posts as $post): ?>
<div class="post-container">
    <div class="header">
        <strong><?= $post['username']; ?></strong> | <?= $post['post_date']; ?> | 
        <span style="margin-left: 20px;">
            Rating: <?= $post['rating'] > 0 ? $post['rating'] . '/5' : 'Not Rated'; ?>
        </span>
        <div class="more-menu">
        <div class="more-icon" onclick="toggleMenu(this)">⋯</div>
        <div class="menu-content">
            <a href="#" onclick="reportPost(<?= $post['id']; ?>)">Report</a>
            <a href="#" onclick="toggleFollow(<?= $post['user_id']; ?>, this)">Follow</a>
        </div>
      </div>
    </div>
    

    <div class="title">
        <strong><?= $post['title']; ?></strong>
    </div>

    <div class="content"><?= $post['content']; ?></div>

    <div class="image">
        <img src="images/post/<?= $post['image']; ?>" alt="Post Image" style="max-width: 100%; height: auto;">
    </div>

    <div class="actions">
    <button class="like-button <?= $post['userLiked'] ? 'liked' : '' ?>" data-post-id="<?= $post['id'] ?>">
    <?= $post['userLiked'] ? '♥ Liked' : '♡ Like' ?>
</button>

        <div class="rating" data-post-id="<?= $post['id']; ?>">
            <span class="star" data-value="1">&#9733;</span>
            <span class="star" data-value="2">&#9733;</span>
            <span class="star" data-value="3">&#9733;</span>
            <span class="star" data-value="4">&#9733;</span>
            <span class="star" data-value="5">&#9733;</span>
        </div>
        <input type="hidden" name="rating" class="rating-input" value="0">
    </div>

    <div class="comments">
    <h5>Comments:</h5>
    <div class="comments-section">
        <?php foreach ($post['comments'] as $comment): ?>
            <div class="comment" style="margin-bottom: 15px; padding: 10px; border-bottom: 1px solid #ddd;">
                <div style="font-weight: bold; color: #333;">
                    <?= htmlspecialchars($comment['username']); ?>
                </div>
                <div style="margin-left: 10px; margin-top: 5px;">
                    <?= nl2br(htmlspecialchars($comment['comment'])); ?>
                </div>
                <div style="margin-left: 10px; color: #888; font-size: 0.85em; margin-top: 5px;">
                    Posted <?= time_elapsed($comment['created_at']); ?>
                </div>
            </div>
        <?php endforeach; ?>

        </div>

        <form method="POST" class="comment-form" style="margin-top: 10px;">
        <input type="hidden" name="post_id" value="<?= $post['id']; ?>">

        <textarea name="comment" placeholder="Write your comment..." class="form-control" rows="3" required></textarea>
        <button type="submit" class="btn btn-primary btn-sm">Submit</button>
          </form>

          </div>
      </div>
      <?php endforeach; ?>

      <?php if (isset($_GET['report'])): ?>
    <div class="alert alert-info text-center">
        <?php
        if ($_GET['report'] == 'success') echo "Report submitted.";
        elseif ($_GET['report'] == 'exists') echo "You have already reported this post.";
        else echo "Failed to submit report.";
        ?>
    </div>
<?php endif; ?>



  </body>


  <script>
    function toggleMenu(icon) {
        const menu = icon.nextElementSibling;
        menu.style.display = (menu.style.display === "block") ? "none" : "block";
    }

    // Optional: close other menus when clicking elsewhere
    window.onclick = function(event) {
        if (!event.target.matches('.more-icon')) {
            document.querySelectorAll(".menu-content").forEach(menu => {
                menu.style.display = "none";
            });
        }
    };

    

    document.querySelectorAll('.post-container').forEach(container => {
    const ratingDiv = container.querySelector('.rating');
    const stars = ratingDiv.querySelectorAll('.star');
    const ratingInput = container.querySelector('.rating-input');
    let selectedRating = 0;

    stars.forEach((star, index) => {
        star.addEventListener('mouseover', () => {
            stars.forEach((s, i) => s.classList.toggle('hovered', i <= index));
        });

        star.addEventListener('mouseout', () => {
            stars.forEach(s => s.classList.remove('hovered'));
        });

        star.addEventListener('click', () => {
        const selectedRating = index + 1;
        stars.forEach((s, i) => s.classList.toggle('selected', i < selectedRating));
        
        // Find the nearest .comment-form and update its .rating-input
        const form = ratingDiv.closest('.post-container').querySelector('.comment-form');
        const input = form.querySelector('.rating-input');
        input.value = selectedRating;
});

    });
});

document.querySelectorAll('.rating').forEach(ratingDiv => {
    const stars = ratingDiv.querySelectorAll('.star');
    const postId = ratingDiv.getAttribute('data-post-id');

    stars.forEach((star, index) => {
        star.addEventListener('mouseover', () => {
            stars.forEach((s, i) => s.classList.toggle('hovered', i <= index));
        });

        star.addEventListener('mouseout', () => {
            stars.forEach(s => s.classList.remove('hovered'));
        });

        star.addEventListener('click', () => {
            const selectedRating = index + 1;

            // Visual update
            stars.forEach((s, i) => s.classList.toggle('selected', i < selectedRating));
            console.log(`Rated ${selectedRating} for post ${postId}`);

            // Send rating to server
            fetch('rate_post.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `post_id=${postId}&rating=${selectedRating}`
            })
            .then(res => res.text())
            .then(data => {
                console.log("Server response:", data);
            });
        });
    });
});


document.querySelectorAll('.like-button').forEach(button => {
    button.addEventListener('click', () => {
        const postId = button.dataset.postId;

        fetch('like_post.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `post_id=${encodeURIComponent(postId)}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const liked = data.liked == 1;
                button.classList.toggle('liked', liked);
                button.innerHTML = liked ? '♥ Liked' : '♡ Like';
            }
        });
    });
});


document.querySelectorAll('.comment-form').forEach(form => {
    const stars = form.querySelectorAll('.star');
    const input = form.querySelector('.rating-input');

    stars.forEach((star, index) => {
        star.addEventListener('mouseover', () => {
            stars.forEach((s, i) => s.classList.toggle('hovered', i <= index));
        });

        star.addEventListener('mouseout', () => {
            stars.forEach(s => s.classList.remove('hovered'));
        });

        star.addEventListener('click', () => {
            const selectedRating = index + 1;
            input.value = selectedRating;
            stars.forEach((s, i) => s.classList.toggle('selected', i < selectedRating));
        });
    });
});

function reportPost(postId) {
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "report_post.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    // You can get these values from session or elsewhere
    const userId = <?php echo json_encode($_SESSION['user_id']); ?>;
    const username = <?php echo json_encode($_SESSION['username']); ?>;

    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            alert("Reported successfully!");
        }
    };

    xhr.send("post_id=" + postId + "&user_id=" + userId + "&username=" + username);
}

function toggleFollow(followUserId, link) {
    fetch('follow_user.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'follow_user_id=' + encodeURIComponent(followUserId)
    })
    .then(response => response.text())
    .then(data => {
        // Show the message in an alert
        alert(data.trim()); 

        if (data.trim() === "followed") {
            link.textContent = "Unfollow";
        } else if (data.trim() === "unfollowed") {
            link.textContent = "Follow";
        }
    })
    .catch(error => console.error('Error:', error));
}



</script>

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