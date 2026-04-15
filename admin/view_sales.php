<?php
session_start();
require_once '../includes/functions.php';

// Ensure only admins can access this page
if (!hasRole('admin')) {
    header("Location: ../login.php");
    exit;
}

include '../includes/db.php';

// Fetch today's sales
$date = date('Y-m-d'); // Current date
$sales = $conn->query("
    SELECT 
        orders.id AS order_id, 
        orders.order_date, 
        orders.order_total, 
        users.username AS buyer 
    FROM orders 
    JOIN users ON orders.buyer_id = users.id 
    WHERE DATE(orders.order_date) = '$date'
");

// Calculate total revenue
$total_revenue = 0;
while ($row = $sales->fetch_assoc()) {
    $total_revenue += $row['order_total'];
    $sales_data[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/styles.css">
    <title>Daily Sales</title>
</head>
<body>
    <h1>Daily Sales Report</h1>

    <h2>Date: <?php echo date('F j, Y'); ?></h2>

    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Buyer</th>
                <th>Order Date</th>
                <th>Total Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($sales_data)) { ?>
                <?php foreach ($sales_data as $sale) { ?>
                    <tr>
                        <td><?php echo $sale['order_id']; ?></td>
                        <td><?php echo $sale['buyer']; ?></td>
                        <td><?php echo date('h:i A', strtotime($sale['order_date'])); ?></td>
                        <td><?php echo formatCurrency($sale['order_total']); ?></td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="4">No sales made today.</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <h3>Total Revenue: <?php echo formatCurrency($total_revenue); ?></h3>

    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>
