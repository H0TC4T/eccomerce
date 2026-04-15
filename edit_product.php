<?php
// Include the database connection
require_once 'includes/db.php';

// Check if the user is logged in and has the necessary permissions (optional)
// This should be customized based on your authentication system

// Get the product ID from the query string
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    // Fetch the current product details from the database
    $query = "SELECT * FROM products WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();

    // If no product is found, redirect to a 404 page or show an error
    if (!$product) {
        echo "Product not found!";
        exit;
    }
}

// Process the form submission for editing the product
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $image = $_FILES['image']['name'];

    // Check if a new image is uploaded
    if ($image) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $target_file);
    } else {
        // If no new image is uploaded, keep the old one
        $image = $product['image']; // keep the old image
    }

    // Update the product details in the database
    $update_query = "UPDATE products SET name = ?, description = ?, price = ?, image = ? WHERE id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("ssdsi", $name, $description, $price, $image, $product_id);

    if ($stmt->execute()) {
        echo "Product updated successfully!";
        // Redirect to the seller's product list page after updating
        header("Location: seller.php");
        exit;
    } else {
        echo "Error updating product: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="styles.css"> <!-- Link to your CSS -->
    <style>
        /* styles.css */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
}

.container {
    width: 80%;
    max-width: 800px;
    margin: 50px auto;
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

h2 {
    text-align: center;
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 15px;
}

label {
    font-weight: bold;
    margin-bottom: 5px;
    display: block;
}

input[type="text"],
input[type="number"],
textarea {
    width: 100%;
    padding: 10px;
    margin: 5px 0 15px 0;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 16px;
}

input[type="file"] {
    margin: 10px 0;
}

button {
    background-color: #4CAF50;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
}

button:hover {
    background-color: #45a049;
}

    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Product</h2>
        <form action="edit_product.php?id=<?= $product['id'] ?>" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Product Name:</label>
                <input type="text" name="name" id="name" value="<?= $product['name'] ?>" required>
            </div>
            <div class="form-group">
                <label for="description">Product Description:</label>
                <textarea name="description" id="description" required><?= $product['description'] ?></textarea>
            </div>
            <div class="form-group">
                <label for="price">Product Price:</label>
                <input type="number" step="0.01" name="price" id="price" value="<?= $product['price'] ?>" required>
            </div>
            <div class="form-group">
                <label for="image">Product Image:</label>
                <input type="file" name="image" id="image">
                <small>Current Image: <?= $product['image'] ?></small>
            </div>
            <button type="submit" onclick="return confirm('Are you sure you want to update this item?');">Update Product</button>
        </form>
    </div>
</body>
</html>
