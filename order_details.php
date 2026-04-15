<?php
session_start();
require_once 'includes/db.php'; // Include the database connection

// Ensure the user is logged in and is a seller
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'seller') {
    header('Location: login.php');
    exit();
}

// Get order ID from URL query string
if (isset($_GET['order_id'])) {
    $order_id = intval($_GET['order_id']);
} else {
    echo "Order not found.";
    exit();
}

// Fetch the order details from the orders table
$order_query = "SELECT o.*, o.name, o.phone_number, o.address, o.payment_option FROM orders o 
                WHERE o.id = ?";
$order_stmt = $conn->prepare($order_query);
$order_stmt->bind_param("i", $order_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();

if ($order_result->num_rows == 0) {
    echo "Order not found.";
    exit();
}

$order = $order_result->fetch_assoc();


// Fetch order items
$order_items_query = "SELECT oi.*, p.name, p.image FROM order_items oi 
                      INNER JOIN products p ON oi.product_id = p.id
                      WHERE oi.order_id = ?";
$order_items_stmt = $conn->prepare($order_items_query);
$order_items_stmt->bind_param("i", $order_id);
$order_items_stmt->execute();
$order_items_result = $order_items_stmt->get_result();

$order_items = [];
while ($row = $order_items_result->fetch_assoc()) {
    $order_items[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        .order-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 1000px;
            margin: 0 auto;
        }

        h1 {
            color: #28a745;
            margin-bottom: 20px;
        }

        .order-overview {
            font-size: 1.2em;
            margin-bottom: 20px;
        }

        .order-overview p {
            margin: 10px 0;
        }

        .order-items-table {
            width: 100%;
            margin-top: 30px;
            border-collapse: collapse;
        }

        .order-items-table th, .order-items-table td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }

        .order-items-table th {
            background-color: #f7f7f7;
        }

        .order-items-table img {
            width: 50px;
        }

        .back-btn {
            margin-top: 30px;
            padding: 12px 25px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            font-size: 1.1em;
            border-radius: 5px;
            display: inline-block;
            transition: background-color 0.3s;
        }

        .back-btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<div class="order-container">
    <h1>Order Details</h1>

    <div class="order-overview">
        <p><strong>Order ID:</strong> #<?php echo $order['id']; ?></p>
        <p><strong>Buyer Name:</strong> <?php echo htmlspecialchars($order['name']); ?></p>
        <p><strong>Phone Number:</strong> <?php echo htmlspecialchars($order['phone_number']); ?></p>
        <p><strong>Address:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
        <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($order['payment_option']); ?></p>
        <p><strong>Total Price:</strong> $<?php echo number_format($order['total_price'], 2); ?></p>
        <p><strong>Order Date:</strong> <?php echo $order['created_at']; ?></p>
        <p><strong>Status:</strong> <?php echo ucfirst($order['status']); ?></p>
    </div>

    <h2>Ordered Items</h2>
    <table class="order-items-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($order_items as $item): ?>
                <tr>
                    <td>
                        <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        <?php echo htmlspecialchars($item['name']); ?>
                    </td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td>$<?php echo number_format($item['price'], 2); ?></td>
                    <td>$<?php echo number_format($item['quantity'] * $item['price'], 2); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="seller.php" class="back-btn">Back to Dashboard</a>
</div>

</body>
</html>
