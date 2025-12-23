<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['post_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$post_id = $_GET['post_id'];

// Check if already liked
$check = $conn->query("SELECT id FROM likes WHERE user_id = '$user_id' AND post_id = '$post_id'");
if ($check->num_rows == 0) {
    $sql = "INSERT INTO likes (user_id, post_id) VALUES ('$user_id', '$post_id')";
    $conn->query($sql);
}

header('Location: home.php');
exit();
?>
