<?php
include 'Auth.php';
Auth::check();
include 'header.php';
?>

<div class="card">
    <h2>About the Project</h2>
    <p class="about-intro">
        The <strong>Customer Order Tracking System</strong> is a web-based system
        designed to help small businesses efficiently manage customers, track orders,
        and monitor staff activity.
    </p>
</div>

<div class="about-grid">

    <!-- PURPOSE -->
    <div class="about-card">
        <h3>🎯 Purpose</h3>
        <ul>
            <li>Store customer information</li>
            <li>Track customer orders</li>
            <li>Monitor staff transactions</li>
        </ul>
    </div>

    <!-- FEATURES -->
    <div class="about-card">
        <h3>⚙️ Features</h3>
        <ul>
            <li>Secure login/logout system</li>
            <li>Customer & Order management</li>
            <li>Transaction tracking</li>
            <li>Reports using JOIN queries</li>
        </ul>
    </div>

    <!-- TECHNOLOGIES -->
    <div class="about-card">
        <h3>💻 Technologies</h3>
        <ul>
            <li>PHP (OOP)</li>
            <li>MySQL Database</li>
            <li>HTML & CSS</li>
        </ul>
    </div>

</div>

<div class="card">
    <h3>📌 System Description</h3>
    <p>
        This system replaces manual recording processes that often lead to lost
        records, confusion in tracking orders, and lack of accountability.
        By using a relational database and authentication system, the application
        ensures that every transaction is properly recorded and traceable.
    </p>
</div>

<?php include 'footer.php'; ?>