<?php
include 'Database.php';
include 'Customer.php';

$db = (new Database())->connect();
$customer = new Customer($db);

if (isset($_GET['id'])) {
    $customer->delete($_GET['id']);
}

header("Location: customers.php");
exit();
?>