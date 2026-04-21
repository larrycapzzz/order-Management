<?php
include 'Auth.php';
include 'Database.php';
include 'Customer.php';

Auth::check();
include 'header.php';

$db = (new Database())->connect();
$customer = new Customer($db);

if (isset($_POST['add'])) {
    $customer->create($_POST['name'], $_POST['email']);
}

$data = $customer->getAll();
?>

<div class="card">
    <h2>Add Customer</h2>
    <form method="POST">
        <input name="name" placeholder="Customer Name" required>
        <input name="email" placeholder="Email" required>
        <button name="add">Add Customer</button>
    </form>
</div>

<div class="card">
    <h2>Customer List</h2>
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
        </tr>
        <?php while($row = $data->fetch_assoc()): ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>

            <td>
    <a href="edit_customer.php?id=<?= $row['id'] ?>">Edit</a>
    |
    <a href="delete_customer.php?id=<?= $row['id'] ?>">Delete</a>
           </td>

        </tr>
        
        <?php endwhile; ?>
    </table>
</div>

<?php include 'footer.php'; ?>