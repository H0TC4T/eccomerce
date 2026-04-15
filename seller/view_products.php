<?php
session_start();
if ($_SESSION['role'] != 'seller') {
    header("Location: ../login.php");
    exit;
}
include '../includes/db.php';

$seller_id = $_SESSION['user_id'];

// Fetch products by seller
$products = $conn->query("SELECT * FROM products WHERE seller_id = $seller_id");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['product_id'];

    if (isset($_POST['delete'])) {
        $conn->query("DELETE FROM products WHERE id = $product_id AND seller_id = $seller_id");
        header("Location: view_products.php");
        exit;
    }
}
?>

<h1>My Products</h1>
<table>
    <tr>
        <th>Product Name</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Actions</th>
    </tr>
    <?php while ($product = $products->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $product['product_name']; ?></td>
            <td>$<?php echo number_format($product['price'], 2); ?></td>
            <td><?php echo $product['quantity']; ?></td>
            <td>
                <a href="edit_product.php?id=<?php echo $product['id']; ?>">Edit</a>
                <form method="POST" class="d-inline">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <button type="submit" name="delete">Delete</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table>
