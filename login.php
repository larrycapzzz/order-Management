<?php
session_start();
include 'Database.php';
include 'User.php';

$db = (new Database())->connect();
$user = new User($db);

if (isset($_POST['login'])) {
    $result = $user->login($_POST['username'], $_POST['password']);

    if ($result) {
        $_SESSION['user'] = $result;
        header("Location: dashboard.php");
    } else {
        echo "Invalid login";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="card">
    <h2>Login</h2>
    <form method="POST">
        <input name="username" placeholder="Username">
        <input type="password" name="password" placeholder="Password">
        <button name="login">Login</button>
    </form>
</div>