<?php
session_start();

// Include the database connection
require_once 'includes/db.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Check if an order ID is provided
if (!isset($_GET['order_id'])) {
    echo "No order found!";
    exit;
}

$order_id = intval($_GET['order_id']);
$user_id = $_SESSION['user_id'];

// Fetch order details, including buyer's information
$order_query = "SELECT * FROM orders WHERE id = ? AND user_id = ?";
$order_stmt = $conn->prepare($order_query);
$order_stmt->bind_param("ii", $order_id, $user_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();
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
    <title>Order Confirmation</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Basic Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Body and page layout */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }

        /* Container for the confirmation message */
        .confirmation-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .confirmation-container h1 {
            font-size: 2.5em;
            color: #28a745;
            margin-bottom: 20px;
        }

        .confirmation-container p {
            font-size: 1.2em;
            color: #555;
            margin-bottom: 20px;
        }

        .confirmation-container .order-details {
            margin-top: 30px;
            font-size: 1em;
            color: #333;
            line-height: 1.6;
        }

        .confirmation-container .order-details span {
            font-weight: bold;
        }

        .confirmation-container .order-details ul {
            list-style: none;
            padding: 0;
        }

        .confirmation-container .order-details li {
            padding: 5px 0;
            font-size: 1.1em;
        }

        .confirmation-container table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        .confirmation-container th,
        .confirmation-container td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        .confirmation-container th {
            background-color: #007bff;
            color: white;
        }

        .confirmation-container td img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 5px;
        }

        .confirmation-container .back-button {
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

        .confirmation-container .back-button:hover {
            background-color: #0056b3;
        }

        .confirmation-container .back-button:focus {
            outline: none;
        }

        /* Mobile responsiveness */
        @media (max-width: 768px) {
            .confirmation-container h1 {
                font-size: 2em;
            }

            .confirmation-container p {
                font-size: 1em;
            }

            .confirmation-container .order-details li {
                font-size: 1em;
            }

            .confirmation-container table th,
            .confirmation-container table td {
                font-size: 1em;
                padding: 8px;
            }

            .confirmation-container .back-button {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>

<div class="confirmation-container">
    <h1>Order Confirmation</h1>

    <?php if ($order): ?>
        <p>Thank you for your purchase! Your order has been placed successfully.</p>
        <p><strong>Order ID:</strong> <?php echo $order['id']; ?></p>
        <p><strong>Total Price:</strong> $<?php echo number_format($order['total_price'], 2); ?></p>
        <p><strong>Order Date:</strong> <?php echo $order['created_at']; ?></p>

        <h2>Buyer Information</h2>
        <ul>
            <li><strong>Name:</strong> <?php echo htmlspecialchars($order['name']); ?></li>
            <li><strong>Address:</strong> <?php echo nl2br(htmlspecialchars($order['address'])); ?></li>
            <li><strong>Phone Number:</strong> <?php echo htmlspecialchars($order['phone_number']); ?></li>
            <li><strong>Payment Option:</strong> <?php echo htmlspecialchars($order['payment_option']); ?></li>
        </ul>

        <h2>Order Details</h2>
        <table>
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
    <?php else: ?>
        <p>No order details found!</p>
    <?php endif; ?>

    <a href="buyer.php" class="back-button">Back to Shop</a>
</div>

</body>
</html>
