<?php
session_start();
require '../config/db.php';

if(
!isset($_SESSION['role']) ||
$_SESSION['role']!='admin'
){
die("Access Denied");
}

$id = $_GET['id'];

$stmt = $pdo->prepare(
"DELETE FROM posts WHERE id=?"
);

$stmt->execute([$id]);

header("Location:view.php");
exit();
?>