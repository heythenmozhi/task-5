<?php
session_start();
require '../config/db.php';

$search = $_GET['search'] ?? '';

$page = max(1, (int)($_GET['page'] ?? 1));

$limit = 5;
$offset = ($page - 1) * $limit;

$stmt = $pdo->prepare(
"SELECT posts.*, users.username
FROM posts
JOIN users
ON posts.user_id = users.id
WHERE title LIKE ?
OR content LIKE ?
ORDER BY posts.id DESC
LIMIT $limit OFFSET $offset"
);

$term = "%$search%";

$stmt->execute([$term, $term]);

?>

<h2>All Posts</h2>

<form method="GET">

<input
type="text"
name="search"
placeholder="Search">

<button>
Search
</button>

</form>

<hr>

<?php foreach($stmt as $post): ?>

<h3>
<?= htmlspecialchars($post['title']) ?>
</h3>

<p>
<?= htmlspecialchars($post['content']) ?>
</p>

<small>
By <?= $post['username'] ?>
</small>

<br><br>

<a href="edit.php?id=<?= $post['id'] ?>">
Edit
</a>

<?php if(isset($_SESSION['role']) &&
$_SESSION['role']=='admin'): ?>

|

<a href="delete.php?id=<?= $post['id'] ?>">
Delete
</a>

<?php endif; ?>

<hr>

<?php endforeach; ?>