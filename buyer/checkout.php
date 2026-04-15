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
    SELECT products.id as product_id, products.price, cart.quantity 
    FROM cart 
    JOIN products ON cart.product_id = products.id 
    WHERE cart.buyer_id = $buyer_id
");

$order_total = 0;

// Calculate total price
while ($item = $cart_items->fetch_assoc()) {
    $order_total += $item['price'] * $item['quantity'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Insert into orders
    $stmt = $conn->prepare("INSERT INTO orders (buyer_id, order_total, order_date) VALUES (?, ?, NOW())");
    $stmt->bind_param('id', $buyer_id, $order_total);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // Clear cart
    $conn->query("DELETE FROM cart WHERE buyer_id = $buyer_id");

    echo "Order placed successfully! Your order ID is $order_id.";
    exit;
}
?>

<h1>Checkout</h1>
<p>Total Amount: $<?php echo number_format($order_total, 2); ?></p>
<form method="POST">
    <button type="submit">Place Order</button>
</form>
