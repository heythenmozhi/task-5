<?php
require '../config/db.php';

if(isset($_POST['register'])){

    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare(
        "INSERT INTO users(username,password)
         VALUES(?,?)"
    );

    $stmt->execute([$username,$password]);

    header("Location: login.php");
}
?>

<form method="POST">

<input
type="text"
name="username"
placeholder="Username"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button name="register">
Register
</button>

</form>