<?php
session_start();
require('DB.php');
//include('functions.php');
// include('lang.php');
// Only show the session-expired alert on GET requests, not on form submissions
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['session_expired']) && $_GET['session_expired'] == 1) {
    echo "<script>alert('Your session has expired. Please log in again.');</script>";
}

// Update last timestamp for session
$_SESSION['last_timestamp'] = time();

// Preload username and password from cookies if available
if (isset($_COOKIE['name']) && isset($_COOKIE['password'])) {
    $user_name = $_COOKIE['name'];
    $password = $_COOKIE['password'];
} else {
    $user_name = $password = "";
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // Sanitize and escape input values
    $user_name = stripslashes($_POST['name']);
    $user_name = mysqli_real_escape_string($con, $user_name);
    $password = stripslashes($_POST['password']);
    $password = mysqli_real_escape_string($con, $password);

    // Basic validation: ensure non-empty and non-numeric username
    if (!empty($user_name) && !empty($password) && !is_numeric($user_name)) {

        // Special admin check: if the credentials are exactly "admin"
        if ($user_name === "admin" && $password === "admin") {
            // Set session variables for the admin user
            $_SESSION['username'] = "admin";
            $_SESSION['user_id'] = 0; // Admin user id can be set to 0 or any special value
            $_SESSION['last_activity'] = time();
			$_SESSION['is_admin'] = true;

            // If "remember me" is checked, set the cookies for admin as well
            if (isset($_POST['rememberMe'])) {
                setcookie('remember_me', '1', time() + (30 * 24 * 60 * 60), "/");
                setcookie('name', 'admin', time() + (30 * 24 * 60 * 60), "/");
                setcookie('password', 'admin', time() + (30 * 24 * 60 * 60), "/");
            }
            else {
                // Clear cookies if rememberMe is not checked
                setcookie('name', '', time() - 3600, "/");
                setcookie('password', '', time() - 3600, "/");
                setcookie('remember_me', '', time() - 3600, "/");
            }

            // Redirect to the management page
            header("Location: admin.php");
            exit();
        }

        // Otherwise, proceed with the normal user login:
        // Query database for the user (using correct table and column names)
        $query = "SELECT * FROM `user` WHERE name = '$user_name'";
        $result = mysqli_query($con, $query) or die(mysqli_error($con));
        
        if ($result && mysqli_num_rows($result) > 0) {
            $user_data = mysqli_fetch_assoc($result);
        
            // Compare stored password with the provided one (using plain text comparison)
            if ($user_data['password'] === $password) {

                // Set session variables for the logged-in user
                $_SESSION['username'] = $user_data['name'];
                $_SESSION['user_id'] = $user_data['ID'];
                $_SESSION['last_activity'] = time();

                 // Log login action
    $log_user_id = $user_data['ID'];
    $log_action = 'Login';
    $log_details = 'User logged in from IP: ' . $_SERVER['REMOTE_ADDR'];
    $log_stmt = $con->prepare("INSERT INTO logs (user_id, action, details) VALUES (?, ?, ?)");
    $log_stmt->bind_param("iss", $log_user_id, $log_action, $log_details);
    $log_stmt->execute();
    $log_stmt->close();
                // Remember me (if checked)
                if (isset($_POST['rememberMe'])) {
                    setcookie('remember_me', '1', time() + (30 * 24 * 60 * 60), "/");
                    setcookie('name', $user_name, time() + (30 * 24 * 60 * 60), "/");
                    setcookie('password', $password, time() + (30 * 24 * 60 * 60), "/");
                }else {
                    // Clear cookies if rememberMe is not checked
                    setcookie('name', '', time() - 3600, "/");
                    setcookie('password', '', time() - 3600, "/");
                    setcookie('remember_me', '', time() - 3600, "/");
                }

                // Redirect to your normal index page (or user homepage)
                header("Location: index.php?name=" . urlencode($user_data['name']));
                exit();
            } else {
                echo "<script>alert('Wrong Password');</script>";
            }
        } else {
            echo "<script>alert('Wrong Username');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <!-- Refresh page every 60 seconds -->
    <meta http-equiv="refresh" content="60">
    <title>User Login</title>
    <link rel="stylesheet" href="https://cdn.staticfile.org/font-awesome/4.7.0/css/font-awesome.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="login.css">
</head>
<body>
<div id="box" class="translatable">
    <form method="post" action="">
        <div>
            <div id="hea">home</div>
            <div class="content">
                <div class="item">
                    <img src="user.png" alt="user icon" class="icon">
                    <input class="translatable" id="text" type="text" name="name" placeholder="username"
                        value="<?php echo htmlspecialchars($user_name); ?>"><br><br>
                </div>
                <div class="item">
                    <img src="password.png" alt="password icon" class="icon2">
                    <input class="translatable" id="text" type="password" required name="password"
                        placeholder="password" autocomplete="off"
                        value="<?php echo htmlspecialchars($password); ?>"><br><br>
                </div>
                
                <div class="item2">
    <input type="checkbox" name="rememberMe" id="rememberMe" <?php echo isset($_COOKIE['rememberMe']) ? 'checked' : ''; ?>>
    <label for="rememberMe">Remember Me</label><br><br>
</div>
                <a id="forget" href="forget.php">Forget Password?</a><br><br>
                <button type="submit" class="button">LOGIN</button>
            </div>
        </div>
    </form>
    <p class="translatable" id="sign">Don't have an account?<a href="signup.php"> Register</a><br><br></p>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
<script>
    var dropdowns = document.querySelectorAll(".dropdown");
    for (var i = 0; i < dropdowns.length; i++) {
        dropdowns[i].addEventListener('click', function(e) {
            for (var x = 0; x < dropdowns.length; x++) {
                dropdowns[x].querySelector(".dropdown-content").classList.add("hide");
            }
            e.currentTarget.querySelector(".dropdown-content").classList.toggle("hide");
        });
    }
</script>

</body>
</html>