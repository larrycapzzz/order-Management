<?php
include 'Auth.php';
Auth::check();
include 'header.php';
?>

<div class="card">
    <h2>Dashboard</h2>
    <p>Welcome <?= $_SESSION['user']['username'] ?></p>
</div>

<?php include 'footer.php'; ?>