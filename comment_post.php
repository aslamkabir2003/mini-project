<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['content']) && isset($_POST['post_id'])) {
    $content = $conn->real_escape_string($_POST['content']);
    $user_id = $_SESSION['user_id'];
    $post_id = $_POST['post_id'];

    $sql = "INSERT INTO comments (user_id, post_id, content, created_at) VALUES ('$user_id', '$post_id', '$content', NOW())";
    $conn->query($sql);
}

header('Location: home.php');
exit();
?>
