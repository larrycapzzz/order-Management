<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<link rel="stylesheet" href="style.css">

<div class="navbar">
    <h2>Order System</h2>
    <div class="nav-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="customers.php">Customers</a>
        <a href="orders.php">Orders</a>
        <a href="reports.php">Reports</a>
        <a href="about.php">About</a>
        <a href="developers.php">Developers</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</div>

<div class="container"></div>