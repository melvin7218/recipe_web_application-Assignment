<?php
session_start();
include("DB.php");

if (isset($_POST['post_id']) && isset($_SESSION['user_id'])) {
    $post_id = (int)$_POST['post_id'];
    $user_id = $_SESSION['user_id'];

    $check = $con->query("SELECT id, liked FROM comment WHERE post_id = $post_id AND user_id = $user_id");
    if ($check->num_rows > 0) {
        $row = $check->fetch_assoc();
        $new_like = $row['liked'] ? 0 : 1;
        $con->query("UPDATE comment SET liked = $new_like WHERE id = {$row['id']}");
        echo json_encode(['success' => true, 'liked' => $new_like]);
    }
}
?>