<?php
session_start();
include("DB.php"); // Your DB connection ($con)

// Only allow access if logged in and is admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    echo "<script>alert('Access denied. Admins only.'); window.location.href='login.php';</script>";
    exit();
}

// Handle sort order (default to DESC)
$order = (isset($_GET['order']) && strtolower($_GET['order']) === 'asc') ? 'ASC' : 'DESC';
$query = "SELECT * FROM report ORDER BY id $order";
$result = $con->query($query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Reports - Admin</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            padding: 20px;
        }
        .container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            max-width: 1000px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .top-bar .back-link {
            font-size: 16px;
            font-weight: bold;
            color: #007BFF;
            text-decoration: none;
        }
        .top-bar form {
            margin: 0;
        }
        .top-bar select {
            font-size: 14px;
            padding: 5px 10px;
        }
        h2 {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #333;
            color: #fff;
        }
        .actions a {
            margin-right: 10px;
            text-decoration: none;
            color: #007BFF;
        }
        .actions a.delete {
            color: red;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="top-bar">
        <a href="admin.php" class="back-link">&larr; Back to Dashboard</a>
        <form method="GET">
            <label for="order">Sort:</label>
            <select name="order" onchange="this.form.submit()">
                <option value="desc" <?= $order === 'DESC' ? 'selected' : '' ?>>Newest First</option>
                <option value="asc" <?= $order === 'ASC' ? 'selected' : '' ?>>Oldest First</option>
            </select>
        </form>
    </div>

    <h2>Manage Reports (Admin Only)</h2>

    <table>
        <thead>
            <tr>
                <th>Report ID</th>
                <th>Post ID</th>
                <th>Reported By (Username)</th>
                <th>Reported User ID</th>
                <th>Report Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['post_id'] ?></td>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= $row['user_id'] ?></td>
                        <td><?= $row['created_at'] ?></td>
                        <td class="actions">
                            <a href="edit_rpost.php?id=<?= $row['post_id'] ?>">Edit</a>
                            <a class="delete" href="delete_rpost.php?id=<?= $row['post_id'] ?>" onclick="return confirm('Delete this report?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6">No reports found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
