<?php
session_start();
require_once '../includes/functions.php';

// Ensure the user is logged in and is a buyer
if (!hasRole('buyer')) {
    header("Location: ../login.php");
    exit;
}

include '../includes/db.php';

// Fetch buyer's orders
$buyer_id = $_SESSION['user_id'];
$orders = $conn->query("
    SELECT id, order_date, order_total 
    FROM orders 
    WHERE buyer_id = $buyer_id
    ORDER BY order_date DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/styles.css">
    <title>Buyer Dashboard</title>
</head>
<body>
    <h1>Welcome, Buyer!</h1>
    <h2>Your Recent Orders</h2>

    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Date</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($orders->num_rows > 0) { ?>
                <?php while ($order = $orders->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $order['id']; ?></td>
                        <td><?php echo date('F j, Y h:i A', strtotime($order['order_date'])); ?></td>
                        <td><?php echo formatCurrency($order['order_total']); ?></td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="3">You have no recent orders.</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <a href="../index.php">Go to Shop</a> |
    <a href="../logout.php">Logout</a>
</body>
</html>
