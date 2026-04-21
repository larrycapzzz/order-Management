<?php
session_start();

class Auth {
    public static function check() {
        if (!isset($_SESSION['user'])) {
            header("Location: login.php");
            exit();
        }
    }
}
?>