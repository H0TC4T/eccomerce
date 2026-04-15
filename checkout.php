<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$total_price = 0;

// Fetch cart items from the database
$query = "SELECT ci.id, ci.product_id, ci.quantity, p.name, p.price, p.image
          FROM cart ci
          JOIN products p ON ci.product_id = p.id
          WHERE ci.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Calculate total price
$cart_items = [];
while ($row = $result->fetch_assoc()) {
    $total_price += $row['price'] * $row['quantity'];
    $cart_items[] = $row;
}

$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get buyer information from the form
    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone_number = $_POST['phone_number'];
    $payment_option = $_POST['payment_option'];
    
    // Create order
    $status = 'Pending';
    $order_query = "INSERT INTO orders (user_id, total_price, status, name, address, phone_number, payment_option) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($order_query);
    $stmt->bind_param('idsssss', $user_id, $total_price, $status, $name, $address, $phone_number, $payment_option);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // Insert order items
    foreach ($cart_items as $item) {
        $order_item_query = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($order_item_query);
        $stmt->bind_param('iiid', $order_id, $item['product_id'], $item['quantity'], $item['price']);
        $stmt->execute();
    }

    // Empty cart after order
    $clear_cart_query = "DELETE FROM cart WHERE user_id = ?";
    $stmt = $conn->prepare($clear_cart_query);
    $stmt->bind_param('i', $user_id);
    $stmt->execute();

    // Redirect to confirmation page
    header("Location: confirmation.php?order_id=$order_id");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <!-- Header Section -->
    <header>
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">Online Store</a>
                <nav>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="buyer.php">Shop</a></li>
                        <li><a href="cart.php">Cart</a></li>
                        <li><a href="logout.php">Logout</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="checkout-container">
                <h1 class="text-center">Checkout</h1>

                <?php if (empty($cart_items)): ?>
                    <div class="text-center">
                        <p class="mb-4">Your cart is empty. Please add some products to your cart before checking out.</p>
                        <a href="buyer.php" class="btn btn-primary">Continue Shopping</a>
                    </div>
                <?php else: ?>
                    <div class="checkout-items">
                        <h3 class="mb-4">Order Summary</h3>
                        <?php foreach ($cart_items as $item): ?>
                            <div class="checkout-item">
                                <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                <div class="checkout-item-details">
                                    <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                    <p>Quantity: <?php echo $item['quantity']; ?></p>
                                    <p>Price: $<?php echo number_format($item['price'], 2); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="cart-total">
                        <h3>Total: $<?php echo number_format($total_price, 2); ?></h3>
                    </div>

                    <form action="checkout.php" method="POST" class="auth-form">
                        <div class="form-group">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" name="name" id="name" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label for="address" class="form-label">Address</label>
                            <textarea name="address" id="address" class="form-input form-textarea" rows="4" required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="phone_number" class="form-label">Phone Number</label>
                            <input type="text" name="phone_number" id="phone_number" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label for="payment_option" class="form-label">Payment Option</label>
                            <select name="payment_option" id="payment_option" class="form-input form-select" required>
                                <option value="Credit Card">Credit Card</option>
                                <option value="PayPal">PayPal</option>
                                <option value="Cash on Delivery">Cash on Delivery</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-full" onclick="return confirm('Are you sure you want to purchase this item?');">Confirm Order</button>
                        <a href="buyer.php" class="btn btn-secondary w-full">Continue Shopping</a>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Footer Section -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Our Store</h3>
                    <p>Quality products at great prices</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <a href="index.php">Home</a>
                    <a href="buyer.php">Shop</a>
                    <a href="cart.php">Cart</a>
                </div>
                <div class="footer-section">
                    <h3>Support</h3>
                    <a href="terms.php">Terms & Conditions</a>
                    <a href="privacy.php">Privacy Policy</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Our Online Store. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
