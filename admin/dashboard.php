<?php
session_start();
if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
include '../includes/db.php';

// Fetch daily sales
$sales = $conn->query("SELECT SUM(order_total) as daily_sales FROM orders WHERE DATE(order_date) = CURDATE()");
$daily_sales = $sales->fetch_assoc()['daily_sales'] ?? 0;

// Display accounts (optional)
$users = $conn->query("SELECT id, username, role FROM users");
?>
<h1>Admin Dashboard</h1>
<a href="../logout.php">Logout</a>
<p>Daily Sales: $<?php echo number_format($daily_sales, 2); ?></p>

<h2>Manage Users</h2>
<ul>
    <?php while ($user = $users->fetch_assoc()) { ?>
        <li><?php echo $user['username']; ?> (<?php echo $user['role']; ?>)</li>
    <?php } ?>
</ul>
