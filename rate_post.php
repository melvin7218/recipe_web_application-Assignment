<?php
session_start();
include("DB.php");

if (isset($_POST['post_id'], $_POST['rating'], $_SESSION['user_id'])) {
    $post_id = (int)$_POST['post_id'];
    $rating = (int)$_POST['rating'];
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];

    $stmt = $con->prepare("SELECT id FROM comment WHERE post_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $post_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Update rating
        $stmt = $con->prepare("UPDATE comment SET rating = ? WHERE post_id = ? AND user_id = ?");
        $stmt->bind_param("iii", $rating, $post_id, $user_id);
        $stmt->execute();
    } else {
        // Insert new
        $comment = '';
        $liked = 0;
        $stmt = $con->prepare("INSERT INTO comment (post_id, user_id, username, comment, liked, rating) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iissii", $post_id, $user_id, $username, $comment, $liked, $rating);
        $stmt->execute();
    }

    echo "Rating saved";
} else {
    echo "Invalid request";
}
?>
