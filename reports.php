<?php
include 'Auth.php';
include 'Database.php';
include 'Order.php';

Auth::check();

include 'header.php';

$db = (new Database())->connect();
$order = new Order($db);
$data = $order->getAll();
?>

<div class="card">
<h2>Reports</h2>

<table>
<tr>
    <th>ID</th>
    <th>Customer</th>
    <th>Product</th>
    <th>Qty</th>
    <th>User</th>
</tr>

<?php while($row = $data->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['customer'] ?></td>
    <td><?= $row['product'] ?></td>
    <td><?= $row['quantity'] ?></td>
    <td><?= $row['username'] ?></td>
</tr>
<?php endwhile; ?>
</table>

</div>

<?php include 'footer.php'; ?>