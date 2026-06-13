<?php
session_start();
require '../config/db.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare(
        "SELECT * FROM users
         WHERE username=?"
    );

    $stmt->execute([$username]);

    $user = $stmt->fetch();

    if($user &&
       password_verify(
           $password,
           $user['password']
       )){

        $_SESSION['user_id'] =
        $user['id'];

        $_SESSION['username'] =
        $user['username'];

        $_SESSION['role'] =
        $user['role'];

        header(
        "Location: ../posts/view.php"
        );
    }
}
?>

<form method="POST">

<input
type="text"
name="username"
required>

<input
type="password"
name="password"
required>

<button name="login">
Login
</button>

</form>