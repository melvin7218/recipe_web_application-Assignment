<?php
session_start();
include("DB.php"); // MySQLi connection in $con

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $enteredOtp = $_POST["otp"];
    $newPassword = $_POST["new_pass"];
    $confirmPassword = $_POST["c_pass"];

    // Retrieve email from session (preferred method)
    if (isset($_SESSION['user_email'])) {
        $email = $_SESSION['user_email'];
    } else {
        die("Session expired or email not set. Restart the reset process.");
    }

    // Verify OTP expiration (10 mins validity)
    $otpValidDuration = 300; // 5 minutes
    if (!isset($_SESSION['otp'], $_SESSION['otp_generated_at'])) {
        die("OTP not set. Request new OTP.");
    }

    if ((time() - $_SESSION['otp_generated_at']) > $otpValidDuration) {
        unset($_SESSION['otp']);
        die("OTP expired. Request new OTP.");
    }

    // Check OTP correctness
    if ($enteredOtp != $_SESSION['otp']) {
        echo "<script>alert('Incorrect OTP. Try again.');window.location.href='forget.php';</script>";
        exit();
    }

    // Confirm new passwords match
    if ($newPassword !== $confirmPassword) {
        echo "<script>alert('Passwords do not match.');history.back();</script>";
        exit();
    }

    // Store plain password (no hashing)
    $plainPassword = $newPassword;

    // Make sure user ID is set
    if (!isset($_SESSION['user_id'])) {
        die("User ID not set. Cannot continue.");
    }
    $userId = $_SESSION['user_id'];

    // Update password using user ID
    $stmt = $con->prepare("UPDATE user SET password = ? WHERE ID = ?");
    if ($stmt) {
        $stmt->bind_param("si", $plainPassword, $userId);
        if ($stmt->execute()) {
            // Log the password reset
    $logStmt = $con->prepare("INSERT INTO logs (user_id, action, details) VALUES (?, 'Password Reset', ?)");
    $logDetail = "User reset password.";
    $logStmt->bind_param("is", $userId, $logDetail);
    $logStmt->execute();
    $logStmt->close();
            unset($_SESSION['otp'], $_SESSION['otp_generated_at'], $_SESSION['user_email'], $_SESSION['ID']);
            echo "<script>alert('Password updated successfully.'); window.location.href='login.php';</script>";
        } else {
            echo "<script>alert('Error updating password: " . addslashes($stmt->error) . "');</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Database error: " . addslashes($con->error) . "');</script>";
    }

    exit();
} else {
    // GET request displays reset form
    if (!isset($_GET['email']) && !isset($_SESSION['user_email'])) {
        die("Invalid access.");
    }

    // Save email to session if coming via GET
    if (isset($_GET['email'])) {
        $_SESSION['user_email'] = $_GET['email'];
    }

    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="reset.css">
    <style>
        .countdown {
            text-align: center;
            color: #dc3545;
            font-weight: bold;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="form">
        <h2>Reset Password</h2>

        <!-- Countdown Timer -->
        <div class="countdown">
            <span id="countdown">Time remaining: 5:00</span>
        </div>

        <form method="POST" action="reset.php" autocomplete="off">
            <div class="input">
                <input type="text" name="otp" placeholder="Enter OTP" required>
                <label>OTP</label>
                <span></span>
            </div>

            <div class="input">
                <input type="password" name="new_pass" placeholder="New Password" required>
                <label>New Password</label>
                <span></span>
            </div>

            <div class="input">
                <input type="password" name="c_pass" placeholder="Confirm Password" required>
                <label>Confirm Password</label>
                <span></span>
            </div>

            <div class="submit">
                <input type="submit" value="Reset Password" class="button">
            </div>
        </form>
    </div>

    <!-- Countdown Script -->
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
                window.location.href = 'login.php';
            }, 3000);
        }
    }, 1000);
</script>
</body>
</html>

    <?php
}
?>
