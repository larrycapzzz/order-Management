<?php
include 'Auth.php';
include 'Database.php';
include 'Customer.php';

Auth::check();

$db = (new Database())->connect();
$customer = new Customer($db);

if (!isset($_GET['id'])) {
    die("No ID provided");
}

$id = $_GET['id'];
$data = $customer->getById($id);

if (isset($_POST['update'])) {
    $customer->update($id, $_POST['name'], $_POST['email']);
    header("Location: customers.php");
    exit();
}
?>

<link rel="stylesheet" href="style.css">

<div class="card">
    <h2>Edit Customer</h2>

    <form method="POST">
        <input name="name" value="<?= $data['name'] ?>" required>
        <input name="email" value="<?= $data['email'] ?>" required>
        <button name="update">Update</button>
    </form>
</div>