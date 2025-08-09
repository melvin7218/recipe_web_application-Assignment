<?php
session_start();
include("DB.php"); // This file creates your MySQLi connection stored in $conn

// Include PHPMailer classes (adjust paths as needed)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

if (isset($_POST['submit'])) {
    // Retrieve form data
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $mobile   = trim($_POST['mobile']);
    $password = trim($_POST['password']); // Plain text password (not recommended)

    // 🚫 Prevent using reserved admin credentials
if (strtolower($name) === 'admin' && strtolower($password) === 'admin') {
    $_SESSION['error_message'] = "You cannot register using reserved admin credentials.";
    $_SESSION['email'] = $email;
    $_SESSION['mobile'] = $mobile;
    $_SESSION['password'] = $password;
    header("Location: signup.php");
    exit();
}
    if (empty($password) || preg_match('/^\s+$/', $password)) {
        $_SESSION['error_message'] = "Password cannot be empty or contain only spaces.";
        $_SESSION['email'] = $email;
        $_SESSION['mobile'] = $mobile;
        $_SESSION['password'] = $password;
        header("Location: signup.php");
        exit();
    }
    // Check if username already exists
    $query = "SELECT * FROM user WHERE name = ?";
    $stmt = $con->prepare($query);
    if (!$stmt) {
        die("Prepare failed: " . $con->error);
    }
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $_SESSION['error_message'] = "Username already exists. Please try another one.";
        $_SESSION['email'] = $email;
        $_SESSION['mobile'] = $mobile;
        $_SESSION['password'] = $password;
        header("Location: signup.php");
        exit();
    } else {
        // Save registration data in session (do not insert into database yet)
        $_SESSION['reg_data'] = [
            'name'     => $name,
            'email'    => $email,
            'mobile'   => $mobile,
            'password' => $password
        ];
        $_SESSION['user_email'] = $email;

        // Generate a 6-digit OTP and store it with a timestamp (valid for 10 minutes)
        $otp = mt_rand(100000, 999999);
        $_SESSION['otp'] = $otp;
        $_SESSION['otp_generated_at'] = time();

        // Send OTP via email using PHPMailer
        $mail = new PHPMailer(true);
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'yewyap02@gmail.com';
            $mail->Password   = 'euvc zzpv gsmr mfyl'; // Use an app-specific password if using 2FA.
            $mail->SMTPSecure = 'ssl';
            $mail->Port       = 465;

            // Recipients
            $mail->setFrom('yewyap02@gmail.com', 'OTP for Email Verification');
            $mail->addAddress($email);

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Your OTP for Email Verification';
            $mail->Body    = '<p>Your One-Time Password (OTP) for email verification is:</p>
                              <h2>' . $otp . '</h2>
                              <p>This OTP is valid for 5 minutes.</p>';

            $mail->send();
            $_SESSION['success_message'] = " An OTP has been sent to your email.";
            header("Location: verify.php?email=" . urlencode($email));
            exit();
        } catch (Exception $e) {
            $_SESSION['error_message'] = "Error sending OTP: " . $mail->ErrorInfo;
            header("Location: signup.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Register Page</title>
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
  <!-- FontAwesome CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <!-- Custom CSS -->
  <link rel="stylesheet" href="signup.css">
</head>
<body>
<div class="container my-5">
    <div class="card">
        <div class="card-body">
            <div class="col-md-5">
                <img src="register.png" alt="Image" class="img-fluid">
            </div>
            <div class="col-md-7 form-container translatable" style="background: linear-gradient(to right, #e6e6ff, #ffffff);">
                <?php
                if (isset($_SESSION['error_message'])) {
                    echo '<div id="errorAlert" class="alert alert-danger" role="alert">' . htmlspecialchars($_SESSION['error_message']) . '</div>';
                    unset($_SESSION['error_message']);
                }
                ?>
                <h2 class="mb-4">REGISTER</h2>
                <form method="post">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" class="form-control translatable" placeholder="Enter Your Name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control translatable" placeholder="Enter Your Email" name="email" autocomplete="off" value="<?php echo isset($_SESSION['email']) ? $_SESSION['email'] : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Mobile</label>
                        <input pattern="([0]{1}[0-9]{2}-[0-9]{8})|([0]{1}[0-9]{2}-[0-9]{7})" type="text" class="form-control translatable" placeholder="Enter Your Mobile Number" name="mobile" autocomplete="off" value="<?php echo isset($_SESSION['mobile']) ? $_SESSION['mobile'] : ''; ?>" required>
                        <small class="form-text text-muted">Make sure it is in this format 0xx-xxxxxxx</small>
                    </div>
                    <div class="form-group">
    <label>Password</label>
    <div class="input-group">
        <input type="password" id="password" class="form-control translatable" placeholder="Enter Your Password" name="password" autocomplete="off" value="<?php echo isset($_SESSION['password']) ? $_SESSION['password'] : ''; ?>" required>
        <div class="input-group-append">
            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                <i class="fa fa-eye-slash" id="toggleIcon"></i>
            </button>
        </div>
    </div>
</div>
                    <button type="submit" class="btn btn-primary" name="submit">Confirm</button>
                    <p class="mt-3">Already have an account? <a href="login.php">Login</a></p>
                </form>
            </div>
        </div>
    </div>
</div>
<?php
// Clear stored form data
unset($_SESSION['email']);
unset($_SESSION['mobile']);
unset($_SESSION['password']);
?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
<script>
document.getElementById('togglePassword').addEventListener('click', function () {
    const passwordInput = document.getElementById('password');
    const icon = document.getElementById('toggleIcon');

    const isPassword = passwordInput.type === 'password';
    passwordInput.type = isPassword ? 'text' : 'password';
    icon.classList.toggle('fa-eye');
    icon.classList.toggle('fa-eye-slash');
});
</script>
<script>
    // Hide the error alert after 3 seconds (3000 milliseconds)
    setTimeout(function() {
    const errorBox = document.getElementById('errorAlert');
    if (errorBox) {
        errorBox.style.display = 'none';
    }
}, 3000);
</script>
</body>
</html>