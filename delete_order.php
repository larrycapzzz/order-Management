<?php
include 'Database.php';
include 'Order.php';

$db = (new Database())->connect();
$order = new Order($db);

if (isset($_GET['id'])) {
    $order->delete($_GET['id']);
}

header("Location: reports.php");
exit();
?>