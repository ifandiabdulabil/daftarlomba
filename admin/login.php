<?php
session_start();
include '../config/database.php';

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = md5($_POST['password']);

    $q = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$user' AND password='$pass'");
    if (mysqli_num_rows($q) > 0) {
        $_SESSION['admin'] = $user;
        header("Location: dashboard.php");
    }
}
?>
<form method="POST">
    <input name="username" placeholder="Username">
    <input type="password" name="password" placeholder="Password">
    <button name="login">Login</button>
</form> 