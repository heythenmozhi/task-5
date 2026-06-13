<?php
session_start();
require '../config/db.php';

$id = $_GET['id'];

$stmt = $pdo->prepare(
"SELECT * FROM posts WHERE id=?"
);

$stmt->execute([$id]);

$post = $stmt->fetch();

if(!$post){
die("Post not found");
}

if(isset($_POST['update'])){

$title = trim($_POST['title']);
$content = trim($_POST['content']);

$stmt = $pdo->prepare(
"UPDATE posts
SET title=?, content=?
WHERE id=?"
);

$stmt->execute([
$title,
$content,
$id
]);

header("Location:view.php");
exit();
}
?>

<h2>Edit Post</h2>

<form method="POST">

<input
type="text"
name="title"
value="<?= $post['title'] ?>"
required>

<br><br>

<textarea
name="content"
rows="5"
cols="40"
required><?= $post['content'] ?></textarea>

<br><br>

<button name="update">
Update
</button>

</form>