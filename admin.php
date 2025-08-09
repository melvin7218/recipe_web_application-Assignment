<?php
session_start();

// Only allow access if logged in as admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    echo "<script>alert('Access denied. Admins only.'); window.location.href='login.php';</script>";
    exit();
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/admin.css"> <!-- Optional external CSS -->
    
    
</head>
<body>

<div class="admin-box">
    <h2>Welcome, Admin</h2>
    <p>You are logged in as <strong>Admin</strong></p>
    <div class="admin-links">
    <a href="manage_users.php">Manage Users</a>
    <a href="view/admin_recipes.php">Manage User Recipes</a>
    <a href="view_log.php">View Logs</a>
    <a href="manage_community.php">Manage community post</a>
    <a href="manage_report.php">Manage community post report</a>

   
</div>

    <form method="POST" action="logout.php">
        <button type="submit" class="logout-btn">Logout</button>
    </form>
</div>

</body>
</html>