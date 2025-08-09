<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// If using Composer, consider:
// require 'vendor/autoload.php';

// Otherwise, require individual PHPMailer files:
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

// Retrieve the user email from session
if (isset($_SESSION['user_email']) && isset($_SESSION['user_name'])) {
    $user_email = $_SESSION['user_email'];
    $user_name = $_SESSION['user_name'];
    $ID = $_SESSION['user_id'] ;
} else {
    die("User email or username is not set.");
}

// Generate a 6-digit OTP and store it with a timestamp (valid for 10 minutes)
$otp = mt_rand(100000, 999999);
$_SESSION['otp'] = $otp;
$_SESSION['otp_generated_at'] = time();

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'yewyap02@gmail.com';
    $mail->Password   = 'euvc zzpv gsmr mfyl'; // Use app-specific password if using 2FA.
    $mail->SMTPSecure = 'ssl';
    $mail->Port       = 465;

    // Recipients
    $mail->setFrom('yewyap02@gmail.com', 'Your Site Name');
    $mail->addAddress($user_email);

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'OTP Verification';
    $mail->Body    = '<p>Dear ' . htmlspecialchars($user_name) . ',</p>
                      <p>Your One-Time Password (OTP) for resetting password is:</p>
                      <h2>' . $otp . '</h2>
                      <p>This OTP is valid for the next 5 minutes.</p>';

    $mail->send();
    echo "<script>
            alert('OTP sent successfully');
            window.location.href='reset.php?email=" . urlencode($user_email) . "';
          </script>";
} catch (Exception $e) {
    echo "<script>
            alert('Failed to send email. Mailer Error: " . $mail->ErrorInfo . "');
            document.location.href='forget.php';
          </script>";
}
?>