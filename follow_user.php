<?php
session_start();
include("DB.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['follow_user_id'])) {
    $follow_user = $_POST['follow_user_id'];
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];

    if (empty($follow_user) || empty($user_id) || empty($username)) {
        echo "Missing data: follow_user=$follow_user, user_id=$user_id, username=$username";
        exit;
    }

    if ($user_id == $follow_user) {
        // Return an error or show a message
        echo "You cannot follow yourself!";
        exit; // Stop further execution
    }

    // Check if already followed
    $check = $con->prepare("SELECT id FROM follow WHERE follow_user = ? AND user_id = ?");
    $check->bind_param("ii", $follow_user, $user_id);
    $check->execute();
    $check_result = $check->get_result();

    if ($check_result->num_rows > 0) {
        // Unfollow (delete record)
        $delete = $con->prepare("DELETE FROM follow WHERE follow_user = ? AND user_id = ?");
        $delete->bind_param("ii", $follow_user, $user_id);
        $delete->execute();
        echo "unfollowed";
    } else {
        // Follow (insert record)
        $insert = $con->prepare("INSERT INTO follow (follow_user, username, user_id, created_at) VALUES (?, ?, ?, NOW())");
        $insert->bind_param("isi", $follow_user, $username, $user_id);
        $insert->execute();
        echo "followed";
    }
}
?>
