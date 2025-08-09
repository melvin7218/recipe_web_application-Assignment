<?php
session_start();
include("DB.php");

// Only allow access if logged in and is admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    echo "<script>alert('Access denied. Admins only.'); window.location.href='login.php';</script>";
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('Invalid user ID.'); window.location.href='manage_users.php';</script>";
    exit();
}

$userId = intval($_GET['id']);
$message = "";

// Fetch user data
$stmt = $con->prepare("SELECT * FROM user WHERE ID = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo "<script>alert('User not found.'); window.location.href='manage_users.php';</script>";
    exit();
}
$user = $result->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $password = trim($_POST['password']);

    // Validate password: no spaces allowed
    if (preg_match('/\s/', $password)) {
        $message = "<div class='alert alert-danger'>Password must not contain spaces.</div>";
    } elseif (strtolower($name) === 'admin' && strtolower($password) === 'admin') {
        $message = "<div class='alert alert-danger'>Username and password cannot both be 'admin'.</div>";
    } else {
        // Check for duplicate name (excluding current user)
        $checkStmt = $con->prepare("SELECT ID FROM user WHERE name = ? AND ID != ?");
        $checkStmt->bind_param("si", $name, $userId);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows > 0) {
            $message = "<div class='alert alert-danger'>Username already taken. Please choose another.</div>";
        } else {
            // Proceed with update
            $stmt = $con->prepare("UPDATE user SET name = ?, password = ? WHERE ID = ?");
            $stmt->bind_param("ssi", $name, $password, $userId);

            if ($stmt->execute()) {
                // Log the update as Admin
                $logStmt = $con->prepare("INSERT INTO logs (user_id, action, details) VALUES (?, 'Edit User', ?)");
                $logDetail = "Admin edited user: $name (ID: $userId)";
                $adminId = 0;
                $logStmt->bind_param("is", $adminId, $logDetail);
                $logStmt->execute();
                $logStmt->close();

                echo "<script>alert('User updated successfully.'); window.location.href='manage_users.php';</script>";
                exit();
            } else {
                $message = "<div class='alert alert-danger'>Error updating user.</div>";
            }
            $stmt->close();
        }
        $checkStmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="edit_user.css">
  
</head>
<body>
<form method="POST">
    <h2>Edit User</h2>
    <?= $message ?>
    <label>Name:</label>
    <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>

    <label>Email:</label>
    <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>

    <label>Mobile:</label>
    <input type="text" value="<?= htmlspecialchars($user['mobile']) ?>" disabled>

    <label>Password:</label>
    <input type="text" name="password" value="<?= htmlspecialchars($user['password']) ?>" required>

    <button type="submit">Update User</button>
</form>
<a href="manage_users.php" class="btn btn-secondary back-btn">&larr; Back to User Management</a>
</body>
</html>