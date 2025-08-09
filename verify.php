<?php
session_start();
include("DB.php"); // This file creates your MySQLi connection stored in $conn

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $enteredOtp = trim($_POST['otp']);

    // Check if OTP exists and verify expiration (10 minutes)
    $otpValidDuration = 5 * 60; // 10 minutes in seconds
    if (!isset($_SESSION['otp']) || !isset($_SESSION['otp_generated_at'])) {
        $_SESSION['error_message'] = "OTP not set. Please register again.";
        header("Location: signup.php");
        exit();
    }
    if (time() - $_SESSION['otp_generated_at'] > $otpValidDuration) {
        $_SESSION['error_message'] = "OTP has expired. Please register again.";
        header("Location: signup.php");
        exit();
    }

    // Check if OTP matches
    if ($enteredOtp == $_SESSION['otp']) {
        // OTP is verified. Now, insert the registration data into the database.
        if (isset($_SESSION['reg_data'])) {
            $regData = $_SESSION['reg_data'];
            $name     = $regData['name'];
            $email    = $regData['email'];
            $mobile   = $regData['mobile'];
            $password = $regData['password']; // Plain text, per your request

            $stmt = $con->prepare("INSERT INTO user (name, email, mobile, password) VALUES (?, ?, ?, ?)");
            if (!$stmt) {
                die("Prepare failed: " . $con->error);
            }
            $stmt->bind_param("ssss", $name, $email, $mobile, $password);
            if ($stmt->execute()) {
   // Get the inserted user's ID
   $userId = $stmt->insert_id;

   // Log the registration
   $logStmt = $con->prepare("INSERT INTO logs (user_id, action, details) VALUES (?, 'Account Registered', ?)");
   $logDetail = "User registered an account.";
   $logStmt->bind_param("is", $userId, $logDetail);
   $logStmt->execute();
   $logStmt->close();
                // Clear registration data and OTP from session before redirecting
                unset($_SESSION['reg_data'], $_SESSION['otp'], $_SESSION['otp_generated_at'], $_SESSION['user_email']);
                echo "<script>
                        alert('User registered successfully. Please log in.');
                        window.location.href = 'login.php';
                      </script>";
                exit();
            
            } else {
                $_SESSION['error_message'] = "Error inserting user: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $_SESSION['error_message'] = "Registration data not found.";
        }
    } else {
        $_SESSION['error_message'] = "Invalid OTP. Please try again.";
    }
    header("Location: verify.php" . (isset($_GET['email']) ? "?email=" . urlencode($_GET['email']) : ""));
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verify OTP</title>
  <!-- Link external CSS file for styling (create verify.css if needed) -->
  <link rel="stylesheet" href="verify.css">
  
</head>
<body>
  <div class="form">
    <h2>Verify OTP</h2>
    <div class="countdown" style="text-align:center; font-weight:bold; color:#dc3545; margin-bottom:10px;">
  <span id="countdown">Left 5 minutes</span>
</div>
    <?php
      if (isset($_SESSION['error_message'])) {
          echo '<div class="alert alert-danger">' . htmlspecialchars($_SESSION['error_message']) . '</div>';
          unset($_SESSION['error_message']);
      }
      if (isset($_SESSION['success_message'])) {
          echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['success_message']) . '</div>';
          unset($_SESSION['success_message']);
      }
    ?>
    <form method="post" action="verify.php<?php echo isset($_GET['email']) ? '?email=' . urlencode($_GET['email']) : ''; ?>" autocomplete="off">
       <div class="input">
          <input type="text" name="otp" placeholder="Enter OTP" required>
       </div>
       <div class="submit">
          <input type="submit" value="Verify Email">
       </div>
    </form>
  </div>
  <script>
    let duration = 300; // 5 minutes in seconds
    const countdownEl = document.getElementById("countdown");

    const timer = setInterval(() => {
        let minutes = Math.floor(duration / 60);
        let seconds = duration % 60;
        countdownEl.textContent = `Time remaining: ${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
        duration--;

        if (duration < 0) {
            clearInterval(timer);
            countdownEl.textContent = "OTP expired. Please request a new one.";
            setTimeout(() => {
                window.location.href = 'signup.php';
            }, 3000);
        }
    }, 1000);
</script>

</body>
</html>