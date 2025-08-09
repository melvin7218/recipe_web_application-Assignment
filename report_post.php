<?php
session_start();
include("DB.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post_id'])) {
    $post_id = $_POST['post_id'];
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];

    // Check if already reported
    $check = $con->prepare("SELECT id FROM report WHERE post_id = ? AND user_id = ?");
    $check->bind_param("ii", $post_id, $user_id);
    $check->execute();
    $check_result = $check->get_result();

    if ($check_result->num_rows > 0) {
        header("Location: community.php?report=exists");
        exit();
    }

    // Insert new report
    $sql = "INSERT INTO report (post_id, username, user_id, created_at)
            VALUES (?, ?, ?, NOW())";

    $stmt = $con->prepare($sql);
    $stmt->bind_param("isi", $post_id, $username, $user_id);

    if ($stmt->execute()) {
        echo "Report submitted successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $con->close();
    exit();
}
?>
