<?php
include 'Auth.php';
include 'Database.php';
include 'Order.php';
include 'Customer.php';

Auth::check();

$db = (new Database())->connect();
$order = new Order($db);
$customer = new Customer($db);

if (!isset($_GET['id'])) {
    die("No ID provided");
}

$id = $_GET['id'];
$data = $order->getById($id);
$customers = $customer->getAll();

if (isset($_POST['update'])) {
    $order->update(
        $id,
        $_POST['customer_id'],
        $_POST['product'],
        $_POST['quantity']
    );

    header("Location: reports.php");
    exit();
}
?>

<link rel="stylesheet" href="style.css">

<div class="card">
    <h2>Edit Order</h2>

    <form method="POST">

        <select name="customer_id" required>
            <?php while($c = $customers->fetch_assoc()): ?>
                <option value="<?= $c['id'] ?>"
                    <?= $c['id'] == $data['customer_id'] ? 'selected' : '' ?>>
                    <?= $c['name'] ?>
                </option>
            <?php endwhile; ?>
        </select>

        <input name="product" value="<?= $data['product'] ?>" required>

        <input type="number" name="quantity" value="<?= $data['quantity'] ?>" required>

        <button name="update">Update</button>
    </form>
</div>