<?php
require_once 'includes/db.php';
session_start();

// Ensure the user is logged in as a buyer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'buyer') {
    header('Location: login.php');
    exit;
}

// Fetch the buyer's orders
$buyer_id = $_SESSION['user_id'];
$query = "SELECT o.id, o.total_price, o.status, o.buyer_status, o.created_at
          FROM orders o
          WHERE o.user_id = ?
          ORDER BY o.created_at DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $buyer_id);
$stmt->execute();
$result = $stmt->get_result();

// Mark order as received
if (isset($_POST['mark_received'])) {
    $order_id = $_POST['order_id'];

    // Update the `buyer_status` to 'Received' if the order is confirmed
    $updateQuery = "UPDATE orders 
                    SET buyer_status = 'Received' 
                    WHERE id = ? AND user_id = ? AND status = 'Confirmed'";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param('ii', $order_id, $buyer_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "<script>alert('Order marked as received.');</script>";
    } else {
        echo "<script>alert('Failed to update order status.');</script>";
    }

    // Update the `buyer_status` only if the order is completed
    $updateQuery = "UPDATE orders 
                    SET buyer_status = 'Received' 
                    WHERE id = ? AND user_id = ? AND status = 'Completed'";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param('ii', $order_id, $buyer_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        $_SESSION['message'] = 'Order marked as received.';
    } else {
        $_SESSION['message'] = 'Failed to mark order as received.';
    }

    header("Location: buyer_orders.php");
    exit();
}

// Cancel order
if (isset($_POST['cancel_order'])) {
    $order_id = $_POST['order_id'];

    $cancelQuery = "UPDATE orders 
                    SET status = 'Canceled' 
                    WHERE id = ? AND user_id = ? AND status = 'Pending'";
    $stmt = $conn->prepare($cancelQuery);
    $stmt->bind_param('ii', $order_id, $buyer_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        $_SESSION['message'] = 'Order has been canceled.';
    } else {
        $_SESSION['message'] = 'Failed to cancel the order. Only pending orders can be canceled.';
    }

    header("Location: buyer_orders.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <link rel="stylesheet" href="css/buyer_orders.css">
    <style>
 /* General styles */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f5f5f5;
    color: #333;
}

/* Container for the orders page */
.container {
    max-width: 1000px;
    margin: 30px auto;
    padding: 20px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

/* Page heading */
h1 {
    text-align: center;
    color: #007bff;
    margin-bottom: 20px;
}

/* Table styles */
.orders-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.orders-table th, 
.orders-table td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: center;
}

.orders-table th {
    background-color: #007bff;
    color: #fff;
    font-weight: bold;
}

.orders-table tr:nth-child(even) {
    background-color: #f9f9f9;
}

.orders-table tr:hover {
    background-color: #f1f1f1;
}

/* Action buttons */
button {
    border: none;
    border-radius: 5px;
    padding: 10px 15px;
    font-size: 14px;
    cursor: pointer;
    transition: background-color 0.3s ease, color 0.3s ease;
}

.mark-received-btn {
    background-color: #28a745;
    color: #fff;
}

.mark-received-btn:hover {
    background-color: #218838;
}

.cancel-order-btn {
    background-color: #dc3545;
    color: #fff;
}

.cancel-order-btn:hover {
    background-color: #c82333;
}

/* Go Back button styles */
.go-back-btn {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 20px;
    font-size: 16px;
    font-weight: bold;
    background-color: #6c757d;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
    text-align: center;
    transition: background-color 0.3s ease, color 0.3s ease;
}

.go-back-btn:hover {
    background-color: #5a6268;
    color: #f8f9fa;
}

    </style>
</head>
<body>

<div class="container">
    <h1>My Orders</h1>

    <?php if ($result->num_rows > 0): ?>
        <table class="orders-table">
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Total Price</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <tbody>
    <?php while ($order = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($order['id']) ?></td>
            <td>$<?= htmlspecialchars(number_format($order['total_price'], 2)) ?></td>
            <td><?= htmlspecialchars($order['status']) ?></td>
            <td>
                <?php if ($order['status'] === 'Confirmed' && $order['buyer_status'] !== 'Received'): ?>
                    <!-- Received Button for Confirmed Orders -->
                    <form action="buyer_orders.php" method="POST" style="display:inline;">
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                        <button type="submit" name="mark_received" class="mark-received-btn" onclick="return confirm('Are you sure you want to mark this order as received?')">Mark as Received</button>
                    </form>
                <?php elseif ($order['buyer_status'] === 'Received'): ?>
                    <span>Received</span>
                <?php endif; ?>

                <?php if ($order['status'] === 'Pending'): ?>
                    <!-- Cancel Button for Pending Orders -->
                    <form action="buyer_orders.php" method="POST" style="display:inline;">
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                        <button type="submit" name="cancel_order" class="cancel-order-btn" onclick="return confirm('Are you sure you want to cancel this order?')">Cancel Order</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endwhile; ?>
</tbody>
</table>
        <div class="go-back-btn">
        <a href="buyer.php"><button>Go Back</button></a>
        </div>
    <?php else: ?>
        <p>You have no orders to display.</p>
    <?php endif; ?>
</div>

</body>
</html>
