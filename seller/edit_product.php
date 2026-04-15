<?php
session_start();
if ($_SESSION['role'] != 'seller') {
    header("Location: ../login.php");
    exit;
}
include '../includes/db.php';

$seller_id = $_SESSION['user_id'];
$product_id = $_GET['id'];

// Fetch product details
$product = $conn->query("SELECT * FROM products WHERE id = $product_id AND seller_id = $seller_id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $quantity = $_POST['quantity'];

    $stmt = $conn->prepare("UPDATE products SET product_name = ?, price = ?, description = ?, quantity = ? WHERE id = ? AND seller_id = ?");
    $stmt->bind_param('sdsiii', $name, $price, $description, $quantity, $product_id, $seller_id);
    $stmt->execute();

    echo "Product updated successfully!";
    header("Location: view_products.php");
    exit;
}
?>

<form method="POST">
    <input type="text" name="product_name" value="<?php echo $product['product_name']; ?>" required>
    <input type="number" name="price" value="<?php echo $product['price']; ?>" step="0.01" required>
    <textarea name="description" required><?php echo $product['description']; ?></textarea>
    <input type="number" name="quantity" value="<?php echo $product['quantity']; ?>" required>
    <button type="submit">Update Product</button>
</form>
