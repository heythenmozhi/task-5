<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

if (isset($_POST['add'])) {

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if (!empty($title) && !empty($content)) {

        $stmt = $pdo->prepare(
            "INSERT INTO posts(title,content,user_id)
             VALUES(?,?,?)"
        );

        $stmt->execute([
            $title,
            $content,
            $_SESSION['user_id']
        ]);

        header("Location: view.php");
        exit();
    }
}
?>

<h2>Add Post</h2>

<form method="POST">

    <input
        type="text"
        name="title"
        placeholder="Title"
        required>

    <br><br>

    <textarea
        name="content"
        rows="5"
        cols="40"
        placeholder="Content"
        required></textarea>

    <br><br>

    <button name="add">
        Add Post
    </button>

</form>