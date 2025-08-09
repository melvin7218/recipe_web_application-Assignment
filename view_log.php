<?php
session_start();
include("DB.php");

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    echo "<script>alert('Access denied. Admins only.'); window.location.href='login.php';</script>";
    exit();
}

// Handle sort order (default to DESC)
$order = (isset($_GET['order']) && strtolower($_GET['order']) === 'asc') ? 'ASC' : 'DESC';

$query = "SELECT logs.user_id, logs.details, logs.timestamp, user.email, user.name 
          FROM logs 
          LEFT JOIN user ON logs.user_id = user.id 
          ORDER BY logs.timestamp $order";

$result = $con->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Logs</title>
    <link rel="stylesheet" href="view_log.css">
</head>
<body>

<div class="top-bar">
    <h2>System Logs</h2>
    <form method="GET">
        <label for="order">Sort:</label>
        <select name="order" class="sort-select" onchange="this.form.submit()">
            <option value="desc" <?= $order === 'DESC' ? 'selected' : '' ?>>Newest First</option>
            <option value="asc" <?= $order === 'ASC' ? 'selected' : '' ?>>Oldest First</option>
        </select>
    </form>
</div>

<a href="admin.php" class="back-link">&larr; Back to Admin Dashboard</a>

<table>
    <thead>
        <tr>
            <th>User ID</th>
            <th>Username</th>
            <th>User Email</th>
            <th>Action</th>
            <th>Timestamp</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr class="<?= ($row['user_id'] == 0) ? 'admin-log' : '' ?>">
                    <td><?= htmlspecialchars($row['user_id']) ?></td>
                    <td><?= ($row['user_id'] == 0) ? 'Admin' : htmlspecialchars($row['name'] ?? 'N/A') ?></td>
                    <td><?= ($row['user_id'] == 0) ? 'N/A' : htmlspecialchars($row['email'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($row['details'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($row['timestamp']) ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5">No logs found.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>
