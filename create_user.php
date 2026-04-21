<?php
include 'Database.php';
include 'User.php';

$db = (new Database())->connect();
$user = new User($db);

$user->create("admin", "12345");

echo "User created!";
?>