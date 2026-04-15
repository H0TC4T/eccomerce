<?php
session_start();
if ($_SESSION['role'] != 'buyer') {
    header("Location: ../login.php");
    exit;
}
include '../includes/db.php';

$buyer_id = $_SESSION['user_id'];

// Fetch cart items
$cart_items = $conn->query("
    SELECT cart.id as cart_id, products.product_name, products.price, cart.quantity 
    FROM cart 
    JOIN products ON cart.product_id = products.id 
    WHERE cart.buyer_id = $buyer_id
");

// Update or remove items
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update'])) {
        $cart_id = $_POST['cart_id'];
        $quantity = $_POST['quantity'];
        $conn->query("UPDATE cart SET quantity = $quantity WHERE id = $cart_id");
    } elseif (isset($_POST['remove'])) {
        $cart_id = $_POST['cart_id'];
        $conn->query("DELETE FROM cart WHERE id = $cart_id");
    }
    header("Location: cart.php");
    exit;
}
?>

<h1>My Cart</h1>
<table>
    <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Total</th>
        <th>Actions</th>
    </tr>
    <?php while ($item = $cart_items->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $item['product_name']; ?></td>
            <td>$<?php echo number_format($item['price'], 2); ?></td>
            <td>
                <form method="POST">
                    <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1">
                    <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                    <button type="submit" name="update">Update</button>
                </form>
            </td>
            <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                    <button type="submit" name="remove">Remove</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table>
<a href="checkout.php">Proceed to Checkout</a>
