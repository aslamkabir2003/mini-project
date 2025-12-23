<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    // Redirect to login if the user is not logged in
    header('Location: login.php');
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['content'])) {
    $content = $conn->real_escape_string($_POST['content']);
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO posts (user_id, content, created_at) VALUES ('$user_id', '$content', NOW())";

    if ($conn->query($sql) === TRUE) {
        header('Location: home.php'); // Redirect back to home after posting
        exit();
    } else {
        echo "Error posting: " . $conn->error;
    }

    $conn->close();
} else {
    // If no content is posted, redirect back to home
    header('Location: home.php');
    exit();
}
?>
