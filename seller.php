<?php
session_start();
require_once 'includes/db.php'; // Include the database connection

// Ensure the user is logged in and is a seller
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'seller') {
    header('Location: login.php');
    exit();
}

// Logout functionality
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header('Location: login.php'); // Redirect to login page
    exit();
}

// Handle Product Delete
if (isset($_GET['delete_product'])) {
    $product_id = $_GET['delete_product'];
    $delete_sql = "DELETE FROM products WHERE id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param('i', $product_id);
    $stmt->execute();
}

// Fetch products
$product_sql = "SELECT * FROM products";
$product_result = $conn->query($product_sql);

// Fetch orders
$order_sql = "SELECT o.id, o.total_price, o.status, u.username FROM orders o 
              INNER JOIN users u ON o.user_id = u.id";
$order_result = $conn->query($order_sql);

// Handle order confirmation
if (isset($_POST['confirm_order'])) {
    $order_id = $_POST['order_id'];
    
    // Update the order status to 'Confirmed'
    $updateQuery = "UPDATE orders SET status = 'Confirmed' WHERE id = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param('i', $order_id);
    $stmt->execute();
    
    if ($stmt->affected_rows > 0) {
        echo "<script>alert('Order confirmed successfully!');</script>";
    } else {
        echo "<script>alert('Error confirming the order.');</script>";
    }
}

// Handle order marking as received (Update status to Complete)
if (isset($_POST['mark_received'])) {
    $order_id = $_POST['order_id'];
    
    // Update the order status to 'Complete'
    $updateQuery = "UPDATE orders SET status = 'Completed' WHERE id = ?";
    $stmt = $conn->prepare($updateQuery);
    $stmt->bind_param('i', $order_id);
    $stmt->execute();
    
    if ($stmt->affected_rows > 0) {
        echo "<script>alert('Order marked as complete.');</script>";
    } else {
        echo "<script>alert('Error marking the order as complete.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <style>
         body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 15px;
        }

        .container {
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .logout-btn {
            background-color: #e74c3c;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 20px;
            display: block;
            text-align: center;
            width: 100px;
            margin-left: auto;
            margin-right: auto;
        }

        .logout-btn:hover {
            background-color: #c0392b;
        }

        .product-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .product-item {
            background-color: white;
            padding: 15px;
            margin: 10px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            width: 30%;
            text-align: center;
        }

        .product-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .product-item h3 {
            margin: 10px 0;
            font-size: 1.2rem;
        }

        .product-item p {
            font-size: 1rem;
            color: #555;
        }

        .order-list {
            margin-top: 40px;
        }

        .order-item {
            background-color: white;
            padding: 15px;
            margin: 10px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .order-item p {
            font-size: 1rem;
        }
        /* Style the Add New Product button */
.add-product-btn {
    display: inline-block;
    background-color: #4CAF50; /* Green background */
    color: white; /* White text */
    padding: 10px 20px; /* Padding around text */
    font-size: 16px; /* Font size */
    border: none; /* Remove default border */
    border-radius: 5px; /* Rounded corners */
    text-align: center; /* Center the text */
    text-decoration: none; /* Remove underline */
    transition: background-color 0.3s ease; /* Smooth color transition */
    cursor: pointer; /* Pointer cursor on hover */
}

/* Hover effect for the button */
.add-product-btn:hover {
    background-color: #45a049; /* Darker green on hover */
}

/* Focus effect for accessibility */
.add-product-btn:focus {
    outline: none; /* Remove default focus outline */
    box-shadow: 0 0 0 3px rgba(72, 152, 63, 0.6); /* Greenish glow */
}

/* Optional: Style for a button container */
.add-product-btn-container {
    margin-top: 20px; /* Space above the button */
    display: flex;
    justify-content: center; /* Center the button horizontally */
}
        .received-btn {
    background-color: #28a745;
    color: white;
    padding: 8px 15px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.received-btn:hover {
    background-color: #218838;
}
    </style>
</head>
<body>
    <header>
        <h1>Welcome to Your Seller Dashboard, <?php echo $_SESSION['username']; ?></h1>
    </header>
    <div class="container">
        <!-- Logout Button -->
        <a href="seller.php?logout=true">
            <button class="logout-btn">Logout</button>
        </a>
        <!-- Link to Add Product Page -->
        <a href="add_product.php">
            <button class="add-product-btn">Add New Product</button>
        </a>
        <!-- Product List Section -->
        <h2>Products</h2>
        <div class="product-list">
            <?php if ($product_result->num_rows > 0): ?>
                <?php while ($row = $product_result->fetch_assoc()): ?>
                    <div class="product-item">
                        <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                        <h3><?php echo $row['name']; ?></h3>
                        <p>Price: $<?php echo number_format($row['price'], 2); ?></p>
                        <p><?php echo $row['description']; ?></p>
                        <a href="edit_product.php?id=<?php echo $row['id']; ?>">Edit</a>
                        <a href="seller.php?delete_product=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No products available.</p>
            <?php endif; ?>
        </div>

        <!-- Order List Section -->
        <h2>Orders</h2>
        <div class="order-list">
            <?php if ($order_result->num_rows > 0): ?>
                <?php while ($row = $order_result->fetch_assoc()): ?>
                    <div class="order-item">
                        <p><strong>Order ID:</strong> #<?php echo $row['id']; ?></p>
                        <p><strong>Buyer:</strong> <?php echo htmlspecialchars($row['username']); ?></p>
                        <p><strong>Total Amount:</strong> $<?php echo number_format($row['total_price'], 2); ?></p>
                        <p><strong>Status:</strong> <?php echo ucfirst($row['status']); ?></p>
                        <a href="order_details.php?order_id=<?php echo $row['id']; ?>">View Order Details</a> <!-- Link to order details -->

                        <?php if ($row['status'] == 'Pending'): ?>
                            <form action="seller.php" method="POST">
                                <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" name="confirm_order" class="confirm-btn">Confirm</button>
                            </form>
                        <?php elseif ($row['status'] == 'Confirmed'): ?>
                            <!-- Mark as Received Button for Confirmed Orders -->
                            <form action="seller.php" method="POST">
                                <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" name="mark_received" class="received-btn" onclick="return confirm('Are you sure you want to mark this order as received?')">Mark as Received</button>
                            </form>
                        <?php else: ?>
                            <p>Order has been processed.</p>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No orders placed yet.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
