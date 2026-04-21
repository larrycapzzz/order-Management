<?php
include 'Auth.php';
include 'Database.php';
include 'Order.php';
include 'Customer.php';

Auth::check();
include 'header.php';

$db = (new Database())->connect();
$order = new Order($db);
$customer = new Customer($db);

if (isset($_POST['add'])) {
    $order->create(
    $_POST['customer_id'],
    $_POST['product'],
    $_POST['quantity'], // NEW
    $_SESSION['user']['id']
);
}

$customers = $customer->getAll();
?>

<div class="card">
    <h2>Create Order</h2>

    <form method="POST">

    <select name="customer_id" required>
        <option value="">Select Customer</option>
        <?php while($c = $customers->fetch_assoc()): ?>
            <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
        <?php endwhile; ?>
    </select>

    <input name="product" placeholder="Product Name" required>

    <input type="number" name="quantity" placeholder="Quantity" min="1" required>

    <button name="add">Create Order</button>

        

        
    </form>
</div>

<?php include 'footer.php'; ?>