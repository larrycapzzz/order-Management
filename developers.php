<?php
include 'Auth.php';
Auth::check();
include 'header.php';
?>

<div class="card">
    <h2>Meet the Developers</h2>
    <p>This system was developed by a team of 3 students.</p>

    <div class="dev-container">

        <!-- Developer 1 -->
        <div class="dev-card">
            <img src="Larry.jpg" alt="Developer 1">
            <h3>Larry Capuz</h3>
            <p>Backend Developer</p>
            <p>Frontend Developer</p>
        </div>

        <!-- Developer 2 -->
        <div class="dev-card">
            <img src="Sharlene.jpg" alt="Developer 2">
            <h3>Sharlene Malvar</h3>
            <p>Backend Developer</p>
            <p>Frontend Developer</p>
        </div>

        <!-- Developer 3 -->
        <div class="dev-card">
            <img src="Bella.jpg" alt="Developer 3">
            <h3>Maria Isabella Villaflor</h3>
            <p>Database Manager</p>
            <p>Backend Develope</p>
        </div>

    </div>
</div>

<?php include 'footer.php'; ?>