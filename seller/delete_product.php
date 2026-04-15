<?php
session_start();
require_once '../includes/functions.php';
requireLogin();

// Ensure the user is a seller
if (!hasRole('seller')) {
    header("Location: ../login.php");
    exit;
}

include '../includes/db.php';

// Check if a product ID was provided
if (isset($_POST['product_id'])) {
    $product_id = (int)$_POST['product_id'];
    $seller_id = $_SESSION['user_id'];

    // Fetch the product to ensure it belongs to the logged-in seller
    $stmt = $conn->prepare("SELECT image_path FROM products WHERE id = ? AND seller_id = ?");
    $stmt->bind_param("ii", $product_id, $seller_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Product belongs to the seller
        $product = $result->fetch_assoc();

        // Delete the product record
        $delete_stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $delete_stmt->bind_param("i", $product_id);

        if ($delete_stmt->execute()) {
            // Remove the associated image file, if it exists
            if (!empty($product['image_path']) && file_exists('../' . $product['image_path'])) {
                unlink('../' . $product['image_path']); // Delete the file
            }

            $_SESSION['success_message'] = "Product deleted successfully.";
        } else {
            $_SESSION['error_message'] = "Error deleting product.";
        }
    } else {
        // Product doesn't belong to the seller
        $_SESSION['error_message'] = "You are not authorized to delete this product.";
    }

    $stmt->close();
    $conn->close();
} else {
    $_SESSION['error_message'] = "No product ID provided.";
}

// Redirect back to the seller dashboard
header("Location: dashboard.php");
exit;
?>
