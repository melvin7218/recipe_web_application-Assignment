<?php
session_start();
include("DB.php");

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    echo "<script>alert('Access denied. Admins only.'); window.location.href='login.php';</script>";
    exit();
}

if (!isset($_GET['id'])) {
    die("Post ID is required.");
}

$post_id = (int)$_GET['id'];

// Fetch the post before POST handling
$stmt = $con->prepare("SELECT * FROM post WHERE ID = ?");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Post not found.");
}

$post = $result->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['post_title']);
    $content = trim($_POST['post_content']);
    $newImageName = $post['images']; // Keep old image by default

    // Check if a new image was uploaded
    if (!empty($_FILES['new_image']['name'])) {
        $uploadDir = 'images/post/';
        $imageName = basename($_FILES['new_image']['name']);
        $imageExt = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];

        // Validate extension
        if (!in_array($imageExt, $allowedExts)) {
            echo "<script>alert('Invalid image format. Allowed: JPG, JPEG, PNG, GIF.'); window.history.back();</script>";
            exit();
        }

        // Validate size (max 2MB)
        if ($_FILES['new_image']['size'] > 2 * 1024 * 1024) {
            echo "<script>alert('Image too large. Max size is 2MB.'); window.history.back();</script>";
            exit();
        }

        // Validate real image
        if (!getimagesize($_FILES['new_image']['tmp_name'])) {
            echo "<script>alert('Uploaded file is not a valid image.'); window.history.back();</script>";
            exit();
        }

        // Passed validation: upload image
        $uniqueName = uniqid('post_', true) . '.' . $imageExt;
        $targetPath = $uploadDir . $uniqueName;

        if (move_uploaded_file($_FILES['new_image']['tmp_name'], $targetPath)) {
            $newImageName = $uniqueName;
        } else {
            echo "<script>alert('Failed to upload image. Please try again.'); window.history.back();</script>";
            exit();
        }
    }

// Update post with or without new image
$stmt = $con->prepare("UPDATE post SET post_title = ?, post_content = ?, images = ? WHERE ID = ?");
$stmt->bind_param("sssi", $title, $content, $newImageName, $post_id);


    if ($stmt->execute()) {
        // Log the update as Admin (user_id = 0)
        $logStmt = $con->prepare("INSERT INTO logs (user_id, action, details) VALUES (?, 'Edit Post', ?)");
        $adminId = 0;
        $logDetail = "Admin edited post: $title (ID: $post_id)";
        $logStmt->bind_param("is", $adminId, $logDetail);
        $logStmt->execute();
        $logStmt->close();

        echo "<script>alert('Post updated successfully.'); window.location.href='manage_report.php';</script>";
    } else {
        echo "<script>alert('Failed to update post.');</script>";
    }
    $stmt->close();
    exit();
}

$stmt = $con->prepare("SELECT * FROM post WHERE ID = ?");
$stmt->bind_param("i", $post_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Post not found.");
}

$post = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <style>
        body { font-family: Arial; background: #f9f9f9; padding: 20px; }
        form { background: white; padding: 20px; border-radius: 10px; max-width: 600px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; }
        button, .back-btn { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; text-align: center; display: inline-block; }
        button:hover, .back-btn:hover { background: #0056b3; }
        .back-container { text-align: center; margin-top: 20px; }
    </style>
</head>
<body>
<h2 style="text-align:center">Edit Community Post</h2>
<form method="POST" enctype="multipart/form-data">
    <label>Post Title:</label>
    <input type="text" name="post_title" value="<?= htmlspecialchars($post['post_title']) ?>" required>

    <label>Post Content:</label>
    <textarea name="post_content" rows="10" required><?= htmlspecialchars($post['post_content']) ?></textarea>

    <label>Current Image:</label><br>
    <?php if (!empty($post['images'])): ?>
        <img src="images/post/<?= htmlspecialchars($post['images']) ?>" alt="Post Image" style="max-width:600px; margin-bottom:10px;"><br>
    <?php else: ?>
        <span style="color:gray;">No image</span><br>
    <?php endif; ?>

    <label>Upload New Image (optional):</label>
    <input type="file" name="new_image" accept="image/*">

    <button type="submit">Update Post</button>
</form>


<div class="back-container">
    <a href="manage_report.php" class="back-btn">&larr; Back to Post Management</a>
</div>
</body>
</html>
