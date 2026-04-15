<?php
session_start();
require_once 'includes/db.php';

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login if user is not logged in
    exit;
}

$user_id = $_SESSION['user_id']; // Store the logged-in user's ID

// Handle adding a product to the cart
if (isset($_GET['add'])) {
    $product_id = $_GET['add'];

    // Fetch the product details from the products table
    $product_query = "SELECT * FROM products WHERE id = ?";
    $stmt = $conn->prepare($product_query);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    // If the product exists, proceed to add or update it in the cart
    if ($product) {
        // Check if the product is already in the cart
        $check_cart_query = "SELECT * FROM cart WHERE product_id = ? AND user_id = ?";
        $stmt = $conn->prepare($check_cart_query);
        $stmt->bind_param("ii", $product_id, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 0) {
            // Product not in cart, so insert it
            $insert_query = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)";
            $quantity = 1; // Set initial quantity to 1
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("iii", $user_id, $product_id, $quantity);
            if ($stmt->execute()) {
                echo "Product added to cart!";
                header("Location: cart.php"); // Redirect to the cart page
                exit;
            } else {
                echo "Error adding product to cart.";
            }
        } else {
            // Product is already in cart, update the quantity
            $update_query = "UPDATE cart SET quantity = quantity + 1 WHERE product_id = ? AND user_id = ?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param("ii", $product_id, $user_id);
            if ($stmt->execute()) {
                echo "Product quantity updated!";
                header("Location: cart.php"); // Redirect to the cart page
                exit;
            } else {
                echo "Error updating product quantity.";
            }
        }
    } else {
        echo "Product not found.";
    }
}

// Handle removing items from the cart
if (isset($_GET['remove'])) {
    $cart_item_id = $_GET['remove'];

    $remove_query = "DELETE FROM cart WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($remove_query);
    $stmt->bind_param("ii", $cart_item_id, $user_id);
    if ($stmt->execute()) {
        echo "Item removed from cart.";
        header("Location: cart.php"); // Redirect back to cart page
        exit;
    } else {
        echo "Error removing item from cart.";
    }
}

// Fetch cart items for the logged-in user
$cart_query = "SELECT c.id, p.name, p.price, p.image, c.quantity FROM cart c
               JOIN products p ON c.product_id = p.id WHERE c.user_id = ?";
$stmt = $conn->prepare($cart_query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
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
                        <li><a href="logout.php">Logout</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="cart-container">
                <h2 class="text-center">Your Cart</h2>

                <?php if ($cart_result->num_rows > 0): ?>
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Image</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $total_price = 0;
                            while ($row = $cart_result->fetch_assoc()) {
                                $total = $row['price'] * $row['quantity'];
                                $total_price += $total;
                            ?>
                                <tr>
                                    <td><?= $row['name'] ?></td>
                                    <td><img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>"></td>
                                    <td>$<?= number_format($row['price'], 2) ?></td>
                                    <td><?= $row['quantity'] ?></td>
                                    <td>$<?= number_format($total, 2) ?></td>
                                    <td><a href="cart.php?remove=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to remove this item?')" class="btn btn-danger btn-sm">Remove</a></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>

                    <div class="cart-total">
                        <h3>Total: $<?= number_format($total_price, 2) ?></h3>
                    </div>
                    
                    <div class="d-flex gap-4 justify-center">
                        <a href="checkout.php" class="btn btn-primary">Checkout</a>
                        <a href="buyer.php" class="btn btn-secondary">Continue Shopping</a>
                    </div>

                <?php else: ?>
                    <div class="text-center">
                        <p class="mb-4">Your cart is empty.</p>
                        <a href="buyer.php" class="btn btn-primary">Start Shopping</a>
                    </div>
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
