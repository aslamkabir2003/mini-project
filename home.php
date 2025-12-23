<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f9f9f9; color: #333; padding: 20px; }
        .container { width: 80%; margin: 20px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        textarea, button { width: 100%; padding: 10px; margin-top: 10px; }
        .post { border-bottom: 1px solid #ddd; padding-bottom: 10px; margin-bottom: 10px; }
        .comment { margin-left: 20px; }
        a, .logout { color: #4CAF50; text-decoration: none; float: right; margin: 10px; }
        a:hover, .logout:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <a href="logout.php" class="logout">Logout</a>
        <h1>Welcome to the Mini Social Media Platform</h1>
        <hr>
        <form action="create_post.php" method="POST">
            <textarea name="content" placeholder="What's on your mind?" required></textarea>
            <button type="submit">Post</button>
        </form>
        <hr>
        <?php
        $sql = "SELECT p.id, p.content, p.created_at, u.username FROM posts p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC";
        $posts = $conn->query($sql);

        if ($posts->num_rows > 0) {
            while ($post = $posts->fetch_assoc()) {
                echo "<div class='post'>";
                echo "<p><strong>{$post['username']}</strong> ({$post['created_at']})</p>";
                echo "<p>{$post['content']}</p>";
                echo "<a href='like_post.php?post_id={$post['id']}'>Like</a>";

                // Display comments
                $comment_sql = "SELECT c.content, u.username FROM comments c JOIN users u ON c.user_id = u.id WHERE post_id = '{$post['id']}' ORDER BY c.created_at DESC";
                $comments = $conn->query($comment_sql);
                if ($comments->num_rows > 0) {
                    while ($comment = $comments->fetch_assoc()) {
                        echo "<div class='comment'><strong>{$comment['username']}:</strong> {$comment['content']}</div>";
                    }
                }

                // Add comment form
                echo "<form action='comment_post.php' method='POST'>";
                echo "<input type='hidden' name='post_id' value='{$post['id']}'>";
                echo "<input type='text' name='content' placeholder='Add a comment...' required>";
                echo "<button type='submit'>Comment</button>";
                echo "</form>";
                echo "</div>";  // close post div
            }
        } else {
            echo "<p>No posts to display.</p>";
        }
        ?>
    </div>
</body>
</html>
