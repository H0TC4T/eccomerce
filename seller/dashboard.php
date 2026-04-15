<?php
session_start();
require_once '../includes/functions.php';

// Ensure the user is logged in and is a seller
if (!hasRole('seller')) {
    header("Location: ../login.php");
    exit;
}

include '../includes/db.php';

// Fetch seller's products
$seller_id = $_SESSION['user_id'];
$products = $conn->query("
    SELECT id, product_name, price, quantity 
    FROM products 
    WHERE seller_id = $seller_id
    ORDER BY product_name ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/styles.css">
    <title>Seller Dashboard</title>
</head>
<body>
    <!-- Header Section -->
    <header>
        <div class="container">
            <div class="header-content">
                <a href="../index.php" class="logo">Online Store</a>
                <nav>
                    <ul>
                        <li><a href="../index.php">Home</a></li>
                        <li><a href="add_product.php">Add Product</a></li>
                        <li><a href="../logout.php">Logout</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="dashboard-container">
                <div class="dashboard-header">
                    <h1>Welcome, Seller!</h1>
                    <p>Manage your products and track your sales</p>
                </div>

                <div class="d-flex justify-between items-center mb-6">
                    <h2>Your Products</h2>
                    <a href="add_product.php" class="btn btn-primary">Add New Product</a>
                </div>

                <div class="card">
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product Name</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($products->num_rows > 0) { ?>
                                    <?php while ($product = $products->fetch_assoc()) { ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                                            <td><?php echo formatCurrency($product['price']); ?></td>
                                            <td><?php echo $product['quantity']; ?></td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-secondary btn-sm">Edit</a>
                                                    <form method="POST" action="delete_product.php" class="d-inline">
                                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                <?php } else { ?>
                                    <tr>
                                        <td colspan="4" class="text-center">You have no products listed.</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer Section -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Seller Dashboard</h3>
                    <p>Manage your products and sales</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Actions</h3>
                    <a href="add_product.php">Add Product</a>
                    <a href="view_products.php">View Products</a>
                    <a href="../index.php">View Store</a>
                </div>
                <div class="footer-section">
                    <h3>Account</h3>
                    <a href="../logout.php">Logout</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Our Online Store. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
