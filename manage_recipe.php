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
$query = "SELECT * FROM recipe ORDER BY ID $order";
$result = $con->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Recipe Management</title>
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
        img.thumbnail {
            width: 80px;
            height: auto;
            border-radius: 5px;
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

    <h2>Recipe Competition Entries Management (Admin Only)</h2>

    <table>
        <thead>
            <tr>
                <th>Recipe ID</th>
                <th>Title</th>
                <th>Food Name</th>
                <th>Step Count</th>
                <th>Ingredients</th>
                <th>Image</th>
                <th>Submitted By</th>
                <th>Votes</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <?php 
                        $stepCount = substr_count(trim($row['steps']), "\n") + 1;
                        if (trim($row['steps']) === '') $stepCount = 0;
                        $hasImage = !empty($row['recipe_image']) && file_exists($row['recipe_image']);
                        $ingredientsComma = implode(', ', array_filter(array_map('trim', preg_split("/\r?\n/", $row['ingredients']))));
                    ?>
                    <tr>
                        <td><?= $row['ID'] ?></td>
                        <td><?= htmlspecialchars($row['recipe_title']) ?></td>
                        <td><?= htmlspecialchars($row['food_name']) ?></td>
                        <td><?= $stepCount ?> step(s)</td>
                        <td><?= htmlspecialchars($ingredientsComma) ?></td>
                        <td>
                            <?php if ($hasImage): ?>
                                <img src="<?= htmlspecialchars($row['recipe_image']) ?>" alt="Recipe Image" class="thumbnail">
                            <?php else: ?>
                                <span style="color:gray;">No Image</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($row['submitted_by']) ?></td>
                        <td><?= $row['Vote'] ?></td>
                        <td><?= $row['created_at'] ?></td>
                        <td class="actions">
                            <a href="edit_recipe.php?id=<?= $row['ID'] ?>">Edit</a>
                            <a class="delete" href="delete_recipe.php?id=<?= $row['ID'] ?>" onclick="return confirm('Delete this recipe?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="10">No recipes found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
